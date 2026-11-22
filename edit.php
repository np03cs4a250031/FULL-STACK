<?php
require __DIR__ . '/connect.php';

$id = filter_var($_GET['id'] ?? '', FILTER_VALIDATE_INT);
if ($id === false || $id < 1) {
    header('Location: index.php');
    exit;
}

$stmt = $pdo->prepare(
    'SELECT c_id, c_title, c_readMore, c_question, c_description,
            c_length, cat_id, res_id, c_image
     FROM workshop_3_Course
     WHERE c_id = :id'
);
$stmt->execute(['id' => $id]);
$record = $stmt->fetch();
if (!$record) {
    exit('Record not found.');
}

$categories = $pdo->query(
    'SELECT cat_id, cat_level FROM workshop_3_Category ORDER BY cat_id'
)->fetchAll();
$resources = $pdo->query(
    'SELECT res_id, img_alt FROM workshop_3_Resource ORDER BY res_id'
)->fetchAll();

// the form starts filled with the stored values
$title = $record['c_title'];
$question = $record['c_question'];
$description = $record['c_description'];
$length = $record['c_length'];
$readMore = $record['c_readMore'] ?? '';
$catId = $record['cat_id'];
$resId = $record['res_id'];

$errors = [];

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
            $stmt = $pdo->prepare(
                'UPDATE workshop_3_Course
                 SET c_title = :title,
                     c_readMore = :readMore,
                     c_question = :question,
                     c_description = :description,
                     c_length = :length,
                     cat_id = :cat,
                     res_id = :res,
                     c_image = COALESCE(:image, c_image)
                 WHERE c_id = :id'
            );
            $stmt->execute([
                'title' => $title,
                'readMore' => $readMore === '' ? null : $readMore,
                'question' => $question,
                'description' => $description,
                'length' => $lengthInt,
                'cat' => $catIdInt,
                'res' => $resIdInt,
                'image' => $imageFile, // NULL keeps the current image
                'id' => $id,
            ]);

            // the old file is only removed once the new one is saved
            if ($imageFile !== null && !empty($record['c_image'])) {
                $oldPath = __DIR__ . '/uploads/'
                    . basename($record['c_image']);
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
  <title>Edit course — StudyNest</title>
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
        <h2>Edit course</h2>

        <?php if ($errors): ?>
          <ul class="errors">
          <?php foreach ($errors as $error): ?>
            <li><?= htmlspecialchars($error) ?></li>
          <?php endforeach; ?>
          </ul>
        <?php endif; ?>

        <?php if (!empty($record['c_image'])): ?>
          <p>Current image:</p>
          <img src="uploads/<?= rawurlencode($record['c_image']) ?>"
               alt="<?= htmlspecialchars($record['c_title']) ?>" width="160">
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
            <label for="file">Replace image (JPG, PNG or WEBP, maximum 2 MB)</label>
            <input type="file" id="file" name="file"
                   accept="image/jpeg,image/png,image/webp">
          </p>

          <button type="submit" class="button">Save changes</button>
          <a href="index.php" class="resource-link">Cancel</a>
        </form>
      </section>
    </div>
  </main>

</body>
</html>
