
<?php

session_start();

header("Content-Type: application/json; charset=UTF-8");

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    http_response_code(405);

    echo json_encode([
        "sucesso" => false,
        "mensagem" => "Este endpoint aceita apenas POST"
    ]);
    exit();
}

if (!isset($_SESSION["id_user"], $_SESSION["perfil"])) {
    http_response_code(401);

    echo json_encode([
        "sucesso" => false,
        "mensagem" => "Usuário não está logado"
    ]);
    exit();
}

if ($_SESSION["perfil"] !== "cliente") {
    http_response_code(403);

    echo json_encode([
        "sucesso" => false,
        "mensagem" => "Apenas clientes podem atualizar este perfil"
    ]);
    exit();
}

$entrada = file_get_contents("php://input");
$dados = json_decode($entrada, true);

if (
    !is_array($dados) ||
    !isset($dados["nome"], $dados["email"], $dados["sexo"]) ||
    !is_string($dados["nome"]) ||
    !is_string($dados["email"]) ||
    !is_string($dados["sexo"])
) {
    http_response_code(400);

    echo json_encode([
        "sucesso" => false,
        "mensagem" => "Preencha todos os campos obrigatórios"
    ]);
    exit();
}

$nome = trim($dados["nome"]);
$email = trim($dados["email"]);
$sexo = trim($dados["sexo"]);

if (strlen($nome) < 3 || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
    http_response_code(400);

    echo json_encode([
        "sucesso" => false,
        "mensagem" => "Nome ou e-mail inválido"
    ]);
    exit();
}

if (!in_array($sexo, ["Feminino", "Masculino", "Prefiro não informar"], true)) {
    http_response_code(400);

    echo json_encode([
        "sucesso" => false,
        "mensagem" => "Opção de sexo inválida"
    ]);
    exit();
}

try {
    require_once __DIR__ . "/../config/conexao.php";
    require_once __DIR__ . "/../models/Usuario.php";

    $database = new Database();
    $pdo = $database->conectar();

    $usuario = new Usuario($pdo);

    $resultado = $usuario->atualizarPerfil(
        (int) $_SESSION["id_user"],
        $nome,
        $email,
        $sexo
    );

    if (!$resultado) {
        http_response_code(404);

        echo json_encode([
            "sucesso" => false,
            "mensagem" => "Não foi possível atualizar o perfil"
        ]);
        exit();
    }

    http_response_code(200);

    echo json_encode([
        "sucesso" => true,
        "mensagem" => "Perfil atualizado com sucesso"
    ]);

} catch (Exception $e) {
    http_response_code(500);

    echo json_encode([
        "sucesso" => false,
        "mensagem" => "Erro ao atualizar o perfil"
    ]);
}
