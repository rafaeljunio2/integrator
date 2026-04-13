<?php $pageTitle = 'Catálogo de Produtos'; ?>
<?php require BASE_PATH . '/src/views/layouts/header.php'; ?>

<!-- Hero -->
<section class="hero">
    <div class="hero-content">
        <h1>Encontre os melhores produtos</h1>
        <p>Explore nosso catálogo completo com os melhores preços e qualidade garantida.</p>

        <form action="/" method="GET" class="search-bar">
            <input
                type="text"
                name="search"
                placeholder="Buscar produtos..."
                value="<?= htmlspecialchars($search ?? '') ?>"
                autocomplete="off"
            >
            <button type="submit">🔍 Buscar</button>
        </form>
    </div>
</section>

<!-- Products -->
<section class="products-section">
    <div>
        <?php if (!empty($search)): ?>
            <h2 class="section-title">Resultados para "<?= htmlspecialchars($search) ?>"</h2>
            <p class="section-subtitle"><?= count($products) ?> produto(s) encontrado(s)</p>
        <?php else: ?>
            <h2 class="section-title">Nossos Produtos</h2>
            <p class="section-subtitle">Confira nossa seleção completa</p>
        <?php endif; ?>

        <?php if (empty($products)): ?>
            <div class="empty-state">
                <div class="empty-icon">🔍</div>
                <h3>Nenhum produto encontrado</h3>
                <p>
                    <?php if (!empty($search)): ?>
                        Tente buscar por outros termos.
                        <br><a href="/" class="btn btn-outline" style="margin-top:16px;">Ver todos os produtos</a>
                    <?php else: ?>
                        Em breve novos produtos estarão disponíveis.
                    <?php endif; ?>
                </p>
            </div>
        <?php else: ?>
            <div class="products-grid">
                <?php foreach ($products as $product): ?>
                    <article class="product-card">
                        <?php if ($product['image']): ?>
                            <img
                                src="/assets/uploads/<?= htmlspecialchars($product['image']) ?>"
                                alt="<?= htmlspecialchars($product['name']) ?>"
                                class="product-image"
                                loading="lazy"
                            >
                        <?php else: ?>
                            <div class="product-image-placeholder">📦</div>
                        <?php endif; ?>

                        <div class="product-info">
                            <h3 class="product-name"><?= htmlspecialchars($product['name']) ?></h3>

                            <?php if ($product['description']): ?>
                                <p class="product-description">
                                    <?= htmlspecialchars($product['description']) ?>
                                </p>
                            <?php endif; ?>

                            <div class="product-price">
                                R$ <?= number_format($product['price'], 2, ',', '.') ?>
                            </div>

                            <div class="product-stock <?= $product['stock'] <= 0 ? 'out-of-stock' : '' ?>">
                                <?php if ($product['stock'] > 0): ?>
                                    ✓ <?= $product['stock'] ?> em estoque
                                <?php else: ?>
                                    ✗ Fora de estoque
                                <?php endif; ?>
                            </div>

                            <button
                                class="btn btn-primary btn-full"
                                <?= $product['stock'] <= 0 ? 'disabled' : '' ?>
                                onclick="addToCart(<?= $product['id'] ?>, '<?= htmlspecialchars(addslashes($product['name'])) ?>')"
                            >
                                <?= $product['stock'] > 0 ? '🛒 Adicionar ao Carrinho' : 'Indisponível' ?>
                            </button>
                        </div>
                    </article>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>
</section>

<?php require BASE_PATH . '/src/views/layouts/footer.php'; ?>
