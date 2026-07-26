<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bersih Desa</title>

    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    <style>
*{
    margin:0;
    padding:0;
    box-sizing:border-box;
    font-family:'Poppins',sans-serif;
    scroll-behavior:smooth;
}

html{
    overflow-x:hidden;
}

body{
    background:#ffffff;
    color:#333;
    overflow-x:hidden;
    max-width:100%;
}

.container{
    width:100%;
    max-width:1400px;
    margin:0 auto;
    padding:0 40px;
}

/* ================= NAVBAR ================= */

.navbar-wrapper{
    width:100%;
    background:#ffffff;
    position:sticky;
    top:0;
    z-index:100;
    border-bottom:2px solid #CDE9CF;
    box-shadow:0 2px 10px rgba(27,94,32,.05);
}

.navbar{
    width:100%;
    max-width:1400px;
    margin:0 auto;
    padding:12px 40px;
    display:flex;
    justify-content:space-between;
    align-items:center;
    flex-wrap:wrap;
    gap:10px;
    position:relative;
}

.logo{
    display:flex;
    align-items:center;
    gap:10px;
    flex-wrap:wrap;
    min-width:0;
    margin-left:-70px;
}

.logo-img{
    height:52px;
    width:auto;
    object-fit:contain;
    flex-shrink:0;
}

/* Logo UBP dan Logo KKN dipisah class-nya masing-masing karena ukuran aslinya beda.
   Atur lebar/tinggi di sini sesuai kebutuhan logo masing-masing tanpa mengubah yang lain. */
.logo-img-ubp{
    width:60px;
    height:60px;
    margin-top: -10px;
}

.logo-img-kkn{
    width:44px;
    height:50px;
}

.logo-text{
    min-width:0;
    margin-left: 30px;
}

.logo-text h3{
    color: #1c5d2e;
    font-size:17px;
    margin-top: 8px;
}

.logo-text small{
    color: #888;
    font-size: 13px;      /* sebelumnya 12px */
    font-weight:400;     /* supaya sedikit lebih tegas */
    display:block;
    margin-top:2px;
}

.menu{
    display:flex;
    list-style:none;
    gap:28px;
    align-items:center;
    margin-left:auto;
    margin-right:-50px;
}

.menu li{
    display:flex;
    align-items:center;
}

.menu a{
    text-decoration:none;
    color:#888;
    font-weight:500;
    font-size:15px;
    transition:.25s;
    white-space:nowrap;
}

.menu a:hover,
.menu a:active,
.menu .active{
    color:#2e7d32;
}

/* Item "Kontak" + ikon garis-tiga untuk menu fitur */
.kontak-item{
    display:flex;
    align-items:center;
    gap:18px;
    position:relative;
}

.fitur-toggle{
    display:flex;
    flex-direction:column;
    justify-content:center;
    gap:4px;
    width:20px;
    height:20px;
    background:none;
    border:none;
    cursor:pointer;
    padding:0;
    margin-left:18px;
}

.fitur-toggle span{
    display:block;
    width:100%;
    height:2px;
    background:#888;
    border-radius:2px;
    transition:.25s;
}

.fitur-toggle:hover span{
    background:#2e7d32;
}

.fitur-dropdown{
    list-style:none;
    display:none;
    position:absolute;
    top:calc(100% + 14px);
    right:0;
    background:#ffffff;
    min-width:190px;
    padding:10px 0;
    border-radius:10px;
    box-shadow:0 10px 20px rgba(0,0,0,.12);
    border:1px solid #E3F1E4;
    z-index:50;
}

.fitur-dropdown.open{
    display:block;
}

.fitur-dropdown li a{
    display:block;
    padding:8px 18px;
    font-size:14px;
    color:#555;
    text-decoration:none;
    transition:.2s;
}

.fitur-dropdown li a:hover{
    background:#F1F8F2;
    color:#2e7d32;
}

/* Toggle burger, disembunyikan di desktop */
.menu-toggle{
    display:none;
    flex-direction:column;
    justify-content:center;
    gap:5px;
    width:32px;
    height:32px;
    background:none;
    border:none;
    cursor:pointer;
    padding:0;
}

.menu-toggle span{
    display:block;
    width:100%;
    height:2px;
    background:#888;
    border-radius:2px;
    transition:.25s;
}

