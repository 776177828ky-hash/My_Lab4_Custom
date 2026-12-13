<?php
require_once "db.php";

$message = "";
$messageType = "";

// Add a student when the form is submitted.
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $studentName = trim($_POST["std_name"] ?? "");
    $studentStatus = $_POST["statuss"] ?? "";

    if ($studentName === "") {
        $message = "Please enter the student's name.";
        $messageType = "error";
    } elseif (!in_array($studentStatus, ["0", "1"], true)) {
        $message = "Please choose a valid student status.";
        $messageType = "error";
    } else {
        // Prepared statement protects the query from SQL injection.
        $insertSql = "INSERT INTO student (std_name, statuss) VALUES (?, ?)";
        $stmt = $conn->prepare($insertSql);
        $statusValue = (int)$studentStatus;
        $stmt->bind_param("si", $studentName, $statusValue);
        $stmt->execute();
        $stmt->close();

        // Prevent inserting the same record again when the page is refreshed.
        header("Location: studentpage.php?added=1");
        exit;
    }
}

if (isset($_GET["added"])) {
    $message = "Student added successfully.";
    $messageType = "success";
}

// Retrieve all students, ordered by their ID.
$sql = "SELECT std_id, std_name, statuss FROM student ORDER BY std_id ASC";
$result = $conn->query($sql);
$students = $result->fetch_all(MYSQLI_ASSOC);
$studentCount = count($students);
?>
<!DOCTYPE html>
<html lang="en" dir="ltr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Student List</title>
    <style>
        body { font-family: Arial, sans-serif; background: #f3f6fa; margin: 35px; color: #263238; }
        .container { max-width: 850px; margin: auto; }
        h1 { text-align: center; color: #244b63; }
        .form-box, .table-box { background: white; padding: 20px; border-radius: 10px; margin: 18px 0; box-shadow: 0 2px 8px #00000010; }
        form { display: flex; flex-wrap: wrap; gap: 10px; }
        input, select, button { padding: 11px; font-size: 15px; border: 1px solid #bdc9d3; border-radius: 6px; }
        input { flex: 1; min-width: 190px; }
        select { min-width: 130px; }
        button { background: #245b75; color: white; border: 0; cursor: pointer; }
        button:hover { background: #183f54; }
        table { width: 100%; border-collapse: collapse; }
        th, td { border: 1px solid #cbd5dc; padding: 12px; text-align: center; }
        th { background: #245b75; color: white; }
        tr:nth-child(even) { background: #f0f5f8; }
        .pass { color: #16803c; font-weight: bold; }
        .fail { color: #c62828; font-weight: bold; }
        .notice { padding: 10px; border-radius: 6px; margin-bottom: 12px; }
        .success { background: #e7f6ec; color: #176b35; }
        .error { background: #fdecec; color: #a51d1d; }
        .count { text-align: center; color: #526575; }
    </style>
</head>
<body>
<div class="container">
    <h1>Student Management - Lab 4</h1>

    <section class="form-box">
        <h2>Add New Student</h2>
        <?php if ($message !== ""): ?>
            <div class="notice <?= htmlspecialchars($messageType) ?>">
                <?= htmlspecialchars($message) ?>
            </div>
        <?php endif; ?>

        <form method="POST" action="">
            <input type="text" name="std_name" placeholder="Enter student name" required maxlength="100">
            <select name="statuss" required>
                <option value="1">Pass</option>
                <option value="0">Fail</option>
            </select>
            <button type="submit">Add Student</button>
        </form>
    </section>

    <section class="table-box">
        <h2>Students Records</h2>
        <p class="count">Total students: <?= $studentCount ?></p>
        <table>
            <thead>
                <tr>
                    <th>Student ID</th>
                    <th>Student Name</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
            <?php if ($studentCount > 0): ?>
                <?php foreach ($students as $student): ?>
                    <tr>
                        <td><?= (int)$student["std_id"] ?></td>
                        <td><?= htmlspecialchars($student["std_name"], ENT_QUOTES, "UTF-8") ?></td>
                        <td>
                            <?php if ((int)$student["statuss"] === 1): ?>
                                <span class="pass">Pass</span>
                            <?php else: ?>
                                <span class="fail">Fail</span>
                            <?php endif; ?>
                        </td>
                    </tr>
                <?php endforeach; ?>
            <?php else: ?>
                <tr><td colspan="3">No student records are available.</td></tr>
            <?php endif; ?>
            </tbody>
        </table>
    </section>
</div>
</body>
</html>
<?php $conn->close(); ?>
