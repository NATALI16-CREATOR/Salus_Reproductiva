<?php
include("conexion.php");

$mensaje = "";

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['guardar'])) {

    $nombre = trim($_POST['nombre'] ?? '');
    $descripcion = strtoupper(trim($_POST['descripcion'] ?? ''));

    if ($nombre == "" || $descripcion == "") {
        $mensaje = "Completa los campos obligatorios";
    } else {

        $sql = "INSERT INTO rol (nombre, descripcion)
                VALUES ('$nombre','$descripcion')";

        if (mysqli_query($conexion, $sql)) {
            $mensaje = "Rol guardado correctamente";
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
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Roles - AdolHealth</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="roles.css">
</head>

<body class="roles-bg">

<div class="container d-flex justify-content-center align-items-center vh-100">
    <div class="roles-card p-5 shadow">

        <h2 class="text-center fw-bold roles-title mb-1">AdolHealth</h2>
        <p class="text-center text-muted mb-4">Registro de Roles</p>

        <!-- MENSAJE -->
        <?php if($mensaje!=""){ ?>
            <div class="alert alert-info text-center">
                <?php echo $mensaje; ?>
            </div>
        <?php } ?>

        <!-- FORMULARIO CORREGIDO -->
        <form method="POST" action="">

            <label for="nombre" class="form-label mt-3">Nombre:</label>
            <input type="text" id="nombre" name="nombre" class="form-control input-rounded" required>

            <label for="descripcion" class="form-label mt-3">Descripción:</label>
            <textarea id="descripcion" name="descripcion" class="form-control input-rounded" rows="3" required></textarea>

            <button type="submit" name="guardar" class="btn roles-btn w-100 mt-4">
                Guardar Rol
            </button>

            <a href="registrar_usuario.php" class="btn roles-btn-sec w-100 mt-3">
                Registrar
            </a>

        </form>

    </div>
</div>

</body>
</html>
