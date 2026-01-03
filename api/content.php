<?php
session_start();
require_once __DIR__ . '/../db.php';

// Check if admin is logged in
if (!isset($_SESSION['user_id']) || $_SESSION['user_role'] !== 'admin') {
    http_response_code(403);
    echo json_encode(['error' => 'Access denied']);
    exit;
}

header('Content-Type: application/json');

$method = $_SERVER['REQUEST_METHOD'];
$table = $_GET['table'] ?? '';

$mysqli = get_db();

switch ($method) {
    case 'GET':
        handleGet($mysqli, $table);
        break;
    case 'POST':
        handlePost($mysqli, $table);
        break;
    case 'DELETE':
        handleDelete($mysqli, $table);
        break;
    default:
        http_response_code(405);
        echo json_encode(['error' => 'Method not allowed']);
}

function handleGet($mysqli, $table) {
    $validTables = ['sessions', 'materials', 'recordings', 'assessments', 'certifications', 'attendance', 'submissions'];
    
    if (!in_array($table, $validTables)) {
        http_response_code(400);
        echo json_encode(['error' => 'Invalid table']);
        return;
    }
    
    $sql = "SELECT * FROM $table ORDER BY created_at DESC";
    $result = $mysqli->query($sql);
    
    $data = [];
    while ($row = $result->fetch_assoc()) {
        $data[] = $row;
    }
    
    echo json_encode($data);
}

function handlePost($mysqli, $table) {
    $input = json_decode(file_get_contents('php://input'), true);
    
    switch ($table) {
        case 'sessions':
            $sql = "INSERT INTO sessions (title, instructor, session_date, session_time, duration, description, zoom_link, meeting_id, passcode, status) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";
            $stmt = $mysqli->prepare($sql);
            $stmt->bind_param('ssssssssss', $input['title'], $input['instructor'], $input['date'], $input['time'], $input['duration'], $input['description'], $input['zoom_link'], $input['meeting_id'], $input['passcode'], $input['status']);
            break;
            
        case 'materials':
            $sql = "INSERT INTO materials (name, course, type, file_url, file_size, description, tags, difficulty_level) VALUES (?, ?, ?, ?, ?, ?, ?, ?)";
            $stmt = $mysqli->prepare($sql);
            $stmt->bind_param('ssssssss', $input['name'], $input['course'], $input['type'], $input['url'], $input['file_size'], $input['description'], $input['tags'], $input['difficulty_level']);
            break;
            
        case 'recordings':
            $sql = "INSERT INTO recordings (title, course, recording_date, duration, video_url, thumbnail_url, description, topics_covered, quality) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)";
            $stmt = $mysqli->prepare($sql);
            $stmt->bind_param('sssssssss', $input['title'], $input['course'], $input['date'], $input['duration'], $input['url'], $input['thumbnail_url'], $input['description'], $input['topics_covered'], $input['quality']);
            break;
            
        case 'assessments':
            $sql = "INSERT INTO assessments (name, course, type, due_date, total_marks, passing_marks, github_url, document_url, instructions, rubric, estimated_time, difficulty_level) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";
            $stmt = $mysqli->prepare($sql);
            $stmt->bind_param('ssssiiisssss', $input['name'], $input['course'], $input['type'], $input['due_date'], $input['total_marks'], $input['passing_marks'], $input['github_url'], $input['document_url'], $input['instructions'], $input['rubric'], $input['estimated_time'], $input['difficulty_level']);
            break;
            
        case 'certifications':
            $sql = "INSERT INTO certifications (name, course, status, progress, requirements) VALUES (?, ?, ?, ?, ?)";
            $stmt = $mysqli->prepare($sql);
            $stmt->bind_param('sssis', $input['name'], $input['course'], $input['status'], $input['progress'], $input['requirements']);
            break;
            
        case 'attendance':
            $sql = "INSERT INTO attendance (student_name, course, session_name, attendance_date, status) VALUES (?, ?, ?, ?, ?)";
            $stmt = $mysqli->prepare($sql);
            $stmt->bind_param('sssss', $input['student_name'], $input['course'], $input['session_name'], $input['date'], $input['status']);
            break;
            
        default:
            http_response_code(400);
            echo json_encode(['error' => 'Invalid table']);
            return;
    }
    
    if ($stmt->execute()) {
        echo json_encode(['success' => true, 'id' => $mysqli->insert_id]);
    } else {
        http_response_code(500);
        echo json_encode(['error' => 'Database error']);
    }
    
    $stmt->close();
}

function handleDelete($mysqli, $table) {
    $id = $_GET['id'] ?? '';
    
    if (!$id) {
        http_response_code(400);
        echo json_encode(['error' => 'ID required']);
        return;
    }
    
    $validTables = ['sessions', 'materials', 'recordings', 'assessments', 'certifications', 'attendance', 'submissions'];
    
    if (!in_array($table, $validTables)) {
        http_response_code(400);
        echo json_encode(['error' => 'Invalid table']);
        return;
    }
    
    $sql = "DELETE FROM $table WHERE id = ?";
    $stmt = $mysqli->prepare($sql);
    $stmt->bind_param('i', $id);
    
    if ($stmt->execute()) {
        echo json_encode(['success' => true]);
    } else {
        http_response_code(500);
        echo json_encode(['error' => 'Database error']);
    }
    
    $stmt->close();
}
?>