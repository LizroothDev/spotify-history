<?php
    //Ejecutar la consulta a la SQL
    $sqlConsulta = $conn->query("SELECT 
        albumes.albumId, -- Agregamos el ID a la consulta
        artistas.nombre AS artista,
        artistas.genero,
        albumes.titulo AS album,
        albumes.lanzamiento,
        albumes.total_canciones
    FROM albumes
    INNER JOIN artistas ON albumes.artistaId = artistas.artistaId
    ORDER BY albumes.lanzamiento DESC;");
    
    // Verifica errores 
    if($sqlConsulta === false){
        die("Error de consulta SQL: " . $conn->error);
    }

    // Verifica si trajo datos
    if($sqlConsulta->num_rows === 0){
        echo "No se encontraron resultados en la tabla.";
    }
    else {
    ?>
    <table border="1" style="border-collapse: collapse; text-align: center; width: 65%; margin-top: 20px;">
        <thead>
            <tr style="background-color: #f2f2f2;">
                <th>ID</th> <th>Artista</th>
                <th>Género musical</th>
                <th>Álbum</th>
                <th>Año de Lanzamiento</th>
            </tr>
        </thead>
        <tbody>
        <?php 
        //El ciclo while recorre los resultados 
        while($fila = $sqlConsulta->fetch_assoc()){ 
            ?>
            <tr>
                <td><strong><?php echo $fila["albumId"]; ?></strong></td> <td><strong><?php echo $fila["artista"]; ?></strong></td>
                <td><?php echo $fila["genero"]; ?></td>
                <td><em><?php echo $fila["album"]; ?></em></td>
                <td><?php echo $fila["lanzamiento"]; ?></td>
            </tr>
            <?php
        } 
        ?>
        </tbody>
    </table>
    <?php
}
?>