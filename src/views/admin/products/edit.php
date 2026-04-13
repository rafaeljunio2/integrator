<?php $pageTitle = 'Editar Produto'; ?>
<?php require BASE_PATH . '/src/views/layouts/admin_header.php'; ?>

<?php if (!empty($error)): ?>
    <div class="alert alert-error">⚠️ <?= htmlspecialchars($error) ?></div>
<?php endif; ?>

<div class="page-header">
    <h2>Editar: <?= htmlspecialchars($product['name']) ?></h2>
    <a href="/admin/products" class="btn btn-outline">← Voltar</a>
</div>

<div class="card">
    <div class="card-body">
        <form
            action="/admin/products/edit/<?= $product['id'] ?>"
            method="POST"
            enctype="multipart/form-data"
            novalidate
        >
            <div style="display:grid; grid-template-columns:1fr 1fr; gap:20px;">
                <div class="form-group" style="grid-column: 1 / -1;">
                    <label for="name" class="form-label">Nome do produto <span style="color:#d63031;">*</span></label>
                    <input
                        type="text"
                        id="name"
                        name="name"
                        class="form-control"
                        value="<?= htmlspecialchars($product['name']) ?>"
                        required
                    >
                </div>

                <div class="form-group" style="grid-column: 1 / -1;">
                    <label for="description" class="form-label">Descrição</label>
                    <textarea
                        id="description"
                        name="description"
                        class="form-control"
                        rows="4"
                    ><?= htmlspecialchars($product['description'] ?? '') ?></textarea>
                </div>

                <div class="form-group">
                    <label for="price" class="form-label">Preço (R$) <span style="color:#d63031;">*</span></label>
                    <input
                        type="number"
                        id="price"
                        name="price"
                        class="form-control"
                        value="<?= htmlspecialchars($product['price']) ?>"
                        step="0.01"
                        min="0.01"
                        required
                    >
                </div>

                <div class="form-group">
                    <label for="stock" class="form-label">Estoque</label>
                    <input
                        type="number"
                        id="stock"
                        name="stock"
                        class="form-control"
                        value="<?= htmlspecialchars($product['stock']) ?>"
                        min="0"
                    >
                </div>

                <div class="form-group" style="grid-column: 1 / -1;">
                    <label class="form-label">Imagem atual</label>
                    <?php if ($product['image']): ?>
                        <div style="display:flex; align-items:center; gap:16px; margin-bottom:10px;">
                            <img
                                src="/assets/uploads/<?= htmlspecialchars($product['image']) ?>"
                                alt="Imagem atual"
                                style="width:80px; height:80px; object-fit:cover; border-radius:8px; border:2px solid #dfe6e9;"
                            >
                            <span style="color:#636e72; font-size:0.9rem;">
                                Envie uma nova imagem para substituir
                            </span>
                        </div>
                    <?php else: ?>
                        <p style="color:#636e72; font-size:0.9rem; margin-bottom:8px;">Nenhuma imagem cadastrada.</p>
                    <?php endif; ?>

                    <input
                        type="file"
                        id="image"
                        name="image"
                        class="form-control"
                        accept="image/jpeg,image/png,image/gif,image/webp"
                        onchange="previewImage(this, 'imagePreview')"
                    >
                    <small style="color:#636e72;">JPEG, PNG, GIF ou WebP — máx. 5 MB</small>
                    <img id="imagePreview" class="image-preview" alt="Preview">
                </div>

                <div class="form-group">
                    <div class="form-check">
                        <input
                            type="checkbox"
                            id="active"
                            name="active"
                            value="1"
                            <?= $product['active'] ? 'checked' : '' ?>
                        >
                        <label for="active" class="form-label" style="margin-bottom:0;">Produto ativo</label>
                    </div>
                </div>
            </div>

            <div style="display:flex; gap:12px; margin-top:8px;">
                <button type="submit" class="btn btn-primary">💾 Salvar Alterações</button>
                <a href="/admin/products" class="btn btn-outline">Cancelar</a>
            </div>

        </form>
    </div>
</div>

<?php require BASE_PATH . '/src/views/layouts/admin_footer.php'; ?>
