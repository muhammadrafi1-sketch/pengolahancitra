<?php
require_once 'config.php';

function rgbToHsv($r, $g, $b) {
    $r /= 255; $g /= 255; $b /= 255;
    $max = max($r, $g, $b);
    $min = min($r, $g, $b);
    $d = $max - $min;

    if ($d == 0) $h = 0;
    else if ($max == $r) $h = 60 * fmod((($g - $b) / $d), 6);
    else if ($max == $g) $h = 60 * (($b - $r) / $d + 2);
    else $h = 60 * (($r - $g) / $d + 4);

    if ($h < 0) $h += 360;

    $s = ($max == 0) ? 0 : $d / $max * 100;
    $v = $max * 100;

    return ['h' => $h, 's' => $s, 'v' => $v];
}

function extractColor($imagePath) {
    $ext = strtolower(pathinfo($imagePath, PATHINFO_EXTENSION));
    $img = null;

    if ($ext === 'jpg' || $ext === 'jpeg') $img = @imagecreatefromjpeg($imagePath);
    elseif ($ext === 'png') $img = @imagecreatefrompng($imagePath);
    elseif ($ext === 'gif') $img = @imagecreatefromgif($imagePath);
    elseif ($ext === 'webp') $img = @imagecreatefromwebp($imagePath);

    if (!$img) return null;

    if ($ext === 'png' || $ext === 'gif') {
        imagealphablending($img, true);
        imagesavealpha($img, true);
    }

    $width = imagesx($img);
    $height = imagesy($img);

    $totalR = $totalG = $totalB = 0;
    $count = 0;

    for ($y = 0; $y < $height; $y += max(1, floor($height / 50))) {
        for ($x = 0; $x < $width; $x += max(1, floor($width / 50))) {
            $rgb = imagecolorat($img, $x, $y);
            $r = ($rgb >> 16) & 0xFF;
            $g = ($rgb >> 8) & 0xFF;
            $b = $rgb & 0xFF;

            if (!($r > 230 && $g > 230 && $b > 230)) {
                $totalR += $r;
                $totalG += $g;
                $totalB += $b;
                $count++;
            }
        }
    }
    imagedestroy($img);

    if ($count == 0) return null;

    $avgR = $totalR / $count;
    $avgG = $totalG / $count;
    $avgB = $totalB / $count;

    $hsv = rgbToHsv($avgR, $avgG, $avgB);

    return [
        'r' => round($avgR, 2),
        'g' => round($avgG, 2),
        'b' => round($avgB, 2),
        'h' => round($hsv['h'], 2),
        's' => round($hsv['s'], 2),
        'v' => round($hsv['v'], 2)
    ];
}

function classify($color, $pdo) {
    $stmt = $pdo->query("SELECT * FROM threshold");
    $thresholds = $stmt->fetchAll(PDO::FETCH_ASSOC);

    $bestMatch = null;
    $bestDiff = PHP_FLOAT_MAX;

    foreach ($thresholds as $threshold) {
        $diffG = abs($color['g'] - $threshold['avg_g']);
        $diffV = abs($color['v'] - $threshold['avg_v']);

        $totalDiff = $diffG + $diffV;

        if ($totalDiff < $bestDiff) {
            $bestDiff = $totalDiff;
            $bestMatch = [
                'jenis' => $threshold['jenis_daun'],
                'diff' => $totalDiff
            ];
        }
    }

    $confidence = max(0, 100 - ($bestDiff / 2));

    return [
        'jenis' => ucfirst($bestMatch['jenis']),
        'confidence' => round($confidence, 1)
    ];
}

$response = ['success' => false, 'message' => '', 'data' => null];

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_FILES['image'])) {
    $file = $_FILES['image'];
    $maxSize = 5 * 1024 * 1024;

    if ($file['error'] === UPLOAD_ERR_OK) {
        if ($file['size'] > $maxSize) {
            $response['message'] = 'File terlalu besar. Maksimal 5MB';
        } else {
            $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
            $allowed = ['jpg', 'jpeg', 'png', 'gif', 'webp'];

            if (in_array($ext, $allowed)) {
            $filename = time() . '_' . basename($file['name']);
            $uploadPath = 'uploads/' . $filename;

            if (!is_dir('uploads')) mkdir('uploads');

            if (move_uploaded_file($file['tmp_name'], $uploadPath)) {
                $color = extractColor($uploadPath);

                if ($color) {
                    $result = classify($color, $pdo);

                    $stmt = $pdo->prepare("INSERT INTO riwayat (filename, avg_r, avg_g, avg_b, avg_h, avg_s, avg_v, hasil, confidence) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)");
                    $stmt->execute([
                        $filename, $color['r'], $color['g'], $color['b'],
                        $color['h'], $color['s'], $color['v'],
                        $result['jenis'], $result['confidence']
                    ]);

                    $response = [
                        'success' => true,
                        'color' => $color,
                        'result' => $result,
                        'image' => $uploadPath
                    ];
                } else {
                    $response['message'] = 'Gagal ekstrak warna dari gambar';
                }
            } else {
                $response['message'] = 'Gagal upload file';
            }
        } else {
            $response['message'] = 'Format harus JPG atau PNG';
        }
    } else {
        $response['message'] = 'Error upload: ' . $file['error'];
    }
}

header('Content-Type: application/json');
echo json_encode($response);
?>