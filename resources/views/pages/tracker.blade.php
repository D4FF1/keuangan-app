<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tracker Pengeluaran - Belajar Ngatur Uang Jajan</title>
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

        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 20px;
            margin-bottom: 30px;
        }

        .stat-card {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            padding: 25px;
            border-radius: 15px;
            color: white;
            text-align: center;
        }

        .stat-card h3 {
            font-size: 0.9rem;
            font-weight: 500;
            margin-bottom: 10px;
            opacity: 0.9;
        }

        .stat-value {
            font-size: 2rem;
            font-weight: 700;
        }

        .input-section {
            background: #f8f9ff;
            padding: 25px;
            border-radius: 15px;
            margin-bottom: 30px;
        }

        .input-row {
            display: grid;
            grid-template-columns: 2fr 1fr 120px auto;
            gap: 15px;
            margin-bottom: 15px;
            align-items: end;
        }

        .input-group {
            display: flex;
            flex-direction: column;
        }

        label {
            font-weight: 600;
            margin-bottom: 8px;
            color: #667eea;
            font-size: 0.9rem;
        }

        input, select {
            padding: 12px;
            border: 2px solid #e0e0e0;
            border-radius: 10px;
            font-size: 1rem;
            font-family: 'Poppins', sans-serif;
            transition: border-color 0.3s;
        }

        input:focus, select:focus {
            outline: none;
            border-color: #667eea;
        }

        .btn {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 12px 25px;
            border: none;
            border-radius: 10px;
            font-size: 1rem;
            font-weight: 600;
            cursor: pointer;
            transition: transform 0.3s;
            font-family: 'Poppins', sans-serif;
        }

        .btn:hover {
            transform: translateY(-2px);
        }

        .transactions-list {
            margin-top: 30px;
        }

        .transaction-item {
            background: #f8f9ff;
            padding: 20px;
            border-radius: 12px;
            margin-bottom: 15px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            transition: all 0.3s;
        }

        .transaction-item:hover {
            transform: translateX(5px);
            box-shadow: 0 5px 20px rgba(0,0,0,0.08);
        }

        .transaction-info {
            flex: 1;
        }

        .transaction-title {
            font-weight: 600;
            color: #333;
            margin-bottom: 5px;
            font-size: 1.1rem;
        }

        .transaction-meta {
            color: #888;
            font-size: 0.85rem;
        }

        .transaction-amount {
            font-size: 1.4rem;
            font-weight: 700;
            color: #667eea;
        }

        .transaction-delete {
            background: #ff4444;
            color: white;
            border: none;
            padding: 8px 15px;
            border-radius: 8px;
            cursor: pointer;
            font-size: 0.9rem;
            transition: all 0.3s;
            margin-left: 15px;
        }

        .transaction-delete:hover {
            background: #cc0000;
        }

        .empty-state {
            text-align: center;
            padding: 60px 20px;
            color: #999;
        }

        .empty-state-icon {
            font-size: 4rem;
            margin-bottom: 15px;
        }

        .category-badge {
            display: inline-block;
            padding: 4px 12px;
            border-radius: 20px;
            font-size: 0.8rem;
            font-weight: 600;
            margin-left: 10px;
        }

        .category-makanan { background: #FFE0B2; color: #E65100; }
        .category-transport { background: #B3E5FC; color: #01579B; }
        .category-hiburan { background: #F8BBD0; color: #880E4F; }
        .category-kebutuhan { background: #C8E6C9; color: #1B5E20; }
        .category-lainnya { background: #E1BEE7; color: #4A148C; }

        @media (max-width: 768px) {
            .input-row {
                grid-template-columns: 1fr;
            }

            h1 {
                font-size: 1.6rem;
            }

            .transaction-item {
                flex-direction: column;
                align-items: flex-start;
                gap: 15px;
            }

            .transaction-amount {
                font-size: 1.2rem;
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
            <h1>Catat Pengeluaran Harian Kamu</h1>
        </header>

        <div class="content-box">
            <div class="stats-grid">
                <div class="stat-card">
                    <h3>Total Pengeluaran</h3>
                    <div class="stat-value" id="totalExpense">Rp 0</div>
                </div>
                <div class="stat-card">
                    <h3>Jumlah Transaksi</h3>
                    <div class="stat-value" id="totalCount">0</div>
                </div>
                <div class="stat-card">
                    <h3>Rata-rata/Transaksi</h3>
                    <div class="stat-value" id="avgExpense">Rp 0</div>
                </div>
            </div>

            <div class="input-section">
                <h2 style="color: #667eea; margin-bottom: 20px;">Tambah Pengeluaran</h2>
                <div class="input-row">
                    <div class="input-group">
                        <label>Buat Apa?</label>
                        <input type="text" id="expenseName" placeholder="Contoh: Makan siang">
                    </div>
                    <div class="input-group">
                        <label>Berapa?</label>
                        <input type="number" id="expenseAmount" placeholder="15000">
                    </div>
                    <div class="input-group">
                        <label>Kategori</label>
                        <select id="expenseCategory">
                            <option value="makanan">Makanan</option>
                            <option value="transport">Transport</option>
                            <option value="hiburan">Hiburan</option>
                            <option value="kebutuhan">Kebutuhan</option>
                            <option value="lainnya">Lainnya</option>
                        </select>
                    </div>
                    <button class="btn" onclick="addExpense()">Tambah</button>
                </div>
            </div>

            <div class="transactions-list">
                <h2 style="color: #667eea; margin-bottom: 20px;">Riwayat Pengeluaran</h2>
                <div id="transactionsList">
                    <div class="empty-state">
                        <div class="empty-state-icon">📊</div>
                        <p>Belum ada transaksi nih. Yuk mulai catat!</p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        let transactions = JSON.parse(localStorage.getItem('transactions')) || [];

        function formatRupiah(angka) {
            return 'Rp ' + angka.toLocaleString('id-ID');
        }

        function formatDate(date) {
            const options = { weekday: 'short', year: 'numeric', month: 'short', day: 'numeric', hour: '2-digit', minute: '2-digit' };
            return new Date(date).toLocaleDateString('id-ID', options);
        }

        function updateStats() {
            const total = transactions.reduce((sum, t) => sum + t.amount, 0);
            const count = transactions.length;
            const avg = count > 0 ? total / count : 0;

            document.getElementById('totalExpense').textContent = formatRupiah(total);
            document.getElementById('totalCount').textContent = count;
            document.getElementById('avgExpense').textContent = formatRupiah(Math.round(avg));
        }

        function renderTransactions() {
            const listDiv = document.getElementById('transactionsList');

            if (transactions.length === 0) {
                listDiv.innerHTML = `
                    <div class="empty-state">
                        <div class="empty-state-icon">📊</div>
                        <p>Belum ada transaksi nih. Yuk mulai catat!</p>
                    </div>
                `;
                return;
            }

            listDiv.innerHTML = transactions.map((t, index) => `
                <div class="transaction-item">
                    <div class="transaction-info">
                        <div class="transaction-title">
                            ${t.name}
                            <span class="category-badge category-${t.category}">${t.category}</span>
                        </div>
                        <div class="transaction-meta">${formatDate(t.date)}</div>
                    </div>
                    <div class="transaction-amount">${formatRupiah(t.amount)}</div>
                    <button class="transaction-delete" onclick="deleteTransaction(${index})">Hapus</button>
                </div>
            `).reverse().join('');
        }

        function addExpense() {
            const name = document.getElementById('expenseName').value;
            const amount = parseInt(document.getElementById('expenseAmount').value);
            const category = document.getElementById('expenseCategory').value;

            if (!name || !amount || amount <= 0) {
                alert('Mohon isi semua kolom dengan benar!');
                return;
            }

            transactions.push({
                name,
                amount,
                category,
                date: new Date().toISOString()
            });

            localStorage.setItem('transactions', JSON.stringify(transactions));

            document.getElementById('expenseName').value = '';
            document.getElementById('expenseAmount').value = '';

            updateStats();
            renderTransactions();
        }

        function deleteTransaction(index) {
            if (confirm('Yakin mau hapus transaksi ini?')) {
                transactions.splice(transactions.length - 1 - index, 1);
                localStorage.setItem('transactions', JSON.stringify(transactions));
                updateStats();
                renderTransactions();
            }
        }

        document.getElementById('expenseName').addEventListener('keypress', (e) => {
            if (e.key === 'Enter') document.getElementById('expenseAmount').focus();
        });

        document.getElementById('expenseAmount').addEventListener('keypress', (e) => {
            if (e.key === 'Enter') addExpense();
        });

        updateStats();
        renderTransactions();
    </script>
</body>
</html>
