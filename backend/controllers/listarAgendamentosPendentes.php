
<?php

session_start();

header("Content-Type: application/json; charset=UTF-8");


if (!isset($_SESSION["id_user"], $_SESSION["perfil"])) {
    http_response_code(401);

    echo json_encode([
        "sucesso" => false,
        "mensagem" => "Usuário não está logado"
    ]);
    exit();
}

// Permite acesso somente ao administrador
if ($_SESSION["perfil"] !== "admin") {
    http_response_code(403);

    echo json_encode([
        "sucesso" => false,
        "mensagem" => "Acesso negado"
    ]);
    exit();
}

try {
    require_once __DIR__ . "/../config/conexao.php";
    require_once __DIR__ . "/../models/Agendamento.php";

    $database = new Database();
    $pdo = $database->conectar();

    $agendamento = new Agendamento($pdo);

    // Consulta todos os agendamentos
    $todosAgendamentos = $agendamento->consultarAgendamentos();

    // Mantém somente os que aguardam aprovação
    $pendentes = array_values(array_filter(
        $todosAgendamentos,
        function ($item) {
            return $item["status"] === "AGUARDANDO_CONFIRMACAO";
        }
    ));

    http_response_code(200);

    echo json_encode([
        "sucesso" => true,
        "dados" => $pendentes
    ]);

} catch (Exception $e) {
    http_response_code(500);

    echo json_encode([
        "sucesso" => false,
        "mensagem" => "Erro ao consultar os agendamentos pendentes"
    ]);
}
