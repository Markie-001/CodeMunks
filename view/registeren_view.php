<!doctype html>
<html lang="nl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Registreren</title>
    <link href="../style.css" rel="stylesheet">
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Lexend:wght@100..900&family=Pixelify+Sans:wght@400..700&family=Playfair+Display:ital,wght@0,400..900;1,400..900&family=Rubik:ital,wght@0,300..900;1,300..900&display=swap');
    </style>
</head>
<body>
<form method="post" class="formulier">
    <p class="fout"><?= htmlspecialchars($melding, ENT_QUOTES, 'UTF-8') ?></p>

    <div class="form-container">
        <h1 class="registreren-h1">Registreren</h1>
        <label for="reg-gebruikersnaam">
            <span class="visually-hidden">Gebruikersnaam</span>
            <input type="text" id="reg-gebruikersnaam" name="gebruikersnaam" placeholder="Gebruikersnaam" autocomplete="username" required>
        </label>

        <label for="reg-wachtwoord">
            <span class="visually-hidden">Wachtwoord</span>
            <input type="password" id="reg-wachtwoord" name="wachtwoord" placeholder="Wachtwoord" autocomplete="new-password" required>
        </label>

        <button type="submit" class="knop">Account maken</button>

        <p class="registreren-p">Al een account? <a href="login.php"><u>Log hier in</u></a></p>
    </div>
</form>

</body>
</html>
