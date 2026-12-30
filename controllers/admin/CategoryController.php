<?php

require_once PROJECT_ROOT . "/dao/CategoryDAO.php";

class CategoryController
{
    public function index(): void
    {
        $title = "Quản lý danh mục";
        $categories = [];
        $error = "";

        try {
            $categoryDAO = new CategoryDAO();
            $categories = $categoryDAO->getAll();
        } catch (PDOException $e) {
            $error = "Không thể tải dữ liệu danh mục.";
        }

        ob_start();
        require PROJECT_ROOT . "/views/admin/category/index.php";
        $content = ob_get_clean();
        require PROJECT_ROOT . "/views/admin/layouts/main.php";
    }

    // Hiển thị form thêm
    public function create(): void
    {
        $title = "Thêm danh mục";
        $error = "";
        $category = new Category("");

        ob_start();
        require PROJECT_ROOT . "/views/admin/category/create.php";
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

        $title = "Thêm danh mục";
        $category = new Category(trim($_POST["name"] ?? ""));
        $this->fill($category);
        $error = $this->validate($category);

        if ($error === "") {
            try {
                $categoryDAO = new CategoryDAO();
                if ($categoryDAO->insert($category)) {
                    header("Location: index.php?page=category");
                    exit;
                }
                $error = "Thêm danh mục không thành công.";
            } catch (PDOException $e) {
                $error = "Không thể thêm danh mục (có thể trùng slug).";
            }
        }

        ob_start();
        require PROJECT_ROOT . "/views/admin/category/create.php";
        $content = ob_get_clean();
        require PROJECT_ROOT . "/views/admin/layouts/main.php";
    }

    // Hiển thị form sửa
    public function edit(): void
    {
        $title = "Sửa danh mục";
        $error = "";
        $categoryDAO = new CategoryDAO();
        $category = $categoryDAO->getById((int)($_GET["id"] ?? 0));

        if ($category === null) {
            http_response_code(404);
            echo "Không tìm thấy danh mục.";
            return;
        }

        ob_start();
        require PROJECT_ROOT . "/views/admin/category/edit.php";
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

        $title = "Sửa danh mục";
        $categoryDAO = new CategoryDAO();
        $category = $categoryDAO->getById((int)($_POST["id"] ?? 0));

        if ($category === null) {
            http_response_code(404);
            echo "Không tìm thấy danh mục.";
            return;
        }

        $category->name = trim($_POST["name"] ?? "");
        $this->fill($category);
        $error = $this->validate($category);

        if ($error === "") {
            try {
                if ($categoryDAO->update($category)) {
                    header("Location: index.php?page=category");
                    exit;
                }
                $error = "Cập nhật không thành công.";
            } catch (PDOException $e) {
                $error = "Không thể cập nhật (có thể trùng slug).";
            }
        }

        ob_start();
        require PROJECT_ROOT . "/views/admin/category/edit.php";
        $content = ob_get_clean();
        require PROJECT_ROOT . "/views/admin/layouts/main.php";
    }

    private function fill(Category $category): void
    {
        $slug = trim($_POST["slug"] ?? "");
        $category->slug = $slug !== "" ? $slug : null;
        $category->description = trim($_POST["description"] ?? "");
        $category->status = (int)($_POST["status"] ?? 1);
    }

    private function validate(Category $category): string
    {
        if ($category->name === "") {
            return "Tên danh mục không được để trống.";
        }
        if (mb_strlen($category->name) > 100 || mb_strlen((string)$category->slug) > 150) {
            return "Tên hoặc slug quá dài.";
        }
        if (!in_array($category->status, [0, 1], true)) {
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
            $categoryDAO = new CategoryDAO();
            $mess = $categoryDAO->delete((int)($_POST["id"] ?? 0)) ? "deleted" : "delete_failed";
        } catch (PDOException $e) {
            $mess = "delete_failed";
        }

        header("Location: index.php?page=category&mess=" . $mess);
        exit;
    }
}
