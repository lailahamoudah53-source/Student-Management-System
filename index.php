
<?php
// Connect to database
require_once "db.php";

// Pagination settings
$studentsPerPage = 10;

// Get current page number
$currentPage = isset($_GET['page']) ? (int)$_GET['page'] : 1;

if ($currentPage < 1) {
    $currentPage = 1;
}

// Get total number of students
$countQuery = $pdo->query("SELECT COUNT(*) FROM students");
$totalStudents = $countQuery->fetchColumn();

// Calculate total pages
$totalPages = ceil($totalStudents / $studentsPerPage);

// Calculate offset
$offset = ($currentPage - 1) * $studentsPerPage;

// Get students for current page
$sql = "SELECT * FROM students
        ORDER BY id DESC
        LIMIT :limit OFFSET :offset";

$stmt = $pdo->prepare($sql);

$stmt->bindValue(':limit', $studentsPerPage, PDO::PARAM_INT);
$stmt->bindValue(':offset', $offset, PDO::PARAM_INT);

$stmt->execute();

$students = $stmt->fetchAll();

// Get flash message
$flash = getFlashMessage();

// Helper function to protect HTML output
function escape($value) {
    return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Student Management System</title>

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
            max-width: 1200px;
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

        .top-actions {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 15px;
            flex-wrap: wrap;
            margin-bottom: 20px;
        }

        .btn {
            display: inline-block;
            padding: 11px 18px;
            background: #ce93d8;
            color: #1a1a2e;
            text-decoration: none;
            border-radius: 7px;
            font-weight: bold;
            border: none;
            cursor: pointer;
        }

        .btn:hover {
            background: #e1bee7;
        }

        .search-btn {
            background: #2d1b3d;
            color: #ffffff;
            border: 1px solid #ce93d8;
        }

        .table-box {
            background: #191927;
            border-radius: 12px;
            padding: 20px;
            overflow-x: auto;
        }

        .table-box h2 {
            margin-bottom: 20px;
            color: #ffffff;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            min-width: 750px;
        }

        th, td {
            padding: 15px;
            text-align: left;
            border-bottom: 1px solid rgba(255,255,255,0.08);
        }

        th {
            color: #ce93d8;
            background: #222235;
        }

        tr:hover {
            background: rgba(206,147,216,0.05);
        }

        .action-link {
            text-decoration: none;
            font-weight: bold;
            margin-right: 10px;
        }

        .edit {
            color: #81d4fa;
        }

        .delete {
            color: #ef9a9a;
        }

        .message {
            padding: 15px;
            margin-bottom: 20px;
            border-radius: 8px;
            color: white;
        }

        .success {
            background: #4caf50;
        }

        .error {
            background: #f44336;
        }

        .pagination {
            display: flex;
            justify-content: center;
            gap: 8px;
            margin-top: 25px;
            flex-wrap: wrap;
        }

        .pagination a {
            padding: 10px 15px;
            background: #252538;
            color: #e0e0e0;
            text-decoration: none;
            border-radius: 6px;
        }

        .pagination a.active {
            background: #ce93d8;
            color: #1a1a2e;
            font-weight: bold;
        }

        .pagination a:hover {
            background: #ce93d8;
            color: #1a1a2e;
        }

        .student-count {
            color: #ce93d8;
            margin-bottom: 15px;
        }

        .empty {
            text-align: center;
            padding: 25px;
            color: #aaa;
        }

        @media (max-width: 600px) {
            body {
                padding: 15px;
            }

            header {
                padding: 20px;
            }
        }
    </style>
</head>

<body>

<div class="container">

    <!-- Page Header -->
    <header>
        <h1>Student Management System</h1>
        <p>Manage your students easily and efficiently.</p>
    </header>

    <!-- Flash Message -->
    <?php if ($flash): ?>
        <div class="message <?= escape($flash['type']) ?>">
            <?= escape($flash['message']) ?>
        </div>
    <?php endif; ?>

    <!-- Action Buttons -->
    <div class="top-actions">

        <a href="add.php" class="btn">
            + Add New Student
        </a>

        <a href="search.php" class="btn search-btn">
            Search Students
        </a>

    </div>

    <!-- Students Table -->
    <div class="table-box">

        <h2>Students List</h2>

        <p class="student-count">
            Total Students: <?= $totalStudents ?>
        </p>

        <table>

            <thead>
                <tr>
                    <th>ID</th>
                    <th>Name</th>
                    <th>Email</th>
                    <th>Major</th>
                    <th>Phone</th>
                    <th>Actions</th>
                </tr>
            </thead>

            <tbody>

                <?php if (count($students) > 0): ?>

                    <?php foreach ($students as $student): ?>

                        <tr>
                            <td><?= escape($student['id']) ?></td>

                            <td><?= escape($student['name']) ?></td>

                            <td><?= escape($student['email']) ?></td>

                            <td><?= escape($student['major']) ?></td>

                            <td><?= escape($student['phone']) ?></td>

                            <td>
                                <a
                                    href="edit.php?id=<?= escape($student['id']) ?>"
                                    class="action-link edit">
                                    Edit
                                </a>

                                <a
                                    href="delete.php?id=<?= escape($student['id']) ?>"
                                    class="action-link delete">
                                    Delete
                                </a>
                            </td>
                        </tr>

                    <?php endforeach; ?>

                <?php else: ?>

                    <tr>
                        <td colspan="6" class="empty">
                            No students found.
                        </td>
                    </tr>

                <?php endif; ?>

            </tbody>

        </table>

        <!-- Pagination -->
        <?php if ($totalPages > 1): ?>

            <div class="pagination">

                <?php for ($i = 1; $i <= $totalPages; $i++): ?>

                    <a
                        href="index.php?page=<?= $i ?>"
                        class="<?= ($currentPage == $i) ? 'active' : '' ?>">
                        <?= $i ?>
                    </a>

                <?php endfor; ?>

            </div>

        <?php endif; ?>

    </div>

</div>

</body>
</html>
