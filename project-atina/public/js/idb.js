// File: public/js/idb.js
(function(global) {
    let db;

    function initDraft() {
        return new Promise((resolve, reject) => {
            const request = indexedDB.open("DraftFormDB", 4);
            request.onupgradeneeded = function(e) {
                db = e.target.result;
                for (let i = 1; i <= 10; i++) {
                    const stepName = "step" + i;
                    if (!db.objectStoreNames.contains(stepName)) {
                        db.createObjectStore(stepName, { keyPath: "reg" });
                    }
                }
            };
            request.onsuccess = e => { db = e.target.result; resolve(); };
            request.onerror = e => { console.error("IndexedDB error:", e); reject(e); };
        });
    }

    function ensureDBInitialized() {
        if (!db) throw new Error("IndexedDB connection is not available.");
    }

    function saveDraft(reg, key, value, stepName) {
        // Jika `key` adalah objek, berarti ini adalah panggilan untuk menyimpan seluruh objek draf
        if (typeof key === 'object' && value === null) {
            return new Promise((resolve, reject) => {
                try {
                    ensureDBInitialized();
                    const tx = db.transaction([stepName], "readwrite");
                    const store = tx.objectStore(stepName);
                    const putReq = store.put(key); // Menyimpan seluruh objek key (yang sebenarnya adalah finalDraft)
                    putReq.onsuccess = () => resolve();
                    putReq.onerror = err => { console.error("Gagal menyimpan seluruh draft:", err); reject(err); };
                } catch (error) { reject(error); }
            });
        }

        // Logika asli untuk menyimpan pasangan key-value tunggal
        if (!reg || typeof reg !== 'string' || reg.trim() === '') return Promise.resolve();
        return new Promise((resolve, reject) => {
            try {
                ensureDBInitialized();
                const tx = db.transaction([stepName], "readwrite");
                const store = tx.objectStore(stepName);
                const getReq = store.get(reg);
                getReq.onsuccess = function(e) {
                    const data = e.target.result || { reg: reg };
                    data[key] = value;
                    const putReq = store.put(data);
                    putReq.onsuccess = () => resolve();
                    putReq.onerror = err => { console.error("Gagal menyimpan data:", err); reject(err); };
                };
                getReq.onerror = err => { console.error("Gagal mendapatkan draf:", err); reject(err); };
            } catch (error) { reject(error); }
        });
    }

    function getDraft(reg, stepName) {
        if (!reg) return Promise.resolve({});
        return new Promise((resolve) => {
            try {
                ensureDBInitialized();
                const tx = db.transaction([stepName], "readonly");
                const store = tx.objectStore(stepName);
                const getReq = store.get(reg);
                getReq.onsuccess = () => resolve(getReq.result || {});
                getReq.onerror = () => resolve({});
            } catch (error) { resolve({}); }
        });
    }

    async function getCombinedDraft(reg, stepNames = []) {
        if (!reg) return {};
        let combinedData = {};
        for (const stepName of stepNames) {
            const stepData = await getDraft(reg, stepName);
            combinedData = { ...combinedData, ...stepData };
        }
        return combinedData;
    }

    async function restoreDraftToForm(form, reg, relevantSteps, signaturePads = {}) {
        const data = await getCombinedDraft(reg, relevantSteps);
        if (!data || Object.keys(data).length === 0) return;

        Array.from(form.elements).forEach(el => {
            if (!el.name) return;
            let dataKey = el.name.endsWith('[]') ? el.name.replace('[]', '') : el.name;
            if (data[dataKey] === undefined) return;
            const value = data[dataKey];

            if (el.type === 'radio') el.checked = (el.value === value);
            else if (el.type === 'checkbox') el.checked = Array.isArray(value) ? value.includes(el.value) : (el.value === value || value === true);
            else if (el.tagName === 'SELECT') {
                el.value = value;
                el.dispatchEvent(new Event('change', { bubbles: true }));
            }
            else if (el.type !== 'file') el.value = value;
        });

        // Handle khusus untuk input array (tabel pupuk)
        form.querySelectorAll('input[name$="[]"]').forEach(el => {
            const name = el.name;
            // Untuk checkbox array, key yang disimpan adalah nama tanpa '[]'
            const dataKey = el.type === 'checkbox' ? name.replace('[]', '') : name; 

            if (data[dataKey] && Array.isArray(data[dataKey])) {
                const allInputsWithSameName = form.querySelectorAll(`[name="${name}"]`);
                allInputsWithSameName.forEach((input, index) => {
                    if (el.type === 'checkbox') {
                        input.checked = data[dataKey].includes(input.value);
                    } else {
                        if (data[dataKey][index] !== undefined) {
                            input.value = data[dataKey][index];
                        }
                    }
                });
            }
        });

        Object.keys(signaturePads).forEach(name => {
            const { pad } = signaturePads[name];
            if (data[name] && typeof pad.fromDataURL === 'function' && data[name]) {
                pad.fromDataURL(data[name]);
            } else {
                pad.clear();
            }
        });
    }

    // ==========================================================
    // FUNGSI BARU UNTUK MENYIMPAN SELURUH FORM SEKALIGUS
    // ==========================================================
    async function saveDraftFromForm(form, reg, stepName, signaturePads = {}) {
        const dataToSave = {};

        Array.from(form.elements).forEach(el => {
            // Abaikan file, button, dan input yang berakhiran [] (ditangani terpisah)
            if (!el.name || el.type === 'file' || el.type === 'button' || el.type === 'submit' || el.name.endsWith('[]')) return;

            if (el.type === 'radio') {
                if (el.checked) dataToSave[el.name] = el.value;
            } else if (el.type === 'checkbox') {
                // Checkbox tunggal disimpan sebagai boolean
                dataToSave[el.name] = el.checked;
            } else {
                dataToSave[el.name] = el.value;
            }
        });

        // Tangani input array (checkbox dan input text)
        form.querySelectorAll('input[name$="[]"]').forEach(el => {
            if (el.type === 'checkbox') {
                const groupName = el.name.replace('[]', '');
                const checkedValues = Array.from(form.querySelectorAll(`input[name="${el.name}"]:checked`)).map(cb => cb.value);
                dataToSave[groupName] = checkedValues;
            } else if (el.type === 'text' || el.type === 'number') {
                const allValues = Array.from(form.querySelectorAll(`input[name="${el.name}"]`)).map(i => i.value);
                dataToSave[el.name] = allValues;
            }
        });

        // Tambahkan data Tanda Tangan dari input tersembunyi
        Object.keys(signaturePads).forEach(name => {
            const inputElement = form.elements.namedItem(name);
            if (inputElement) {
                dataToSave[name] = inputElement.value;
            }
        });

        // 1. Dapatkan draf lama (penting untuk mempertahankan data yang tidak ada di form saat ini, misal lampiran tambahan)
        const oldDraft = await getDraft(reg, stepName);

        // 2. Gabungkan data baru dengan data lama (data baru akan menimpa yang lama)
        const finalDraft = {
            ...oldDraft,
            ...dataToSave,
            reg: reg // Pastikan kunci primary ada
        };

        // 3. Simpan seluruh objek draf ke IndexedDB
        // Menggunakan saveDraft dengan parameter yang dimodifikasi
        return saveDraft(reg, finalDraft, null, stepName);
    }

    function setupAutoSave(form, regProvider, stepName, keySourceInputName = null) {
        const handler = (e) => {
            const el = e.target;

            // Jika elemen yang diedit adalah sumber dari kunci registrasi, jangan lakukan apa-apa.
            if (el.name === keySourceInputName) {
                return;
            }

            const currentReg = (typeof regProvider === 'function') ? regProvider() : regProvider();
            if (!el.name || !currentReg) return;

            // Logika baru untuk membedakan grup input text dan grup checkbox
            if (el.name.endsWith('[]')) {
                if (el.type === 'checkbox') {
                    const groupName = el.name.replace('[]', '');
                    const checkedValues = Array.from(form.querySelectorAll(`input[name="${el.name}"]:checked`)).map(cb => cb.value);
                    saveDraft(currentReg, groupName, checkedValues, stepName);
                } else { // Asumsikan ini grup input text seperti tabel pupuk
                    const allValues = Array.from(form.querySelectorAll(`input[name="${el.name}"]`)).map(i => i.value);
                    saveDraft(currentReg, el.name, allValues, stepName);
                }
            }
            else if (el.type === 'radio') {
                if (el.checked) saveDraft(currentReg, el.name, el.value, stepName);
            } else if (el.type === 'checkbox') {
                saveDraft(currentReg, el.name, el.checked, stepName);
            } else if (el.type !== 'file') {
                saveDraft(currentReg, el.name, el.value, stepName);
            }
        };

        // Ensure the form is valid
        if (!form || !(form instanceof HTMLFormElement)) {
            console.error("Invalid form element passed to setupAutoSave:", form);
            return;
        }

        // Attach event listeners
        form.removeEventListener('input', handler);
        form.removeEventListener('change', handler);
        form.addEventListener('input', handler);
        form.addEventListener('change', handler);
    }

    function setupSignaturePad(pad, clearButton, regProvider, hiddenInputName, stepName) {
        const save = () => {
            const currentReg = (typeof regProvider === 'function') ? regProvider() : regProvider;
            const dataURL = pad.isEmpty() ? "" : pad.toDataURL();
            saveDraft(currentReg, hiddenInputName, dataURL, stepName);
            const hiddenInput = document.querySelector(`input[name='${hiddenInputName}']`);
            if (hiddenInput) hiddenInput.value = dataURL;
        };
        pad.addEventListener("endStroke", save);
        if (clearButton) {
            clearButton.addEventListener("click", () => {
                pad.clear();
                save();
            });
        }
    }

    // FUNGSI BARU 1: UNTUK MENDAPATKAN SEMUA KUNCI DRAF
    function getAllDraftKeys(stepName) {
        return new Promise((resolve, reject) => {
            try {
                ensureDBInitialized();
                const tx = db.transaction([stepName], "readonly");
                const store = tx.objectStore(stepName);
                const getReq = store.getAllKeys();
                getReq.onsuccess = () => resolve(getReq.result || []);
                getReq.onerror = (err) => { console.error("Gagal mendapatkan kunci draf:", err); reject(err); };
            } catch (error) {
                reject(error);
            }
        });
    }

    // FUNGSI BARU 2: UNTUK MENGHAPUS SELURUH DATABASE
    function deleteDatabase() {
        return new Promise((resolve, reject) => {
            if (db) {
                db.close();
            }
            const deleteRequest = indexedDB.deleteDatabase("DraftFormDB");
            deleteRequest.onsuccess = () => { console.log("Database berhasil dihapus."); resolve(); };
            deleteRequest.onerror = (err) => { console.error("Gagal menghapus database:", err); reject(err); };
            deleteRequest.onblocked = () => { console.warn("Penghapusan database terblokir."); reject("blocked"); };
        });
    }

    // FUNGSI BARU: MENGHAPUS SEMUA DATA DRAF UNTUK REG TERTENTU
    async function deleteAllDraftsForReg(reg) {
        if (!reg) return Promise.reject("REG tidak valid.");
        try {
            ensureDBInitialized();
            const storeNames = Array.from(db.objectStoreNames);
            const tx = db.transaction(storeNames, "readwrite");
            const promises = [];

            for (const storeName of storeNames) {
                const store = tx.objectStore(storeName);
                const request = store.delete(reg);
                promises.push(new Promise((resolve, reject) => {
                    request.onsuccess = resolve;
                    request.onerror = reject;
                }));
            }

            await Promise.all(promises);
            console.log(`Semua draf untuk REG ${reg} telah dihapus.`);
            return Promise.resolve();

        } catch (error) {
            console.error(`Gagal menghapus semua draf untuk REG ${reg}:`, error);
            return Promise.reject(error);
        }
    }

    async function renameAllDraftsForReg(oldReg, newReg) {
        if (!oldReg || !newReg) return Promise.reject("REG lama dan baru tidak valid.");

        try {
            ensureDBInitialized();
            const storeNames = Array.from(db.objectStoreNames);
            const tx = db.transaction(storeNames, "readwrite");
            let promises = [];

            for (const storeName of storeNames) {
                const store = tx.objectStore(storeName);

                // 1. Ambil data dengan kunci lama
                const getRequest = store.get(oldReg);

                const processPromise = new Promise((resolve, reject) => {
                    getRequest.onsuccess = () => {
                        const data = getRequest.result;
                        if (data) {
                            // 2. Hapus draf lama
                            store.delete(oldReg);

                            // 3. Ubah properti 'reg' di dalam objek data
                            data.reg = newReg;

                            // 4. Simpan kembali data yang sudah diubah (IndexedDB akan menggunakan keyPath 'reg' yang baru)
                            store.put(data);
                        }
                        resolve();
                    };
                    getRequest.onerror = (event) => reject(event.target.error);
                });
                promises.push(processPromise);
            }

            // Tunggu semua operasi get, delete, dan put selesai
            await Promise.all(promises);
            console.log(`Semua draf untuk REG ${oldReg} berhasil diubah menjadi ${newReg}.`);
            return Promise.resolve();

        } catch (error) {
            console.error(`Gagal mengubah nama draf dari ${oldReg} ke ${newReg}:`, error);
            return Promise.reject(error);
        }
    }

    // FUNGSI BARU: MENDAPATKAN SEMUA OBJEK DATA DARI SEBUAH STORE
    function getAllDrafts(storeName) {
        return new Promise((resolve, reject) => {
            try {
                ensureDBInitialized();
                const tx = db.transaction([storeName], "readonly");
                const store = tx.objectStore(storeName);
                const getReq = store.getAll(); // Menggunakan getAll() untuk mengambil seluruh data
                getReq.onsuccess = () => resolve(getReq.result || []);
                getReq.onerror = (err) => { console.error("Gagal mendapatkan semua draf:", err); reject(err); };
            } catch (error) {
                reject(error);
            }
        });
    }

    global.idb = { initDraft, saveDraft, getDraft, getCombinedDraft, restoreDraftToForm, setupAutoSave, setupSignaturePad, getAllDraftKeys, deleteDatabase, deleteAllDraftsForReg, getAllDrafts, renameAllDraftsForReg, saveDraftFromForm };
    // Tambahkan saveDraftFromForm di atas ^^^^^^^^^^^^^^^^^^^^^^^

})(window);