.menu-toggle:hover span{
    background:#2e7d32;
}

/* ================= SECTION WRAPPERS ================= */

.hero-wrapper{
    width:100%;
    background:linear-gradient(135deg,#EFFBF0 0%,#FFFFFF 100%);
}

.feature-wrapper{
    width:100%;
    background:linear-gradient(135deg,#2E7D32 0%,#1B5E20 100%);
}

.about-wrapper{
    width:100%;
    background:#DDF2DF;
}

.contact-wrapper{
    width:100%;
    background:#ffffff;
    border-top:1px solid #E3F1E4;
}

/* ================= HERO ================= */

.hero{
    padding:55px 0;
    display:flex;
    justify-content:space-between;
    align-items:center;
    gap:30px;
}

.hero-text{
    width:48%;
    min-width:0;
}

.hero-text h1{
    font-size:38px;
    line-height:48px;
    margin-bottom:16px;
}

.hero-text span{
    color:#2e7d32;
}

.hero-text p{
    font-size:16px;
    line-height:27px;
    color:#666;
}

.hero-image{
    width:45%;
    min-width:0;
}

.hero-image img{
    width:100%;
    max-width:100%;
    height:auto;
    display:block;
}

/* ================= FEATURE ================= */

.feature-title{
    color:#ffffff;
    font-size:28px;
    font-weight:700;
    text-align:center;
    padding-top:30px;
}

.feature{
    padding:40px 0;
    display:flex;
    gap:20px;
}

.card{
    background:#fff;
    width:33%;
    min-width:0;
    border-radius:16px;
    padding:20px;
    display:flex;
    gap:15px;
    align-items:center;
    transition:.3s;
    box-shadow:0 8px 20px rgba(0,0,0,.08);
    text-decoration:none;
    color:inherit;
    cursor:default;
    transition:transform .3s ease, box-shadow .3s ease; 
}

.card:hover{
    transform:translateY(-8px) scale(1.03);
    box-shadow:0 15px 30px rgba(0,0,0,.15);
}

.icon{
    width:55px;
    height:55px;
    border-radius:14px;
    background:#E1F5E3;
    display:flex;
    justify-content:center;
    align-items:center;
    font-size:24px;
    flex-shrink:0;
    color:#2e7d32;
}

.number{
    color:#2e7d32;
    font-weight:bold;
    font-size:14px;
    margin-bottom:3px;
}

.title{
    font-size:17px;
    font-weight:600;
}

.subtitle{
    color:#666;
    font-size:14px;
}

/* ================= TENTANG ================= */

.about{
    padding:45px 0;
    text-align:center;
}

.about h2{
    color:#2e7d32;
    font-size:24px;
    margin-bottom:18px;
}

.about p{
    max-width:1250px;
    margin:auto;
    color:#666;
    line-height:27px;
    font-size:15px;
    text-align:justify;
}

/* ================= KONTAK ================= */

.contact{
    padding:28px 0;
    text-align:center;
}

.contact-info{
    display:flex;
    justify-content:center;
    align-items:center;
    flex-wrap:wrap;
    gap:35px;
}

.contact-info-item{
    display:flex;
    align-items:center;
    gap:10px;
}

.contact-info-item .icon-small{
    width:18px;
    height:18px;
    flex-shrink:0;
    color:#2e7d32;
}

.contact-info-item strong{
    color:#2e7d32;
    font-weight:600;
    font-size:14px;
}

.contact-info-item span{
    color:#555;
    font-size:14px;
}

/* ================= FOOTER ================= */

footer{
    width:100%;
    background:linear-gradient(135deg,#1B5E20 0%,#123F16 100%);
    color:#fff;
    text-align:center;
    padding: 20px 12px;
}

footer p{
    font-size:14px;
}

/* ================= RESPONSIVE ================= */

/* Laptop */
@media (max-width: 1200px){

    .container{
        padding:0 30px;
    }

    .navbar{
        padding:12px 30px;
    }

    .hero-text h1{
        font-size:34px;
        line-height:44px;
    }

}

/* Tablet - mulai muncul toggle burger */
@media (max-width: 900px){

    .container{
        padding:0 25px;
    }

    .navbar{
        padding:12px 25px;
    }

    .menu-toggle{
        display:flex;
    }

    .menu{
        display:none;
        position:absolute;
        top:100%;
        left:0;
        width:100%;
        background:#ffffff;
        flex-direction:column;
        align-items:center;
        gap:16px;
        padding:18px 0;
        box-shadow:0 10px 15px rgba(0,0,0,.06);
        border-bottom:1px solid #E3F1E4;
        margin-left:0;
        margin-right:0;
    }

    .menu.open{
        display:flex;
    }

    .kontak-item{
        flex-direction:column;
        gap:6px;
    }

    .fitur-toggle{
        display:none;
    }

    .fitur-dropdown{
        display:block;
        position:static;
        transform:none;
        top:auto;
        left:auto;
        right:auto;
        background:none;
        border:none;
        box-shadow:none;
        padding:2px 0 0;
        min-width:0;
        text-align:center;
    }

    .hero{
        flex-direction:column-reverse;
        text-align:center;
        padding:35px 0;
    }

    .hero-text,
    .hero-image{
        width:100%;
    }

    .hero-text h1{
        font-size:30px;
        line-height:40px;
    }

    .hero-text p{
        font-size:15px;
        line-height:25px;
    }

    .hero-image{
        margin-bottom:25px;
        max-width:320px;
        margin-left:auto;
        margin-right:auto;
    }

    .feature{
        flex-direction:column;
        padding:30px 0;
        gap:22px;
    }

    .card{
        width:100%;
    }

    .about{
        padding:35px 0;
    }

    .contact{
        padding:24px 0;
    }

}

/* HP */
@media (max-width: 768px){

    .container{
        padding:0 24px;
    }

    .navbar{
        padding:10px 24px;
    }

    .logo-img{
        height:44px;
        width:auto;
    }

    .logo-text h3{
        font-size:15px;
    }

    .logo-text small{
        font-size:11px;
    }

    .about h2{
        font-size:21px;
    }

    .contact-info{
        flex-direction:column;
        align-items:center;
        gap:14px;
    }

    footer{
        padding:24px 20px;
    }

    footer p{
        font-size:13px;
    }

}

/* HP kecil */
@media (max-width: 480px){

    .container{
        padding:0 22px;
    }

    .navbar{
        padding:8px 20px;
    }

    .logo-img{
        height:38px;
        width:auto;
    }

    .logo-text small{
        display:none;
    }

    .hero-text h1{
        font-size:24px;
        line-height:32px;
    }

    .hero-text p{
        font-size:14px;
        line-height:22px;
    }

    .card{
        padding:16px;
    }

    .feature{
        gap:18px;
    }

    .icon{
        width:48px;
        height:48px;
        font-size:20px;
    }

    .title{
        font-size:16px;
    }

    .about p{
        font-size:14px;
        line-height:24px;
        text-align:left;
    }

}
    </style>

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">
    <script type="module" src="https://unpkg.com/ionicons@7.1.0/dist/ionicons/ionicons.esm.js"></script>
    <script nomodule src="https://unpkg.com/ionicons@7.1.0/dist/ionicons/ionicons.js"></script>

</head>
<body>

<header class="navbar-wrapper">
    <nav class="navbar">

        <div class="logo">

            <img src="{{ asset('images/logo_ubp.png') }}" class="logo-img logo-img-ubp" alt="Logo UBP">

            <img src="{{ asset('images/logo_kkn.png') }}" class="logo-img logo-img-kkn" alt="Logo KKN">

            <div class="logo-text">
                <h3>KKN Bantarjaya 2026</h3>
                <small>Bersama Membangun Lingkungan Bersih</small>
            </div>
        </div>

        <ul class="menu" id="navMenu">
            <li><a href="#">Beranda</a></li>
            <li><a href="#tentang">Tentang</a></li>
            <li class="kontak-item">
                <a href="#kontak">Lokasi Desa</a>
                <button class="fitur-toggle" id="fiturToggle" aria-label="Buka menu fitur">
                    <span></span>
                    <span></span>
                    <span></span>
                </button>
                <ul class="fitur-dropdown" id="fiturDropdown">
                    <li><a href="gotong-royong.html">Gotong Royong</a></li>
                    <li><a href="{{ route('bank-sampah') }}">Bank Sampah</a></li>
                    <li><a href="kreativitas.html">Kreativitas</a></li>
                </ul>
            </li>
        </ul>

        <button class="menu-toggle" id="menuToggle" aria-label="Buka menu">
            <span></span>
            <span></span>
            <span></span>
        </button>

    </nav>
</header>

<section class="hero-wrapper">
    <div class="container hero">

        <div class="hero-text">

            <h1>
                Bersama Kelola Sampah,
                <br>
                <span>Wujudkan Lingkungan Bersih</span>
            </h1>

            <p>
                KKN Universitas Buana Perjuangan Karawang mengajak masyarakat
                Desa Bantarjaya untuk menjaga kebersihan lingkungan melalui
                gotong royong, pengelolaan Bank Sampah, dan pemanfaatan sampah
                menjadi sesuatu yang lebih bermanfaat.
            </p>

        </div>

        <div class="hero-image">

            <img src="{{ asset('images/hero.png') }}" alt="Hero">

        </div>

    </div>
</section>

<section id="fitur" class="feature-wrapper">
    <h2 class="feature-title">Menu Utama</h2>
    <div class="container feature">

        <div class="card">

            <div class="icon"><ion-icon name="calendar-outline"></ion-icon></div>

            <div>
                <div class="number">01</div>
                <div class="title">Gotong Royong</div>
                <div class="subtitle">& Bersih-Bersih</div>
            </div>

        </div>

        <div class="card">

            <div class="icon"><i class="bi bi-recycle"></i></div>

            <div>
                <div class="number">02</div>
                <div class="title">Bank Sampah</div>
                <div class="subtitle">Kelola Sampah</div>
            </div>

        </div>

        <div class="card">

            <div class="icon"><ion-icon name="bulb-outline"></ion-icon></div>

            <div>
                <div class="number">03</div>
                <div class="title">Kreativitas</div>
                <div class="subtitle">dari Sampah</div>
            </div>

        </div>

    </div>
</section>

<section id="tentang" class="about-wrapper">
    <div class="container about">

        <h2>Tentang Program</h2>
        <p>
            Website ini dibuat sebagai media informasi mengenai program kerja Kuliah
            Kerja Nyata (KKN) Universitas Buana Perjuangan Karawang di Desa Bantarjaya.
            Melalui website ini, masyarakat dapat mengetahui berbagai kegiatan yang
            dilaksanakan, seperti gotong royong, pengelolaan sampah melalui Bank Sampah,
            serta pemanfaatan sampah menjadi produk yang lebih bermanfaat. Diharapkan
            kegiatan ini dapat meningkatkan kesadaran masyarakat untuk menjaga
            kebersihan lingkungan dan membangun kebiasaan hidup yang lebih bersih,
            sehat, serta peduli terhadap kelestarian lingkungan.
        </p>
    </div>
</section>

<section id="kontak" class="contact-wrapper">
    <div class="container contact">

        <div class="contact-info">

            <div class="contact-info-item">
                <svg class="icon-small" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M20 10c0 6-8 12-8 12s-8-6-8-12a8 8 0 0 1 16 0Z"/><circle cx="12" cy="10" r="3"/></svg>
                <span><strong>Alamat:</strong> Desa Bantarjaya, Jl. Raya Pebayuran, Kp. Pintu (RT.03/RW.03), kode pos 17710</span>
            </div>

        </div>

    </div>
</section>

<footer>

    <p>
        © 2026 KKN Desa Bantarjaya - Universitas Buana Perjuangan Karawang
    </p>

</footer>

<script>
    document.getElementById('menuToggle').addEventListener('click', function(){
        document.getElementById('navMenu').classList.toggle('open');
    });

    document.getElementById('fiturToggle').addEventListener('click', function(e){
        e.preventDefault();
        e.stopPropagation();
        document.getElementById('fiturDropdown').classList.toggle('open');
    });

    document.addEventListener('click', function(e){
        var dropdown = document.getElementById('fiturDropdown');
        var toggle = document.getElementById('fiturToggle');
        if(!dropdown.contains(e.target) && e.target !== toggle){
            dropdown.classList.remove('open');
        }
    });

    document.querySelectorAll('.menu a').forEach(function(link){
        link.addEventListener('click', function(){
            document.querySelectorAll('.menu a').forEach(function(l){ l.classList.remove('active'); });
            link.classList.add('active');
            document.getElementById('navMenu').classList.remove('open');
            document.getElementById('fiturDropdown').classList.remove('open');
        });
    });
</script>

</body>
</html>