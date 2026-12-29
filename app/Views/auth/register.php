<!DOCTYPE html>
<html lang="pt">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Criar conta · Ludolog</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-body-tertiary">
    <main class="container py-5">
        <div class="row justify-content-center">
            <div class="col-12 col-sm-8 col-md-6 col-lg-4">
                <h1 class="text-center mb-4">Ludolog</h1>
                <div class="card shadow-sm">
                    <div class="card-body p-4">
                        <h2 class="h4 mb-3">Criar conta</h2>
                        <?php if (!empty($errors)): ?>
                            <div class="alert alert-danger">
                                <?php foreach ($errors as $error): ?>
                                    <div><?= htmlspecialchars($error) ?></div>
                                <?php endforeach; ?>
                            </div>
                        <?php endif; ?>

                        <form action="/register" method="post">
                            <div class="mb-3">
                                <label for="username" class="form-label">ID de usuário</label>
                                <input id="username" name="username" type="text" class="form-control" required maxlength="30"
                                   value="<?= htmlspecialchars($username ?? '') ?>">
                            </div>
                            <div class="mb-3">
                                <label for="email" class="form-label">E-mail</label>
                                <input id="email" name="email" type="email" class="form-control" required
                                   value="<?= htmlspecialchars($email ?? '') ?>">
                            </div>
                            <div class="mb-3">
                                <label for="password" class="form-label">Palavra-passe</label>
                                <input id="password" name="password" type="password" class="form-control" required minlength="8" maxlength="72">
                            </div>
                            <div class="mb-3">
                                <label for="password_confirm" class="form-label">Confirme a palavra-passe</label>
                                <input id="password_confirm" name="password_confirm" type="password" class="form-control" required minlength="8" maxlength="72">
                            </div>
                            <button type="submit" class="btn btn-primary w-100">Criar conta</button>
                        </form>

                        <p class="text-center mt-3 mb-0">Já tem conta? <a href="/login">Entrar</a></p>
                    </div>
                </div>
            </div>
        </div>
    </main>
</body>
</html>