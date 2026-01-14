<?php
include("conexion.php");

$mensaje = "";

/* Obtener citas */
$citas = mysqli_query($conexion, "
    SELECT c.id_cita, p.nombre AS paciente, m.nombre AS medico, c.fecha
    FROM citas c
    JOIN pacientes p ON c.id_paciente = p.id_paciente
    JOIN medicos m ON c.id_medico = m.id_medico
");

/* Obtener pacientes */
$pacientes = mysqli_query($conexion, "SELECT id_paciente, nombre FROM pacientes");

/* Obtener médicos */
$medicos = mysqli_query($conexion, "SELECT id_medico, nombre FROM medicos");

/* Guardar consulta */
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['guardar'])) {

    $id_cita = isset($_POST['id_cita']) ? (int)$_POST['id_cita'] : '';
    $id_paciente = isset($_POST['id_paciente']) ? (int)$_POST['id_paciente'] : '';
    $id_medico = isset($_POST['id_medico']) ? (int)$_POST['id_medico'] : '';
    $fecha = $_POST['fecha'] ?? null;

    $motivo = strtoupper(trim($_POST['motivo_consulta'] ?? ''));
    $signos_vitales = strtoupper(trim($_POST['signos_vitales'] ?? ''));
    $examen_fisico = strtoupper(trim($_POST['examen_fisico'] ?? ''));
    $diagnostico = strtoupper(trim($_POST['diagnostico'] ?? ''));
    $tratamiento = strtoupper(trim($_POST['tratamiento'] ?? ''));
    $receta = strtoupper(trim($_POST['receta'] ?? ''));
    $recomendaciones = strtoupper(trim($_POST['recomendaciones'] ?? ''));

    if ($id_cita == "" || $id_paciente == "" || $id_medico == "") {
        $mensaje = "Selecciona cita, paciente y médico";
    } else {

        $sql = "INSERT INTO consultas
        (id_cita, id_paciente, id_medico, fecha, motivo_consulta, signos_vitales,
         examen_fisico, diagnostico, tratamiento, receta, recomendaciones)
        VALUES
        ('$id_cita','$id_paciente','$id_medico','$fecha','$motivo',
         '$signos_vitales','$examen_fisico','$diagnostico',
         '$tratamiento','$receta','$recomendaciones')";

        if (mysqli_query($conexion, $sql)) {
            $mensaje = "Consulta registrada correctamente";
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
    <title>Registro de Consultas - AdolHealth</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="pacientes.css">
</head>
<body>

<header class="header">
    <h1>AdolHealth</h1>
    <nav>
        <a href="prin.html">Inicio</a>
        <a href="#">Pacientes</a>
        <a href="#">Médicos</a>
        <a href="#">Citas</a>
        <a href="#">Consultas</a>
    </nav>
</header>

<section class="form-section">
<div class="form-container">

<h2>Registro de Consulta</h2>
<p>Completa la información de la consulta médica</p>

<?php if($mensaje!=""){ ?>
<div class="alert"><?php echo $mensaje; ?></div>
<?php } ?>

<form method="POST" class="form-grid">

<!-- Cita -->
<div class="input-group full">
<label>Cita</label>
<select name="id_cita" required>
<option value="">Seleccione cita</option>
<?php while($c = mysqli_fetch_assoc($citas)) { ?>
<option value="<?= $c['id_cita'] ?>">
<?= "Cita #{$c['id_cita']} - {$c['paciente']} / {$c['medico']} ({$c['fecha']})" ?>
</option>
<?php } ?>
</select>
</div>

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
<select name="id_medico" required>
<option value="">Seleccione médico</option>
<?php while($m = mysqli_fetch_assoc($medicos)) { ?>
<option value="<?= $m['id_medico'] ?>">
<?= $m['nombre'] ?>
</option>
<?php } ?>
</select>
</div>

<div class="input-group">
<label>Fecha</label>
<input type="date" name="fecha" required>
</div>

<div class="input-group full">
<label>Motivo de la Consulta</label>
<input type="number" name="motivo_consulta">
</div>

<div class="input-group full">
<label>Signos Vitales</label>
<input type="text" name="signos_vitales">
</div>

<div class="input-group full">
<label>Examen Físico</label>
<textarea name="examen_fisico"></textarea>
</div>

<div class="input-group full">
<label>Diagnóstico</label>
<textarea name="diagnostico"></textarea>
</div>

<div class="input-group full">
<label>Tratamiento</label>
<textarea name="tratamiento"></textarea>
</div>

<div class="input-group full">
<label>Receta</label>
<textarea name="receta"></textarea>
</div>

<div class="input-group full">
<label>Recomendaciones</label>
<textarea name="recomendaciones"></textarea>
</div>

<div class="full">
<button type="submit" name="guardar" class="btn-form">
Guardar Consulta
</button>
</div>

</form>

</div>
</section>

<footer>
<p>© 2025 AdolHealth | Registro de Consultas</p>
</footer>

</body>
</html>
