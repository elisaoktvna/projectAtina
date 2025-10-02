/**
 * idb-inspeksi.js
 * Pustaka pembantu khusus untuk menangani IndexedDB
 * untuk draft Inspeksi dan Monitoring.
 *
 * Fitur Utama:
 * - Menggunakan database terpisah 'InspeksiMonitoringDB'.
 * - Fungsi updateData() untuk menggabungkan data antar step.
 * - Siap menangani beberapa "lemari" (Object Store) yang berbeda.
 * - Logika yang disempurnakan untuk menangani checkbox ganda dan input multi-nilai.
 * - Kode dimodernisasi menggunakan async/await secara penuh untuk keterbacaan.
 */
const idbInspeksi = {
    db: null,
    dbName: 'InspeksiMonitoringDB',
    version: 1, // Naikkan versi ini jika Anda mengubah struktur (menambah/menghapus store)

    /**
     * Membungkus permintaan IndexedDB dalam sebuah Promise.
     * @private
     * @param {IDBRequest} request - Permintaan yang akan di-promisify.
     * @returns {Promise<any>}
     */
    _promisifyRequest(request) {
        return new Promise((resolve, reject) => {
            request.onsuccess = () => resolve(request.result);
            request.onerror = () => reject(request.error);
        });
    },

    /**
     * Inisialisasi koneksi ke database IndexedDB.
     * @param {string[]} requiredStores - Array nama Object Store yang dibutuhkan.
     * @returns {Promise<void>}
     */
    async init(requiredStores = []) {
        if (this.db) {
            return;
        }

        return new Promise((resolve, reject) => {
            const request = indexedDB.open(this.dbName, this.version);

            request.onerror = (event) => {
                console.error(`IndexedDB error: ${event.target.errorCode}`);
                reject(`IndexedDB error: ${event.target.errorCode}`);
            };

            request.onupgradeneeded = (event) => {
                const db = event.target.result;
                requiredStores.forEach(storeName => {
                    if (!db.objectStoreNames.contains(storeName)) {
                        db.createObjectStore(storeName, { keyPath: 'id' });
                        console.log(`Object store '${storeName}' dibuat di DB '${this.dbName}'.`);
                    }
                });
            };

            request.onsuccess = (event) => {
                this.db = event.target.result;
                console.log(`IndexedDB '${this.dbName}' berhasil dibuka.`);

                // PERBAIKAN: Verifikasi bahwa semua store yang dibutuhkan benar-benar ada.
                // Ini penting jika DB sudah ada dengan versi yang sama tetapi store-nya hilang.
                const missingStores = requiredStores.filter(name => !this.db.objectStoreNames.contains(name));
                if (missingStores.length > 0) {
                    console.error(`Inisialisasi gagal: Object store berikut tidak ditemukan: ${missingStores.join(', ')}`);
                    // Anda bisa mencoba upgrade versi di sini atau melempar error.
                    return reject(`Object store yang dibutuhkan tidak ada: ${missingStores.join(', ')}`);
                }

                resolve();
            };
        });
    },

    /**
     * Menyimpan data dengan cara menimpa (overwrite).
     * @param {string} storeName - Nama Object Store.
     * @param {string} id - ID unik untuk draf.
     * @param {object} data - Objek data yang akan disimpan.
     * @returns {Promise<void>}
     */
    async saveData(storeName, id, data) {
        if (!this.db) throw new Error("Database belum diinisialisasi.");

        const transaction = this.db.transaction(storeName, 'readwrite');
        const store = transaction.objectStore(storeName);
        const request = store.put({ id: id, data: data }); // Struktur data tetap {id, data}
        return this._promisifyRequest(request);
    },

    /**
     * FUNGSI KUNCI: Menggabungkan data baru dengan data lama yang sudah ada.
     * @param {string} storeName - Nama Object Store.
     * @param {string} id - ID unik untuk draf.
     * @param {object} newData - Objek data baru dari form saat ini.
     * @returns {Promise<void>}
     */
    async updateData(storeName, id, newData) {
        const existingData = await this.restoreData(storeName, id) || {};
        // Gabungkan data lama dengan data baru, data baru akan menimpa jika key sama
        const mergedData = { ...existingData, ...newData };
        return this.saveData(storeName, id, mergedData);
    },

    /**
     * Mengambil data draf dari IndexedDB.
     * @param {string} storeName - Nama Object Store.
     * @param {string} id - ID unik draf yang ingin diambil.
     * @returns {Promise<object|null>}
     */
    async restoreData(storeName, id) {
        if (!this.db || !id) return null;

        const transaction = this.db.transaction(storeName, 'readonly');
        const store = transaction.objectStore(storeName);
        const result = await this._promisifyRequest(store.get(id));

        // Kembalikan hanya bagian 'data' dari objek yang disimpan
        return result ? result.data : null;
    },

    /**
     * Mengkonversi FormData menjadi objek JavaScript, dengan penanganan khusus
     * untuk checkbox ganda.
     * @private
     * @param {FormData} formData
     * @returns {object}
     */
    _formDataToObject(formData) {
        const dataObject = {};
        // Gunakan getAll untuk menangani input dengan nama yang sama (misal, checkbox)
        const keys = [...new Set(formData.keys())];

        keys.forEach(key => {
            const values = formData.getAll(key);
            if (values.length > 1) {
                // Jika ada lebih dari satu nilai, simpan sebagai array
                dataObject[key] = values;
            } else {
                // Jika hanya satu nilai, simpan sebagai string biasa
                dataObject[key] = values[0];
            }
        });

        return dataObject;
    },

    /**
     * Menjalankan auto-save yang secara otomatis MENGGABUNGKAN data.
     * @param {HTMLFormElement} formElement - Elemen form yang akan dipantau.
     * @param {function(): string} getIdCallback - Fungsi untuk mendapatkan ID unik draf.
     * @param {string} storeName - Nama Object Store tujuan.
     */
    setupAutoSave(formElement, getIdCallback, storeName) {
        formElement.addEventListener('input', async (event) => {
            const formData = new FormData(formElement);
            // PERBAIKAN: Gunakan fungsi konversi khusus yang menangani checkbox ganda
            const dataObject = this._formDataToObject(formData);

            const id = getIdCallback();
            if (id) {
                try {
                    // Menggunakan 'updateData' agar data lama tidak hilang
                    await this.updateData(storeName, id, dataObject);
                    console.log(`Auto-update berhasil ke '${storeName}' untuk ID: ${id}`);
                } catch (error) {
                    console.error(`Auto-update gagal untuk ID: ${id}`, error);
                }
            }
        });
    },

    /**
     * Mengisi form HTML dari objek data.
     * @param {HTMLFormElement} formElement - Elemen form yang akan diisi.
     * @param {object} data - Objek data dari IndexedDB.
     */
    async restoreToForm(formElement, data) {
        if (!data) return;

        for (const key in data) {
            if (Object.prototype.hasOwnProperty.call(data, key)) {
                const value = data[key];
                const fields = formElement.querySelectorAll(`[name="${key}"]`);

                fields.forEach(field => {
                    if (field.type === 'radio') {
                        // Untuk radio, cek value-nya
                        if (field.value === value) {
                            field.checked = true;
                        }
                    } else if (field.type === 'checkbox') {
                        // PERBAIKAN: Logika yang lebih andal untuk checkbox
                        // Sekarang sudah sinkron dengan cara penyimpanan data
                        if (Array.isArray(value)) {
                            // Jika data adalah array (multiple checkbox)
                            if (value.includes(field.value)) {
                                field.checked = true;
                            }
                        } else {
                            // Jika data adalah string (single checkbox)
                            if (field.value === value) {
                                field.checked = true;
                            }
                        }
                    } else {
                        // Untuk input lain (text, select, textarea, dll)
                        field.value = value;
                    }
                });
            }
        }
    }
};
