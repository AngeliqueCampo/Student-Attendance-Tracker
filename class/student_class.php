<?php
require_once 'database.php';

class Student extends Database {
    
    public function __construct() {
        parent::__construct('students');
    }
    
    // get student by student_id
    public function getByStudentId($student_id) {
        try {
            $sql = "SELECT * FROM {$this->table} WHERE student_id = :student_id";
            $stmt = $this->pdo->prepare($sql);
            $stmt->bindParam(':student_id', $student_id);
            $stmt->execute();
            
            return $stmt->fetch(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            echo "Error finding student: " . $e->getMessage();
            return null;
        }
    }
    
    // search by name
    public function searchByName($name) {
        try {
            $sql = "SELECT * FROM {$this->table} WHERE first_name LIKE :name OR last_name LIKE :name";
            $stmt = $this->pdo->prepare($sql);
            $searchTerm = "%$name%";
            $stmt->bindParam(':name', $searchTerm);
            $stmt->execute();
            
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            echo "Error searching students: " . $e->getMessage();
            return [];
        }
    }
    
    // validate student data before creating/updating
    public function validateStudentData($data) {
        $errors = [];
        
        if (empty($data['student_id'])) {
            $errors[] = "Student ID is required";
        }
        
        if (empty($data['first_name'])) {
            $errors[] = "First name is required";
        }
        
        if (empty($data['last_name'])) {
            $errors[] = "Last name is required";
        }
        
        if (empty($data['email']) || !filter_var($data['email'], FILTER_VALIDATE_EMAIL)) {
            $errors[] = "Valid email is required";
        }
        
        return $errors;
    }
}
?>