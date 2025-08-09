<?php

include 'connect.php';

$id = $_GET['id'];

$pdoStatement = $pdo->prepare("
    DELETE FROM `students` WHERE id='$id'
");

if ($pdoStatement->execute()) {
    header('Location: index.php');
}
