<?php
include("conexion.php");

$mensaje = "";

/* Obtener pacientes */
$pacientes = mysqli_query($conexion, "SELECT id_paciente, nombre FROM pacientes");

/* Obtener médicos */
$medicos = mysqli_query($conexion, "SELECT id_medico, nombre FROM medicos");

/* Guardar vacuna / estudio */
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['guardar'])) {

    $id_paciente = $_POST['id_paciente'] ?? '';
    $realizado_por = isset($_POST['realizado_por']) ? (int)$_POST['realizado_por'] : '';
    $tipo = strtoupper(trim($_POST['tipo'] ?? ''));
    $descripcion = strtoupper(trim($_POST['descripcion'] ?? ''));
    $fecha = $_POST['fecha'] ?? null;
    $resultado = strtoupper(trim($_POST['resultado'] ?? ''));
    $archivo_resultado = strtoupper(trim($_POST['archivo_resultado'] ?? ''));

    if ($id_paciente == "" || $realizado_por == "") {
        $mensaje = "Selecciona paciente y médico";
    } else {

        $sql = "INSERT INTO vacunasestudios
        (id_paciente, tipo, descripcion, fecha, resultado, realizado_por, archivo_resultado)
        VALUES
        ('$id_paciente','$tipo','$descripcion','$fecha',
         '$resultado','$realizado_por','$archivo_resultado')";

        if (mysqli_query($conexion, $sql)) {
            $mensaje = "Registro guardado correctamente";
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
    <title>Vacunas y Estudios - AdolHealth</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="historial.css">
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

<h2>Registro de Vacunas y Estudios</h2>
<p>Control médico de vacunas y estudios realizados</p>

<?php if($mensaje!=""){ ?>
<div class="alert"><?php echo $mensaje; ?></div>
<?php } ?>

<form method="POST" class="form-grid">

<!-- Paciente -->
<div class="input-group">
<label>Paciente</label>
<select name="id_paciente" required>
<option value="">Seleccione paciente</option>
<?php while($p = mysqli_fetch_assoc($pacientes)) { ?>
<option value="<?= $p['id_paciente'] ?>">
<?= $p['nombre'] ?>
</option>
<?php } ?>
</select>
</div>

<!-- Médico -->
<div class="input-group">
<label>Médico</label>
<select name="realizado_por" required>
<option value="">Seleccione médico</option>
<?php while($m = mysqli_fetch_assoc($medicos)) { ?>
<option value="<?= $m['id_medico'] ?>">
<?= $m['nombre'] ?>
</option>
<?php } ?>
</select>
</div>

<div class="input-group">
<label>Tipo</label>
<input type="text" name="tipo" placeholder="Ej. Vacuna, Análisis">
</div>

<div class="input-group full">
<label>Descripción</label>
<textarea name="descripcion"></textarea>
</div>

<div class="input-group">
<label>Fecha</label>
<input type="date" name="fecha">
</div>

<div class="input-group">
<label>Resultado</label>
<input type="text" name="resultado">
</div>

<div class="input-group full">
<label>Resultado (Texto)</label>
<input type="text" name="archivo_resultado" placeholder="Ej. Negativo, Normal, Sin hallazgos">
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
<p>© 2025 AdolHealth</p>
</footer>

</body>
</html>
