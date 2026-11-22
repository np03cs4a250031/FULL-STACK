<?php
require __DIR__ . '/connect.php';

$id = filter_var($_GET['id'] ?? '', FILTER_VALIDATE_INT);
if ($id === false || $id < 1) {
    header('Location: index.php');
    exit;
}

$stmt = $pdo->prepare(
    'SELECT c_id, c_title, c_image FROM workshop_3_Course WHERE c_id = :id'
);
$stmt->execute(['id' => $id]);
$record = $stmt->fetch();
if (!$record) {
    exit('Record not found.');
}

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        $del = $pdo->prepare('DELETE FROM workshop_3_Course WHERE c_id = :id');
        $del->execute(['id' => $id]);

        // the row is gone, so its image file can go too
        if (!empty($record['c_image'])) {
            $path = __DIR__ . '/uploads/'
                . basename($record['c_image']);
            if (is_file($path)) {
                unlink($path);
            }
        }

        header('Location: index.php');
        exit;
    } catch (PDOException $e) {
        error_log($e->getMessage());
        $error = 'This record could not be deleted. A student may be enrolled on it.';
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Delete course — StudyNest</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>

  <header class="site-header">
    <nav>
      <a href="index.php" class="logo">Study<span>Nest</span></a>
      <ul class="nav-links">
        <li><a href="index.php">Courses</a></li>
        <li><a href="add.php">Add course</a></li>
      </ul>
    </nav>
  </header>

  <main>
    <div class="content">
      <section class="courses-section">
        <h2>Delete course</h2>

        <?php if ($error): ?>
          <p class="error"><?= htmlspecialchars($error) ?></p>
        <?php endif; ?>

        <p>Are you sure you want to delete
           <strong><?= htmlspecialchars($record['c_title']) ?></strong>?</p>

        <form method="post">
          <button type="submit" class="button">Yes, delete</button>
          <a href="index.php" class="resource-link">Cancel</a>
        </form>
      </section>
    </div>
  </main>

</body>
</html>
