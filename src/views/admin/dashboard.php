<?php $pageTitle = 'Dashboard'; ?>
<?php require BASE_PATH . '/src/views/layouts/admin_header.php'; ?>

<div class="stats-grid">
    <div class="stat-card">
        <div class="stat-icon purple">📦</div>
        <div class="stat-info">
            <h3><?= $totalProducts ?></h3>
            <p>Total de Produtos</p>
        </div>
    </div>

    <div class="stat-card">
        <div class="stat-icon green">✅</div>
        <div class="stat-info">
            <h3><?= $activeProducts ?></h3>
            <p>Produtos Ativos</p>
        </div>
    </div>

    <div class="stat-card">
        <div class="stat-icon blue">👥</div>
        <div class="stat-info">
            <h3><?= $totalUsers ?></h3>
            <p>Usuários Cadastrados</p>
        </div>
    </div>
</div>

<div style="display:grid; grid-template-columns: 1fr 1fr; gap:20px;">
    <div class="card">
        <div class="card-header">
            <span style="font-weight:600;">Ações rápidas</span>
        </div>
        <div class="card-body" style="display:flex; flex-direction:column; gap:12px;">
            <a href="/admin/products/create" class="btn btn-primary">
                ➕ Novo Produto
            </a>
            <a href="/admin/products" class="btn btn-outline">
                📦 Gerenciar Produtos
            </a>
            <a href="/admin/users" class="btn btn-outline">
                👥 Ver Usuários
            </a>
        </div>
    </div>

    <div class="card">
        <div class="card-header">
            <span style="font-weight:600;">Resumo</span>
        </div>
        <div class="card-body">
            <table style="width:100%; border-collapse:collapse;">
                <tr style="border-bottom:1px solid #f0f2f5;">
                    <td style="padding:10px 0; color:#636e72;">Produtos inativos</td>
                    <td style="padding:10px 0; text-align:right; font-weight:600;">
                        <?= $totalProducts - $activeProducts ?>
                    </td>
                </tr>
                <tr style="border-bottom:1px solid #f0f2f5;">
                    <td style="padding:10px 0; color:#636e72;">Usuários ativos</td>
                    <td style="padding:10px 0; text-align:right; font-weight:600;"><?= $totalUsers ?></td>
                </tr>
                <tr>
                    <td style="padding:10px 0; color:#636e72;">Taxa de produtos ativos</td>
                    <td style="padding:10px 0; text-align:right; font-weight:600;">
                        <?= $totalProducts > 0 ? round(($activeProducts / $totalProducts) * 100) : 0 ?>%
                    </td>
                </tr>
            </table>
        </div>
    </div>
</div>

<?php require BASE_PATH . '/src/views/layouts/admin_footer.php'; ?>
