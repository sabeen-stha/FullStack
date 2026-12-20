<?php

require __DIR__ . '/connect.php';

function isUploadedImage(?string $imageUrl): bool
{
    $imageUrl = trim((string) $imageUrl);
    if ($imageUrl === '' || preg_match('/^https?:\/\//i', $imageUrl)) {
        return false;
    }
    return is_file(__DIR__ . '/uploads/' . basename($imageUrl));
}

$id = filter_var($_GET['id'] ?? '', FILTER_VALIDATE_INT);

if ($id === false || $id < 1) {
    header('Location: index.php');
    exit;
}

$stmt = $pdo->prepare(
    'SELECT
        CourseID,
        CourseName,
        Description,
        Level,
        DurationWeeks,
        ImageURL,
        ImageAlt,
        CourseURL
     FROM Courses
     WHERE CourseID = :id'
);
$stmt->execute(['id' => $id]);
$record = $stmt->fetch();

if (!$record) {
    exit('Course not found.');
}

$errors = [];

$courseName = (string) $record['CourseName'];
$description = (string) $record['Description'];
$level = (string) $record['Level'];
$duration = (string) $record['DurationWeeks'];
$imageURL = preg_match('/^https?:\/\//i', (string) $record['ImageURL']) ? (string) $record['ImageURL'] : '';
$imageAlt = (string) ($record['ImageAlt'] ?? '');
$courseURL = (string) ($record['CourseURL'] ?? '');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $courseName = trim($_POST['courseName'] ?? '');
    $description = trim($_POST['description'] ?? '');
    $level = trim($_POST['level'] ?? '');
    $duration = trim($_POST['duration'] ?? '');
    $imageURL = trim($_POST['imageURL'] ?? '');
    $imageAlt = trim($_POST['imageAlt'] ?? '');
    $courseURL = trim($_POST['courseURL'] ?? '');

    // Validate course name
    if ($courseName === '' || mb_strlen($courseName) > 150) {
        $errors[] = 'Course name is required and must not exceed 150 characters.';
    }

    // Validate description
    if ($description === '') {
        $errors[] = 'Description is required.';
    }

    // Validate level
    $allowedLevels = ['Beginner', 'Intermediate', 'Advanced'];
    if (!in_array($level, $allowedLevels, true)) {
        $errors[] = 'Please select a valid course level.';
    }

    // Validate duration
    $validDuration = filter_var($duration, FILTER_VALIDATE_INT);
    if ($validDuration === false || $validDuration < 1) {
        $errors[] = 'Duration must be a positive whole number.';
    }

    // Validate optional URLs
    if ($imageURL !== '' && !filter_var($imageURL, FILTER_VALIDATE_URL)) {
        $errors[] = 'Image URL must be a valid URL.';
    }

    if ($courseURL !== '' && !filter_var($courseURL, FILTER_VALIDATE_URL)) {
        $errors[] = 'Course URL must be a valid URL.';
    }

    // Validate image upload
    $maxSize = 2 * 1024 * 1024;
    $allowed = [
        'image/jpeg' => 'jpg',
        'image/png' => 'png',
        'image/webp' => 'webp'
    ];

    $imageFile = null;
    $imagePath = null;
    $mime = null;

    $file = $_FILES['file'] ?? null;

    if ($file !== null && $file['error'] !== UPLOAD_ERR_NO_FILE) {

        if ($file['error'] !== UPLOAD_ERR_OK) {
            $errors[] = 'The upload failed. Please try again.';
        } elseif ($file['size'] > $maxSize) {
            $errors[] = 'File is too large. Maximum size is 2 MB.';
        } else {
            $finfo = new finfo(FILEINFO_MIME_TYPE);
            $mime = $finfo->file($file['tmp_name']);

            if (!isset($allowed[$mime])) {
                $errors[] = 'Only JPG, PNG or WEBP images are allowed.';
                $mime = null;
            }
        }
    }

    // Save new image
    if (!$errors && $mime !== null) {
        $imageFile = bin2hex(random_bytes(16)) . '.' . $allowed[$mime];
        $imagePath = __DIR__ . '/uploads/' . $imageFile;

        if (!move_uploaded_file($file['tmp_name'], $imagePath)) {
            $errors[] = 'The image could not be saved.';
            $imageFile = null;
            $imagePath = null;
        }
    }

    // Decide final image value:
    // 1) new upload, 2) edited external URL, 3) keep existing
    $storedImage = $record['ImageURL'];
    $oldUploaded = isUploadedImage($record['ImageURL'] ?? '');

    if ($imageFile !== null) {
        $storedImage = $imageFile;
    } elseif ($imageURL !== '') {
        $storedImage = $imageURL;
    }

    if (!$errors) {
        try {
            $stmt = $pdo->prepare(
                'UPDATE Courses SET
                    CourseName = :courseName,
                    Description = :description,
                    Level = :level,
                    DurationWeeks = :duration,
                    ImageURL = :imageURL,
                    ImageAlt = :imageAlt,
                    CourseURL = :courseURL
                WHERE CourseID = :id'
            );

            $stmt->execute([
                'courseName' => $courseName,
                'description' => $description,
                'level' => $level,
                'duration' => $validDuration,
                'imageURL' => $storedImage,
                'imageAlt' => $imageAlt,
                'courseURL' => $courseURL,
                'id' => $id
            ]);

            // Remove old local image when it was replaced by a new upload or by an external URL
            $replacedLocalImage = $oldUploaded && ($imageFile !== null || $imageURL !== '');
            if ($replacedLocalImage) {
                $oldPath = __DIR__ . '/uploads/' . basename((string) $record['ImageURL']);
                if (is_file($oldPath)) {
                    unlink($oldPath);
                }
            }

            header('Location: index.php');
            exit;

        } catch (PDOException $e) {
            if ($imagePath !== null && is_file($imagePath)) {
                unlink($imagePath);
            }

            error_log($e->getMessage());
            $errors[] = 'The course could not be saved. Please try again.';
        }
    }
}

