<?php

namespace app\models;
use app\core\Database;
use PDO;

class Enrollment
{
    private PDO $db;

    public function __construct()
    {
        $this->db = Database::getInstance();
    }

    public function en($s_id, $c_id){
        $stmt = $this->db->prepare("INSERT INTO enrollments (student_id, course_id) VALUES (? , ?)");
        $stmt->execute([$s_id, $c_id]);
    }

    public function getAllBasedOnStudent($id)
    {
        $stmt = $this->db->prepare("SELECT e.*, s.id , c.title , c.description FROM enrollments e JOIN students s ON s.id = e.student_id JOIN courses c ON c.id = e.course_id WHERE student_id = ?");
        $stmt->execute([$id]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

}
