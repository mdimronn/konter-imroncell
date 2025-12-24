<?php
// File: index.php
require 'koneksi.php';

// Ambil data produk dari database
 $query_products = mysqli_query($conn, "SELECT * FROM products ORDER BY category ASC, price ASC");
 $products = [];
while($row = mysqli_fetch_assoc($query_products)) {
    $products[] = $row;
}

// Ambil 5 transaksi terakhir untuk dashboard
 $query_history = mysqli_query($conn, "SELECT * FROM transactions ORDER BY id DESC LIMIT 5");
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Konter PHP - Database</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <script src="https://unpkg.com/@phosphor-icons/web"></script>
    <style>
        :root {
            --primary: #2563eb;
            --bg-body: #f1f5f9;
            --bg-card: #ffffff;
            --text-main: #0f172a;
            --border: #e2e8f0;
        }
        * { box-sizing: border-box; margin: 0; padding: 0; font-family: 'Inter', sans-serif; }
        body { background: var(--bg-body); color: var(--text-main); display: flex; min-height: 100vh; }
        
        /* Sidebar */
        aside { width: 250px; background: white; border-right: 1px solid var(--border); padding: 1.5rem; display: flex; flex-direction: column; }
        .brand { font-size: 1.5rem; font-weight: 700; color: var(--primary); margin-bottom: 2rem; display: flex; align-items: center; gap: 0.5rem; }
        .menu-item { padding: 0.8rem; cursor: pointer; border-radius: 0.5rem; margin-bottom: 0.5rem; display: flex; align-items: center; gap: 0.8rem; }
        .menu-item:hover, .menu-item.active { background: #eff6ff; color: var(--primary); }

        /* Main Content */
        main { flex: 1; padding: 2rem; overflow-y: auto; }
        .grid-container { display: grid; grid-template-columns: 2fr 1fr; gap: 2rem; }
        @media (max-width: 900px) { .grid-container { grid-template-columns: 1fr; } }

        /* Cards */
        .card { background: white; padding: 1.5rem; border-radius: 1rem; border: 1px solid var(--border); margin-bottom: 1.5rem; box-shadow: 0 2px 4px rgba(0,0,0,0.05); }
        
        /* Products */
        .tabs { display: flex; gap: 1rem; margin-bottom: 1rem; border-bottom: 1px solid var(--border); }
        .tab { padding: 0.5rem 1rem; cursor: pointer; border-bottom: 2px solid transparent; }
        .tab.active { border-color: var(--primary); color: var(--primary); font-weight: 600; }
        
        .product-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(160px, 1fr)); gap: 1rem; }
        .product-card { border: 1px solid var(--border); padding: 1rem; border-radius: 0.75rem; text-align: center; cursor: pointer; transition: 0.2s; }
        .product-card:hover { border-color: var(--primary); transform: translateY(-2px); }
        .p-price { font-weight: 700; color: var(--primary); margin-top: 0.5rem; }
        
        /* Cart & Form */
        input { width: 100%; padding: 0.75rem; border: 1px solid var(--border); border-radius: 0.5rem; margin-bottom: 0.5rem; }
        .cart-list { max-height: 300px; overflow-y: auto; margin: 1rem 0; border-top: 1px solid var(--border); }
        .cart-item { display: flex; justify-content: space-between; padding: 0.8rem 0; border-bottom: 1px dashed var(--border); }
        .btn { width: 100%; padding: 0.8rem; background: var(--primary); color: white; border: none; border-radius: 0.5rem; cursor: pointer; font-weight: 600; }
        .btn:hover { background: #1d4ed8; }
        
        /* Table */
        table { width: 100%; border-collapse: collapse; margin-top: 1rem; }
        th, td { padding: 0.8rem; text-align: left; border-bottom: 1px solid var(--border); }
        th { background: #f8fafc; }
        
        .operator-badge { display: inline-block; padding: 0.2rem 0.6rem; background: #e2e8f0; border-radius: 1rem; font-size: 0.8rem; font-weight: 600; margin-top: 0.5rem; }
    </style>
</head>
<body>

    <aside>
        <div class="brand"><i class="ph ph-storefront"></i> KonterDB</div>
        <div class="menu-item active"><i class="ph ph-cash-register"></i> Kasir</div>
        <!-- Link ke halaman riwayat jika dibuat terpisah, atau scroll ke bawah -->
        <a href="#history-section" style="text-decoration: none; color: inherit;">
            <div class="menu-item"><i class="ph ph-clock-counter-clockwise"></i> Riwayat Transaksi</div>
        </a>
    </aside>

    <main>
        <div class="grid-container">
            
            <!-- Kolom Kiri: Input & Produk -->
            <div>
                <!-- Input Nomor HP -->
                <div class="card">
                    <label>Nomor Pelanggan</label>
                    <input type="tel" id="phone-input" placeholder="08..." oninput="detectOperator()">
                    <div id="operator-display" class="operator-badge hidden">Operator: -</div>
                </div>

                <!-- Pilihan Produk -->
                <div class="card">
                    <div class="tabs">
                        <div class="tab active" onclick="filterCat('pulsa', this)">Pulsa</div>
                        <div class="tab" onclick="filterCat('data', this)">Paket Data</div>
                        <div class="tab" onclick="filterCat('aksesoris', this)">Aksesoris</div>
                    </div>
                    <div class="product-grid" id="product-list">
                        <!-- Produk dirender via JS dari PHP Array -->
                    </div>
                </div>
            </div>

            <!-- Kolom Kanan: Keranjang & Checkout -->
            <div>
                <div class="card" style="position: sticky; top: 2rem;">
                    <h3>Keranjang</h3>
                    <div class="cart-list" id="cart-list">
                        <p style="text-align:center; color:#64748b;">Kosong</p>
                    </div>
                    <div style="display:flex; justify-content:space-between; font-weight:bold; font-size:1.2rem; margin-bottom:1rem;">
                        <span>Total</span>
                        <span id="total-display">Rp 0</span>
                    </div>
                    <button class="btn" onclick="openModal()">Bayar</button>
                </div>
            </div>
        </div>

        <!-- Bagian Riwayat -->
        <div id="history-section">
            <div class="card">
                <h3>Riwayat Transaksi Terakhir</h3>
                <table>
                    <thead>
                        <tr>
                            <th>Tanggal</th>
                            <th>Item</th>
                            <th>No. HP</th>
                            <th>Total</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while($row = mysqli_fetch_assoc($query_history)): ?>
                        <?php 
                            $items = json_decode($row['items'], true);
                            $itemNames = array_column($items, 'name');
                            $summary = implode(', ', $itemNames);
                            if(count($itemNames) > 1) $summary = $itemNames[0] . ' (+'.(count($itemNames)-1).')';
                        ?>
                        <tr>
                            <td><?= date('d/m/Y H:i', strtotime($row['transaction_date'])) ?></td>
                            <td><?= htmlspecialchars($summary) ?></td>
                            <td><?= $row['phone_number'] ? $row['phone_number'] : '-' ?></td>
                            <td>Rp <?= number_format($row['total_price'], 0, ',', '.') ?></td>
                        </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </main>

    <!-- Modal Pembayaran -->
    <div id="checkout-modal" style="display:none; position:fixed; top:0; left:0; width:100%; height:100%; background:rgba(0,0,0,0.5); justify-content:center; align-items:center; z-index:1000;">
        <div style="background:white; padding:2rem; border-radius:1rem; width:300px;">
            <h3>Pembayaran</h3>
            <p>Total: <b id="modal-total">Rp 0</b></p>
            <input type="number" id="pay-amount" placeholder="Uang Tunai" oninput="calcChange()">
            <p>Kembalian: <b id="modal-change">Rp 0</b></p>
            <br>
            <button class="btn" onclick="submitTransaction()">Proses</button>
            <button class="btn" style="background:#94a3b8; margin-top:0.5rem;" onclick="document.getElementById('checkout-modal').style.display='none'">Batal</button>
        </div>
    </div>

    <!-- Script Logika -->
    <script>
        // Data Produk dari PHP
        const dbProducts = <?php echo json_encode($products); ?>;
        let cart = [];
        let currentCat = 'pulsa';
        let currentPhone = '';

        // Fungsi Rupiah
        const formatRp = (num) => 'Rp ' + num.toLocaleString('id-ID');

        // Deteksi Operator Sederhana
        function detectOperator() {
            const val = document.getElementById('phone-input').value;
            currentPhone = val;
            const badge = document.getElementById('operator-display');
            if(val.length < 4) {
                badge.classList.add('hidden');
                return;
            }
            const pre = val.substring(0,4);
            let op = 'Unknown';
            if(['0811','0812','0813','0852'].includes(pre)) op = 'Telkomsel';
            if(['0814','0815','0856','0858'].includes(pre)) op = 'Indosat';
            if(['0817','0818','0877'].includes(pre)) op = 'XL';
            
            badge.textContent = op;
            badge.classList.remove('hidden');
        }

        // Render Produk
        function renderProducts() {
            const container = document.getElementById('product-list');
            container.innerHTML = '';
            const filtered = dbProducts.filter(p => p.category === currentCat);
            
            filtered.forEach(p => {
                const div = document.createElement('div');
                div.className = 'product-card';
                div.innerHTML = `
                    <div style="font-size:1.5rem; color:var(--primary); margin-bottom:0.5rem;">
                        ${p.category === 'aksesoris' ? '<i class="ph ph-package"></i>' : '<i class="ph ph-lightning"></i>'}
                    </div>
                    <div style="font-weight:600;">${p.name}</div>
                    <div class="p-price">${formatRp(p.price)}</div>
                `;
                div.onclick = () => addToCart(p);
                container.appendChild(div);
            });
        }

        function filterCat(cat, el) {
            currentCat = cat;
            document.querySelectorAll('.tab').forEach(t => t.classList.remove('active'));
            el.classList.add('active');
            renderProducts();
        }

        // Cart Logic
        function addToCart(product) {
            // Validasi nomor HP jika bukan aksesoris
            if(product.category !== 'aksesoris' && currentPhone.length < 10) {
                alert("Masukkan nomor HP yang valid untuk transaksi Pulsa/Data!");
                return;
            }
            
            // Cek duplikasi nomor untuk produk pulsa/data
            if(product.category !== 'aksesoris') {
                const exist = cart.find(i => i.id == product.id && i.phone == currentPhone);
                if(exist) return alert("Item ini untuk nomor ini sudah ada di keranjang.");
            }

            cart.push({
                id: product.id,
                name: product.name,
                price: parseFloat(product.price),
                phone: (product.category === 'aksesoris') ? '' : currentPhone
            });
            renderCart();
        }

        function removeFromCart(index) {
            cart.splice(index, 1);
            renderCart();
        }

        function renderCart() {
            const list = document.getElementById('cart-list');
            list.innerHTML = '';
            let total = 0;

            if(cart.length === 0) {
                list.innerHTML = '<p style="text-align:center; color:#64748b;">Kosong</p>';
            } else {
                cart.forEach((item, idx) => {
                    total += item.price;
                    list.innerHTML += `
                        <div class="cart-item">
                            <div>
                                <b>${item.name}</b><br>
                                <small>${item.phone || 'Umum'}</small>
                            </div>
                            <div>
                                <div>${formatRp(item.price)}</div>
                                <small onclick="removeFromCart(${idx})" style="color:red; cursor:pointer;">Hapus</small>
                            </div>
                        </div>
                    `;
                });
            }
            document.getElementById('total-display').innerText = formatRp(total);
            document.getElementById('modal-total').innerText = formatRp(total);
        }

        // Checkout Logic
        function openModal() {
            if(cart.length === 0) return alert("Keranjang kosong!");
            document.getElementById('checkout-modal').style.display = 'flex';
            document.getElementById('pay-amount').value = '';
            document.getElementById('modal-change').innerText = 'Rp 0';
            document.getElementById('pay-amount').focus();
        }

        function calcChange() {
            const total = cart.reduce((a, b) => a + b.price, 0);
            const pay = parseFloat(document.getElementById('pay-amount').value) || 0;
            document.getElementById('modal-change').innerText = formatRp(pay - total);
        }

        // Mengirim Data ke Backend (proses_transaksi.php)
        function submitTransaction() {
            const total = cart.reduce((a, b) => a + b.price, 0);
            const pay = parseFloat(document.getElementById('pay-amount').value) || 0;

            if(pay < total) return alert("Uang kurang!");

            // Ambil nomor HP utama (jika ada)
            const mainPhone = cart.find(i => i.phone !== '') ? cart.find(i => i.phone !== '').phone : '';

            // Data yang dikirim
            const data = {
                phone_number: mainPhone,
                items: JSON.stringify(cart),
                total_price: total,
                paid_amount: pay,
                change_amount: pay - total
            };

            fetch('proses_transaksi.php', {
                method: 'POST',
                headers: {'Content-Type': 'application/json'},
                body: JSON.stringify(data)
            })
            .then(res => res.json())
            .then(response => {
                if(response.status === 'success') {
                    alert("Transaksi Berhasil!");
                    location.reload(); // Reload halaman untuk update riwayat dan reset keranjang
                } else {
                    alert("Gagal: " + response.message);
                }
            })
            .catch(err => alert("Error koneksi database"));
        }

        // Init
        renderProducts();
    </script>
</body>
</html>