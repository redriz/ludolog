<?php
$title = 'Sobre';
$features = [
    ['pencil', 'Avaliar jogos', 'Diga se quer jogar, está a jogar ou já terminou, dê de meia a 5 estrelas e escreva uma resenha.'],
    ['search', 'Descobrir', 'Pesquise jogos e pessoas e veja o que os outros acharam de cada jogo.'],
    ['message-circle', 'Conversar', 'Comente resenhas, responda a comentários e mencione outras pessoas com @.'],
    ['user', 'Seguir pessoas', 'Siga outros perfis e receba notificações. O seu perfil pode ser público ou privado.'],
];
require dirname(__DIR__) . '/partials/header.php';
?>

<div class="max-w-3xl mx-auto">
    <div class="flex items-center gap-4 mb-6 [&>svg]:h-16">
        <?php require dirname(__DIR__) . '/icons/logo.svg'; ?>
        <h1 class="text-3xl font-bold">Sobre o Ludolog</h1>
    </div>

    <p class="text-lg leading-relaxed">O Ludolog é um diário de jogos partilhado: um sítio para registar o que joga, dar a sua nota e ler as resenhas de outras pessoas. A ideia vem do Letterboxd, que faz o mesmo para filmes.</p>

    <h2 class="text-2xl font-bold mt-10 mb-4">O que pode fazer</h2>
    <ul class="grid sm:grid-cols-2 gap-4">
        <?php foreach ($features as [$icon, $name, $description]): ?>
            <li class="card bg-base-100 border border-base-300 p-5">
                <h3 class="flex items-center gap-2 text-lg font-bold mb-1">
                    <?php require dirname(__DIR__) . "/icons/$icon.svg"; ?>
                    <?= htmlspecialchars($name) ?>
                </h3>
                <p class="text-base-content/70"><?= htmlspecialchars($description) ?></p>
            </li>
        <?php endforeach; ?>
    </ul>

    <h2 class="text-2xl font-bold mt-10 mb-4">O projeto</h2>
    <p class="leading-relaxed">O Ludolog é um projeto final de curso, sem fins comerciais. Foi feito em PHP, sem framework, com o padrão MVC e uma base de dados MySQL. O aspeto do site usa Tailwind CSS e DaisyUI.</p>

    <h2 class="text-2xl font-bold mt-10 mb-4">Créditos</h2>
    <ul class="list-disc pl-6 leading-relaxed">
        <li>Dados e capas dos jogos: <a href="https://www.igdb.com" class="link" target="_blank" rel="noopener">IGDB</a></li>
        <li>Ícones: <a href="https://lucide.dev" class="link" target="_blank" rel="noopener">Lucide</a></li>
        <li>Tipos de letra: <a href="https://fonts.google.com/specimen/Oxanium" class="link" target="_blank" rel="noopener">Oxanium</a> e <a href="https://fonts.google.com/specimen/Pixelify+Sans" class="link" target="_blank" rel="noopener">Pixelify Sans</a></li>
    </ul>
</div>

<?php require dirname(__DIR__) . '/partials/footer.php'; ?>
