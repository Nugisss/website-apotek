<h1>Selamat Datang Di Halaman Tambah Obat</h1>

<form action="/obat/store" method="post">
    @csrf
    <input type="text" name="a" id="" placeholder="Masukan Nama Obat">
    <input type="text" name="b" id="" placeholder="Masukan Deskripsi Obat">
    <input type="number" name="c" id="" placeholder="Masukan Harga Obat">
    <input type="date" name="d" id="">
    <button type="submit">Submit</button>
</form>