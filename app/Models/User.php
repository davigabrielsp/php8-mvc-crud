<?php

namespace App\Models;

use Database;
use PDO;

require_once __DIR__ . "/../../config/database.php";

class User
{
    private $db;

    public function __construct()
    {
        $this->db = Database::connect();
    }

    public function all()
    {
        $sql = $this->db->query("SELECT * FROM users");
        return $sql->fetchAll(PDO::FETCH_ASSOC);
    }

    public function create($name, $email)
    {
        $sql = $this->db->prepare(
            "INSERT INTO users(name, email) VALUES (:name, :email)"
        );

        return $sql->execute([
            ':name' => $name,
            ':email' => $email
        ]);


    }

    public function find($id)
    {
        $sql = $this->db->prepare(
            "SELECT * FROM users WHERE id = :id"
        );

        $sql->execute([':id' => $id]);

        return $sql->fetch(PDO::FETCH_ASSOC);
    }

    public function update($id, $name, $email)
    {
        $sql = $this->db->prepare(
            "UPDATE users
            SET name= :name,
            email= :email
            WHERE id = :id"
        );

        return $sql->execute([
            ':id' => $id,
            ':name' => $name,
            ':email' => $email
        ]);
    }

    public function delete($id)
    {
        $sql = $this->db->prepare(
            "DELETE FROM users WHERE id=:id"
        );

        return $sql->execute([
            ':id' => $id
        ]);
    }

}