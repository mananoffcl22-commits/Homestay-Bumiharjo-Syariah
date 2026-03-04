const app = {
    // Halaman
    pages: {
            beranda: `
                <div class="hero-section" style="background-image: url('image/homestay-2.jpeg');">
                <p>WELCOME TO</p>
                <h1>HOMESTAY BUMIHARJO SYARIAH</h1>
                <p>"Nyaman, Tenang, dan Asri di Jantung Desa"</p>
            </div>
            
            <div class="container" style="text-align: center;">
                <h2 class="section-title">KEUNGGULAN HOMESTAY</h2>
                <div class="keunggulan-grid">
                    <div class="keunggulan-item"><i class="fas fa-mosque"></i><p>Syariah</p></div>
                    <div class="keunggulan-item"><i class="fas fa-leaf"></i><p>Asri</p></div>
                    <div class="keunggulan-item"><i class="fas fa-users"></i><p>Ramah</p></div>
                    <div class="keunggulan-item"><i class="fas fa-map-marker-alt"></i><p>Dekat Wisata</p></div>
                    <div class="keunggulan-item"><i class="fas fa-wifi"></i><p>Wifi Gratis</p></div>
                </div>

                <div class="tentang-grid">
                    <div class="tentang-text">
                        <h3>TENTANG HOMESTAY</h3>
                        <p><strong>Homestay Bumiharjo Syariah Magelang</strong></p>
                        <p style="margin-top:10px;">Homestay Bumiharjo Syariah di Magelang menawarkan pengalaman menginap yang unik dengan konsep syariah. Lokasi strategisnya dekat dengan Candi Borobudur dan berbagai atraksi wisata lainnya menjadikannya pilihan ideal bagi wisatawan. Fasilitas yang memadai dan suasana yang tenang menjadikannya tempat yang nyaman untuk menginap.</p>
                    </div>
                    <div>
                        <img src="image/homestay-1.jpeg" alt="Tentang Homestay">
                    </div>
                </div>

                <h2 class="section-title">KAMAR KAMI</h2>
                <div class="kamar-preview-grid">
                    <div class="kamar-preview-card" style="cursor:pointer;" onclick="app.render('kamar')">
                        <img src="image/famili-1.jpeg" alt="Keluarga">
                        <div class="kamar-preview-info">
                            <h4>KELUARGA PEMANDANGAN TAMAN</h4>
                            <p class="desc">Rumah yang memiliki 3 kamar, ideal untuk keluarga (3-6 orang).</p>
                            <p class="price">Rp. 500.000/ malam</p>
                            <div class="kamar-preview-icons">
                                <span><i class="fas fa-users"></i> 6 Tamu</span>
                                <span><i class="fas fa-bed"></i> 3 Bed</span>
                            </div>
                        </div>
                    </div>
                    <div class="kamar-preview-card" style="cursor:pointer;" onclick="app.render('kamar')">
                        <img src="image/dulux-1.jpeg" alt="Deluxe">
                        <div class="kamar-preview-info">
                            <h4>DELUXE GARDEN VIEW</h4>
                            <p class="desc">Kamar premium dengan fasilitas mewah, cocok untuk pasangan/2 tamu.</p>
                            <p class="price">Rp. 350.000/ malam</p>
                            <div class="kamar-preview-icons">
                                <span><i class="fas fa-users"></i> 2 Tamu</span>
                                <span><i class="fas fa-bed"></i> 2 Bed</span>
                            </div>
                        </div>
                    </div>
                    <div class="kamar-preview-card" style="cursor:pointer;" onclick="app.render('kamar')">
                        <img src="image/standar-2.jpeg" alt="Standar">
                        <div class="kamar-preview-info">
                            <h4>STANDAR GARDEN VIEW</h4>
                            <p class="desc">Kamar standar yang nyaman dengan konsep syariah, cocok untuk 2 tamu.</p>
                            <p class="price">Rp. 250.000/ malam</p>
                            <div class="kamar-preview-icons">
                                <span><i class="fas fa-users"></i> 2 Tamu</span>
                                <span><i class="fas fa-bed"></i> 1 Bed</span>
                            </div>
                        </div>
                    </div>
                </div>

                <h2 class="section-title">ULASAN TAMU</h2>
                <p style="margin-top:-15px; margin-bottom:30px; color:var(--text-muted); font-size:14px;">Pengalaman menginap dari tamu</p>
                
                <div class="ulasan-grid" id="ulasan-container">
                    <p style="text-align:center; grid-column: 1 / -1;">Memuat ulasan tamu...</p>
                </div>
            </div>
        `,

        // --- 1. UPDATE HALAMAN KAMAR (Update tombol onclick) ---
        kamar: `
            <div class="hero-section" style="height: 40vh; background-image: url('image/homestay-2.jpeg');">
                <h1>Pilih Kamar Nyaman Sesuai Kebutuhan Anda !</h1>
            </div>
            <div class="container">
                <h2 class="section-title">PILIH KAMAR</h2>
                <div class="kamar-list">
                    <div class="kamar-card">
                        <img src="image/famili-1.jpeg" alt="Family Room">
                        <div class="kamar-info">
                            <h3>KELUARGA PEMANDANGAN TAMAN</h3>
                            <p class="kamar-price">Rp. 500.000/ malam</p>
                            <div class="kamar-fasilitas"><span><i class="fas fa-users"></i> 6 Tamu</span><span><i class="fas fa-bed"></i> 3 Double Bed</span><span><i class="fas fa-wifi"></i> WiFi</span></div>
                            <div class="kamar-actions">
                                <button class="btn-outline" onclick="app.render('detailFamily')">LIHAT DETAILNYA</button>
                                <button class="btn-primary" onclick="app.render('pilihFamily')">PILIH</button>
                            </div>
                        </div>
                    </div>
                    <div class="kamar-card">
                        <img src="image/dulux-1.jpeg" alt="Deluxe Room">
                        <div class="kamar-info">
                            <h3>DELUXE GARDEN VIEW</h3>
                            <p class="kamar-price">Rp. 350.000/ malam</p>
                            <div class="kamar-fasilitas"><span><i class="fas fa-users"></i> 2 Tamu</span><span><i class="fas fa-bed"></i> 2 Single Bed</span><span><i class="fas fa-wifi"></i> WiFi</span></div>
                            <div class="kamar-actions">
                                <button class="btn-outline" onclick="app.render('detailDeluxe')">LIHAT DETAILNYA</button>
                                <button class="btn-primary" onclick="app.render('pilihDeluxe')">PILIH</button>
                            </div>
                        </div>
                    </div>
                    <div class="kamar-card">
                        <img src="image/standar-2.jpeg" alt="Standar Room">
                        <div class="kamar-info">
                            <h3>STANDAR GARDEN VIEW</h3>
                            <p class="kamar-price">Rp. 250.000/ malam</p>
                            <div class="kamar-fasilitas"><span><i class="fas fa-users"></i> 2 Tamu</span><span><i class="fas fa-bed"></i> 1 Double Bed</span><span><i class="fas fa-wifi"></i> WiFi</span></div>
                            <div class="kamar-actions">
                                <button class="btn-outline" onclick="app.render('detailStandard')">LIHAT DETAILNYA</button>
                                <button class="btn-primary" onclick="app.render('pilihStandard')">PILIH</button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        `,

        // ==========================================
        // ALUR KELUARGA (FAMILY)
        // ==========================================
        detailFamily: `
            <img src="image/famili-1.jpeg" class="detail-header-img">
            <div class="container">
                <h2 class="detail-title">KELUARGA PEMANDANGAN TAMAN</h2>
                <div class="detail-content">
                    <div class="detail-column">
                        <div class="spec-box"><h4>Info Kamar</h4><ul><li><i class="fas fa-ruler-combined"></i> 66.0 m²</li><li><i class="fas fa-user"></i> 6 Tamu</li></ul></div>
                        <div class="spec-box"><h4>Fitur Kamar</h4><ul><li><i class="fas fa-box"></i> Kulkas</li><li><i class="fas fa-couch"></i> Area tempat duduk</li></ul></div>
                        <div class="spec-box"><h4>Fasilitas Utama</h4><ul><li>Area tempat duduk</li></ul></div>
                        <div class="spec-box"><h4>Fasilitas Kamar</h4><ul><li>Kipas angin</li><li>Pembuat kopi / teh</li><li>Kulkas</li><li>Televisi</li><li>Desk</li></ul></div>
                    </div>
                    <div class="detail-column">
                        <div class="spec-box"><h4>Perlengkapan Kamar Mandi</h4><ul><li>Shared bathroom</li></ul></div>
                        <div class="spec-box"><h4>Deskripsi Kamar</h4><ul><li>Satu rumah isi 3 kamar</li><li>1 dapur</li><li>1 ruang tamu</li><li>1 ruang makan</li><li>lemari es</li><li>mesin cuci</li></ul></div>
                    </div>
                </div>
                <div class="price-section">
                    <p>mulai dari</p>
                    <h3>Rp 500.000 / kamar / malam</h3>
                    <div class="btn-group">
                        <button class="btn-outline" onclick="app.render('kamar')">KEMBALI</button>
                        <button class="btn-primary" onclick="app.render('pilihFamily')">PESAN SEKARANG</button>
                    </div>
                </div>
            </div>
        `,
        pilihFamily: `
            <div class="wa-header"><h2>Pesan Kamar via WhatsApp</h2><p>Silakan lanjutkan pemesanan melalui WhatsApp kami untuk konfirmasi ketersediaan kamar</p></div>
            <div class="wa-container">
                <div class="ringkasan-box">
                    <div class="ringkasan-grid">
                        <img src="image/famili-1.jpeg">
                        <div class="ringkasan-info">
                            <h3>Ringkasan Pemesanan</h3>
                            <p><i class="fas fa-bed"></i> Kamar : Keluarga Pemandangan Taman</p>
                            <p><i class="fas fa-tag"></i> Harga : Rp. 500.000/malam</p>
                            <p><i class="fas fa-user"></i> Maks : 6 Tamu</p>
                            <p><i class="fas fa-utensils"></i> Sarapan : Tidak termasuk</p>
                        </div>
                    </div>
                    <button class="btn-primary" style="width:100%;" onclick="app.render('pesanFamily')">Lanjutkan ke WhatsApp</button>
                    <p style="text-align:center; font-size:11px; margin-top:10px; color:var(--text-muted);">Anda akan diarahkan ke WhatsApp admin kami</p>
                </div>
                <div class="catatan-box">
                    <h4 style="margin-bottom:10px;">Catatan Penting</h4>
                    <ul>
                        <li><i class="fas fa-ban"></i> Tidak menerima pasangan non-mahrom</li>
                        <li><i class="fas fa-wine-glass-alt"></i> Tidak diperbolehkan minum alkohol</li>
                        <li><i class="fas fa-moon"></i> Jam tenang pukul 22.00 WIB</li>
                        <li><i class="fas fa-clock"></i> Chek-in 14.00 | Chek-out 12.00</li>
                    </ul>
                </div>
                <div class="wa-footer-links"><span><i class="fas fa-shield-alt"></i> Reservasi Aman dan Nyaman</span><span><i class="fab fa-whatsapp"></i> Bantuan? Hubungi Whatsapp</span></div>
                <button class="btn-outline" style="width:100%; background:white;" onclick="app.render('beranda')">KEMBALI KE BERANDA</button>
            </div>
        `,
        pesanFamily: `
            <div class="wa-header"><h2>Pesan Kamar via WhatsApp</h2><p>Silakan lanjutkan pemesanan melalui WhatsApp kami untuk konfirmasi ketersediaan kamar</p></div>
            <div class="wa-container">
                <div class="admin-box">
                    <i class="fas fa-user-circle"></i>
                    <h3>ADMIN</h3>
                    <p>+62812-1588-380</p>
                    <button class="btn-primary" style="width:100%; margin-bottom:20px;" onclick="window.open('https://wa.me/628121588380?text=Halo%20Admin,%20saya%20ingin%20memesan%20kamar%20Keluarga%20Pemandangan%20Taman', '_blank')">HUBUNGI KAMI</button>
                </div>
                <button class="btn-outline" style="width:100%; background:white;" onclick="app.render('beranda')">KEMBALI KE BERANDA</button>
            </div>
        `,

        // ==========================================
        // ALUR DELUXE
        // ==========================================
        detailDeluxe: `
            <img src="image/dulux-1.jpeg" class="detail-header-img">
            <div class="container">
                <h2 class="detail-title">DELUXE GARDEN VIEW</h2>
                <div class="detail-content">
                    <div class="detail-column">
                        <div class="spec-box"><h4>Info Kamar</h4><ul><li><i class="fas fa-ruler-combined"></i> 20.0 m²</li><li><i class="fas fa-user"></i> 2 Tamu</li></ul></div>
                        <div class="spec-box"><h4>Fitur Kamar</h4><ul><li><i class="fas fa-shower"></i> Shower</li><li><i class="fas fa-door-open"></i> Balkon / teras</li><li><i class="fas fa-hot-tub"></i> Air panas</li><li><i class="fas fa-wind"></i> AC</li><li><i class="fas fa-wifi"></i> Free WiFi</li></ul></div>
                        <div class="spec-box"><h4>Fasilitas Utama</h4><ul><li>Ruang bebas asap rokok</li></ul></div>
                        <div class="spec-box"><h4>Fasilitas Kamar</h4><ul><li>AC</li><li>Air minum kemasan cuma-cuma</li><li>Pembuat kopi / teh</li><li>Televisi</li><li>Balkon / teras</li></ul></div>
                    </div>
                    <div class="detail-column">
                        <div class="spec-box"><h4>Perlengkapan Kamar Mandi</h4><ul><li>Air panas</li><li>Kamar mandi pribadi</li><li>Shower</li><li>Toiletries</li><li>Hair dryer</li></ul></div>
                        <div class="spec-box"><h4>Deskripsi Kamar</h4><ul><li>Kamar yang cukup luas</li></ul></div>
                    </div>
                </div>
                <div class="price-section">
                    <p>mulai dari</p>
                    <h3>Rp 350.000 / kamar / malam</h3>
                    <div class="btn-group">
                        <button class="btn-outline" onclick="app.render('kamar')">KEMBALI</button>
                        <button class="btn-primary" onclick="app.render('pilihDeluxe')">PESAN SEKARANG</button>
                    </div>
                </div>
            </div>
        `,
        pilihDeluxe: `
            <div class="wa-header"><h2>Pesan Kamar via WhatsApp</h2><p>Silakan lanjutkan pemesanan melalui WhatsApp kami untuk konfirmasi ketersediaan kamar</p></div>
            <div class="wa-container">
                <div class="ringkasan-box">
                    <div class="ringkasan-grid">
                        <img src="image/dulux-1.jpeg">
                        <div class="ringkasan-info">
                            <h3>Ringkasan Pemesanan</h3>
                            <p><i class="fas fa-bed"></i> Kamar : DELUXE GARDEN VIEW</p>
                            <p><i class="fas fa-tag"></i> Harga : Rp. 350.000/malam</p>
                            <p><i class="fas fa-user"></i> Maks : 2 Tamu</p>
                            <p><i class="fas fa-utensils"></i> Sarapan : Termasuk</p>
                        </div>
                    </div>
                    <button class="btn-primary" style="width:100%;" onclick="app.render('pesanDeluxe')">Lanjutkan ke WhatsApp</button>
                    <p style="text-align:center; font-size:11px; margin-top:10px; color:var(--text-muted);">Anda akan diarahkan ke WhatsApp admin kami</p>
                </div>
                <div class="catatan-box">
                    <h4 style="margin-bottom:10px;">Catatan Penting</h4>
                    <ul><li><i class="fas fa-ban"></i> Tidak menerima pasangan non-mahrom</li><li><i class="fas fa-wine-glass-alt"></i> Tidak diperbolehkan minum alkohol</li><li><i class="fas fa-moon"></i> Jam tenang pukul 22.00 WIB</li><li><i class="fas fa-clock"></i> Chek-in 14.00 | Chek-out 12.00</li></ul>
                </div>
                <div class="wa-footer-links"><span><i class="fas fa-shield-alt"></i> Reservasi Aman dan Nyaman</span><span><i class="fab fa-whatsapp"></i> Bantuan? Hubungi Whatsapp</span></div>
                <button class="btn-outline" style="width:100%; background:white;" onclick="app.render('beranda')">KEMBALI KE BERANDA</button>
            </div>
        `,
        pesanDeluxe: `
            <div class="wa-header"><h2>Pesan Kamar via WhatsApp</h2><p>Silakan lanjutkan pemesanan melalui WhatsApp kami untuk konfirmasi ketersediaan kamar</p></div>
            <div class="wa-container">
                <div class="admin-box">
                    <i class="fas fa-user-circle"></i>
                    <h3>ADMIN</h3>
                    <p>+62812-1588-380</p>
                    <button class="btn-primary" style="width:100%; margin-bottom:20px;" onclick="window.open('https://wa.me/628121588380?text=Halo%20Admin,%20saya%20ingin%20memesan%20kamar%20Deluxe%20Garden%20View', '_blank')">HUBUNGI KAMI</button>
                </div>
                <button class="btn-outline" style="width:100%; background:white;" onclick="app.render('beranda')">KEMBALI KE BERANDA</button>
            </div>
        `,

        // ==========================================
        // ALUR STANDAR
        // ==========================================
        detailStandard: `
            <img src="image/standar-2.jpeg" class="detail-header-img">
            <div class="container">
                <h2 class="detail-title">STANDAR GARDEN VIEW</h2>
                <div class="detail-content">
                    <div class="detail-column">
                        <div class="spec-box"><h4>Info Kamar</h4><ul><li><i class="fas fa-ruler-combined"></i> 21.0 m²</li><li><i class="fas fa-user"></i> 2 Tamu</li></ul></div>
                        <div class="spec-box"><h4>Fitur Kamar</h4><ul><li><i class="fas fa-shower"></i> Shower</li><li><i class="fas fa-door-open"></i> Balkon / teras</li><li><i class="fas fa-hot-tub"></i> Air panas</li><li><i class="fas fa-wind"></i> AC</li><li><i class="fas fa-wifi"></i> Free WiFi</li></ul></div>
                        <div class="spec-box"><h4>Fasilitas Utama</h4><ul><li>Ruang bebas asap rokok</li></ul></div>
                        <div class="spec-box"><h4>Fasilitas Kamar</h4><ul><li>AC</li><li>Air minum kemasan cuma-cuma</li><li>Pembuat kopi / teh</li><li>Televisi</li><li>Balkon / teras</li></ul></div>
                    </div>
                    <div class="detail-column">
                        <div class="spec-box"><h4>Perlengkapan Kamar Mandi</h4><ul><li>Air panas</li><li>Shower</li><li>Toiletries</li></ul></div>
                        <div class="spec-box"><h4>Deskripsi Kamar</h4><ul><li>Ada Teras</li></ul></div>
                    </div>
                </div>
                <div class="price-section">
                    <p>mulai dari</p>
                    <h3>Rp 250.000 / kamar / malam</h3>
                    <div class="btn-group">
                        <button class="btn-outline" onclick="app.render('kamar')">KEMBALI</button>
                        <button class="btn-primary" onclick="app.render('pilihStandard')">PESAN SEKARANG</button>
                    </div>
                </div>
            </div>
        `,
        pilihStandard: `
            <div class="wa-header"><h2>Pesan Kamar via WhatsApp</h2><p>Silakan lanjutkan pemesanan melalui WhatsApp kami untuk konfirmasi ketersediaan kamar</p></div>
            <div class="wa-container">
                <div class="ringkasan-box">
                    <div class="ringkasan-grid">
                        <img src="image/standar-2.jpeg">
                        <div class="ringkasan-info">
                            <h3>Ringkasan Pemesanan</h3>
                            <p><i class="fas fa-bed"></i> Kamar : STANDAR GARDEN VIEW</p>
                            <p><i class="fas fa-tag"></i> Harga : Rp. 250.000/malam</p>
                            <p><i class="fas fa-user"></i> Maks : 2 Tamu</p>
                            <p><i class="fas fa-utensils"></i> Sarapan : Termasuk</p>
                        </div>
                    </div>
                    <button class="btn-primary" style="width:100%;" onclick="app.render('pesanStandard')">Lanjutkan ke WhatsApp</button>
                    <p style="text-align:center; font-size:11px; margin-top:10px; color:var(--text-muted);">Anda akan diarahkan ke WhatsApp admin kami</p>
                </div>
                <div class="catatan-box">
                    <h4 style="margin-bottom:10px;">Catatan Penting</h4>
                    <ul><li><i class="fas fa-ban"></i> Tidak menerima pasangan non-mahrom</li><li><i class="fas fa-wine-glass-alt"></i> Tidak diperbolehkan minum alkohol</li><li><i class="fas fa-moon"></i> Jam tenang pukul 22.00 WIB</li><li><i class="fas fa-clock"></i> Chek-in 14.00 | Chek-out 12.00</li></ul>
                </div>
                <div class="wa-footer-links"><span><i class="fas fa-shield-alt"></i> Reservasi Aman dan Nyaman</span><span><i class="fab fa-whatsapp"></i> Bantuan? Hubungi Whatsapp</span></div>
                <button class="btn-outline" style="width:100%; background:white;" onclick="app.render('beranda')">KEMBALI KE BERANDA</button>
            </div>
        `,
        pesanStandard: `
            <div class="wa-header"><h2>Pesan Kamar via WhatsApp</h2><p>Silakan lanjutkan pemesanan melalui WhatsApp kami untuk konfirmasi ketersediaan kamar</p></div>
            <div class="wa-container">
                <div class="admin-box">
                    <i class="fas fa-user-circle"></i>
                    <h3>ADMIN</h3>
                    <p>+62812-1588-380</p>
                    <button class="btn-primary" style="width:100%; margin-bottom:20px;" onclick="window.open('https://wa.me/628121588380?text=Halo%20Admin,%20saya%20ingin%20memesan%20kamar%20Standar%20Garden%20View', '_blank')">HUBUNGI KAMI</button>
                </div>
                <button class="btn-outline" style="width:100%; background:white;" onclick="app.render('beranda')">KEMBALI KE BERANDA</button>
            </div>
        `,

        kearifanLokal: `
            <div class="hero-section" style="height: 40vh; background-image: url('image/candi borobudur1.jpg');">
                <h1>KEARIFAN LOKAL</h1>
                <p>Restoran dan wisata terdekat dari Homestay Bumiharjo Syariah</p>
            </div>
            <div class="container">
                <h2 style="color:var(--dark-green); margin-bottom:20px;"><i class="fas fa-utensils"></i> Restoran dan Kuliner Terdekat</h2>
                <div class="list-wisata">
                    <div class="list-item">
                        <div class="number-badge">1</div>
                        <div>
                            <h4>Joglo Kitchen & Coffee</h4>
                            <p style="font-size:14px; color:var(--text-muted);">Restoran dan kafe dengan nuansa tradisional Joglo...<br>
                            📍 Alamat: Jalan Badrawati No. 30...<br>
                            🚗 Perkiraan jarak: ± 7-10 menit dari homestay</p>
                        </div>
                    </div>
                    <div class="list-item">
                        <div class="number-badge">2</div>
                        <div>
                            <h4>Nalendro Spa & Cafe Borobudur</h4>
                            <p style="font-size:14px; color:var(--text-muted);">Kafe & restoran dengan suasana teduh dan asri...<br>
                            📍 Alamat: Borobudur-Ngadiharjo...<br>
                            🚗 Perkiraan jarak: ± 12-15 menit dari homestay</p>
                        </div>
                    </div>
                    <div class="list-item">
                        <div class="number-badge">3</div>
                        <div>
                            <h4>Mangut Beong</h4>
                            <p style="font-size:14px; color:var(--text-muted);">Kuliner khas Magelang berupa ikan beong yang gurih dan smoky<br>
                            📍 Alamat: Setanu, Borobudur<br>
                            🚗 Perkiraan jarak: ± 2-3 km dari homestay</p>
                        </div>
                    </div>                    
                </div>
            </div>
        `,

        hubungiKami: `
            <div class="container">
                <h2 class="section-title">Hubungi Kami</h2>
                <p style="text-align:center; margin-bottom:40px;">Silakan hubungi kami melalui WhatsApp untuk pemesanan dan informasi homestay</p>
                
                <div class="hubungi-box">
                    <i class="fab fa-whatsapp fa-3x" style="color:var(--accent-green)"></i>
                    <h3>Hubungi Kami via WhatsApp</h3>
                    <p>Respon cepat & ramah dari admin kami</p>
                    <div class="whatsapp-btn" style="cursor:pointer;" onclick="window.open('https://wa.me/628121588380')">
                        <i class="fab fa-whatsapp"></i> +62812-1588-380
                    </div>
                    <p style="font-size:14px; margin-bottom:15px;">Admin aktif setiap hari 07.00 - 22.00 WIB</p>
                    <ul style="list-style:none; text-align:left; display:inline-block; font-size:14px;">
                        <li>✔️ Pemesanan kamar</li>
                        <li>✔️ Cek ketersediaan</li>
                        <li>✔️ Info harga & fasilitas</li>
                    </ul>
                </div>

                <div class="ketentuan-list">
                    <h3 style="margin-bottom:15px; color:var(--gold);">Ketentuan Menginap</h3>
                    <p><i class="fas fa-ban"></i> Tidak menerima pasangan non-mahrom</p>
                    <p><i class="fas fa-wine-glass-alt"></i> Tidak diperbolehkan minum alkohol</p>
                    <p><i class="fas fa-moon"></i> Jam tenang pukul 22.00 WIB</p>
                    <p><i class="fas fa-clock"></i> Check-in 14.00 | Check-out 12.00</p>
                </div>

                <div class="hubungi-box" style="margin-top: 40px; background: var(--light-green); text-align: left;">
                    <h3 style="color:var(--dark-green); margin-bottom: 20px;"><i class="fas fa-star" style="color:var(--gold)"></i> Berikan Ulasan Anda</h3>
                    <form id="formUlasan" onsubmit="app.kirimUlasan(event)">
                        <input type="text" id="namaUlasan" placeholder="Nama Anda" required style="width: 100%; padding: 12px; margin-bottom: 15px; border: 1px solid #ccc; border-radius: 5px; font-family:var(--font-body);">
                        
                        <select id="ratingUlasan" required style="width: 100%; padding: 12px; margin-bottom: 15px; border: 1px solid #ccc; border-radius: 5px; font-family:var(--font-body);">
                            <option value="" disabled selected>Pilih Rating (Bintang)</option>
                            <option value="5">⭐⭐⭐⭐⭐ (Sangat Puas)</option>
                            <option value="4">⭐⭐⭐⭐ (Puas)</option>
                            <option value="3">⭐⭐⭐ (Cukup)</option>
                            <option value="2">⭐⭐ (Kurang)</option>
                            <option value="1">⭐ (Sangat Kurang)</option>
                        </select>
                        
                        <textarea id="komentarUlasan" placeholder="Tuliskan pengalaman Anda menginap di homestay kami..." required style="width: 100%; padding: 12px; margin-bottom: 15px; border: 1px solid #ccc; border-radius: 5px; min-height: 100px; font-family:var(--font-body);"></textarea>
                        
                        <button type="submit" class="btn-primary" style="width: 100%;">KIRIM ULASAN</button>
                    </form>
                </div>
            </div>
        `,
    },

 // --- BAGIAN YANG DITAMBAHKAN: FUNGSI UNTUK AMBIL DATA PHP ---
    fetchKamar: function() {
        const contentArea = document.getElementById('app-content');
        contentArea.innerHTML = `<div class="container"><p style="text-align:center;">Memuat data kamar...</p></div>`;

        fetch('api_kamar.php')
            .then(response => response.json())
            .then(data => {
                let htmlKamar = `
                    <div class="hero-section" style="height: 40vh; background-image: url('https://images.unsplash.com/photo-1582719478250-c89cae4dc85b?q=80');">
                        <h1>Pilih Kamar Nyaman Sesuai Kebutuhan Anda !</h1>
                    </div>
                    <div class="container">
                        <h2 class="section-title">PILIH KAMAR</h2>
                        <div class="kamar-list">`;

                data.forEach(kamar => {
                    // Logika menentukan tombol detail berdasarkan nama kamar dari database
                    let slug = "Standard";
                    let imgUrl = "image/standar-2.jpeg";
                    
                    if(kamar.nama_kamar.includes("Keluarga")) {
                        slug = "Family";
                        imgUrl = "image/famili-1.jpeg";
                    } else if(kamar.nama_kamar.includes("Deluxe")) {
                        slug = "Deluxe";
                        imgUrl = "image/dulux-1.jpeg";
                    }

                    htmlKamar += `
                        <div class="kamar-card">
                            <img src="${imgUrl}" alt="${kamar.nama_kamar}">
                            <div class="kamar-info">
                                <h3>${kamar.nama_kamar}</h3>
                                <p class="kamar-price">Status: ${kamar.kamar_tersedia > 0 ? 'Tersedia' : 'Penuh'}</p>
                                <div class="kamar-fasilitas">
                                    <span><i class="fas fa-door-open"></i> Sisa: ${kamar.kamar_tersedia} Unit</span>
                                    <span><i class="fas fa-wifi"></i> WiFi</span>
                                </div>
                                <div class="kamar-actions">
                                    <button class="btn-outline" onclick="app.render('detail${slug}')">LIHAT DETAILNYA</button>
                                    <button class="btn-primary" 
                                        ${kamar.kamar_tersedia <= 0 ? 'disabled style="background:gray;"' : `onclick="app.render('pilih${slug}')"`}>
                                        ${kamar.kamar_tersedia > 0 ? 'PILIH' : 'PENUH'}
                                    </button>
                                </div>
                            </div>
                        </div>`;
                });

                htmlKamar += `</div></div>`;
                contentArea.innerHTML = htmlKamar;
            })
            .catch(err => {
                contentArea.innerHTML = `<p style="text-align:center; color:red;">Gagal memuat data. Pastikan koneksi.php dan api_kamar.php sudah benar.</p>`;
            });
    },

    kirimUlasan: function(e) {
        e.preventDefault();
        const nama = document.getElementById('namaUlasan').value;
        const rating = document.getElementById('ratingUlasan').value;
        const komentar = document.getElementById('komentarUlasan').value;

        fetch('api_ulasan.php', {
            method: 'POST',
            body: JSON.stringify({ nama: nama, rating: rating, komentar: komentar }),
            headers: { 'Content-Type': 'application/json' }
        })
        .then(res => res.json())
        .then(data => {
            if(data.status === 'success') {
                alert('Terima kasih! Ulasan Anda telah dikirim dan menunggu persetujuan admin.');
                document.getElementById('formUlasan').reset();
            } else {
                alert('Gagal mengirim ulasan.');
            }
        });
    },

    fetchUlasanBeranda: function() {
        fetch('api_ulasan.php')
        .then(res => res.json())
        .then(data => {
            let container = document.getElementById('ulasan-container');
            if(!container) return;
            
            if(data.length === 0) {
                container.innerHTML = '<p style="text-align:center; grid-column: 1 / -1;">Belum ada ulasan untuk ditampilkan.</p>';
                return;
            }

            let html = '';
            data.forEach(item => {
                let stars = '★'.repeat(item.rating) + '☆'.repeat(5 - item.rating);
                html += `
                <div class="ulasan-card">
                    <div class="stars" style="color:var(--gold); margin-bottom:15px; font-size:16px;">${stars}</div>
                    <p>"${item.komentar}"</p>
                    <div class="ulasan-user" style="display:flex; align-items:center; gap:10px;">
                        <img src="https://ui-avatars.com/api/?name=${encodeURIComponent(item.nama_tamu)}&background=random&color=fff&rounded=true" style="width: 35px; height: 35px;">
                        <div><strong style="display:block; font-size:13px; color:var(--text-dark);">${item.nama_tamu}</strong></div>
                    </div>
                </div>`;
            });
            container.innerHTML = html;
        });
    },


    render: function(pageId) {
        if (pageId === 'kamar') {
            this.fetchKamar();
        } else {
            document.getElementById('app-content').innerHTML = this.pages[pageId];
            
            
            if(pageId === 'beranda') {
                this.fetchUlasanBeranda();
            }
        }
        
        // Update menu aktif
        document.querySelectorAll('.nav-links li').forEach(li => li.classList.remove('active'));
        const navItem = document.getElementById('nav-' + pageId);
        if(navItem) navItem.classList.add('active');

        window.scrollTo(0, 0);
    }
};

window.onload = () => app.render('beranda');