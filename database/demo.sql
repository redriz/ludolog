SET NAMES utf8mb4;
START TRANSACTION;
SET @password = '$2y$12$cz1ouNn9w8iYQqsb4D7ChepVvIJxQISWYi/nZAS4PH73qam5ncbg6';

INSERT INTO users (username, email, password_hash, avatar, is_private, terms_accepted_at, created_at) VALUES
    ('marta_rpg', 'marta_rpg@example.com', @password, 'de300000000000000000000000000001.webp', FALSE, NOW() - INTERVAL 70 DAY, NOW() - INTERVAL 70 DAY),
    ('tiago88', 'tiago88@example.com', @password, 'de300000000000000000000000000002.webp', FALSE, NOW() - INTERVAL 66 DAY, NOW() - INTERVAL 66 DAY),
    ('ines_pixel', 'ines_pixel@example.com', @password, 'de300000000000000000000000000003.webp', FALSE, NOW() - INTERVAL 63 DAY, NOW() - INTERVAL 63 DAY),
    ('rafa_souls', 'rafa_souls@example.com', @password, 'de300000000000000000000000000004.webp', FALSE, NOW() - INTERVAL 61 DAY, NOW() - INTERVAL 61 DAY),
    ('beatriz_indie', 'beatriz_indie@example.com', @password, NULL, FALSE, NOW() - INTERVAL 55 DAY, NOW() - INTERVAL 55 DAY),
    ('duarte_fps', 'duarte_fps@example.com', @password, NULL, FALSE, NOW() - INTERVAL 52 DAY, NOW() - INTERVAL 52 DAY),
    ('sofia_lua', 'sofia_lua@example.com', @password, 'de300000000000000000000000000005.webp', TRUE, NOW() - INTERVAL 48 DAY, NOW() - INTERVAL 48 DAY),
    ('leonor_save', 'leonor_save@example.com', @password, 'de300000000000000000000000000006.webp', FALSE, NOW() - INTERVAL 44 DAY, NOW() - INTERVAL 44 DAY),
    ('miguel_retro', 'miguel_retro@example.com', @password, NULL, TRUE, NOW() - INTERVAL 40 DAY, NOW() - INTERVAL 40 DAY),
    ('carolina_boss', 'carolina_boss@example.com', @password, 'de300000000000000000000000000007.webp', FALSE, NOW() - INTERVAL 33 DAY, NOW() - INTERVAL 33 DAY),
    ('gui_speedrun', 'gui_speedrun@example.com', @password, 'de300000000000000000000000000008.webp', FALSE, NOW() - INTERVAL 27 DAY, NOW() - INTERVAL 27 DAY),
    ('vasco_lento', 'vasco_lento@example.com', @password, NULL, TRUE, NOW() - INTERVAL 21 DAY, NOW() - INTERVAL 21 DAY);

SET @marta_rpg = (SELECT id FROM users WHERE username = 'marta_rpg');
SET @tiago88 = (SELECT id FROM users WHERE username = 'tiago88');
SET @ines_pixel = (SELECT id FROM users WHERE username = 'ines_pixel');
SET @rafa_souls = (SELECT id FROM users WHERE username = 'rafa_souls');
SET @beatriz_indie = (SELECT id FROM users WHERE username = 'beatriz_indie');
SET @duarte_fps = (SELECT id FROM users WHERE username = 'duarte_fps');
SET @sofia_lua = (SELECT id FROM users WHERE username = 'sofia_lua');
SET @leonor_save = (SELECT id FROM users WHERE username = 'leonor_save');
SET @miguel_retro = (SELECT id FROM users WHERE username = 'miguel_retro');
SET @carolina_boss = (SELECT id FROM users WHERE username = 'carolina_boss');
SET @gui_speedrun = (SELECT id FROM users WHERE username = 'gui_speedrun');
SET @vasco_lento = (SELECT id FROM users WHERE username = 'vasco_lento');

INSERT IGNORE INTO games (igdb_id, title, summary, developer, publisher, platforms, cover_image_id, background_image_id, release_date) VALUES
    (119133, 'Elden Ring', 'Um vasto mundo de fantasia para explorar a cavalo, com castelos escondidos e chefes que não perdoam distrações.', 'FromSoftware', 'Bandai Namco Entertainment, FromSoftware', 'Xbox Series X|S, PlayStation 4, Nintendo Switch 2, PC (Microsoft Windows), PlayStation 5, Xbox One', 'co4jni', 'scagdo', '2022-02-25'),
    (26226, 'Celeste', 'A subida de uma montanha difícil, salto a salto, enquanto a Madeline aprende a lidar com os seus medos.', 'Extremely OK Games', 'Maddy Makes Games', 'Google Stadia, PlayStation 4, Linux, PC (Microsoft Windows), Mac, Xbox One, Nintendo Switch', 'cob9dh', 'ar6ga3', '2018-01-25'),
    (26472, 'Disco Elysium', 'Um detetive sem memória investiga um crime numa cidade decadente e discute com as vozes dentro da própria cabeça.', 'ZA/UM', 'ZA/UM', 'PC (Microsoft Windows), Mac', 'co1sfj', 'ar4ma', '2019-10-15'),
    (113112, 'Hades', 'O filho do deus dos mortos tenta fugir do submundo, e cada tentativa falhada revela mais um pouco da história.', 'Supergiant Games', 'Supergiant Games, Netflix', 'Xbox Series X|S, PlayStation 4, PC (Microsoft Windows), iOS, PlayStation 5, Mac, Xbox One, Nintendo Switch', 'cob9kr', 'ar57k', '2020-09-17'),
    (115289, 'Hollow Knight: Silksong', 'A caçadora Hornet é levada para um reino desconhecido e tem de subir até ao topo para descobrir porquê.', 'Team Cherry', 'Team Cherry', 'Xbox Series X|S, PlayStation 4, Linux, Nintendo Switch 2, PC (Microsoft Windows), PlayStation 5, Mac, Xbox One, Nintendo Switch', 'cobebu', 'ar4prh', '2025-09-04'),
    (72, 'Portal 2', 'Quebra-cabeças com portais, física e uma inteligência artificial com muito mau feitio.', 'Valve', 'Valve, Electronic Arts', 'PlayStation 3, Linux, PC (Microsoft Windows), Mac, Xbox 360, Nintendo Switch', 'co1rs4', 'i9ys3zdhph1mh3futdit', '2011-04-19'),
    (17000, 'Stardew Valley', 'Uma quinta herdada do avô, uma aldeia para conhecer e todo o tempo do mundo para plantar, pescar e fazer amigos.', 'ConcernedApe', 'Chucklefish Games, ConcernedApe, 505 Games', 'PlayStation 4, Linux, Nintendo Switch 2, Android, PC (Microsoft Windows), iOS, Mac, Wii U, PlayStation Vita, Xbox One, Nintendo Switch', 'coa93h', 'ar4yuh', '2016-02-26'),
    (8197, 'Tetris', 'Peças que caem cada vez mais depressa e linhas para completar. Simples de aprender, difícil de largar.', 'Nintendo', 'Nintendo, Playtronic', 'Nintendo Entertainment System', 'co2ufk', 'scs8lx', '1989-11-01'),
    (1942, 'The Witcher 3: Wild Hunt', 'Geralt de Rívia procura a filha adotiva num continente em guerra, entre monstros, contratos e escolhas sem resposta certa.', 'CD Projekt RED', 'WB Games, cdp.pl, Spike Chunsoft, Bandai Namco Entertainment', 'Xbox Series X|S, PlayStation 4, Nintendo Switch 2, PC (Microsoft Windows), PlayStation 5, Xbox One, Nintendo Switch', 'coaarl', 'ar3lzk', '2015-05-19'),
    (7346, 'The Legend of Zelda: Breath of the Wild', 'Link acorda cem anos depois da queda do reino e parte à descoberta de Hyrule, por onde e como quiser.', 'Nintendo EPD Production Group No. 3', 'Nintendo', 'Wii U, Nintendo Switch', 'co3p2d', 'ar3p2d', '2017-03-03'),
    (25076, 'Red Dead Redemption 2', 'O fim da era dos fora da lei, visto por Arthur Morgan e pelo bando que o criou.', 'Rockstar Games', 'Take-Two Interactive, Rockstar Games', 'Google Stadia, PlayStation 4, PC (Microsoft Windows), Xbox One', 'co1q1f', 'l0kjrldascktx2kzqhbi', '2018-10-26'),
    (119171, 'Baldur''s Gate III', 'Uma aventura de grupo com combates por turnos, em que quase todos os problemas têm mais do que uma solução.', 'Larian Studios', 'Larian Studios', 'Google Stadia, Xbox Series X|S, Linux, PC (Microsoft Windows), PlayStation 5, Mac', 'co670h', 'ar3n2s', '2023-08-03'),
    (11737, 'Outer Wilds', 'Um sistema solar inteiro para explorar, preso num ciclo de vinte e dois minutos.', 'Mobius Digital', 'Annapurna Interactive, Limited Run Games', 'Xbox Series X|S, PlayStation 4, PC (Microsoft Windows), PlayStation 5, Xbox One, Nintendo Switch', 'co65ac', 'ar3nub', '2019-05-28'),
    (14593, 'Hollow Knight', 'Um pequeno cavaleiro desce às ruínas de um reino de insetos, desenhado à mão e cheio de segredos.', 'Team Cherry', 'Team Cherry', 'Xbox Series X|S, PlayStation 4, Linux, Nintendo Switch 2, PC (Microsoft Windows), PlayStation 5, Mac, Wii U, Xbox One, Nintendo Switch', 'cobfzp', 'ar6bjh', '2017-02-24'),
    (121, 'Minecraft: Java Edition', 'Um mundo feito de blocos onde se pode construir quase tudo o que se imaginar.', 'Mojang Studios', 'Mojang Studios', 'Linux, PC (Microsoft Windows), Mac', 'coa77e', 'ar30cv', '2011-11-18'),
    (7334, 'Bloodborne', 'Uma noite de caça numa cidade gótica tomada por uma doença que transforma pessoas em feras.', 'FromSoftware, Japan Studio', 'Sony Computer Entertainment', 'PlayStation 4', 'cob99l', 'ar3mkv', '2015-03-24');

SET @game_elden = (SELECT id FROM games WHERE igdb_id = 119133);
SET @game_celeste = (SELECT id FROM games WHERE igdb_id = 26226);
SET @game_disco = (SELECT id FROM games WHERE igdb_id = 26472);
SET @game_hades = (SELECT id FROM games WHERE igdb_id = 113112);
SET @game_silksong = (SELECT id FROM games WHERE igdb_id = 115289);
SET @game_portal = (SELECT id FROM games WHERE igdb_id = 72);
SET @game_stardew = (SELECT id FROM games WHERE igdb_id = 17000);
SET @game_tetris = (SELECT id FROM games WHERE igdb_id = 8197);
SET @game_witcher = (SELECT id FROM games WHERE igdb_id = 1942);
SET @game_zelda = (SELECT id FROM games WHERE igdb_id = 7346);
SET @game_rdr = (SELECT id FROM games WHERE igdb_id = 25076);
SET @game_baldur = (SELECT id FROM games WHERE igdb_id = 119171);
SET @game_outer = (SELECT id FROM games WHERE igdb_id = 11737);
SET @game_hollow = (SELECT id FROM games WHERE igdb_id = 14593);
SET @game_minecraft = (SELECT id FROM games WHERE igdb_id = 121);
SET @game_blood = (SELECT id FROM games WHERE igdb_id = 7334);

