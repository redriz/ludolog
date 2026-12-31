# Ludolog

Rede para registrar, avaliar e resenhar jogos, no estilo do Letterboxd.

## 1. Escopo

**Obrigatório**
- Cadastro, login e logout (senha com hash)
- Busca de jogos e páginas de jogos (API IGDB)
- Estante e resenhas (CRUD): status, nota de meia a 5 estrelas e texto
- Feed com as resenhas mais recentes

**Segunda fase**
- Perfis públicos e privados
- Comentários (criar, editar e apagar)
- Curtidas em resenhas e em comentários
- Seguir usuários, com pedido nos perfis privados
- Notificações de seguidores, curtidas e comentários

**Se sobrar tempo**
- Upload de avatar com recorte, redução e conversão para WebP

**Fora do projeto**
- Recuperação de senha, notificações por e-mail e em tempo real

**Tecnologias:** PHP 8.4 (MVC), MySQL 8.4, PDO, Composer (autoload e phpdotenv), Tailwind CSS e DaisyUI (via CDN), Herd.

## 2. Casos de uso

```mermaid
flowchart LR
    V[Visitante]
    U[Usuário]

    V --> A([Ver feed])
    V --> B([Ver jogos])
    V --> C([Ver perfis])
    V --> D([Cadastrar e entrar])

    U --> A
    U --> B
    U --> C
    U --> E([Gerenciar estante e resenhas])
    U --> F([Ver e escrever comentários])
    U --> G([Curtir resenhas e comentários])
    U --> H([Editar perfil])
    U --> I([Seguir usuários e responder a pedidos])
    U --> J([Ver notificações])
```

## 3. Regras

| Regra | Detalhe |
|---|---|
| Visitante | Vê feed, jogos e perfis públicos |
| Interação | Curtir, comentar, resenhar ou ver comentários exige login |
| Resenha | Uma por usuário e jogo, pode editar e apagar |
| Nota | Guardada de 1 a 10 (1 = meia estrela, 10 = 5 estrelas), obrigatória |
| Status | Quero jogar, jogando ou zerado |
| Perfil privado | Só os seguidores aceitos veem. Os outros veem só username, foto e aviso |
| Resenhas de perfil privado | No feed e na página do jogo, só aparecem para o próprio e para os seguidores aceitos |
| Seguir | Imediato em perfil público. Em perfil privado cria um pedido, que o dono aceita ou recusa |
| Tornar o perfil público | Aceita todos os pedidos pendentes, depois de um aviso |
| Respostas | Um nível só: responder a uma resposta fica na mesma conversa. Apagar o comentário original mantém as respostas |
| Menções em comentários | `@usuário` vira link e notifica, se a pessoa puder ver a resenha |
| Menções em resenhas | Só entre pessoas que se seguem. A menção continua se deixarem de se seguir e vira texto comum se a conta for eliminada |
| Troca de nome | As menções guardam a pessoa e o nome escrito: o texto fica igual e o link vai para o perfil atual |
| Notificações | Novo seguidor, pedido, pedido aceito, curtida e comentário na resenha, resposta e menção. As próprias ações não notificam |
| Comentários de perfil privado | Continuam visíveis nas resenhas de outros |
| Comentários | O autor pode editar e apagar o próprio comentário. O autor da resenha pode apagar qualquer comentário nela |
| Termos | Só cria conta quem aceitar os termos, e a data da aceitação fica guardada |
| Conta eliminada | Fica inativa no banco, com o e-mail trocado por `deleted-<id>@ludo.log`. As resenhas deixam de aparecer e os comentários ficam sem o nome |
| Rankings | Só contam perfis públicos. Nas resenhas entra uma por usuário, a mais curtida. No empate fica à frente quem já estava. Quem ultrapassa e volta ao empate continua à frente (`rank_position`) |
| Administração | Só contas com `is_admin`. Edita nome de usuário e e-mail, remove a foto de perfil, muda a privacidade, vê seguidores e quem segue, desativa, reativa e elimina contas, e apaga qualquer resenha ou comentário, sem poder editar. Mudar nome ou e-mail e eliminar contas pede a senha do administrador. Contas de administração não podem ser desativadas nem eliminadas ali |
| Conta desativada | `deleted_at` preenchido com o e-mail original. Não entra nem aparece no site, e pode ser reativada |
| Permissões | Cada um só edita ou apaga o que é seu, exceto os comentários na própria resenha, que também pode apagar |

## 4. Banco de dados

