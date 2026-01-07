// ===== GLOBAL FUNCTIONS =====

/**
 * Format angka ke format Rupiah
 * @param {number} angka - Angka yang akan diformat
 * @returns {string} String dalam format Rupiah
 */
function formatRupiah(angka) {
    if (isNaN(angka)) return 'Rp 0';
    return 'Rp ' + angka.toLocaleString('id-ID');
}

/**
 * Validasi email
 * @param {string} email - Email yang akan divalidasi
 * @returns {boolean} true jika email valid
 */
function isValidEmail(email) {
    const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
    return emailRegex.test(email);
}

/**
 * Animasi scroll ke elemen
 * @param {string} selector - Selector elemen tujuan
 * @param {object} options - Opsi scroll
 */
function smoothScrollTo(selector, options = {}) {
    const target = document.querySelector(selector);
    if (target) {
        target.scrollIntoView({
            behavior: 'smooth',
            block: 'start',
            ...options
        });
    }
}

/**
 * Show notification/toast
 * @param {string} message - Pesan notifikasi
 * @param {string} type - Tipe notifikasi (success, error, warning)
 */
function showNotification(message, type = 'success') {
    // Hapus notifikasi sebelumnya
    const existingNotification = document.querySelector('.custom-notification');
    if (existingNotification) {
        existingNotification.remove();
    }

    // Buat elemen notifikasi
    const notification = document.createElement('div');
    notification.className = `custom-notification notification-${type}`;
    notification.innerHTML = `
        <div class="notification-content">
            <i class="fas fa-${type === 'success' ? 'check-circle' : type === 'error' ? 'exclamation-circle' : 'info-circle'}"></i>
            <span>${message}</span>
        </div>
    `;

    // Tambah style
    notification.style.cssText = `
        position: fixed;
        top: 20px;
        right: 20px;
        background: ${type === 'success' ? '#48bb78' : type === 'error' ? '#f56565' : '#ed8936'};
        color: white;
        padding: 15px 25px;
        border-radius: 10px;
        box-shadow: 0 5px 15px rgba(0,0,0,0.2);
        z-index: 9999;
        animation: slideInRight 0.3s ease;
        max-width: 400px;
    `;

    // Tambah keyframe animation
    const style = document.createElement('style');
    style.textContent = `
        @keyframes slideInRight {
            from { transform: translateX(100%); opacity: 0; }
            to { transform: translateX(0); opacity: 1; }
        }
        @keyframes fadeOut {
            from { opacity: 1; }
            to { opacity: 0; }
        }
        .notification-content {
            display: flex;
            align-items: center;
            gap: 12px;
            font-family: 'Poppins', sans-serif;
        }
    `;
    document.head.appendChild(style);

    // Tambah ke body
    document.body.appendChild(notification);

    // Hapus setelah 3 detik
    setTimeout(() => {
        notification.style.animation = 'fadeOut 0.3s ease';
        setTimeout(() => notification.remove(), 300);
    }, 3000);
}

// ===== ANIMATION OBSERVER =====
const observerOptions = {
    threshold: 0.1,
    rootMargin: '0px 0px -30px 0px'
};

const animationObserver = new IntersectionObserver((entries) => {
    entries.forEach(entry => {
        if (entry.isIntersecting) {
            entry.target.classList.add('animated');
            entry.target.style.opacity = '1';
            entry.target.style.transform = 'translateY(0)';
        }
    });
}, observerOptions);