UPDATE users SET background_game_id = @game_baldur, background_image_id = 'scxvxn' WHERE id = @marta_rpg;
UPDATE users SET background_game_id = @game_celeste, background_image_id = 'ar6ga3' WHERE id = @ines_pixel;
UPDATE users SET background_game_id = @game_blood, background_image_id = 'bklmdxphzoflbgtushg0' WHERE id = @rafa_souls;
UPDATE users SET background_game_id = @game_outer, background_image_id = 't794u9kjqyfxhgvl5o2y' WHERE id = @beatriz_indie;
UPDATE users SET background_game_id = @game_stardew, background_image_id = 'ar4yuh' WHERE id = @sofia_lua;
UPDATE users SET background_game_id = @game_zelda, background_image_id = 'ar3p2e' WHERE id = @leonor_save;
UPDATE users SET background_game_id = @game_hades, background_image_id = 'ar17uu' WHERE id = @carolina_boss;
UPDATE users SET background_game_id = @game_rdr, background_image_id = 'uyaminfh8sugglvt247u' WHERE id = @vasco_lento;

INSERT INTO reviews (user_id, game_id, status, rating, body, created_at, updated_at) VALUES
    (@marta_rpg, @game_baldur, 'finished', 10, 'Cento e quarenta horas e ainda houve portas que não abri.\n\nCada conversa parece ter sido escrita para a minha personagem, até as que correm mal. Principalmente as que correm mal.', NOW() - INTERVAL 470 HOUR, NOW() - INTERVAL 470 HOUR),
    (@tiago88, @game_portal, 'finished', 10, 'Humor, quebra-cabeças e um modo cooperativo que testa amizades. A minha sobreviveu por pouco.', NOW() - INTERVAL 440 HOUR, NOW() - INTERVAL 440 HOUR),
    (@rafa_souls, @game_blood, 'finished', 10, 'O melhor ambiente que já vi num jogo. Começa como história de lobisomens e acaba num sítio que não vou estragar a ninguém.\n\nO Padre Gascoigne continua a ser a melhor aula sobre aprender a atacar.', NOW() - INTERVAL 430 HOUR, NOW() - INTERVAL 430 HOUR),
    (@ines_pixel, @game_celeste, 'finished', 10, 'Morri 2 347 vezes e nenhuma pareceu injusta.\n\nÉ raro um jogo tão difícil ser também tão gentil. @beatriz_indie, obrigada por insistires.', NOW() - INTERVAL 410 HOUR, NOW() - INTERVAL 410 HOUR),
    (@marta_rpg, @game_witcher, 'finished', 9, 'Há missões secundárias aqui com mais cuidado do que a história principal de muitos jogos. O Barão ficou comigo durante semanas.', NOW() - INTERVAL 390 HOUR, NOW() - INTERVAL 390 HOUR),
    (@beatriz_indie, @game_outer, 'finished', 10, 'Não leiam nada sobre este jogo, nem esta resenha. Vão lá e voltem quando acabarem para falarmos.', NOW() - INTERVAL 380 HOUR, NOW() - INTERVAL 380 HOUR),
    (@leonor_save, @game_zelda, 'finished', 10, 'Vi uma montanha ao longe, fui até lá e encontrei outra montanha. Repetir durante cem horas.', NOW() - INTERVAL 360 HOUR, NOW() - INTERVAL 360 HOUR),
    (@beatriz_indie, @game_celeste, 'finished', 9, 'A banda sonora faz metade da subida por nós.', NOW() - INTERVAL 340 HOUR, NOW() - INTERVAL 340 HOUR),
    (@sofia_lua, @game_stardew, 'finished', 10, 'O meu sítio calmo depois de dias compridos.', NOW() - INTERVAL 320 HOUR, NOW() - INTERVAL 320 HOUR),
    (@rafa_souls, @game_elden, 'finished', 10, 'Quando se fica preso, há sempre outro caminho. Foi isto que me fez convencer amigos que nunca tinham tocado num jogo destes.', NOW() - INTERVAL 300 HOUR, NOW() - INTERVAL 300 HOUR),
    (@miguel_retro, @game_tetris, 'finished', 10, 'Jogo isto desde miúdo e ainda sonho com a peça comprida que não vem.', NOW() - INTERVAL 290 HOUR, NOW() - INTERVAL 290 HOUR),
    (@duarte_fps, @game_portal, 'finished', 8, 'Um jogo na primeira pessoa em que a arma só abre portas. Fiquei rendido.', NOW() - INTERVAL 280 HOUR, NOW() - INTERVAL 280 HOUR),
    (@rafa_souls, @game_disco, 'finished', 8, 'Sem um único combate e mesmo assim acabei cansado. No bom sentido.', NOW() - INTERVAL 260 HOUR, NOW() - INTERVAL 260 HOUR),
    (@carolina_boss, @game_hades, 'finished', 10, 'Cinquenta fugas e ainda não me cansei de nenhuma arma. O escudo é o melhor, e não aceito discussões.', NOW() - INTERVAL 240 HOUR, NOW() - INTERVAL 240 HOUR),
    (@gui_speedrun, @game_portal, 'finished', 9, 'Tão bem desenhado que até partir o jogo ao meio é divertido.', NOW() - INTERVAL 220 HOUR, NOW() - INTERVAL 220 HOUR),
    (@ines_pixel, @game_stardew, 'playing', 9, 'Só mais um dia na quinta, disse eu às onze da noite. Eram três da manhã.', NOW() - INTERVAL 210 HOUR, NOW() - INTERVAL 210 HOUR),
    (@duarte_fps, @game_minecraft, 'finished', 5, NULL, NOW() - INTERVAL 200 HOUR, NOW() - INTERVAL 200 HOUR),
    (@leonor_save, @game_witcher, 'finished', 8, 'A @marta_rpg passou um ano a falar-me disto. O combate não me convenceu, a escrita sim.', NOW() - INTERVAL 180 HOUR, NOW() - INTERVAL 180 HOUR),
    (@carolina_boss, @game_blood, 'finished', 9, NULL, NOW() - INTERVAL 170 HOUR, NOW() - INTERVAL 170 HOUR),
    (@vasco_lento, @game_rdr, 'finished', 10, 'Levei oito meses. Pesquei, joguei às cartas e, de vez em quando, segui a história.', NOW() - INTERVAL 160 HOUR, NOW() - INTERVAL 160 HOUR),
    (@tiago88, @game_minecraft, 'playing', 8, 'Comecei por fazer uma casa simples. Três meses depois tenho uma linha de comboio e continuo sem casa.', NOW() - INTERVAL 150 HOUR, NOW() - INTERVAL 150 HOUR),
    (@leonor_save, @game_rdr, 'finished', 9, 'O ritmo lento é o melhor que tem. Quando acaba, custa despedir do Arthur.', NOW() - INTERVAL 135 HOUR, NOW() - INTERVAL 135 HOUR),
    (@tiago88, @game_tetris, 'finished', 7, NULL, NOW() - INTERVAL 120 HOUR, NOW() - INTERVAL 120 HOUR),
    (@beatriz_indie, @game_hades, 'finished', 9, 'Nunca tive tanta vontade de perder, só para voltar a casa e ouvir mais uma conversa.', NOW() - INTERVAL 110 HOUR, NOW() - INTERVAL 110 HOUR),
    (@gui_speedrun, @game_silksong, 'playing', 9, 'Primeira volta em trinta horas. A @carolina_boss diz que não faço a segunda em menos de dez. Veremos.', NOW() - INTERVAL 100 HOUR, NOW() - INTERVAL 100 HOUR),
    (@marta_rpg, @game_disco, 'finished', 9, '@rafa_souls tinhas razão. Perdi uma discussão com a minha própria gravata e foi o melhor momento do jogo.', NOW() - INTERVAL 95 HOUR, NOW() - INTERVAL 95 HOUR),
    (@miguel_retro, @game_celeste, 'playing', 7, 'Parece um jogo da minha infância, só que com comandos que respondem.', NOW() - INTERVAL 85 HOUR, NOW() - INTERVAL 85 HOUR),
    (@duarte_fps, @game_rdr, 'playing', 6, 'Lindíssimo, mas demoro dez minutos a chegar a qualquer lado. Dizem que melhora, por isso vou continuar.', NOW() - INTERVAL 75 HOUR, NOW() - INTERVAL 75 HOUR),
    (@ines_pixel, @game_hollow, 'playing', 8, 'Perdida há uma semana e a gostar de cada minuto.', NOW() - INTERVAL 60 HOUR, NOW() - INTERVAL 60 HOUR),
    (@vasco_lento, @game_outer, 'want', 8, NULL, NOW() - INTERVAL 50 HOUR, NOW() - INTERVAL 50 HOUR),
    (@sofia_lua, @game_zelda, 'playing', 9, 'Passei a tarde inteira a tentar cozinhar e não avancei nada na história. Recomendo.', NOW() - INTERVAL 48 HOUR, NOW() - INTERVAL 48 HOUR),
    (@carolina_boss, @game_elden, 'playing', 7, 'Os chefes são ótimos, o espaço entre eles é que me perde um pouco.', NOW() - INTERVAL 40 HOUR, NOW() - INTERVAL 40 HOUR),
    (@marta_rpg, @game_elden, 'playing', 8, 'Vim pela exploração, fiquei pela teimosia.', NOW() - INTERVAL 28 HOUR, NOW() - INTERVAL 28 HOUR),
    (@gui_speedrun, @game_celeste, 'finished', 10, 'Os melhores controlos de sempre num jogo de plataformas.', NOW() - INTERVAL 20 HOUR, NOW() - INTERVAL 20 HOUR);

