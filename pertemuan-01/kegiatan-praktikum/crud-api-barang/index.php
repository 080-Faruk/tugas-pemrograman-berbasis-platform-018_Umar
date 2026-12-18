<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>InventoriPro — Sistem Data Barang</title>

    <!-- Google Fonts: Plus Jakarta Sans & JetBrains Mono -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=JetBrains+Mono:wght@500;600&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <!-- Bootstrap 5.3.3 & Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <style>
        :root {
            --bg-top: #eef2ff;
            --bg-base: #f8fafc;
            --surface: #ffffff;
            --surface-soft: #f1f5f9;
            --indigo: #4f46e5;
            --indigo-dark: #3730a3;
            --cyan: #06b6d4;
            --text-dark: #0f172a;
            --text-muted: #64748b;
            --line: #e2e8f0;
        }

        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background:
                radial-gradient(circle at 10% 0%, rgba(79, 70, 229, 0.12), transparent 36%),
                radial-gradient(circle at 90% 8%, rgba(6, 182, 212, 0.11), transparent 34%),
                linear-gradient(180deg, var(--bg-top) 0%, var(--bg-base) 260px, var(--bg-base) 100%);
            color: var(--text-dark);
            min-height: 100vh;
            -webkit-font-smoothing: antialiased;
        }

        .mono {
            font-family: 'JetBrains Mono', monospace;
        }

        /* Navbar */
        .top-nav {
            background: rgba(255, 255, 255, 0.82);
            backdrop-filter: blur(14px);
            border-bottom: 1px solid rgba(226, 232, 240, 0.9);
        }

        .brand-mark {
            width: 44px;
            height: 44px;
            border-radius: 13px;
            background: linear-gradient(135deg, var(--indigo), var(--cyan));
            color: #fff;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 1.25rem;
            box-shadow: 0 8px 18px -4px rgba(79, 70, 229, 0.35);
        }

        /* Cards */
        .panel-card {
            background: var(--surface);
            border: 1px solid var(--line);
            border-radius: 18px;
            box-shadow: 0 10px 30px -12px rgba(15, 23, 42, 0.06);
        }

        .kpi-card {
            background: var(--surface);
            border: 1px solid var(--line);
            border-radius: 16px;
            padding: 1.1rem 1.25rem;
            box-shadow: 0 6px 20px -10px rgba(15, 23, 42, 0.05);
            transition: transform 0.2s ease, border-color 0.2s ease;
        }

        .kpi-card:hover {
            transform: translateY(-2px);
            border-color: #c7d2fe;
        }

        .kpi-icon {
            width: 42px;
            height: 42px;
            border-radius: 12px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 1.15rem;
            flex-shrink: 0;
        }

        /* Form Inputs */
        .form-label {
            font-size: 0.82rem;
            font-weight: 700;
            color: #334155;
            margin-bottom: 0.4rem;
        }

        .form-control,
        .input-group-text {
            border-color: var(--line);
            border-radius: 11px;
            padding: 0.62rem 0.9rem;
            font-size: 0.92rem;
            transition: all 0.2s ease;
        }

        .form-control:focus {
            border-color: var(--indigo);
            box-shadow: 0 0 0 4px rgba(79, 70, 229, 0.12);
        }

        .input-group .form-control {
            border-top-left-radius: 0;
            border-bottom-left-radius: 0;
        }

        .input-group > .form-control:first-child {
            border-radius: 11px 0 0 11px;
        }

        .input-group-text {
            background: var(--surface-soft);
            color: var(--text-muted);
            font-weight: 600;
        }

        /* Action Buttons */
        .btn-save {
            background: linear-gradient(135deg, var(--indigo), #6366f1);
            border: none;
            color: #fff;
            font-weight: 600;
            border-radius: 11px;
            padding: 0.7rem 1.2rem;
            box-shadow: 0 6px 16px -4px rgba(79, 70, 229, 0.4);
            transition: all 0.2s ease;
        }

        .btn-save:hover {
            background: linear-gradient(135deg, var(--indigo-dark), var(--indigo));
            color: #fff;
            transform: translateY(-1px);
        }

        .btn-reset {
            background: var(--surface-soft);
            border: 1px solid var(--line);
            color: #475569;
            font-weight: 600;
            border-radius: 11px;
            padding: 0.65rem 1.2rem;
        }

        .btn-reset:hover {
            background: #e2e8f0;
            color: var(--text-dark);
        }

        /* Table */
        .table-clean {
            margin-bottom: 0;
        }

        .table-clean thead th {
            background: var(--surface-soft);
            color: var(--text-muted);
            font-size: 0.72rem;
            font-weight: 700;
            letter-spacing: 0.06em;
            text-transform: uppercase;
            border-top: none;
            border-bottom: 1px solid var(--line);
            padding: 0.9rem 1.2rem;
        }

        .table-clean tbody td {
            padding: 0.95rem 1.2rem;
            vertical-align: middle;
            border-bottom: 1px solid #f1f5f9;
            font-size: 0.92rem;
        }

        .table-clean tbody tr:hover {
            background: #f8faff;
        }

        .table-clean tbody tr:last-child td {
            border-bottom: none;
        }
    </style>
</head>
<body>

    <!-- Navbar -->
    <nav class="navbar top-nav sticky-top py-3 mb-4">
        <div class="container">
            <div class="d-flex align-items-center gap-3">
                <div class="brand-mark">
                    <i class="bi bi-grid-1x2-fill"></i>
                </div>
                <div>
                    <div class="d-flex align-items-center gap-2">
                        <h5 class="mb-0 fw-extrabold">Sistem Data Barang</h5>
                        <span class="badge rounded-pill text-bg-light border text-indigo fw-semibold" style="color: var(--indigo) !important;">
                            CRUD Workspace
                        </span>
                    </div>
                    <small class="text-muted">Kelola katalog, harga satuan, dan stok barang secara terpusat</small>
                </div>
            </div>

            <div class="d-none d-md-flex align-items-center gap-2 text-muted small fw-medium">
                <span class="d-inline-block rounded-circle bg-success" style="width: 8px; height: 8px;"></span>
                Database Terhubung
            </div>
        </div>
    </nav>

    <div class="container pb-5">

        <!-- KPI Ringkasan -->
        <div class="row g-3 mb-4">
            <div class="col-sm-4">
                <div class="kpi-card d-flex align-items-center gap-3">
                    <div class="kpi-icon" style="background: rgba(79, 70, 229, 0.12); color: #4f46e5;">
                        <i class="bi bi-boxes"></i>
                    </div>
                    <div>
                        <div class="text-muted small fw-medium">Total Item Barang</div>
                        <div class="fs-4 fw-bold mono" id="totalBarang">0</div>
                    </div>
                </div>
            </div>
            <div class="col-sm-4">
                <div class="kpi-card d-flex align-items-center gap-3">
                    <div class="kpi-icon" style="background: rgba(6, 182, 212, 0.14); color: #0891b2;">
                        <i class="bi bi-stack"></i>
                    </div>
                    <div>
                        <div class="text-muted small fw-medium">Total Stok Tersedia</div>
                        <div class="fs-4 fw-bold mono" id="totalStok">0</div>
                    </div>
                </div>
            </div>
            <div class="col-sm-4">
                <div class="kpi-card d-flex align-items-center gap-3">
                    <div class="kpi-icon" style="background: rgba(16, 185, 129, 0.13); color: #059669;">
                        <i class="bi bi-cash-stack"></i>
                    </div>
                    <div>
                        <div class="text-muted small fw-medium">Total Nilai Stok</div>
                        <div class="fs-4 fw-bold mono" id="totalNilai">Rp 0</div>
                    </div>
                </div>
            </div>
        </div>

        <div class="row g-4">
            <!-- Form Input -->
            <div class="col-lg-4">
                <div class="panel-card p-4 sticky-lg-top" style="top: 88px;">
                    <div class="d-flex align-items-center justify-content-between mb-3 pb-3 border-bottom">
                        <h6 class="fw-bold mb-0">
                            <i class="bi bi-plus-circle-dotted me-2" style="color: var(--indigo);"></i>Form Data Barang
                        </h6>
                        <span id="statusForm" class="badge rounded-pill bg-primary-subtle text-primary">Tambah</span>
                    </div>

                    <form id="formBarang">
                        <input type="hidden" id="id">

                        <div class="mb-3">
                            <label for="nama_barang" class="form-label">Nama Barang</label>
                            <input type="text" id="nama_barang" class="form-control" placeholder="Contoh: Mechanical Keyboard" required>
                        </div>

                        <div class="mb-3">
                            <label for="kategori" class="form-label">Kategori</label>
                            <input type="text" id="kategori" class="form-control" list="rekomendasiKategori" placeholder="Contoh: Elektronik" required>
                            <datalist id="rekomendasiKategori">
                                <option value="Elektronik">
                                <option value="Aksesoris">
                                <option value="Perlengkapan Kantor">
                                <option value="Peralatan Rumah">
                            </datalist>
                        </div>

                        <div class="mb-3">
                            <label for="harga" class="form-label">Harga</label>
                            <div class="input-group">
                                <span class="input-group-text border-end-0">Rp</span>
                                <input type="number" id="harga" class="form-control border-start-0 mono" min="0" step="0.01" placeholder="0" required>
                            </div>
                        </div>

                        <div class="mb-4">
                            <label for="stok" class="form-label">Stok</label>
                            <div class="input-group">
                                <input type="number" id="stok" class="form-control mono" min="0" placeholder="0" required>
                                <span class="input-group-text">Unit</span>
                            </div>
                        </div>

                        <div class="d-grid gap-2">
                            <button type="submit" class="btn btn-save">
                                <i class="bi bi-check2-circle me-1"></i> Simpan Data
                            </button>
                            <button type="button" onclick="resetForm()" class="btn btn-reset">
                                <i class="bi bi-arrow-counterclockwise me-1"></i> Batal
                            </button>
                        </div>
                    </form>
                </div>
            </div>

            <!-- Tabel Daftar Barang -->
            <div class="col-lg-8">
                <div class="panel-card overflow-hidden">
                    <div class="p-4 border-bottom d-flex flex-column flex-sm-row justify-content-between align-items-sm-center gap-3">
                        <div>
                            <h6 class="fw-bold mb-1">Daftar Barang</h6>
                            <p class="text-muted small mb-0">Klik tombol aksi pada tiap baris untuk mengubah atau menghapus data.</p>
                        </div>

                        <div class="position-relative" style="min-width: 245px;">
                            <i class="bi bi-search position-absolute top-50 start-0 translate-middle-y ms-3 text-muted"></i>
                            <input type="text" id="searchInput" class="form-control ps-5" placeholder="Cari barang atau kategori...">
                        </div>
                    </div>

                    <div class="table-responsive">
                        <table class="table table-clean align-middle">
                            <thead>
                                <tr>
                                    <th style="width: 60px;">No</th>
                                    <th>Nama Barang</th>
                                    <th>Kategori</th>
                                    <th>Harga</th>
                                    <th>Stok</th>
                                    <th class="text-end">Aksi</th>
                                </tr>
                            </thead>
                            <tbody id="tabelBarang">
                                <!-- Diisi otomatis oleh assets/script.js -->
                            </tbody>
                        </table>
                    </div>

                    <div id="emptyState" class="text-center py-5 px-4 d-none">
                        <div class="kpi-icon mx-auto mb-3" style="width: 54px; height: 54px; font-size: 1.4rem; background: rgba(79, 70, 229, 0.1); color: var(--indigo);">
                            <i class="bi bi-inbox"></i>
                        </div>
                        <h6 class="fw-bold mb-1">Belum Ada Data Barang</h6>
                        <p class="text-muted small mb-0">Tambahkan barang pertama Anda menggunakan form di samping.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="assets/script.js"></script>

    <script>
        const searchInput = document.getElementById('searchInput');
        const tabelBarang = document.getElementById('tabelBarang');
        const emptyState = document.getElementById('emptyState');
        const idField = document.getElementById('id');
        const statusForm = document.getElementById('statusForm');

        function applySearchFilter() {
            const keyword = searchInput.value.toLowerCase().trim();
            const rows = tabelBarang.querySelectorAll('tr');

            rows.forEach(row => {
                const text = row.textContent.toLowerCase();
                row.style.display = text.includes(keyword) ? '' : 'none';
            });
        }

        function updateSummary() {
            const rows = Array.from(tabelBarang.querySelectorAll('tr')).filter(tr => tr.querySelectorAll('td').length >= 5);
            let totalStok = 0;
            let totalNilai = 0;

            rows.forEach(row => {
                const cells = row.querySelectorAll('td');
                const hargaAngka = Number(cells[3].textContent.replace(/[^\d,-]/g, '').replace(/\./g, '').replace(',', '.')) || 0;
                const stokAngka = Number(cells[4].textContent.replace(/[^\d]/g, '')) || 0;

                totalStok += stokAngka;
                totalNilai += hargaAngka * stokAngka;
            });

            document.getElementById('totalBarang').textContent = rows.length;
            document.getElementById('totalStok').textContent = totalStok.toLocaleString('id-ID');
            document.getElementById('totalNilai').textContent = 'Rp ' + totalNilai.toLocaleString('id-ID');

            emptyState.classList.toggle('d-none', rows.length > 0);
            applySearchFilter();
        }

        searchInput.addEventListener('keyup', applySearchFilter);

        const observer = new MutationObserver(updateSummary);
        observer.observe(tabelBarang, { childList: true, subtree: true });

        setInterval(() => {
            if (idField.value.trim() !== '') {
                statusForm.textContent = 'Edit';
                statusForm.className = 'badge rounded-pill bg-warning-subtle text-warning-emphasis';
            } else {
                statusForm.textContent = 'Tambah';
                statusForm.className = 'badge rounded-pill bg-primary-subtle text-primary';
            }
        }, 250);

        updateSummary();
    </script>
</body>
</html>