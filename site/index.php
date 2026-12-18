<?php

require_once '../db/db_connect.php';

try {
    $pdo = new PDO("mysql:host=$host;port=$port;dbname=$dbname", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    if ($_SERVER['REQUEST_METHOD'] == 'POST') {
        $naam = $_POST['naam'];
        $email = $_POST['email'];
        $wachtwoord = $_POST['wachtwoord'];

        $wachtwoord = password_hash($wachtwoord, PASSWORD_DEFAULT);
        $stmt = $pdo->prepare('INSERT INTO users (naam, email, wachtwoord) VALUES (?, ?, ?)');
        $stmt->execute([$naam, $email, $wachtwoord]);

        exit;
    }
} catch (PDOException $e) {
    die("Verbinding mislukt: " . $e->getMessage());
}

?>

<!DOCTYPE html>
<html lang="nl">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gebruiker registreren - Netland</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@6.0.0-alpha.2/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-MKn5NWVBEuQXJE7TSKSgPUmMiSCmVTfCsR+VSSeQpHnoyJQZZFn/kBn+Ht5jZDPQ" crossorigin="anonymous">
    <script type="module" src="https://cdn.jsdelivr.net/npm/bootstrap@6.0.0-alpha.2/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-+PW0IDVGGwmpaBQvcXY+W0BcpHpITFB3dSfSoGvDdHtLbrLpSbpGcvtQRM/BJpz+"
        crossorigin="anonymous"></script>
</head>

<body>
    <div class="form-container">
        <h1>Gebruiker registreren</h1>

        <form method="post">

            <label for="naam">Naam:</label>
            <input type="text" id="naam" name="naam" required>

            <label for="email">E-mail:</label>
            <input type="email" id="email" name="email" required>

            <label for="wachtwoord">Wachtwoord:</label>
            <input type="password" id="wachtwoord" name="wachtwoord" required>


            <button href="home.php" type="submit">Registreren</button>
        </form>
    </div>
</body>

</html>