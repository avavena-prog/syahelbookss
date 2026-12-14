
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="theme-color" content="#39491f">
  <meta name="description" content="Temukan bacaan favoritmu di Syahel Books.">

  <title>Syahel Books — Find Your Next Story</title>

  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

  <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Playfair+Display:ital,wght@0,500;0,600;0,700;1,500;1,600&display=swap" rel="stylesheet">

  <link rel="stylesheet" href="style.css">
</head>

<body>

<!-- ANNOUNCEMENT -->
<div class="announcement">
  A GOOD BOOK IS A QUIET KIND OF MAGIC
  <span>✳</span>
  TEMUKAN CERITAMU DI SINI
</div>

<!-- HEADER -->
<header class="header">

  <!-- LOGO + NAMA BRAND -->
  <a class="brand" href="#home" aria-label="Syahel Books beranda">

    <img
      id="syahelLogo"
      src="assets/logo-syahel.png"
      alt="Logo Syahel Books"
    >

    <span class="brand-text">
      <strong>Syahel <em>Books</em></strong>
      <small>READ · DISCOVER · GROW</small>
    </span>

  </a>

  <!-- DESKTOP NAVIGATION -->
  <nav class="desktop-nav">
    <a href="#home">Beranda</a>
    <a href="#collection">Koleksi Buku</a>
    <a href="#about">Tentang Kami</a>
    <a href="#contact">Kontak</a>
  </nav>

  <!-- HEADER ACTIONS -->
  <div class="header-actions">

    <button class="cart-trigger" id="openCart">
      ♧ <span>Keranjang</span>
      <i id="cartCount">0</i>
    </button>

    <button class="menu-trigger" id="menuTrigger">
      ☰
    </button>

  </div>

</header>

<!-- MOBILE NAVIGATION -->
<nav class="mobile-nav" id="mobileNav">
  <a href="#home">Beranda</a>
  <a href="#collection">Koleksi Buku</a>
  <a href="#about">Tentang Kami</a>
  <a href="#contact">Kontak</a>
</nav>

