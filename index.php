<?php
session_start();

// 1. Verificación de sesión (Tu código original)
if (isset($_SESSION['usuario'])) {
    echo "Sesión iniciada: " . $_SESSION['usuario'] . "<br>";
    if (isset($_SESSION['usrimg']) && !empty($_SESSION['usrimg'])) {
        echo '<img src="' . $_SESSION['usrimg'] . '" alt="Usuario" width="100"><br>';
    }
    ?>
    <form action="closesession.php" method="post">
        <button type="submit">Cerrar sesión</button>
    </form>
    <?php
} else {
    ?>
    <script>
        alert("Acceso denegado, inicie sesión primero");
        window.location.replace("login.php");
    </script>
    <?php
    exit();
}

include 'conn.php'; 

//procesar si se subio la foto
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_FILES['fotoAlbum'])) {
    $albumId = $_POST['albumId'];
    $carpeta = "imgs/"; // Carpeta donde se guardarán las portadas

    $nombreArchivo = basename($_FILES['fotoAlbum']['name']);
    $rutaDestino = $carpeta . $nombreArchivo;

    // se mueve el archivo temporal a nuestra carpeta fisica
    if (move_uploaded_file($_FILES['fotoAlbum']['tmp_name'], $rutaDestino)) {
        
        // se hace el UPDATE en la base de datos usando el albumId
        $sqlUpdate = "UPDATE albumes SET img = ? WHERE albumId = ?";
        if ($stmtUpdate = $conn->prepare($sqlUpdate)) {
            $stmtUpdate->bind_param("si", $rutaDestino, $albumId);
            
            if ($stmtUpdate->execute()) {
                echo "<p style='color:green;'><b>¡Foto del álbum actualizada correctamente en la base de datos!</b></p>";
            } else {
                echo "<p style='color:red;'>Error al actualizar la base de datos.</p>";
            }
            $stmtUpdate->close();
        }
    } else {
        echo "<p style='color:red;'>Error al mover el archivo a la carpeta imgs/.</p>";
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>spotify-history</title>
</head>
<body>

    <h1>Bienvenido a tu historial de música</h1>
    <h3>Aquí encontrarás tus top artistas más escuchados</h3>
    
    <img src="https://i.pinimg.com/736x/34/ce/94/34ce94267e937f9287f0e07b728dfd3b.jpg" alt="Imagen" width="300" height="300">

    <h2>Buscar Álbum</h2>
    <form action="" method="GET">
        <input type="text" name="txtBuscar" placeholder="Nombre del álbum..." required value="<?php echo isset($_GET['txtBuscar']) ? $_GET['txtBuscar'] : ''; ?>">
        <button type="submit">Buscar</button>
    </form>

    <?php
    
    // MOSTRAR RESULTADOS Y FORMULARIO DE UPDATE

    if (isset($_GET['txtBuscar']) && !empty($_GET['txtBuscar'])) {
        $busqueda = $_GET['txtBuscar'];

        // Consulta uniendo albumes y artistas (Traemos albumId para poder hacer el update después)
        $sql = "SELECT al.albumId, al.titulo, al.img, ar.nombre AS artista 
                FROM albumes al 
                INNER JOIN artistas ar ON al.artistaId = ar.artistaId 
                WHERE al.titulo LIKE ?";
        
        if ($stmt = $conn->prepare($sql)) {
            $buscarLike = "%" . $busqueda . "%";
            $stmt->bind_param("s", $buscarLike);
            $stmt->execute();
            $resultado = $stmt->get_result();

            if ($resultado->num_rows > 0) {
                echo "<h3>Resultados:</h3>";
                
                while ($row = $resultado->fetch_assoc()) {
                    echo "<p><b>Álbum:</b> " . $row['titulo'] . "</p>";
                    echo "<p><b>Artista:</b> " . $row['artista'] . "</p>";
                    
                    // Si ya tiene foto asignada en la BD, la muestra
                    if (!empty($row['img'])) {
                        echo '<p>Foto actual:</p>';
                        echo '<img src="' . $row['img'] . '" alt="Portada" width="200"><br><br>';
                    } else {
                        echo "<p><i>Este álbum aún no tiene foto de portada.</i></p>";
                    }

                    // FORMULARIO PARA SUBIR/ACTUALIZAR LA FOTO DE ESTE ÁLBUM ESPECÍFICO                    ?>
                    <form action="" method="POST" enctype="multipart/form-data">
                        <input type="hidden" name="albumId" value="<?php echo $row['albumId']; ?>">
                        
                        <label>Seleccionar nueva foto de portada:</label>
                        <input type="file" name="fotoAlbum" accept="image/*" required>
                        <button type="submit">Actualizar Foto</button>
                    </form>
                    
                    <?php
                    echo "<hr>"; 
                }
            } else {
                echo "<p>No se encontró ningún álbum con ese nombre.</p>";
            }
            $stmt->close();
        }
    }
    ?>

</body>
</html>