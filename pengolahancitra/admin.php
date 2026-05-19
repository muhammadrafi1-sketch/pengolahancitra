<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Threshold - Admin</title>
    <link rel="stylesheet" href="style.css">
    <style>
        .admin-container { padding: 30px; }
        .admin-header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 30px; }
        .admin-header h2 { color: #333; }
        .nav-btn { background: #667eea; color: white; padding: 10px 20px; border-radius: 8px; text-decoration: none; }
        .threshold-table { width: 100%; border-collapse: collapse; background: white; border-radius: 10px; overflow: hidden; box-shadow: 0 2px 10px rgba(0,0,0,0.1); }
        .threshold-table th, .threshold-table td { padding: 15px; text-align: left; border-bottom: 1px solid #eee; }
        .threshold-table th { background: #11998e; color: white; }
        .threshold-table tr:hover { background: #f9f9f9; }
        .edit-form { background: #f5f5f5; padding: 20px; border-radius: 10px; margin-top: 20px; }
        .edit-form h3 { margin-bottom: 15px; color: #333; }
        .form-group { margin-bottom: 15px; }
        .form-group label { display: block; margin-bottom: 5px; color: #666; }
        .form-group input { width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 5px; }
        .form-actions { display: flex; gap: 10px; }
        .btn-save { background: #11998e; color: white; border: none; padding: 10px 25px; border-radius: 5px; cursor: pointer; }
        .btn-cancel { background: #666; color: white; border: none; padding: 10px 25px; border-radius: 5px; cursor: pointer; }
        .btn-delete { background: #e74c3c; color: white; border: none; padding: 8px 15px; border-radius: 5px; cursor: pointer; }
        .success-msg { background: #d4edda; color: #155724; padding: 15px; border-radius: 5px; margin-bottom: 20px; }
    </style>
</head>
<body>
    <div class="container">
        <div class="admin-header">
            <h2>⚙️ Kelola Threshold Warna</h2>
            <div>
                <a href="index.php" class="nav-btn">🏠 Home</a>
                <a href="riwayat.php" class="nav-btn">📋 Riwayat</a>
            </div>
        </div>

        <?php
        require_once 'config.php';

        $message = '';

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            if (isset($_POST['update_threshold'])) {
                $stmt = $pdo->prepare("UPDATE threshold SET avg_r=?, avg_g=?, avg_b=?, avg_h=?, avg_s=?, avg_v=? WHERE id=?");
                $stmt->execute([
                    $_POST['avg_r'], $_POST['avg_g'], $_POST['avg_b'],
                    $_POST['avg_h'], $_POST['avg_s'], $_POST['avg_v'],
                    $_POST['id']
                ]);
                $message = 'Threshold berhasil diperbarui!';
            } elseif (isset($_POST['add_threshold'])) {
                $stmt = $pdo->prepare("INSERT INTO threshold (jenis_daun, avg_r, avg_g, avg_b, avg_h, avg_s, avg_v) VALUES (?, ?, ?, ?, ?, ?, ?)");
                $stmt->execute([
                    $_POST['jenis_daun'], $_POST['avg_r'], $_POST['avg_g'], $_POST['avg_b'],
                    $_POST['avg_h'], $_POST['avg_s'], $_POST['avg_v']
                ]);
                $message = 'Threshold baru berhasil ditambahkan!';
            }
        }

        if (isset($_GET['delete'])) {
            $stmt = $pdo->prepare("DELETE FROM threshold WHERE id = ?");
            $stmt->execute([$_GET['delete']]);
            header('Location: admin.php');
            exit;
        }

        $stmt = $pdo->query("SELECT * FROM threshold ORDER BY id");
        $thresholds = $stmt->fetchAll(PDO::FETCH_ASSOC);
        ?>

        <?php if ($message): ?>
            <div class="success-msg"><?= $message ?></div>
        <?php endif; ?>

        <table class="threshold-table">
            <thead>
                <tr>
                    <th>Jenis Daun</th>
                    <th>R</th>
                    <th>G</th>
                    <th>B</th>
                    <th>H</th>
                    <th>S</th>
                    <th>V</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($thresholds as $t): ?>
                <tr>
                    <td><strong><?= ucfirst($t['jenis_daun']) ?></strong></td>
                    <td><?= $t['avg_r'] ?></td>
                    <td><?= $t['avg_g'] ?></td>
                    <td><?= $t['avg_b'] ?></td>
                    <td><?= $t['avg_h'] ?></td>
                    <td><?= $t['avg_s'] ?></td>
                    <td><?= $t['avg_v'] ?></td>
                    <td>
                        <a href="?edit=<?= $t['id'] ?>">✏️ Edit</a> |
                        <a href="?delete=<?= $t['id'] ?>" onclick="return confirm('Hapus threshold ini?')">🗑️ Hapus</a>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>

        <?php
        $editData = null;
        if (isset($_GET['edit'])) {
            $stmt = $pdo->prepare("SELECT * FROM threshold WHERE id = ?");
            $stmt->execute([$_GET['edit']]);
            $editData = $stmt->fetch(PDO::FETCH_ASSOC);
        }
        ?>

        <?php if ($editData): ?>
        <div class="edit-form">
            <h3>✏️ Edit Threshold: <?= ucfirst($editData['jenis_daun']) ?></h3>
            <form method="POST">
                <input type="hidden" name="id" value="<?= $editData['id'] ?>">
                <div class="form-group">
                    <label>Avg Red (R):</label>
                    <input type="number" step="0.01" name="avg_r" value="<?= $editData['avg_r'] ?>" required>
                </div>
                <div class="form-group">
                    <label>Avg Green (G):</label>
                    <input type="number" step="0.01" name="avg_g" value="<?= $editData['avg_g'] ?>" required>
                </div>
                <div class="form-group">
                    <label>Avg Blue (B):</label>
                    <input type="number" step="0.01" name="avg_b" value="<?= $editData['avg_b'] ?>" required>
                </div>
                <div class="form-group">
                    <label>Avg Hue (H):</label>
                    <input type="number" step="0.01" name="avg_h" value="<?= $editData['avg_h'] ?>" required>
                </div>
                <div class="form-group">
                    <label>Avg Saturation (S):</label>
                    <input type="number" step="0.01" name="avg_s" value="<?= $editData['avg_s'] ?>" required>
                </div>
                <div class="form-group">
                    <label>Avg Value (V):</label>
                    <input type="number" step="0.01" name="avg_v" value="<?= $editData['avg_v'] ?>" required>
                </div>
                <div class="form-actions">
                    <button type="submit" name="update_threshold" class="btn-save">💾 Simpan</button>
                    <a href="admin.php" class="btn-cancel">Batal</a>
                </div>
            </form>
        </div>
        <?php else: ?>
        <div class="edit-form">
            <h3>➕ Tambah Threshold Baru</h3>
            <form method="POST">
                <div class="form-group">
                    <label>Jenis Daun:</label>
                    <input type="text" name="jenis_daun" placeholder="misal: bayam" required>
                </div>
                <div class="form-group">
                    <label>Avg Red (R):</label>
                    <input type="number" step="0.01" name="avg_r" required>
                </div>
                <div class="form-group">
                    <label>Avg Green (G):</label>
                    <input type="number" step="0.01" name="avg_g" required>
                </div>
                <div class="form-group">
                    <label>Avg Blue (B):</label>
                    <input type="number" step="0.01" name="avg_b" required>
                </div>
                <div class="form-group">
                    <label>Avg Hue (H):</label>
                    <input type="number" step="0.01" name="avg_h" required>
                </div>
                <div class="form-group">
                    <label>Avg Saturation (S):</label>
                    <input type="number" step="0.01" name="avg_s" required>
                </div>
                <div class="form-group">
                    <label>Avg Value (V):</label>
                    <input type="number" step="0.01" name="avg_v" required>
                </div>
                <div class="form-actions">
                    <button type="submit" name="add_threshold" class="btn-save">➕ Tambah</button>
                </div>
            </form>
        </div>
        <?php endif; ?>
    </div>
</body>
</html>