```mermaid
erDiagram
    users ||--o{ reviews : escreve
    games |o--o{ users : "dá fundo a"
    games ||--o{ reviews : recebe
    reviews ||--o{ comments : tem
    users ||--o{ comments : faz
    reviews ||--o{ review_likes : recebe
    users ||--o{ review_likes : da
    comments ||--o{ comments : responde
    comments ||--o{ comment_likes : recebe
    users ||--o{ comment_likes : da
    reviews ||--o{ review_mentions : menciona
    users ||--o{ review_mentions : recebe
    comments ||--o{ comment_mentions : menciona
    users ||--o{ comment_mentions : recebe
    users ||--o{ follows : segue
    users ||--o{ notifications : recebe
    users ||--o{ remember_tokens : tem
    reviews ||--o{ notifications : origina
    comments ||--o{ notifications : origina

    users {
        int id PK
        varchar username UK
        varchar email UK
        varchar password_hash
        varchar avatar "opcional"
        int background_game_id FK "opcional"
        varchar background_image_id "opcional"
        boolean is_private
        boolean is_admin
        datetime terms_accepted_at "data da aceitação"
        datetime created_at
        datetime deleted_at "opcional"
    }
    games {
        int id PK
        int igdb_id UK
        varchar title
        text summary "opcional"
        varchar developer "opcional"
        varchar publisher "opcional"
        varchar platforms "opcional"
        varchar cover_image_id "opcional"
        varchar background_image_id "opcional"
        date release_date "opcional"
        int rank_position "opcional"
    }
    reviews {
        int id PK
        int user_id FK
        int game_id FK
        enum status
        tinyint rating
        text body "opcional"
        int rank_position "opcional"
        datetime created_at
        datetime updated_at
    }
    comments {
        int id PK
        int review_id FK
        int user_id FK
        int parent_id FK "opcional"
        text body
        datetime created_at
        datetime updated_at
    }
    review_likes {
        int user_id PK, FK
        int review_id PK, FK
    }
    comment_likes {
        int user_id PK, FK
        int comment_id PK, FK
    }
    review_mentions {
        int review_id PK, FK
        int user_id FK
        varchar username PK
    }
    comment_mentions {
        int comment_id PK, FK
        int user_id FK
        varchar username PK
    }
    follows {
        int follower_id PK, FK
        int followed_id PK, FK
        enum status
        datetime created_at
    }
    notifications {
        int id PK
        int user_id FK
        int actor_id FK
        enum type
        int review_id FK "opcional"
        int comment_id FK "opcional"
        datetime read_at "opcional"
        datetime created_at
    }
    remember_tokens {
        int id PK
        int user_id FK
        char token_hash UK
        datetime expires_at
        datetime created_at
    }
```

- `reviews` guarda a estante e a resenha: sem texto, é só um item na estante.
- `UNIQUE (user_id, game_id)` em `reviews` garante uma resenha por jogo.
- As chaves compostas de `review_likes` e `comment_likes` impedem curtida repetida.
- Chaves estrangeiras com `ON DELETE CASCADE`: apagar uma resenha apaga seus comentários e curtidas, e apagar um comentário apaga as curtidas dele.
- O feed e a página do jogo mostram só registros com texto, de perfis públicos ou de perfis privados que o usuário segue.

## 5. Telas

```mermaid
flowchart TD
    Feed --> Jogo[Página do jogo]
    Feed --> Perfil
    Feed --> Entrar[Login ou cadastro]
    Busca --> Jogo
    Jogo --> Form[Formulário de resenha]
    Jogo --> Resenha[Resenha e comentários]
    Perfil --> Jogo
    Perfil --> Editar[Editar perfil]
```

**Estados a tratar:** feed vazio, busca sem resultado, API fora do ar, perfil privado e página inexistente.

## 6. Rotas

