<?php

include 'connect.php';

if(isset($_POST['submit'])){

    $name = $_POST['name'];
    $age = $_POST['age'];
    $address = $_POST['address'];

    $students = $pdo->prepare("
        INSERT INTO `students`
        (`name`, `age`, `address`) 
        VALUES 
        ('$name', '$age', '$address');
    ");

    if($students->execute()){
       header('Location: index.php');
    }
}



// var_dump($students->fetch());

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-LN+7fdVzj6u52u30Kp6M/trliBMCMKTyK833zpbD+pXdCLuTusPj697FH4R/5mcr" crossorigin="anonymous">
    <title>Document</title>
</head>

<body>


    <div class="container">
        <div class="row">
            <div class="col-12 text-center">
                <h2 class="font-monospace">Create Student</h2>
            </div>
            <div class="col-12 text-end">
                <a class="btn btn-warning btn-sm" href="index.php">Back</a>
            </div>
            <div class="col-12">
                <form action="create.php" method="post">
                    <div class="mb-3">
                        <label class="form-label" for="username">Name</label>
                        <input class="form-control" type="text" id="username" name="name" placeholder="Enter">
                    </div>
                    <div class="mb-3">
                        <label class="form-label" for="age">Age</label>
                        <input class="form-control" type="number" id="age" name="age" placeholder="Enter">
                    </div>
                    <div class="mb-3">
                        <label class="form-label" for="address">Address</label>
                        <input class="form-control" type="text" id="address" name="address" placeholder="Enter">
                    </div>
                    <div class="mb-3">
                        <button name="submit" class="btn btn-success btn-sm">Create</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-ndDqU0Gzau9qJ1lfW4pNLlhNTkCfHzAVBReH9diLvGRem5+R9g2FzA8ZGN954O5Q"
        crossorigin="anonymous"></script>
</body>

</html>