<?php
// Una lista de datos y un bucle: todavía no hay base de datos.
$activitats = [
    ['titol' => 'Tarde de juegos', 'tipus' => 'Encuentro', 'fecha' => '12 noviembre 2026', 'lugar' => 'Local de la asociación', 'plazas' => 16, 'enlace' => null],
    ['titol' => 'Liga de demostración', 'tipus' => 'Torneo', 'fecha' => '19 noviembre 2026', 'lugar' => 'Local de la asociación', 'plazas' => 4, 'enlace' => 'resultats.php'],
    ['titol' => 'Partida de rol', 'tipus' => 'Encuentro', 'fecha' => '21 noviembre 2026', 'lugar' => 'Local de la asociación', 'plazas' => 5, 'enlace' => null],
];
function h(string $text): string { return htmlspecialchars($text, ENT_QUOTES, 'UTF-8'); }
?>

<!doctype html>
<html lang="es">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title>Actividades</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>
    <nav>
        <a href="../index.html">01 - Inicio</a>
        <a href="../activitats.html">01 - Actividades</a>
        <a href="../torneig.html">01 - Torneo</a>
        <a href="activitats.php">02 - PHP</a>
        <a href="index.php">03 - BDD</a>
        <a href="http://127.0.0.1:8080/tornejos/">04 - Java</a>
        <a href="http://127.0.0.1:8081/">05 - Docker</a>
    </nav>

    <main>
        <h1>Actividades</h1>
        
        <?php foreach ($activitats as $activitat): ?>
            <article>
                <h2><?= h($activitat['titol']) ?></h2>
                <p><?= h($activitat['tipus']) ?> · <?= h($activitat['fecha']) ?> · <?= h($activitat['lugar']) ?> · <?= (int)$activitat['plazas'] ?> plazas.</p>
                <?php if ($activitat['enlace']): ?>
                    <a href="<?= h($activitat['enlace']) ?>">Rondas y clasificación</a>
                <?php endif; ?>
            </article>
        <?php endforeach; ?>

        <p>Respuesta generada en el servidor: <?= date('H:i:s') ?></p>
    </main>

    <footer>DAW2 · AEA2 · RA1</footer>
</body>

</html>
