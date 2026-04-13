<?php $pageTitle = 'Login'; ?>
<?php require BASE_PATH . '/src/views/layouts/header.php'; ?>

<div class="auth-page">
    <div class="auth-card">
        <div class="auth-header">
            <h2 class="auth-title">Bem-vindo de volta!</h2>
            <p class="auth-subtitle">Entre com suas credenciais para continuar</p>
        </div>

        <?php if (!empty($error)): ?>
            <div class="alert alert-error">⚠️ <?= htmlspecialchars($error) ?></div>
        <?php endif; ?>

        <?php if (!empty($success)): ?>
            <div class="alert alert-success">✓ <?= htmlspecialchars($success) ?></div>
        <?php endif; ?>

        <form action="/login" method="POST" novalidate>
            <div class="form-group">
                <label for="email" class="form-label">E-mail</label>
                <input
                    type="email"
                    id="email"
                    name="email"
                    class="form-control"
                    placeholder="seu@email.com"
                    required
                    autocomplete="email"
                >
            </div>

            <div class="form-group">
                <label for="password" class="form-label">Senha</label>
                <input
                    type="password"
                    id="password"
                    name="password"
                    class="form-control"
                    placeholder="Sua senha"
                    required
                    autocomplete="current-password"
                >
            </div>

            <button type="submit" class="btn btn-primary btn-full">Entrar</button>
        </form>

        <div class="auth-footer">
            Não tem uma conta? <a href="/register">Cadastre-se grátis</a>
        </div>
    </div>
</div>

<?php require BASE_PATH . '/src/views/layouts/footer.php'; ?>
