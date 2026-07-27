<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

session_start();
include 'conn.php'; 

if($_SERVER['REQUEST_METHOD'] === 'POST'){
    $nombre = $_POST['nombre'];
    $contrasena_plana = $_POST['contrasena'];

    // Buscamos al usuario en la base de datos
    $stmt = $conn->prepare("SELECT * FROM usuarios WHERE nombre = ? ");
    $stmt->bind_param("s", $nombre);
    $stmt->execute();
    $resultado = $stmt->get_result();

    if ($resultado->num_rows > 0) {
        $fila = $resultado->fetch_assoc();

        // Verificamos si la contraseña coincide de verdad
        if ($contrasena_plana === $fila['pswd']) {
            
            // ASIGNACIÓN DE LA SESIÓN
           
            $_SESSION['usuario'] = $fila['nombre']; 
            $_SESSION['usrtype'] = $fila['usrtype'];
            $_SESSION['usrimg'] = $fila['usrimg'];
           
            // Redirección nativa por PHP
            header("Location: index.php");
            exit();
            
        } else {
            echo "<script>alert('Contraseña incorrecta en la base de datos.'); window.location.href='login.php';</script>";
            exit();
        }
    } else {
        echo "<script>alert('El usuario [ " . htmlspecialchars($nombre) . " ] no existe.'); window.location.href='login.php';</script>";
        exit();
    }
    $stmt->close();
} else {
    header("Location: login.php");
    exit();
}
$conn->close();
?>