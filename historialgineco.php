<?php
include("conexion.php");

$mensaje = "";

/* Pacientes */
$pacientes = mysqli_query($conexion, 
    "SELECT id_paciente, nombre FROM pacientes"
);

/* Métodos anticonceptivos (NOMBRE REAL DE LA TABLA) */
$metodos = mysqli_query($conexion, 
    "SELECT id_metodo, nombre FROM metodosanticonceptivos"
);

/* Guardar historial ginecológico */
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['guardar'])) {

    $id_paciente = $_POST['id_paciente'] ?? '';

    $monarquia = $_POST['monarquia'] ?: NULL;
    $menopausia = $_POST['menopausia'] ?: NULL;
    $ciclos_regulares = $_POST['ciclos_regulares'] ?? NULL;
    $duracion_ciclo_dias = $_POST['duracion_ciclo_dias'] ?: NULL;
    $dolor_menstrual = $_POST['dolor_menstrual'] ?? 0;
    $embarazo = $_POST['embarazo'] ?? 0;
    $partos = $_POST['partos'] ?? 0;
    $cesareas = $_POST['cesareas'] ?? 0;
    $abortos = $_POST['abortos'] ?? 0;

    /* TRATAMIENTO CORRECTO DE LA FK */
    $metodo_anticonceptivo_actual =
        empty($_POST['metodo_anticonceptivo_actual'])
        ? NULL
        : $_POST['metodo_anticonceptivo_actual'];

    $ultima_citologia = $_POST['ultima_citologia'] ?: NULL;
    $notas = strtoupper(trim($_POST['notas'] ?? ''));

    if ($id_paciente == "") {
        $mensaje = "Selecciona un paciente";
    } else {

        $sql = "INSERT INTO hitorialgineologico
        (id_paciente, monarquia, menopausia, ciclos_regulares, duracion_ciclo_dias,
         dolor_menstrual, embarazo, partos, cesareas, abortos,
         metodo_anticonceptivo_actual, ultima_citologia, notas)
        VALUES (
        '$id_paciente',
        ".($monarquia===NULL?"NULL":"'$monarquia'").",
        ".($menopausia===NULL?"NULL":"'$menopausia'").",
        ".($ciclos_regulares===NULL?"NULL":"'$ciclos_regulares'").",
        ".($duracion_ciclo_dias===NULL?"NULL":"'$duracion_ciclo_dias'").",
        '$dolor_menstrual','$embarazo','$partos','$cesareas','$abortos',
        ".($metodo_anticonceptivo_actual===NULL?"NULL":"'$metodo_anticonceptivo_actual'").",
        ".($ultima_citologia===NULL?"NULL":"'$ultima_citologia'").",
        '$notas'
        )";

        if (mysqli_query($conexion, $sql)) {
            $mensaje = "Historial ginecológico guardado correctamente";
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
    <title>Historial Ginecológico - AdolHealth</title>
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

<h2>Historial Ginecológico</h2>
<p>Registro especializado de salud reproductiva</p>

<?php if($mensaje!=""){ ?>
<div class="alert"><?php echo $mensaje; ?></div>
<?php } ?>

<form method="POST" class="form-grid">

<div class="input-group">
<label>Paciente</label>
<select name="id_paciente" required>
<option value="">Seleccione</option>
<?php while($p = mysqli_fetch_assoc($pacientes)){ ?>
<option value="<?= $p['id_paciente'] ?>">
<?= $p['nombre'] ?>
</option>
<?php } ?>
</select>
</div>

<div class="input-group">
<label>Monarquía</label>
<input type="number" name="monarquia">
</div>

<div class="input-group">
<label>Menopausia</label>
<input type="number" name="menopausia">
</div>

<div class="input-group">
<label>Ciclos Regulares</label>
<select name="ciclos_regulares">
<option value="1">Sí</option>
<option value="0">No</option>
</select>
</div>

<div class="input-group">
<label>Duración del ciclo (días)</label>
<input type="number" name="duracion_ciclo_dias">
</div>

<div class="input-group">
<label>Dolor Menstrual</label>
<select name="dolor_menstrual">
<option value="0">Ninguno</option>
<option value="1">Leve</option>
<option value="2">Moderado</option>
<option value="3">Fuerte</option>
</select>
</div>

<div class="input-group">
<label>Embarazos</label>
<input type="number" name="embarazo">
</div>

<div class="input-group">
<label>Partos</label>
<input type="number" name="partos">
</div>

<div class="input-group">
<label>Cesáreas</label>
<input type="number" name="cesareas">
</div>

<div class="input-group">
<label>Abortos</label>
<input type="number" name="abortos">
</div>

<div class="input-group full">
<label>Método Anticonceptivo Actual</label>
<select name="metodo_anticonceptivo_actual">
<option value="">Seleccione</option>
<?php while($m = mysqli_fetch_assoc($metodos)){ ?>
<option value="<?= $m['id_metodo'] ?>">
<?= $m['nombre'] ?>
</option>
<?php } ?>
</select>
</div>


<div class="input-group">
<label>Última Citología</label>
<input type="date" name="ultima_citologia">
</div>

<div class="input-group full">
<label>Notas</label>
<textarea name="notas"></textarea>
</div>

<div class="full">
<button type="submit" name="guardar" class="btn-form">
Guardar Historial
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
