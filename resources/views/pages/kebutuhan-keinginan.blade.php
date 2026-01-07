<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kebutuhan vs Keinginan - Belajar Ngatur Uang Jajan</title>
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
            max-width: 1000px;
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

        .comparison-table {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 25px;
            margin: 30px 0;
        }

        .column {
            background: #f8f9ff;
            padding: 25px;
            border-radius: 15px;
        }

        .column.needs {
            border-top: 5px solid #4CAF50;
        }

        .column.wants {
            border-top: 5px solid #FF9800;
        }

        .column h3 {
            font-size: 1.4rem;
            margin-bottom: 20px;
            text-align: center;
        }

        .column.needs h3 {
            color: #4CAF50;
        }

        .column.wants h3 {
            color: #FF9800;
        }

        .item-list {
            list-style: none;
        }

        .item-list li {
            padding: 12px;
            margin-bottom: 10px;
            background: white;
            border-radius: 8px;
            display: flex;
            align-items: center;
            gap: 10px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.05);
        }

        .quiz-section {
            background: #f8f9ff;
            padding: 30px;
            border-radius: 15px;
            margin: 30px 0;
        }

        .quiz-section h3 {
            color: #667eea;
            margin-bottom: 20px;
            font-size: 1.3rem;
        }

        .question {
            background: white;
            padding: 20px;
            border-radius: 10px;
            margin-bottom: 15px;
        }

        .question label {
            display: flex;
            align-items: center;
            gap: 10px;
            cursor: pointer;
            font-weight: 500;
        }

        .question input[type="checkbox"] {
            width: 20px;
            height: 20px;
            cursor: pointer;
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
            margin-top: 15px;
        }

        .btn:hover {
            transform: translateY(-2px);
        }

        .result {
            display: none;
            padding: 25px;
            border-radius: 12px;
            margin-top: 20px;
            text-align: center;
            font-size: 1.2rem;
            font-weight: 600;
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

        .result.need {
            background: #C8E6C9;
            color: #2E7D32;
        }

        .result.want {
            background: #FFE0B2;
            color: #E65100;
        }

        .insight-box {
            background: #e7f3ff;
            border-left: 4px solid #2196F3;
            padding: 25px;
            border-radius: 8px;
            margin: 25px 0;
        }

        .insight-box h3 {
            color: #1976D2;
            margin-bottom: 15px;
            font-size: 1.1rem;
        }

        .insight-box p {
            color: #555;
            line-height: 1.8;
        }

        @media (max-width: 768px) {
            h1 {
                font-size: 1.6rem;
            }

            .comparison-table {
                grid-template-columns: 1fr;
            }

            .content-box {
                padding: 25px 20px;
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
            <h1>Beli Karena Butuh... atau Cuma Karena Pengen?</h1>
        </header>

        <div class="content-box">
            <p class="intro-text">
                Salah satu skill paling penting dalam ngatur duit tuh bisa bedain
                mana <strong>kebutuhan</strong> (needs) sama mana <strong>keinginan</strong> (wants).
                Kebutuhan itu hal-hal yang emang kamu perluin buat hidup sehari-hari sama belajar.
                Keinginan itu hal-hal yang pengen sih, tapi sebenernya ga harus dibeli sekarang juga.
            </p>

            <div class="comparison-table">
                <div class="column needs">
                    <h3>✅ Kebutuhan (Needs)</h3>
                    <ul class="item-list">
                        <li>📱 Pulsa buat keperluan sekolah</li>
                        <li>📚 Buku sama alat tulis</li>
                        <li>🚌 Ongkos</li>
                        <li>🍱 Makan siang</li>
                        <li>💊 Obat-obatan</li>
                        <li>👕 Seragam/pakaian dasar</li>
                    </ul>
                </div>

                <div class="column wants">
                    <h3>🛍️ Keinginan (Wants)</h3>
                    <ul class="item-list">
                        <li>🍕 Jajan berlebihan</li>
                        <li>🎮 Skin game</li>
                        <li>💎 Top-up diamond</li>
                        <li>👟 Sepatu branded</li>
                        <li>💄 Aksesoris fashion</li>
                        <li>🎬 Langganan streaming</li>
                    </ul>
                </div>
            </div>

            <div class="quiz-section">
                <h3>🧪 Coba Tes: Kebutuhan atau Keinginan?</h3>
                <p style="margin-bottom: 20px; color: #666;">
                    Bayangin kamu pengen beli sesuatu. Jawab pertanyaan ini buat tau
                    apakah itu kebutuhan atau cuma keinginan:
                </p>

                <div class="question">
                    <label>
                        <input type="checkbox" id="q1">
                        Apa emang bener-bener butuh buat kegiatan sehari-hari/sekolah?
                    </label>
                </div>

                <div class="question">
                    <label>
                        <input type="checkbox" id="q2">
                        Apa ada alternatif yang lebih murah atau gratis?
                    </label>
                </div>

                <div class="question">
                    <label>
                        <input type="checkbox" id="q3">
                        Apa udah rencana beli ini dari dulu?
                    </label>
                </div>

                <button class="btn" onclick="checkResult()">Cek Hasilnya</button>

                <div class="result" id="result"></div>
            </div>

            <div class="insight-box">
                <h3>💡 Inget Ya:</h3>
                <p>
                    <strong>Keinginan itu boleh, tapi jangan sampe ngorbanin kebutuhan sama tabungan!</strong>
                    Kalau kamu pengen beli sesuatu yang bukan kebutuhan, pastiin kamu udah:
                </p>
                <ul style="margin-top: 15px; margin-left: 20px; line-height: 1.8;">
                    <li>Penuhin semua kebutuhan dasar</li>
                    <li>Tetep nabung sesuai target</li>
                    <li>Ga ikut-ikutan temen atau tren</li>
                    <li>Bener-bener pengen, bukan karena emosi sesaat</li>
                </ul>
            </div>
        </div>
    </div>

    <script>
        function checkResult() {
            const q1 = document.getElementById('q1').checked;
            const q2 = document.getElementById('q2').checked;
            const q3 = document.getElementById('q3').checked;

            const resultDiv = document.getElementById('result');
            resultDiv.style.display = 'block';

            const checkedCount = [q1, q2, q3].filter(Boolean).length;

            if (checkedCount >= 2) {
                resultDiv.className = 'result need';
                resultDiv.innerHTML = '✅ Ini Kayaknya KEBUTUHAN Deh!<br><span style="font-size: 0.9rem; font-weight: 400;">Emang kamu butuhin buat kegiatan penting.</span>';
            } else {
                resultDiv.className = 'result want';
                resultDiv.innerHTML = '🛍️ Ini Lebih ke KEINGINAN Sih!<br><span style="font-size: 0.9rem; font-weight: 400;">Pikir-pikir lagi deh, emang harus beli sekarang?</span>';
            }

            resultDiv.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
        }
    </script>
</body>
</html>
