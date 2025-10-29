<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>TUGAS PBO</title>
    <style>
        /* Font utama */
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@300;400;700;900&display=swap');
        /* Font mewah untuk marquee */
        @import url('https://fonts.googleapis.com/css2?family=Cinzel+Decorative:wght@700&display=swap');

        :root {
            --bg-deep: #0A0A0A;
            --text-light: #F0F6FC;
            --gold: #F5D77D;
            --dark-gold: #B8860B;
            --success: #35a043;
        }

        body {
            font-family: 'Inter', sans-serif;
            background: radial-gradient(circle at top left, rgba(245,215,125,0.08), transparent 70%),
                        radial-gradient(circle at bottom right, rgba(245,215,125,0.05), transparent 60%),
                        var(--bg-deep);
            color: var(--text-light);
            overflow: hidden;
            margin: 0;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            min-height: 100vh;
            position: relative;
        }

        /* ---------------- LOADING SCREEN ---------------- */
        .loader-overlay {
            position: fixed;
            inset: 0;
            background: radial-gradient(circle, rgba(0,0,0,1) 60%, rgba(30,30,30,1) 100%);
            display: flex;
            align-items: center;
            justify-content: center;
            flex-direction: column;
            z-index: 9999;
            transition: opacity 1s ease, visibility 1s ease;
        }

        .loader-logo {
            width: 120px;
            height: 120px;
            border: 5px solid rgba(245,215,125,0.3);
            border-top: 5px solid var(--gold);
            border-radius: 50%;
            animation: spin 2s linear infinite, glow 2s ease-in-out infinite alternate;
            margin-bottom: 25px;
        }

        .loader-text {
            font-size: 1.2rem;
            color: var(--gold);
            font-weight: 700;
            letter-spacing: 3px;
            animation: fadePulse 2s ease-in-out infinite alternate;
        }

        @keyframes spin { from {transform: rotate(0);} to {transform: rotate(360deg);} }
        @keyframes glow { from {box-shadow: 0 0 10px rgba(245,215,125,0.4);} to {box-shadow: 0 0 25px rgba(245,215,125,0.9);} }
        @keyframes fadePulse { from {opacity: 0.6;} to {opacity: 1;} }
        .loader-overlay.hidden { opacity: 0; visibility: hidden; }

        /* ---------------- PARTICLES ---------------- */
        .particles {
            position: fixed;
            inset: 0;
            overflow: hidden;
            z-index: -1;
        }

        .particle {
            position: absolute;
            width: 5px;
            height: 5px;
            background: var(--gold);
            border-radius: 50%;
            opacity: 0.7;
            animation: float 10s linear infinite;
        }

        @keyframes float {
            0% { transform: translateY(100vh) scale(0.8); opacity: 0; }
            30% { opacity: 1; }
            100% { transform: translateY(-10vh) scale(1.2); opacity: 0; }
        }

        /* ---------------- FORM CONTAINER ---------------- */
        .container {
            width: 90%;
            max-width: 600px;
            background: rgba(10,10,10,0.7);
            backdrop-filter: blur(30px);
            border-radius: 30px;
            border: 1px solid rgba(245,215,125,0.3);
            box-shadow: 0 25px 80px rgba(0,0,0,0.8);
            padding: 60px 50px;
            opacity: 0;
            transform: translateY(40px);
            transition: all 1s ease;
            animation: floatBox 6s ease-in-out infinite;
        }

        .container.visible {
            opacity: 1;
            transform: translateY(0);
        }

        @keyframes floatBox {
            0%,100% { transform: translateY(0); }
            50% { transform: translateY(-6px); }
        }

        /* ---------------- MARQUEE ---------------- */
        .scrolling-title {
            font-family: 'Cinzel Decorative', serif;
            color: var(--gold);
            text-transform: uppercase;
            font-weight: 700;
            font-size: 2.3rem;
            letter-spacing: 6px;
            text-shadow: 
                0 0 25px rgba(245,215,125,0.9),
                0 0 60px rgba(245,215,125,0.3),
                0 0 100px rgba(245,215,125,0.15);
            animation: marqueeGlow 3s ease-in-out infinite alternate;
            text-align: center;
            padding: 10px 0;
        }

        @keyframes marqueeGlow {
            0% {
                text-shadow: 
                    0 0 10px rgba(245,215,125,0.3),
                    0 0 20px rgba(245,215,125,0.6);
                transform: scale(1);
                letter-spacing: 5px;
            }
            50% {
                text-shadow: 
                    0 0 25px rgba(245,215,125,1),
                    0 0 50px rgba(245,215,125,0.8),
                    0 0 120px rgba(245,215,125,0.4);
                transform: scale(1.04);
                letter-spacing: 7px;
            }
            100% {
                text-shadow: 
                    0 0 15px rgba(245,215,125,0.4),
                    0 0 35px rgba(245,215,125,0.6);
                transform: scale(1.02);
                letter-spacing: 6px;
            }
        }

        label {
            display: block;
            margin-top: 25px;
            font-weight: 600;
            color: var(--text-light);
        }

        input, textarea, select {
            width: 100%;
            padding: 16px 20px;
            margin-top: 10px;
            background: rgba(0,0,0,0.5);
            border: 1px solid rgba(245,215,125,0.3);
            border-radius: 15px;
            color: var(--text-light);
            font-size: 1rem;
            transition: all 0.3s ease;
        }

        input:focus, textarea:focus, select:focus {
            border-color: var(--gold);
            box-shadow: 0 0 15px rgba(245,215,125,0.3);
            outline: none;
            transform: scale(1.02);
        }

        button {
            width: 100%;
            padding: 18px;
            margin-top: 40px;
            background: linear-gradient(145deg, var(--gold), var(--dark-gold));
            border: none;
            border-radius: 18px;
            color: var(--bg-deep);
            font-size: 1.2rem;
            font-weight: 800;
            text-transform: uppercase;
            letter-spacing: 3px;
            cursor: pointer;
            overflow: hidden;
            position: relative;
            box-shadow: 0 10px 30px rgba(245,215,125,0.5);
            transition: all 0.3s ease;
        }

        button:hover::before {
            animation: shine 1s forwards;
            opacity: 1;
        }

        @keyframes shine {
            from { left: -75px; }
            to { left: 110%; }
        }

        button:hover {
            transform: translateY(-4px) scale(1.02);
            box-shadow: 0 18px 50px rgba(245,215,125,0.9);
        }

        .hasil {
            background: rgba(10,10,10,0.8);
            border: 2px solid var(--gold);
            border-radius: 20px;
            padding: 30px;
            margin-top: 40px;
            animation: fadeIn 1.2s ease-in-out;
        }

        @keyframes fadeIn {
            from { opacity: 0; transform: scale(0.95); }
            to { opacity: 1; transform: scale(1); }
        }

        footer {
            margin-top: 60px;
            color: rgba(255,255,255,0.6);
            font-size: 0.9rem;
        }
    </style>
