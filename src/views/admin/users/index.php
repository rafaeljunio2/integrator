<?php $pageTitle = 'Usuários'; ?>
<?php require BASE_PATH . '/src/views/layouts/admin_header.php'; ?>

<div class="page-header">
    <h2>Usuários Cadastrados</h2>
    <span style="color:#636e72; font-size:0.9rem;"><?= count($users) ?> usuário(s)</span>
</div>

<div class="card">
    <?php if (empty($users)): ?>
        <div class="empty-state">
            <div class="empty-icon">👥</div>
            <h3>Nenhum usuário cadastrado</h3>
        </div>
    <?php else: ?>
        <div style="overflow-x:auto;">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Nome</th>
                        <th>E-mail</th>
                        <th>Permissão</th>
                        <th>Cadastrado em</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($users as $user): ?>
                        <tr>
                            <td><?= $user['id'] ?></td>
                            <td>
                                <div style="display:flex; align-items:center; gap:8px;">
                                    <span style="
                                        width:32px; height:32px; border-radius:50%;
                                        background:<?= $user['role'] === 'admin' ? 'rgba(108,92,231,0.15)' : '#f0f2f5' ?>;
                                        display:inline-flex; align-items:center; justify-content:center;
                                        font-size:1rem;
                                    ">
                                        <?= $user['role'] === 'admin' ? '👑' : '👤' ?>
                                    </span>
                                    <?= htmlspecialchars($user['name']) ?>
                                </div>
                            </td>
                            <td><?= htmlspecialchars($user['email']) ?></td>
                            <td>
                                <span class="badge <?= $user['role'] === 'admin' ? 'badge-admin' : 'badge-user' ?>">
                                    <?= $user['role'] === 'admin' ? 'Admin' : 'Usuário' ?>
                                </span>
                            </td>
                            <td><?= date('d/m/Y H:i', strtotime($user['created_at'])) ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>
</div>

<?php require BASE_PATH . '/src/views/layouts/admin_footer.php'; ?>
