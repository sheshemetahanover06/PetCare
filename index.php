<?php
include 'config.php';
$data = mysqli_query($conn, "SELECT * FROM pets");
?>
<!DOCTYPE html>
<html>
<head>
    <title>Data Hewan</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<h2>Data Hewan Peliharaan</h2>
<a href="tambah.php">+ Tambah Data</a>

<table>
    <tr>
        <th>ID</th>
        <th>Nama</th>
        <th>Jenis</th>
        <th>Ras</th>
        <th>Gender</th>
        <th>Aksi</th>
    </tr>

    <?php while($row = mysqli_fetch_assoc($data)) { ?>
    <tr>
        <td><?= $row['pet_id']; ?></td>
        <td><?= $row['name']; ?></td>
        <td><?= $row['species']; ?></td>
        <td><?= $row['breed']; ?></td>
        <td><?= $row['gender']; ?></td>
        <td>
            <a href="edit.php?id=<?= $row['pet_id']; ?>">Edit</a>
            <a href="hapus.php?id=<?= $row['pet_id']; ?>" onclick="return confirm('Yakin hapus?')">Hapus</a>
        </td>
    </tr>
    <?php } ?>
</table>

</body>
</html>