| Método | URL | Controller@ação | Login |
|---|---|---|---|
| GET | `/` | FeedController@index | Não |
| GET | `/feed/following` | FeedController@following | Sim |
| GET | `/rankings` | RankingController@games | Não |
| GET | `/rankings/reviews` | RankingController@reviews | Não |
| GET, POST | `/register` | AuthController@register | Não |
| GET, POST | `/login` | AuthController@login | Não |
| POST | `/logout` | AuthController@logout | Sim |
| GET | `/games/search` | GameController@search | Não |
| GET | `/games/{igdbId}` | GameController@show | Não |
| POST | `/games/{igdbId}/review` | ReviewController@save | Sim |
| GET | `/reviews/{id}` | ReviewController@show | Sim |
| POST | `/reviews/{id}/delete` | ReviewController@delete | Sim |
| POST | `/reviews/{id}/comments` | CommentController@store | Sim |
| POST | `/comments/{id}/edit` | CommentController@update | Sim |
| POST | `/comments/{id}/like` | LikeController@toggleComment | Sim |
| POST | `/comments/{id}/delete` | CommentController@delete | Sim |
| POST | `/reviews/{id}/like` | LikeController@toggleReview | Sim |
| GET | `/users/{username}` | ProfileController@show | Não |
| GET, POST | `/settings` | ProfileController@edit | Sim |
| GET | `/users/{username}/followers` | FollowController@userFollowers | Não |
| GET | `/users/{username}/following` | FollowController@userFollowing | Não |
| POST | `/users/{username}/follow` | FollowController@toggle | Sim |
| POST | `/users/{username}/accept` | FollowController@accept | Sim |
| POST | `/users/{username}/remove` | FollowController@remove | Sim |
| GET | `/followers` | FollowController@followers | Sim |
| GET | `/following` | FollowController@following | Sim |
| GET | `/follow-requests` | FollowController@requests | Sim |
| GET | `/games/{igdbId}/backgrounds` | BackgroundController@options | Sim |
| POST | `/background` | BackgroundController@update | Sim |
| POST | `/background/delete` | BackgroundController@delete | Sim |
| GET | `/admin` | AdminController@index | Admin |
| GET, POST | `/admin/users/{id}` | AdminController@showUser, updateUser | Admin |
| POST | `/admin/users/{id}/avatar/delete` | AdminController@deleteAvatar | Admin |
| POST | `/admin/users/{id}/private`, `/public` | AdminController@makePrivate, makePublic | Admin |
| POST | `/admin/users/{id}/disable`, `/enable`, `/delete` | AdminController@disableUser, enableUser, deleteUser | Admin |
| POST | `/admin/reviews/{id}/delete` | AdminController@deleteReview | Admin |
| POST | `/admin/comments/{id}/delete` | AdminController@deleteComment | Admin |
| POST | `/avatar` | AvatarController@update | Sim |
| POST | `/avatar/delete` | AvatarController@delete | Sim |
| GET | `/reviews/{id}/likes` | LikeController@reviewUsers | Não |
| GET | `/comments/{id}/likes` | LikeController@commentUsers | Sim |
| GET | `/mentions` | MentionController@suggestions | Sim |
| GET | `/notifications` | NotificationController@index | Sim |
| POST | `/notifications/read` | NotificationController@markRead | Sim |

## 7. Estrutura de pastas

```text
ludolog/
├── app/
│   ├── Controllers/
│   ├── Models/
│   ├── Views/
│   ├── Services/      (IgdbService)
│   └── Core/          (Database, Router)
├── database/schema.sql
├── public/            (index.php, css, js, uploads)
├── .env               (não vai para o Git)
├── .env.example
├── .gitignore
├── composer.json
└── README.md
```

## 8. Segurança

- `password_hash()` e `password_verify()`
- Consultas preparadas com PDO
- `htmlspecialchars()` em tudo que vier do usuário ou da API
- Token CSRF nos formulários
- `session_regenerate_id(true)` após o login
- Permissão verificada no servidor, não só escondendo botões
- Chaves da API apenas no `.env`

## 9. Cronograma

| Dia | Entregas |
|---|---|
| 27/12 (feito) | Ambiente, banco, rotas, cadastro e login |
| 28 e 29/12 | API IGDB, busca e página do jogo |
| 30/12 | Estante e resenhas (CRUD) e feed |
| 31/12 | Perfis, privacidade e comentários |
| 01/01 | Curtidas e visual com DaisyUI |
| 02/01 | Upload de avatar (se der), testes, README e apresentação |
| 03/01 | Margem para correções e entrega |

**Se atrasar, cortar nesta ordem:** upload de avatar, curtidas em comentários, curtidas em resenhas, comentários.

## 10. Entrega

**README:** descrição, funcionalidades, tecnologias, instalação, configuração do `.env`, diagrama do banco e capturas de tela.

**Apresentação:**
1. Problema e ideia
2. Funcionalidades
3. Casos de uso e banco de dados
4. MVC e integração com a API
5. Segurança
6. Demonstração ao vivo
7. Dificuldades e próximos passos
