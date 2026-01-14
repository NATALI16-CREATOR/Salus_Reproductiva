<?php
include("conexion.php");

$mensaje = "";

/* Obtener pacientes para relacionar */
$consultaPacientes = "SELECT id_paciente, nombre FROM pacientes";
$resultadoPacientes = mysqli_query($conexion, $consultaPacientes);

/* Guardar historial andrológico */
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['guardar'])) {

    $id_paciente = $_POST['id_paciente'] ?? '';
    $problemas_fertilidad = strtoupper(trim($_POST['problemas_fertilidad'] ?? ''));
    $ets_previas = strtoupper(trim($_POST['ets_previas'] ?? ''));
    $medicamentos_actuales = strtoupper(trim($_POST['medicamentos_actuales'] ?? ''));
    $notas = strtoupper(trim($_POST['notas'] ?? ''));

    if ($id_paciente == "") {
        $mensaje = "Selecciona un paciente";
    } else {

        $sql = "INSERT INTO historialandrologico
        (id_paciente, problemas_fertilidad, ets_previas, medicamentos_actuales, notas)
        VALUES
        ('$id_paciente','$problemas_fertilidad','$ets_previas','$medicamentos_actuales','$notas')";

        if (mysqli_query($conexion, $sql)) {
            $mensaje = "Historial andrológico guardado correctamente";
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
    <title>Historial Andrológico - AdolHealth</title>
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
        <h2>Historial Andrológico</h2>
        <p>Registro médico especializado del paciente</p>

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

            <div class="input-group full">
                <label>Problemas de Fertilidad</label>
                <textarea name="problemas_fertilidad" placeholder="Describe si presenta problemas de fertilidad"></textarea>
            </div>

            <div class="input-group full">
                <label>ETS Previas</label>
                <textarea name="ets_previas" placeholder="Enfermedades de transmisión sexual previas"></textarea>
            </div>

            <div class="input-group full">
                <label>Medicamentos Actuales</label>
                <textarea name="medicamentos_actuales" placeholder="Medicamentos que consume actualmente"></textarea>
            </div>

            <div class="input-group full">
                <label>Notas</label>
                <textarea name="notas" placeholder="Observaciones adicionales"></textarea>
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
    <p>© 2025 AdolHealth | Historial Andrológico</p>
</footer>

</body>
</html>
