<?php
include 'config.php';

if (isset($_POST['simpan'])) {
    mysqli_query($conn, "INSERT INTO pets (owner_id, name, species, breed, gender, birth_date)
    VALUES (
        '$_POST[owner_id]',
        '$_POST[name]',
        '$_POST[species]',
        '$_POST[breed]',
        '$_POST[gender]',
        '$_POST[birth_date]'
    )");

    header("Location: index.php");
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Tambah Hewan</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<h2>Tambah Data Hewan</h2>

<form method="post">
    Owner ID
    <input type="number" name="owner_id" required>

    Nama Hewan
    <input type="text" name="name" required>

    Jenis
    <input type="text" name="species" required>

    Ras
    <input type="text" name="breed">

    Gender
    <select name="gender">
        <option value="Male">Male</option>
        <option value="Female">Female</option>
    </select>

    Tanggal Lahir
    <input type="date" name="birth_date">

    <button type="submit" name="simpan">Simpan</button>
</form>

</body>
</html>
