<?php
include("conexion.php");

$mensaje = "";

/* Obtener pacientes existentes */
$consultaPacientes = "SELECT id_paciente, nombre FROM pacientes";
$resultadoPacientes = mysqli_query($conexion, $consultaPacientes);

/* Guardar historial clínico */
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['guardar'])) {

    $id_paciente = $_POST['id_paciente'] ?? '';
    $grupo_sanguineo = strtoupper(trim($_POST['grupo_sanguineo'] ?? ''));
    $alergias = strtoupper(trim($_POST['alergias'] ?? ''));
    $enfermedades_cronicas = strtoupper(trim($_POST['enfermedades_cronicas'] ?? ''));
    $cirugias = strtoupper(trim($_POST['cirugias'] ?? ''));
    $antecedentes_familiares = strtoupper(trim($_POST['antecedentes_familiares'] ?? ''));
    $medicamentos_actuales = strtoupper(trim($_POST['medicamentos_actuales'] ?? ''));
    $notas = strtoupper(trim($_POST['notas'] ?? ''));

    if ($id_paciente == "" || $grupo_sanguineo == "") {
        $mensaje = "Completa los campos obligatorios";
    } else {

        $sql = "INSERT INTO historial_clinico
        (id_paciente, grupo_sanguineo, alergias, enfermedades_cronicas, cirugias, antecedentes_familiares, medicamentos_actuales, notas)
        VALUES
        ('$id_paciente','$grupo_sanguineo','$alergias','$enfermedades_cronicas','$cirugias','$antecedentes_familiares','$medicamentos_actuales','$notas')";

        if (mysqli_query($conexion, $sql)) {
            $mensaje = "Historial clínico guardado correctamente";
        } else {
            $mensaje = "Error al guardar historial: " . mysqli_error($conexion);
        }
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Historial Clínico - AdolHealth</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="historial.css">
</head>
<body>

<header class="header">
    <h1>AdolHealth</h1>
    <nav>
        <a href="prin.html">Inicio</a>
        <a href="pacientes.php">Pacientes</a>
        <a href="historial.php">Historial Clínico</a>
    </nav>
</header>

<section class="form-section">
    <div class="form-container">
        <h2>Historial Clínico</h2>
        <p>Registro general de salud del paciente</p>

        <?php if($mensaje != "") { ?>
            <div class="alert">
                <?php echo $mensaje; ?>
            </div>
        <?php } ?>

        <form method="POST" class="form-grid">

            <!-- Paciente relacionado -->
            <div class="input-group">
                <label>Paciente</label>
                <select name="id_paciente" required>
                    <option value="">Seleccionar paciente</option>
                    <?php while($p = mysqli_fetch_assoc($resultadoPacientes)) { ?>
                        <option value="<?php echo $p['id_paciente']; ?>">
                            <?php echo $p['nombre']; ?>
                        </option>
                    <?php } ?>
                </select>
            </div>

            <div class="input-group">
                <label>Grupo Sanguíneo</label>
                <input type="text" name="grupo_sanguineo" placeholder="Ej. O+, A-, B+" required>
            </div>

            <div class="input-group full">
                <label>Alergias</label>
                <textarea name="alergias"></textarea>
            </div>

            <div class="input-group full">
                <label>Enfermedades Crónicas</label>
                <textarea name="enfermedades_cronicas"></textarea>
            </div>

            <div class="input-group full">
                <label>Cirugías</label>
                <textarea name="cirugias"></textarea>
            </div>

            <div class="input-group full">
                <label>Antecedentes Familiares</label>
                <textarea name="antecedentes_familiares"></textarea>
            </div>

            <div class="input-group full">
                <label>Medicamentos Actuales</label>
                <textarea name="medicamentos_actuales"></textarea>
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
    <p>© 2025 AdolHealth | Historial Clínico</p>
</footer>

</body>
</html>
