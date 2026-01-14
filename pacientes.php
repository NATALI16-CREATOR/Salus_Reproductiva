<?php
include("conexion.php");

$mensaje = "";

/* Función para validar CURP */
function validarCURP($curp){
    return preg_match("/^[A-Z]{4}[0-9]{6}[HM][A-Z]{5}[0-9A-Z]{2}$/", $curp);
}

/* Procesar formulario */
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['guardar'])) {

    $nombre = strtoupper(trim($_POST['nombre'] ?? ''));
    $apellido_paterno = strtoupper(trim($_POST['apellido_paterno'] ?? ''));
    $apellido_materno = strtoupper(trim($_POST['apellido_materno'] ?? ''));
    $curp = strtoupper(trim($_POST['curp'] ?? ''));
    $fecha_nacimiento = $_POST['fecha_nacimiento'] ?? '';
    $genero = strtoupper(trim($_POST['genero'] ?? ''));
    $telefono = trim($_POST['telefono'] ?? '');
    $direccion = strtoupper(trim($_POST['direccion'] ?? ''));

    if (!validarCURP($curp)) {
        $mensaje = "CURP inválida";
    } else {

        $sql = "INSERT INTO pacientes 
        (nombre, apellido_paterno, apellido_materno, curp, fecha_nacimiento, genero, telefono, direccion)
        VALUES 
        ('$nombre','$apellido_paterno','$apellido_materno','$curp','$fecha_nacimiento','$genero','$telefono','$direccion')";

       if (mysqli_query($conexion, $sql)) {
    $mensaje = "Paciente registrado correctamente";
} else {
    $mensaje = "Error al registrar paciente: " . mysqli_error($conexion);
}

    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Registro de Pacientes - AdolHealth</title>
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
        <h2>Registro de Pacientes</h2>
        <p>Completa los datos correctamente</p>

        <?php if($mensaje != "") { ?>
            <div class="alert">
                <?php echo $mensaje; ?>
            </div>
        <?php } ?>

        <form method="POST" class="form-grid">

            <div class="input-group">
                <label>Nombre</label>
                <input type="text" name="nombre" required>
            </div>

            <div class="input-group">
                <label>Apellido Paterno</label>
                <input type="text" name="apellido_paterno" required>
            </div>

            <div class="input-group">
                <label>Apellido Materno</label>
                <input type="text" name="apellido_materno">
            </div>

            <div class="input-group">
                <label>CURP</label>
                <input type="text" name="curp" maxlength="18" required>
            </div>

            <div class="input-group">
                <label>Fecha de Nacimiento</label>
                <input type="date" name="fecha_nacimiento" required>
            </div>

            <div class="input-group">
                <label>Género</label>
                <select name="genero" required>
                    <option value="">Seleccionar</option>
                    <option value="H">Hombre</option>
                    <option value="M">Mujer</option>
                </select>
            </div>

            <div class="input-group">
                <label>Teléfono</label>
                <input type="tel" name="telefono">
            </div>

            <div class="input-group full">
                <label>Dirección</label>
                <input type="text" name="direccion">
            </div>

            <div class="full">
                <button type="submit" name="guardar" class="btn-form">
                    Guardar Paciente
                </button>
            </div>

        </form>
    </div>
</section>

<footer>
    <p>© 2025 AdolHealth | Registro de Pacientes</p>
</footer>

</body>
</html>
