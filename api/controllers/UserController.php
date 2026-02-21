
<?php
session_start();
class UserController {
    public function login($username, $password) {
        if ($username === "admin" && $password === "1234567890") {
            $_SESSION["user"] = $username;
            return ["status" => "success"];
        }
        return ["status" => "error", "message" => "Credenciales incorrectas"];
    }

    public function checkAuth() {
        if (!isset($_SESSION["user"])) {
            http_response_code(401);
            echo json_encode(["error" => "No autorizado"]);
            exit;
        }
    }
}
?>