// ===== DOM READY FUNCTION =====
document.addEventListener('DOMContentLoaded', function() {
    // ===== SMOOTH SCROLL =====
    document.querySelectorAll('a[href^="#"]').forEach(anchor => {
        anchor.addEventListener('click', function(e) {
            e.preventDefault();
            const targetId = this.getAttribute('href');
            if (targetId !== '#') {
                smoothScrollTo(targetId);
            }
        });
    });

    // ===== ANIMATE ELEMENTS ON SCROLL =====
    document.querySelectorAll('.card, .main-stat, .principle, .step').forEach((element, index) => {
        element.style.opacity = '0';
        element.style.transform = 'translateY(20px)';
        element.style.transition = `all 0.5s ease ${index * 0.1}s`;
        animationObserver.observe(element);
    });

    // ===== FAQ TOGGLE =====
    document.querySelectorAll('.faq-question').forEach(question => {
        question.addEventListener('click', function() {
            const faqItem = this.closest('.faq-item');
            const isActive = faqItem.classList.contains('active');

            // Tutup semua FAQ lainnya
            document.querySelectorAll('.faq-item').forEach(item => {
                if (item !== faqItem) {
                    item.classList.remove('active');
                }
            });

            // Toggle FAQ yang diklik
            faqItem.classList.toggle('active', !isActive);
        });
    });

    // ===== NEWSLETTER FORM =====
    const newsletterForm = document.querySelector('.newsletter-form');
    if (newsletterForm) {
        newsletterForm.addEventListener('submit', async function(e) {
            e.preventDefault();

            const emailInput = this.querySelector('.newsletter-input');
            const submitButton = this.querySelector('.newsletter-button');
            const email = emailInput.value.trim();

            // Validasi
            if (!email) {
                showNotification('Mohon masukkan email', 'error');
                return;
            }

            if (!isValidEmail(email)) {
                showNotification('Format email tidak valid', 'error');
                return;
            }

            // Simpan button state
            const originalText = submitButton.innerHTML;
            submitButton.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Memproses...';
            submitButton.disabled = true;

            try {
                // Simpan ke localStorage (simulasi)
                let subscribers = JSON.parse(localStorage.getItem('newsletter_subscribers') || '[]');
                if (!subscribers.includes(email)) {
                    subscribers.push(email);
                    localStorage.setItem('newsletter_subscribers', JSON.stringify(subscribers));
                }

                // Reset form
                emailInput.value = '';

                // Tampilkan notifikasi
                showNotification('Terima kasih! Email berhasil didaftarkan.', 'success');

                // Ubah tampilan button
                submitButton.innerHTML = '<i class="fas fa-check"></i> Terdaftar!';
                submitButton.style.background = '#48bb78';

                // Kembalikan ke state semula setelah 2 detik
                setTimeout(() => {
                    submitButton.innerHTML = originalText;
                    submitButton.style.background = '';
                    submitButton.disabled = false;
                }, 2000);

            } catch (error) {
                console.error('Error:', error);
                showNotification('Terjadi kesalahan. Silakan coba lagi.', 'error');
                submitButton.innerHTML = originalText;
                submitButton.disabled = false;
            }
        });
    }

    // ===== SIMULASI NABUNG =====
    const simulasiForm = document.querySelector('.calculator');
    if (simulasiForm) {
        const uangJajanInput = document.getElementById('uangJajan');
        const jumlahNabungInput = document.getElementById('jumlahNabung');

        // Hitung saat form submit
        simulasiForm.addEventListener('submit', function(e) {
            e.preventDefault();
            hitungNabung();
        });

        // Hitung saat Enter ditekan
        [uangJajanInput, jumlahNabungInput].forEach(input => {
            input?.addEventListener('keypress', function(e) {
                if (e.key === 'Enter') {
                    hitungNabung();
                }
            });
        });
    }

    // ===== BUDGET CALCULATOR =====
    const budgetForm = document.querySelector('.budget-setup');
    if (budgetForm) {
        const totalIncomeInput = document.getElementById('totalIncome');

        budgetForm.addEventListener('submit', function(e) {
            e.preventDefault();
            calculateBudget();
        });

        totalIncomeInput?.addEventListener('keypress', function(e) {
            if (e.key === 'Enter') {
                calculateBudget();
            }
        });
    }

    // ===== TIPS CHECKLIST =====
    const tipItems = document.querySelectorAll('.tip-item');
    if (tipItems.length > 0) {
        // Load checked items dari localStorage
        const checkedTips = JSON.parse(localStorage.getItem('checked_tips') || '[]');
        tipItems.forEach((item, index) => {
            if (checkedTips.includes(index)) {
                item.classList.add('checked');
            }

            item.addEventListener('click', function() {
                const index = Array.from(tipItems).indexOf(this);
                let checkedTips = JSON.parse(localStorage.getItem('checked_tips') || '[]');

                if (this.classList.contains('checked')) {
                    // Hapus dari checklist
                    checkedTips = checkedTips.filter(i => i !== index);
                    this.classList.remove('checked');
                } else {
                    // Tambah ke checklist
                    checkedTips.push(index);
                    this.classList.add('checked');
                }

                localStorage.setItem('checked_tips', JSON.stringify(checkedTips));
                updateTipsProgress();
            });
        });

        updateTipsProgress();
    }

    // ===== EXPENSE TRACKER =====
    if (window.location.pathname.includes('tracker') || document.querySelector('.tracker-form')) {
        initializeExpenseTracker();
    }

    // ===== SOCIAL SHARE =====
    document.querySelectorAll('.social-links a').forEach(link => {
        link.addEventListener('click', function(e) {
            if (!this.getAttribute('href') || this.getAttribute('href') === '#') {
                e.preventDefault();
                const platform = this.querySelector('i').className;
                let shareUrl = '';
                let text = 'Cara Ngatur Duit Jajan - Panduan Lengkap Biar Uang Nggak Cepat Habis & Bisa Nabung';

                if (platform.includes('instagram')) {
                    shareUrl = 'https://www.instagram.com/';
                } else if (platform.includes('tiktok')) {
                    shareUrl = 'https://www.tiktok.com/';
                } else if (platform.includes('youtube')) {
                    shareUrl = 'https://www.youtube.com/';
                } else if (platform.includes('whatsapp')) {
                    shareUrl = `https://wa.me/?text=${encodeURIComponent(text + ' ' + window.location.href)}`;
                }

                if (shareUrl) {
                    window.open(shareUrl, '_blank');
                }
            }
        });
    });

    // ===== BACK TO TOP BUTTON =====
    const backToTopButton = document.createElement('button');
    backToTopButton.innerHTML = '<i class="fas fa-arrow-up"></i>';
    backToTopButton.style.cssText = `
        position: fixed;
        bottom: 30px;
        right: 30px;
        width: 50px;
        height: 50px;
        background: linear-gradient(135deg, #667eea, #764ba2);
        color: white;
        border: none;
        border-radius: 50%;
        cursor: pointer;
        display: none;
        align-items: center;
        justify-content: center;
        font-size: 1.2rem;
        box-shadow: 0 4px 15px rgba(0,0,0,0.2);
        z-index: 1000;
        transition: all 0.3s ease;
    `;

    backToTopButton.addEventListener('mouseenter', function() {
        this.style.transform = 'scale(1.1)';
    });

    backToTopButton.addEventListener('mouseleave', function() {
        this.style.transform = 'scale(1)';
    });

    backToTopButton.addEventListener('click', function() {
        window.scrollTo({ top: 0, behavior: 'smooth' });
    });

    document.body.appendChild(backToTopButton);

    // Tampilkan/tutup button berdasarkan scroll
    window.addEventListener('scroll', function() {
        if (window.pageYOffset > 300) {
            backToTopButton.style.display = 'flex';
        } else {
            backToTopButton.style.display = 'none';
        }
    });

    // ===== DARK/LIGHT MODE TOGGLE =====
    const darkModeToggle = document.createElement('button');
    darkModeToggle.innerHTML = '<i class="fas fa-moon"></i>';
    darkModeToggle.title = 'Toggle Dark Mode';
    darkModeToggle.style.cssText = `
        position: fixed;
        bottom: 90px;
        right: 30px;
        width: 50px;
        height: 50px;
        background: linear-gradient(135deg, #667eea, #764ba2);
        color: white;
        border: none;
        border-radius: 50%;
        cursor: pointer;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.2rem;
        box-shadow: 0 4px 15px rgba(0,0,0,0.2);
        z-index: 1000;
        transition: all 0.3s ease;
    `;

    // Load dark mode preference
    const isDarkMode = localStorage.getItem('darkMode') === 'true';
    if (isDarkMode) {
        document.body.classList.add('dark-mode');
        darkModeToggle.innerHTML = '<i class="fas fa-sun"></i>';
    }

    darkModeToggle.addEventListener('click', function() {
        document.body.classList.toggle('dark-mode');
        const isDark = document.body.classList.contains('dark-mode');
        localStorage.setItem('darkMode', isDark);
        this.innerHTML = isDark ? '<i class="fas fa-sun"></i>' : '<i class="fas fa-moon"></i>';
    });

    document.body.appendChild(darkModeToggle);

    // ===== ADD DARK MODE STYLES =====
    const darkModeStyles = `
        <style>
            body.dark-mode {
                background-color: #1a1a2e;
                color: #e0e0e0;
            }

            body.dark-mode .intro,
            body.dark-mode .content-section,
            body.dark-mode .faq-section,
            body.dark-mode .content-box,
            body.dark-mode .main-stat,
            body.dark-mode .card,
            body.dark-mode .principle,
            body.dark-mode .step,
            body.dark-mode .tip-item,
            body.dark-mode .result-card,
            body.dark-mode .budget-card,
            body.dark-mode .summary-card {
                background-color: #16213e;
                color: #e0e0e0;
                border-color: #0f3460;
            }

            body.dark-mode .intro p,
            body.dark-mode .step-content p,
            body.dark-mode .principle p,
            body.dark-mode .mistake p,
            body.dark-mode .card p,
            body.dark-mode .faq-answer,
            body.dark-mode .tip-item p {
                color: #b0b0b0;
            }

            body.dark-mode h1,
            body.dark-mode h2,
            body.dark-mode h3,
            body.dark-mode h4,
            body.dark-mode .section-title,
            body.dark-mode .faq-question {
                color: #ffffff;
            }
        </style>
    `;

    document.head.insertAdjacentHTML('beforeend', darkModeStyles);
});

