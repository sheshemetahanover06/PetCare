<?php
include 'config.php';

$id = $_GET['id'];
mysqli_query($conn, "DELETE FROM pets WHERE pet_id='$id'");

header("Location: index.php");
