<?php
require_once __DIR__ . '/includes/auth.php';
require_once __DIR__ . '/../config/database.php';
$db = getDB();

$message = '';
$messageType = 'success';

if (isset($_GET['delete'])) {
    $id = intval($_GET['delete']);
    $stmt = $db->prepare('SELECT image FROM gallery WHERE id = ?');
    $stmt->execute([$id]);
    $item = $stmt->fetch();
    if ($item) {
        $db->prepare('DELETE FROM gallery WHERE id = ?')->execute([$id]);
        $path = __DIR__ . '/../uploads/gallery/' . basename($item['image']);
        if (is_file($path)) @unlink($path);
    }
    header('Location: gallery.php?msg=deleted');
    exit;
}

if (isset($_GET['toggle'])) {
    $id = intval($_GET['toggle']);
    $db->prepare('UPDATE gallery SET is_active = NOT is_active WHERE id = ?')->execute([$id]);
    header('Location: gallery.php?msg=toggled');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $editId = intval($_POST['edit_id'] ?? 0);
    $title = trim($_POST['title'] ?? '');
    $category = trim($_POST['category'] ?? 'spa');
    $displayOrder = intval($_POST['display_order'] ?? 0);
    $uploadError = '';
    $image = '';

    if ($editId) {
        $stmt = $db->prepare('SELECT * FROM gallery WHERE id = ?');
        $stmt->execute([$editId]);
        $existing = $stmt->fetch();
        if (!$existing) {
            $uploadError = 'Gallery image not found.';
        } else {
            $image = $existing['image'];
        }
    }

    if (!$title) {
        $uploadError = 'Please enter an image title.';
    } elseif (!$editId && (!isset($_FILES['image']) || $_FILES['image']['error'] === UPLOAD_ERR_NO_FILE)) {
        $uploadError = 'Please choose a gallery image.';
    } elseif (isset($_FILES['image']) && $_FILES['image']['error'] !== UPLOAD_ERR_NO_FILE && $_FILES['image']['error'] !== UPLOAD_ERR_OK) {
        $uploadError = 'Image upload failed (error code ' . $_FILES['image']['error'] . ').';
    } elseif (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
        $result = uploadFile($_FILES['image'], 'gallery');
        if ($result['success']) {
            $image = $result['filename'];
        } else {
            $uploadError = $result['message'];
        }
    }

    if ($uploadError) {
        $message = $uploadError;
        $messageType = 'error';
    } else {
        if ($editId) {
            $db->prepare('UPDATE gallery SET title = ?, image = ?, category = ?, display_order = ? WHERE id = ?')
               ->execute([$title, $image, $category ?: 'spa', $displayOrder, $editId]);
            if ($image !== $existing['image']) {
                $oldPath = __DIR__ . '/../uploads/gallery/' . basename($existing['image']);
                if (is_file($oldPath)) @unlink($oldPath);
            }
            header('Location: gallery.php?msg=updated');
        } else {
            $db->prepare('INSERT INTO gallery (title, image, category, display_order, is_active) VALUES (?, ?, ?, ?, 1)')
               ->execute([$title, $image, $category ?: 'spa', $displayOrder]);
            header('Location: gallery.php?msg=saved');
        }
        exit;
    }
}

if (isset($_GET['msg'])) {
    $message = $_GET['msg'] === 'deleted' ? 'Gallery image deleted successfully.' : ($_GET['msg'] === 'toggled' ? 'Gallery visibility updated.' : ($_GET['msg'] === 'updated' ? 'Gallery image updated successfully.' : 'Gallery image uploaded successfully.'));
}

