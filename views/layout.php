<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Gestión de Maestros</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 20px; background: #f0f0f0; }
        .card { background: #fff; padding: 15px; margin: 10px; border-radius: 8px; display: inline-block; width: 250px; vertical-align: top; box-shadow: 0px 0px 5px #ccc; }
        img { width: 100%; height: 150px; object-fit: cover; border-radius: 5px; }
        a { text-decoration: none; color: blue; }
        .search-form { margin-bottom: 20px; }
    </style>
</head>
<body>

<h1>Gestión de Maestros</h1>

<a href="index.php?accion=crear">Agregar Nuevo Maestro</a>

<div class="search-form">
    <form action="index.php" method="GET">
        <input type="text" name="buscar" placeholder="Buscar maestro...">
        <button type="submit">Buscar</button>
    </form>
</div>

<?php
if (isset($maestros)) {
    include 'maestros/listar.php';
} elseif (isset($maestro) && isset($editar) && $editar) {
    include 'maestros/crear.php';
} elseif (isset($maestro)) {
    include 'maestros/detalle.php';
} elseif (isset($resultados)) {
    include 'maestros/buscar.php';
} elseif (isset($crear)) {
    include 'maestros/crear.php';
}
?>

</body>
</html>
