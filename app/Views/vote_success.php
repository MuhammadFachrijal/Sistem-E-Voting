<!DOCTYPE html>
<html lang="id">
<head>
    <title>Voting Berhasil</title>
    <style>
        body { font-family: sans-serif; background: #f4f7f6; display: flex; justify-content: center; align-items: center; height: 100vh; margin: 0; }
        .box { background: white; padding: 40px; border-radius: 12px; box-shadow: 0 10px 25px rgba(0,0,0,0.1); max-width: 600px; text-align: center; }
        .code-box { background: #2d3436; color: #00cec9; padding: 15px; border-radius: 6px; text-align: left; font-family: monospace; font-size: 0.8em; margin: 20px 0; word-break: break-all; }
        .btn { background: #3498db; color: white; text-decoration: none; padding: 10px 20px; border-radius: 5px; display: inline-block; margin: 5px; }
    </style>
</head>
<body>
    <div class="box">
        <h2 style="color: #27ae60;">✅ Voting Berhasil!</h2>
        <p>Pilihan Anda telah dienkripsi dan disimpan di folder <code>writable/uploads/votes.txt</code>.</p>
        
        <div class="code-box">
            <?= $ciphertext ?>
        </div>
        
        <p style="font-size: 0.9em; color: #888;">👆 Kode Asimetris (RSA) di atas tidak bisa dibaca tanpa Private Key.</p>
        <br>
        <a href="<?= base_url('/') ?>" class="btn">Kembali</a>
        <a href="<?= base_url('/admin') ?>" class="btn" style="background:#e74c3c">Cek Admin</a>
    </div>
</body>
</html>