$gallery = $db->query('SELECT * FROM gallery ORDER BY display_order ASC, created_at DESC')->fetchAll();
$editItem = null;
if (isset($_GET['edit'])) {
    $stmt = $db->prepare('SELECT * FROM gallery WHERE id = ?');
    $stmt->execute([intval($_GET['edit'])]);
    $editItem = $stmt->fetch() ?: null;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gallery - Apon Spa Admin</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link rel="stylesheet" href="assets/css/admin.css">
    <style>
        .gallery-admin-grid { display:grid; grid-template-columns:repeat(auto-fill,minmax(210px,1fr)); gap:18px; padding:25px; }
        .gallery-admin-card { overflow:hidden; border:1px solid #eee; border-radius:10px; background:#fff; box-shadow:var(--shadow); }
        .gallery-admin-card img { width:100%; height:150px; object-fit:cover; display:block; }
        .gallery-admin-info { padding:14px; }
        .gallery-admin-info h4 { color:var(--dark-bg); margin-bottom:5px; font-size:.9rem; }
        .gallery-admin-meta { color:#999; font-size:.75rem; margin-bottom:12px; }
        .gallery-admin-actions { display:flex; gap:7px; align-items:center; }
        .gallery-admin-actions .btn { padding:6px 10px; font-size:.72rem; }
    </style>
</head>
<body>
    <div class="admin-layout">
        <?php include 'includes/sidebar.php'; ?>
        <main class="main-content">
            <div class="topbar">
                <h2><i class="fas fa-images"></i> Gallery Management</h2>
            </div>

            <?php if ($message): ?>
                <div class="alert <?= $messageType === 'error' ? 'alert-error' : 'alert-success' ?>"><i class="fas <?= $messageType === 'error' ? 'fa-exclamation-circle' : 'fa-check-circle' ?>"></i> <?= htmlspecialchars($message) ?></div>
            <?php endif; ?>

            <div class="content-card">
                <div class="card-header"><h3><?= $editItem ? 'Edit Gallery Image' : 'Upload New Gallery Image' ?></h3></div>
                <form method="POST" enctype="multipart/form-data" class="admin-form">
                    <?php if ($editItem): ?><input type="hidden" name="edit_id" value="<?= (int) $editItem['id'] ?>"><?php endif; ?>
                    <div class="form-row">
                        <div class="form-group">
                            <label>Image Title *</label>
                            <input type="text" name="title" required value="<?= htmlspecialchars($editItem['title'] ?? '') ?>" placeholder="e.g. Relaxation Room">
                        </div>
                        <div class="form-group">
                            <label>Category</label>
                            <input type="text" name="category" value="<?= htmlspecialchars($editItem['category'] ?? 'spa') ?>" placeholder="e.g. interior, rooms">
                        </div>
                        <div class="form-group">
                            <label>Display Order</label>
                            <input type="number" name="display_order" value="<?= (int) ($editItem['display_order'] ?? 0) ?>" min="0">
                        </div>
                    </div>
                    <div class="form-group">
                        <label><?= $editItem ? 'Replace Image' : 'Gallery Image *' ?> <small>(JPG, PNG, GIF or WEBP; max 5MB)</small></label>
                        <input type="file" name="image" accept="image/jpeg,image/png,image/gif,image/webp" <?= $editItem ? '' : 'required' ?>>
                    </div>
                    <?php if ($editItem): ?>
                        <a href="gallery.php" class="btn btn-outline"><i class="fas fa-times"></i> Cancel</a>
                        <button type="submit" class="btn btn-gold"><i class="fas fa-save"></i> Update Gallery</button>
                    <?php else: ?>
                        <button type="submit" class="btn btn-gold"><i class="fas fa-upload"></i> Upload Image</button>
                    <?php endif; ?>
                </form>
            </div>

            <div class="content-card">
                <div class="card-header"><h3>All Gallery Images (<?= count($gallery) ?>)</h3></div>
                <?php if ($gallery): ?>
                    <div class="gallery-admin-grid">
                        <?php foreach ($gallery as $item): ?>
                            <?php $imagePath = __DIR__ . '/../uploads/gallery/' . $item['image']; ?>
                            <article class="gallery-admin-card">
                                <img src="../uploads/gallery/<?= htmlspecialchars($item['image']) ?>?v=<?= is_file($imagePath) ? filemtime($imagePath) : time() ?>" alt="<?= htmlspecialchars($item['title']) ?>">
                                <div class="gallery-admin-info">
                                    <h4><?= htmlspecialchars($item['title']) ?></h4>
                                    <div class="gallery-admin-meta"><?= htmlspecialchars($item['category'] ?: 'spa') ?> · Order <?= (int) $item['display_order'] ?></div>
                                    <div class="gallery-admin-actions">
                                        <a href="?toggle=<?= (int) $item['id'] ?>" class="toggle-btn <?= $item['is_active'] ? 'active' : '' ?>"><?= $item['is_active'] ? 'VISIBLE' : 'HIDDEN' ?></a>
                                        <a href="?edit=<?= (int) $item['id'] ?>" class="btn btn-outline" title="Edit image"><i class="fas fa-edit"></i></a>
                                        <a href="?delete=<?= (int) $item['id'] ?>" class="btn btn-danger" onclick="return confirm('Delete this gallery image?')"><i class="fas fa-trash"></i></a>
                                    </div>
                                </div>
                            </article>
                        <?php endforeach; ?>
                    </div>
                <?php else: ?>
                    <p style="padding:25px;color:#999;">No gallery images uploaded yet.</p>
                <?php endif; ?>
            </div>
        </main>
    </div>
    <script src="assets/js/admin.js"></script>
</body>
</html>
