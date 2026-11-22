<?php
require __DIR__ . '/connect.php';

// the related tables fill the two selects, so only real ids can be chosen
$categories = $pdo->query(
    'SELECT cat_id, cat_level FROM workshop_3_Category ORDER BY cat_id'
)->fetchAll();
$resources = $pdo->query(
    'SELECT res_id, img_alt FROM workshop_3_Resource ORDER BY res_id'
)->fetchAll();

$errors = [];
$title = '';
$question = '';
$description = '';
$length = '';
$readMore = '';
$catId = '';
$resId = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = trim($_POST['title'] ?? '');
    $question = trim($_POST['question'] ?? '');
    $description = trim($_POST['description'] ?? '');
    $length = trim($_POST['length'] ?? '');
    $readMore = trim($_POST['readMore'] ?? '');
    $catId = trim($_POST['cat_id'] ?? '');
    $resId = trim($_POST['res_id'] ?? '');

    if ($title === '' || mb_strlen($title) > 100) {
        $errors[] = 'Title is required and must fit the title column (100 characters).';
    }
    if ($question === '' || mb_strlen($question) > 255) {
        $errors[] = 'Question is required and must be 255 characters or fewer.';
    }
    if ($description === '') {
        $errors[] = 'Description is required.';
    }
    if (mb_strlen($readMore) > 255) {
        $errors[] = 'Read more link must be 255 characters or fewer.';
    }

    $lengthInt = filter_var($length, FILTER_VALIDATE_INT);
    if ($lengthInt === false || $lengthInt < 1) {
        $errors[] = 'Length must be a whole number of weeks, 1 or more.';
    }

    // the chosen ids must exist in the related tables
    $validCats = array_column($categories, 'cat_id');
    $validRes = array_column($resources, 'res_id');
    $catIdInt = filter_var($catId, FILTER_VALIDATE_INT);
    $resIdInt = filter_var($resId, FILTER_VALIDATE_INT);
    if ($catIdInt === false || !in_array($catIdInt, $validCats)) {
        $errors[] = 'Choose a level from the list.';
    }
    if ($resIdInt === false || !in_array($resIdInt, $validRes)) {
        $errors[] = 'Choose an icon from the list.';
    }

    $maxSize = 2 * 1024 * 1024; // 2 MB
    $allowed = [
        'image/jpeg' => 'jpg',
        'image/png' => 'png',
        'image/webp' => 'webp',
    ];

    $imageFile = null;
    $imagePath = null;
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
        $imageFile = bin2hex(random_bytes(16)) . '.' . $allowed[$mime];
        $imagePath = __DIR__ . '/uploads/' . $imageFile;
        if (!move_uploaded_file($file['tmp_name'], $imagePath)) {
            $errors[] = 'The image could not be saved.';
            $imageFile = null;
            $imagePath = null;
        }
    }

    if (!$errors) {
        try {
            // c_id has no AUTO_INCREMENT, so the next id is worked out here
            $nextId = (int) $pdo->query(
                'SELECT COALESCE(MAX(c_id), 0) + 1 FROM workshop_3_Course'
            )->fetchColumn();

            $stmt = $pdo->prepare(
                'INSERT INTO workshop_3_Course
                   (c_id, c_title, c_readMore, c_question, c_description,
                    c_length, cat_id, res_id, c_image)
                 VALUES
                   (:id, :title, :readMore, :question, :description,
                    :length, :cat, :res, :image)'
            );
            $stmt->execute([
                'id' => $nextId,
                'title' => $title,
                'readMore' => $readMore === '' ? null : $readMore,
                'question' => $question,
                'description' => $description,
                'length' => $lengthInt,
                'cat' => $catIdInt,
                'res' => $resIdInt,
                'image' => $imageFile, // NULL when no file was chosen
            ]);
            header('Location: index.php');
            exit;
        } catch (PDOException $e) {
            if ($imagePath !== null && is_file($imagePath)) {
                unlink($imagePath);
            }
            error_log($e->getMessage());
            $errors[] = 'The record could not be saved. Please try again.';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Add course — StudyNest</title>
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
        <h2>Add course</h2>

        <?php if ($errors): ?>
          <ul class="errors">
          <?php foreach ($errors as $error): ?>
            <li><?= htmlspecialchars($error) ?></li>
          <?php endforeach; ?>
          </ul>
        <?php endif; ?>

        <form method="post" enctype="multipart/form-data" class="record-form">
          <p>
            <label for="title">Title</label>
            <input type="text" id="title" name="title" maxlength="100"
                   value="<?= htmlspecialchars($title) ?>">
          </p>

          <p>
            <label for="question">Question</label>
            <input type="text" id="question" name="question" maxlength="255"
                   value="<?= htmlspecialchars($question) ?>">
          </p>

          <p>
            <label for="description">Description</label>
            <textarea id="description" name="description" rows="4"><?= htmlspecialchars($description) ?></textarea>
          </p>

          <p>
            <label for="length">Length in weeks</label>
            <input type="number" id="length" name="length" min="1"
                   value="<?= htmlspecialchars($length) ?>">
          </p>

          <p>
            <label for="cat_id">Level</label>
            <select id="cat_id" name="cat_id">
              <option value="">Choose a level</option>
              <?php foreach ($categories as $category): ?>
                <option value="<?= (int) $category['cat_id'] ?>"
                  <?= (string) $catId === (string) $category['cat_id'] ? 'selected' : '' ?>>
                  <?= htmlspecialchars($category['cat_level']) ?>
                </option>
              <?php endforeach; ?>
            </select>
          </p>

          <p>
            <label for="res_id">Icon</label>
            <select id="res_id" name="res_id">
              <option value="">Choose an icon</option>
              <?php foreach ($resources as $resource): ?>
                <option value="<?= (int) $resource['res_id'] ?>"
                  <?= (string) $resId === (string) $resource['res_id'] ? 'selected' : '' ?>>
                  <?= htmlspecialchars($resource['img_alt']) ?>
                </option>
              <?php endforeach; ?>
            </select>
          </p>

          <p>
            <label for="readMore">Read more link (optional)</label>
            <input type="text" id="readMore" name="readMore" maxlength="255"
                   value="<?= htmlspecialchars($readMore) ?>">
          </p>

          <p>
            <label for="file">Image (JPG, PNG or WEBP, maximum 2 MB)</label>
            <input type="file" id="file" name="file"
                   accept="image/jpeg,image/png,image/webp">
          </p>

          <button type="submit" class="button">Add</button>
          <a href="index.php" class="resource-link">Cancel</a>
        </form>
      </section>
    </div>
  </main>

</body>
</html>
