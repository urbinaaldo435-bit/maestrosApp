<?php foreach($maestros as $m): ?>
<div class="card">
    <img src="<?php echo $m->foto; ?>" alt="<?php echo $m->nombre; ?>">
    <h3><?php echo $m->nombre . ' ' . $m->apellido; ?></h3>
    <p>Area: <?php echo $m->grado; ?></p>
    <a href="index.php?id=<?php echo $m->id; ?>">Ver Detalle</a> | 
    <a href="index.php?accion=editar&id=<?php echo $m->id; ?>">Editar</a> | 
    <a href="index.php?accion=eliminar&id=<?php echo $m->id; ?>" onclick="return confirm('¿Eliminar maestro?')">Eliminar</a>
</div>
<?php endforeach; ?>
