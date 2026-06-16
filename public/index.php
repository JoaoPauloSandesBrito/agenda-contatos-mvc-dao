<?php

session_start();

require_once
    '../app/controllers/AuthController.php';

require_once
    '../app/controllers/ContactController.php';

$authController =
    new AuthController();

$contactController =
    new ContactController();

$action =
    $_GET['action'] ?? 'login';

/*
|--------------------------------------------------------------------------
| ROTAS
|--------------------------------------------------------------------------
*/

switch ($action)
{
    case 'login':

        include
        '../app/views/login.php';

        break;

    case 'authenticate':

        $authController->login();

        break;

    case 'logout':

        $authController->logout();

        break;

    case 'dashboard':

        if (!isset($_SESSION['user_id']))
        {
            header("Location:index.php");
            exit;
        }

        $contactController->dashboard();

        break;

    case 'create':

        include
        '../app/views/create.php';

        break;

    case 'store':

        $contactController->store();

        break;

    case 'edit':

        $contactController->edit();

        break;

    case 'update':

        $contactController->update();

        break;

    case 'delete':

        $contactController->delete();

        break;
}