SET @review_marta_baldur = (SELECT id FROM reviews WHERE user_id = @marta_rpg AND game_id = @game_baldur);
SET @review_tiago_portal = (SELECT id FROM reviews WHERE user_id = @tiago88 AND game_id = @game_portal);
SET @review_rafa_blood = (SELECT id FROM reviews WHERE user_id = @rafa_souls AND game_id = @game_blood);
SET @review_ines_celeste = (SELECT id FROM reviews WHERE user_id = @ines_pixel AND game_id = @game_celeste);
SET @review_marta_witcher = (SELECT id FROM reviews WHERE user_id = @marta_rpg AND game_id = @game_witcher);
SET @review_bea_outer = (SELECT id FROM reviews WHERE user_id = @beatriz_indie AND game_id = @game_outer);
SET @review_leonor_zelda = (SELECT id FROM reviews WHERE user_id = @leonor_save AND game_id = @game_zelda);
SET @review_bea_celeste = (SELECT id FROM reviews WHERE user_id = @beatriz_indie AND game_id = @game_celeste);
SET @review_sofia_stardew = (SELECT id FROM reviews WHERE user_id = @sofia_lua AND game_id = @game_stardew);
SET @review_rafa_elden = (SELECT id FROM reviews WHERE user_id = @rafa_souls AND game_id = @game_elden);
SET @review_miguel_tetris = (SELECT id FROM reviews WHERE user_id = @miguel_retro AND game_id = @game_tetris);
SET @review_duarte_portal = (SELECT id FROM reviews WHERE user_id = @duarte_fps AND game_id = @game_portal);
SET @review_rafa_disco = (SELECT id FROM reviews WHERE user_id = @rafa_souls AND game_id = @game_disco);
SET @review_carol_hades = (SELECT id FROM reviews WHERE user_id = @carolina_boss AND game_id = @game_hades);
SET @review_gui_portal = (SELECT id FROM reviews WHERE user_id = @gui_speedrun AND game_id = @game_portal);
SET @review_ines_stardew = (SELECT id FROM reviews WHERE user_id = @ines_pixel AND game_id = @game_stardew);
SET @review_duarte_minecraft = (SELECT id FROM reviews WHERE user_id = @duarte_fps AND game_id = @game_minecraft);
SET @review_leonor_witcher = (SELECT id FROM reviews WHERE user_id = @leonor_save AND game_id = @game_witcher);
SET @review_carol_blood = (SELECT id FROM reviews WHERE user_id = @carolina_boss AND game_id = @game_blood);
SET @review_vasco_rdr = (SELECT id FROM reviews WHERE user_id = @vasco_lento AND game_id = @game_rdr);
SET @review_tiago_minecraft = (SELECT id FROM reviews WHERE user_id = @tiago88 AND game_id = @game_minecraft);
SET @review_leonor_rdr = (SELECT id FROM reviews WHERE user_id = @leonor_save AND game_id = @game_rdr);
SET @review_tiago_tetris = (SELECT id FROM reviews WHERE user_id = @tiago88 AND game_id = @game_tetris);
SET @review_bea_hades = (SELECT id FROM reviews WHERE user_id = @beatriz_indie AND game_id = @game_hades);
SET @review_gui_silksong = (SELECT id FROM reviews WHERE user_id = @gui_speedrun AND game_id = @game_silksong);
SET @review_marta_disco = (SELECT id FROM reviews WHERE user_id = @marta_rpg AND game_id = @game_disco);
SET @review_miguel_celeste = (SELECT id FROM reviews WHERE user_id = @miguel_retro AND game_id = @game_celeste);
SET @review_duarte_rdr = (SELECT id FROM reviews WHERE user_id = @duarte_fps AND game_id = @game_rdr);
SET @review_ines_hollow = (SELECT id FROM reviews WHERE user_id = @ines_pixel AND game_id = @game_hollow);
SET @review_vasco_outer = (SELECT id FROM reviews WHERE user_id = @vasco_lento AND game_id = @game_outer);
SET @review_sofia_zelda = (SELECT id FROM reviews WHERE user_id = @sofia_lua AND game_id = @game_zelda);
SET @review_carol_elden = (SELECT id FROM reviews WHERE user_id = @carolina_boss AND game_id = @game_elden);
SET @review_marta_elden = (SELECT id FROM reviews WHERE user_id = @marta_rpg AND game_id = @game_elden);
SET @review_gui_celeste = (SELECT id FROM reviews WHERE user_id = @gui_speedrun AND game_id = @game_celeste);

