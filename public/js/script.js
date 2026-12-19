
// =================================
// RENTAL PLAYSTATION - JAVASCRIPT
// =================================

// Konfirmasi hapus data
function confirmDelete() {
    return confirm('Apakah kamu yakin ingin menghapus data ini?');
}

// Konfirmasi penyelesaian transaksi
function confirmFinish() {
    return confirm('Apakah transaksi ini akan diselesaikan?');
}

// Menampilkan pesan konfirmasi
function showNotification(message) {
    alert(message);
}

// Validasi form tanggal laporan
function validateReportForm() {
    const awal = document.getElementById('periode_awal');
    const akhir = document.getElementById('periode_akhir');

    if (!awal || !akhir) {
        return true;
    }

    if (awal.value === '' || akhir.value === '') {
        alert('Tanggal periode wajib diisi.');
        return false;
    }

    if (awal.value > akhir.value) {
        alert('Tanggal awal tidak boleh melebihi tanggal akhir.');
        return false;
    }

    return true;
}
