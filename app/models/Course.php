<?php

namespace app\models;

use app\core\Database;
use PDO;

class Course
{
    private PDO $db;

    public function __construct()
    {
        $this->db = Database::getInstance();
    }

    public function all(){
        $stmt = $this->db->query("SELECT * FROM courses");
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getAllBasedOnStudent($id)
    {
        $stmt = $this->db->prepare("SELECT e.*, s.id , c.title , c.description FROM enrollments e JOIN students s ON s.id = e.student_id JOIN courses c ON c.id = e.course_id WHERE student_id = ?");
        $stmt->execute([$id]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}
