<?php
include_once "../controllers/BukuController.php";
$controller = new BukuController();

if(isset($_POST['simpan'])) {
    $judul = $_POST['judul'];
    $kategori = $_POST['kategori'];
    $penulis = $_POST['penulis'];
    $controller->model->create($judul, $kategori, $penulis);
    header("Location: ../index.php");
}
?>

<style>
    body {
        font-family: 'Segoe UI', Arial, sans-serif;
        background-color: #f0f0f0;
        margin: 0;
        padding: 40px;
    }

    .wrapper {
        max-width: 450px;
        margin: auto;
        background: #ffffff;
        padding: 30px;
        border-radius: 12px;
        box-shadow: 0 5px 15px rgba(0,0,0,0.08);
    }

    h2 {
        color: #800000; /* Maroon */
        margin-bottom: 5px;
        text-align: center;
    }

    .subtitle {
        text-align: center;
        color: #666;
        font-style: italic;
        margin-bottom: 25px;
    }

    label {
        display: block;
        font-weight: bold;
        margin-bottom: 5px;
        color: #444;
    }

    input, select {
        width: 100%;
        padding: 10px;
        margin-bottom: 20px;
        border: 1px solid #ccc;
        border-radius: 5px;
    }

    button {
        background-color: #800000; /* Tombol Maroon */
        color: white;
        padding: 10px 20px;
        border: none;
        border-radius: 5px;
        cursor: pointer;
        font-weight: bold;
        width: 100%;
    }

    button:hover { background-color: #a52a2a; }

    .btn-batal {
        display: block;
        text-align: center;
        margin-top: 15px;
        color: #888;
        text-decoration: none;
    }
</style>

<div class="wrapper">
    <h2>Tambah Buku Baru</h2>
    <p class="subtitle">Perpustakaan Lentera Ilmu</p>
    
    <form method="POST">
        <label>Judul Buku:</label>
        <input type="text" name="judul" required>

        <label>Kategori:</label>
        <select name="kategori" required>
            <option value="">-- Pilih Kategori --</option>
            <option value="Fiksi">Fiksi</option>
            <option value="Sejarah">Sejarah</option>
            <option value="Teknologi">Teknologi</option>
        </select>

        <label>Nama Penulis:</label>
        <input type="text" name="penulis" required>

        <button type="submit" name="simpan">Simpan Koleksi</button>
        <a href="../index.php" class="btn-batal">Kembali ke Daftar</a>
    </form>
</div>