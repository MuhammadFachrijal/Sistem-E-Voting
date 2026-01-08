<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Secure E-Voting CI4</title>
    <style>
        body { font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; background-color: #f4f7f6; display: flex; justify-content: center; align-items: center; min-height: 100vh; margin: 0; }
        .container { background: white; padding: 40px; border-radius: 12px; box-shadow: 0 10px 25px rgba(0,0,0,0.1); width: 100%; max-width: 500px; text-align: center; }
        h1 { color: #333; margin-bottom: 10px; }
        p.subtitle { color: #666; margin-bottom: 30px; font-size: 0.9em; }
        .radio-group { display: flex; flex-direction: column; gap: 15px; text-align: left; }
        .radio-label { display: flex; align-items: center; padding: 15px; border: 2px solid #e0e0e0; border-radius: 8px; cursor: pointer; transition: all 0.3s ease; }
        .radio-label:hover { border-color: #3498db; background: #f0f8ff; }
        .radio-label input { margin-right: 15px; transform: scale(1.5); accent-color: #3498db; }
        .btn-vote { background: #3498db; color: white; border: none; padding: 15px; width: 100%; border-radius: 8px; font-size: 1.1em; font-weight: bold; margin-top: 25px; cursor: pointer; transition: background 0.3s; }
        .btn-vote:hover { background: #2980b9; }
        .footer-link { margin-top: 20px; display: block; color: #888; text-decoration: none; font-size: 0.85em; }
    </style>
</head>
<body>
    <div class="container">
        <h1>E-Voting</h1>
        <p class="subtitle">Secure Voting dengan RSA Encryption (OpenSSL)</p>
        
        <form action="<?= base_url('/vote/submit') ?>" method="post">
            <?= csrf_field() ?> <!-- Fitur Keamanan CI4 -->
            <div class="radio-group">
                <label class="radio-label">
                    <input type="radio" name="kandidat" value="Budi Santoso" required>
                    <span>Budi Santoso</span>
                </label>
                <label class="radio-label">
                    <input type="radio" name="kandidat" value="Siti Aminah">
                    <span>Siti Aminah</span>
                </label>
                <label class="radio-label">
                    <input type="radio" name="kandidat" value="Andi Pratama">
                    <span>Andi Pratama</span>
                </label>
            </div>
            <button type="submit" class="btn-vote">🔒 Enkripsi & Kirim</button>
        </form>
        
        <a href="<?= base_url('/admin') ?>" class="footer-link">Login Admin</a>
    </div>
</body>
</html>