INSERT INTO comments (review_id, user_id, parent_id, body, created_at, updated_at)
VALUES (@review_marta_baldur, @rafa_souls, NULL, 'Escolheste ser simpática com toda a gente, aposto.', NOW() - INTERVAL 460 HOUR, NOW() - INTERVAL 460 HOUR);
SET @comment_1 = LAST_INSERT_ID();
INSERT INTO comments (review_id, user_id, parent_id, body, created_at, updated_at)
VALUES (@review_marta_baldur, @marta_rpg, @comment_1, '@rafa_souls tentei. Durou até ao primeiro goblin.', NOW() - INTERVAL 459 HOUR, NOW() - INTERVAL 459 HOUR);
SET @comment_2 = LAST_INSERT_ID();
INSERT INTO comments (review_id, user_id, parent_id, body, created_at, updated_at)
VALUES (@review_marta_baldur, @leonor_save, NULL, 'Vale a pena para quem nunca jogou nada por turnos?', NOW() - INTERVAL 452 HOUR, NOW() - INTERVAL 452 HOUR);
SET @comment_3 = LAST_INSERT_ID();
INSERT INTO comments (review_id, user_id, parent_id, body, created_at, updated_at)
VALUES (@review_marta_baldur, @marta_rpg, @comment_3, '@leonor_save vale, e começa no modo mais fácil sem vergonha nenhuma.', NOW() - INTERVAL 450 HOUR, NOW() - INTERVAL 450 HOUR);
SET @comment_4 = LAST_INSERT_ID();
INSERT INTO comments (review_id, user_id, parent_id, body, created_at, updated_at)
VALUES (@review_marta_baldur, @leonor_save, @comment_3, 'Está na lista. A culpa é tua se eu chegar atrasada ao trabalho.', NOW() - INTERVAL 449 HOUR, NOW() - INTERVAL 449 HOUR);
SET @comment_5 = LAST_INSERT_ID();
INSERT INTO comments (review_id, user_id, parent_id, body, created_at, updated_at)
VALUES (@review_rafa_blood, @carolina_boss, NULL, 'O Gascoigne derrotou-me onze vezes e agradeço-lhe todas.', NOW() - INTERVAL 425 HOUR, NOW() - INTERVAL 425 HOUR);
SET @comment_9 = LAST_INSERT_ID();
INSERT INTO comments (review_id, user_id, parent_id, body, created_at, updated_at)
VALUES (@review_rafa_blood, @rafa_souls, @comment_9, '@carolina_boss só onze? Que inveja.', NOW() - INTERVAL 424 HOUR, NOW() - INTERVAL 424 HOUR);
SET @comment_10 = LAST_INSERT_ID();
INSERT INTO comments (review_id, user_id, parent_id, body, created_at, updated_at)
VALUES (@review_ines_celeste, @beatriz_indie, NULL, 'Eu disse! Agora faltam os lados B.', NOW() - INTERVAL 405 HOUR, NOW() - INTERVAL 405 HOUR);
SET @comment_6 = LAST_INSERT_ID();
INSERT INTO comments (review_id, user_id, parent_id, body, created_at, updated_at)
VALUES (@review_ines_celeste, @ines_pixel, @comment_6, '@beatriz_indie não me faças isso.', NOW() - INTERVAL 404 HOUR, NOW() - INTERVAL 404 HOUR);
SET @comment_7 = LAST_INSERT_ID();
INSERT INTO comments (review_id, user_id, parent_id, body, created_at, updated_at)
VALUES (@review_ines_celeste, @gui_speedrun, NULL, '2 347 é um ótimo número. Eu nem quero ver o meu.', NOW() - INTERVAL 398 HOUR, NOW() - INTERVAL 398 HOUR);
SET @comment_8 = LAST_INSERT_ID();
INSERT INTO comments (review_id, user_id, parent_id, body, created_at, updated_at)
VALUES (@review_leonor_zelda, @marta_rpg, NULL, 'Resumiste o jogo melhor do que qualquer trailer.', NOW() - INTERVAL 350 HOUR, NOW() - INTERVAL 350 HOUR);
SET @comment_31 = LAST_INSERT_ID();
INSERT INTO comments (review_id, user_id, parent_id, body, created_at, updated_at)
VALUES (@review_sofia_stardew, @ines_pixel, NULL, 'Já casaste com alguém?', NOW() - INTERVAL 310 HOUR, NOW() - INTERVAL 310 HOUR);
SET @comment_24 = LAST_INSERT_ID();
INSERT INTO comments (review_id, user_id, parent_id, body, created_at, updated_at)
VALUES (@review_sofia_stardew, @sofia_lua, @comment_24, '@ines_pixel com a quinta.', NOW() - INTERVAL 309 HOUR, NOW() - INTERVAL 309 HOUR);
SET @comment_25 = LAST_INSERT_ID();
INSERT INTO comments (review_id, user_id, parent_id, body, created_at, updated_at)
VALUES (@review_bea_outer, @ines_pixel, NULL, 'Acabei ontem. Preciso de falar.', NOW() - INTERVAL 300 HOUR, NOW() - INTERVAL 300 HOUR);
SET @comment_14 = LAST_INSERT_ID();
INSERT INTO comments (review_id, user_id, parent_id, body, created_at, updated_at)
VALUES (@review_bea_outer, @beatriz_indie, @comment_14, '@ines_pixel finalmente! Liga-me.', NOW() - INTERVAL 299 HOUR, NOW() - INTERVAL 299 HOUR);
SET @comment_15 = LAST_INSERT_ID();
INSERT INTO comments (review_id, user_id, parent_id, body, created_at, updated_at)
VALUES (@review_rafa_elden, @marta_rpg, NULL, 'Confirmo, fui uma das convencidas.', NOW() - INTERVAL 295 HOUR, NOW() - INTERVAL 295 HOUR);
SET @comment_11 = LAST_INSERT_ID();
INSERT INTO comments (review_id, user_id, parent_id, body, created_at, updated_at)
VALUES (@review_rafa_elden, @carolina_boss, @comment_11, 'E a @marta_rpg já passou do Margit?', NOW() - INTERVAL 290 HOUR, NOW() - INTERVAL 290 HOUR);
SET @comment_12 = LAST_INSERT_ID();
INSERT INTO comments (review_id, user_id, parent_id, body, created_at, updated_at)
VALUES (@review_rafa_elden, @marta_rpg, @comment_11, '@carolina_boss fui dar uma volta. Uma volta de vinte horas.', NOW() - INTERVAL 288 HOUR, NOW() - INTERVAL 288 HOUR);
SET @comment_13 = LAST_INSERT_ID();
INSERT INTO comments (review_id, user_id, parent_id, body, created_at, updated_at)
VALUES (@review_carol_hades, @rafa_souls, NULL, 'O arco é melhor.', NOW() - INTERVAL 235 HOUR, NOW() - INTERVAL 235 HOUR);
SET @comment_18 = LAST_INSERT_ID();
INSERT INTO comments (review_id, user_id, parent_id, body, created_at, updated_at)
VALUES (@review_carol_hades, @carolina_boss, @comment_18, '@rafa_souls escrevi que não aceito discussões.', NOW() - INTERVAL 234 HOUR, NOW() - INTERVAL 234 HOUR);
SET @comment_19 = LAST_INSERT_ID();
INSERT INTO comments (review_id, user_id, parent_id, body, created_at, updated_at)
VALUES (@review_carol_hades, @beatriz_indie, NULL, 'Equipa do escudo aqui.', NOW() - INTERVAL 230 HOUR, NOW() - INTERVAL 230 HOUR);
SET @comment_20 = LAST_INSERT_ID();
INSERT INTO comments (review_id, user_id, parent_id, body, created_at, updated_at)
VALUES (@review_vasco_rdr, @leonor_save, NULL, 'Oito meses é a velocidade certa.', NOW() - INTERVAL 155 HOUR, NOW() - INTERVAL 155 HOUR);
SET @comment_26 = LAST_INSERT_ID();
INSERT INTO comments (review_id, user_id, parent_id, body, created_at, updated_at)
VALUES (@review_tiago_minecraft, @duarte_fps, NULL, 'Eu vi a linha de comboio. Não vai a lado nenhum.', NOW() - INTERVAL 148 HOUR, NOW() - INTERVAL 148 HOUR);
SET @comment_27 = LAST_INSERT_ID();
INSERT INTO comments (review_id, user_id, parent_id, body, created_at, updated_at)
VALUES (@review_tiago_minecraft, @tiago88, @comment_27, '@duarte_fps ainda.', NOW() - INTERVAL 147 HOUR, NOW() - INTERVAL 147 HOUR);
SET @comment_28 = LAST_INSERT_ID();
INSERT INTO comments (review_id, user_id, parent_id, body, created_at, updated_at)
VALUES (@review_gui_silksong, @carolina_boss, NULL, 'Mantenho o que disse. Doze horas, no mínimo.', NOW() - INTERVAL 96 HOUR, NOW() - INTERVAL 96 HOUR);
SET @comment_21 = LAST_INSERT_ID();
INSERT INTO comments (review_id, user_id, parent_id, body, created_at, updated_at)
VALUES (@review_gui_silksong, @gui_speedrun, @comment_21, '@carolina_boss apostamos um jantar?', NOW() - INTERVAL 95 HOUR, NOW() - INTERVAL 95 HOUR);
SET @comment_22 = LAST_INSERT_ID();
INSERT INTO comments (review_id, user_id, parent_id, body, created_at, updated_at)
VALUES (@review_gui_silksong, @tiago88, @comment_21, 'Eu sirvo de testemunha.', NOW() - INTERVAL 93 HOUR, NOW() - INTERVAL 93 HOUR);
SET @comment_23 = LAST_INSERT_ID();
INSERT INTO comments (review_id, user_id, parent_id, body, created_at, updated_at)
VALUES (@review_duarte_rdr, @leonor_save, NULL, 'Dá-lhe até ao capítulo três.', NOW() - INTERVAL 70 HOUR, NOW() - INTERVAL 70 HOUR);
SET @comment_16 = LAST_INSERT_ID();
INSERT INTO comments (review_id, user_id, parent_id, body, created_at, updated_at)
VALUES (@review_duarte_rdr, @duarte_fps, @comment_16, '@leonor_save combinado, mas fico com a conta das horas.', NOW() - INTERVAL 69 HOUR, NOW() - INTERVAL 69 HOUR);
SET @comment_17 = LAST_INSERT_ID();
INSERT INTO comments (review_id, user_id, parent_id, body, created_at, updated_at)
VALUES (@review_gui_celeste, @ines_pixel, NULL, 'Quantas mortes, afinal?', NOW() - INTERVAL 16 HOUR, NOW() - INTERVAL 16 HOUR);
SET @comment_29 = LAST_INSERT_ID();
INSERT INTO comments (review_id, user_id, parent_id, body, created_at, updated_at)
VALUES (@review_gui_celeste, @gui_speedrun, @comment_29, '@ines_pixel 9 812. Mas foram rápidas.', NOW() - INTERVAL 15 HOUR, NOW() - INTERVAL 15 HOUR);
SET @comment_30 = LAST_INSERT_ID();
INSERT INTO comments (review_id, user_id, parent_id, body, created_at, updated_at)
VALUES (@review_marta_elden, @vasco_lento, NULL, 'Calma, o castelo não foge.', NOW() - INTERVAL 26 HOUR, NOW() - INTERVAL 26 HOUR);
SET @comment_32 = LAST_INSERT_ID();
INSERT INTO comments (review_id, user_id, parent_id, body, created_at, updated_at)
VALUES (@review_marta_elden, @marta_rpg, @comment_32, '@vasco_lento ele não, eu é que fujo dele.', NOW() - INTERVAL 25 HOUR, NOW() - INTERVAL 25 HOUR);
SET @comment_33 = LAST_INSERT_ID();
INSERT INTO comments (review_id, user_id, parent_id, body, created_at, updated_at)
VALUES (@review_marta_elden, @rafa_souls, NULL, 'Já sabes a quem pedir ajuda.', NOW() - INTERVAL 24 HOUR, NOW() - INTERVAL 24 HOUR);
SET @comment_34 = LAST_INSERT_ID();
INSERT INTO comments (review_id, user_id, parent_id, body, created_at, updated_at)
VALUES (@review_ines_stardew, @sofia_lua, NULL, 'Eu avisei. Amanhã há feira na aldeia, só mais um dia.', NOW() - INTERVAL 205 HOUR, NOW() - INTERVAL 205 HOUR);
SET @comment_35 = LAST_INSERT_ID();
INSERT INTO comments (review_id, user_id, parent_id, body, created_at, updated_at)
VALUES (@review_ines_stardew, @ines_pixel, @comment_35, '@sofia_lua és a pior influência.', NOW() - INTERVAL 204 HOUR, NOW() - INTERVAL 204 HOUR);
SET @comment_36 = LAST_INSERT_ID();
INSERT INTO comments (review_id, user_id, parent_id, body, created_at, updated_at)
VALUES (@review_tiago_portal, @miguel_retro, NULL, 'Acabei-o em 2011 e ainda canto a música do fim.', NOW() - INTERVAL 430 HOUR, NOW() - INTERVAL 430 HOUR);
SET @comment_37 = LAST_INSERT_ID();
INSERT INTO comments (review_id, user_id, parent_id, body, created_at, updated_at)
VALUES (@review_tiago_portal, @tiago88, @comment_37, '@miguel_retro agora fiquei com ela na cabeça.', NOW() - INTERVAL 429 HOUR, NOW() - INTERVAL 429 HOUR);
SET @comment_38 = LAST_INSERT_ID();
INSERT INTO comments (review_id, user_id, parent_id, body, created_at, updated_at)
VALUES (@review_duarte_rdr, @vasco_lento, NULL, 'Dez minutos? Eu demoro vinte, e é de propósito.', NOW() - INTERVAL 66 HOUR, NOW() - INTERVAL 66 HOUR);
SET @comment_39 = LAST_INSERT_ID();
INSERT INTO comments (review_id, user_id, parent_id, body, created_at, updated_at)
VALUES (@review_duarte_rdr, @duarte_fps, @comment_39, '@vasco_lento tens mais paciência do que eu.', NOW() - INTERVAL 65 HOUR, NOW() - INTERVAL 65 HOUR);
SET @comment_40 = LAST_INSERT_ID();
INSERT INTO comments (review_id, user_id, parent_id, body, created_at, updated_at)
VALUES (@review_ines_hollow, @miguel_retro, NULL, 'Compra o mapa antes de mais nada.', NOW() - INTERVAL 55 HOUR, NOW() - INTERVAL 55 HOUR);
SET @comment_41 = LAST_INSERT_ID();
INSERT INTO comments (review_id, user_id, parent_id, body, created_at, updated_at)
VALUES (@review_ines_hollow, @ines_pixel, @comment_41, '@miguel_retro só agora é que me dizem?', NOW() - INTERVAL 54 HOUR, NOW() - INTERVAL 54 HOUR);
SET @comment_42 = LAST_INSERT_ID();
INSERT INTO comments (review_id, user_id, parent_id, body, created_at, updated_at)
VALUES (@review_ines_hollow, @carolina_boss, NULL, 'Perdida é a maneira certa de jogar.', NOW() - INTERVAL 50 HOUR, NOW() - INTERVAL 50 HOUR);
SET @comment_43 = LAST_INSERT_ID();
INSERT INTO comments (review_id, user_id, parent_id, body, created_at, updated_at)
VALUES (@review_bea_hades, @sofia_lua, NULL, 'Eu perdia só para fazer festas ao Cérbero.', NOW() - INTERVAL 105 HOUR, NOW() - INTERVAL 105 HOUR);
SET @comment_44 = LAST_INSERT_ID();
INSERT INTO comments (review_id, user_id, parent_id, body, created_at, updated_at)
VALUES (@review_bea_hades, @beatriz_indie, @comment_44, '@sofia_lua é a verdadeira razão do jogo.', NOW() - INTERVAL 104 HOUR, NOW() - INTERVAL 104 HOUR);
SET @comment_45 = LAST_INSERT_ID();
INSERT INTO comments (review_id, user_id, parent_id, body, created_at, updated_at)
VALUES (@review_leonor_rdr, @vasco_lento, NULL, 'Parei duas semanas antes do fim, só para não acabar.', NOW() - INTERVAL 130 HOUR, NOW() - INTERVAL 130 HOUR);
SET @comment_46 = LAST_INSERT_ID();
INSERT INTO comments (review_id, user_id, parent_id, body, created_at, updated_at)
VALUES (@review_leonor_rdr, @leonor_save, @comment_46, '@vasco_lento percebo tão bem.', NOW() - INTERVAL 129 HOUR, NOW() - INTERVAL 129 HOUR);
SET @comment_47 = LAST_INSERT_ID();
INSERT INTO comments (review_id, user_id, parent_id, body, created_at, updated_at)
VALUES (@review_gui_portal, @tiago88, NULL, 'Partir ao meio como? Explica lá isso.', NOW() - INTERVAL 215 HOUR, NOW() - INTERVAL 215 HOUR);
SET @comment_48 = LAST_INSERT_ID();
INSERT INTO comments (review_id, user_id, parent_id, body, created_at, updated_at)
VALUES (@review_gui_portal, @gui_speedrun, @comment_48, '@tiago88 um dia mostro-te. Traz lanche.', NOW() - INTERVAL 214 HOUR, NOW() - INTERVAL 214 HOUR);
SET @comment_49 = LAST_INSERT_ID();
INSERT INTO comments (review_id, user_id, parent_id, body, created_at, updated_at)
VALUES (@review_gui_celeste, @miguel_retro, NULL, 'Eu ainda estou no hotel. Não digo há quanto tempo.', NOW() - INTERVAL 14 HOUR, NOW() - INTERVAL 14 HOUR);
SET @comment_50 = LAST_INSERT_ID();
INSERT INTO comments (review_id, user_id, parent_id, body, created_at, updated_at)
VALUES (@review_marta_disco, @leonor_save, NULL, 'A gravata tem sempre razão.', NOW() - INTERVAL 90 HOUR, NOW() - INTERVAL 90 HOUR);
SET @comment_51 = LAST_INSERT_ID();
INSERT INTO comments (review_id, user_id, parent_id, body, created_at, updated_at)
VALUES (@review_duarte_portal, @miguel_retro, NULL, 'E sem um único tiro. Já não se fazem assim.', NOW() - INTERVAL 270 HOUR, NOW() - INTERVAL 270 HOUR);
SET @comment_52 = LAST_INSERT_ID();
INSERT INTO comments (review_id, user_id, parent_id, body, created_at, updated_at)
VALUES (@review_leonor_zelda, @sofia_lua, NULL, 'E depois começa a chover a meio da subida.', NOW() - INTERVAL 345 HOUR, NOW() - INTERVAL 345 HOUR);
SET @comment_53 = LAST_INSERT_ID();
INSERT INTO comments (review_id, user_id, parent_id, body, created_at, updated_at)
VALUES (@review_leonor_zelda, @leonor_save, @comment_53, '@sofia_lua sempre. Sempre!', NOW() - INTERVAL 344 HOUR, NOW() - INTERVAL 344 HOUR);
SET @comment_54 = LAST_INSERT_ID();
INSERT INTO comments (review_id, user_id, parent_id, body, created_at, updated_at)
VALUES (@review_carol_elden, @rafa_souls, NULL, 'O espaço entre eles é metade da graça.', NOW() - INTERVAL 36 HOUR, NOW() - INTERVAL 36 HOUR);
SET @comment_55 = LAST_INSERT_ID();
INSERT INTO comments (review_id, user_id, parent_id, body, created_at, updated_at)
VALUES (@review_carol_elden, @carolina_boss, @comment_55, '@rafa_souls lá estás tu.', NOW() - INTERVAL 35 HOUR, NOW() - INTERVAL 35 HOUR);
SET @comment_56 = LAST_INSERT_ID();
INSERT INTO comments (review_id, user_id, parent_id, body, created_at, updated_at)
VALUES (@review_sofia_zelda, @leonor_save, NULL, 'Cozinhar é a história principal.', NOW() - INTERVAL 44 HOUR, NOW() - INTERVAL 44 HOUR);
SET @comment_57 = LAST_INSERT_ID();
INSERT INTO comments (review_id, user_id, parent_id, body, created_at, updated_at)
VALUES (@review_miguel_celeste, @ines_pixel, NULL, 'Quando chegares ao topo, avisa.', NOW() - INTERVAL 80 HOUR, NOW() - INTERVAL 80 HOUR);
SET @comment_58 = LAST_INSERT_ID();

