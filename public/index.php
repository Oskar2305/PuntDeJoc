<?php
require __DIR__ . '/../src/funciones.php';

$host = 'localhost';
$db = 'puntdejoc';
$user = 'usuariPHP'; //El teu usuari 
$pass = 'contrasenya'; // La teva contrasenya
$charset = 'utf8mb4';

$dsn = "mysql:host=$host;dbname=$db;charset=$charset";
$opciones = [
    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    PDO::ATTR_EMULATE_PREPARES   => false,
];

try {
    $pdo=db();
    $activitats=$pdo->query("SELECT id,titol,tipus,estat FROM activitats WHERE estat <> 'borrador' ORDER BY id")->fetchAll();
    $participants=$pdo->query('SELECT id,alias FROM inscripcions WHERE activitat_id=2')->fetchAll();
    $partides=$pdo->query('SELECT p.* FROM partides p JOIN rondes r ON r.id=p.ronda_id WHERE r.activitat_id=2 ORDER BY r.numero,p.id')->fetchAll();
    $ranking=classificacio($participants,$partides);
} catch (PDOException $e) {
    error_log($e->getMessage()); http_response_code(503);
    exit('No se puede consultar la base de datos. Comprueba el servicio, las credenciales y el registro del servidor.');
}
?>
<!doctype html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title>Punto de Juego</title>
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
        <h1>Punto de Juego</h1>

        <h2>Actividades</h2>
        <?php foreach ($activitats as $a): ?>
            <?php
            $tipusLabel = ['trobada' => 'Encuentro', 'torneig' => 'Torneo'][$a['tipus']] ?? $a['tipus'];
            $estatLabel = [
                'oberta' => 'Inscripción abierta',
                'en_curs' => 'En curso',
                'finalitzada' => 'Finalizada',
            ][$a['estat']] ?? $a['estat'];
            ?>
            <article>
                <h3><?= h($a['titol']) ?></h3>
                <p><?= h($tipusLabel) ?> · <?= h($estatLabel) ?></p>
            </article>
        <?php endforeach; ?>

        <h2>Clasificación del torneo de demostración</h2>
        <table>
            <thead>
                <tr>
                    <th>Posición</th>
                    <th>Alias</th>
                    <th>Jugadas</th>
                    <th>V</th>
                    <th>E</th>
                    <th>D</th>
                    <th>Puntos</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($ranking as $r): ?>
                    <tr>
                        <?php foreach (['posicio', 'alias', 'jugades', 'victories', 'empats', 'derrotes', 'punts'] as $key): ?>
                            <td><?= h((string)$r[$key]) ?></td>
                        <?php endforeach; ?>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>

        <p><a href="resultats.php">Laboratorio local: registrar resultados</a></p>
    </main>
</body>
</html>