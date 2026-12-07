<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mis Canciones</title>
</head>
<body>
    <h1>Mis Canciones Favoritas</h1>
    <ul>
        <?php foreach ($canciones as $cancion): ?>
    <li><?php echo $cancion['titulo']."    ".$cancion['duracion']; ?> </li>
    <?php endforeach; ?>
    
    </ul>

</body>
</html>