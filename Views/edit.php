<?php
include_once "../controllers/PerpustakaanController.php";
$controller = new PerpustakaanController();

[span_22](start_span)$id = $_GET['id'];[span_22](end_span)
[span_23](start_span)$data = $controller->model->getById($id);[span_23](end_span)
[span_24](start_span)$row = $data->fetch_assoc();[span_24](end_span)

if (isset($_POST['update'])) {
    [span_25](start_span)$controller->model->update($id, $_POST['nama'], $_POST['kategori']);[span_25](end_span)
    [span_26](start_span)header("Location: ../index.php");[span_26](end_span)
}
?>
<h2>Edit Data Perpustakaan</h2>
<form method="POST">
    Kategori: <input type="text" name="kategori" value="<?= $row['nama']; ?>"><br><br>
    Penulis: <input type="text" name="penulis" value="<?= $row['jurusan']; ?>"><br><br>
    <button type="submit" name="update">Update</button>
</form>