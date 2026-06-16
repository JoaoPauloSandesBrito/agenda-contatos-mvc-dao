<?php

/*
|--------------------------------------------------------------------------
| Classe Database
|--------------------------------------------------------------------------
| Responsável por criar a conexão com o MariaDB
| utilizando PDO.
|--------------------------------------------------------------------------
*/

class Database
{
    private $host = "localhost";

    private $dbname = "agenda_contatos";

    private $user = "root";

    private $password = "";

    public function connect()
    {
        try {

            $pdo = new PDO(

                "mysql:host={$this->host};dbname={$this->dbname};charset=utf8",

                $this->user,

                $this->password

            );

            $pdo->setAttribute(
                PDO::ATTR_ERRMODE,
                PDO::ERRMODE_EXCEPTION
            );

            return $pdo;

        } catch(PDOException $e){

            die(
                "Erro de conexão: "
                . $e->getMessage()
            );

        }
    }
}