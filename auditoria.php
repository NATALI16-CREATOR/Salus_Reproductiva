<?php
include("conexion.php");

$mensaje = "";

/* Obtener usuarios para relacionar */
$usuarios = mysqli_query($conexion, "SELECT id_usuarios, nombre_usuario FROM usuarios");

/* Guardar auditoría */
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['guardar'])) {

    $id_usuario = isset($_POST['id_usuario']) ? (int)$_POST['id_usuario'] : '';
    $accion = strtoupper(trim($_POST['accion'] ?? ''));
    $detalles = strtoupper(trim($_POST['detalles'] ?? ''));
    $fecha_hora = $_POST['fecha_hora'] ?? null;

    if ($id_usuario == "" || $accion == "") {
        $mensaje = "Selecciona usuario y acción";
    } else {

        $sql = "INSERT INTO auditoria
        (id_usuario, accion, detalles, fecha_hora)
        VALUES
        ('$id_usuario','$accion','$detalles','$fecha_hora')";

        if (mysqli_query($conexion, $sql)) {
            $mensaje = "Registro de auditoría guardado correctamente";
        } else {
            $mensaje = "Error: " . mysqli_error($conexion);
        }
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Auditoría del Sistema - AdolHealth</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="auditoria.css">
</head>
<body>

<header class="header">
    <h1>AdolHealth</h1>
    <nav>
        <a href="prin.html">Inicio</a>
        <a href="#">Usuarios</a>
        <a href="#">Auditoría</a>
    </nav>
</header>

<section class="form-section">
<div class="form-container">

<h2>Registro de Auditoría</h2>
<p>Control y seguimiento de acciones del sistema</p>

<?php if($mensaje!=""){ ?>
<div class="alert"><?php echo $mensaje; ?></div>
<?php } ?>

<form method="POST" class="form-grid">

<!-- Usuario -->
<div class="input-group">
<label>Usuario</label>
<select name="id_usuario" required>
<option value="">Seleccione usuario</option>
<?php while($u = mysqli_fetch_assoc($usuarios)) { ?>
<option value="<?= $u['id_usuarios'] ?>">
<?= $u['nombre_usuario'] ?>
</option>
<?php } ?>
</select>
</div>

<!-- Acción -->
<div class="input-group">
<label>Acción</label>
<input type="text" name="accion" placeholder="Ej. ALTA, MODIFICACIÓN" required>
</div>

<!-- Detalles -->
<div class="input-group full">
<label>Detalles</label>
<textarea name="detalles" placeholder="Descripción detallada"></textarea>
</div>

<!-- Fecha y hora -->
<div class="input-group full">
<label>Fecha y Hora</label>
<input type="datetime-local" name="fecha_hora" required>
</div>

<div class="full">
<button type="submit" name="guardar" class="btn-form">
Guardar Registro
</button>
</div>

</form>

</div>
</section>

<footer>
<p>© 2025 AdolHealth | Auditoría del Sistema</p>
</footer>

</body>
</html>
