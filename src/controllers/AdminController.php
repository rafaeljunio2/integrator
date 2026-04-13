<?php

class AdminController
{
    private Product $productModel;
    private User $userModel;

    private const UPLOAD_DIR  = BASE_PATH . '/public/assets/uploads/';
    private const ALLOWED_TYPES = ['image/jpeg', 'image/png', 'image/gif', 'image/webp'];
    private const MAX_SIZE    = 5 * 1024 * 1024; // 5 MB

    public function __construct()
    {
        $this->productModel = new Product();
        $this->userModel    = new User();
    }

    // ─── Dashboard ────────────────────────────────────────────────────────────

    public function dashboard(): void
    {
        $totalProducts  = $this->productModel->count();
        $activeProducts = $this->productModel->count(true);
        $totalUsers     = $this->userModel->count();
        require BASE_PATH . '/src/views/admin/dashboard.php';
    }

    // ─── Products ─────────────────────────────────────────────────────────────

    public function products(): void
    {
        $products = $this->productModel->getAll();
        $success  = $_SESSION['flash_success'] ?? null;
        $error    = $_SESSION['flash_error'] ?? null;
        unset($_SESSION['flash_success'], $_SESSION['flash_error']);
        require BASE_PATH . '/src/views/admin/products/index.php';
    }

    public function showCreateProduct(): void
    {
        $error = $_SESSION['flash_error'] ?? null;
        unset($_SESSION['flash_error']);
        require BASE_PATH . '/src/views/admin/products/create.php';
    }

    public function createProduct(): void
    {
        $name        = trim($_POST['name'] ?? '');
        $description = trim($_POST['description'] ?? '');
        $price       = (float) str_replace(',', '.', $_POST['price'] ?? '0');
        $stock       = (int) ($_POST['stock'] ?? 0);
        $active      = isset($_POST['active']) ? 1 : 0;

        if (empty($name) || $price <= 0) {
            $_SESSION['flash_error'] = 'Nome e preço são obrigatórios.';
            header('Location: /admin/products/create');
            exit;
        }

        $image = null;
        if (!empty($_FILES['image']['name'])) {
            $image = $this->handleImageUpload($_FILES['image']);
            if ($image === false) {
                $_SESSION['flash_error'] = 'Erro ao fazer upload da imagem. Verifique o formato (JPEG, PNG, GIF, WebP) e o tamanho (máx. 5 MB).';
                header('Location: /admin/products/create');
                exit;
            }
        }

        $this->productModel->create([
            'name'        => $name,
            'description' => $description,
            'price'       => $price,
            'stock'       => $stock,
            'active'      => $active,
            'image'       => $image,
        ]);

        $_SESSION['flash_success'] = 'Produto criado com sucesso!';
        header('Location: /admin/products');
        exit;
    }

    public function showEditProduct(int $id): void
    {
        $product = $this->productModel->findById($id);
        if (!$product) {
            header('Location: /admin/products');
            exit;
        }

        $error = $_SESSION['flash_error'] ?? null;
        unset($_SESSION['flash_error']);
        require BASE_PATH . '/src/views/admin/products/edit.php';
    }

    public function updateProduct(int $id): void
    {
        $product = $this->productModel->findById($id);
        if (!$product) {
            header('Location: /admin/products');
            exit;
        }

        $name        = trim($_POST['name'] ?? '');
        $description = trim($_POST['description'] ?? '');
        $price       = (float) str_replace(',', '.', $_POST['price'] ?? '0');
        $stock       = (int) ($_POST['stock'] ?? 0);
        $active      = isset($_POST['active']) ? 1 : 0;

        if (empty($name) || $price <= 0) {
            $_SESSION['flash_error'] = 'Nome e preço são obrigatórios.';
            header("Location: /admin/products/edit/{$id}");
            exit;
        }

        $data = [
            'name'        => $name,
            'description' => $description,
            'price'       => $price,
            'stock'       => $stock,
            'active'      => $active,
        ];

        if (!empty($_FILES['image']['name'])) {
            $newImage = $this->handleImageUpload($_FILES['image']);
            if ($newImage === false) {
                $_SESSION['flash_error'] = 'Erro ao fazer upload da imagem.';
                header("Location: /admin/products/edit/{$id}");
                exit;
            }
            $this->removeImage($product['image']);
            $data['image'] = $newImage;
        }

        $this->productModel->update($id, $data);

        $_SESSION['flash_success'] = 'Produto atualizado com sucesso!';
        header('Location: /admin/products');
        exit;
    }

    public function deleteProduct(int $id): void
    {
        $product = $this->productModel->findById($id);
        if ($product) {
            $this->removeImage($product['image']);
            $this->productModel->delete($id);
            $_SESSION['flash_success'] = 'Produto excluído com sucesso!';
        }
        header('Location: /admin/products');
        exit;
    }

    // ─── Users ────────────────────────────────────────────────────────────────

    public function users(): void
    {
        $users = $this->userModel->getAll();
        require BASE_PATH . '/src/views/admin/users/index.php';
    }

    // ─── Helpers ──────────────────────────────────────────────────────────────

    private function handleImageUpload(array $file): string|false
    {
        if ($file['error'] !== UPLOAD_ERR_OK) {
            return false;
        }

        if (!in_array($file['type'], self::ALLOWED_TYPES, true)) {
            return false;
        }

        if ($file['size'] > self::MAX_SIZE) {
            return false;
        }

        // Double-check MIME via finfo
        $finfo = new finfo(FILEINFO_MIME_TYPE);
        $mime  = $finfo->file($file['tmp_name']);
        if (!in_array($mime, self::ALLOWED_TYPES, true)) {
            return false;
        }

        if (!is_dir(self::UPLOAD_DIR)) {
            mkdir(self::UPLOAD_DIR, 0755, true);
        }

        $ext      = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
        $filename = uniqid('product_', true) . '.' . $ext;

        if (!move_uploaded_file($file['tmp_name'], self::UPLOAD_DIR . $filename)) {
            return false;
        }

        return $filename;
    }

    private function removeImage(?string $filename): void
    {
        if ($filename) {
            $path = self::UPLOAD_DIR . $filename;
            if (file_exists($path)) {
                unlink($path);
            }
        }
    }
}
