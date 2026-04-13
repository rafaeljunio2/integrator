<?php $pageTitle = 'Produtos'; ?>
<?php require BASE_PATH . '/src/views/layouts/admin_header.php'; ?>

<?php if (!empty($success)): ?>
    <div class="alert alert-success">✓ <?= htmlspecialchars($success) ?></div>
<?php endif; ?>

<?php if (!empty($error)): ?>
    <div class="alert alert-error">⚠️ <?= htmlspecialchars($error) ?></div>
<?php endif; ?>

<div class="page-header">
    <h2>Lista de Produtos</h2>
    <a href="/admin/products/create" class="btn btn-primary">➕ Novo Produto</a>
</div>

<div class="card">
    <?php if (empty($products)): ?>
        <div class="empty-state">
            <div class="empty-icon">📦</div>
            <h3>Nenhum produto cadastrado</h3>
            <p>Clique em "Novo Produto" para começar.</p>
        </div>
    <?php else: ?>
        <div style="overflow-x:auto;">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Imagem</th>
                        <th>Nome</th>
                        <th>Preço</th>
                        <th>Estoque</th>
                        <th>Status</th>
                        <th>Cadastrado em</th>
                        <th>Ações</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($products as $product): ?>
                        <tr>
                            <td><?= $product['id'] ?></td>
                            <td>
                                <?php if ($product['image']): ?>
                                    <img
                                        src="/assets/uploads/<?= htmlspecialchars($product['image']) ?>"
                                        alt="<?= htmlspecialchars($product['name']) ?>"
                                        class="table-product-img"
                                    >
                                <?php else: ?>
                                    <div class="table-product-placeholder">📦</div>
                                <?php endif; ?>
                            </td>
                            <td>
                                <strong><?= htmlspecialchars($product['name']) ?></strong>
                                <?php if ($product['description']): ?>
                                    <br><small style="color:#636e72;">
                                        <?= htmlspecialchars(mb_substr($product['description'], 0, 60)) ?>
                                        <?= mb_strlen($product['description']) > 60 ? '...' : '' ?>
                                    </small>
                                <?php endif; ?>
                            </td>
                            <td>R$ <?= number_format($product['price'], 2, ',', '.') ?></td>
                            <td><?= $product['stock'] ?></td>
                            <td>
                                <span class="badge <?= $product['active'] ? 'badge-success' : 'badge-danger' ?>">
                                    <?= $product['active'] ? 'Ativo' : 'Inativo' ?>
                                </span>
                            </td>
                            <td><?= date('d/m/Y', strtotime($product['created_at'])) ?></td>
                            <td>
                                <div class="actions">
                                    <a
                                        href="/admin/products/edit/<?= $product['id'] ?>"
                                        class="btn btn-warning btn-sm"
                                    >✏️ Editar</a>

                                    <form
                                        action="/admin/products/delete/<?= $product['id'] ?>"
                                        method="POST"
                                        onsubmit="return confirm('Excluir o produto &quot;<?= htmlspecialchars(addslashes($product['name'])) ?>&quot;? Esta ação não pode ser desfeita.')"
                                    >
                                        <button type="submit" class="btn btn-danger btn-sm">🗑️ Excluir</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>
</div>

<?php require BASE_PATH . '/src/views/layouts/admin_footer.php'; ?>
