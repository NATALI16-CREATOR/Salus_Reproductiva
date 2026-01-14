<?php
include("conexion.php");

$mensaje = "";

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['guardar'])) {

    $id_paciente = $_POST['id_paciente'] ?? '';
    $id_consulta = $_POST['id_consulta'] ?? '';
    $tipo = strtoupper(trim($_POST['tipo'] ?? ''));
    $fecha_subida = $_POST['fecha_subida'] ?? '';
    $descripcion = strtoupper(trim($_POST['descripcion'] ?? ''));
    $ruta_archivo = strtoupper(trim($_POST['ruta_archivo'] ?? ''));

    if ($id_paciente == "" || $id_consulta == "") {
        $mensaje = "Selecciona paciente y consulta";
    } else {

        if ($ruta_archivo == "") {
            $ruta_archivo = "SIN ARCHIVO";
        }

        $sql = "INSERT INTO documentospaciente
        (id_paciente, id_consulta, tipo, fecha_subida, descripcion, ruta_archivo)
        VALUES
        ('$id_paciente','$id_consulta','$tipo',
         '$fecha_subida','$descripcion','$ruta_archivo')";

        if (mysqli_query($conexion, $sql)) {
            $mensaje = "Documento guardado correctamente";
        } else {
            $mensaje = "Error al guardar documento: " . mysqli_error($conexion);
        }
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Documentos del Paciente - AdolHealth</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="pacientes.css">
</head>
<body>

<header class="header">
    <h1>AdolHealth</h1>
    <nav>
        <a href="#">Inicio</a>
        <a href="#">Pacientes</a>
        <a href="#">Consultas</a>
        <a href="#">Documentos</a>
    </nav>
</header>

<section class="form-section">
    <div class="form-container">
        <h2>Registro de Documentos del Paciente</h2>
        <p>Registro de documentos médicos</p>

        <?php if($mensaje!=""){ ?>
            <div class="alert"><?php echo $mensaje; ?></div>
        <?php } ?>

        <form class="form-grid" method="POST">

            <div class="input-group">
                <label>ID Paciente</label>
                <input type="number" name="id_paciente" required>
            </div>

            <div class="input-group">
                <label>ID Consulta</label>
                <input type="number" name="id_consulta" required>
            </div>

            <div class="input-group">
                <label>Tipo de Documento</label>
                <input type="text" name="tipo" placeholder="Ej. Análisis, Radiografía">
            </div>

            <div class="input-group">
                <label>Fecha de Subida</label>
                <input type="date" name="fecha_subida">
            </div>

            <div class="input-group full">
                <label>Descripción</label>
                <textarea name="descripcion"></textarea>
            </div>

            <div class="input-group full">
                <label>Ruta o Nombre del Documento</label>
                <input type="text" name="ruta_archivo" placeholder="Ej. ANALISIS_SANGRE_2025">
            </div>

            <div class="full">
                <button type="submit" name="guardar" class="btn-form">
                    Guardar Documento
                </button>
            </div>

        </form>
    </div>
</section>

<footer>
    <p>© 2025 AdolHealth | Documentos del Paciente</p>
</footer>

</body>
</html>
