<?php

require_once __DIR__ . '/../dao/ContactDAO.php';

/*
|--------------------------------------------------------------------------
| ContactController
|--------------------------------------------------------------------------
| Responsável pelas operações CRUD.
|--------------------------------------------------------------------------
*/

class ContactController
{
    private $contactDAO;

    public function __construct()
    {
        $this->contactDAO =
            new ContactDAO();
    }

    /*
    |--------------------------------------------------------------------------
    | Dashboard
    |--------------------------------------------------------------------------
    */

    public function dashboard()
    {
        $contacts =
            $this->contactDAO->findAll(
                $_SESSION['user_id']
            );

        include __DIR__ .
            '/../views/dashboard.php';
    }

    /*
    |--------------------------------------------------------------------------
    | Salvar contato
    |--------------------------------------------------------------------------
    */

    public function store()
    {
        $this->contactDAO->create(

            $_POST['name'],

            $_POST['phone'],

            $_POST['email'],

            $_SESSION['user_id']

        );

        header(
            "Location: index.php?action=dashboard"
        );

        exit;
    }

    /*
    |--------------------------------------------------------------------------
    | Tela de edição
    |--------------------------------------------------------------------------
    */

    public function edit()
    {
        $contact =
            $this->contactDAO->findById(
                $_GET['id']
            );

        include __DIR__ .
            '/../views/edit.php';
    }

    /*
    |--------------------------------------------------------------------------
    | Atualizar contato
    |--------------------------------------------------------------------------
    */

    public function update()
    {
        $this->contactDAO->update(

            $_POST['id'],

            $_POST['name'],

            $_POST['phone'],

            $_POST['email']

        );

        header(
            "Location: index.php?action=dashboard"
        );

        exit;
    }

    /*
    |--------------------------------------------------------------------------
    | Excluir contato
    |--------------------------------------------------------------------------
    */

    public function delete()
    {
        $this->contactDAO->delete(
            $_GET['id']
        );

        header(
            "Location: index.php?action=dashboard"
        );

        exit;
    }
}