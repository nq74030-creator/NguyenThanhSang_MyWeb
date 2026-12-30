<?php

require_once PROJECT_ROOT . "/dao/BrandDAO.php";

class BrandController
{
    public function index(): void
    {
        $title = "Quản lý thương hiệu";
        $brands = [];
        $error = "";

        try {
            $brandDAO = new BrandDAO();
            $brands = $brandDAO->getAll();
        } catch (PDOException $e) {
            $error = "Không thể tải dữ liệu thương hiệu.";
        }

        ob_start();
        require PROJECT_ROOT . "/views/admin/brand/index.php";
        $content = ob_get_clean();
        require PROJECT_ROOT . "/views/admin/layouts/main.php";
    }

    // Hiển thị form thêm
    public function create(): void
    {
        $title = "Thêm thương hiệu";
        $error = "";
        $brand = new Brand("");

        ob_start();
        require PROJECT_ROOT . "/views/admin/brand/create.php";
        $content = ob_get_clean();
        require PROJECT_ROOT . "/views/admin/layouts/main.php";
    }

    // Xử lý thêm
    public function store(): void
    {
        if ($_SERVER["REQUEST_METHOD"] !== "POST") {
            http_response_code(405);
            echo "Phương thức không được hỗ trợ.";
            return;
        }

        $title = "Thêm thương hiệu";
        $brand = new Brand(trim($_POST["name"] ?? ""));
        $this->fill($brand);
        $error = $this->validate($brand);

        if ($error === "") {
            try {
                $brandDAO = new BrandDAO();
                if ($brandDAO->insert($brand)) {
                    header("Location: index.php?page=brand");
                    exit;
                }
                $error = "Thêm thương hiệu không thành công.";
            } catch (PDOException $e) {
                $error = "Không thể thêm thương hiệu (có thể trùng slug).";
            }
        }

        ob_start();
        require PROJECT_ROOT . "/views/admin/brand/create.php";
        $content = ob_get_clean();
        require PROJECT_ROOT . "/views/admin/layouts/main.php";
    }

    // Hiển thị form sửa
    public function edit(): void
    {
        $title = "Sửa thương hiệu";
        $error = "";
        $brandDAO = new BrandDAO();
        $brand = $brandDAO->getById((int)($_GET["id"] ?? 0));

        if ($brand === null) {
            http_response_code(404);
            echo "Không tìm thấy thương hiệu.";
            return;
        }

        ob_start();
        require PROJECT_ROOT . "/views/admin/brand/edit.php";
        $content = ob_get_clean();
        require PROJECT_ROOT . "/views/admin/layouts/main.php";
    }

    // Xử lý sửa
    public function update(): void
    {
        if ($_SERVER["REQUEST_METHOD"] !== "POST") {
            http_response_code(405);
            echo "Phương thức không được hỗ trợ.";
            return;
        }

        $title = "Sửa thương hiệu";
        $brandDAO = new BrandDAO();
        $brand = $brandDAO->getById((int)($_POST["id"] ?? 0));

        if ($brand === null) {
            http_response_code(404);
            echo "Không tìm thấy thương hiệu.";
            return;
        }

        $brand->name = trim($_POST["name"] ?? "");
        $this->fill($brand);
        $error = $this->validate($brand);

        if ($error === "") {
            try {
                if ($brandDAO->update($brand)) {
                    header("Location: index.php?page=brand");
                    exit;
                }
                $error = "Cập nhật không thành công.";
            } catch (PDOException $e) {
                $error = "Không thể cập nhật (có thể trùng slug).";
            }
        }

        ob_start();
        require PROJECT_ROOT . "/views/admin/brand/edit.php";
        $content = ob_get_clean();
        require PROJECT_ROOT . "/views/admin/layouts/main.php";
    }

    private function fill(Brand $brand): void
    {
        $slug = trim($_POST["slug"] ?? "");
        $brand->slug = $slug !== "" ? $slug : null;
        $brand->description = trim($_POST["description"] ?? "");
        $brand->status = (int)($_POST["status"] ?? 1);
    }

    private function validate(Brand $brand): string
    {
        if ($brand->name === "") {
            return "Tên thương hiệu không được để trống.";
        }
        if (mb_strlen($brand->name) > 100 || mb_strlen((string)$brand->slug) > 150) {
            return "Tên hoặc slug quá dài.";
        }
        if (!in_array($brand->status, [0, 1], true)) {
            return "Trạng thái không hợp lệ.";
        }
        return "";
    }

    // Xử lý xóa
    public function delete(): void
    {
        if ($_SERVER["REQUEST_METHOD"] !== "POST") {
            http_response_code(405);
            return;
        }

        try {
            $brandDAO = new BrandDAO();
            $mess = $brandDAO->delete((int)($_POST["id"] ?? 0)) ? "deleted" : "delete_failed";
        } catch (PDOException $e) {
            $mess = "delete_failed";
        }

        header("Location: index.php?page=brand&mess=" . $mess);
        exit;
    }
}
