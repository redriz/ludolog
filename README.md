# Ludolog

Rede para registrar, avaliar e resenhar jogos, no estilo do Letterboxd. Projeto final de curso.

> Em desenvolvimento.

## Funcionalidades

- [x] Cadastro, login e logout
- [x] Busca e páginas de jogos (API IGDB)
- [x] Estante com status, nota e resenha
- [x] Feed de resenhas recentes
- [x] Perfis públicos e privados
- [x] Comentários
- [x] Curtidas em resenhas e comentários
- [x] Upload de avatar (opcional)

## Tecnologias

- PHP 8.4 (padrão MVC, PDO)
- MySQL 8.4
- Composer (autoload PSR-4 e vlucas/phpdotenv)
- Tailwind CSS e DaisyUI (via CDN)
- Laravel Herd como servidor local (o projeto não usa o framework Laravel)

## Requisitos

- PHP 8.4
- MySQL 8.4
- Composer
- Conta na Twitch com verificação em duas etapas, para a API IGDB

## Instalação

Os comandos abaixo usam o Herd no Windows. Sem o Herd, use `composer` e `php` diretamente.

1. Coloque o projeto na pasta do Herd e entre nela:

   ```powershell
   cd $HOME\Herd\ludolog
   herd isolate 8.4
   ```

2. Instale as dependências:

   ```powershell
   herd composer install
   ```

3. Crie o banco e importe as tabelas:

   ```powershell
   mysql -u root -p -e "CREATE DATABASE ludolog CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;"
   mysql -u root -p ludolog -e "source database/schema.sql"
   ```

4. Copie o arquivo de exemplo e preencha com os seus dados:

   ```powershell
   copy .env.example .env
   ```

5. Acesse `http://ludolog.test`.

## Dados de demonstração (opcional)

O arquivo `database/demo.sql` cria 12 contas fictícias com resenhas, comentários, respostas, menções, curtidas, seguidores e notificações. Algumas têm foto, fundo de perfil ou perfil privado.

Importe depois do `schema.sql`, uma única vez:

```powershell
mysql -u root -p ludolog -e "source database/demo.sql"
```

Entre com qualquer uma das contas, por exemplo `marta_rpg` (pública) ou `sofia_lua` (privada). A senha de todas é `Ludolog!2027`.

Para dar acesso à área de administração (`/admin`) a uma conta:

```powershell
mysql -u root -p ludolog -e "UPDATE users SET is_admin = 1 WHERE username = 'marta_rpg';"
```

Estas contas têm uma senha pública: use-as só em ambiente de teste.

## Configuração (.env)

| Variável | Descrição |
|---|---|
| `DB_HOST` | Servidor do banco, ex.: `127.0.0.1` |
| `DB_PORT` | Porta, ex.: `3306` |
| `DB_NAME` | Nome do banco: `ludolog` |
| `DB_USER` | Usuário do MySQL |
| `DB_PASS` | Senha do MySQL |
| `IGDB_CLIENT_ID` | Client ID do aplicativo na Twitch |
| `IGDB_CLIENT_SECRET` | Client Secret do aplicativo na Twitch |

As credenciais da API são criadas em <https://dev.twitch.tv/console>.

## Estrutura

```text
ludolog/
├── app/
│   ├── Controllers/
│   ├── Models/
│   ├── Views/
│   ├── Services/
│   └── Core/
├── database/          (schema.sql e demo.sql)
├── docs/Ludolog.md
├── public/index.php
├── .env.example
└── composer.json
```

## Documentação

O planejamento, os casos de uso, o diagrama do banco e as telas estão em [docs/Ludolog.md](docs/Ludolog.md).

## Créditos

Dados e capas dos jogos fornecidos por [IGDB](https://www.igdb.com).

Ícones: [Lucide](https://lucide.dev) (licença em `app/Views/icons/LICENSE`).
