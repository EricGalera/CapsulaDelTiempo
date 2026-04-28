<?php
require 'conexion.php';

date_default_timezone_set('America/Argentina/Buenos_Aires');

$mensaje = '';
$tipoMensaje = '';
$hoy = date('Y-m-d');
$fechaMinima = date('Y-m-d', strtotime('+1 day'));

function h($texto)
{
    return htmlspecialchars($texto, ENT_QUOTES, 'UTF-8');
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Guardar autor
    if (isset($_POST['guardar_autor'])) {
        $apodo = trim($_POST['apodo'] ?? '');
        $color = $_POST['color_favorito'] ?? '';

        if ($apodo === '' || $color === '') {
            $mensaje = 'Completa el apodo y el color favorito.';
            $tipoMensaje = 'error';
        } else {
            $apodo = $conexion->real_escape_string($apodo);
            $color = $conexion->real_escape_string($color);

            $autorRepetido = $conexion->query("SELECT id FROM autores WHERE apodo = '$apodo'");

            if ($autorRepetido->num_rows > 0) {
                $mensaje = 'Ese apodo ya existe.';
                $tipoMensaje = 'error';
            } else {
                $guardarAutor = $conexion->query(
                    "INSERT INTO autores (apodo, color_favorito) VALUES ('$apodo', '$color')"
                );

                if ($guardarAutor) {
                    $mensaje = 'Autor guardado correctamente.';
                    $tipoMensaje = 'success';
                } else {
                    $mensaje = 'No se pudo guardar el autor.';
                    $tipoMensaje = 'error';
                }
            }
        }
    }

    // Guardar capsula
    if (isset($_POST['guardar_capsula'])) {
        $idAutor = (int) ($_POST['id_autor'] ?? 0);
        $mensajeCapsula = trim($_POST['mensaje'] ?? '');
        $fechaApertura = $_POST['fecha_apertura'] ?? '';

        if ($idAutor <= 0 || $mensajeCapsula === '' || $fechaApertura === '') {
            $mensaje = 'Completa todos los campos de la capsula.';
            $tipoMensaje = 'error';
        } elseif ($fechaApertura <= $hoy) {
            $mensaje = 'La fecha de apertura debe ser futura.';
            $tipoMensaje = 'error';
        } else {
            $mensajeCapsula = $conexion->real_escape_string($mensajeCapsula);
            $fechaApertura = $conexion->real_escape_string($fechaApertura);

            $guardarCapsula = $conexion->query(
                "INSERT INTO capsulas (mensaje, fecha_creacion, fecha_apertura, id_autor)
                 VALUES ('$mensajeCapsula', NOW(), '$fechaApertura', $idAutor)"
            );

            if ($guardarCapsula) {
                $mensaje = 'Capsula guardada correctamente.';
                $tipoMensaje = 'success';
            } else {
                $mensaje = 'No se pudo guardar la capsula.';
                $tipoMensaje = 'error';
            }
        }
    }
}

// Consultas para mostrar datos
$autores = $conexion->query('SELECT id, apodo FROM autores ORDER BY apodo');

$capsulasAbiertas = $conexion->query(
    'SELECT capsulas.id, capsulas.mensaje, capsulas.fecha_creacion, capsulas.fecha_apertura,
            autores.apodo, autores.color_favorito
     FROM capsulas
     INNER JOIN autores ON capsulas.id_autor = autores.id
     WHERE capsulas.fecha_apertura <= CURDATE()
     ORDER BY capsulas.fecha_apertura DESC'
);

$capsulasBloqueadas = $conexion->query(
    'SELECT capsulas.id, capsulas.fecha_creacion, capsulas.fecha_apertura,
            autores.apodo, autores.color_favorito
     FROM capsulas
     INNER JOIN autores ON capsulas.id_autor = autores.id
     WHERE capsulas.fecha_apertura > CURDATE()
     ORDER BY capsulas.fecha_apertura ASC'
);
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Capsulas del Tiempo</title>
    <link rel="stylesheet" href="styles.css">
