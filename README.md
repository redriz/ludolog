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
- Laravel Herd, XAMPP ou o servidor embutido do PHP (o projeto não usa o framework Laravel)

## Requisitos

- PHP 8.2 ou mais recente (recomendado: 8.4), com as extensões `curl`, `exif`, `fileinfo`, `gd`, `mbstring` e `pdo_mysql`
- MySQL 8.4, ou o MariaDB 10.11 que vem com o XAMPP
- [Composer](https://getcomposer.org/download/)
- Conta na Twitch com verificação em duas etapas, para a API IGDB

## Instalação

Escolha uma das três opções. Os comandos são para o PowerShell do Windows.

| Opção | Para quem | Endereço |
|---|---|---|
| [Herd](#opção-1-herd-recomendado) (recomendado) | Quem quer a configuração mais simples | `http://ludolog.test` |
| [XAMPP](#opção-2-xampp) | Quem já usa o XAMPP | `http://localhost:8080` |
| [Pura](#opção-3-instalação-pura) | Quem prefere só PHP e MySQL, sem pacotes | `http://localhost:8000` |

Sem as chaves da IGDB no `.env`, o site abre, mas a busca de jogos não funciona. Veja [Configuração](#configuração-env).

### Opção 1: Herd (recomendado)

O [Laravel Herd](https://herd.laravel.com/windows) já traz o PHP configurado e o Composer. O MySQL é instalado à parte: [MySQL 8.4](https://dev.mysql.com/downloads/mysql/8.4.html).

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

### Opção 2: XAMPP

Use o [XAMPP](https://www.apachefriends.org/download.html) com PHP 8.4. O Composer é instalado à parte.

1. Coloque o projeto em `C:\ludolog`, **fora** da pasta `htdocs`. Dentro dela, o arquivo `.env`, com as senhas, poderia ser aberto pelo navegador.

2. Abra `C:\xampp\php\php.ini`, tire o `;` do início da linha `;extension=gd` e aumente o limite de envio das fotos:

   ```ini
   extension=gd
   upload_max_filesize = 8M
   post_max_size = 10M
   ```

3. Acrescente no fim de `C:\xampp\apache\conf\extra\httpd-vhosts.conf`:

   ```apache
   Listen 8080

   <VirtualHost *:8080>
       DocumentRoot "C:/ludolog/public"

       <Directory "C:/ludolog/public">
           Require all granted
           DirectoryIndex index.php
           FallbackResource /index.php
       </Directory>
   </VirtualHost>
   ```

4. No painel do XAMPP, inicie o Apache e o MySQL. Se o Apache já estava aberto, pare e inicie de novo.

5. Instale as dependências:

   ```powershell
   cd C:\ludolog
   composer install
   ```

   Se o Composer pedir o caminho do PHP durante a instalação dele, indique `C:\xampp\php\php.exe`.

6. Crie o banco e importe as tabelas. No XAMPP, o usuário `root` vem sem senha:

   ```powershell
   C:\xampp\mysql\bin\mysql -u root -e "CREATE DATABASE ludolog CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;"
   C:\xampp\mysql\bin\mysql -u root ludolog -e "source database/schema.sql"
   ```

7. Copie o arquivo de exemplo e preencha as chaves da IGDB. O banco já fica certo com `DB_USER=root` e `DB_PASS=""`:

   ```powershell
   copy .env.example .env
   ```

8. Acesse `http://localhost:8080`.

### Opção 3: Instalação pura

Usa o servidor embutido do PHP, próprio para testes e não para produção.

1. Instale o [PHP 8.4](https://windows.php.net/download/) em `C:\php`, o [MySQL 8.4](https://dev.mysql.com/downloads/mysql/8.4.html) e o Composer. Ponha `C:\php` e a pasta `bin` do MySQL no `PATH`.

2. O PHP não traz certificados para acessar sites seguros no Windows. Baixe o [cacert.pem](https://curl.se/docs/caextract.html) e guarde em `C:\php\cacert.pem`. Sem ele, a busca de jogos falha.

3. Em `C:\php`, copie `php.ini-development` para `php.ini` e deixe estas linhas ativas, sem o `;` no início:

   ```ini
   extension_dir = "ext"
   extension=curl
   extension=fileinfo
   extension=gd
   extension=mbstring
   extension=exif
   extension=openssl
   extension=pdo_mysql
   extension=zip
   curl.cainfo = "C:\php\cacert.pem"
   upload_max_filesize = 8M
   post_max_size = 10M
   ```

4. Na pasta do projeto, instale as dependências:

   ```powershell
   composer install
   ```

5. Crie o banco e importe as tabelas:

   ```powershell
   mysql -u root -p -e "CREATE DATABASE ludolog CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;"
   mysql -u root -p ludolog -e "source database/schema.sql"
   ```

6. Copie o arquivo de exemplo e preencha com os seus dados:

   ```powershell
   copy .env.example .env
   ```

7. Inicie o servidor e deixe a janela aberta:

   ```powershell
   php -S localhost:8000 -t public
   ```

8. Acesse `http://localhost:8000`.

## Dados de demonstração (opcional)

O arquivo `database/demo.sql` cria 12 contas fictícias com resenhas, comentários, respostas, menções, curtidas, seguidores e notificações. Algumas têm foto, fundo de perfil ou perfil privado.

Importe depois do `schema.sql`, uma única vez. No XAMPP, troque `mysql -u root -p` por `C:\xampp\mysql\bin\mysql -u root` nos comandos abaixo:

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

## Licença

O código está disponível sob a [Apache License 2.0](LICENSE): pode usá-lo, copiá-lo e alterá-lo, desde que mantenha os créditos (ver [NOTICE](NOTICE)).

O nome e o logótipo "Ludolog" não estão incluídos na licença. Se publicar a sua própria versão, use outro nome e outro logótipo.