// ===== SIMULASI NABUNG FUNCTIONS =====
function hitungNabung() {
    const uangJajan = parseFloat(document.getElementById('uangJajan')?.value) || 0;
    const jumlahNabung = parseFloat(document.getElementById('jumlahNabung')?.value) || 0;

    // Validasi
    if (!uangJajan || !jumlahNabung) {
        showNotification('Mohon isi semua kolom!', 'error');
        return;
    }

    if (jumlahNabung > uangJajan) {
        showNotification('Jumlah yang disisihkan tidak boleh lebih besar dari uang jajan!', 'error');
        return;
    }

    // Hitung persentase
    const persentase = ((jumlahNabung / uangJajan) * 100).toFixed(1);

    // Hitung per periode
    const week = jumlahNabung * 7;
    const month = jumlahNabung * 30;
    const sixMonths = jumlahNabung * 180;
    const year = jumlahNabung * 365;

    // Update tampilan
    const weekEl = document.getElementById('week');
    const monthEl = document.getElementById('month');
    const sixMonthsEl = document.getElementById('sixMonths');
    const yearEl = document.getElementById('year');

    if (weekEl) weekEl.textContent = formatRupiah(week);
    if (monthEl) monthEl.textContent = formatRupiah(month);
    if (sixMonthsEl) sixMonthsEl.textContent = formatRupiah(sixMonths);
    if (yearEl) yearEl.textContent = formatRupiah(year);

    // Tampilkan hasil
    const resultsDiv = document.getElementById('results');
    if (resultsDiv) {
        resultsDiv.classList.add('show');
        smoothScrollTo('#results');
    }

    // Simpan ke localStorage
    const simulasiData = {
        uangJajan,
        jumlahNabung,
        persentase,
        timestamp: new Date().toISOString()
    };
    localStorage.setItem('last_simulasi', JSON.stringify(simulasiData));

    showNotification(`Berhasil! Kamu bisa nabung ${persentase}% dari uang jajan.`, 'success');
}

