
<?php
require_once "db.php";

// Get search value
$search = trim($_GET['search'] ?? '');

// Search students
$students = [];

if ($search !== "") {
    $sql = "SELECT * FROM students
            WHERE name LIKE :name_search
               OR email LIKE :email_search
               OR major LIKE :major_search
            ORDER BY id DESC";

    $stmt = $pdo->prepare($sql);

    $searchValue = "%" . $search . "%";

    $stmt->execute([
        ':name_search' => $searchValue,
        ':email_search' => $searchValue,
        ':major_search' => $searchValue
    ]);

    $students = $stmt->fetchAll();
}

function escape($value) {
    return htmlspecialchars($value ?? '', ENT_QUOTES, 'UTF-8');
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Search Students</title>

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            padding: 30px;
            font-family: Arial, sans-serif;
            background: #0f0f1a;
            color: white;
        }

        .container {
            max-width: 1100px;
            margin: auto;
        }

        header {
            background: linear-gradient(135deg, #1a1a2e, #2d1b3d);
            padding: 25px;
            border-radius: 12px;
            margin-bottom: 25px;
        }

        h1 {
            margin: 0 0 10px;
        }

        .search-box {
            display: flex;
            gap: 10px;
            margin-bottom: 25px;
        }

        input {
            flex: 1;
            padding: 13px;
            border-radius: 6px;
            border: 1px solid rgba(255,255,255,0.1);
            background: rgba(255,255,255,0.05);
            color: white;
            font-size: 15px;
        }

        button, .btn {
            padding: 12px 18px;
            background: #9c27b0;
            color: white;
            border: none;
            border-radius: 6px;
            text-decoration: none;
            cursor: pointer;
            font-size: 14px;
        }

        .btn:hover, button:hover {
            background: #ce93d8;
            color: #1a1a2e;
        }

        .back {
            display: inline-block;
            margin-bottom: 20px;
            color: #ce93d8;
            text-decoration: none;
        }

        .result-info {
            color: #ce93d8;
            margin-bottom: 15px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            background: #1a1a2e;
            border-radius: 10px;
            overflow: hidden;
        }

        th, td {
            padding: 14px;
            text-align: left;
            border-bottom: 1px solid rgba(255,255,255,0.08);
        }

        th {
            background: #2d1b3d;
            color: #ce93d8;
        }

        .edit {
            color: #64b5f6;
            text-decoration: none;
            margin-right: 10px;
        }

        .delete {
            color: #f44336;
            text-decoration: none;
        }

        .empty {
            background: #1a1a2e;
            padding: 25px;
            border-radius: 8px;
            text-align: center;
            color: #bbb;
        }

        @media (max-width: 700px) {
            body {
                padding: 15px;
            }

            .search-box {
                flex-direction: column;
            }

            table {
                font-size: 12px;
            }

            th, td {
                padding: 8px;
            }
        }
    </style>
</head>

<body>

<div class="container">

    <header>
        <h1>Search Students</h1>
        <p>Find students by name, email, or major.</p>
    </header>

    <a href="index.php" class="back">← Back to Students List</a>

    <form method="GET" action="search.php" class="search-box">
        <input
            type="text"
            name="search"
            placeholder="Enter name, email, or major..."
            value="<?php echo escape($search); ?>"
        >

        <button type="submit">Search</button>
    </form>

    <?php if ($search !== ""): ?>

        <p class="result-info">
            Found <?php echo count($students); ?> student(s).
        </p>

        <?php if (count($students) > 0): ?>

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
                    <?php foreach ($students as $student): ?>
                        <tr>
                            <td><?php echo escape($student['id']); ?></td>
                            <td><?php echo escape($student['name']); ?></td>
                            <td><?php echo escape($student['email']); ?></td>
                            <td><?php echo escape($student['major']); ?></td>
                            <td><?php echo escape($student['phone']); ?></td>

                            <td>
                                <a class="edit"
                                   href="edit.php?id=<?php echo escape($student['id']); ?>">
                                    Edit
                                </a>

                                <a class="delete"
                                   href="delete.php?id=<?php echo escape($student['id']); ?>">
                                    Delete
                                </a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>

        <?php else: ?>

            <div class="empty">
                No students found matching your search.
            </div>

        <?php endif; ?>

    <?php else: ?>

        <div class="empty">
            Enter a name, email, or major to search for students.
        </div>

    <?php endif; ?>

</div>

</body>
</html>
