<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Login MVC</title>
</head>
<body>

<h2>Connexion</h2>

<form method="POST">

    <input type="text" name="nom" placeholder="Nom" required>
    <br><br>

    <input type="password" name="password" placeholder="Mot de passe" required>
    <br><br>

    <button type="submit">Connexion</button>

</form>

<p><?= $message ?></p>

</body>
</html>