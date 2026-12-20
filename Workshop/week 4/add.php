
<?php

require __DIR__ . '/connect.php';
require __DIR__ . '/functions.php';

$errors = [];

$title = '';
$description = '';
$url = '';
$courseId = '';

// Check whether the form was submitted.
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    // Get values from the form.
    $title = trim($_POST['title'] ?? '');
    $description = trim($_POST['description'] ?? '');
    $url = trim($_POST['url'] ?? '');

    // Validate CourseID.
    $courseId = $_POST['course_id'] ?? '';

    if ($courseId === '') {
        $courseId = null;
    } else {
        $courseId = filter_var(
            $courseId,
            FILTER_VALIDATE_INT
        );
    }

    // Validate Title.
    if ($title === '' || mb_strlen($title) > 150) {
        $errors[] = 'Title is required and must be within 150 characters.';
    }

    // Validate URL.
    if (mb_strlen($url) > 500) {
        $errors[] = 'URL must be within 500 characters.';
    } elseif ($url !== '' && !filter_var($url, FILTER_VALIDATE_URL)) {
        $errors[] = 'Please enter a valid URL.';
    }

    // Validate CourseID if selected.
    if ($courseId !== null) {

        if ($courseId === false || $courseId < 1) {
            $errors[] = 'Please select a valid course.';
        } else {

            $check = $pdo->prepare(
                'SELECT COUNT(*) FROM Courses WHERE CourseID = :id'
            );

            $check->execute(['id' => $courseId]);

            if (!$check->fetchColumn()) {
                $errors[] = 'Selected course does not exist.';
            }
        }
    }


    // =====================================
    // STEP 2: SECURE IMAGE UPLOAD
    // =====================================

    $maxSize = 2 * 1024 * 1024; // 2 MB

    $allowed = [
        'image/jpeg' => 'jpg',
        'image/png' => 'png',
        'image/webp' => 'webp',
    ];

    $thumbnailFile = null;
    $uploadedPath = null;
    $mime = null;

    $file = $_FILES['file'] ?? null;


    // 1. Validate only. Nothing is saved yet.

    if ($file !== null && $file['error'] !== UPLOAD_ERR_NO_FILE) {

        if ($file['error'] !== UPLOAD_ERR_OK) {

            $errors[] = 'The upload failed. Please try again.';

        } elseif ($file['size'] > $maxSize) {

            $errors[] = 'File is too large (maximum 2 MB).';

        } else {

            $finfo = new finfo(FILEINFO_MIME_TYPE);

            $mime = $finfo->file($file['tmp_name']);

            if (!isset($allowed[$mime])) {

                $errors[] = 'Only JPG, PNG or WEBP images are allowed.';

                $mime = null;
            }
        }
    }


    // 2. Move the file only when every check has passed.

    if (!$errors && $mime !== null) {

        $thumbnailFile = bin2hex(random_bytes(16)) . '.' . $allowed[$mime];

        $uploadedPath = __DIR__ . '/uploads/' . $thumbnailFile;

        if (!move_uploaded_file($file['tmp_name'], $uploadedPath)) {

            $errors[] = 'The image could not be saved.';

            $thumbnailFile = null;
            $uploadedPath = null;
        }
    }


    // 3. Save to the database.

    if (!$errors) {

        try {

            $stmt = $pdo->prepare(
                'INSERT INTO Resources
                (Title, Description, URL, CourseID, ThumbnailFile)
                VALUES (:title, :description, :url, :course, :thumbnail)'
            );

            $stmt->execute([
                'title' => $title,
                'description' => $description === '' ? null : $description,
                'url' => $url === '' ? null : $url,
                'course' => $courseId,
                'thumbnail' => $thumbnailFile
            ]);

            header('Location: index.php#resources');
            exit;

        } catch (PDOException $e) {

            // Remove uploaded image if database saving fails.

            if ($uploadedPath !== null && is_file($uploadedPath)) {
                unlink($uploadedPath);
            }

            error_log($e->getMessage());

            $errors[] = 'The record could not be saved. Please try again.';
        }
    }
}


// Get courses for the dropdown.

$courses = $pdo->query(
    'SELECT CourseID, Title FROM Courses ORDER BY Title'
)->fetchAll();

?>


<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Add Resource | Learnix</title>

    <link rel="stylesheet" href="style.css">

</head>

<body>

<main class="container">

    <h1>Add New Resource</h1>

    <a href="index.php">Back to Home</a>


    <!-- Display errors -->

    <?php if ($errors): ?>

        <ul class="errors">

            <?php foreach ($errors as $error): ?>

                <li><?= htmlspecialchars($error) ?></li>

            <?php endforeach; ?>

        </ul>

    <?php endif; ?>


    <!-- Resource form -->

    <form method="POST" action="add.php" enctype="multipart/form-data">

        <label for="title">Resource Title</label>

        <input
            type="text"
            id="title"
            name="title"
            maxlength="150"
            required
            value="<?= htmlspecialchars($title) ?>"
        >


        <label for="description">Description</label>

        <textarea
            id="description"
            name="description"
        ><?= htmlspecialchars($description) ?></textarea>


        <label for="url">Resource URL</label>

        <input
            type="url"
            id="url"
            name="url"
            maxlength="500"
            value="<?= htmlspecialchars($url) ?>"
        >


        <label for="course_id">Select Course</label>

        <select id="course_id" name="course_id">

            <option value="">-- Choose a course --</option>

            <?php foreach ($courses as $course): ?>

                <option
                    value="<?= (int) $course['CourseID'] ?>"
                    <?= $courseId !== null &&
                        $courseId !== false &&
                        (int) $course['CourseID'] === (int) $courseId
                        ? 'selected' : '' ?>
                >

                    <?= htmlspecialchars($course['Title']) ?>

                </option>

            <?php endforeach; ?>

        </select>


        <!-- STEP 1: IMAGE UPLOAD INPUT -->

        <label for="file">
            Image (JPG, PNG or WEBP, maximum 2 MB)
        </label>

        <input
            type="file"
            id="file"
            name="file"
            accept="image/jpeg,image/png,image/webp"
        >


        <button type="submit">Add Resource</button>

    </form>

</main>

</body>

</html>