<main>

  <!-- HERO SECTION -->
  <section class="hero" id="home">

    <div class="hero-copy">

      <div class="eyebrow">
        YOUR NEXT CHAPTER STARTS HERE
      </div>

      <h1>
        Setiap buku,<br>
        punya <em>cerita.</em>
      </h1>

      <p>
        Temukan bacaan yang menemani pikiran,
        membuka sudut pandang, dan membuatmu
        jatuh cinta pada dunia baru.
      </p>

      <div class="hero-actions">

        <a class="button-primary" href="#collection">
          Jelajahi koleksi <span>↗</span>
        </a>

        <a class="underlined-link" href="#about">
          Kenali Syahel Books →
        </a>

      </div>

      <div class="hero-note">

        <span class="note-symbol">✳</span>

        <span>
          <b>Curated with care</b>
          <small>Dipilih untuk pembaca yang penuh rasa ingin tahu.</small>
        </span>

      </div>

    </div>

    <!-- HERO ART -->
    <div class="hero-art">

      <div class="hero-sun"></div>

      <div class="hero-sticker">
        THE ART<br>OF <i>READING</i>
      </div>

      <div class="book-stack">

        <div class="decor-book book-back">
          THE QUIET<br>HOURS
        </div>

        <div class="decor-book book-mid">
          GROW<br>THROUGH<br>WORDS
        </div>

        <div class="decor-book book-front">
          <small>A SYAHEL BOOKS SELECTION</small>
          <b>little<br><i>stories</i></b>
          <span>✳</span>
        </div>

      </div>

      <div class="art-caption">
        VOL. 01 — THE READING EDIT
      </div>

    </div>

    <div class="hero-bottom">
      <span>01 / 03</span>
      <span class="hero-rule"></span>
      <span>SCROLL TO EXPLORE ↓</span>
    </div>

  </section>

  <!-- BENEFITS -->
  <section class="benefits">

    <div>
      <span>✳</span>
      <p>
        <b>Pilihan bacaan</b>
        <small>Kurasi untuk setiap rasa ingin tahu</small>
      </p>
    </div>

    <div>
      <span>◇</span>
      <p>
        <b>Belanja praktis</b>
        <small>Pilih buku, masukkan keranjang</small>
      </p>
    </div>

    <div>
      <span>♡</span>
      <p>
        <b>Layanan personal</b>
        <small>Hubungi kami dengan mudah</small>
      </p>
    </div>

  </section>

  <!-- COLLECTION -->
  <section class="section collection" id="collection">

    <div class="section-heading">

      <div>
        <div class="eyebrow">THE BOOKSHELF</div>

        <h2>
          Temukan bacaan<br>
          <em>favoritmu.</em>
        </h2>
      </div>

      <p>
        Dari halaman pertama sampai kalimat terakhir,
        selalu ada sesuatu yang bisa kamu temukan.
      </p>

    </div>

    <!-- FILTER DAN SEARCH -->
    <div class="catalogue-tools">

      <div class="category-tabs" id="categoryTabs">

        <button class="active" data-category="Semua">
          Semua
        </button>

        <button data-category="Fiksi">
          Fiksi
        </button>

        <button data-category="Pengembangan Diri">
          Pengembangan Diri
        </button>

        <button data-category="Klasik">
          Klasik
        </button>

        <button data-category="Pendidikan">
          Pendidikan
        </button>

      </div>

      <div class="search-sort">

        <input
          id="searchInput"
          type="search"
          placeholder="Cari judul atau penulis..."
        >

        <select id="sortSelect">
          <option value="featured">Urutan pilihan</option>
          <option value="low">Harga terendah</option>
          <option value="high">Harga tertinggi</option>
        </select>

      </div>

    </div>

    <!-- PRODUCT GRID -->
    <div class="product-grid" id="productGrid"></div>

    <div class="catalogue-foot">
      <span>BOOKS FOR EVERY KIND OF CURIOUS MIND</span>
      <span>✳</span>
      <span id="productCount">0 BOOKS</span>
    </div>

  </section>

  <!-- QUOTE -->
  <section class="quote-band">

    <span class="quote-mark">“</span>

    <p>
      Books are a uniquely portable<br>
      <em>magic.</em>
    </p>

    <small>— STEPHEN KING</small>

  </section>

  <!-- ABOUT -->
  <section class="section story" id="about">

    <div class="story-art">

      <div class="story-frame">

        <span class="story-orbit"></span>

        <div class="story-book">
          S<span>✳</span>
        </div>

        <small>EST. WITH LOVE FOR BOOKS</small>

      </div>

    </div>

    <div class="story-copy">

      <div class="eyebrow">A NOTE FROM US</div>

      <h2>
        Bukan sekadar<br>
        membaca, tapi <em>merasakan.</em>
      </h2>

      <p>
        Syahel Books hadir untuk mempertemukan pembaca
        dengan cerita, pengetahuan, dan inspirasi baru.
        Kami percaya setiap buku punya waktunya sendiri
        untuk ditemukan.
      </p>

      <p>
        Ambil jeda sejenak, pilih satu cerita, lalu biarkan
        halaman-halamannya membawamu lebih jauh.
      </p>

      <a class="underlined-link" href="#collection">
        Temukan buku pilihan ↗
      </a>

    </div>

  </section>

  <!-- NEWSLETTER -->
  <section class="newsletter">

    <div>

      <div class="eyebrow light">
        A LITTLE NOTE FOR YOU
      </div>

      <h2>
        Stay curious.<br>
        <em>Keep reading.</em>
      </h2>

    </div>

    <div class="newsletter-copy">

      <p>
        Butuh rekomendasi atau ingin menanyakan
        ketersediaan buku? Kami senang membantu
        menemukan bacaan berikutnya.
      </p>

      <a class="button-light" href="#contact">
        Hubungi Syahel Books ↗
      </a>

    </div>

    <span class="newsletter-star">✳</span>

  </section>

</main>

