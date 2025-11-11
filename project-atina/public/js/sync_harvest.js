// public/js/sync_harvest.js

// Pastikan db_harvest.js sudah dimuat sebelumnya!

/**
 * Fungsi utama untuk menjalankan sinkronisasi
 */
async function runHarvestSync() {
    // Cek koneksi internet dulu
    if (!navigator.onLine) {
        console.log("📴 Offline. Sinkronisasi ditunda.");
        return;
    }

    console.log("🔄 Memulai proses sinkronisasi panen...");

    try {
        // 1. Ambil semua data dari 'Gudang' IndexedDB
        const offlineDataList = await getAllOfflineHarvests();

        if (offlineDataList.length === 0) {
            console.log("✅ Tidak ada data pending untuk disinkronisasi.");
            return;
        }

        console.log(`📦 Menemukan ${offlineDataList.length} data pending. Mengirim ke server...`);

        // Tampilkan notifikasi kecil (toast) jika ada library toast (opsional)
        // alert("Koneksi ditemukan! Menyinkronkan data panen...");

        // 2. Loop dan kirim satu per satu
        for (const data of offlineDataList) {
            await sendDataToServer(data);
        }

        console.log("🎉 Sinkronisasi selesai!");

    } catch (error) {
        console.error("❌ Error saat sinkronisasi:", error);
    }
}

/**
 * Fungsi pengirim data satuan ke server
 */
async function sendDataToServer(offlineData) {
    // Ambil ID Tambak untuk membentuk URL yang benar
    // Ingat route kita: /harvest/ponds/{pond}/store-statement
    const pondId = offlineData.pond_id;
    if (!pondId) {
        console.error("Data korup: tidak ada pond_id", offlineData);
        return;
    }

    const url = `/harvest/ponds/${pondId}/store-statement`;

    try {
        // Perlu convert object offlineData kembali ke format yang dikenali server (JSON atau FormData)
        // Kita pakai JSON agar lebih rapi.
        const response = await fetch(url, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'Accept': 'application/json',
                // PENTING: Kita butuh CSRF Token Laravel!
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
            },
            body: JSON.stringify(offlineData)
        });

        const result = await response.json();

        if (response.ok && result.status === 'success') {
            console.log(`✅ Data untuk Pond ID ${pondId} terkirim! Menghapus dari lokal...`);
            // 3. SUKSES? Hapus dari IndexedDB agar tidak dikirim ulang
            await deleteOfflineHarvest(offlineData.offline_id);
        } else {
            console.error(`⚠️ Gagal mengirim data Pond ID ${pondId}:`, result.message);
            // Jangan dihapus dulu, biar dicoba lagi nanti
        }

    } catch (networkError) {
        console.error("❌ Network error saat mengirim ke server:", networkError);
    }
}

// ============================================================
// EVENT LISTENER (Kapan sync dijalankan?)
// ============================================================

// 1. Saat halaman pertama kali dimuat (jika langsung online)
document.addEventListener("DOMContentLoaded", runHarvestSync);

// 2. Saat browser mendeteksi perpindahan dari Offline -> Online
window.addEventListener('online',  () => {
    console.log("📶 Koneksi kembali! Menjalankan sinkronisasi...");
    runHarvestSync();
});