INSERT INTO review_likes (user_id, review_id) VALUES
    (@rafa_souls, @review_marta_baldur),
    (@leonor_save, @review_marta_baldur),
    (@ines_pixel, @review_marta_baldur),
    (@carolina_boss, @review_marta_baldur),
    (@tiago88, @review_marta_baldur),
    (@vasco_lento, @review_marta_baldur),
    (@rafa_souls, @review_marta_disco),
    (@beatriz_indie, @review_marta_disco),
    (@rafa_souls, @review_marta_elden),
    (@carolina_boss, @review_marta_elden),
    (@leonor_save, @review_marta_witcher),
    (@duarte_fps, @review_tiago_portal),
    (@gui_speedrun, @review_tiago_portal),
    (@miguel_retro, @review_tiago_portal),
    (@marta_rpg, @review_tiago_portal),
    (@duarte_fps, @review_tiago_minecraft),
    (@ines_pixel, @review_tiago_minecraft),
    (@sofia_lua, @review_tiago_minecraft),
    (@beatriz_indie, @review_ines_celeste),
    (@gui_speedrun, @review_ines_celeste),
    (@sofia_lua, @review_ines_celeste),
    (@miguel_retro, @review_ines_celeste),
    (@marta_rpg, @review_ines_celeste),
    (@carolina_boss, @review_ines_celeste),
    (@leonor_save, @review_ines_celeste),
    (@sofia_lua, @review_ines_stardew),
    (@beatriz_indie, @review_ines_stardew),
    (@carolina_boss, @review_rafa_blood),
    (@marta_rpg, @review_rafa_blood),
    (@gui_speedrun, @review_rafa_blood),
    (@marta_rpg, @review_rafa_elden),
    (@carolina_boss, @review_rafa_elden),
    (@leonor_save, @review_rafa_elden),
    (@duarte_fps, @review_rafa_elden),
    (@ines_pixel, @review_bea_outer),
    (@vasco_lento, @review_bea_outer),
    (@sofia_lua, @review_bea_outer),
    (@carolina_boss, @review_bea_outer),
    (@marta_rpg, @review_bea_outer),
    (@carolina_boss, @review_bea_hades),
    (@ines_pixel, @review_bea_hades),
    (@tiago88, @review_duarte_portal),
    (@gui_speedrun, @review_duarte_portal),
    (@tiago88, @review_duarte_rdr),
    (@ines_pixel, @review_sofia_stardew),
    (@beatriz_indie, @review_sofia_stardew),
    (@leonor_save, @review_sofia_stardew),
    (@sofia_lua, @review_leonor_zelda),
    (@marta_rpg, @review_leonor_zelda),
    (@vasco_lento, @review_leonor_zelda),
    (@rafa_souls, @review_leonor_zelda),
    (@vasco_lento, @review_leonor_rdr),
    (@marta_rpg, @review_leonor_rdr),
    (@ines_pixel, @review_miguel_tetris),
    (@beatriz_indie, @review_carol_hades),
    (@rafa_souls, @review_carol_hades),
    (@gui_speedrun, @review_carol_hades),
    (@carolina_boss, @review_gui_silksong),
    (@tiago88, @review_gui_silksong),
    (@rafa_souls, @review_gui_silksong),
    (@ines_pixel, @review_gui_celeste),
    (@beatriz_indie, @review_gui_celeste),
    (@leonor_save, @review_vasco_rdr),
    (@marta_rpg, @review_vasco_rdr);

INSERT INTO comment_likes (user_id, comment_id) VALUES
    (@rafa_souls, @comment_2),
    (@leonor_save, @comment_2),
    (@carolina_boss, @comment_2),
    (@marta_rpg, @comment_5),
    (@beatriz_indie, @comment_7),
    (@gui_speedrun, @comment_7),
    (@rafa_souls, @comment_9),
    (@rafa_souls, @comment_13),
    (@carolina_boss, @comment_13),
    (@beatriz_indie, @comment_19),
    (@rafa_souls, @comment_19),
    (@gui_speedrun, @comment_19),
    (@carolina_boss, @comment_22),
    (@tiago88, @comment_22),
    (@gui_speedrun, @comment_23),
    (@ines_pixel, @comment_25),
    (@duarte_fps, @comment_28),
    (@ines_pixel, @comment_30),
    (@vasco_lento, @comment_33),
    (@rafa_souls, @comment_33),
    (@sofia_lua, @comment_36),
    (@duarte_fps, @comment_39),
    (@leonor_save, @comment_39),
    (@beatriz_indie, @comment_44),
    (@ines_pixel, @comment_44),
    (@leonor_save, @comment_46),
    (@marta_rpg, @comment_46),
    (@leonor_save, @comment_53),
    (@marta_rpg, @comment_53),
    (@marta_rpg, @comment_55),
    (@miguel_retro, @comment_58);

INSERT INTO review_mentions (review_id, user_id, username) VALUES
    (@review_ines_celeste, @beatriz_indie, 'beatriz_indie'),
    (@review_leonor_witcher, @marta_rpg, 'marta_rpg'),
    (@review_gui_silksong, @carolina_boss, 'carolina_boss'),
    (@review_marta_disco, @rafa_souls, 'rafa_souls');

INSERT INTO comment_mentions (comment_id, user_id, username) VALUES
    (@comment_2, @rafa_souls, 'rafa_souls'),
    (@comment_4, @leonor_save, 'leonor_save'),
    (@comment_10, @carolina_boss, 'carolina_boss'),
    (@comment_7, @beatriz_indie, 'beatriz_indie'),
    (@comment_25, @ines_pixel, 'ines_pixel'),
    (@comment_15, @ines_pixel, 'ines_pixel'),
    (@comment_12, @marta_rpg, 'marta_rpg'),
    (@comment_13, @carolina_boss, 'carolina_boss'),
    (@comment_19, @rafa_souls, 'rafa_souls'),
    (@comment_28, @duarte_fps, 'duarte_fps'),
    (@comment_22, @carolina_boss, 'carolina_boss'),
    (@comment_17, @leonor_save, 'leonor_save'),
    (@comment_30, @ines_pixel, 'ines_pixel'),
    (@comment_33, @vasco_lento, 'vasco_lento'),
    (@comment_36, @sofia_lua, 'sofia_lua'),
    (@comment_38, @miguel_retro, 'miguel_retro'),
    (@comment_40, @vasco_lento, 'vasco_lento'),
    (@comment_42, @miguel_retro, 'miguel_retro'),
    (@comment_45, @sofia_lua, 'sofia_lua'),
    (@comment_47, @vasco_lento, 'vasco_lento'),
    (@comment_49, @tiago88, 'tiago88'),
    (@comment_54, @sofia_lua, 'sofia_lua'),
    (@comment_56, @rafa_souls, 'rafa_souls');

INSERT INTO follows (follower_id, followed_id, status, created_at) VALUES
    (@marta_rpg, @rafa_souls, 'accepted', NOW() - INTERVAL 1434 HOUR),
    (@marta_rpg, @leonor_save, 'accepted', NOW() - INTERVAL 1023 HOUR),
    (@marta_rpg, @ines_pixel, 'accepted', NOW() - INTERVAL 1476 HOUR),
    (@marta_rpg, @carolina_boss, 'accepted', NOW() - INTERVAL 753 HOUR),
    (@marta_rpg, @vasco_lento, 'accepted', NOW() - INTERVAL 462 HOUR),
    (@tiago88, @duarte_fps, 'accepted', NOW() - INTERVAL 1203 HOUR),
    (@tiago88, @gui_speedrun, 'accepted', NOW() - INTERVAL 600 HOUR),
    (@tiago88, @marta_rpg, 'accepted', NOW() - INTERVAL 1533 HOUR),
    (@tiago88, @sofia_lua, 'pending', NOW() - INTERVAL 14 HOUR),
    (@ines_pixel, @beatriz_indie, 'accepted', NOW() - INTERVAL 1263 HOUR),
    (@ines_pixel, @sofia_lua, 'accepted', NOW() - INTERVAL 1092 HOUR),
    (@ines_pixel, @marta_rpg, 'accepted', NOW() - INTERVAL 1449 HOUR),
    (@ines_pixel, @miguel_retro, 'accepted', NOW() - INTERVAL 894 HOUR),
    (@rafa_souls, @marta_rpg, 'accepted', NOW() - INTERVAL 1395 HOUR),
    (@rafa_souls, @carolina_boss, 'accepted', NOW() - INTERVAL 720 HOUR),
    (@rafa_souls, @gui_speedrun, 'accepted', NOW() - INTERVAL 573 HOUR),
    (@beatriz_indie, @ines_pixel, 'accepted', NOW() - INTERVAL 1242 HOUR),
    (@beatriz_indie, @sofia_lua, 'accepted', NOW() - INTERVAL 1071 HOUR),
    (@beatriz_indie, @carolina_boss, 'accepted', NOW() - INTERVAL 708 HOUR),
    (@duarte_fps, @tiago88, 'accepted', NOW() - INTERVAL 1161 HOUR),
    (@duarte_fps, @gui_speedrun, 'accepted', NOW() - INTERVAL 558 HOUR),
    (@duarte_fps, @miguel_retro, 'pending', NOW() - INTERVAL 7 HOUR),
    (@sofia_lua, @ines_pixel, 'accepted', NOW() - INTERVAL 1056 HOUR),
    (@sofia_lua, @beatriz_indie, 'accepted', NOW() - INTERVAL 1053 HOUR),
    (@sofia_lua, @leonor_save, 'accepted', NOW() - INTERVAL 954 HOUR),
    (@leonor_save, @marta_rpg, 'accepted', NOW() - INTERVAL 951 HOUR),
    (@leonor_save, @sofia_lua, 'accepted', NOW() - INTERVAL 948 HOUR),
    (@leonor_save, @vasco_lento, 'accepted', NOW() - INTERVAL 393 HOUR),
    (@leonor_save, @rafa_souls, 'accepted', NOW() - INTERVAL 942 HOUR),
    (@miguel_retro, @tiago88, 'accepted', NOW() - INTERVAL 843 HOUR),
    (@miguel_retro, @ines_pixel, 'accepted', NOW() - INTERVAL 840 HOUR),
    (@carolina_boss, @rafa_souls, 'accepted', NOW() - INTERVAL 669 HOUR),
    (@carolina_boss, @gui_speedrun, 'accepted', NOW() - INTERVAL 522 HOUR),
    (@carolina_boss, @beatriz_indie, 'accepted', NOW() - INTERVAL 663 HOUR),
    (@carolina_boss, @marta_rpg, 'accepted', NOW() - INTERVAL 660 HOUR),
    (@gui_speedrun, @carolina_boss, 'accepted', NOW() - INTERVAL 513 HOUR),
    (@gui_speedrun, @tiago88, 'accepted', NOW() - INTERVAL 510 HOUR),
    (@gui_speedrun, @vasco_lento, 'pending', NOW() - INTERVAL 23 HOUR),
    (@vasco_lento, @leonor_save, 'accepted', NOW() - INTERVAL 360 HOUR),
    (@vasco_lento, @marta_rpg, 'accepted', NOW() - INTERVAL 357 HOUR);

