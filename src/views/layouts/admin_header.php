<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($pageTitle ?? 'Admin') ?> — Integrator Shop</title>
    <link rel="stylesheet" href="/assets/css/style.css">
</head>
<body class="admin-layout">

<div class="admin-wrapper">

    <!-- Sidebar -->
    <aside class="admin-sidebar" id="adminSidebar">
        <div class="sidebar-brand">
            <a href="/" class="brand-link">🛍️ Integrator Shop</a>
        </div>

        <nav class="sidebar-nav">
            <ul>
                <li>
                    <a href="/admin" class="<?= in_array($uri, ['/admin', '/admin/dashboard']) ? 'active' : '' ?>">
                        <span>📊</span> Dashboard
                    </a>
                </li>
                <li>
                    <a href="/admin/products" class="<?= str_starts_with($uri, '/admin/products') ? 'active' : '' ?>">
                        <span>📦</span> Produtos
                    </a>
                </li>
                <li>
                    <a href="/admin/users" class="<?= $uri === '/admin/users' ? 'active' : '' ?>">
                        <span>👥</span> Usuários
                    </a>
                </li>
                <li class="sidebar-divider"></li>
                <li>
                    <a href="/" target="_blank">
                        <span>🌐</span> Ver Loja
                    </a>
                </li>
            </ul>
        </nav>

        <div class="sidebar-footer">
            <span class="sidebar-user">👤 <?= htmlspecialchars(Auth::user()['name']) ?></span>
            <a href="/logout" class="logout-btn">Sair</a>
        </div>
    </aside>

    <!-- Main content -->
    <div class="admin-content">

        <header class="admin-topbar">
            <div class="topbar-left">
                <button class="sidebar-toggle" onclick="toggleSidebar()" aria-label="Toggle sidebar">☰</button>
                <h1><?= htmlspecialchars($pageTitle ?? 'Admin') ?></h1>
            </div>
        </header>

        <div class="admin-body">
