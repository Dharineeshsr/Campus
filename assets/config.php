<?php
    $server = "localhost";
   
    $user = "dharineesh";
    $password = "dhari12345@";
    $db = "campus";
    
    $conn = mysqli_connect($server, $user, $password, $db);

    if (!$conn) {
        header('Location: ../errors/error.html');
        exit();
    }


?>