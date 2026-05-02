<?php
include_once "controllers/BukuController.php";
$controller = new BukuController();
$data = $controller->model->getAll();
?>

<style>
    body {
        font-family: 'Segoe UI', Arial, sans-serif;
        background-color: #f0f0f0; 
        margin: 0;
        padding: 40px;
        color: #444;
    }

    .wrapper {
        max-width: 950px;
        margin: auto;
        background: #ffffff;
        padding: 30px;
        border-radius: 12px;
        box-shadow: 0 5px 15px rgba(0,0,0,0.08);
    }

    h2 {
        text-align: center;
        color: #800000; /* Warna Maroon Utama */
        text-transform: uppercase;
        letter-spacing: 2px;
        margin-bottom: 5px;
    }

    .subtitle {
        text-align: center;
        color: #666;
        font-style: italic;
        margin-bottom: 30px;
        font-size: 1.1em;
    }

    .btn-tambah {
        display: inline-block;
        margin-bottom: 20px;
        padding: 10px 20px;
        background-color: #800000; /* Maroon */
        color: white;
        text-decoration: none;
        border-radius: 6px;
        font-weight: bold;
        transition: 0.3s;
    }

    .btn-tambah:hover {
        background-color: #a52a2a; /* Maroon agak terang saat hover */
    }

    table {
        width: 100%;
        border-collapse: collapse;
    }

    th {
        background-color: #800000; /* Header Maroon */
        color: white;
        padding: 15px;
        text-align: left;
    }

    td {
        padding: 12px 15px;
        border-bottom: 1px solid #eee;
    }

    tr:nth-child(even) {
        background-color: #f9f9f9;
    }

    .btn-edit { color: #3498db; text-decoration: none; font-weight: 600; }
    .btn-hapus { color: #e74c3c; text-decoration: none; font-weight: 600; margin-left: 10px; }
</style>

<div class="wrapper">
    <h2>Daftar Koleksi Buku</h2>
    <p class="subtitle">Perpustakaan Lentera Ilmu</p>

    <a href="views/tambah.php" class="btn-tambah">+ Tambah Buku Baru</a>

    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Judul Buku</th>
                <th>Kategori</th>
                <th>Penulis</th>
                <th style="text-align: center;">Aksi</th>
            </tr>
        </thead>
        <tbody>
            <?php 
            $no = 1;
            while($row = $data->fetch_assoc()) { ?>
            <tr>
                <td><?= $no++; ?></td>
                <td><strong><?= $row['judul_buku']; ?></strong></td>
                <td><?= $row['nama_kategori']; ?></td>
                <td><?= $row['nama_penulis']; ?></td>
                <td style="text-align: center;">
                    <a href="views/edit.php?id=<?= $row['id_buku']; ?>" class="btn-edit">Edit</a>
                    <a href="index.php?hapus=<?= $row['id_buku']; ?>" class="btn-hapus" onclick="return confirm('Hapus buku ini?')">Hapus</a>
                </td>
            </tr>
            <?php } ?>
        </tbody>
    </table>
</div>