// ===== BUDGET CALCULATOR FUNCTIONS =====
function calculateBudget() {
    const totalIncome = parseInt(document.getElementById('totalIncome')?.value) || 0;

    if (!totalIncome || totalIncome <= 0) {
        showNotification('Mohon masukkan jumlah uang jajan yang valid!', 'error');
        return;
    }

    const needs = Math.round(totalIncome * 0.5);
    const wants = Math.round(totalIncome * 0.3);
    const savings = Math.round(totalIncome * 0.2);

    // Update tampilan
    const needsValueEl = document.getElementById('needsValue');
    const wantsValueEl = document.getElementById('wantsValue');
    const savingsValueEl = document.getElementById('savingsValue');

    if (needsValueEl) needsValueEl.textContent = formatRupiah(needs);
    if (wantsValueEl) wantsValueEl.textContent = formatRupiah(wants);
    if (savingsValueEl) savingsValueEl.textContent = formatRupiah(savings);

    // Tampilkan hasil
    const resultDiv = document.getElementById('budgetResult');
    if (resultDiv) {
        resultDiv.classList.add('show');
        smoothScrollTo('#budgetResult');
    }

    // Simpan ke localStorage
    const budgetData = {
        totalIncome,
        needs,
        wants,
        savings,
        timestamp: new Date().toISOString()
    };
    localStorage.setItem('last_budget', JSON.stringify(budgetData));

    showNotification('Budget berhasil dihitung!', 'success');
}