INSERT INTO notifications (user_id, actor_id, type, review_id, comment_id, read_at, created_at) VALUES
    (@marta_rpg, @tiago88, 'follow', NULL, NULL, NOW() - INTERVAL 1531 HOUR, NOW() - INTERVAL 1533 HOUR),
    (@ines_pixel, @marta_rpg, 'follow', NULL, NULL, NOW() - INTERVAL 1474 HOUR, NOW() - INTERVAL 1476 HOUR),
    (@marta_rpg, @ines_pixel, 'follow', NULL, NULL, NOW() - INTERVAL 1447 HOUR, NOW() - INTERVAL 1449 HOUR),
    (@rafa_souls, @marta_rpg, 'follow', NULL, NULL, NOW() - INTERVAL 1432 HOUR, NOW() - INTERVAL 1434 HOUR),
    (@marta_rpg, @rafa_souls, 'follow', NULL, NULL, NOW() - INTERVAL 1393 HOUR, NOW() - INTERVAL 1395 HOUR),
    (@beatriz_indie, @ines_pixel, 'follow', NULL, NULL, NOW() - INTERVAL 1261 HOUR, NOW() - INTERVAL 1263 HOUR),
    (@ines_pixel, @beatriz_indie, 'follow', NULL, NULL, NOW() - INTERVAL 1240 HOUR, NOW() - INTERVAL 1242 HOUR),
    (@duarte_fps, @tiago88, 'follow', NULL, NULL, NOW() - INTERVAL 1201 HOUR, NOW() - INTERVAL 1203 HOUR),
    (@tiago88, @duarte_fps, 'follow', NULL, NULL, NOW() - INTERVAL 1159 HOUR, NOW() - INTERVAL 1161 HOUR),
    (@sofia_lua, @ines_pixel, 'follow', NULL, NULL, NOW() - INTERVAL 1090 HOUR, NOW() - INTERVAL 1092 HOUR),
    (@ines_pixel, @sofia_lua, 'follow_accepted', NULL, NULL, NOW() - INTERVAL 1089 HOUR, NOW() - INTERVAL 1091 HOUR),
    (@sofia_lua, @beatriz_indie, 'follow', NULL, NULL, NOW() - INTERVAL 1069 HOUR, NOW() - INTERVAL 1071 HOUR),
    (@beatriz_indie, @sofia_lua, 'follow_accepted', NULL, NULL, NOW() - INTERVAL 1068 HOUR, NOW() - INTERVAL 1070 HOUR),
    (@ines_pixel, @sofia_lua, 'follow', NULL, NULL, NOW() - INTERVAL 1054 HOUR, NOW() - INTERVAL 1056 HOUR),
    (@beatriz_indie, @sofia_lua, 'follow', NULL, NULL, NOW() - INTERVAL 1051 HOUR, NOW() - INTERVAL 1053 HOUR),
    (@leonor_save, @marta_rpg, 'follow', NULL, NULL, NOW() - INTERVAL 1021 HOUR, NOW() - INTERVAL 1023 HOUR),
    (@leonor_save, @sofia_lua, 'follow', NULL, NULL, NOW() - INTERVAL 952 HOUR, NOW() - INTERVAL 954 HOUR),
    (@marta_rpg, @leonor_save, 'follow', NULL, NULL, NOW() - INTERVAL 949 HOUR, NOW() - INTERVAL 951 HOUR),
    (@sofia_lua, @leonor_save, 'follow', NULL, NULL, NOW() - INTERVAL 946 HOUR, NOW() - INTERVAL 948 HOUR),
    (@leonor_save, @sofia_lua, 'follow_accepted', NULL, NULL, NOW() - INTERVAL 945 HOUR, NOW() - INTERVAL 947 HOUR),
    (@rafa_souls, @leonor_save, 'follow', NULL, NULL, NOW() - INTERVAL 940 HOUR, NOW() - INTERVAL 942 HOUR),
    (@miguel_retro, @ines_pixel, 'follow', NULL, NULL, NOW() - INTERVAL 892 HOUR, NOW() - INTERVAL 894 HOUR),
    (@ines_pixel, @miguel_retro, 'follow_accepted', NULL, NULL, NOW() - INTERVAL 891 HOUR, NOW() - INTERVAL 893 HOUR),
    (@tiago88, @miguel_retro, 'follow', NULL, NULL, NOW() - INTERVAL 841 HOUR, NOW() - INTERVAL 843 HOUR),
    (@ines_pixel, @miguel_retro, 'follow', NULL, NULL, NOW() - INTERVAL 838 HOUR, NOW() - INTERVAL 840 HOUR),
    (@carolina_boss, @marta_rpg, 'follow', NULL, NULL, NOW() - INTERVAL 751 HOUR, NOW() - INTERVAL 753 HOUR),
    (@carolina_boss, @rafa_souls, 'follow', NULL, NULL, NOW() - INTERVAL 718 HOUR, NOW() - INTERVAL 720 HOUR),
    (@carolina_boss, @beatriz_indie, 'follow', NULL, NULL, NOW() - INTERVAL 706 HOUR, NOW() - INTERVAL 708 HOUR),
    (@rafa_souls, @carolina_boss, 'follow', NULL, NULL, NOW() - INTERVAL 667 HOUR, NOW() - INTERVAL 669 HOUR),
    (@beatriz_indie, @carolina_boss, 'follow', NULL, NULL, NOW() - INTERVAL 661 HOUR, NOW() - INTERVAL 663 HOUR),
    (@marta_rpg, @carolina_boss, 'follow', NULL, NULL, NOW() - INTERVAL 658 HOUR, NOW() - INTERVAL 660 HOUR),
    (@gui_speedrun, @tiago88, 'follow', NULL, NULL, NOW() - INTERVAL 598 HOUR, NOW() - INTERVAL 600 HOUR),
    (@gui_speedrun, @rafa_souls, 'follow', NULL, NULL, NOW() - INTERVAL 571 HOUR, NOW() - INTERVAL 573 HOUR),
    (@gui_speedrun, @duarte_fps, 'follow', NULL, NULL, NOW() - INTERVAL 556 HOUR, NOW() - INTERVAL 558 HOUR),
    (@gui_speedrun, @carolina_boss, 'follow', NULL, NULL, NOW() - INTERVAL 520 HOUR, NOW() - INTERVAL 522 HOUR),
    (@carolina_boss, @gui_speedrun, 'follow', NULL, NULL, NOW() - INTERVAL 511 HOUR, NOW() - INTERVAL 513 HOUR),
    (@tiago88, @gui_speedrun, 'follow', NULL, NULL, NOW() - INTERVAL 508 HOUR, NOW() - INTERVAL 510 HOUR),
    (@marta_rpg, @rafa_souls, 'review_like', @review_marta_baldur, NULL, NOW() - INTERVAL 465 HOUR, NOW() - INTERVAL 467 HOUR),
    (@marta_rpg, @leonor_save, 'review_like', @review_marta_baldur, NULL, NOW() - INTERVAL 461 HOUR, NOW() - INTERVAL 463 HOUR),
    (@vasco_lento, @marta_rpg, 'follow', NULL, NULL, NOW() - INTERVAL 460 HOUR, NOW() - INTERVAL 462 HOUR),
    (@marta_rpg, @vasco_lento, 'follow_accepted', NULL, NULL, NOW() - INTERVAL 459 HOUR, NOW() - INTERVAL 461 HOUR),
    (@marta_rpg, @rafa_souls, 'review_comment', @review_marta_baldur, @comment_1, NOW() - INTERVAL 458 HOUR, NOW() - INTERVAL 460 HOUR),
    (@marta_rpg, @ines_pixel, 'review_like', @review_marta_baldur, NULL, NOW() - INTERVAL 457 HOUR, NOW() - INTERVAL 459 HOUR),
    (@rafa_souls, @marta_rpg, 'comment_reply', @review_marta_baldur, @comment_2, NOW() - INTERVAL 457 HOUR, NOW() - INTERVAL 459 HOUR),
    (@marta_rpg, @carolina_boss, 'review_like', @review_marta_baldur, NULL, NOW() - INTERVAL 453 HOUR, NOW() - INTERVAL 455 HOUR),
    (@marta_rpg, @leonor_save, 'review_comment', @review_marta_baldur, @comment_3, NOW() - INTERVAL 450 HOUR, NOW() - INTERVAL 452 HOUR),
    (@marta_rpg, @tiago88, 'review_like', @review_marta_baldur, NULL, NOW() - INTERVAL 449 HOUR, NOW() - INTERVAL 451 HOUR),
    (@leonor_save, @marta_rpg, 'comment_reply', @review_marta_baldur, @comment_4, NOW() - INTERVAL 448 HOUR, NOW() - INTERVAL 450 HOUR),
    (@marta_rpg, @leonor_save, 'comment_reply', @review_marta_baldur, @comment_5, NOW() - INTERVAL 447 HOUR, NOW() - INTERVAL 449 HOUR),
    (@marta_rpg, @vasco_lento, 'review_like', @review_marta_baldur, NULL, NOW() - INTERVAL 445 HOUR, NOW() - INTERVAL 447 HOUR),
    (@tiago88, @duarte_fps, 'review_like', @review_tiago_portal, NULL, NOW() - INTERVAL 435 HOUR, NOW() - INTERVAL 437 HOUR),
    (@tiago88, @gui_speedrun, 'review_like', @review_tiago_portal, NULL, NOW() - INTERVAL 431 HOUR, NOW() - INTERVAL 433 HOUR),
    (@tiago88, @miguel_retro, 'review_like', @review_tiago_portal, NULL, NOW() - INTERVAL 427 HOUR, NOW() - INTERVAL 429 HOUR),
    (@rafa_souls, @carolina_boss, 'review_like', @review_rafa_blood, NULL, NOW() - INTERVAL 425 HOUR, NOW() - INTERVAL 427 HOUR),
    (@tiago88, @marta_rpg, 'review_like', @review_tiago_portal, NULL, NOW() - INTERVAL 423 HOUR, NOW() - INTERVAL 425 HOUR),
    (@rafa_souls, @carolina_boss, 'review_comment', @review_rafa_blood, @comment_9, NOW() - INTERVAL 423 HOUR, NOW() - INTERVAL 425 HOUR),
    (@carolina_boss, @rafa_souls, 'comment_reply', @review_rafa_blood, @comment_10, NOW() - INTERVAL 422 HOUR, NOW() - INTERVAL 424 HOUR),
    (@rafa_souls, @marta_rpg, 'review_like', @review_rafa_blood, NULL, NOW() - INTERVAL 421 HOUR, NOW() - INTERVAL 423 HOUR),
    (@rafa_souls, @gui_speedrun, 'review_like', @review_rafa_blood, NULL, NOW() - INTERVAL 417 HOUR, NOW() - INTERVAL 419 HOUR),
    (@beatriz_indie, @ines_pixel, 'review_mention', @review_ines_celeste, NULL, NOW() - INTERVAL 408 HOUR, NOW() - INTERVAL 410 HOUR),
    (@ines_pixel, @beatriz_indie, 'review_like', @review_ines_celeste, NULL, NOW() - INTERVAL 405 HOUR, NOW() - INTERVAL 407 HOUR),
    (@ines_pixel, @beatriz_indie, 'review_comment', @review_ines_celeste, @comment_6, NOW() - INTERVAL 403 HOUR, NOW() - INTERVAL 405 HOUR),
    (@beatriz_indie, @ines_pixel, 'comment_reply', @review_ines_celeste, @comment_7, NOW() - INTERVAL 402 HOUR, NOW() - INTERVAL 404 HOUR),
    (@ines_pixel, @gui_speedrun, 'review_like', @review_ines_celeste, NULL, NOW() - INTERVAL 401 HOUR, NOW() - INTERVAL 403 HOUR),
    (@ines_pixel, @sofia_lua, 'review_like', @review_ines_celeste, NULL, NOW() - INTERVAL 397 HOUR, NOW() - INTERVAL 399 HOUR),
    (@ines_pixel, @gui_speedrun, 'review_comment', @review_ines_celeste, @comment_8, NOW() - INTERVAL 396 HOUR, NOW() - INTERVAL 398 HOUR),
    (@ines_pixel, @miguel_retro, 'review_like', @review_ines_celeste, NULL, NOW() - INTERVAL 393 HOUR, NOW() - INTERVAL 395 HOUR),
    (@vasco_lento, @leonor_save, 'follow', NULL, NULL, NOW() - INTERVAL 391 HOUR, NOW() - INTERVAL 393 HOUR),
    (@leonor_save, @vasco_lento, 'follow_accepted', NULL, NULL, NOW() - INTERVAL 390 HOUR, NOW() - INTERVAL 392 HOUR),
    (@ines_pixel, @marta_rpg, 'review_like', @review_ines_celeste, NULL, NOW() - INTERVAL 389 HOUR, NOW() - INTERVAL 391 HOUR),
    (@marta_rpg, @leonor_save, 'review_like', @review_marta_witcher, NULL, NOW() - INTERVAL 385 HOUR, NOW() - INTERVAL 387 HOUR),
    (@ines_pixel, @carolina_boss, 'review_like', @review_ines_celeste, NULL, NOW() - INTERVAL 385 HOUR, NOW() - INTERVAL 387 HOUR),
    (@ines_pixel, @leonor_save, 'review_like', @review_ines_celeste, NULL, NOW() - INTERVAL 381 HOUR, NOW() - INTERVAL 383 HOUR),
    (@beatriz_indie, @ines_pixel, 'review_like', @review_bea_outer, NULL, NOW() - INTERVAL 375 HOUR, NOW() - INTERVAL 377 HOUR),
    (@beatriz_indie, @vasco_lento, 'review_like', @review_bea_outer, NULL, NOW() - INTERVAL 371 HOUR, NOW() - INTERVAL 373 HOUR),
    (@beatriz_indie, @sofia_lua, 'review_like', @review_bea_outer, NULL, NOW() - INTERVAL 367 HOUR, NOW() - INTERVAL 369 HOUR),
    (@beatriz_indie, @carolina_boss, 'review_like', @review_bea_outer, NULL, NOW() - INTERVAL 363 HOUR, NOW() - INTERVAL 365 HOUR),
    (@beatriz_indie, @marta_rpg, 'review_like', @review_bea_outer, NULL, NOW() - INTERVAL 359 HOUR, NOW() - INTERVAL 361 HOUR),
    (@leonor_save, @vasco_lento, 'follow', NULL, NULL, NOW() - INTERVAL 358 HOUR, NOW() - INTERVAL 360 HOUR),
    (@marta_rpg, @vasco_lento, 'follow', NULL, NULL, NOW() - INTERVAL 355 HOUR, NOW() - INTERVAL 357 HOUR),
    (@leonor_save, @sofia_lua, 'review_like', @review_leonor_zelda, NULL, NOW() - INTERVAL 355 HOUR, NOW() - INTERVAL 357 HOUR),
    (@leonor_save, @marta_rpg, 'review_like', @review_leonor_zelda, NULL, NOW() - INTERVAL 351 HOUR, NOW() - INTERVAL 353 HOUR),
    (@leonor_save, @marta_rpg, 'review_comment', @review_leonor_zelda, @comment_31, NOW() - INTERVAL 348 HOUR, NOW() - INTERVAL 350 HOUR),
    (@leonor_save, @vasco_lento, 'review_like', @review_leonor_zelda, NULL, NOW() - INTERVAL 347 HOUR, NOW() - INTERVAL 349 HOUR),
    (@leonor_save, @rafa_souls, 'review_like', @review_leonor_zelda, NULL, NOW() - INTERVAL 343 HOUR, NOW() - INTERVAL 345 HOUR),
    (@sofia_lua, @ines_pixel, 'review_like', @review_sofia_stardew, NULL, NOW() - INTERVAL 315 HOUR, NOW() - INTERVAL 317 HOUR),
    (@sofia_lua, @beatriz_indie, 'review_like', @review_sofia_stardew, NULL, NOW() - INTERVAL 311 HOUR, NOW() - INTERVAL 313 HOUR),
    (@sofia_lua, @ines_pixel, 'review_comment', @review_sofia_stardew, @comment_24, NOW() - INTERVAL 308 HOUR, NOW() - INTERVAL 310 HOUR),
    (@sofia_lua, @leonor_save, 'review_like', @review_sofia_stardew, NULL, NOW() - INTERVAL 307 HOUR, NOW() - INTERVAL 309 HOUR),
    (@ines_pixel, @sofia_lua, 'comment_reply', @review_sofia_stardew, @comment_25, NOW() - INTERVAL 307 HOUR, NOW() - INTERVAL 309 HOUR),
    (@beatriz_indie, @ines_pixel, 'review_comment', @review_bea_outer, @comment_14, NOW() - INTERVAL 298 HOUR, NOW() - INTERVAL 300 HOUR),
    (@ines_pixel, @beatriz_indie, 'comment_reply', @review_bea_outer, @comment_15, NOW() - INTERVAL 297 HOUR, NOW() - INTERVAL 299 HOUR),
    (@rafa_souls, @marta_rpg, 'review_like', @review_rafa_elden, NULL, NOW() - INTERVAL 295 HOUR, NOW() - INTERVAL 297 HOUR),
    (@rafa_souls, @marta_rpg, 'review_comment', @review_rafa_elden, @comment_11, NOW() - INTERVAL 293 HOUR, NOW() - INTERVAL 295 HOUR),
    (@rafa_souls, @carolina_boss, 'review_like', @review_rafa_elden, NULL, NOW() - INTERVAL 291 HOUR, NOW() - INTERVAL 293 HOUR),
    (@marta_rpg, @carolina_boss, 'comment_reply', @review_rafa_elden, @comment_12, NOW() - INTERVAL 288 HOUR, NOW() - INTERVAL 290 HOUR),
    (@rafa_souls, @carolina_boss, 'review_comment', @review_rafa_elden, @comment_12, NOW() - INTERVAL 288 HOUR, NOW() - INTERVAL 290 HOUR),
    (@rafa_souls, @leonor_save, 'review_like', @review_rafa_elden, NULL, NOW() - INTERVAL 287 HOUR, NOW() - INTERVAL 289 HOUR),
    (@carolina_boss, @marta_rpg, 'comment_mention', @review_rafa_elden, @comment_13, NOW() - INTERVAL 286 HOUR, NOW() - INTERVAL 288 HOUR),
    (@rafa_souls, @marta_rpg, 'review_comment', @review_rafa_elden, @comment_13, NOW() - INTERVAL 286 HOUR, NOW() - INTERVAL 288 HOUR),
    (@miguel_retro, @ines_pixel, 'review_like', @review_miguel_tetris, NULL, NOW() - INTERVAL 285 HOUR, NOW() - INTERVAL 287 HOUR),
    (@rafa_souls, @duarte_fps, 'review_like', @review_rafa_elden, NULL, NOW() - INTERVAL 283 HOUR, NOW() - INTERVAL 285 HOUR),
    (@duarte_fps, @tiago88, 'review_like', @review_duarte_portal, NULL, NOW() - INTERVAL 275 HOUR, NOW() - INTERVAL 277 HOUR),
    (@duarte_fps, @gui_speedrun, 'review_like', @review_duarte_portal, NULL, NOW() - INTERVAL 271 HOUR, NOW() - INTERVAL 273 HOUR),
    (@carolina_boss, @beatriz_indie, 'review_like', @review_carol_hades, NULL, NOW() - INTERVAL 235 HOUR, NOW() - INTERVAL 237 HOUR),
    (@carolina_boss, @rafa_souls, 'review_comment', @review_carol_hades, @comment_18, NOW() - INTERVAL 233 HOUR, NOW() - INTERVAL 235 HOUR),
    (@rafa_souls, @carolina_boss, 'comment_reply', @review_carol_hades, @comment_19, NOW() - INTERVAL 232 HOUR, NOW() - INTERVAL 234 HOUR),
    (@carolina_boss, @rafa_souls, 'review_like', @review_carol_hades, NULL, NOW() - INTERVAL 231 HOUR, NOW() - INTERVAL 233 HOUR),
    (@carolina_boss, @beatriz_indie, 'review_comment', @review_carol_hades, @comment_20, NOW() - INTERVAL 228 HOUR, NOW() - INTERVAL 230 HOUR),
    (@carolina_boss, @gui_speedrun, 'review_like', @review_carol_hades, NULL, NOW() - INTERVAL 227 HOUR, NOW() - INTERVAL 229 HOUR),
    (@ines_pixel, @sofia_lua, 'review_like', @review_ines_stardew, NULL, NOW() - INTERVAL 205 HOUR, NOW() - INTERVAL 207 HOUR),
    (@ines_pixel, @beatriz_indie, 'review_like', @review_ines_stardew, NULL, NOW() - INTERVAL 201 HOUR, NOW() - INTERVAL 203 HOUR),
    (@marta_rpg, @leonor_save, 'review_mention', @review_leonor_witcher, NULL, NOW() - INTERVAL 178 HOUR, NOW() - INTERVAL 180 HOUR),
    (@vasco_lento, @leonor_save, 'review_like', @review_vasco_rdr, NULL, NOW() - INTERVAL 155 HOUR, NOW() - INTERVAL 157 HOUR),
    (@vasco_lento, @leonor_save, 'review_comment', @review_vasco_rdr, @comment_26, NOW() - INTERVAL 153 HOUR, NOW() - INTERVAL 155 HOUR),
    (@vasco_lento, @marta_rpg, 'review_like', @review_vasco_rdr, NULL, NOW() - INTERVAL 151 HOUR, NOW() - INTERVAL 153 HOUR),
    (@tiago88, @duarte_fps, 'review_comment', @review_tiago_minecraft, @comment_27, NOW() - INTERVAL 146 HOUR, NOW() - INTERVAL 148 HOUR),
    (@tiago88, @duarte_fps, 'review_like', @review_tiago_minecraft, NULL, NOW() - INTERVAL 145 HOUR, NOW() - INTERVAL 147 HOUR),
    (@duarte_fps, @tiago88, 'comment_reply', @review_tiago_minecraft, @comment_28, NOW() - INTERVAL 145 HOUR, NOW() - INTERVAL 147 HOUR),
    (@tiago88, @ines_pixel, 'review_like', @review_tiago_minecraft, NULL, NOW() - INTERVAL 141 HOUR, NOW() - INTERVAL 143 HOUR),
    (@tiago88, @sofia_lua, 'review_like', @review_tiago_minecraft, NULL, NOW() - INTERVAL 137 HOUR, NOW() - INTERVAL 139 HOUR),
    (@leonor_save, @vasco_lento, 'review_like', @review_leonor_rdr, NULL, NOW() - INTERVAL 130 HOUR, NOW() - INTERVAL 132 HOUR),
    (@leonor_save, @marta_rpg, 'review_like', @review_leonor_rdr, NULL, NOW() - INTERVAL 126 HOUR, NOW() - INTERVAL 128 HOUR),
    (@beatriz_indie, @carolina_boss, 'review_like', @review_bea_hades, NULL, NOW() - INTERVAL 105 HOUR, NOW() - INTERVAL 107 HOUR),
    (@beatriz_indie, @ines_pixel, 'review_like', @review_bea_hades, NULL, NOW() - INTERVAL 101 HOUR, NOW() - INTERVAL 103 HOUR),
    (@carolina_boss, @gui_speedrun, 'review_mention', @review_gui_silksong, NULL, NOW() - INTERVAL 98 HOUR, NOW() - INTERVAL 100 HOUR),
    (@gui_speedrun, @carolina_boss, 'review_like', @review_gui_silksong, NULL, NOW() - INTERVAL 95 HOUR, NOW() - INTERVAL 97 HOUR),
    (@gui_speedrun, @carolina_boss, 'review_comment', @review_gui_silksong, @comment_21, NOW() - INTERVAL 94 HOUR, NOW() - INTERVAL 96 HOUR),
    (@rafa_souls, @marta_rpg, 'review_mention', @review_marta_disco, NULL, NOW() - INTERVAL 93 HOUR, NOW() - INTERVAL 95 HOUR),
    (@carolina_boss, @gui_speedrun, 'comment_reply', @review_gui_silksong, @comment_22, NOW() - INTERVAL 93 HOUR, NOW() - INTERVAL 95 HOUR),
    (@gui_speedrun, @tiago88, 'review_like', @review_gui_silksong, NULL, NOW() - INTERVAL 91 HOUR, NOW() - INTERVAL 93 HOUR),
    (@gui_speedrun, @tiago88, 'comment_reply', @review_gui_silksong, @comment_23, NOW() - INTERVAL 91 HOUR, NOW() - INTERVAL 93 HOUR),
    (@marta_rpg, @rafa_souls, 'review_like', @review_marta_disco, NULL, NOW() - INTERVAL 90 HOUR, NOW() - INTERVAL 92 HOUR),
    (@gui_speedrun, @rafa_souls, 'review_like', @review_gui_silksong, NULL, NOW() - INTERVAL 87 HOUR, NOW() - INTERVAL 89 HOUR),
    (@marta_rpg, @beatriz_indie, 'review_like', @review_marta_disco, NULL, NOW() - INTERVAL 86 HOUR, NOW() - INTERVAL 88 HOUR),
    (@duarte_fps, @tiago88, 'review_like', @review_duarte_rdr, NULL, NOW() - INTERVAL 70 HOUR, NOW() - INTERVAL 72 HOUR),
    (@duarte_fps, @leonor_save, 'review_comment', @review_duarte_rdr, @comment_16, NOW() - INTERVAL 68 HOUR, NOW() - INTERVAL 70 HOUR),
    (@leonor_save, @duarte_fps, 'comment_reply', @review_duarte_rdr, @comment_17, NOW() - INTERVAL 67 HOUR, NOW() - INTERVAL 69 HOUR),
    (@marta_rpg, @rafa_souls, 'review_like', @review_marta_elden, NULL, NULL, NOW() - INTERVAL 25 HOUR),
    (@vasco_lento, @gui_speedrun, 'follow_request', NULL, NULL, NULL, NOW() - INTERVAL 23 HOUR),
    (@marta_rpg, @carolina_boss, 'review_like', @review_marta_elden, NULL, NULL, NOW() - INTERVAL 21 HOUR),
    (@gui_speedrun, @ines_pixel, 'review_like', @review_gui_celeste, NULL, NULL, NOW() - INTERVAL 17 HOUR),
    (@gui_speedrun, @ines_pixel, 'review_comment', @review_gui_celeste, @comment_29, NULL, NOW() - INTERVAL 16 HOUR),
    (@ines_pixel, @gui_speedrun, 'comment_reply', @review_gui_celeste, @comment_30, NULL, NOW() - INTERVAL 15 HOUR),
    (@sofia_lua, @tiago88, 'follow_request', NULL, NULL, NULL, NOW() - INTERVAL 14 HOUR),
    (@gui_speedrun, @beatriz_indie, 'review_like', @review_gui_celeste, NULL, NULL, NOW() - INTERVAL 13 HOUR),
    (@miguel_retro, @duarte_fps, 'follow_request', NULL, NULL, NULL, NOW() - INTERVAL 7 HOUR),
    (@marta_rpg, @vasco_lento, 'review_comment', @review_marta_elden, @comment_32, NULL, NOW() - INTERVAL 26 HOUR),
    (@vasco_lento, @marta_rpg, 'comment_reply', @review_marta_elden, @comment_33, NULL, NOW() - INTERVAL 25 HOUR),
    (@marta_rpg, @rafa_souls, 'review_comment', @review_marta_elden, @comment_34, NULL, NOW() - INTERVAL 24 HOUR),
    (@ines_pixel, @sofia_lua, 'review_comment', @review_ines_stardew, @comment_35, NOW() - INTERVAL 203 HOUR, NOW() - INTERVAL 205 HOUR),
    (@sofia_lua, @ines_pixel, 'comment_reply', @review_ines_stardew, @comment_36, NOW() - INTERVAL 202 HOUR, NOW() - INTERVAL 204 HOUR),
    (@tiago88, @miguel_retro, 'review_comment', @review_tiago_portal, @comment_37, NOW() - INTERVAL 428 HOUR, NOW() - INTERVAL 430 HOUR),
    (@miguel_retro, @tiago88, 'comment_reply', @review_tiago_portal, @comment_38, NOW() - INTERVAL 427 HOUR, NOW() - INTERVAL 429 HOUR),
    (@duarte_fps, @vasco_lento, 'review_comment', @review_duarte_rdr, @comment_39, NOW() - INTERVAL 64 HOUR, NOW() - INTERVAL 66 HOUR),
    (@vasco_lento, @duarte_fps, 'comment_reply', @review_duarte_rdr, @comment_40, NOW() - INTERVAL 63 HOUR, NOW() - INTERVAL 65 HOUR),
    (@ines_pixel, @miguel_retro, 'review_comment', @review_ines_hollow, @comment_41, NOW() - INTERVAL 53 HOUR, NOW() - INTERVAL 55 HOUR),
    (@miguel_retro, @ines_pixel, 'comment_reply', @review_ines_hollow, @comment_42, NOW() - INTERVAL 52 HOUR, NOW() - INTERVAL 54 HOUR),
    (@ines_pixel, @carolina_boss, 'review_comment', @review_ines_hollow, @comment_43, NOW() - INTERVAL 48 HOUR, NOW() - INTERVAL 50 HOUR),
    (@beatriz_indie, @sofia_lua, 'review_comment', @review_bea_hades, @comment_44, NOW() - INTERVAL 103 HOUR, NOW() - INTERVAL 105 HOUR),
    (@sofia_lua, @beatriz_indie, 'comment_reply', @review_bea_hades, @comment_45, NOW() - INTERVAL 102 HOUR, NOW() - INTERVAL 104 HOUR),
    (@leonor_save, @vasco_lento, 'review_comment', @review_leonor_rdr, @comment_46, NOW() - INTERVAL 128 HOUR, NOW() - INTERVAL 130 HOUR),
    (@vasco_lento, @leonor_save, 'comment_reply', @review_leonor_rdr, @comment_47, NOW() - INTERVAL 127 HOUR, NOW() - INTERVAL 129 HOUR),
    (@gui_speedrun, @tiago88, 'review_comment', @review_gui_portal, @comment_48, NOW() - INTERVAL 213 HOUR, NOW() - INTERVAL 215 HOUR),
    (@tiago88, @gui_speedrun, 'comment_reply', @review_gui_portal, @comment_49, NOW() - INTERVAL 212 HOUR, NOW() - INTERVAL 214 HOUR),
    (@gui_speedrun, @miguel_retro, 'review_comment', @review_gui_celeste, @comment_50, NULL, NOW() - INTERVAL 14 HOUR),
    (@marta_rpg, @leonor_save, 'review_comment', @review_marta_disco, @comment_51, NOW() - INTERVAL 88 HOUR, NOW() - INTERVAL 90 HOUR),
    (@duarte_fps, @miguel_retro, 'review_comment', @review_duarte_portal, @comment_52, NOW() - INTERVAL 268 HOUR, NOW() - INTERVAL 270 HOUR),
    (@leonor_save, @sofia_lua, 'review_comment', @review_leonor_zelda, @comment_53, NOW() - INTERVAL 343 HOUR, NOW() - INTERVAL 345 HOUR),
    (@sofia_lua, @leonor_save, 'comment_reply', @review_leonor_zelda, @comment_54, NOW() - INTERVAL 342 HOUR, NOW() - INTERVAL 344 HOUR),
    (@carolina_boss, @rafa_souls, 'review_comment', @review_carol_elden, @comment_55, NULL, NOW() - INTERVAL 36 HOUR),
    (@rafa_souls, @carolina_boss, 'comment_reply', @review_carol_elden, @comment_56, NULL, NOW() - INTERVAL 35 HOUR),
    (@sofia_lua, @leonor_save, 'review_comment', @review_sofia_zelda, @comment_57, NULL, NOW() - INTERVAL 44 HOUR),
    (@miguel_retro, @ines_pixel, 'review_comment', @review_miguel_celeste, @comment_58, NOW() - INTERVAL 78 HOUR, NOW() - INTERVAL 80 HOUR);