<!-- FOOTER -->
<footer class="footer" id="contact">

  <div class="footer-grid">

    <!-- FOOTER BRAND TANPA GAMBAR LOGO -->
    <div class="footer-intro">

      <div class="footer-wordmark">
        Syahel <em>Books.</em>
      </div>

      <p>
        A little world between pages.<br>
        Temukan cerita yang tepat untukmu.
      </p>

    </div>

    <div class="footer-column">

      <h4>EXPLORE</h4>

      <a href="#home">Beranda</a>
      <a href="#collection">Koleksi Buku</a>
      <a href="#about">Tentang Kami</a>

    </div>

    <div class="footer-column">

      <h4>NEED HELP?</h4>

      <a id="footerWhatsapp" href="#">WhatsApp</a>
      <a id="footerEmail" href="mailto:hello@syahelbooks.com">Email</a>

      <span>
        Senin – Sabtu<br>
        09.00 – 17.00 WIB
      </span>

    </div>

    <div class="footer-column">

      <h4>FOLLOW OUR STORY</h4>

      <a id="instagramLink" href="#" target="_blank">
        Instagram ↗
      </a>

      <span>
        Ikuti kabar dan koleksi terbaru kami.
      </span>

    </div>

  </div>

  <div class="footer-bottom">

    <span>
      © <span id="year"></span> SYAHEL BOOKS.
    </span>

    <span>
      READ A LITTLE. DREAM A LOT. ✳
    </span>

  </div>

</footer>

<!-- OVERLAY -->
<div class="overlay" id="overlay"></div>

<!-- CART DRAWER -->
<aside class="cart-drawer" id="cartDrawer">

  <div class="drawer-heading">

    <div>
      <small>YOUR LITTLE BOOK HAUL</small>
      <h3>Keranjang <em>belanja.</em></h3>
    </div>

    <button class="close-button" id="closeCart">
      ×
    </button>

  </div>

  <div class="cart-items" id="cartItems"></div>

  <div class="cart-summary" id="cartSummary">

    <div class="subtotal">
      <span>Subtotal</span>
      <b id="cartSubtotal">Rp0</b>
    </div>

    <small>
      Ongkir akan dikonfirmasi saat pemesanan.
    </small>

    <button class="checkout-button" id="checkoutBtn">
      Lanjut ke checkout →
    </button>

  </div>

</aside>

<!-- CHECKOUT MODAL -->
<section class="checkout-modal" id="checkoutModal">

  <div class="drawer-heading">

    <div>
      <small>ALMOST YOURS</small>
      <h3>Detail <em>pesanan.</em></h3>
    </div>

    <button class="close-button" id="closeCheckout">
      ×
    </button>

  </div>

  <form id="checkoutForm">

    <label>
      Nama lengkap
      <input
        name="name"
        autocomplete="name"
        required
        placeholder="Nama penerima"
      >
    </label>

    <label>
      Nomor WhatsApp
      <input
        name="phone"
        type="tel"
        autocomplete="tel"
        required
        placeholder="08xxxxxxxxxx"
      >
    </label>

    <label>
      Alamat pengiriman
      <textarea
        name="address"
        rows="3"
        required
        placeholder="Alamat lengkap"
      ></textarea>
    </label>

    <label>
      Catatan pesanan
      <textarea
        name="notes"
        rows="2"
        placeholder="Catatan tambahan (opsional)"
      ></textarea>
    </label>

    <div class="checkout-total">
      <span>Total sementara</span>
      <b id="checkoutTotal">Rp0</b>
    </div>

    <button class="checkout-button" type="submit">
      Kirim pesanan via WhatsApp ↗
    </button>

    <p class="form-note">
      Pesanan akan dibuka sebagai pesan WhatsApp.
      Periksa kembali detailnya sebelum mengirim.
    </p>

  </form>

</section>

<!-- TOAST -->
<div class="toast" id="toast" role="status">
  Ditambahkan ke keranjang ✳
</div>

<!-- JAVASCRIPT -->
<script src="script.js"></script>

</body>
</html>
