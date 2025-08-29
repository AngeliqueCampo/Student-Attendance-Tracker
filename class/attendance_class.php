<?php
require_once 'database.php';

class Attendance extends Database {
    
    public function __construct() {
        parent::__construct('attendance');
    }
    
    // get attendance by student ID
    public function getByStudentId($student_id) {
        try {
            $sql = "SELECT a.*, s.first_name, s.last_name 
                    FROM {$this->table} a 
                    LEFT JOIN students s ON a.student_id = s.student_id 
                    WHERE a.student_id = :student_id 
                    ORDER BY a.date DESC";
            $stmt = $this->pdo->prepare($sql);
            $stmt->bindParam(':student_id', $student_id);
            $stmt->execute();
            
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            echo "Error getting attendance: " . $e->getMessage();
            return [];
        }
    }
    
    // get attendance by date
    public function getByDate($date) {
        try {
            $sql = "SELECT a.*, s.first_name, s.last_name 
                    FROM {$this->table} a 
                    LEFT JOIN students s ON a.student_id = s.student_id 
                    WHERE a.date = :date";
            $stmt = $this->pdo->prepare($sql);
            $stmt->bindParam(':date', $date);
            $stmt->execute();
            
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            echo "Error getting attendance by date: " . $e->getMessage();
            return [];
        }
    }
    
    // get attendance + student details
    public function getAttendanceWithStudents() {
        try {
            $sql = "SELECT a.*, s.first_name, s.last_name 
                    FROM {$this->table} a 
                    LEFT JOIN students s ON a.student_id = s.student_id 
                    ORDER BY a.date DESC, s.last_name ASC";
            $stmt = $this->pdo->prepare($sql);
            $stmt->execute();
            
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            echo "Error getting attendance with students: " . $e->getMessage();
            return [];
        }
    }
    
    // validate attendance data
    public function validateAttendanceData($data) {
        $errors = [];
        
        if (empty($data['student_id'])) {
            $errors[] = "Student ID is required";
        }
        
        if (empty($data['date'])) {
            $errors[] = "Date is required";
        }
        
        if (empty($data['status']) || !in_array($data['status'], ['Present', 'Absent', 'Late'])) {
            $errors[] = "Valid status is required (Present, Absent, Late)";
        }
        
        return $errors;
    }
}
?>