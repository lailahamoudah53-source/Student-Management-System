
<?php
// Connect to database
require_once "db.php";

// Get student ID from URL
$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

// If ID is not in GET, check POST
if (!$id && isset($_POST['id'])) {
    $id = filter_var($_POST['id'], FILTER_VALIDATE_INT);
}

// Validate student ID
if (!$id || $id < 1) {
    setFlashMessage("error", "Invalid student ID.");
    header("Location: index.php");
    exit();
}

// Get student information
$sql = "SELECT * FROM students WHERE id = :id";
$stmt = $pdo->prepare($sql);
$stmt->execute([':id' => $id]);

$student = $stmt->fetch();

// Check if student exists
if (!$student) {
    setFlashMessage("error", "Student not found.");
    header("Location: index.php");
    exit();
}

// Check if delete form was submitted
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['confirm_delete'])) {

    // Delete student from database
    $deleteSql = "DELETE FROM students WHERE id = :id";
    $deleteStmt = $pdo->prepare($deleteSql);

    $deleteStmt->execute([':id' => $id]);

    // Set success message
    setFlashMessage("success", "Student deleted successfully!");

    // Redirect to students list
    header("Location: index.php");
    exit();
}

// HTML escaping function
function escape($value) {
    return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Delete Student</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            background: #0f0f1a;
            color: #e0e0e0;
            font-family: 'Inter', sans-serif;
            padding: 30px;
        }

        .container {
            max-width: 650px;
            margin: 60px auto;
        }

        .header {
            background: linear-gradient(135deg, #1a1a2e, #2d1b3d);
            padding: 30px;
            border-radius: 15px 15px 0 0;
            text-align: center;
        }

        .header h1 {
            color: #ffffff;
            margin-bottom: 10px;
        }

        .header p {
            color: #ce93d8;
        }

        .content {
            background: #191927;
            padding: 35px;
            border-radius: 0 0 15px 15px;
            text-align: center;
        }

        .warning-icon {
            font-size: 55px;
            margin-bottom: 15px;
        }

        .warning-text {
            color: #ef9a9a;
            font-size: 18px;
            margin-bottom: 25px;
        }

        .student-info {
            background: rgba(255,255,255,0.04);
            border: 1px solid rgba(255,255,255,0.08);
            border-radius: 10px;
            padding: 20px;
            margin-bottom: 25px;
            text-align: left;
        }

        .student-info p {
            margin-bottom: 12px;
        }

        .student-info p:last-child {
            margin-bottom: 0;
        }

        .student-info strong {
            color: #ce93d8;
        }

        .buttons {
            display: flex;
            justify-content: center;
            gap: 12px;
            flex-wrap: wrap;
        }

        .btn {
            padding: 12px 22px;
            border: none;
            border-radius: 7px;
            font-weight: bold;
            text-decoration: none;
            cursor: pointer;
            font-size: 15px;
        }

        .delete-btn {
            background: #f44336;
            color: white;
        }

        .delete-btn:hover {
            background: #d32f2f;
        }

        .cancel-btn {
            background: #ce93d8;
            color: #1a1a2e;
        }

        .cancel-btn:hover {
            background: #e1bee7;
        }

        @media (max-width: 600px) {
            body {
                padding: 15px;
            }

            .content {
                padding: 20px;
            }
        }
    </style>
</head>

<body>

<div class="container">

    <div class="header">
        <h1>Delete Student</h1>
        <p>Confirm your action before continuing.</p>
    </div>

    <div class="content">

        <div class="warning-icon">⚠️</div>

        <p class="warning-text">
            Are you sure you want to delete this student?
        </p>

        <!-- Student Information -->
        <div class="student-info">

            <p>
                <strong>ID:</strong>
                <?= escape($student['id']) ?>
            </p>

            <p>
                <strong>Name:</strong>
                <?= escape($student['name']) ?>
            </p>

            <p>
                <strong>Email:</strong>
                <?= escape($student['email']) ?>
            </p>

            <p>
                <strong>Major:</strong>
                <?= escape($student['major']) ?>
            </p>

            <p>
                <strong>Phone:</strong>
                <?= escape($student['phone']) ?>
            </p>

        </div>

        <!-- Confirmation Form -->
        <form method="POST" action="delete.php?id=<?= escape($id) ?>">

            <input type="hidden" name="id" value="<?= escape($id) ?>">

            <div class="buttons">

                <button
                    type="submit"
                    name="confirm_delete"
                    value="1"
                    class="btn delete-btn">
                    Yes, Delete Student
                </button>

                <a href="index.php" class="btn cancel-btn">
                    Cancel
                </a>

            </div>

        </form>

    </div>

</div>

</body>
</html>
