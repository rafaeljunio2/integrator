<?php $pageTitle = 'Novo Produto'; ?>
<?php require BASE_PATH . '/src/views/layouts/admin_header.php'; ?>

<?php if (!empty($error)): ?>
    <div class="alert alert-error">⚠️ <?= htmlspecialchars($error) ?></div>
<?php endif; ?>

<div class="page-header">
    <h2>Novo Produto</h2>
    <a href="/admin/products" class="btn btn-outline">← Voltar</a>
</div>

<div class="card">
    <div class="card-body">
        <form action="/admin/products/create" method="POST" enctype="multipart/form-data" novalidate>

            <div style="display:grid; grid-template-columns:1fr 1fr; gap:20px;">
                <div class="form-group" style="grid-column: 1 / -1;">
                    <label for="name" class="form-label">Nome do produto <span style="color:#d63031;">*</span></label>
                    <input
                        type="text"
                        id="name"
                        name="name"
                        class="form-control"
                        placeholder="Ex: Notebook Pro X15"
                        required
                    >
                </div>

                <div class="form-group" style="grid-column: 1 / -1;">
                    <label for="description" class="form-label">Descrição</label>
                    <textarea
                        id="description"
                        name="description"
                        class="form-control"
                        placeholder="Descreva o produto..."
                        rows="4"
                    ></textarea>
                </div>

                <div class="form-group">
                    <label for="price" class="form-label">Preço (R$) <span style="color:#d63031;">*</span></label>
                    <input
                        type="number"
                        id="price"
                        name="price"
                        class="form-control"
                        placeholder="0.00"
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
                        placeholder="0"
                        min="0"
                        value="0"
                    >
                </div>

                <div class="form-group" style="grid-column: 1 / -1;">
                    <label for="image" class="form-label">Imagem do produto</label>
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
                        <input type="checkbox" id="active" name="active" value="1" checked>
                        <label for="active" class="form-label" style="margin-bottom:0;">Produto ativo</label>
                    </div>
                </div>
            </div>

            <div style="display:flex; gap:12px; margin-top:8px;">
                <button type="submit" class="btn btn-primary">✅ Salvar Produto</button>
                <a href="/admin/products" class="btn btn-outline">Cancelar</a>
            </div>

        </form>
    </div>
</div>

<?php require BASE_PATH . '/src/views/layouts/admin_footer.php'; ?>
