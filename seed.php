<?php
/**
 * Seed Script - Creates default admin user and sample products
 *
 * Run with:
 *   docker exec integrator_app php /var/www/html/seed.php
 */

define('BASE_PATH', __DIR__);
require_once BASE_PATH . '/src/config/Database.php';

$db = Database::getInstance()->getConnection();

echo "=== Integrator Shop - Seed Script ===\n\n";

// ─── Admin User ─────────────────────────────────────────────────────────────
$stmt = $db->prepare("SELECT id FROM users WHERE email = ?");
$stmt->execute(['admin@integrator.com']);

if ($stmt->fetch()) {
    echo "[SKIP] Admin user already exists.\n";
} else {
    $password = password_hash('admin123', PASSWORD_DEFAULT);
    $stmt = $db->prepare("INSERT INTO users (name, email, password, role) VALUES (?, ?, ?, 'admin')");
    $stmt->execute(['Administrador', 'admin@integrator.com', $password]);
    echo "[OK]   Admin user created.\n";
    echo "       Email: admin@integrator.com\n";
    echo "       Senha: admin123\n\n";
}

// ─── Sample Products ─────────────────────────────────────────────────────────
$stmt = $db->query("SELECT COUNT(*) FROM products");
$count = (int) $stmt->fetchColumn();

if ($count > 0) {
    echo "[SKIP] Products already seeded ({$count} products found).\n";
} else {
    $products = [
        ['Notebook Pro X15', 'Notebook de alto desempenho com processador Intel Core i7, 16GB RAM e SSD 512GB.', 4599.90, 10],
        ['Smartphone Galaxy Z', 'Smartphone topo de linha com câmera de 108MP, tela AMOLED 6.7" e bateria 5000mAh.', 2899.00, 25],
        ['Fone Bluetooth Elite', 'Fone de ouvido sem fio com cancelamento de ruído ativo e 30h de bateria.', 349.90, 50],
        ['Teclado Mecânico RGB', 'Teclado mecânico gamer com switches Cherry MX Red e iluminação RGB personalizável.', 289.90, 30],
        ['Mouse Gamer Pro', 'Mouse gamer com sensor óptico de 25600 DPI e 11 botões programáveis.', 199.90, 40],
        ['Monitor UltraWide 34"', 'Monitor curvo ultrawide 34 polegadas, resolução 3440x1440, 144Hz, IPS.', 3199.00, 8],
    ];

    $stmt = $db->prepare(
        "INSERT INTO products (name, description, price, stock, active) VALUES (?, ?, ?, ?, 1)"
    );

    foreach ($products as $product) {
        $stmt->execute($product);
        echo "[OK]   Product created: {$product[0]}\n";
    }

    echo "\n[OK]   " . count($products) . " sample products created.\n";
}

echo "\n=== Seed completed! ===\n";
echo "Access: http://localhost:8080\n";
echo "Admin:  http://localhost:8080/login\n";
