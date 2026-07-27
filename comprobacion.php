<?php
session_start();
$userType = $_SESSION['usrtype'];
$usrimg = $_SESSION['usrimg'];

echo "Tipo de usuario: " . $userType . "<br>";
switch ($userType) {
    case 'root':
        echo "bienvenido root";
        echo '<img src= "'. $usrimg .'"  alt = "" width="10%">';
        break;
    case 'Docente':
        echo "Bienvenido teacher";
        echo '<img src= "'. $usrimg .'" alt = "" width="10%">';

        break;
    case 'student':
        echo "Bienvenido student";
        break;
    default:
        echo "tipo de usuario no reconocido";
        break;
}
?>