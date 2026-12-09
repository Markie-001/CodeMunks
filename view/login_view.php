<!doctype html>
<html lang="nl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Inloggen</title>
    <link href="../style.css" rel="stylesheet">
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Lexend:wght@100..900&family=Pixelify+Sans:wght@400..700&family=Playfair+Display:ital,wght@0,400..900;1,400..900&family=Rubik:ital,wght@0,300..900;1,300..900&display=swap');
    </style>
</head>
<body>
<form method="post" class="formulier">
    <p class="fout"><?= htmlspecialchars($melding, ENT_QUOTES, 'UTF-8') ?></p>

    <div class="form-container">
        <h1>Inloggen</h1> <br>
        <label for="login-gebruikersnaam">
            <span class="visually-hidden">Gebruikersnaam</span>
            <input type="text" id="login-gebruikersnaam" name="gebruikersnaam" placeholder="Gebruikersnaam" autocomplete="username" required>
        </label>

        <label for="login-wachtwoord">
            <span class="visually-hidden">Wachtwoord</span>
            <input type="password" id="login-wachtwoord" name="wachtwoord" placeholder="Wachtwoord" autocomplete="current-password" required>
        </label>

        <button type="submit" class="knop">Inloggen</button>
        <br>

        <p>Nog geen account? <a href="../include/registeren.php"><u>Registreer hier</u></a></p>
        <p><a href="recept.php"><u>Terug naar recepten</u></a></p>
    </div>
</form>

</body>
</html>