$currentImage = (string) ($record['ImageURL'] ?? '');
$currentImageSrc = '';
if ($currentImage !== '') {
    if (preg_match('/^https?:\/\//i', $currentImage)) {
        $currentImageSrc = $currentImage;
    } else {
        $currentImageSrc = 'uploads/' . rawurlencode(basename($currentImage));
    }
}

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Course | EduSphere</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

    <main class="form-page">
        <h1>Edit Course</h1>

        <?php if ($errors): ?>
            <ul class="errors">
                <?php foreach ($errors as $error): ?>
                    <li><?= htmlspecialchars($error) ?></li>
                <?php endforeach; ?>
            </ul>
        <?php endif; ?>

        <form method="post" enctype="multipart/form-data" class="course-form">

            <label for="courseName">Course Name</label>
            <input
                type="text"
                id="courseName"
                name="courseName"
                value="<?= htmlspecialchars($courseName) ?>"
                required
            >

            <label for="description">Description</label>
            <textarea
                id="description"
                name="description"
                required
            ><?= htmlspecialchars($description) ?></textarea>

            <label for="level">Level</label>
            <select id="level" name="level" required>
                <option value="">Select Level</option>

                <?php foreach (['Beginner', 'Intermediate', 'Advanced'] as $option): ?>
                    <option
                        value="<?= htmlspecialchars($option) ?>"
                        <?= $level === $option ? 'selected' : '' ?>
                    >
                        <?= htmlspecialchars($option) ?>
                    </option>
                <?php endforeach; ?>

            </select>

            <label for="duration">Duration (Weeks)</label>
            <input
                type="number"
                id="duration"
                name="duration"
                value="<?= htmlspecialchars($duration) ?>"
                min="1"
                required
            >

            <label for="imageURL">Image URL (optional, used if no new file is uploaded)</label>
            <input
                type="url"
                id="imageURL"
                name="imageURL"
                value="<?= htmlspecialchars($imageURL) ?>"
                placeholder="https://example.com/image.jpg"
            >

            <label for="imageAlt">Image Description</label>
            <input
                type="text"
                id="imageAlt"
                name="imageAlt"
                value="<?= htmlspecialchars($imageAlt) ?>"
            >

            <label for="courseURL">Course URL</label>
            <input
                type="url"
                id="courseURL"
                name="courseURL"
                value="<?= htmlspecialchars($courseURL) ?>"
                placeholder="https://example.com/course"
            >

            <?php if ($currentImageSrc !== ''): ?>
                <p>Current Image:</p>
                <img
                    src="<?= htmlspecialchars($currentImageSrc) ?>"
                    alt="<?= htmlspecialchars($imageAlt !== '' ? $imageAlt : $courseName) ?>"
                    width="220"
                    class="current-image-preview"
                >
            <?php endif; ?>

            <label for="file">
                Replace Image (JPG, PNG or WEBP, maximum 2 MB)
            </label>

            <input
                type="file"
                id="file"
                name="file"
                accept="image/jpeg,image/png,image/webp"
            >

            <div class="form-actions">
                <button type="submit">Save Changes</button>
                <a href="index.php" class="cancel-link">Cancel</a>
            </div>

        </form>
    </main>

</body>
</html>
