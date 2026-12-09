<?php
require_once __DIR__ . "/../config/database.php";
require_once __DIR__ . "/../models/student.php";

class StudentDAO
{
    private mysqli $conn;

    public function __construct()
    {
        $database = new Database();
        $this->conn = $database->getConnection();
    }

    public function getAll(): array
    {
        $sql = "SELECT * FROM students ORDER BY id DESC";
        $result = $this->conn->query($sql);
        $students = [];

        while ($row = $result->fetch_assoc()) {
            $student = new Student(
                $row["studentcode"],
                $row["fullname"],
                $row["phone"],
                $row["gender"]
            );
            $student->id = (int)$row["id"];
            $student->createdAt = $row["created_at"];
            $students[] = $student;
        }

        return $students;
    }
}