// ===== TIPS PROGRESS FUNCTIONS =====
function updateTipsProgress() {
    const tipItems = document.querySelectorAll('.tip-item');
    const checkedCount = document.querySelectorAll('.tip-item.checked').length;
    const totalTips = tipItems.length;
    const percentage = Math.round((checkedCount / totalTips) * 100);

    const progressFill = document.getElementById('progressFill');
    const progressText = document.getElementById('progressText');

    if (progressFill) {
        progressFill.style.width = percentage + '%';
        progressFill.textContent = percentage + '%';
    }

    if (progressText) {
        if (percentage === 0) {
            progressText.textContent = 'Klik yang udah kamu lakuin!';
        } else if (percentage < 50) {
            progressText.textContent = 'Oke nih! Lanjut yang lain! 💪';
        } else if (percentage < 100) {
            progressText.textContent = 'Mantep! Udah di jalur yang bener! 🔥';
        } else {
            progressText.textContent = '🎉 Perfect! Kamu udah jago ngatur duit! 🏆';
        }
    }
}

// ===== EXPENSE TRACKER FUNCTIONS =====
function initializeExpenseTracker() {
    // Inisialisasi data dari localStorage
    let expenses = JSON.parse(localStorage.getItem('expenses')) || [];

    // Update tampilan
    updateExpenseDisplay(expenses);

    // Handle form submission
    const expenseForm = document.querySelector('.tracker-form');
    if (expenseForm) {
        expenseForm.addEventListener('submit', function(e) {
            e.preventDefault();
            addExpense(expenses);
        });
    }

    // Load last data jika ada
    loadLastExpenseData();
}

function loadLastExpenseData() {
    const lastExpense = JSON.parse(localStorage.getItem('last_expense'));
    if (lastExpense) {
        document.getElementById('expenseCategory').value = lastExpense.category || 'makan';
    }
}

function addExpense(expenses) {
    const date = document.getElementById('expenseDate')?.value;
    const category = document.getElementById('expenseCategory')?.value;
    const description = document.getElementById('expenseDescription')?.value.trim();
    const amount = parseInt(document.getElementById('expenseAmount')?.value) || 0;

    // Validasi
    if (!date || !description || !amount || amount <= 0) {
        showNotification('Mohon lengkapi semua data dengan benar!', 'error');
        return;
    }

    // Buat expense object
    const expense = {
        id: Date.now(),
        date: date,
        category: category,
        description: description,
        amount: amount,
        timestamp: new Date().toISOString()
    };

    // Tambah ke array
    expenses.push(expense);

    // Simpan ke localStorage
    localStorage.setItem('expenses', JSON.stringify(expenses));
    localStorage.setItem('last_expense', JSON.stringify({ category }));

    // Reset form
    document.getElementById('expenseDescription').value = '';
    document.getElementById('expenseAmount').value = '';
    document.getElementById('expenseDate').value = new Date().toISOString().split('T')[0];

    // Update tampilan
    updateExpenseDisplay(expenses);

    showNotification('Pengeluaran berhasil ditambahkan!', 'success');
}

