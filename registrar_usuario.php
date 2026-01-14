<?php
include("conexion.php");

$mensaje = "";

/* Obtener roles */
$roles = mysqli_query($conexion, "SELECT id_rol, nombre FROM rol");

/* Guardar usuario */
if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST['guardar'])) {

    $nombre_usuario = trim($_POST['nombre_usuario'] ?? '');
    $nombre_completo = strtoupper(trim($_POST['nombre_completo'] ?? ''));
    $correo = trim($_POST['correo'] ?? '');

    /* HASH REAL DE CONTRASEÑA */
    $password_hash = password_hash($_POST['pasword_hash'], PASSWORD_DEFAULT);

    $id_rol = $_POST['id_rol'] ?? '';

    /* Checkbox */
    $activo = isset($_POST['activo']) ? 1 : 0;

    if ($id_rol == "") {
        $mensaje = "Selecciona un rol";
    } else {

        $sql = "INSERT INTO usuarios
        (nombre_usuario, nombre_completo, correo, pasword_hash, id_rol, activo)
        VALUES
        ('$nombre_usuario','$nombre_completo','$correo',
         '$password_hash','$id_rol','$activo')";

        if (mysqli_query($conexion, $sql)) {
            $mensaje = "Usuario guardado correctamente";
        } else {
            $mensaje = "Error al guardar usuario: " . mysqli_error($conexion);
        }
    }
}
?>


<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Registrar Usuario - AdolHealth</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="registrar.css">
</head>
<body class="login-bg">

<div class="container d-flex justify-content-center align-items-center vh-100">
<div class="login-card p-5 shadow">

<h2 class="text-center fw-bold login-title mb-1">AdolHealth</h2>
<p class="text-center text-muted mb-4">Registro de nuevo usuario</p>

<?php if($mensaje!=""){ ?>
<div class="alert alert-info text-center">
<?php echo $mensaje; ?>
</div>
<?php } ?>

<form method="POST" action="">

<label class="form-label mt-2">Nombre de Usuario</label>
<input type="text" name="nombre_usuario" class="form-control input-rounded" required>

<label class="form-label mt-3">Nombre Completo</label>
<input type="text" name="nombre_completo" class="form-control input-rounded" required>

<label class="form-label mt-3">Correo Electrónico</label>
<input type="email" name="correo" class="form-control input-rounded" required>

<label class="form-label mt-3">Contraseña</label>
<input type="password" name="pasword_hash" class="form-control input-rounded" required>

<label class="form-label mt-3">Rol del Usuario</label>
<select name="id_rol" class="form-select" required>
<option value="">Seleccione</option>
<?php while($r = mysqli_fetch_assoc($roles)){ ?>
<option value="<?= $r['id_rol'] ?>">
<?= $r['nombre'] ?>
</option>
<?php } ?>
</select>

<div class="form-check mt-3">
<input class="form-check-input" type="checkbox" name="activo" checked>
<label class="form-check-label">Usuario Activo</label>
</div>

<button type="submit" name="guardar" class="btn login-btn w-100 mt-4">
Registrar Usuario
</button>

<a href="index.php" class="btn register-btn w-100 mt-3">
Volver al inicio
</a>

</form>

</div>
</div>

</body>
</html>
