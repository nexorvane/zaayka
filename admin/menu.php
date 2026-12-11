<?php
require_once __DIR__ . '/../includes/functions.php';
require_admin();
$pageTitle = 'Menu Items | Zaayka Admin';

$allowedTypes = ['image/jpeg' => true, 'image/png' => true, 'image/webp' => true];
$maxBytes = 2 * 1024 * 1024; // 2 MB

// Gets the picture from either a file upload or a link (URL).
// File upload is used first if both are given.
function read_photo_input($allowedTypes, $maxBytes) {
    $result = ['data' => null, 'mime' => null, 'error' => null];

    // 1. Picture uploaded from the PC
    if (isset($_FILES['photo']) && $_FILES['photo']['error'] !== UPLOAD_ERR_NO_FILE) {
        $file = $_FILES['photo'];
        if ($file['error'] !== UPLOAD_ERR_OK) {
            $result['error'] = 'The picture could not be uploaded. Please try a smaller file.';
            return $result;
        }
        if ($file['size'] > $maxBytes) {
            $result['error'] = 'The picture is too large. The maximum size is 2 MB.';
            return $result;
        }
        $mime = (new finfo(FILEINFO_MIME_TYPE))->file($file['tmp_name']);
        if (!isset($allowedTypes[$mime])) {
            $result['error'] = 'Only JPG, PNG or WEBP pictures are allowed.';
            return $result;
        }
        $result['data'] = file_get_contents($file['tmp_name']);
        $result['mime'] = $mime;
        return $result;
    }

    // 2. Picture link (URL): downloaded and saved in the database
    $link = trim($_POST['photo_link'] ?? '');
    if ($link === '') {
        return $result; // nothing given
    }
    if (!filter_var($link, FILTER_VALIDATE_URL) || !preg_match('#^https?://#i', $link)) {
        $result['error'] = 'Please enter a valid link that starts with http:// or https://';
        return $result;
    }

    $ch = curl_init($link);
    curl_setopt_array($ch, [
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_FOLLOWLOCATION => true,
        CURLOPT_MAXREDIRS      => 5,
        CURLOPT_TIMEOUT        => 30,
        CURLOPT_USERAGENT      => 'Zaayka/1.0',
        CURLOPT_SSL_VERIFYPEER => false, // fine for local XAMPP only
    ]);
    $body = curl_exec($ch);
    $code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    $type = explode(';', (string)curl_getinfo($ch, CURLINFO_CONTENT_TYPE))[0];
    curl_close($ch);

    if ($body === false || $code !== 200) {
        $result['error'] = 'Could not download the picture from that link. Check the link and try again.';
        return $result;
    }
    if (strlen($body) > $maxBytes) {
        $result['error'] = 'The picture at that link is too large (maximum 2 MB).';
        return $result;
    }
    if (!isset($allowedTypes[$type])) {
        $result['error'] = 'That link is not a direct JPG, PNG or WEBP picture. Use the image address (it usually ends with .jpg, .png or .webp), not a web page link.';
        return $result;
    }

    $result['data'] = $body;
    $result['mime'] = $type;
    return $result;
}

// Reads the dish fields from the submitted form
function read_dish_form() {
    return [
        'name'         => clean($_POST['name'] ?? '', 120),
        'description'  => clean($_POST['description'] ?? '', 500),
        'price'        => (float)($_POST['price'] ?? 0),
        'category_id'  => (int)($_POST['category_id'] ?? 0),
        'is_signature' => isset($_POST['is_signature']) ? 1 : 0,
    ];
}

