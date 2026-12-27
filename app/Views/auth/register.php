<!DOCTYPE html>
<html lang="pt">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Criar conta</title>
</head>

<body>
    <form action="/register" method="post">
        <label for="username">ID de usuário</label>
        <input id="username" name="username" type="text" required maxlength="30">

        <label for="email">E-mail</label>
        <input id="email" name="email" type="email" required>

        <label for="password">Palavra-passe</label>
        <input id="password" name="password" type="password" required minlength="8">

        <label for="password_confirm">Confirme a palavra-passe</label>
        <input id="password_confirm" name="password_confirm" type="password" required minlength="8">

        <button type="submit">Criar conta</button>
    </form>
</body>

</html>