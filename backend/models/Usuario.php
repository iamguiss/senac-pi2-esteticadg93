<?php

class Usuario
{
    private PDO $pdo;

    public function __construct(PDO $pdo)
    {
        $this->pdo = $pdo;
    }

    public function buscarPorEmail($email)
    {
        $sql = "SELECT
                    id_user,
                    nome,
                    email,
                    senha,
                    cpf,
                    sexo,
                    perfil
                FROM usuarios
                WHERE email = :email
                LIMIT 1";

        $stmt = $this->pdo->prepare($sql);
        $stmt->bindValue(":email", $email, PDO::PARAM_STR);
        $stmt->execute();

        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function cadastrar($nome, $email, $senha, $cpf, $sexo, $perfil = "cliente")
    {
        $senhaHash = password_hash($senha, PASSWORD_DEFAULT);

        $sql = "INSERT INTO usuarios
                    (nome, email, senha, cpf, sexo, perfil)
                VALUES
                    (:nome, :email, :senha, :cpf, :sexo, :perfil)";

        $stmt = $this->pdo->prepare($sql);

        $stmt->bindValue(":nome", $nome, PDO::PARAM_STR);
        $stmt->bindValue(":email", $email, PDO::PARAM_STR);
        $stmt->bindValue(":senha", $senhaHash, PDO::PARAM_STR);
        $stmt->bindValue(":cpf", $cpf, PDO::PARAM_STR);
        if ($sexo === null || $sexo === "") {
            $stmt->bindValue(":sexo", null, PDO::PARAM_NULL);
        } else {
            $stmt->bindValue(":sexo", $sexo, PDO::PARAM_STR);
        }
        $stmt->bindValue(":perfil", $perfil, PDO::PARAM_STR);

        $stmt->execute();

        return $this->pdo->lastInsertId();
    }

    public function buscarDetalhesCliente($id_user)
    {
        $sql = "SELECT
                    id_user,
                    nome,
                    email,
                    cpf,
                    sexo,
                    perfil
                FROM usuarios
                WHERE id_user = :id_user
                AND perfil = 'cliente'
                LIMIT 1";

        $stmt = $this->pdo->prepare($sql);
        $stmt->bindValue(":id_user", $id_user, PDO::PARAM_INT);
        $stmt->execute();

        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function buscarPorId($id_user)
    {
        $sql = "SELECT
                id_user,
                nome,
                email,
                perfil
            FROM usuarios
            WHERE id_user = :id_user
            LIMIT 1";

        $stmt = $this->pdo->prepare($sql);
        $stmt->bindValue(":id_user", $id_user, PDO::PARAM_INT);
        $stmt->execute();

        return $stmt->fetch(PDO::FETCH_ASSOC);
    }


    public function listarClientes()
    {
        $sql = "SELECT
                usuarios.id_user,
                usuarios.nome,
                usuarios.email,
                usuarios.cpf,
                usuarios.sexo,
                usuarios.perfil,
                (
                    SELECT COUNT(*)
                    FROM agendamento
                    WHERE agendamento.id_user = usuarios.id_user
                ) AS qtd_agendamentos
            FROM usuarios
            WHERE usuarios.perfil = 'cliente'
            ORDER BY usuarios.nome ASC";

        $stmt = $this->pdo->prepare($sql);
        $stmt->execute();

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function atualizarPerfil($id_user, $nome, $email, $sexo)
    {
        $sql = "UPDATE usuarios
            SET nome = :nome,
                email = :email,
                sexo = :sexo
            WHERE id_user = :id_user";

        $stmt = $this->pdo->prepare($sql);

        $stmt->execute([
            ":nome" => $nome,
            ":email" => $email,
            ":sexo" => $sexo,
            ":id_user" => $id_user
        ]);

        if ($stmt->rowCount() > 0) {
            return true;
        }

        $verificar = $this->pdo->prepare(
            "SELECT id_user FROM usuarios WHERE id_user = :id_user"
        );

        $verificar->execute([
            ":id_user" => $id_user
        ]);

        return $verificar->fetch(PDO::FETCH_ASSOC) !== false;
    }

}