// ---------- Handle form submissions ----------
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!csrf_valid()) {
        set_flash('error', 'Invalid request. Please try again.');
        redirect('admin/menu.php');
    }

    $action = $_POST['action'] ?? '';

    if ($action === 'add') {
        $d     = read_dish_form();
        $photo = read_photo_input($allowedTypes, $maxBytes);

        if ($d['name'] === '' || $d['price'] <= 0) {
            set_flash('error', 'Name and a price greater than zero are required.');
        } elseif ($photo['error']) {
            set_flash('error', $photo['error']);
        } else {
            try {
                $stmt = $pdo->prepare('INSERT INTO menu_items (category_id, name, description, price, photo, photo_type, is_available, is_signature) VALUES (?,?,?,?,?,?,1,?)');
                $stmt->execute([$d['category_id'], $d['name'], $d['description'], $d['price'], $photo['data'], $photo['mime'], $d['is_signature']]);
                set_flash('success', '"' . $d['name'] . '" added to the menu.');
            } catch (PDOException $ex) {
                set_flash('error', 'Could not add the item. Please check the category.');
            }
        }

    } elseif ($action === 'update') {
        $itemId = (int)($_POST['item_id'] ?? 0);
        $d      = read_dish_form();
        $photo  = read_photo_input($allowedTypes, $maxBytes);

        if ($d['name'] === '' || $d['price'] <= 0) {
            set_flash('error', 'Name and a price greater than zero are required.');
            redirect('admin/menu.php?edit=' . $itemId);
        } elseif ($photo['error']) {
            set_flash('error', $photo['error']);
            redirect('admin/menu.php?edit=' . $itemId);
        }

        try {
            if ($photo['data'] !== null) {
                $stmt = $pdo->prepare('UPDATE menu_items SET category_id = ?, name = ?, description = ?, price = ?, is_signature = ?, photo = ?, photo_type = ? WHERE id = ?');
                $stmt->execute([$d['category_id'], $d['name'], $d['description'], $d['price'], $d['is_signature'], $photo['data'], $photo['mime'], $itemId]);
            } else {
                $stmt = $pdo->prepare('UPDATE menu_items SET category_id = ?, name = ?, description = ?, price = ?, is_signature = ? WHERE id = ?');
                $stmt->execute([$d['category_id'], $d['name'], $d['description'], $d['price'], $d['is_signature'], $itemId]);
            }
            set_flash('success', '"' . $d['name'] . '" was updated.');
        } catch (PDOException $ex) {
            set_flash('error', 'Could not update the item. Please check the category.');
            redirect('admin/menu.php?edit=' . $itemId);
        }

    } elseif ($action === 'photo') {
        // Quick photo change from the table
        $itemId = (int)($_POST['item_id'] ?? 0);
        $photo  = read_photo_input($allowedTypes, $maxBytes);

        if ($photo['error']) {
            set_flash('error', $photo['error']);
        } elseif ($photo['data'] === null) {
            set_flash('error', 'Please choose a picture or paste a picture link.');
        } else {
            $pdo->prepare('UPDATE menu_items SET photo = ?, photo_type = ? WHERE id = ?')
                ->execute([$photo['data'], $photo['mime'], $itemId]);
            set_flash('success', 'Picture updated.');
        }

    } elseif ($action === 'toggle') {
        $pdo->prepare('UPDATE menu_items SET is_available = 1 - is_available WHERE id = ?')
            ->execute([(int)($_POST['item_id'] ?? 0)]);
        set_flash('success', 'Availability updated.');

    } elseif ($action === 'delete') {
        $pdo->prepare('DELETE FROM menu_items WHERE id = ?')->execute([(int)($_POST['item_id'] ?? 0)]);
        set_flash('success', 'Menu item deleted.');
    }

    redirect('admin/menu.php');
}

// ---------- Load data for the page ----------
$categories = $pdo->query('SELECT id, name FROM categories ORDER BY sort_order')->fetchAll();

// If ?edit=ID is in the address, load that dish into the edit form
$editItem = null;
$editId = (int)($_GET['edit'] ?? 0);
if ($editId > 0) {
    $stmt = $pdo->prepare('SELECT id, category_id, name, description, price, is_signature, (photo IS NOT NULL) AS has_photo FROM menu_items WHERE id = ?');
    $stmt->execute([$editId]);
    $editItem = $stmt->fetch() ?: null;
}

