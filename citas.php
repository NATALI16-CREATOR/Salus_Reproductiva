<?php
include("conexion.php");

$mensaje = "";

/* Obtener pacientes */
$pacientes = mysqli_query($conexion, "SELECT id_paciente, nombre FROM pacientes");

/* Obtener médicos */
$medicos = mysqli_query($conexion, "SELECT id_medico, nombre FROM medicos");

/* Guardar cita */
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['guardar'])) {

    $id_paciente = isset($_POST['id_paciente']) ? (int)$_POST['id_paciente'] : '';
    $id_medico = isset($_POST['id_medico']) ? (int)$_POST['id_medico'] : '';
    $fecha = $_POST['fecha'] ?? null;
    $hora = $_POST['hora'] ?? null;
    $motivo = strtoupper(trim($_POST['motivo'] ?? ''));
    $estado = $_POST['estado'] ?? 'PROGRAMADA';
    $recordatorio = $_POST['recordatorio_en'] ?? null;

    if ($id_paciente == "" || $id_medico == "" || $fecha == "" || $hora == "") {
        $mensaje = "Completa los campos obligatorios";
    } else {

        $sql = "INSERT INTO citas
        (id_paciente, id_medico, fecha, hora, motivo, estado, recordatorio_en)
        VALUES
        ('$id_paciente','$id_medico','$fecha','$hora',
         '$motivo','$estado','$recordatorio')";

        if (mysqli_query($conexion, $sql)) {
            $mensaje = "Cita registrada correctamente";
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
    <title>Registro de Citas - AdolHealth</title>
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
    </nav>
</header>

<section class="form-section">
<div class="form-container">

<h2>Registro de Citas</h2>
<p>Programa una nueva cita médica</p>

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

<div class="input-group">
<label>Hora</label>
<input type="time" name="hora" required>
</div>

<div class="input-group full">
<label>Motivo</label>
<input type="text" name="motivo" placeholder="Motivo de la cita">
</div>

<div class="input-group">
<label>Estado</label>
<select name="estado">
<option value="PROGRAMADA">Programada</option>
<option value="CANCELADA">Cancelada</option>
<option value="FINALIZADA">Finalizada</option>
</select>
</div>

<div class="input-group">
<label>Recordatorio</label>
<input type="datetime-local" name="recordatorio_en">
</div>

<div class="full">
<button type="submit" name="guardar" class="btn-form">
Guardar Cita
</button>
</div>

</form>

</div>
</section>

<footer>
<p>© 2025 AdolHealth | Registro de Citas</p>
</footer>

</body>
</html>
