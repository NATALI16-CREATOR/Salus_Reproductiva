<?php
include("conexion.php");

$mensaje = "";

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['guardar'])) {

    $nombre = strtoupper(trim($_POST['nombre'] ?? ''));
    $especialidad = strtoupper(trim($_POST['especialidad'] ?? ''));
    $telefono = trim($_POST['telefono'] ?? '');
    $correo = trim($_POST['correo'] ?? '');

    if ($nombre == "" || $especialidad == "") {
        $mensaje = "Completa los campos obligatorios";
    } else {

        $sql = "INSERT INTO medicos 
        (nombre, especialidad, telefono, correo)
        VALUES 
        ('$nombre','$especialidad','$telefono','$correo')";

        if (mysqli_query($conexion, $sql)) {
            $mensaje = "Médico registrado correctamente";
        } else {
            $mensaje = "Error al registrar médico: " . mysqli_error($conexion);
        }
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Registro de Médicos - AdolHealth</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="pacientes.css">
</head>
<body>

<header class="header">
    <h1>AdolHealth</h1>
    <nav>
        <a href="prin.html">Inicio</a>
    </nav>
</header>

<section class="form-section">
    <div class="form-container">
        <h2>Registro de Médicos</h2>
        <p>Ingresa los datos del médico</p>

        <?php if($mensaje != "") { ?>
            <div class="alert">
                <?php echo $mensaje; ?>
            </div>
        <?php } ?>

        <form method="POST" class="form-grid">

            <div class="input-group">
                <label>Nombre</label>
                <input type="text" name="nombre" placeholder="Nombre del médico" required>
            </div>

            <div class="input-group">
                <label>Especialidad</label>
                <input type="text" name="especialidad" placeholder="Especialidad" required>
            </div>

            <div class="input-group">
                <label>Teléfono</label>
                <input type="tel" name="telefono" placeholder="Teléfono">
            </div>

            <div class="input-group">
                <label>Correo</label>
                <input type="email" name="correo" placeholder="Correo electrónico">
            </div>

            <div class="full">
                <button type="submit" name="guardar" class="btn-form">
                    Guardar Médico
                </button>
            </div>

        </form>
    </div>
</section>

<footer>
    <p>© 2025 AdolHealth | Registro de Médicos</p>
</footer>

</body>
</html>
