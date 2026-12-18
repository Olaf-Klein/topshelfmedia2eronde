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
</head>

<body>
    <div class="container">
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