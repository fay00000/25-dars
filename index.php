<?php

include 'connect.php';

$students = $pdo->prepare("
    SELECT * FROM `students`
");

$students->execute();

// var_dump($students->fetch());

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-LN+7fdVzj6u52u30Kp6M/trliBMCMKTyK833zpbD+pXdCLuTusPj697FH4R/5mcr" crossorigin="anonymous">
    <title>Jadval</title>
</head>
<body>
    
<div class="container">
    <div class="row">
        <div class="col-12 text-center">
            <h1>Jadval</h1>
        </div>
        <div class="col-12 text-end mb-2">
            <a class="btn btn-warning btn-sm" href="create.php">Create</a>
        </div>
        <div class="col-12">
            <table class="table text-center">
                <thead>
                    <th>№</th>
                    <th>Name</th>
                    <th>Age</th>
                    <th>Address</th>
                    <th>Action</th>
                </thead>
                <tbody>
                    <?php while($student = $students->fetch()){ ?>
                    <tr>
                        <td><?=$student['id'] ?></td>
                        <td><?=$student['name'] ?></td>
                        <td><?=$student['age'] ?></td>
                        <td><?=$student['address'] ?></td>
                        <td>
                            <a onclick="return confirm('Tasdiqlang')" class="btn btn-danger btn-sm" href="delete.php?id=<?=$student['id'] ?>">Delete</a>
                        </td>
                    </tr>
                    <?php } ?>
                </tbody>
            </table>
        </div>
    </div>
</div>


<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/js/bootstrap.bundle.min.js" integrity="sha384-ndDqU0Gzau9qJ1lfW4pNLlhNTkCfHzAVBReH9diLvGRem5+R9g2FzA8ZGN954O5Q" crossorigin="anonymous"></script>
</body>
</html>