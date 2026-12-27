<?php

use Dotenv\Dotenv;

require_once __DIR__ . '/../vendor/autoload.php';

Dotenv::createImmutable(dirname(__DIR__))->load();

$db = App\Core\Database::connection();

echo 'Conectado ao MySQL ' . $db->query('SELECT VERSION()')->fetchColumn();