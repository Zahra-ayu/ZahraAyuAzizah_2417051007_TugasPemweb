<?php
include 'koneksi.php';

if (isset($_POST['tambah'])){
    $nama = mysqli_real_escape_string($conn, $_POST['nama']);
    $npm = mysqli_real_escape_string($conn, $_POST['npm']);
    mysqli_query($conn, "INSERT INTO mahasiswa (nama, npm) VALUES ('$nama', '$npm')");
    header("location: index.php");
    exit;
}

if (isset($_GET['hapus'])){
    $id = $_GET['hapus'];
    mysqli_query($conn, "DELETE FROM mahasiswa WHERE id='$id'");
    header("location: index.php");
    exit;
}

if (isset($_POST['update'])) {
    $id   = $_POST['id'];
    $nama = mysqli_real_escape_string($conn, $_POST['nama']);
    $npm  = mysqli_real_escape_string($conn, $_POST['npm']);

    mysqli_query($conn,
        "UPDATE mahasiswa
         SET nama='$nama',
             npm='$npm'
         WHERE id='$id'"
    );

    header("Location: index.php");
    exit;
}

/* AMBIL DATA EDIT */
$editData = null;

if (isset($_GET['edit'])) {
    $id = $_GET['edit'];

    $result = mysqli_query($conn,
        "SELECT * FROM mahasiswa
         WHERE id='$id'"
    );

    $editData = mysqli_fetch_assoc($result);
}


$data = mysqli_query($conn, "SELECT * FROM mahasiswa ORDER BY id DESC");

?>

<!DOCTYPE html>
<html>
    <head><title>CRUD Mahasiswa</title></head>
    <body>
    <h2>Data Mahasiswa</h2>

    <form method="POST">
        <input type="hidden"
           name="id"
           value="<?= $editData['id'] ?? '' ?>">

    Nama:
    <input type="text"
           name="nama"
           value="<?= $editData['nama'] ?? '' ?>"
           required>

    NPM:
    <input type="text"
           name="npm"
           value="<?= $editData['npm'] ?? '' ?>"
           required>

    <?php if ($editData): ?>
        <button type="submit" name="update">
            Update
        </button>
    <?php else: ?>
        <button type="submit" name="tambah">
            Tambah
        </button>
    <?php endif; ?>

    </form>
    <br>

    <table border="1" cellpadding="5">
        <tr><th>No</th><th>Nama</th><th>NPM</th><th colspan="2">Aksi</th></tr>
        <?php $no=1; while($row = mysqli_fetch_assoc($data)): ?>
        <tr>
            <td><?= $no++ ?></td>
            <td><?= htmlspecialchars($row['nama']) ?></td>
            <td><?= htmlspecialchars($row['npm']) ?></td>
        <td><a href="?edit=<?= $row['id'] ?>">Edit</a></td>
        <td><a href="?hapus=<?= $row['id'] ?>"onclick="return confirm('Hapus?')">Hapus</a></td>
        </tr>
        <?php endwhile; ?>
    </table>

    </body>
</html>