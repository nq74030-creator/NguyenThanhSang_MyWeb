<?php

require_once PROJECT_ROOT . "/dao/UserDAO.php";

class UserController
{
    public function index(): void
    {
        $users = [];
        $error = "";
        try {
            $users = (new UserDAO())->getAll();
        } catch (PDOException $e) {
            $error = "Không thể tải dữ liệu người dùng.";
        }
        $this->render("index", "Quản lý người dùng", compact("users", "error"));
    }

    public function create(): void
    {
        $user = new User("", "", "", "");
        $error = "";
        $this->render("create", "Thêm người dùng", compact("user", "error"));
    }

    public function store(): void
    {
        $this->requirePost();
        $user = new User("", "", "", "");
        $this->fill($user);
        $password = $_POST["password"] ?? "";
        $error = $this->validate($user, $password, true);

        if ($error === "") {
            try {
                (new UserDAO())->insert($user, $password);
                $this->redirect();
            } catch (PDOException $e) {
                $error = "Không thể thêm (tên đăng nhập hoặc email đã tồn tại?).";
            }
        }
        $this->render("create", "Thêm người dùng", compact("user", "error"));
    }

    public function edit(): void
    {
        $user = $this->find((int)($_GET["id"] ?? 0));
        $error = "";
        $this->render("edit", "Sửa người dùng", compact("user", "error"));
    }

    public function update(): void
    {
        $this->requirePost();
        $user = $this->find((int)($_POST["id"] ?? 0));
        $this->fill($user);
        $password = $_POST["password"] ?? "";
        $error = $this->validate($user, $password, false);

        if ($error === "") {
            try {
                // Mật khẩu để trống thì DAO giữ mật khẩu cũ
                (new UserDAO())->update($user, $password);
                $this->redirect();
            } catch (PDOException $e) {
                $error = "Không thể cập nhật (tên đăng nhập hoặc email đã tồn tại?).";
            }
        }
        $this->render("edit", "Sửa người dùng", compact("user", "error"));
    }

    public function delete(): void
    {
        $this->requirePost();
        try {
            $mess = (new UserDAO())->delete((int)($_POST["id"] ?? 0)) ? "deleted" : "delete_failed";
        } catch (PDOException $e) {
            $mess = "delete_failed";
        }
        $this->redirect("&mess=" . $mess);
    }

    private function find(int $id): User
    {
        $user = (new UserDAO())->getById($id);
        if ($user === null) {
            http_response_code(404);
            exit("Không tìm thấy người dùng.");
        }
        return $user;
    }

    private function fill(User $user): void
    {
        $user->fullname = trim($_POST["fullname"] ?? "");
        $user->username = trim($_POST["username"] ?? "");
        $user->email = trim($_POST["email"] ?? "");
        $user->phone = trim($_POST["phone"] ?? "");
        $user->address = trim($_POST["address"] ?? "");
        $user->role = $_POST["role"] ?? "customer";
        $user->status = (int)($_POST["status"] ?? 1);
    }

    private function validate(User $user, string $password, bool $isNew): string
    {
        if ($user->fullname === "" || $user->username === "") {
            return "Họ tên và tên đăng nhập không được để trống.";
        }
        if (mb_strlen($user->fullname) > 100 || mb_strlen($user->username) > 50
            || mb_strlen($user->email) > 150 || mb_strlen($user->phone) > 20
            || mb_strlen($user->address) > 255) {
            return "Dữ liệu vượt quá độ dài cho phép.";
        }
        if (!filter_var($user->email, FILTER_VALIDATE_EMAIL)) {
            return "Email không hợp lệ.";
        }
        if (($isNew || $password !== "") && strlen($password) < 6) {
            return "Mật khẩu phải có ít nhất 6 ký tự.";
        }
        if (!in_array($user->role, ["admin", "staff", "customer"], true) || !in_array($user->status, [0, 1], true)) {
            return "Vai trò hoặc trạng thái không hợp lệ.";
        }
        return "";
    }

    private function requirePost(): void
    {
        if ($_SERVER["REQUEST_METHOD"] !== "POST") {
            http_response_code(405);
            exit;
        }
    }

    private function redirect(string $query = ""): void
    {
        header("Location: index.php?page=user" . $query);
        exit;
    }

    private function render(string $view, string $title, array $data): void
    {
        extract($data);
        ob_start();
        require PROJECT_ROOT . "/views/admin/user/$view.php";
        $content = ob_get_clean();
        require PROJECT_ROOT . "/views/admin/layouts/main.php";
    }
}
