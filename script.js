function konfirmasiHapus(event) {
    event.preventDefault();
    if (confirm("Yakin mau hapus menu kue ini?")) { window.location.href = event.currentTarget.getAttribute('href'); }
}
function cariBarang() {
    let input = document.getElementById("searchInput").value.toUpperCase();
    let tr = document.getElementById("tabelBarang").getElementsByTagName("tr");
    for (let i = 0; i < tr.length; i++) {
        let td = tr[i].getElementsByTagName("td")[1];
        if (td) tr[i].style.display = (td.textContent.toUpperCase().indexOf(input) > -1) ? "" : "none";     
    }
}
function hitungTotal() {
    let h = document.getElementById("inputHarga").value || 0;
    let s = document.getElementById("inputStok").value || 0;
    document.getElementById("labelTotal").innerHTML = "Estimasi Aset: Rp " + (h * s).toLocaleString('id-ID');
}