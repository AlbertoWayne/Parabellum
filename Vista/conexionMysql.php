<?php
    $dbInfo = "mysql:host=localhost; dbname=parabellum";
    $dbUser = "root";
    $dbPassword = "";
    try{
    //create a database connection with a PDO object
    $conexion = new PDO($dbInfo, $dbUser, $dbPassword);
    }
    catch(PDOException $e){
        $error_message = $e->getMessage();
        exit();
    }
?>
