<?php if(isset($editar) && $editar): ?>
<h2>Editar Maestro</h2>
<form action="index.php?accion=actualizar" method="POST" enctype="multipart/form-data">
    <input type="hidden" name="id" value="<?php echo $maestro->id; ?>">

    <label>Nombre:</label><br>
    <input type="text" name="nombre" value="<?php echo $maestro->nombre; ?>" required><br><br>

    <label>Apellido:</label><br>
    <input type="text" name="apellido" value="<?php echo $maestro->apellido; ?>" required><br><br>

    <label>Edad:</label><br>
    <input type="number" name="edad" value="<?php echo $maestro->edad; ?>" required><br><br>

    <label>Grado:</label><br>
    <select name="grado" required>
        <option value="Universitario" <?php if(isset($maestro) && $maestro->grado=='Universitario') echo 'selected'; ?>>Universitario</option>
    <option value="Secundario" <?php if(isset($maestro) && $maestro->grado=='Secundario') echo 'selected'; ?>>Secundario</option>
    <option value="Primario" <?php if(isset($maestro) && $maestro->grado=='Primario') echo 'selected'; ?>>Primario</option>
    </select><br><br>

    <label>Teléfono:</label><br>
    <input type="text" name="telefono" value="<?php echo $maestro->telefono; ?>" required><br><br>

    <label>Foto de Perfil:</label><br>
    <input type="file" name="foto" accept="image/*"><br>
    <small>Si no seleccionas una foto, se mantendrá la actual.</small><br><br>

    <button type="submit">Actualizar Maestro</button>
</form>
<a href="index.php">Volver</a>

<?php else: ?>
<h2>Agregar Nuevo Maestro</h2>
<form action="index.php?accion=guardar" method="POST" enctype="multipart/form-data">

    <label>Nombre:</label><br>
    <input type="text" name="nombre" required><br><br>

    <label>Apellido:</label><br>
    <input type="text" name="apellido" required><br><br>

    <label>Edad:</label><br>
    <input type="number" name="edad" required><br><br>

    <label>Grado:</label><br>
    <select name="grado" required>
        <option value="Universitario">Universitario</option>
        <option value="Secundario">Secundario</option>
        <option value="Primario">Primario</option>
    </select><br><br>

    <label>Teléfono:</label><br>
    <input type="text" name="telefono" required><br><br>

    <label>Foto de Perfil:</label><br>
    <input type="file" name="foto" accept="image/*"><br><br>

    <button type="submit">Agregar Maestro</button>
</form>
<a href="index.php">Volver</a>
<?php endif; ?>
