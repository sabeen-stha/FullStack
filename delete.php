<?php

require __DIR__ . '/connect.php';

$id = filter_var($_GET['id'] ?? '', FILTER_VALIDATE_INT);

if ($id === false || $id < 1) {
    header('Location: index.php');
    exit;
}

$stmt = $pdo->prepare(
    'SELECT CourseID, CourseName, ImageURL
     FROM Courses
     WHERE CourseID = :id'
);

$stmt->execute(['id' => $id]);
$record = $stmt->fetch();

if (!$record) {
    exit('Course not found.');
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    try {
        $del = $pdo->prepare(
            'DELETE FROM Courses WHERE CourseID = :id'
        );
        $del->execute(['id' => $id]);

        $imageUrl = trim((string) ($record['ImageURL'] ?? ''));
        $isExternal = preg_match('/^https?:\/\//i', $imageUrl);

        if ($imageUrl !== '' && !$isExternal) {
            $path = __DIR__ . '/uploads/' . basename($imageUrl);
            if (is_file($path)) {
                unlink($path);
            }
        }

        header('Location: index.php');
        exit;

    } catch (PDOException $e) {
        error_log($e->getMessage());
        $error = 'This course could not be deleted.';
    }
}

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Delete Course | EduSphere</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

    <main class="form-page">
        <h1>Delete Course</h1>

        <?php if ($error): ?>
            <p class="error"><?= htmlspecialchars($error) ?></p>
        <?php endif; ?>

        <p class="delete-confirm">
            Are you sure you want to delete
            <strong><?= htmlspecialchars($record['CourseName']) ?></strong>?
        </p>

        <form method="post" class="course-form delete-form">
            <div class="form-actions">
                <button type="submit" class="danger-btn">Yes, Delete</button>
                <a href="index.php" class="cancel-link">Cancel</a>
            </div>
        </form>

    </main>

</body>
</html>
