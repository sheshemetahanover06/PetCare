<?php
include 'config.php';

$id = $_GET['id'];
$data = mysqli_query($conn, "SELECT * FROM pets WHERE pet_id='$id'");
$row = mysqli_fetch_assoc($data);

if (isset($_POST['update'])) {
    mysqli_query($conn, "UPDATE pets SET
        name='$_POST[name]',
        species='$_POST[species]',
        breed='$_POST[breed]',
        gender='$_POST[gender]'
        WHERE pet_id='$id'
    ");

    header("Location: index.php");
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Edit Hewan</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<h2>Edit Data Hewan</h2>

<form method="post">
    Nama Hewan
    <input type="text" name="name" value="<?= $row['name']; ?>" required>

    Jenis
    <input type="text" name="species" value="<?= $row['species']; ?>" required>

    Ras
    <input type="text" name="breed" value="<?= $row['breed']; ?>">

    Gender
    <select name="gender">
        <option value="Male" <?= $row['gender']=='Male'?'selected':''; ?>>Male</option>
        <option value="Female" <?= $row['gender']=='Female'?'selected':''; ?>>Female</option>
    </select>

    <button type="submit" name="update">Update</button>
</form>

</body>
</html>
