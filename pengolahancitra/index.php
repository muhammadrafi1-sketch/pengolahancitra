<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Identifikasi Daun Katuk & Kelor</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <header>
            <h1>🍃 Identifikasi Daun Katuk & Kelor</h1>
            <p>Berdasarkan Ekstraksi Ciri Warna (RGB/HSV)</p>
        </header>

        <main>
            <div class="nav-links">
                <a href="admin.php">⚙️ Kelola Threshold</a>
                <a href="riwayat.php">📋 Riwayat</a>
            </div>

            <div class="upload-section">
                <div class="upload-box" id="uploadBox">
                    <div class="upload-icon">📁</div>
                    <p>Klik atau drag foto daun di sini</p>
                    <input type="file" id="fileInput" accept="image/jpeg,image/png,image/gif,image/webp">
                </div>
                <button id="analyzeBtn" disabled>🔍 Analisis Warna</button>
                <button id="resetBtn" onclick="location.reload()" style="display:none; background:#666;">🔄 Reset</button>
            </div>

            <div class="result-section" id="resultSection" style="display: none;">
                <div class="image-preview">
                    <img id="previewImg" src="" alt="Preview">
                </div>

                <div class="result-card">
                    <h2>Hasil Identifikasi</h2>
                    <div class="result-type" id="resultType">-</div>
                    <div class="confidence">
                        <span>Tingkat Kepercayaan:</span>
                        <strong id="confidenceValue">-</strong>
                    </div>
                </div>

                <div class="color-values">
                    <h3>Nilai Warna</h3>
                    <div class="color-grid">
                        <div class="color-item">
                            <span class="label">Red (R)</span>
                            <span class="value" id="valR">-</span>
                        </div>
                        <div class="color-item">
                            <span class="label">Green (G)</span>
                            <span class="value" id="valG">-</span>
                        </div>
                        <div class="color-item">
                            <span class="label">Blue (B)</span>
                            <span class="value" id="valB">-</span>
                        </div>
                        <div class="color-item">
                            <span class="label">Hue (H)</span>
                            <span class="value" id="valH">-</span>
                        </div>
                        <div class="color-item">
                            <span class="label">Saturation (S)</span>
                            <span class="value" id="valS">-</span>
                        </div>
                        <div class="color-item">
                            <span class="label">Value (V)</span>
                            <span class="value" id="valV">-</span>
                        </div>
                    </div>
                    <div class="color-bar">
                        <div class="color-swatch" id="colorSwatch"></div>
                    </div>
                </div>
            </div>

            <div class="info-section">
                <h3>📊 Info Daun</h3>
                <div class="leaf-info">
                    <div class="leaf-card katuk">
                        <h4>Katuk (Sauropus androgynus)</h4>
                        <p>Warna hijau lebih gelap, kadang ada corak keputihan/keperakan</p>
                    </div>
                    <div class="leaf-card kelor">
                        <h4>Kelor (Moringa oleifera)</h4>
                        <p>Warna hijau terang yang lebih merata (solid)</p>
                    </div>
                </div>
            </div>
        </main>
    </div>

    <script>
        const uploadBox = document.getElementById('uploadBox');
        const fileInput = document.getElementById('fileInput');
        const analyzeBtn = document.getElementById('analyzeBtn');
        const resultSection = document.getElementById('resultSection');

        uploadBox.addEventListener('click', () => fileInput.click());

        uploadBox.addEventListener('dragover', (e) => {
            e.preventDefault();
            uploadBox.style.borderColor = '#38ef7d';
        });

        uploadBox.addEventListener('dragleave', () => {
            uploadBox.style.borderColor = '#ccc';
        });

        uploadBox.addEventListener('drop', (e) => {
            e.preventDefault();
            uploadBox.style.borderColor = '#ccc';
            if (e.dataTransfer.files[0]) {
                fileInput.files = e.dataTransfer.files;
                handleFileSelect(e.dataTransfer.files[0]);
            }
        });

        function handleFileSelect(file) {
            const reader = new FileReader();
            reader.onload = (e) => {
                uploadBox.innerHTML = `<img src="${e.target.result}" style="max-width:100%;max-height:150px;object-fit:contain;">`;
                analyzeBtn.disabled = false;
            };
            reader.readAsDataURL(file);
        }

        fileInput.addEventListener('change', (e) => {
            if (e.target.files[0]) {
                handleFileSelect(e.target.files[0]);
            }
        });

        analyzeBtn.addEventListener('click', async () => {
            if (!fileInput.files[0]) return;

            const formData = new FormData();
            formData.append('image', fileInput.files[0]);

            analyzeBtn.textContent = '⏳ Memproses...';
            analyzeBtn.disabled = true;

            try {
                const response = await fetch('process.php', {
                    method: 'POST',
                    body: formData
                });
                const data = await response.json();

                if (data.success) {
                    document.getElementById('previewImg').src = data.image;
                    document.getElementById('resultType').textContent = data.result.jenis;
                    document.getElementById('confidenceValue').textContent = data.result.confidence + '%';

                    document.getElementById('valR').textContent = data.color.r;
                    document.getElementById('valG').textContent = data.color.g;
                    document.getElementById('valB').textContent = data.color.b;
                    document.getElementById('valH').textContent = data.color.h;
                    document.getElementById('valS').textContent = data.color.s;
                    document.getElementById('valV').textContent = data.color.v;

                    document.getElementById('colorSwatch').style.backgroundColor =
                        `rgb(${data.color.r}, ${data.color.g}, ${data.color.b})`;

                    resultSection.style.display = 'block';
                    document.getElementById('resetBtn').style.display = 'inline-block';
                } else {
                    alert('Error: ' + data.message);
                }
            } catch (err) {
                alert('Gagal proses: ' + err.message);
            }

            analyzeBtn.textContent = '🔍 Analisis Warna';
            analyzeBtn.disabled = false;
        });
    </script>
</body>
</html>