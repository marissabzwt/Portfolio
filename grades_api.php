<?php
/**
 * Notenübersicht Datenbank API
 * Marissa Balzuweit Portfolio
 * 
 * Diese Datei stellt eine einfache API für die Notenübersicht bereit.
 * Sie verwendet SQLite als Datenbank für die persistente Speicherung.
 */

header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, POST, PUT, DELETE');
header('Access-Control-Allow-Headers: Content-Type');

class GradesDatabase {
    private $db;
    
    public function __construct() {
        $this->initDatabase();
    }
    
    private function initDatabase() {
        try {
            $this->db = new PDO('sqlite:grades.db');
            $this->db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            
            // Tabelle erstellen falls sie nicht existiert
            $this->db->exec("
                CREATE TABLE IF NOT EXISTS grades (
                    id INTEGER PRIMARY KEY AUTOINCREMENT,
                    subject TEXT NOT NULL,
                    grade INTEGER NOT NULL,
                    note TEXT,
                    date DATE NOT NULL,
                    created_at DATETIME DEFAULT CURRENT_TIMESTAMP
                )
            ");
            
            // Beispieldaten einfügen, falls Tabelle leer ist
            $count = $this->db->query("SELECT COUNT(*) FROM grades")->fetchColumn();
            if ($count == 0) {
                $this->insertSampleData();
            }
            
        } catch (PDOException $e) {
            http_response_code(500);
            echo json_encode(['error' => 'Database connection failed: ' . $e->getMessage()]);
            exit;
        }
    }
    
    private function insertSampleData() {
        $sampleData = [
            ['Mathematik', 11, 'Klassenarbeit Algebra', '2025-10-15'],
            ['Deutsch', 12, 'Aufsatz', '2025-10-10'],
            ['Englisch', 14, 'Mündliche Prüfung', '2025-10-12'],
            ['Geschichte', 8, 'Test 19. Jahrhundert', '2025-10-08'],
            ['Biologie', 10, 'Praktikum', '2025-10-14']
        ];
        
        $stmt = $this->db->prepare("INSERT INTO grades (subject, grade, note, date) VALUES (?, ?, ?, ?)");
        foreach ($sampleData as $data) {
            $stmt->execute($data);
        }
    }
    
    public function getAllGrades() {
        try {
            $stmt = $this->db->query("SELECT * FROM grades ORDER BY date DESC");
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            return ['error' => 'Failed to fetch grades: ' . $e->getMessage()];
        }
    }
    
    public function addGrade($subject, $grade, $note, $date) {
        try {
            $stmt = $this->db->prepare("INSERT INTO grades (subject, grade, note, date) VALUES (?, ?, ?, ?)");
            $stmt->execute([$subject, $grade, $note, $date]);
            return ['success' => true, 'id' => $this->db->lastInsertId()];
        } catch (PDOException $e) {
            return ['error' => 'Failed to add grade: ' . $e->getMessage()];
        }
    }
    
    public function updateGrade($id, $subject, $grade, $note, $date) {
        try {
            $stmt = $this->db->prepare("UPDATE grades SET subject = ?, grade = ?, note = ?, date = ? WHERE id = ?");
            $stmt->execute([$subject, $grade, $note, $date, $id]);
            return ['success' => true];
        } catch (PDOException $e) {
            return ['error' => 'Failed to update grade: ' . $e->getMessage()];
        }
    }
    
    public function deleteGrade($id) {
        try {
            $stmt = $this->db->prepare("DELETE FROM grades WHERE id = ?");
            $stmt->execute([$id]);
            return ['success' => true];
        } catch (PDOException $e) {
            return ['error' => 'Failed to delete grade: ' . $e->getMessage()];
        }
    }
    
    public function getStatistics() {
        try {
            $stmt = $this->db->query("
                SELECT 
                    COUNT(*) as total_subjects,
                    ROUND(AVG(grade), 1) as average_grade,
                    MAX(grade) as best_grade,
                    MIN(grade) as worst_grade
                FROM grades
            ");
            return $stmt->fetch(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            return ['error' => 'Failed to get statistics: ' . $e->getMessage()];
        }
    }
}

// API Endpoints verarbeiten
$method = $_SERVER['REQUEST_METHOD'];
$gradesDB = new GradesDatabase();

switch ($method) {
    case 'GET':
        if (isset($_GET['stats'])) {
            echo json_encode($gradesDB->getStatistics());
        } else {
            echo json_encode($gradesDB->getAllGrades());
        }
        break;
        
    case 'POST':
        $input = json_decode(file_get_contents('php://input'), true);
        if (!$input || !isset($input['subject'], $input['grade'])) {
            http_response_code(400);
            echo json_encode(['error' => 'Missing required fields: subject, grade']);
            break;
        }
        
        $result = $gradesDB->addGrade(
            $input['subject'],
            $input['grade'],
            $input['note'] ?? '',
            $input['date'] ?? date('Y-m-d')
        );
        echo json_encode($result);
        break;
        
    case 'PUT':
        $input = json_decode(file_get_contents('php://input'), true);
        if (!$input || !isset($input['id'], $input['subject'], $input['grade'])) {
            http_response_code(400);
            echo json_encode(['error' => 'Missing required fields: id, subject, grade']);
            break;
        }
        
        $result = $gradesDB->updateGrade(
            $input['id'],
            $input['subject'],
            $input['grade'],
            $input['note'] ?? '',
            $input['date'] ?? date('Y-m-d')
        );
        echo json_encode($result);
        break;
        
    case 'DELETE':
        $input = json_decode(file_get_contents('php://input'), true);
        if (!$input || !isset($input['id'])) {
            http_response_code(400);
            echo json_encode(['error' => 'Missing required field: id']);
            break;
        }
        
        $result = $gradesDB->deleteGrade($input['id']);
        echo json_encode($result);
        break;
        
    default:
        http_response_code(405);
        echo json_encode(['error' => 'Method not allowed']);
        break;
}
?>
