<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Simulasi Nabung - Belajar Ngatur Uang Jajan</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Poppins', sans-serif;
            background-color: rgb(81, 83, 219);
            min-height: 100vh;
            color: #333;
            padding: 20px;
        }

        .container {
            max-width: 900px;
            margin: 0 auto;
            opacity: 0;
            animation: fadeIn 0.8s ease-in forwards;
        }

        @keyframes fadeIn {
            to { opacity: 1; }
        }

        .nav {
            margin-bottom: 20px;
        }

        .nav a {
            color: white;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            font-weight: 500;
            transition: opacity 0.3s;
        }

        .nav a:hover {
            opacity: 0.8;
        }

        header {
            text-align: center;
            padding: 30px 20px;
            color: white;
        }

        h1 {
            font-size: 2.2rem;
            font-weight: 700;
            margin-bottom: 20px;
        }

        .content-box {
            background: white;
            padding: 35px;
            border-radius: 20px;
            box-shadow: 0 10px 40px rgba(0,0,0,0.1);
            margin: 25px 0;
        }

        .intro-text {
            color: #555;
            line-height: 1.8;
            margin-bottom: 30px;
            font-size: 1.05rem;
        }

        .calculator {
            background: #f8f9ff;
            padding: 30px;
            border-radius: 15px;
            margin: 25px 0;
        }

        .input-group {
            margin-bottom: 25px;
        }

        label {
            display: block;
            font-weight: 600;
            margin-bottom: 10px;
            color: #667eea;
        }

        input[type="number"] {
            width: 100%;
            padding: 15px;
            border: 2px solid #e0e0e0;
            border-radius: 10px;
            font-size: 1rem;
            font-family: 'Poppins', sans-serif;
            transition: border-color 0.3s;
        }

        input[type="number"]:focus {
            outline: none;
            border-color: #667eea;
        }

        .btn {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 15px 40px;
            border: none;
            border-radius: 10px;
            font-size: 1.1rem;
            font-weight: 600;
            cursor: pointer;
            transition: transform 0.3s;
            width: 100%;
            font-family: 'Poppins', sans-serif;
        }

        .btn:hover {
            transform: translateY(-2px);
        }

        .results {
            display: none;
            margin-top: 30px;
        }

        .results.show {
            display: block;
            animation: slideIn 0.5s ease-out;
        }

        @keyframes slideIn {
            from {
                opacity: 0;
                transform: translateY(20px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .result-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 20px;
            margin-top: 20px;
        }

        .result-card {
            background: white;
            padding: 25px;
            border-radius: 12px;
            text-align: center;
            box-shadow: 0 4px 15px rgba(0,0,0,0.08);
        }

        .result-card h3 {
            font-size: 0.9rem;
            color: #888;
            margin-bottom: 10px;
            font-weight: 500;
        }

        .result-value {
            font-size: 1.8rem;
            font-weight: 700;
            color: #667eea;
        }

        .insight-box {
            background: #fff3cd;
            border-left: 4px solid #ffc107;
            padding: 20px;
            border-radius: 8px;
            margin: 25px 0;
        }

        .insight-box h3 {
            color: #856404;
            margin-bottom: 10px;
            font-size: 1.1rem;
        }

        .insight-box p {
            color: #856404;
            line-height: 1.7;
        }

        .example-case {
            background: #e7f3ff;
            padding: 25px;
            border-radius: 12px;
            margin: 25px 0;
            border-left: 4px solid #2196F3;
        }

        .example-case h3 {
            color: #1976D2;
            margin-bottom: 15px;
        }

        .example-case p {
            color: #555;
            line-height: 1.7;
            margin-bottom: 10px;
        }

        @media (max-width: 768px) {
            h1 {
                font-size: 1.6rem;
            }

            .content-box {
                padding: 25px 20px;
            }

            .result-grid {
                grid-template-columns: 1fr 1fr;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="nav">
            <a href="{{ route('dashboard') }}"> Kembali ke Beranda</a>
        </div>

        <header>
            <h1>Nabung Dikit Tapi Rutin — Setahun Jadi Berapa?</h1>
        </header>

        <div class="content-box">
            <p class="intro-text">
                Tau ga sih, sebenernya yang bikin gagal nabung tuh bukan karena duitnya dikit.
                Tapi karena <strong>ga konsisten aja</strong>. Ga usah ngebayangin nabung jutaan
                sekaligus. Cukup sisihkan dikit-dikit dari jajan tiap hari,
                terus liat deh hasilnya dalam beberapa bulan kedepan! 💰
            </p>

            <div class="calculator">
                <h2 style="color: #667eea; margin-bottom: 25px;">🧮 Hitung Nabungmu</h2>

                <div class="input-group">
                    <label for="uangJajan">Uang Jajan per Hari (Rp)</label>
                    <input type="number" id="uangJajan" placeholder="Contoh: 20000" min="0">
                </div>

                <div class="input-group">
                    <label for="jumlahNabung">Jumlah yang Ingin Disisihkan per Hari (Rp)</label>
                    <input type="number" id="jumlahNabung" placeholder="Contoh: 5000" min="0">
                </div>

                <button class="btn" onclick="hitungNabung()">Hitung Hasil Nabung</button>

                <div class="results" id="results">
                    <h3 style="color: #667eea; margin-bottom: 15px;">📊 Hasil Simulasi:</h3>
                    <div class="result-grid">
                        <div class="result-card">
                            <h3>1 Minggu</h3>
                            <div class="result-value" id="week"></div>
                        </div>
                        <div class="result-card">
                            <h3>1 Bulan</h3>
                            <div class="result-value" id="month"></div>
                        </div>
                        <div class="result-card">
                            <h3>6 Bulan</h3>
                            <div class="result-value" id="sixMonths"></div>
                        </div>
                        <div class="result-card">
                            <h3>1 Tahun</h3>
                            <div class="result-value" id="year"></div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="example-case">
                <h3>📖 Contoh Real</h3>
                <p>
                    <strong>Andi</strong> dapet uang jajan 20 ribu per hari. Dia mutusin
                    buat nyisihin 5 ribu tiap hari (25% dari jatah jajannya).
                </p>
                <p>
                    Setelah 6 bulan, Andi berhasil ngumpulin <strong>900 ribu</strong>!
                    Cukup buat beli earphone yang dia pengen sejak lama.
                    Rahasianya? <strong>Konsisten tiap hari</strong>, bukan jumlahnya yang gede.
                </p>
            </div>

            <div class="insight-box">
                <h3>💡 Inget:</h3>
                <p>
                    <strong>"Mending nabung dikit tapi rutin, daripada gede tapi sekali-kali."</strong>
                    Konsistensi itu kuncinya. Mulai dari yang kecil dulu, yang penting jalan terus
                    tiap hari!
                </p>
            </div>
        </div>
    </div>

    <script>
        function formatRupiah(angka) {
            return 'Rp ' + angka.toLocaleString('id-ID');
        }

        function hitungNabung() {
            const uangJajan = parseFloat(document.getElementById('uangJajan').value);
            const jumlahNabung = parseFloat(document.getElementById('jumlahNabung').value);

            if (!uangJajan || !jumlahNabung) {
                alert('Mohon isi semua kolom!');
                return;
            }

            if (jumlahNabung > uangJajan) {
                alert('Jumlah yang disisihkan tidak boleh lebih besar dari uang jajan!');
                return;
            }

            const persentase = ((jumlahNabung / uangJajan) * 100).toFixed(1);

            const week = jumlahNabung * 7;
            const month = jumlahNabung * 30;
            const sixMonths = jumlahNabung * 180;
            const year = jumlahNabung * 365;

            document.getElementById('week').textContent = formatRupiah(week);
            document.getElementById('month').textContent = formatRupiah(month);
            document.getElementById('sixMonths').textContent = formatRupiah(sixMonths);
            document.getElementById('year').textContent = formatRupiah(year);

            const resultsDiv = document.getElementById('results');
            resultsDiv.classList.add('show');
            resultsDiv.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
        }

        // Allow Enter key to calculate
        document.querySelectorAll('input').forEach(input => {
            input.addEventListener('keypress', (e) => {
                if (e.key === 'Enter') {
                    hitungNabung();
                }
            });
        });
    </script>
</body>
</html>
