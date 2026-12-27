<!DOCTYPE html>
<html lang="pt">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
</head>

<body>
    <form action="/login" method="post">
        <label for="email">E-mail</label>
        <input id="email" name="email" type="email" required>

        <label for="password">Palavra-passe</label>
        <input id="password" name="password" type="password" required minlength="8">

        <button type="submit">Login</button>
    </form>
</body>

</html>