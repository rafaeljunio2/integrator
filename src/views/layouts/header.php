<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($pageTitle ?? 'Catálogo de Produtos') ?> — Integrator Shop</title>
    <link rel="stylesheet" href="/assets/css/style.css">
</head>
<body>

<header class="main-header">
    <nav class="navbar">
        <a href="/" class="navbar-brand">
            <span class="brand-icon">🛍️</span>
            <span>Integrator Shop</span>
        </a>

        <div class="navbar-nav" id="navbarNav">
            <a href="/" class="nav-link">Produtos</a>

            <?php if (Auth::check()): ?>
                <?php if (Auth::isAdmin()): ?>
                    <a href="/admin" class="nav-link">Painel Admin</a>
                <?php endif; ?>
                <span class="nav-user">Olá, <?= htmlspecialchars(Auth::user()['name']) ?></span>
                <a href="/logout" class="btn btn-outline btn-sm">Sair</a>
            <?php else: ?>
                <a href="/login" class="nav-link">Entrar</a>
                <a href="/register" class="btn btn-primary btn-sm">Cadastrar</a>
            <?php endif; ?>
        </div>

        <button class="navbar-toggle" onclick="toggleMenu()" aria-label="Menu">☰</button>
    </nav>
</header>

<main>