function updateExpenseDisplay(expenses) {
    const today = new Date().toDateString();
    const thisMonth = new Date().getMonth();
    const thisYear = new Date().getFullYear();

    let todayTotal = 0;
    let monthTotal = 0;
    let categoryCount = {};

    // Hitung statistik
    expenses.forEach(expense => {
        const expenseDate = new Date(expense.date);

        // Total hari ini
        if (expenseDate.toDateString() === today) {
            todayTotal += expense.amount;
        }

        // Total bulan ini
        if (expenseDate.getMonth() === thisMonth && expenseDate.getFullYear() === thisYear) {
            monthTotal += expense.amount;
        }

        // Hitung per kategori
        categoryCount[expense.category] = (categoryCount[expense.category] || 0) + expense.amount;
    });

    // Update ringkasan
    const todayTotalEl = document.getElementById('todayTotal');
    const monthTotalEl = document.getElementById('monthTotal');
    const topCategoryEl = document.getElementById('topCategory');

    if (todayTotalEl) todayTotalEl.textContent = formatRupiah(todayTotal);
    if (monthTotalEl) monthTotalEl.textContent = formatRupiah(monthTotal);

    // Cari kategori dengan pengeluaran terbanyak
    let topCategory = '-';
    let maxAmount = 0;
    for (const [category, amount] of Object.entries(categoryCount)) {
        if (amount > maxAmount) {
            maxAmount = amount;
            topCategory = getCategoryName(category);
        }
    }

    if (topCategoryEl) topCategoryEl.textContent = topCategory;

    // Tampilkan tabel
    displayExpenseTable(expenses);
}

function getCategoryName(category) {
    const categories = {
        'makan': 'Makan & Minum',
        'transport': 'Transportasi',
        'hiburan': 'Hiburan',
        'belanja': 'Belanja',
        'lainnya': 'Lainnya'
    };
    return categories[category] || category;
}

function displayExpenseTable(expenses) {
    const expenseTable = document.getElementById('expenseTable');
    if (!expenseTable) return;

    if (expenses.length === 0) {
        expenseTable.innerHTML = `
            <p style="text-align: center; color: #888; padding: 20px;">
                Belum ada data pengeluaran. Mulai tambah pengeluaran pertama Anda.
            </p>
        `;
        return;
    }

    // Urutkan berdasarkan tanggal terbaru
    expenses.sort((a, b) => new Date(b.date) - new Date(a.date));

    let tableHTML = `
        <div class="table-responsive">
            <table style="width: 100%; border-collapse: collapse;">
                <thead>
                    <tr style="background: #667eea; color: white;">
                        <th style="padding: 15px; text-align: left;">Tanggal</th>
                        <th style="padding: 15px; text-align: left;">Kategori</th>
                        <th style="padding: 15px; text-align: left;">Deskripsi</th>
                        <th style="padding: 15px; text-align: left;">Jumlah</th>
                        <th style="padding: 15px; text-align: left;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
    `;

    expenses.forEach(expense => {
        tableHTML += `
            <tr style="border-bottom: 1px solid #eee;">
                <td style="padding: 15px;">${expense.date}</td>
                <td style="padding: 15px;">
                    <span class="category-badge" style="
                        background: ${getCategoryColor(expense.category)};
                        color: white;
                        padding: 4px 12px;
                        border-radius: 20px;
                        font-size: 0.85rem;
                    ">
                        ${getCategoryName(expense.category)}
                    </span>
                </td>
                <td style="padding: 15px;">${expense.description}</td>
                <td style="padding: 15px; font-weight: bold; color: #e74c3c;">
                    ${formatRupiah(expense.amount)}
                </td>
                <td style="padding: 15px;">
                    <button onclick="deleteExpense(${expense.id})"
                            class="delete-btn">
                        <i class="fas fa-trash"></i> Hapus
                    </button>
                </td>
            </tr>
        `;
    });

    tableHTML += `
                </tbody>
            </table>
        </div>
        <div style="margin-top: 20px; text-align: right;">
            <button onclick="clearAllExpenses()"
                    class="clear-all-btn">
                <i class="fas fa-trash-alt"></i> Hapus Semua Data
            </button>
        </div>
    `;

    // Tambah style untuk button
    const buttonStyles = `
        <style>
            .delete-btn {
                background: #e74c3c;
                color: white;
                border: none;
                padding: 8px 15px;
                border-radius: 5px;
                cursor: pointer;
                font-family: 'Poppins', sans-serif;
                font-size: 0.9rem;
                transition: all 0.3s;
                display: flex;
                align-items: center;
                gap: 8px;
            }
            .delete-btn:hover {
                background: #c0392b;
                transform: translateY(-2px);
            }
            .clear-all-btn {
                background: #95a5a6;
                color: white;
                border: none;
                padding: 12px 25px;
                border-radius: 5px;
                cursor: pointer;
                font-family: 'Poppins', sans-serif;
                font-size: 1rem;
                transition: all 0.3s;
                display: inline-flex;
                align-items: center;
                gap: 10px;
            }
            .clear-all-btn:hover {
                background: #7f8c8d;
                transform: translateY(-2px);
            }
        </style>
    `;

    expenseTable.innerHTML = buttonStyles + tableHTML;
}

