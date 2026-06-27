<?php
// configuracion de la base de datos
    $host = "localhost:3307";    // Nombre del servidor mencionamos tambien el puerto al que se cambio
    $user = "root";    // Nombre de usuario de la base de datos
    $password = "";   // Contraseña de la base de datos
    $database = "spotify-history";    // Nombre de la base de datos

// Crear conexion
    $conn = new mysqli($host, $user, $password, $database);

// verificar conexion
    if ($conn->connect_error){
        die("connection failed: ".$conn->connect_error);
    }
//Establecer conexion a la base de datos 
    $conn->set_charset("utf8mb4"); //Establecer conjunto de caracteres a UTF -8

// echo "Connected successfully to the database / La conexion se ha establecido correctamente"; 

?>