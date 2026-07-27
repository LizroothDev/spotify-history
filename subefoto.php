<?php
    $carpeta ="imgs/";
    // comprobar si se llega con metodo post
    if($_SERVER['REQUEST_METHOD']==='POST'){
        if(isset($_FILES["foto"])){
            $nombre = basename($_FILES['foto']['name']);
            $rutaDestino = $carpeta . $nombre;

            if(move_uploaded_file($_FILES['foto']["tmp_name"], $rutaDestino)){
                echo "foto robada correctamente";
                echo "<img src= ' $rutaDestino ' >";

            }
        } else{
            echo "no se ha recibido imagen";
        }
    }
    else {
    ?>
    <!DOCTYPE html>
    <html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Sube foto</title>
    </head>
    <body>
        <form action="" method="post" enctype="multipart/form-data">
        <label>Seleccione la imagen a cargar</label>
        <!-- Accept es para filtrar el tipo de archivo admitido -->
        <input type="file" name="foto" id="foto" accept="image/*" require>
        <button type="submit">login</button>
        </form>
    </body>
    </html>
    <?php
    }
?>