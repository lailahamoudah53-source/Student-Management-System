
<?php
// Connect to database
require_once "db.php";

// Get student ID from URL
$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

// Check if ID is valid
if (!$id || $id < 1) {
    setFlashMessage("error", "Invalid student ID.");
    header("Location: index.php");
    exit();
}

// Get current student data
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

// Initialize form values
$name = $student['name'];
$email = $student['email'];
$major = $student['major'];
$phone = $student['phone'];

$errors = [];

// Check if form was submitted
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    // Get submitted data
    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $major = trim($_POST['major'] ?? '');
    $phone = trim($_POST['phone'] ?? '');

    // Validate name
    if (empty($name)) {
        $errors[] = "Name is required.";
    }

    // Validate email
    if (empty($email)) {
        $errors[] = "Email is required.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = "Please enter a valid email address.";
    }

    // Validate major
    if (empty($major)) {
        $errors[] = "Major is required.";
    }

    // Validate phone
    if (!empty($phone) && !preg_match('/^[0-9+\-\s()]{7,20}$/', $phone)) {
        $errors[] = "Please enter a valid phone number.";
    }

    // Check if email belongs to another student
    if (empty($errors)) {

        $checkSql = "SELECT id FROM students
                     WHERE email = :email AND id != :id";

        $checkStmt = $pdo->prepare($checkSql);

        $checkStmt->execute([
            ':email' => $email,
            ':id' => $id
        ]);

        if ($checkStmt->fetch()) {
            $errors[] = "This email is already used by another student.";
        }
    }

    // Update student data
    if (empty($errors)) {

        try {

            $updateSql = "UPDATE students
                          SET name = :name,
                              email = :email,
                              major = :major,
                              phone = :phone
                          WHERE id = :id";

            $updateStmt = $pdo->prepare($updateSql);

            $updateStmt->execute([
                ':name' => $name,
                ':email' => $email,
                ':major' => $major,
                ':phone' => $phone,
                ':id' => $id
            ]);

            // Set success message
            setFlashMessage("success", "Student updated successfully!");

            // Redirect to students list
            header("Location: index.php");
            exit();

        } catch (PDOException $e) {
            $errors[] = "Error updating student. Please try again.";
        }
    }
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

    <title>Edit Student</title>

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
            max-width: 700px;
            margin: auto;
        }

        header {
            background: linear-gradient(135deg, #1a1a2e, #2d1b3d);
            padding: 30px;
            border-radius: 15px;
            margin-bottom: 25px;
        }

        header h1 {
            color: #ffffff;
            margin-bottom: 10px;
        }

        header p {
            color: #ce93d8;
        }

        .form-box {
            background: #191927;
            padding: 30px;
            border-radius: 12px;
        }

        .form-group {
            margin-bottom: 20px;
        }

        label {
            display: block;
            margin-bottom: 9px;
            color: #ce93d8;
            font-weight: bold;
        }

        input {
            width: 100%;
            padding: 13px;
            background: rgba(255,255,255,0.05);
            border: 1px solid rgba(255,255,255,0.1);
            border-radius: 7px;
            color: #ffffff;
            font-size: 15px;
            outline: none;
        }

        input:focus {
            border-color: #ce93d8;
        }

        .buttons {
            display: flex;
            gap: 12px;
            flex-wrap: wrap;
            margin-top: 25px;
        }

        .btn {
            padding: 12px 20px;
            background: #ce93d8;
            color: #1a1a2e;
            text-decoration: none;
            border: none;
            border-radius: 7px;
            font-weight: bold;
            cursor: pointer;
            font-size: 15px;
        }

        .btn:hover {
            background: #e1bee7;
        }

        .back-btn {
            background: #2d1b3d;
            color: #ffffff;
            border: 1px solid #ce93d8;
        }

        .error-box {
            background: #f44336;
            color: white;
            padding: 15px;
            border-radius: 8px;
            margin-bottom: 20px;
        }

        .error-box ul {
            padding-left: 20px;
            margin-top: 8px;
        }

        @media (max-width: 600px) {
            body {
                padding: 15px;
            }

            .form-box {
                padding: 20px;
            }
        }
    </style>
</head>

<body>

<div class="container">

    <!-- Page Header -->
    <header>
        <h1>Edit Student</h1>
        <p>Update the student information below.</p>
    </header>

    <div class="form-box">

        <!-- Display Errors -->
        <?php if (!empty($errors)): ?>

            <div class="error-box">
                <strong>Please fix the following errors:</strong>

                <ul>
                    <?php foreach ($errors as $error): ?>
                        <li><?= escape($error) ?></li>
                    <?php endforeach; ?>
                </ul>
            </div>

        <?php endif; ?>

        <!-- Edit Student Form -->
        <form method="POST" action="">

            <div class="form-group">
                <label for="name">Student Name</label>

                <input
                    type="text"
                    id="name"
                    name="name"
                    value="<?= escape($name) ?>"
                    maxlength="100"
                    required>
            </div>

            <div class="form-group">
                <label for="email">Email Address</label>

                <input
                    type="email"
                    id="email"
                    name="email"
                    value="<?= escape($email) ?>"
                    maxlength="150"
                    required>
            </div>

            <div class="form-group">
                <label for="major">Major</label>

                <input
                    type="text"
                    id="major"
                    name="major"
                    value="<?= escape($major) ?>"
                    maxlength="100"
                    required>
            </div>

            <div class="form-group">
                <label for="phone">Phone Number</label>

                <input
                    type="tel"
                    id="phone"
                    name="phone"
                    value="<?= escape($phone) ?>">
            </div>

            <div class="buttons">

                <button type="submit" class="btn">
                    Update Student
                </button>

                <a href="index.php" class="btn back-btn">
                    Cancel
                </a>

            </div>

        </form>

    </div>

</div>

</body>
</html>
