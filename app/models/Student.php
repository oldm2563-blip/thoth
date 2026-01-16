<?php

namespace app\models;

use app\core\Database;
use PDO; 

class Student
{
    private PDO $db;

    public function __construct()
    {
        $this->db = Database::getInstance();
    }

    public function create($name, $email, $password)
    {
        $passwordHashed = password_hash($password, PASSWORD_DEFAULT);
        $stmt = $this->db->prepare(
            "INSERT INTO students (name, email, password) VALUES (:name, :email, :password)"
        );
        return $stmt->execute([
            'name' => $name,
            'email' => $email,
            'password' => $passwordHashed
        ]);
    }

    public function getAll()
    {
        $stmt = $this->db->query("SELECT * FROM students");
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
    public function exist($email)
    {
        $stmt = $this->db->prepare("SELECT count(*) AS amount FROM students WHERE email = ?");
        $stmt->execute([$email]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }
    public function find($email)
    {
        $stmt = $this->db->prepare("SELECT * FROM students WHERE email = ?");
        $stmt->execute([$email]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function deleteall(){
        $stmt = $this->db->query("DELETE * FROM students");
    }
}
