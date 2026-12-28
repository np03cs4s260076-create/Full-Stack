<?php
require __DIR__ . '/connect.php';
require __DIR__ . '/functions.php';

$id = filter_var($_GET['id'] ?? '', FILTER_VALIDATE_INT);
if ($id === false || $id < 1) {
    header('Location: index.php');
    exit;
}

$stmt = $pdo->prepare(
    'SELECT resource_id, resource_title, thumbnail_file FROM resources WHERE resource_id = :id'
);
$stmt->execute(['id' => $id]);
$resource = $stmt->fetch();

if (!$resource) {
    exit('Record not found.');
}

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        $del = $pdo->prepare('DELETE FROM resources WHERE resource_id = :id');
        $del->execute(['id' => $id]);
        header('Location: index.php');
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
    <title>Delete Resource - NextLevel Learning</title>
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
            <h2>Delete Resource</h2>

            <?php if ($error): ?>
                <p class="errors"><?= htmlspecialchars($error) ?></p>
            <?php endif; ?>

            <p>Are you sure you want to delete <strong><?= htmlspecialchars($resource['resource_title']) ?></strong>?</p>

            <form method="post" class="form-actions">
                <button type="submit" class="btn-danger">Yes, delete</button>
                <a href="index.php">Cancel</a>
            </form>
        </section>
    </main>

    <footer>
        <p>&copy; 2026 NextLevel Learning | Made with Love ❤️ Kamal Yadav</p>
    </footer>

</body>
</html>