$items = $pdo->query('SELECT m.id, m.name, m.price, m.is_available, m.is_signature, (m.photo IS NOT NULL) AS has_photo, c.name AS category
                      FROM menu_items m JOIN categories c ON c.id = m.category_id
                      ORDER BY c.sort_order, m.name')->fetchAll();

include __DIR__ . '/../includes/admin_header.php';
?>
<h1>Menu Items</h1>

<div class="admin-section">
    <h2><?= $editItem ? 'Edit Dish' : 'Add a New Dish' ?></h2>
    <form method="post" enctype="multipart/form-data" class="form-card" style="max-width:100%">
        <?= csrf_field() ?>
        <input type="hidden" name="action" value="<?= $editItem ? 'update' : 'add' ?>">
        <?php if ($editItem): ?>
            <input type="hidden" name="item_id" value="<?= (int)$editItem['id'] ?>">
        <?php endif; ?>

        <div class="form-grid">
            <div>
                <label for="name">Dish Name</label>
                <input id="name" name="name" required value="<?= e($editItem['name'] ?? '') ?>">
            </div>
            <div>
                <label for="category_id">Category</label>
                <select id="category_id" name="category_id" required>
                    <?php foreach ($categories as $c): ?>
                        <option value="<?= (int)$c['id'] ?>" <?= ($editItem && (int)$editItem['category_id'] === (int)$c['id']) ? 'selected' : '' ?>>
                            <?= e($c['name']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div>
                <label for="price">Price (PKR)</label>
                <input id="price" type="number" min="1" step="1" name="price" required value="<?= e($editItem ? (float)$editItem['price'] : '') ?>">
            </div>
            <div>
                <label>Current Photo</label>
                <?php if ($editItem && $editItem['has_photo']): ?>
                    <img src="<?= e(url('image.php?item=' . (int)$editItem['id'])) ?>" alt="" style="width:120px;height:80px;object-fit:cover;border-radius:4px;margin-top:6px">
                <?php else: ?>
                    <p class="field-hint">No photo yet</p>
                <?php endif; ?>
            </div>

            <div class="full location-box">
                <h3 style="font-size:1.1rem;margin-bottom:12px">
                    <?= $editItem ? 'Change Photo (optional)' : 'Dish Photo' ?>
                </h3>
                <div class="form-grid">
                    <div>
                        <label for="photo">Option 1: Upload from your PC (JPG, PNG or WEBP, max 2 MB)</label>
                        <input id="photo" type="file" name="photo" accept="image/jpeg,image/png,image/webp">
                    </div>
                    <div>
                        <label for="photo_link">Option 2: Paste a picture link (direct image address)</label>
                        <input id="photo_link" type="url" name="photo_link" placeholder="https://example.com/karahi.jpg">
                        <p class="field-hint">Link ends with .jpg, .png or .webp. The picture is copied into the database.</p>
                    </div>
                </div>
            </div>

            <div class="full">
                <label for="description">Description</label>
                <textarea id="description" name="description"><?= e($editItem['description'] ?? '') ?></textarea>
            </div>
            <div class="full">
                <label>
                    <input type="checkbox" name="is_signature" style="width:auto" <?= ($editItem && $editItem['is_signature']) ? 'checked' : '' ?>>
                    Show as a signature dish on the homepage
                </label>
            </div>
        </div>

        <div class="form-actions">
            <button type="submit" class="btn"><?= $editItem ? 'Save Changes' : 'Add Dish' ?></button>
            <?php if ($editItem): ?>
                <a href="<?= url('admin/menu.php') ?>" class="btn btn-outline">Cancel</a>
            <?php endif; ?>
        </div>
    </form>
</div>

<div class="admin-section">
    <h2>All Dishes</h2>
    <div class="table-wrap">
        <table>
            <thead>
                <tr><th>Photo</th><th>Name</th><th>Category</th><th>Price</th><th>Status</th><th>Actions</th></tr>
            </thead>
            <tbody>
            <?php foreach ($items as $it): ?>
                <tr>
                    <td>
                        <?php if ($it['has_photo']): ?>
                            <img src="<?= e(url('image.php?item=' . (int)$it['id'])) ?>" alt="" style="width:70px;height:50px;object-fit:cover;border-radius:4px">
                        <?php else: ?>
                            <span class="muted">No photo</span>
                        <?php endif; ?>
                    </td>
                    <td><?= e($it['name']) ?><?= $it['is_signature'] ? ' <span class="muted">(signature)</span>' : '' ?></td>
                    <td><?= e($it['category']) ?></td>
                    <td><?= price($it['price']) ?></td>
                    <td><?= $it['is_available'] ? 'Available' : 'Unavailable' ?></td>
                    <td>
                        <div style="margin-bottom:8px">
                            <a href="<?= url('admin/menu.php?edit=' . (int)$it['id']) ?>" class="btn btn-small">Edit</a>
                        </div>
                        <form method="post" enctype="multipart/form-data" class="inline-form" style="margi~n-bottom:8px">
                            <?= csrf_field() ?>
                            <input type="hidden" name="action" value="photo">
                            <input type="hidden" name="item_id" value="<?= (int)$it['id'] ?>">
                            <input type="file" name="photo" accept="image/jpeg,image/png,image/webp" style="width:auto;font-size:.8rem">
                            <input type="url" name="photo_link" placeholder="or paste link" style="width:160px;font-size:.8rem">
                            <button type="submit" class="btn btn-small btn-outline">Save Photo</button>
                        </form>
                        <form method="post" class="inline-form">
                            <?= csrf_field() ?>
                            <input type="hidden" name="item_id" value="<?= (int)$it['id'] ?>">
                            <button name="action" value="toggle" class="btn btn-small btn-outline">
                                <?= $it['is_available'] ? 'Hide' : 'Show' ?>
                            </button>
                            <button name="action" value="delete" class="btn btn-small btn-danger" onclick="return confirm('Delete this dish?')">Delete</button>
                        </form>
                    </td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>
<?php include __DIR__ . '/../includes/admin_footer.php'; ?>