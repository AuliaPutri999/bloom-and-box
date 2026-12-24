<!DOCTYPE html>
<html lang="id">
    <head>
        <meta charset="utf-8" />
        <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />
        <meta name="description" content="Form Pemesanan Bloom & Box" />
        <title>Pesan Sekarang | Bloom &amp; Box</title>
        <link rel="icon" type="image/x-icon" href="assets/favicon.ico" />
        <script src="https://use.fontawesome.com/releases/v6.3.0/js/all.js" crossorigin="anonymous"></script>
        <link href="https://fonts.googleapis.com/css?family=Montserrat:400,700" rel="stylesheet" type="text/css" />
        <link href="https://fonts.googleapis.com/css?family=Roboto+Slab:400,100,300,700" rel="stylesheet" type="text/css" />
        <link href="css/styles.css" rel="stylesheet" />
        <link href="css/custom.css" rel="stylesheet" />
    </head>
    <body id="page-top">
        <!-- Navigation -->
        <nav class="navbar navbar-expand-lg navbar-dark fixed-top bg-dark" id="mainNav">
            <div class="container">
                <a class="navbar-brand fw-bold text-uppercase" href="index.php" style="font-family: 'Montserrat', sans-serif; color: #d48c84;">
                    Bloom &amp; Box
                </a>
                <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarResponsive">
                    Menu <i class="fas fa-bars ms-1"></i>
                </button>
                <div class="collapse navbar-collapse" id="navbarResponsive">
                    <ul class="navbar-nav text-uppercase ms-auto py-4 py-lg-0">
                        <li class="nav-item"><a class="nav-link" href="index.php">Beranda</a></li>
                        <li class="nav-item"><a class="nav-link" href="katalog.php">Katalog</a></li>
                        <li class="nav-item"><a class="nav-link active" href="pesan.php">Pesan Sekarang</a></li>
                    </ul>
                </div>
            </div>
        </nav>

        <!-- Form Pemesanan -->
        <section class="page-section" id="pesan" style="padding-top: 8rem;">
            <div class="container">
                <div class="text-center mb-5">
                    <h2 class="section-heading text-uppercase">Form Pemesanan</h2>
                    <h3 class="section-subheading text-muted">Pilih produk &amp; add-on, total harga akan terhitung otomatis.</h3>
                </div>

                <form id="orderForm" class="mx-auto" style="max-width: 720px;">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label fw-bold">Nama Lengkap *</label>
                            <input type="text" class="form-control" name="nama" id="nama" required placeholder="Contoh: Aulya">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-bold">No. WhatsApp *</label>
                            <input type="tel" class="form-control" name="wa" id="wa" required placeholder="0812xxxxxxxx">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-bold">Tanggal Ambil / Kirim *</label>
                            <input type="date" class="form-control" name="tanggal" id="tanggal" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-bold">Jenis Produk *</label>
                            <select class="form-select" name="jenis_produk" id="jenis_produk" required onchange="updatePaketOptions()">
                                <option value="" selected disabled>-- Pilih Jenis Produk --</option>
                                <option value="Ready Stock">Ready Stock (Siap Ambil)</option>
                                <option value="Buket Bunga">Buket Bunga</option>
                                <option value="Buket Snack">Buket Snack</option>
                                <option value="Gift Box Paket">Gift Box (Paket Jadi)</option>
                                <option value="Custom Gift Box">Custom Gift Box (Base Box)</option>
                                <option value="Jasa Rangkai">Jasa Rangkai (Barang dari Customer)</option>
                            </select>
                        </div>
                        <div class="col-12">
                            <label class="form-label fw-bold">Ukuran / Paket *</label>
                            <select class="form-select" name="paket" id="paket" required onchange="hitungTotal()">
                                <option value="" data-harga="0" selected disabled>-- Pilih Jenis Produk Terlebih Dahulu --</option>
                            </select>
                        </div>

                        <div class="col-12">
                            <label class="form-label fw-bold">Add-On / Isian Custom (Opsional)</label>
                            <div class="row row-cols-1 row-cols-md-2 g-2 border rounded p-3 bg-light">
                                <div class="col"><div class="form-check">
                                    <input class="form-check-input addon-item" type="checkbox" value="Cokelat" data-harga="15000" onchange="hitungTotal()">
                                    <label class="form-check-label">Cokelat (+Rp 15.000)</label>
                                </div></div>
                                <div class="col"><div class="form-check">
                                    <input class="form-check-input addon-item" type="checkbox" value="Boneka Mini" data-harga="25000" onchange="hitungTotal()">
                                    <label class="form-check-label">Boneka Mini (+Rp 25.000)</label>
                                </div></div>
                                <div class="col"><div class="form-check">
                                    <input class="form-check-input addon-item" type="checkbox" value="Lilin Aromaterapi" data-harga="20000" onchange="hitungTotal()">
                                    <label class="form-check-label">Lilin Aromaterapi (+Rp 20.000)</label>
                                </div></div>
                                <div class="col"><div class="form-check">
                                    <input class="form-check-input addon-item" type="checkbox" value="Sheet Mask" data-harga="12000" onchange="hitungTotal()">
                                    <label class="form-check-label">Sheet Mask (+Rp 12.000)</label>
                                </div></div>
                                <div class="col"><div class="form-check">
                                    <input class="form-check-input addon-item" type="checkbox" value="Lampu LED Kawat" data-harga="10000" onchange="hitungTotal()">
                                    <label class="form-check-label">Lampu LED Kawat (+Rp 10.000)</label>
                                </div></div>
                                <div class="col"><div class="form-check">
                                    <input class="form-check-input addon-item" type="checkbox" value="Buket Mini Kering" data-harga="18000" onchange="hitungTotal()">
                                    <label class="form-check-label">Buket Mini Kering (+Rp 18.000)</label>
                                </div></div>
                                <div class="col"><div class="form-check">
                                    <input class="form-check-input addon-item" type="checkbox" value="Kartu Ucapan Custom" data-harga="5000" onchange="hitungTotal()">
                                    <label class="form-check-label">Kartu Ucapan Custom (+Rp 5.000)</label>
                                </div></div>
                            </div>
                        </div>

                        <div class="col-12">
                            <label class="form-label fw-bold">Catatan Custom</label>
                            <textarea class="form-control" name="catatan" id="catatan" rows="3" placeholder="Request warna wrapping, isi kartu ucapan, atau daftar barang titipan untuk Jasa Rangkai..."></textarea>
                        </div>

                        <div class="col-12">
                            <div class="alert alert-warning d-flex justify-content-between align-items-center mb-0">
                                <span class="fw-bold">Estimasi Total Harga:</span>
                                <span class="fs-4 fw-bold" id="totalDisplay">Rp 0</span>
                            </div>
                            <input type="hidden" name="total_harga" id="total_harga" value="Rp 0">
                        </div>

                        <div class="col-12 text-center mt-4">
                            <button type="submit" id="btnSubmit" class="btn btn-primary btn-xl text-uppercase px-5">Kirim Pesanan</button>
                        </div>
                    </div>
                </form>

                <!-- Pesan Sukses + Tombol Lanjut ke WA -->
                <div id="successBox" class="alert alert-success text-center mx-auto mt-4 d-none" style="max-width: 720px;">
                    <h4 class="alert-heading">Pesanan Berhasil Terkirim!</h4>
                    <p>Data pesananmu sudah masuk ke sistem kami dengan status <strong>Menunggu Konfirmasi</strong>.</p>
                    <a id="waLink" href="#" target="_blank" class="btn btn-success mt-2">Lanjut Konfirmasi ke WA Admin</a>
                </div>
            </div>
        </section>

        <!-- Footer -->
        <footer class="footer py-4">
            <div class="container">
                <div class="row align-items-center">
                    <div class="col-lg-6 text-lg-start">Copyright &copy; Bloom &amp; Box 2026</div>
                    <div class="col-lg-6 text-lg-end">
                        <a class="link-dark text-decoration-none me-3" href="index.php">Beranda</a>
                        <a class="link-dark text-decoration-none" href="katalog.php">Katalog</a>
                    </div>
                </div>
            </div>
        </footer>

        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.bundle.min.js"></script>
        <script src="js/scripts.js"></script>
        <script>
        const scriptURL = "https://script.google.com/macros/s/AKfycbzOX0ZBsy2LBXOygFUUh1_zDuj13qfrUDEBcvRkeukUs4nhZFQKDoC7n6Bw1NqajdTI/exec"; // Ganti dengan URL /exec dari Apps Script
        const adminWA = "62895337363309";      // Ganti dengan nomor WA admin (awali 62)

        const daftarPaket = {
            "Ready Stock": [
                { nama: "Buket Mawar Mini (Ready)", harga: 50000 },
                { nama: "Buket Snack Cokelat (Ready)", harga: 45000 }
            ],
            "Buket Bunga": [
                { nama: "Small", harga: 45000 },
                { nama: "Medium", harga: 85000 },
                { nama: "Large", harga: 135000 }
            ],
            "Buket Snack": [
                { nama: "Paket Hemat", harga: 35000 },
                { nama: "Paket Spesial", harga: 65000 },
                { nama: "Paket Jumbo", harga: 110000 }
            ],
            "Gift Box Paket": [
                { nama: "Self-Care / Cozy Box", harga: 95000 },
                { nama: "Snack & Chocolate Box", harga: 80000 },
                { nama: "Graduation / Celebration Box", harga: 120000 }
            ],
            "Custom Gift Box": [
                { nama: "Base Box Small (Kosong)", harga: 25000 },
                { nama: "Base Box Medium (Kosong)", harga: 40000 }
            ],
            "Jasa Rangkai": [
                { nama: "Custom Packing Small", harga: 30000 },
                { nama: "Custom Packing Medium", harga: 45000 }
            ]
        };

        function updatePaketOptions() {
            const jenis = document.getElementById("jenis_produk").value;
            const paketSelect = document.getElementById("paket");
            paketSelect.innerHTML = "";

            (daftarPaket[jenis] || []).forEach(item => {
                const opt = document.createElement("option");
                opt.value = item.nama;
                opt.dataset.harga = item.harga;
                opt.textContent = `${item.nama} (Rp ${item.harga.toLocaleString("id-ID")})`;
                paketSelect.appendChild(opt);
            });
            hitungTotal();
        }

        function hitungTotal() {
            const paketSelect = document.getElementById("paket");
            const selectedOpt = paketSelect.options[paketSelect.selectedIndex];
            let total = selectedOpt ? parseInt(selectedOpt.dataset.harga || 0) : 0;

            document.querySelectorAll(".addon-item:checked").forEach(cb => {
                total += parseInt(cb.dataset.harga);
            });

            const formatted = "Rp " + total.toLocaleString("id-ID");
            document.getElementById("totalDisplay").textContent = formatted;
            document.getElementById("total_harga").value = formatted;
        }

        document.getElementById("orderForm").addEventListener("submit", function(e) {
            e.preventDefault();
            const btn = document.getElementById("btnSubmit");
            btn.disabled = true;
            btn.textContent = "Mengirim...";

            const formData = new FormData(this);
            const addons = Array.from(document.querySelectorAll(".addon-item:checked")).map(cb => cb.value);
            formData.append("addon", addons.length ? addons.join(", ") : "Tidak ada");

            fetch(scriptURL, { method: "POST", body: formData })
                .then(() => {
                    const nama = formData.get("nama");
                    const produk = formData.get("jenis_produk");
                    const paket = formData.get("paket");
                    const total = formData.get("total_harga");
                    const pesanWA = encodeURIComponent(
                        `Halo Admin Bloom & Box, saya ${nama} baru saja mengirim pesanan di website:\n` +
                        `• Produk: ${produk} - ${paket}\n` +
                        `• Add-On: ${formData.get("addon")}\n` +
                        `• Estimasi Total: ${total}\n` +
                        `Mohon konfirmasi ketersediaan & pembayarannya ya.`
                    );

                    document.getElementById("waLink").href = `https://wa.me/${adminWA}?text=${pesanWA}`;
                    document.getElementById("orderForm").classList.add("d-none");
                    document.getElementById("successBox").classList.remove("d-none");
                })
                .catch(() => {
                    alert("Gagal mengirim pesanan. Pastikan URL Apps Script sudah benar.");
                    btn.disabled = false;
                    btn.textContent = "Kirim Pesanan";
                });
        });
        </script>
    </body>
</html>