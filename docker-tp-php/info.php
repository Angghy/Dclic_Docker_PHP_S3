<?php
// Uniquement des informations non sensibles : pas de phpinfo() ni de liste des variables d'environnement.
$infos = [
    "Application" => "tp-docker-php",
    "Version applicative" => getenv("APP_VERSION") ?: "1.0.0",
    "Version PHP" => PHP_VERSION,
    "Système" => PHP_OS_FAMILY,
    "Fuseau horaire" => date_default_timezone_get(),
];
?>
<!doctype html>
<html lang="fr">
<head>
  <meta charset="utf-8">
  <title>Informations - TP Docker PHP</title>
  <style>body{font-family:Arial;margin:3rem;line-height:1.5}
td,th{border:1px solid #ccc;padding:.4rem .8rem;text-align:left}
table{border-collapse:collapse}</style>
</head>
<body>
  <h1>Informations sur l'application</h1>
  <table>
<?php foreach ($infos as $nom => $valeur): ?>
    <tr><th><?= htmlspecialchars($nom) ?></th><td><?= htmlspecialchars($valeur) ?></td></tr>
<?php endforeach; ?>
  </table>
  <p><a href="index.php">Retour</a></p>
</body>
</html>
