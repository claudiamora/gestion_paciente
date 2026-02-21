
<?php
header("Content-Type: application/json");
require_once "config/database.php";
require_once "models/Paciente.php";
require_once "controllers/UserController.php";

$db = (new Database())->getConnection();
$paciente = new Paciente($db);
$userController = new UserController();

$method = $_SERVER["REQUEST_METHOD"];

if ($method === "GET") {
    echo json_encode($paciente->getAll());
}
elseif ($method === "POST") {
    $data = json_decode(file_get_contents("php://input"), true);
    if (!filter_var($data["correo"], FILTER_VALIDATE_EMAIL)) {
        echo json_encode(["error" => "Correo inválido"]);
        exit;
    }
    $paciente->create($data);
    echo json_encode(["message" => "Paciente creado"]);
}
elseif ($method === "PUT") {
    parse_str($_SERVER["QUERY_STRING"], $params);
    $id = $params["id"];
    $data = json_decode(file_get_contents("php://input"), true);
    $paciente->update($id, $data);
    echo json_encode(["message" => "Paciente actualizado"]);
}
elseif ($method === "DELETE") {
    parse_str($_SERVER["QUERY_STRING"], $params);
    $id = $params["id"];
    $paciente->delete($id);
    echo json_encode(["message" => "Paciente eliminado"]);
}
?>
