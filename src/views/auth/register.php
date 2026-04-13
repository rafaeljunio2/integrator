<?php $pageTitle = 'Criar conta'; ?>
<?php require BASE_PATH . '/src/views/layouts/header.php'; ?>

<div class="auth-page">
    <div class="auth-card">
        <div class="auth-header">
            <h2 class="auth-title">Criar conta</h2>
            <p class="auth-subtitle">Preencha os dados abaixo para se cadastrar</p>
        </div>

        <?php if (!empty($error)): ?>
            <div class="alert alert-error">⚠️ <?= htmlspecialchars($error) ?></div>
        <?php endif; ?>

        <form action="/register" method="POST" novalidate>
            <div class="form-group">
                <label for="name" class="form-label">Nome completo</label>
                <input
                    type="text"
                    id="name"
                    name="name"
                    class="form-control"
                    placeholder="Seu nome completo"
                    required
                    autocomplete="name"
                >
            </div>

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
                    placeholder="Mínimo 6 caracteres"
                    required
                    minlength="6"
                    autocomplete="new-password"
                >
            </div>

            <div class="form-group">
                <label for="confirm_password" class="form-label">Confirmar senha</label>
                <input
                    type="password"
                    id="confirm_password"
                    name="confirm_password"
                    class="form-control"
                    placeholder="Repita sua senha"
                    required
                    autocomplete="new-password"
                >
            </div>

            <button type="submit" class="btn btn-primary btn-full">Criar conta</button>
        </form>

        <div class="auth-footer">
            Já tem uma conta? <a href="/login">Faça login</a>
        </div>
    </div>
</div>

<?php require BASE_PATH . '/src/views/layouts/footer.php'; ?>