UPDATE games
JOIN (
    SELECT scores.id, ROW_NUMBER() OVER (
        ORDER BY scores.score DESC, scores.rank_position IS NULL, scores.rank_position, scores.first_review, scores.id
    ) AS new_position
    FROM (
        SELECT games.id, games.rank_position,
            AVG(CASE WHEN users.is_private = 0 AND users.deleted_at IS NULL THEN reviews.rating END) AS score,
            MIN(reviews.created_at) AS first_review
        FROM games
        LEFT JOIN reviews ON reviews.game_id = games.id
        LEFT JOIN users ON users.id = reviews.user_id
        GROUP BY games.id, games.rank_position
    ) AS scores
) AS ranked ON ranked.id = games.id
SET games.rank_position = ranked.new_position;

UPDATE reviews
JOIN (
    SELECT scores.id, ROW_NUMBER() OVER (
        ORDER BY scores.score DESC, scores.rank_position IS NULL, scores.rank_position, scores.created_at, scores.id
    ) AS new_position
    FROM (
        SELECT reviews.id, reviews.rank_position, reviews.created_at,
            (SELECT COUNT(*) FROM review_likes WHERE review_likes.review_id = reviews.id) AS score
        FROM reviews
    ) AS scores
) AS ranked ON ranked.id = reviews.id
SET reviews.rank_position = ranked.new_position, reviews.updated_at = reviews.updated_at;

COMMIT;
