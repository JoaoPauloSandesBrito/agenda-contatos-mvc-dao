<?php

require_once __DIR__ . '/../dao/UserDAO.php';

/*
|--------------------------------------------------------------------------
| AuthController
|--------------------------------------------------------------------------
| Responsável pelo login e logout.
|--------------------------------------------------------------------------
*/

class AuthController
{
    private $userDAO;

    public function __construct()
    {
        $this->userDAO = new UserDAO();
    }

    /*
    |--------------------------------------------------------------------------
    | Realizar Login
    |--------------------------------------------------------------------------
    */

    public function login()
    {
        $email = $_POST['email'];

        $password = $_POST['password'];

        $user = $this->userDAO->findByEmail($email);

        if (
            $user &&
            password_verify(
                $password,
                $user['password']
            )
        ) {

            $_SESSION['user_id'] = $user['id'];

            $_SESSION['user_name'] = $user['name'];

            header(
                "Location: index.php?action=dashboard"
            );

            exit;
        }

        $error = "E-mail ou senha inválidos.";

        include __DIR__ . '/../views/login.php';
    }

    /*
    |--------------------------------------------------------------------------
    | Logout
    |--------------------------------------------------------------------------
    */

    public function logout()
    {
        session_destroy();

        header("Location: index.php");

        exit;
    }
}