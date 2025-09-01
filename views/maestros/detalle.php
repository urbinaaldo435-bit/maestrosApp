<div class="card">
    <img src="<?php echo $maestro->foto; ?>" alt="<?php echo $maestro->nombre; ?>">
    <h2><?php echo $maestro->nombre . ' ' . $maestro->apellido; ?></h2>
    <p>Edad: <?php echo $maestro->edad; ?></p>
    <p>Area: <?php echo $maestro->grado; ?></p>
    <p>Teléfono: <?php echo $maestro->telefono; ?></p>
    <a href="index.php?accion=editar&id=<?php echo $maestro->id; ?>">Editar</a> | 
    <a href="index.php">Volver</a>
</div>
