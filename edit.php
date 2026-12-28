<?php
require __DIR__ . '/connect.php';
require __DIR__ . '/functions.php';

$id = filter_var($_GET['id'] ?? '', FILTER_VALIDATE_INT);
if ($id === false || $id < 1) {
    header('Location: index.php');
    exit;
}

$stmt = $pdo->prepare(
    'SELECT resource_id, course_id, resource_title, resource_type, resource_url
     FROM resources WHERE resource_id = :id'
);
$stmt->execute(['id' => $id]);
$resource = $stmt->fetch();

if (!$resource) {
    exit('Record not found.');
}

$errors = [];
$resourceTitle = $resource['resource_title'];
$resourceType = $resource['resource_type'];
$resourceUrl = $resource['resource_url'];
$courseId = (int) $resource['course_id'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $resourceTitle = trim($_POST['resource_title'] ?? '');
    $resourceType = trim($_POST['resource_type'] ?? '');
    $resourceUrl = trim($_POST['resource_url'] ?? '');
    $courseId = filter_var($_POST['course_id'] ?? '', FILTER_VALIDATE_INT);

    if ($resourceTitle === '' || mb_strlen($resourceTitle) > 120) {
        $errors[] = 'Title is required and must be 120 characters or fewer.';
    }
    if ($resourceType === '' || mb_strlen($resourceType) > 50) {
        $errors[] = 'Type is required and must be 50 characters or fewer.';
    }
    if ($resourceUrl === '' || mb_strlen($resourceUrl) > 255) {
        $errors[] = 'URL is required and must be 255 characters or fewer.';
    }

    if ($courseId === false || $courseId < 1) {
        $errors[] = 'Please choose a valid course.';
    } else {
        $check = $pdo->prepare('SELECT COUNT(*) FROM courses WHERE course_id = :id');
        $check->execute(['id' => $courseId]);
        if (!$check->fetchColumn()) {
            $errors[] = 'Please choose an existing course.';
        }
    }

    $maxSize = 2 * 1024 * 1024;
    $allowed = ['image/jpeg' => 'jpg', 'image/png' => 'png', 'image/webp' => 'webp'];
    $thumbnailFile = null;
    $uploadedPath = null;
    $mime = null;
    $file = $_FILES['file'] ?? null;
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
    if (!$errors && $mime !== null) {
        $thumbnailFile = bin2hex(random_bytes(16)) . '.' . $allowed[$mime];
        $uploadedPath = __DIR__ . '/uploads/' . $thumbnailFile;
        if (!move_uploaded_file($file['tmp_name'], $uploadedPath)) {
            $errors[] = 'The image could not be saved.';
            $thumbnailFile = null;
            $uploadedPath = null;
        }
    }
    if (!$errors) {
        try {
            $stmt = $pdo->prepare(
                'UPDATE resources
                 SET course_id = :course_id, resource_title = :title, resource_type = :type, resource_url = :url,
                     thumbnail_file = COALESCE(:thumbnail, thumbnail_file)
                 WHERE resource_id = :id'
            );
            $stmt->execute([
                'course_id' => $courseId,
                'title' => $resourceTitle,
                'type' => $resourceType,
                'url' => $resourceUrl,
                'thumbnail' => $thumbnailFile,
                'id' => $id,
            ]);
            if ($thumbnailFile !== null && !empty($resource['thumbnail_file'])) {
                $oldPath = __DIR__ . '/uploads/' . basename($resource['thumbnail_file']);
                if (is_file($oldPath)) {
                    unlink($oldPath);
                }
            }
            header('Location: index.php');
            exit;
        } catch (PDOException $e) {
            if ($uploadedPath !== null && is_file($uploadedPath)) {
                unlink($uploadedPath);
            }
            error_log($e->getMessage());
            $errors[] = 'The record could not be saved. Please try again.';
        }
    }
}

$courses = $pdo->query('SELECT course_id, title FROM courses ORDER BY title')->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Resource - NextLevel Learning</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

    <header>
        <div class="brand">
            <h1>NextLevel Learning</h1>
            <p>5CS045 Full Stack Web Development</p>
        </div>
        <nav>
            <a href="index.php">Home</a>
            <a href="add.php">Add Resource</a>
        </nav>
    </header>

    <main class="form-page">
        <section>
            <h2>Edit Resource</h2>

            <?php if ($errors): ?>
                <ul class="errors">
                    <?php foreach ($errors as $error): ?>
                        <li><?= htmlspecialchars($error) ?></li>
                    <?php endforeach; ?>
                </ul>
            <?php endif; ?>

            <form method="post" enctype="multipart/form-data" class="crud-form">
                <label for="resource_title">Resource Title</label>
                <input type="text" id="resource_title" name="resource_title" value="<?= htmlspecialchars($resourceTitle) ?>">

                <label for="resource_type">Resource Type</label>
                <input type="text" id="resource_type" name="resource_type" value="<?= htmlspecialchars($resourceType) ?>">

                <label for="resource_url">Resource URL</label>
                <input type="url" id="resource_url" name="resource_url" value="<?= htmlspecialchars($resourceUrl) ?>">

                <label for="course_id">Course</label>
                <select id="course_id" name="course_id">
                    <option value="">-- Choose a course --</option>
                    <?php foreach ($courses as $c): ?>
                        <option value="<?= (int) $c['course_id'] ?>" <?= (int) $c['course_id'] === $courseId ? 'selected' : '' ?>>
                            <?= htmlspecialchars($c['title']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>

                <label for="file">Image (JPG, PNG or WEBP, maximum 2 MB)</label>
                <input type="file" id="file" name="file" accept="image/jpeg,image/png,image/webp">

                <div class="form-actions">
                    <button type="submit">Save changes</button>
                    <a href="index.php">Cancel</a>
                </div>
            </form>
        </section>
    </main>

    <footer>
        <p>&copy; 2026 NextLevel Learning | Made with Love ❤️ Kamal Yadav</p>
    </footer>

</body>
</html>