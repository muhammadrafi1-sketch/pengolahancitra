<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Riwayat Analisis - Daun Identifikasi</title>
    <link rel="stylesheet" href="style.css">
    <style>
        .riwayat-container { padding: 30px; }
        .riwayat-header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 30px; }
        .riwayat-header h2 { color: #333; }
        .nav-btn { background: #667eea; color: white; padding: 10px 20px; border-radius: 8px; text-decoration: none; }
        .riwayat-table { width: 100%; border-collapse: collapse; background: white; border-radius: 10px; overflow: hidden; box-shadow: 0 2px 10px rgba(0,0,0,0.1); }
        .riwayat-table th, .riwayat-table td { padding: 12px; text-align: left; border-bottom: 1px solid #eee; font-size: 0.9rem; }
        .riwayat-table th { background: #11998e; color: white; }
        .riwayat-table tr:hover { background: #f9f9f9; }
        .result-badge { padding: 5px 12px; border-radius: 20px; font-weight: bold; font-size: 0.85rem; }
        .result-katuk { background: #2d5016; color: white; }
        .result-kelor { background: #56ab2f; color: white; }
        .empty-state { text-align: center; padding: 50px; color: #999; }
        .delete-btn { background: #e74c3c; color: white; border: none; padding: 8px 15px; border-radius: 5px; cursor: pointer; }
        .pagination { display: flex; justify-content: center; gap: 10px; margin-top: 20px; }
        .pagination a { padding: 8px 15px; background: #eee; border-radius: 5px; text-decoration: none; color: #333; }
        .pagination a.active { background: #11998e; color: white; }
    </style>
</head>
<body>
    <div class="container">
        <div class="riwayat-header">
            <h2>📋 Riwayat Analisis Daun</h2>
            <div>
                <a href="index.php" class="nav-btn">🏠 Home</a>
                <a href="admin.php" class="nav-btn">⚙️ Admin</a>
            </div>
        </div>

        <?php
        require_once 'config.php';

        if (isset($_GET['delete'])) {
            $stmt = $pdo->prepare("DELETE FROM riwayat WHERE id = ?");
            $stmt->execute([$_GET['delete']]);
            header('Location: riwayat.php');
            exit;
        }

        if (isset($_GET['clear'])) {
            $pdo->query("DELETE FROM riwayat");
            header('Location: riwayat.php');
            exit;
        }

        $page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
        $limit = 10;
        $offset = ($page - 1) * $limit;

        $totalStmt = $pdo->query("SELECT COUNT(*) as total FROM riwayat");
        $total = $totalStmt->fetch()['total'];
        $totalPages = ceil($total / $limit);

        $stmt = $pdo->query("SELECT * FROM riwayat ORDER BY created_at DESC LIMIT $limit OFFSET $offset");
        $riwayat = $stmt->fetchAll(PDO::FETCH_ASSOC);
        ?>

        <?php if ($total > 0): ?>
        <table class="riwayat-table">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Tanggal</th>
                    <th>Gambar</th>
                    <th>RGB</th>
                    <th>HSV</th>
                    <th>Hasil</th>
                    <th>Keyakinan</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($riwayat as $i => $r): ?>
                <tr>
                    <td><?= $offset + $i + 1 ?></td>
                    <td><?= date('d/m/Y H:i', strtotime($r['created_at'])) ?></td>
                    <td>
                        <?php if (file_exists($r['filename'])): ?>
                        <a href="<?= $r['filename'] ?>" target="_blank">
                            <img src="<?= $r['filename'] ?>" width="50" style="border-radius:5px;">
                        </a>
                        <?php else: ?>
                        <span style="color:#999;">-</span>
                        <?php endif; ?>
                    </td>
                    <td>R:<?= $r['avg_r'] ?><br>G:<?= $r['avg_g'] ?><br>B:<?= $r['avg_b'] ?></td>
                    <td>H:<?= $r['avg_h'] ?><br>S:<?= $r['avg_s'] ?><br>V:<?= $r['avg_v'] ?></td>
                    <td>
                        <span class="result-badge <?= strtolower($r['hasil']) ?>">
                            <?= $r['hasil'] ?>
                        </span>
                    </td>
                    <td><?= $r['confidence'] ?>%</td>
                    <td>
                        <a href="?delete=<?= $r['id'] ?>" onclick="return confirm('Hapus?')" class="delete-btn">🗑️</a>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>

        <?php if ($totalPages > 1): ?>
        <div class="pagination">
            <?php for ($p = 1; $p <= $totalPages; $p++): ?>
                <a href="?page=<?= $p ?>" class="<?= $p == $page ? 'active' : '' ?>"><?= $p ?></a>
            <?php endfor; ?>
        </div>
        <?php endif; ?>

        <div style="margin-top: 20px; text-align: right;">
            <a href="?clear=1" onclick="return confirm('Hapus semua riwayat?')" class="nav-btn" style="background:#e74c3c;">🗑️ Hapus Semua</a>
        </div>

        <?php else: ?>
        <div class="empty-state">
            <p style="font-size:3rem;">📭</p>
            <p>Belum ada riwayat analisis</p>
            <a href="index.php" class="nav-btn" style="display:inline-block; margin-top:20px;">Mulai Analisis</a>
        </div>
        <?php endif; ?>
    </div>
</body>
</html>