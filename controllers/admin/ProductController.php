<?php

require_once PROJECT_ROOT . "/dao/ProductDAO.php";
require_once PROJECT_ROOT . "/dao/CategoryDAO.php";
require_once PROJECT_ROOT . "/dao/BrandDAO.php";

class ProductController
{
    public function index(): void
    {
        $products = $categoryNames = $brandNames = [];
        $error = "";
        try {
            $products = (new ProductDAO())->getAll();
            foreach ((new CategoryDAO())->getAll() as $c) $categoryNames[$c->id] = $c->name;
            foreach ((new BrandDAO())->getAll() as $b) $brandNames[$b->id] = $b->name;
        } catch (PDOException $e) {
            $error = "Không thể tải dữ liệu sản phẩm.";
        }
        $this->render("index", "Quản lý sản phẩm", compact("products", "categoryNames", "brandNames", "error"));
    }

    public function create(): void
    {
        $this->form("create", new Product("", 0));
    }

    public function store(): void
    {
        $this->requirePost();
        $product = new Product("", 0);
        $this->save("create", $product);
    }

    public function edit(): void
    {
        $this->form("edit", $this->find((int)($_GET["id"] ?? 0)));
    }

    public function update(): void
    {
        $this->requirePost();
        $this->save("edit", $this->find((int)($_POST["id"] ?? 0)));
    }

    public function delete(): void
    {
        $this->requirePost();
        try {
            $mess = (new ProductDAO())->delete((int)($_POST["id"] ?? 0)) ? "deleted" : "delete_failed";
        } catch (PDOException $e) {
            $mess = "delete_failed";
        }
        header("Location: index.php?page=product&mess=" . $mess);
        exit;
    }

    private function save(string $view, Product $p): void
    {
        $p->name = trim($_POST["name"] ?? "");
        $p->categoryId = (int)($_POST["category_id"] ?? 0);
        $p->brandId = (int)($_POST["brand_id"] ?? 0) ?: null;
        $p->sku = trim($_POST["sku"] ?? "") ?: null;
        $p->slug = trim($_POST["slug"] ?? "") ?: null;
        $p->description = trim($_POST["description"] ?? "");
        $p->isFeatured = isset($_POST["is_featured"]) ? 1 : 0;
        $p->status = (int)($_POST["status"] ?? 1);

        // Kiểm tra số trước khi gán vào Model
        $price = filter_var($_POST["price"] ?? "", FILTER_VALIDATE_FLOAT);
        $saleText = trim($_POST["sale_price"] ?? "");
        $sale = $saleText === "" ? null : filter_var($saleText, FILTER_VALIDATE_FLOAT);
        $quantity = filter_var($_POST["quantity"] ?? "", FILTER_VALIDATE_INT);
        $p->price = $price === false ? 0 : $price;
        $p->salePrice = $sale === false ? null : $sale;
        $p->quantity = $quantity === false ? 0 : $quantity;

        $error = "";
        if ($p->name === "" || $p->categoryId <= 0) {
            $error = "Vui lòng nhập tên và chọn danh mục.";
        } elseif (mb_strlen($p->name) > 200 || mb_strlen((string)$p->sku) > 50 || mb_strlen((string)$p->slug) > 250) {
            $error = "Tên, SKU hoặc slug quá dài.";
        } elseif ($price === false || $price < 0 || $price > 9999999999) {
            $error = "Giá bán không hợp lệ.";
        } elseif ($sale === false || ($sale !== null && ($sale < 0 || $sale >= $price))) {
            $error = "Giá khuyến mãi phải nhỏ hơn giá bán.";
        } elseif ($quantity === false || $quantity < 0) {
            $error = "Số lượng phải là số nguyên không âm.";
        } elseif (!in_array($p->status, [0, 1], true)) {
            $error = "Trạng thái không hợp lệ.";
        } else {
            try {
                $dao = new ProductDAO();
                $view === "create" ? $dao->insert($p) : $dao->update($p);
                header("Location: index.php?page=product");
                exit;
            } catch (PDOException $e) {
                $error = "Không thể lưu (SKU hoặc slug có thể đã tồn tại).";
            }
        }
        $this->form($view, $p, $error);
    }

    private function form(string $view, Product $product, string $error = ""): void
    {
        $categories = $brands = [];
        try {
            $categories = (new CategoryDAO())->getAll();
            $brands = (new BrandDAO())->getAll();
        } catch (PDOException $e) {
            $error = "Không thể tải danh mục, thương hiệu.";
        }
        $title = $view === "create" ? "Thêm sản phẩm" : "Sửa sản phẩm";
        $this->render($view, $title, compact("product", "categories", "brands", "error"));
    }

    private function find(int $id): Product
    {
        try {
            $product = (new ProductDAO())->getById($id);
        } catch (PDOException $e) {
            http_response_code(500);
            exit("Không thể tải dữ liệu sản phẩm.");
        }
        if ($product === null) {
            http_response_code(404);
            exit("Không tìm thấy sản phẩm.");
        }
        return $product;
    }

    private function requirePost(): void
    {
        if ($_SERVER["REQUEST_METHOD"] !== "POST") {
            http_response_code(405);
            exit;
        }
    }

    private function render(string $view, string $title, array $data): void
    {
        extract($data);
        ob_start();
        require PROJECT_ROOT . "/views/admin/product/$view.php";
        $content = ob_get_clean();
        require PROJECT_ROOT . "/views/admin/layouts/main.php";
    }
}