</head>
<body>
    <main class="page-shell">
        <div class="panel">
            <h1>Capsulas del Tiempo</h1>
            <p>Cada estudiante deja un mensaje para el futuro.</p>
            <p><strong>Regla:</strong> si hoy es menor a la fecha de apertura, la capsula se bloquea.</p>
        </div>

        <?php if ($mensaje !== ''): ?>
            <div class="flash flash-<?= h($tipoMensaje) ?>">
                <?= h($mensaje) ?>
            </div>
        <?php endif; ?>

        <div class="forms-grid">
            <div class="panel">
                <h2>Cargar autor</h2>

                <form method="post" class="form-card">
                    <label for="apodo">Apodo</label>
                    <input id="apodo" name="apodo" type="text" required>

                    <label for="color_favorito">Color favorito</label>
                    <div class="color-preview" id="color_preview" style="--preview-color: #2f6fd6;">
                        <input
                            id="color_favorito"
                            name="color_favorito"
                            type="color"
                            value="#2f6fd6"
                            oninput="document.getElementById('color_preview').style.setProperty('--preview-color', this.value)"
                            onchange="document.getElementById('color_preview').style.setProperty('--preview-color', this.value)"
                            required
                        >
                        <span class="color-preview-bar"></span>
                    </div>

                    <button type="submit" name="guardar_autor">Guardar autor</button>
                </form>
            </div>

            <div class="panel">
                <h2>Crear capsula</h2>

                <form method="post" class="form-card">
                    <label for="id_autor">Autor</label>
                    <select id="id_autor" name="id_autor" required>
                        <option value="">Selecciona un autor</option>
                        <?php while ($autor = $autores->fetch_assoc()): ?>
                            <option value="<?= (int) $autor['id'] ?>">
                                <?= h($autor['apodo']) ?>
                            </option>
                        <?php endwhile; ?>
                    </select>

                    <label for="mensaje">Mensaje</label>
                    <textarea id="mensaje" name="mensaje" rows="5" required></textarea>

                    <label for="fecha_apertura">Fecha de apertura</label>
                    <input
                        id="fecha_apertura"
                        name="fecha_apertura"
                        type="date"
                        min="<?= h($fechaMinima) ?>"
                        required
                    >

                    <button type="submit" name="guardar_capsula">Guardar capsula</button>
                </form>
            </div>
        </div>

        <section class="capsules-section">
            <div class="section-title">
                <h2>Capsulas abiertas</h2>
            </div>

            <?php if ($capsulasAbiertas->num_rows === 0): ?>
                <div class="empty-state">Todavia no hay capsulas abiertas.</div>
            <?php else: ?>
                <div class="capsules-grid">
                    <?php while ($capsula = $capsulasAbiertas->fetch_assoc()): ?>
                        <article class="capsule-card is-open" style="--accent: <?= h($capsula['color_favorito']) ?>;">
                            <div class="capsule-meta">
                                <span class="author-badge"><?= h($capsula['apodo']) ?></span>
                                <span>#<?= (int) $capsula['id'] ?></span>
                            </div>
                            <p class="capsule-message"><?= nl2br(h($capsula['mensaje'])) ?></p>
                            <div class="capsule-dates">
                                <span>Creada: <?= h($capsula['fecha_creacion']) ?></span>
                                <span>Apertura: <?= h($capsula['fecha_apertura']) ?></span>
                            </div>
                        </article>
                    <?php endwhile; ?>
                </div>
            <?php endif; ?>
        </section>

        <section class="capsules-section">
            <div class="section-title">
                <h2>Capsulas bloqueadas</h2>
            </div>

            <?php if ($capsulasBloqueadas->num_rows === 0): ?>
                <div class="empty-state">No hay capsulas bloqueadas.</div>
            <?php else: ?>
                <div class="capsules-grid">
                    <?php while ($capsula = $capsulasBloqueadas->fetch_assoc()): ?>
                        <article class="capsule-card is-locked" style="--accent: <?= h($capsula['color_favorito']) ?>;">
                            <div class="capsule-meta">
                                <span class="author-badge"><?= h($capsula['apodo']) ?></span>
                                <span>#<?= (int) $capsula['id'] ?></span>
                            </div>
                            <p class="locked-copy">&#128274; Vuelve en el futuro</p>
                            <div class="capsule-dates">
                                <span>Creada: <?= h($capsula['fecha_creacion']) ?></span>
                                <span>Apertura: <?= h($capsula['fecha_apertura']) ?></span>
                            </div>
                        </article>
                    <?php endwhile; ?>
                </div>
            <?php endif; ?>
        </section>
    </main>
</body>
</html>
