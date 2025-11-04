/**
 * untuk draft Inspeksi dan Monitoring (offline-ready).
 *
 * Fitur:
 * - Otomatis upgrade database jika ada store baru.
 * - Siap menangani banyak object store: draft_inspeksi, draft_monitoring, master_tambak.
 * - Menggunakan async/await penuh.
 */

const idbInspeksi = {
    db: null,
    dbName: 'InspeksiMonitoringDB',
    version: 4, // ⬅️ Versi baru, otomatis upgrade jika sebelumnya v3

    /**
     * Utility untuk membungkus IDBRequest dalam Promise
     */
    _promisifyRequest(request) {
        return new Promise((resolve, reject) => {
            request.onsuccess = () => resolve(request.result);
            request.onerror = () => reject(request.error);
        });
    },

    /**
     * Inisialisasi IndexedDB dan pastikan semua object store tersedia.
     * @param {string[]} requiredStores - daftar store yang dibutuhkan
     */
    async init(requiredStores = []) {
        if (this.db) return; // sudah ada koneksi

        // Default store untuk semua step
        const defaultStores = ['drafts_inspeksi', 'draft_monitoring', 'master_tambak'];
        const allStores = Array.from(new Set([...defaultStores, ...requiredStores]));

        return new Promise((resolve, reject) => {
            const request = indexedDB.open(this.dbName, this.version);

            request.onerror = (event) => {
                console.error('❌ IndexedDB gagal dibuka:', event.target.errorCode);
                reject(event.target.errorCode);
            };

            request.onupgradeneeded = (event) => {
                const db = event.target.result;
                console.log(`⚙️ Upgrade DB ke versi ${this.version}`);

                allStores.forEach(storeName => {
                    if (!db.objectStoreNames.contains(storeName)) {
                        db.createObjectStore(storeName, { keyPath: 'id' });
                        console.log(`📦 Object store '${storeName}' dibuat`);
                    }
                });
            };

            request.onsuccess = (event) => { 
                this.db = event.target.result;
                console.log(`✅ IndexedDB '${this.dbName}' berhasil dibuka.`);

                // Validasi apakah semua store tersedia
                const missing = allStores.filter(name => !this.db.objectStoreNames.contains(name));
                if (missing.length > 0) {
                    console.error('⚠️ Store hilang:', missing.join(', '));
                    return reject(`Store tidak ditemukan: ${missing.join(', ')}`);
                }

                resolve();
            };
        });
    },

    /**
     * Menyimpan data (overwrite by id)
     */
    async saveData(storeName, id, data) {
        if (!this.db) throw new Error('Database belum diinisialisasi.');
        const tx = this.db.transaction(storeName, 'readwrite');
        const store = tx.objectStore(storeName);
        // Simpan data dengan menyertakan ID di dalam objek data itu sendiri untuk konsistensi
        const dataToStore = { ...data, id: id };
        const request = store.put(dataToStore);
        return this._promisifyRequest(request);
    },

    /**
     * Menggabungkan data lama dan baru
     */
    async updateData(storeName, id, newData) {
        const oldData = await this.restoreData(storeName, id) || {};
        const merged = { ...oldData, ...newData };
        return this.saveData(storeName, id, merged);
    },

    /**
     * Mengambil data dari store berdasarkan id
     */
    async restoreData(storeName, id) {
        if (!this.db || !id) return null;
        const tx = this.db.transaction(storeName, 'readonly');
        const store = tx.objectStore(storeName);
        const result = await this._promisifyRequest(store.get(id));
        return result ? result : null; // Langsung return seluruh objek
    },

    /**
     * FUNGSI BARU: Mengambil semua data dari sebuah store.
     * @param {string} storeName - Nama Object Store
     * @returns {Promise<any[]>} - Sebuah array dari semua objek data.
     */
    async getAll(storeName) {
        if (!this.db) throw new Error("Database belum diinisialisasi.");
        const transaction = this.db.transaction(storeName, 'readonly');
        const store = transaction.objectStore(storeName);
        const request = store.getAll();
        return this._promisifyRequest(request); // Hasilnya sudah berupa array objek
    },

    /**
     * Konversi FormData ke objek JavaScript
     * (termasuk penanganan checkbox & field ganda)
     */
    _formDataToObject(formData) {
        const data = {};
        const keys = [...new Set(formData.keys())];

        keys.forEach(key => {
            const values = formData.getAll(key);
            data[key] = values.length > 1 ? values : values[0];
        });

        return data;
    },

    /**
     * Auto-save form setiap ada perubahan input
     */
    setupAutoSave(formElement, getIdCallback, storeName) {
        formElement.addEventListener('input', async () => {
            const formData = new FormData(formElement);
            const data = this._formDataToObject(formData);
            const id = getIdCallback();

            if (id) {
                try {
                    await this.updateData(storeName, id, data);
                    console.log(`💾 Auto-save ke '${storeName}' untuk ID: ${id}`);
                } catch (err) {
                    console.error(`Auto-save gagal (${storeName} / ${id})`, err);
                }
            }
        });
    },

    /**
     * Menghapus 1 data berdasarkan ID dari store tertentu.
     * @param {string} storeName - Nama Object Store
     * @param {string} id - ID data yang ingin dihapus
    */
    async deleteData(storeName, id) {
        if (!this.db) throw new Error("Database belum diinisialisasi.");
        const transaction = this.db.transaction(storeName, 'readwrite');
        const store = transaction.objectStore(storeName);
        const request = store.delete(id);
        return this._promisifyRequest(request);
    },

    /**
     * Menghapus seluruh isi store (semua record dihapus)
     * @param {string} storeName - Nama Object Store
    */
    async clearStore(storeName) {
        if (!this.db) throw new Error("Database belum diinisialisasi.");
        const transaction = this.db.transaction(storeName, 'readwrite');
        const store = transaction.objectStore(storeName);
        const request = store.clear();
        return this._promisifyRequest(request);
    },

    /**
     * Mengisi form HTML dari objek data
     */
    async restoreToForm(formElement, data) {
        if (!data) return;

        for (const key in data) {
            if (!Object.prototype.hasOwnProperty.call(data, key)) continue;
            const value = data[key];
            const fields = formElement.querySelectorAll(`[name="${key}"]`);

            fields.forEach(field => {
                if (field.type === 'radio') {
                    field.checked = (field.value === value);
                } else if (field.type === 'checkbox') {
                    if (Array.isArray(value)) {
                        field.checked = value.includes(field.value);
                    } else {
                        field.checked = (field.value === value);
                    }
                } else {
                    field.value = value ?? '';
                }
            });
        }
    }
};
