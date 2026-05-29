<?php

namespace App\Controllers;

use App\Models\User;

class UserController
{
    public function index(){
        $user = new User();
        $users = $user->all();

        require '../app/Views/users/index.php';
    }

    public function create()
    {
        require '../app/Views/users/create.php';
    }

    public function store()
    {
        $user = new User();

        try {
             $user->create(
            $_POST['name'],
            $_POST['email']
        );

        } catch (\Exception $e) {
            return "erro ao cadastrar: " . $e->getMessage();
        }
       
        header('Location: /');
    }

    public function edit()
    {
        $user = new User();
        $data = $user->find($_GET['id']);

        require '../app/Views/users/edit.php';
    }

    public function update()
    {
        $user = new User();

        $user->update(
            $_POST['id'],
            $_POST['name'],
            $_POST['email']
        );

        header("Location: /");
    }

    public function delete()
    {
        $user = new User();
        $user->delete($_GET['id']);

        header('Location: /');
    }
}