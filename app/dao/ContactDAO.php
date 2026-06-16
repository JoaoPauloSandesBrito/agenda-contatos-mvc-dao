<?php

require_once __DIR__ . '/../../config/Database.php';

/*
|--------------------------------------------------------------------------
| ContactDAO
|--------------------------------------------------------------------------
| Responsável por todas as operações
| relacionadas aos contatos.
|--------------------------------------------------------------------------
*/

class ContactDAO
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
    | Inserir contato
    |--------------------------------------------------------------------------
    */

    public function create(
        $name,
        $phone,
        $email,
        $userId
    )
    {
        $sql = "
            INSERT INTO contacts
            (
                name,
                phone,
                email,
                user_id
            )
            VALUES
            (
                ?,
                ?,
                ?,
                ?
            )
        ";

        $stmt =
            $this->conn->prepare($sql);

        return $stmt->execute([
            $name,
            $phone,
            $email,
            $userId
        ]);
    }

    /*
    |--------------------------------------------------------------------------
    | Listar contatos do usuário
    |--------------------------------------------------------------------------
    */

    public function findAll($userId)
    {
        $sql = "
            SELECT *
            FROM contacts
            WHERE user_id = ?
            ORDER BY name
        ";

        $stmt =
            $this->conn->prepare($sql);

        $stmt->execute([$userId]);

        return $stmt->fetchAll(
            PDO::FETCH_ASSOC
        );
    }

    /*
    |--------------------------------------------------------------------------
    | Buscar contato por ID
    |--------------------------------------------------------------------------
    */

    public function findById($id)
    {
        $sql = "
            SELECT *
            FROM contacts
            WHERE id = ?
        ";

        $stmt =
            $this->conn->prepare($sql);

        $stmt->execute([$id]);

        return $stmt->fetch(
            PDO::FETCH_ASSOC
        );
    }

    /*
    |--------------------------------------------------------------------------
    | Atualizar contato
    |--------------------------------------------------------------------------
    */

    public function update(
        $id,
        $name,
        $phone,
        $email
    )
    {
        $sql = "
            UPDATE contacts
            SET

            name = ?,

            phone = ?,

            email = ?

            WHERE id = ?
        ";

        $stmt =
            $this->conn->prepare($sql);

        return $stmt->execute([
            $name,
            $phone,
            $email,
            $id
        ]);
    }

    /*
    |--------------------------------------------------------------------------
    | Excluir contato
    |--------------------------------------------------------------------------
    */

    public function delete($id)
    {
        $sql = "
            DELETE FROM contacts
            WHERE id = ?
        ";

        $stmt =
            $this->conn->prepare($sql);

        return $stmt->execute([$id]);
    }
}