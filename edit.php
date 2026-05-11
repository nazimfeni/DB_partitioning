<?php
require 'db.php';

$id = (int) ($_GET['id'] ?? 0);
if ($id <= 0) {
    header('Location: index.php');
    exit;
}

// Fetch existing record
$stmt = mysqli_prepare($conn, "SELECT * FROM students WHERE id = ?");
mysqli_stmt_bind_param($stmt, 'i', $id);
mysqli_stmt_execute($stmt);
$student = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));
mysqli_stmt_close($stmt);

if (!$student) {
    header('Location: index.php?msg=Student+not+found');
    exit;
}

$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name  = trim($_POST['name']);
    $email = trim($_POST['email']);
    $age   = (int) $_POST['age'];

    if ($name === '')           $errors[] = 'Name is required.';
    if ($email === '')          $errors[] = 'Email is required.';
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = 'Invalid email.';
    if ($age <= 0)              $errors[] = 'Age must be a positive number.';

    if (empty($errors)) {
        $stmt = mysqli_prepare($conn, "UPDATE students SET name=?, email=?, age=? WHERE id=?");
        mysqli_stmt_bind_param($stmt, 'ssii', $name, $email, $age, $id);
        mysqli_stmt_execute($stmt);
        mysqli_stmt_close($stmt);

        header('Location: index.php?msg=Student+updated+successfully');
        exit;
    }

    // Keep posted values on validation failure
    $student['name']  = $name;
    $student['email'] = $email;
    $student['age']   = $age;
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Edit Student</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 30px; }
        input { width: 100%; padding: 8px; margin: 5px 0 15px; box-sizing: border-box; border: 1px solid #ccc; border-radius: 4px; }
        label { font-weight: bold; }
        .btn { padding: 8px 16px; border: none; border-radius: 4px; cursor: pointer; color: white; }
        .btn-save { background: #2196F3; }
        .btn-back { background: #9E9E9E; text-decoration: none; display: inline-block; padding: 8px 16px; border-radius: 4px; }
        .error { color: red; margin-bottom: 10px; }
    </style>
</head>
<body>
    <h2>Edit Student #<?= $id ?></h2>

    <?php foreach ($errors as $e): ?>
        <p class="error">&#10007; <?= htmlspecialchars($e) ?></p>
    <?php endforeach; ?>

    <form method="POST">
        <label>Name</label>
        <input type="text" name="name" value="<?= htmlspecialchars($student['name']) ?>">

        <label>Email</label>
        <input type="email" name="email" value="<?= htmlspecialchars($student['email']) ?>">

        <label>Age</label>
        <input type="number" name="age" value="<?= htmlspecialchars($student['age']) ?>">

        <button type="submit" class="btn btn-save">Update</button>
        <a href="index.php" class="btn-back">Back</a>
    </form>
</body>
</html>
