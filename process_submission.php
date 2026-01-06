<?php
// process_submission.php
require_once 'db.php';
require_once 'questions.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $params = [];
    $errors = [];

    // Validate Likert Questions (1-85)
    foreach ($likert_questions as $id => $text) {
        $key = "q$id";
        if (isset($_POST[$key]) && is_numeric($_POST[$key])) {
            $val = (int) $_POST[$key];
            if ($val < 1 || $val > 5) {
                $errors[] = "Question $id must be between 1 and 5.";
            } else {
                $params[$key] = $val;
            }
        } else {
            $errors[] = "Question $id is required.";
        }
    }

    // Handle Demographics (Optional/Sanitized)
    // Map POST keys to DB columns
    $demo_map = [
        'gender' => 'gender',
        'discipline' => 'discipline',
        'age' => 'age',
        'degree' => 'degree',
        'position' => 'position',
        'institution' => 'institution',
        'experience_years' => 'experience_years',
        'papers_count' => 'papers_count'
    ];

    foreach ($demo_map as $postKey => $dbCol) {
        $val = isset($_POST[$postKey]) ? trim($_POST[$postKey]) : null;

        // Basic type checks
        if ($postKey === 'age' || $postKey === 'papers_count') {
            $params[$dbCol] = ($val !== '' && is_numeric($val)) ? (int) $val : null;
        } else {
            $params[$dbCol] = $val;
        }
    }

    if (!empty($errors)) {
        // In a real app key/value sticky forms are better, but for now just die with error
        die("Validation failed: <br>" . implode("<br>", $errors));
    }

    try {
        // Dynamically build SQL
        // Columns: q1...q85, gender...

        $columns = array_keys($params);
        $placeholders = array_fill(0, count($columns), '?');

        $sql = "INSERT INTO responses (" . implode(", ", $columns) . ") VALUES (" . implode(", ", $placeholders) . ")";

        $stmt = $pdo->prepare($sql);
        $stmt->execute(array_values($params));

        header("Location: results.php");
        exit();

    } catch (Exception $e) {
        die("Error saving response: " . $e->getMessage());
    }

} else {
    header("Location: index.php");
    exit();
}
?>