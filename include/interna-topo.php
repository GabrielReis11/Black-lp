<?php
require_once __DIR__ . '/infos.php';
$servicos = require __DIR__ . '/servicos.php';
$plugins = ['particles' => true];
$contatoGabriel = $gabriel;
$contatoGabriel['whatsapp']['mensagem'] = 'Olá, Gabriel! Vi o site da Black e gostaria de conversar sobre um projeto.';
?>
<!doctype html>
<html lang="pt-BR">
<head>
    <?php require __DIR__ . '/gtm-head.php'; ?>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= e($titulo) ?> | Black Conteúdo Criativo</title>
    <meta name="description" content="<?= e($descricao) ?>">
    <link rel="icon" href="<?= e($site_config['favicon']) ?>">
    <?php require __DIR__ . '/cdns.php'; ?>
    <link rel="stylesheet" href="style/css/style.css">
</head>
<body class="d-flex flex-column min-vh-100">
<?php require __DIR__ . '/gtm-body.php'; ?>
<?php require __DIR__ . '/menu.php'; ?>
<main class="flex-grow-1">
    <?php require __DIR__ . '/cabecalho-interno.php'; ?>
