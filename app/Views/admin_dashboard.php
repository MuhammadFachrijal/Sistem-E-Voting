<!DOCTYPE html>
<html lang="id">
<head>
    <title>Admin Dashboard</title>
    <style>
        body { font-family: 'Segoe UI', sans-serif; background-color: #f0f2f5; padding: 40px; }
        .container { max-width: 900px; margin: 0 auto; }
        .header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 30px; }
        .btn-back { text-decoration: none; background: #e74c3c; color: white; padding: 10px 20px; border-radius: 5px; }
        .card { background: white; border-radius: 10px; box-shadow: 0 4px 6px rgba(0,0,0,0.05); padding: 25px; margin-bottom: 30px; }
        
        table { width: 100%; border-collapse: collapse; margin-top: 10px; table-layout: fixed; } 
        th, td { padding: 12px; border-bottom: 1px solid #eee; text-align: left; vertical-align: top; }
        th { background: #f8f9fa; color: #555; }
        
        .cipher-code {
            font-family: 'Consolas', 'Monaco', monospace;
            font-size: 0.85em;
            color: #d63031;
            word-wrap: break-word;
            word-break: break-all;
            background: #fff0f0;
            padding: 5px;
            border-radius: 4px;
            display: block;
        }
        .timestamp { font-size: 0.8em; color: #888; margin-top: 5px; display: block; }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>🔑 Admin Dashboard</h1>
            <a href="<?= base_url('/') ?>" class="btn-back">Logout</a>
        </div>

        <!-- 1. HASIL PEMILU -->
        <div class="card">
            <h3 style="color:#2980b9;">📊 Hasil Perhitungan Suara</h3>
            <p style="color:#777; font-size:0.9em;">Data hasil dekripsi dari MySQL Database.</p>
            <table>
                <thead>
                    <tr><th width="70%">Kandidat</th><th width="30%" style="text-align: right;">Total Suara</th></tr>
                </thead>
                <tbody>
                    <?php if(empty($stats)): ?>
                        <tr><td colspan="2" style="text-align:center">Belum ada suara masuk.</td></tr>
                    <?php else: ?>
                        <?php foreach($stats as $kandidat => $jumlah): ?>
                        <tr>
                            <td><b><?= esc($kandidat) ?></b></td>
                            <td><span style="background:#2980b9; color:white; padding: 4px 12px; border-radius:15px; font-weight:bold;"><?= $jumlah ?></span></td>
                        </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>

        <!-- 2. HISTORY DATABASE -->
        <div class="card">
            <h3 style="color:#c0392b;">🛡️ Database Log (Table: votes)</h3>
            <p style="color:#777; font-size:0.9em;">Ini adalah isi tabel MySQL <code>votes</code>. Kolom ciphertext hanya bisa dibaca dengan Private Key.</p>
            
            <table>
                <thead>
                    <tr>
                        <th width="10%">ID</th>
                        <th width="90%">Ciphertext (RSA Encrypted)</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if(empty($raw_votes)): ?>
                        <tr><td colspan="2" style="text-align:center">Database kosong.</td></tr>
                    <?php else: ?>
                        <?php foreach($raw_votes as $row): ?>
                        <tr>
                            <td style="font-weight:bold; color:#777;">#<?= $row['id'] ?></td>
                            <td>
                                <span class="cipher-code"><?= esc($row['ciphertext']) ?></span>
                                <span class="timestamp">🕒 Waktu Masuk: <?= $row['waktu_vote'] ?></span>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</body>
</html>