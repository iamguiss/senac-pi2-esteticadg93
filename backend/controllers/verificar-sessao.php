
<?php

session_start();

header("Content-Type: application/json; charset=UTF-8");

if (!isset($_SESSION["id_user"], $_SESSION["perfil"])) {
    http_response_code(401);

    echo json_encode([
        "sucesso" => false,
        "mensagem" => "Sessão não ativa"
    ]);

    exit();
}

try {
    require_once __DIR__ . "/../config/conexao.php";
    require_once __DIR__ . "/../models/Usuario.php";

    $database = new Database();
    $pdo = $database->conectar();

    $usuarioModel = new Usuario($pdo);

    $usuario = $usuarioModel->buscarPorId($_SESSION["id_user"]);

    if (!$usuario || $usuario["perfil"] !== $_SESSION["perfil"]) {
        http_response_code(401);

        echo json_encode([
            "sucesso" => false,
            "mensagem" => "Usuário não encontrado ou sessão inválida"
        ]);

        exit();
    }

    http_response_code(200);

    echo json_encode([
        "sucesso" => true,
        "mensagem" => "Sessão ativa",
        "id_user" => $usuario["id_user"],
        "nome" => $usuario["nome"],
        "email" => $usuario["email"],
        "perfil" => $usuario["perfil"]
    ]);

} catch (Exception $e) {
    http_response_code(500);

    echo json_encode([
        "sucesso" => false,
        "mensagem" => "Erro ao verificar sessão"
    ]);
}
