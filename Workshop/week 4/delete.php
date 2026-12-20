
<?php

require __DIR__ . '/connect.php';
require __DIR__ . '/functions.php';


// Get ResourceID from URL.

$id = filter_var(
    $_GET['id'] ?? '',
    FILTER_VALIDATE_INT
);


// Validate ID.

if ($id === false || $id < 1) {

    header('Location: index.php');
    exit;

}


// Find the resource that we want to delete.

$stmt = $pdo->prepare(
    'SELECT ResourceID, Title, ThumbnailFile
     FROM Resources
     WHERE ResourceID = :id'
);

$stmt->execute(['id' => $id]);

$resource = $stmt->fetch();


// Check whether the resource exists.

if (!$resource) {

    exit('Record not found.');

}


$error = '';


// Delete only when the form is submitted using POST.

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    try {

        // Delete the database record first.

        $del = $pdo->prepare(
            'DELETE FROM Resources
             WHERE ResourceID = :id'
        );

        $del->execute(['id' => $id]);


        // Delete the associated image from uploads folder.

        if (!empty($resource['ThumbnailFile'])) {

            $imagePath = __DIR__ . '/uploads/'
                . basename($resource['ThumbnailFile']);

            if (is_file($imagePath)) {

                if (!unlink($imagePath)) {

                    error_log(
                        'Could not delete image: ' . $imagePath
                    );

                }

            }

        }


        // Redirect after successful deletion.

        header('Location: index.php#resources');
        exit;


    } catch (PDOException $e) {

        error_log($e->getMessage());

        $error = 'This record could not be deleted. It may still be in use.';

    }

}

?>


<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Delete Resource | Learnix</title>

    <link rel="stylesheet" href="style.css">

</head>


<body>

<main class="container">

    <h1>Delete Resource</h1>


    <?php if ($error): ?>

        <p class="error">

            <?= htmlspecialchars($error) ?>

        </p>

    <?php endif; ?>


    <p>

        Are you sure you want to delete

        <strong>

            <?= htmlspecialchars($resource['Title']) ?>

        </strong>?

    </p>


    <form method="post">

        <button type="submit">Yes, delete</button>

        <a href="index.php#resources">Cancel</a>

    </form>


</main>

</body>

</html>
