/* SmartFinder - skrip halaman google-login */
function toggleCustom() {
    const el = document.getElementById('customForm');
    if (!el) return;
    el.style.display = el.style.display === 'none' ? 'block' : 'none';
}

function submitCustom() {
    const nama = document.getElementById('inputNama').value.trim();
    const email = document.getElementById('inputEmail').value.trim();
    if (!nama || !email) {
        alert('Nama dan email harus diisi.');
        return;
    }
    document.getElementById('customNama').value = nama;
    document.getElementById('customEmail').value = email;
    document.getElementById('customGoogleForm').submit();
}