</head>
<body>

    <!-- Loading screen -->
    <div class="loader-overlay" id="loader">
        <div class="loader-logo"></div>
        <div class="loader-text">LOADING SYSTEM...</div>
    </div>

    <!-- Floating gold particles -->
    <div class="particles">
        <?php for ($i=0; $i<25; $i++): ?>
            <div class="particle" style="
                left: <?= rand(0,100) ?>%;
                animation-delay: <?= rand(0,10) ?>s;
                animation-duration: <?= rand(8,15) ?>s;
            "></div>
        <?php endfor; ?>
    </div>

    <!-- Main Form -->
    <div class="container" id="mainContent">
        <marquee behavior="scroll" direction="left" scrollamount="8">
            <h2 class="scrolling-title">✦ FORM BIODATA ✦ FORM BIODATA ✦ FORM BIODATA ✦</h2>
        </marquee>

        <?php if (!empty($message)): ?>
            <div class="hasil" style="border-color: var(--success); color: var(--success); text-align:center;">
                <?= htmlspecialchars($message) ?>
            </div>
        <?php endif; ?>

        <form method="POST" action="">
            <label>Nama Lengkap</label>
            <input type="text" name="nama_lengkap" required placeholder="Masukkan Nama Lengkap Anda" value="<?= htmlspecialchars($nama ?? '') ?>">

            <label>NIS</label>
            <input type="number" name="nis" required placeholder="12345678910" value="<?= htmlspecialchars($nis ?? '') ?>">

            <label>Jenis Kelamin</label>
            <select name="jenis_kelamin" required>
                <option value="">-- Pilih --</option>
                <option value="Laki-laki" <?= (isset($jenis_kelamin) && $jenis_kelamin == 'Laki-laki') ? 'selected' : '' ?>>Laki-laki</option>
                <option value="Perempuan" <?= (isset($jenis_kelamin) && $jenis_kelamin == 'Perempuan') ? 'selected' : '' ?>>Perempuan</option>
            </select>

            <label>Alamat</label>
            <textarea name="alamat" rows="3" required placeholder="Alamat Lengkap Anda"><?= htmlspecialchars($alamat ?? '') ?></textarea>

            <label>Agama</label>
            <select name="agama" required>
                <option value="">-- Pilih Agama --</option>
                <option value="Islam" <?= (isset($agama) && $agama == 'Islam') ? 'selected' : '' ?>>Islam</option>
                <option value="Kristen" <?= (isset($agama) && $agama == 'Kristen') ? 'selected' : '' ?>>Kristen</option>
                <option value="Katolik" <?= (isset($agama) && $agama == 'Katolik') ? 'selected' : '' ?>>Katolik</option>
                <option value="Hindu" <?= (isset($agama) && $agama == 'Hindu') ? 'selected' : '' ?>>Hindu</option>
                <option value="Buddha" <?= (isset($agama) && $agama == 'Buddha') ? 'selected' : '' ?>>Buddha</option>
                <option value="Konghucu" <?= (isset($agama) && $agama == 'Konghucu') ? 'selected' : '' ?>>Konghucu</option>
            </select>

            <button type="submit" name="btn_submit"> SUBMIT </button>
        </form>

        <?php if (isset($_POST['btn_submit'])): ?>
        <div class="hasil">
            <h3 style="color: var(--gold); text-align:center; margin-bottom:20px;">Rekapitulasi Data Premium</h3>
            <p><strong>Nama Lengkap:</strong> <?= htmlspecialchars($nama) ?></p>
            <p><strong>NIS:</strong> <?= htmlspecialchars($nis) ?></p>
            <p><strong>Jenis Kelamin:</strong> <?= htmlspecialchars($jenis_kelamin) ?></p>
            <p><strong>Alamat:</strong> <?= nl2br(htmlspecialchars($alamat)) ?></p>
            <p><strong>Agama:</strong> <?= htmlspecialchars($agama) ?></p>
        </div>
        <?php endif; ?>
    </div>

    <footer>
        © <?= date("Y") ?> | Dikembangkan oleh 1khwannn 
    </footer>

    <script>
        window.addEventListener("load", () => {
            const loader = document.getElementById("loader");
            const main = document.getElementById("mainContent");
            setTimeout(() => {
                loader.classList.add("hidden");
                main.classList.add("visible");
            }, 3500);
        });
    </script>
</body>
</html>

<?php
// PHP pindah ke bawah — tetap berfungsi sama
$nama = $_POST['nama_lengkap'] ?? '';
$nis = $_POST['nis'] ?? '';
$jenis_kelamin = $_POST['jenis_kelamin'] ?? '';
$alamat = $_POST['alamat'] ?? '';
$agama = $_POST['agama'] ?? '';
$message = '';

if (isset($_POST['btn_submit'])) {
    $message = "Data Anda telah berhasil dikirim!";
}
?>