function getCategoryColor(category) {
    const colors = {
        'makan': '#4CAF50',
        'transport': '#2196F3',
        'hiburan': '#FF9800',
        'belanja': '#9C27B0',
        'lainnya': '#795548'
    };
    return colors[category] || '#607D8B';
}

// Fungsi global untuk menghapus expense
window.deleteExpense = function(id) {
    if (confirm('Apakah Anda yakin ingin menghapus pengeluaran ini?')) {
        let expenses = JSON.parse(localStorage.getItem('expenses') || '[]');
        expenses = expenses.filter(expense => expense.id !== id);
        localStorage.setItem('expenses', JSON.stringify(expenses));
        updateExpenseDisplay(expenses);
        showNotification('Pengeluaran berhasil dihapus!', 'success');
    }
};

// Fungsi global untuk menghapus semua expenses
window.clearAllExpenses = function() {
    if (confirm('Apakah Anda yakin ingin menghapus semua data pengeluaran?')) {
        localStorage.removeItem('expenses');
        updateExpenseDisplay([]);
        showNotification('Semua data berhasil dihapus!', 'success');
    }
};

// ===== EXPORT DATA FUNCTIONS =====
function exportExpensesToCSV() {
    const expenses = JSON.parse(localStorage.getItem('expenses') || '[]');
    if (expenses.length === 0) {
        showNotification('Tidak ada data untuk diekspor', 'warning');
        return;
    }

    let csvContent = "Tanggal,Kategori,Deskripsi,Jumlah\n";

    expenses.forEach(expense => {
        csvContent += `"${expense.date}","${getCategoryName(expense.category)}","${expense.description}","${expense.amount}"\n`;
    });

    const blob = new Blob([csvContent], { type: 'text/csv;charset=utf-8;' });
    const link = document.createElement("a");
    const url = URL.createObjectURL(blob);

    link.setAttribute("href", url);
    link.setAttribute("download", `pengeluaran_${new Date().toISOString().split('T')[0]}.csv`);
    link.style.visibility = 'hidden';

    document.body.appendChild(link);
    link.click();
    document.body.removeChild(link);

    showNotification('Data berhasil diekspor ke CSV!', 'success');
}

// ===== PAGE LOAD EFFECTS =====
window.addEventListener('load', function() {
    // Add loading animation
    document.body.classList.add('loaded');

    // Check if user is returning
    const lastVisit = localStorage.getItem('last_visit');
    const now = new Date().toISOString();

    if (!lastVisit) {
        // First time visitor
        showNotification('Selamat datang! Mari mulai belajar mengatur keuangan 💰', 'success');
    }

    localStorage.setItem('last_visit', now);
});

// ===== ERROR HANDLING =====
window.addEventListener('error', function(e) {
    console.error('Global error:', e.error);
    // You can send this to analytics service
});

// ===== OFFLINE DETECTION =====
window.addEventListener('online', function() {
    showNotification('Koneksi internet kembali tersedia', 'success');
});

window.addEventListener('offline', function() {
    showNotification('Anda sedang offline. Beberapa fitur mungkin terbatas.', 'warning');
});
