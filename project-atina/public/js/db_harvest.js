// public/js/db_harvest.js

// Konfigurasi Database
const DB_NAME = 'atina_harvest_db';
const DB_VERSION = 1;
const STORE_NAME = 'harvest_outbox'; // 'Kotak keluar' untuk data panen

let db;

// 1. Membuka (atau membuat) Database
const openDB = () => {
    return new Promise((resolve, reject) => {
        // Cek apakah IndexedDB didukung browser
        if (!window.indexedDB) {
            reject("Browser Anda tidak mendukung IndexedDB. Mohon gunakan Chrome atau Firefox terbaru.");
            return;
        }

        const request = window.indexedDB.open(DB_NAME, DB_VERSION);

        request.onerror = (event) => {
            console.error("Database error:", event.target.error);
            reject("Gagal membuka database offline.");
        };

        // Event ini hanya jalan sekali saat database PERTAMA KALI dibuat
        // atau saat versinya naik. Di sinilah kita buat 'tabel' (object store).
        request.onupgradeneeded = (event) => {
            const db = event.target.result;
            // Buat object store 'harvest_outbox' dengan 'id' sebagai primary key otomatis
            if (!db.objectStoreNames.contains(STORE_NAME)) {
                db.createObjectStore(STORE_NAME, { keyPath: 'offline_id', autoIncrement: true });
                console.log(`Object store '${STORE_NAME}' berhasil dibuat.`);
            }
        };

        request.onsuccess = (event) => {
            db = event.target.result;
            console.log("Database offline berhasil dibuka.");
            resolve(db);
        };
    });
};

// 2. Menyimpan Data Panen ke Offline Storage
const saveHarvestOffline = async (data) => {
    try {
        const db = await openDB();
        const tx = db.transaction(STORE_NAME, 'readwrite');
        const store = tx.objectStore(STORE_NAME);

        // Tambahkan timestamp agar kita tahu kapan data ini disimpan
        data.created_at_offline = new Date().toISOString();

        const request = store.add(data);

        return new Promise((resolve, reject) => {
            request.onsuccess = () => {
                console.log("Data panen berhasil disimpan offline!");
                resolve(true);
            };
            request.onerror = () => {
                console.error("Gagal menyimpan data offline:", request.error);
                reject("Gagal menyimpan data. Memori perangkat mungkin penuh.");
            };
        });
    } catch (error) {
        console.error(error);
        throw error; // Lempar error agar bisa ditangkap di UI
    }
};

// 3. Mengambil SEMUA Data Panen Offline (Untuk Sinkronisasi)
const getAllOfflineHarvests = async () => {
    try {
        const db = await openDB();
        const tx = db.transaction(STORE_NAME, 'readonly');
        const store = tx.objectStore(STORE_NAME);
        const request = store.getAll();

        return new Promise((resolve, reject) => {
            request.onsuccess = () => resolve(request.result);
            request.onerror = () => reject(request.error);
        });
    } catch (error) {
        return []; // Jika error, kembalikan array kosong
    }
};

// 4. Menghapus Data Offline (Dipanggil setelah sukses sync ke server)
const deleteOfflineHarvest = async (offlineId) => {
    try {
        const db = await openDB();
        const tx = db.transaction(STORE_NAME, 'readwrite');
        const store = tx.objectStore(STORE_NAME);
        const request = store.delete(offlineId);

        return new Promise((resolve, reject) => {
            request.onsuccess = () => resolve(true);
            request.onerror = () => reject(request.error);
        });
    } catch (error) {
        console.error("Gagal menghapus data offline:", error);
    }
};
