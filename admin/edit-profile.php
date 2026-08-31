<?php
require_once __DIR__ . '/includes/auth.php';
require_once __DIR__ . '/../config/database.php';
$db = getDB();

$id = intval($_GET['id'] ?? 0);
$stmt = $db->prepare("SELECT * FROM profiles WHERE id = ?");
$stmt->execute([$id]);
$profile = $stmt->fetch();

if (!$profile) {
    header('Location: collections.php');
    exit;
}

$allServices = $db->query("SELECT id, title_en FROM services ORDER BY title_en ASC")->fetchAll();
$currentServices = explode(',', $profile['services']);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $age = intval($_POST['age'] ?? 0);
    $height = trim($_POST['height'] ?? '');
    $category = trim($_POST['category'] ?? '');
    $description = trim($_POST['description'] ?? '');
    $servicesList = implode(',', $_POST['services'] ?? []);
    $is_available = isset($_POST['is_available']) ? 1 : 0;
    $booking_open = isset($_POST['booking_open']) ? 1 : 0;
    $is_visible = isset($_POST['is_visible']) ? 1 : 0;
    $is_vip = isset($_POST['is_vip']) ? 1 : 0;
    $is_new = isset($_POST['is_new']) ? 1 : 0;
    $display_order = intval($_POST['display_order'] ?? 0);

    $photo = $profile['photo'];
    $uploadError = '';
    if (isset($_FILES['photo']) && $_FILES['photo']['error'] === UPLOAD_ERR_OK) {
        $result = uploadFile($_FILES['photo'], 'profiles');
        if ($result['success']) {
            $photo = $result['filename'];
        } else {
            $uploadError = $result['message'];
        }
    } elseif (isset($_FILES['photo']) && $_FILES['photo']['error'] !== UPLOAD_ERR_NO_FILE) {
        $uploadError = 'Image upload failed (error code ' . $_FILES['photo']['error'] . ').';
    }

    if ($uploadError) {
        header('Location: edit-profile.php?id=' . $id . '&error=' . urlencode($uploadError));
        exit;
    }
    
    $sql = "UPDATE profiles SET name=?, age=?, height=?, category=?, description=?, photo=?, services=?, is_available=?, booking_open=?, is_visible=?, is_vip=?, is_new=?, display_order=? WHERE id=?";
    $db->prepare($sql)->execute([$name, $age, $height, $category, $description, $photo, $servicesList, $is_available, $booking_open, $is_visible, $is_vip, $is_new, $display_order, $id]);

    if ($photo !== $profile['photo'] && $profile['photo']) {
        $oldPath = __DIR__ . '/../uploads/profiles/' . basename($profile['photo']);
        if (is_file($oldPath)) @unlink($oldPath);
    }
    
    header('Location: collections.php?msg=updated');
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Profile - Apon Spa Admin</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link rel="stylesheet" href="assets/css/admin.css">
</head>
<body>
    <div class="admin-layout">
        <?php include 'includes/sidebar.php'; ?>
        <main class="main-content">
            <div class="topbar">
                <h2><a href="collections.php" style="color:inherit; text-decoration:none;"><i class="fas fa-arrow-left"></i></a> Edit Profile - <?= htmlspecialchars($profile['name']) ?></h2>
            </div>
            <?php if (isset($_GET['error'])): ?>
                <div class="alert alert-error"><i class="fas fa-exclamation-circle"></i> <?= htmlspecialchars(urldecode($_GET['error'])) ?></div>
            <?php endif; ?>

            <div class="edit-profile-layout">
                <form method="POST" enctype="multipart/form-data" class="edit-profile-form">
                <div class="edit-photo-col">
                    <?php if ($profile['photo']): ?>
                        <img src="../uploads/profiles/<?= $profile['photo'] ?>" alt="" id="photoPreview" class="edit-photo-img">
                    <?php else: ?>
                        <div class="photo-placeholder" id="photoPreview"><i class="fas fa-user"></i></div>
                    <?php endif; ?>
                    <label class="btn btn-gold btn-sm" style="margin-top:15px; cursor:pointer; width:100%; justify-content:center;">
                        <i class="fas fa-camera"></i> Change Photo
                        <input type="file" name="photo" accept="image/*" style="display:none" onchange="previewPhoto(this)">
                    </label>
                </div>

                <div class="edit-form-col">
                    <div class="form-row-3">
                        <div class="form-group">
                            <label>Profile Name</label>
                            <input type="text" name="name" required value="<?= htmlspecialchars($profile['name']) ?>">
                        </div>
                        <div class="form-group">
                            <label>Age</label>
                            <input type="number" name="age" value="<?= $profile['age'] ?>">
                        </div>
                        <div class="form-group">
                            <label>Height</label>
                            <input type="text" name="height" value="<?= htmlspecialchars($profile['height']) ?>">
                        </div>
                        <div class="form-group">
                            <label>Category</label>
                            <select name="category">
                                <option value="Wellness Specialist" <?= $profile['category'] === 'Wellness Specialist' ? 'selected' : '' ?>>Wellness Specialist</option>
                                <option value="Therapy Expert" <?= $profile['category'] === 'Therapy Expert' ? 'selected' : '' ?>>Therapy Expert</option>
                                <option value="Massage Therapist" <?= $profile['category'] === 'Massage Therapist' ? 'selected' : '' ?>>Massage Therapist</option>
                                <option value="Aromatherapist" <?= $profile['category'] === 'Aromatherapist' ? 'selected' : '' ?>>Aromatherapist</option>
                            </select>
                        </div>
                    </div>
                    <div class="form-group">
                        <label>Description</label>
                        <textarea name="description" rows="3"><?= htmlspecialchars($profile['description']) ?></textarea>
                    </div>
                    <div class="form-group">
                        <label>Services</label>
                        <div class="service-tags-select">
                            <?php foreach ($allServices as $s): ?>
                                <label class="service-tag <?= in_array($s['title_en'], $currentServices) ? 'selected' : '' ?>">
                                    <input type="checkbox" name="services[]" value="<?= $s['title_en'] ?>" <?= in_array($s['title_en'], $currentServices) ? 'checked' : '' ?>>
                                    <?= $s['title_en'] ?> <i class="fas fa-times"></i>
                                </label>
                            <?php endforeach; ?>
                        </div>
                    </div>
                </div>

                <div class="edit-toggles-col">
                    <div class="toggle-row">
                        <span class="toggle-label-text">Available</span>
                        <label class="toggle-switch">
                            <input type="checkbox" name="is_available" <?= $profile['is_available'] ? 'checked' : '' ?>>
                            <span class="slider"></span>
                        </label>
                        <span class="toggle-status <?= $profile['is_available'] ? 'on' : 'off' ?>"><?= $profile['is_available'] ? 'ON' : 'OFF' ?></span>
                    </div>
                    <div class="toggle-row">
                        <span class="toggle-label-text">Booking</span>
                        <label class="toggle-switch">
                            <input type="checkbox" name="booking_open" <?= $profile['booking_open'] ? 'checked' : '' ?>>
                            <span class="slider"></span>
                        </label>
                        <span class="toggle-status <?= $profile['booking_open'] ? 'on' : 'off' ?>"><?= $profile['booking_open'] ? 'ON' : 'OFF' ?></span>
                    </div>
                    <div class="toggle-row highlight">
                        <span class="toggle-label-text">Hide / Show</span>
                        <label class="toggle-switch">
                            <input type="checkbox" name="is_visible" <?= $profile['is_visible'] ? 'checked' : '' ?>>
                            <span class="slider"></span>
                        </label>
                        <span class="toggle-status <?= $profile['is_visible'] ? 'on' : 'off' ?>"><?= $profile['is_visible'] ? 'SHOW' : 'HIDE' ?></span>
                    </div>
                    <div class="toggle-row">
                        <span class="toggle-label-text">VIP / Featured</span>
                        <label class="toggle-switch">
                            <input type="checkbox" name="is_vip" <?= $profile['is_vip'] ? 'checked' : '' ?>>
                            <span class="slider"></span>
                        </label>
                        <span class="toggle-status <?= $profile['is_vip'] ? 'on' : 'off' ?>"><?= $profile['is_vip'] ? 'ON' : 'OFF' ?></span>
                    </div>
                    <div class="toggle-row">
                        <span class="toggle-label-text">New Badge</span>
                        <label class="toggle-switch">
                            <input type="checkbox" name="is_new" <?= $profile['is_new'] ? 'checked' : '' ?>>
                            <span class="slider"></span>
                        </label>
                        <span class="toggle-status <?= $profile['is_new'] ? 'on' : 'off' ?>"><?= $profile['is_new'] ? 'ON' : 'OFF' ?></span>
                    </div>
                    <div class="form-group" style="margin-top:15px;">
                        <label>Display Order</label>
                        <input type="number" name="display_order" value="<?= $profile['display_order'] ?>" style="width:80px;">
                    </div>
                    <button type="submit" class="btn btn-gold btn-block" style="margin-top:15px;"><i class="fas fa-save"></i> Update Profile</button>
                </div>
                </form>
            </div>
        </main>
    </div>
    <script src="assets/js/admin.js"></script>
    <script>
    function previewPhoto(input) {
        if (input.files && input.files[0]) {
            const reader = new FileReader();
            reader.onload = function(e) {
                const preview = document.getElementById('photoPreview');
                if (preview.tagName === 'IMG') {
                    preview.src = e.target.result;
                } else {
                    const img = document.createElement('img');
                    img.src = e.target.result;
                    img.id = 'photoPreview';
                    img.style.width = '100%';
                    img.style.height = '300px';
                    img.style.objectFit = 'cover';
                    img.style.borderRadius = '8px';
                    preview.parentNode.replaceChild(img, preview);
                }
            };
            reader.readAsDataURL(input.files[0]);
        }
    }
    </script>
</body>
</html>
