<?php

require_once __DIR__ . '/../../config/Database.php';

/*
|--------------------------------------------------------------------------
| UserDAO
|--------------------------------------------------------------------------
| Responsável pelas operações relacionadas
| à tabela users.
|--------------------------------------------------------------------------
*/

class UserDAO
{
    private $conn;

    public function __construct()
    {
        $database = new Database();

        $this->conn =
            $database->connect();
    }

    /*
    |--------------------------------------------------------------------------
    | Busca usuário pelo e-mail
    |--------------------------------------------------------------------------
    */

    public function findByEmail($email)
    {
        $sql = "
            SELECT *
            FROM users
            WHERE email = ?
        ";

        $stmt =
            $this->conn->prepare($sql);

        $stmt->execute([$email]);

        return $stmt->fetch(
            PDO::FETCH_ASSOC
        );
    }

    /*
    |--------------------------------------------------------------------------
    | Criar usuário
    |--------------------------------------------------------------------------
    */

    public function create($name,$email,$password)
    {
        $sql = "
            INSERT INTO users
            (
                name,
                email,
                password
            )
            VALUES
            (
                ?,
                ?,
                ?
            )
        ";

        $stmt =
            $this->conn->prepare($sql);

        return $stmt->execute([
            $name,
            $email,
            $password
        ]);
    }
}