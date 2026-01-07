<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Budget Planner - Belajar Ngatur Uang Jajan</title>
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

        .budget-setup {
            background: #f8f9ff;
            padding: 25px;
            border-radius: 15px;
            margin-bottom: 30px;
        }

        .input-group {
            margin-bottom: 20px;
        }

        label {
            display: block;
            font-weight: 600;
            margin-bottom: 10px;
            color: #667eea;
        }

        input {
            width: 100%;
            padding: 15px;
            border: 2px solid #e0e0e0;
            border-radius: 10px;
            font-size: 1rem;
            font-family: 'Poppins', sans-serif;
            transition: border-color 0.3s;
        }

        input:focus {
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

        .budget-result {
            display: none;
            margin-top: 30px;
        }

        .budget-result.show {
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

        .budget-breakdown {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 20px;
            margin-top: 20px;
        }

        .budget-card {
            background: white;
            padding: 25px;
            border-radius: 15px;
            text-align: center;
            box-shadow: 0 5px 20px rgba(0,0,0,0.08);
            border-top: 5px solid;
        }

        .budget-card.needs { border-top-color: #4CAF50; }
        .budget-card.wants { border-top-color: #FF9800; }
        .budget-card.savings { border-top-color: #2196F3; }

        .budget-card h3 {
            font-size: 1.1rem;
            margin-bottom: 15px;
            color: #666;
        }

        .budget-value {
            font-size: 2rem;
            font-weight: 700;
            color: #667eea;
            margin-bottom: 10px;
        }

        .budget-percentage {
            font-size: 1.1rem;
            color: #888;
        }

        .budget-examples {
            background: #f8f9ff;
            padding: 20px;
            border-radius: 12px;
            margin-top: 20px;
        }

        .budget-examples h4 {
            color: #667eea;
            margin-bottom: 15px;
        }

        .budget-examples ul {
            list-style: none;
            padding-left: 0;
        }

        .budget-examples li {
            padding: 8px 0;
            color: #666;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .budget-examples li:before {
            content: "✓";
            color: #4CAF50;
            font-weight: bold;
            font-size: 1.2rem;
        }

        .tip-box {
            background: #e7f3ff;
            border-left: 4px solid #2196F3;
            padding: 20px;
            border-radius: 8px;
            margin: 25px 0;
        }

        .tip-box h3 {
            color: #1976D2;
            margin-bottom: 10px;
            font-size: 1.1rem;
        }

        .tip-box p {
            color: #555;
            line-height: 1.7;
        }

        @media (max-width: 768px) {
            h1 {
                font-size: 1.6rem;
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
            <h1>Atur Budget dengan Metode 50-30-20</h1>
        </header>

        <div class="content-box">
            <p class="intro-text">
                Metode <strong>50-30-20</strong> tuh cara paling gampang buat ngatur uang jajan.
                Sistemnya gini: <strong>50% buat kebutuhan</strong>, <strong>30% buat keinginan</strong>,
                terus <strong>20% nabung</strong>. Jadi bisa tetep have fun tapi juga
                konsisten nabung!
            </p>

            <div class="budget-setup">
                <h2 style="color: #667eea; margin-bottom: 25px;">Hitung Budget Kamu Sekarang</h2>

                <div class="input-group">
                    <label>Total Uang Jajan per Bulan (Rp)</label>
                    <input type="number" id="totalIncome" placeholder="Contoh: 500000">
                </div>

                <button class="btn" onclick="calculateBudget()">Hitung Budget</button>
            </div>

            <div class="budget-result" id="budgetResult">
                <h2 style="color: #667eea; margin-bottom: 20px;">Pembagian Budget Kamu:</h2>

                <div class="budget-breakdown">
                    <div class="budget-card needs">
                        <h3>Kebutuhan (Needs)</h3>
                        <div class="budget-value" id="needsValue">Rp 0</div>
                        <div class="budget-percentage">50%</div>
                        <div class="budget-examples">
                            <h4>Contoh penggunaan:</h4>
                            <ul>
                                <li>Makan siang</li>
                                <li>Ongkos/transport</li>
                                <li>Pulsa/paket data</li>
                                <li>Alat tulis</li>
                            </ul>
                        </div>
                    </div>

                    <div class="budget-card wants">
                        <h3>Keinginan (Wants)</h3>
                        <div class="budget-value" id="wantsValue">Rp 0</div>
                        <div class="budget-percentage">30%</div>
                        <div class="budget-examples">
                            <h4>Contoh penggunaan:</h4>
                            <ul>
                                <li>Nongkrong bareng teman</li>
                                <li>Nonton bioskop</li>
                                <li>Beli aksesoris</li>
                                <li>Game/hiburan</li>
                            </ul>
                        </div>
                    </div>

                    <div class="budget-card savings">
                        <h3>Tabungan (Savings)</h3>
                        <div class="budget-value" id="savingsValue">Rp 0</div>
                        <div class="budget-percentage">20%</div>
                        <div class="budget-examples">
                            <h4>Manfaat menabung:</h4>
                            <ul>
                                <li>Dana darurat</li>
                                <li>Beli barang impian</li>
                                <li>Investasi masa depan</li>
                                <li>Liburan/perjalanan</li>
                            </ul>
                        </div>
                    </div>
                </div>

                <div class="tip-box">
                    <h3>Pro Tips:</h3>
                    <p>
                        Kalau ngerasa 20% kegedean buat nabung, mulai dari 10% dulu aja.
                        Yang penting konsisten! Nanti kalau udah terbiasa, naikin pelan-pelan. Inget:
                        <strong>progres dikit yang konsisten lebih baik daripada target gede yang ga jalan!</strong>
                    </p>
                </div>
            </div>
        </div>
    </div>

    <script>
        function formatRupiah(angka) {
            return 'Rp ' + angka.toLocaleString('id-ID');
        }

        function calculateBudget() {
            const totalIncome = parseInt(document.getElementById('totalIncome').value);

            if (!totalIncome || totalIncome <= 0) {
                alert('Mohon masukkan jumlah uang jajan yang valid!');
                return;
            }

            const needs = Math.round(totalIncome * 0.5);
            const wants = Math.round(totalIncome * 0.3);
            const savings = Math.round(totalIncome * 0.2);

            document.getElementById('needsValue').textContent = formatRupiah(needs);
            document.getElementById('wantsValue').textContent = formatRupiah(wants);
            document.getElementById('savingsValue').textContent = formatRupiah(savings);

            const resultDiv = document.getElementById('budgetResult');
            resultDiv.classList.add('show');
            resultDiv.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
        }

        document.getElementById('totalIncome').addEventListener('keypress', (e) => {
            if (e.key === 'Enter') calculateBudget();
        });
    </script>
</body>
</html>
