<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bank Sampah - KKN Bantarjaya 2026</title>

    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">
    <script type="module" src="https://unpkg.com/ionicons@7.1.0/dist/ionicons/ionicons.esm.js"></script>
    <script nomodule src="https://unpkg.com/ionicons@7.1.0/dist/ionicons/ionicons.js"></script>

    <style>
*{
    margin:0;
    padding:0;
    box-sizing:border-box;
    font-family:'Poppins',sans-serif;
    scroll-behavior:smooth;
}

html, body{ height:100%; }

html{ overflow-x:hidden; }

body{
    background:#ffffff;
    color:#333;
    overflow-x:hidden;
    overflow-y:hidden;
    max-width:100%;
}

a{ color:inherit; }

.container{
    width:100%;
    max-width:1400px;
    margin:0 auto;
    padding:0 40px;
}

/* ============ TOP BAR (halaman sub) ============ */

.subnav-wrapper{
    width:100%;
    background:#ffffff;
    position:fixed;
    top:0;
    left:0;
    right:0;
    height:64px;
    display:flex;
    align-items:center;
    z-index:300;
    border-bottom:2px solid #CDE9CF;
    box-shadow:0 2px 10px rgba(27,94,32,.05);
}

.subnav{
    width:100%;
    max-width:1400px;
    margin:0 auto;
    padding:0 24px;
    display:flex;
    align-items:center;
    justify-content:space-between;
    gap:16px;
}

.subnav-left{
    display:flex;
    align-items:center;
    gap:12px;
}

.back-link{
    display:flex;
    align-items:center;
    justify-content:center;
    width:40px;
    height:40px;
    flex-shrink:0;
    text-decoration:none;
    color:#2e7d32;
    font-size:19px;
    border-radius:50%;
    border:1.5px solid #CDE9CF;
    background:#fff;
    transition:.2s;
     margin-left:-60px;
}

.back-link:hover{
    background:#F1F8F2;
    border-color:#2e7d32;
}

.subnav-title{
    display:flex;
    flex-direction:column;
    line-height:1.2;
}

.subnav-title strong{
    font-size: 20px;
    color:#1c5d2e;
}


.sidebar-toggle-mobile{
    display:none;
    align-items:center;
    gap:6px;
    background:#2e7d32;
    color:#fff;
    border:none;
    padding:8px 14px;
    border-radius:30px;
    font-size:13px;
    font-weight:600;
    cursor:pointer;
}

/* ============ HERO BANK SAMPAH ============ */

.bs-hero{
    width:100%;
    background:linear-gradient(135deg,#2E7D32 0%,#1B5E20 100%);
    padding:46px 0 60px;
    text-align:left;
    color:#fff;
}

.bs-hero .eyebrow{
    display:inline-flex;
    align-items:center;
    gap:8px;
    background:rgba(255,255,255,.12);
    padding:6px 16px;
    border-radius:30px;
    font-size:12px;
    letter-spacing:.5px;
    text-transform:uppercase;
    margin-bottom:16px;
}

.bs-hero h1{
    font-size:32px;
    margin-bottom:12px;
    max-width:800px;
    margin-left:0;
    margin-right:auto;
}

.bs-hero p{
    max-width:640px;
    margin:0;
    font-size:15px;
    line-height:24px;
    color:#E1F5E3;
}

.bs-types{
    display:flex;
    justify-content:flex-start;
    gap:16px;
    flex-wrap:wrap;
    margin-top:28px;
}

.bs-type-chip{
    display:flex;
    align-items:center;
    gap:8px;
    background:rgba(255,255,255,.14);
    border:1px solid rgba(255,255,255,.25);
    padding:8px 16px;
    border-radius:30px;
    font-size:13px;
    font-weight:500;
}

/* ============ APP SHELL: FIXED NAVBAR + FIXED SIDEBAR + SCROLLING CONTENT ============ */

.bs-sidebar{
    width:260px;
    background:#E3F1E4;
    padding:18px 0;
    position:fixed;
    left:0;
    top:64px;
    bottom:0;
    overflow-y:auto;
    overflow-x:hidden;
    z-index:250;
    border-right:1px solid #CFE6D1;
    transition:width .25s ease, transform .25s ease;
}

.sidebar-collapse-btn{
    display:flex;
    align-items:center;
    justify-content:center;
    width:32px;
    height:32px;
    position:absolute;
    top:12px;
    right:16px;
    border-radius:50%;
    background:#fff;
    border:1.5px solid #CDE9CF;
    color:#2e7d32;
    cursor:pointer;
    z-index:260;
    box-shadow:0 4px 10px rgba(27,94,32,.15);
    transition:.2s;
}

.sidebar-collapse-btn:hover{
    background:#2e7d32;
    color:#fff;
    border-color:#2e7d32;
}

.sidebar-collapse-btn i{
    font-size:15px;
    transition:transform .25s ease;
}

.bs-sidebar-label{
    font-size:11px;
    text-transform:uppercase;
    letter-spacing:1px;
    color:#5C7A5E;
    padding:56px 22px 10px;
    font-weight:600;
    white-space:nowrap;
    overflow:hidden;
}

.bs-sidebar nav a{
    display:flex;
    align-items:center;
    gap:12px;
    padding:11px 22px;
    text-decoration:none;
    color:#4C6B4E;
    font-size:14px;
    font-weight:500;
    border-left:3px solid transparent;
    white-space:nowrap;
    transition:.2s;
}

.bs-sidebar nav a i, .bs-sidebar nav a ion-icon{
    font-size:16px;
    color:#5C7A5E;
    flex-shrink:0;
    transition:.2s;
}

.bs-sidebar nav a:hover{
    background:rgba(255,255,255,.6);
    color:#1c5d2e;
}

.bs-sidebar nav a:hover i, .bs-sidebar nav a:hover ion-icon{
    color:#2e7d32;
}

.bs-sidebar nav a.active{
    background:#fff;
    color:#1c5d2e;
    border-left-color:#2e7d32;
    font-weight:600;
}

.bs-sidebar nav a.active i, .bs-sidebar nav a.active ion-icon{
    color:#2e7d32;
}

.bs-sidebar nav a .label{
    transition:opacity .15s ease;
}

/* Sidebar diciutkan jadi ikon saja (desktop) */
body.sidebar-collapsed .bs-sidebar{
    width:76px;
}

body.sidebar-collapsed .bs-sidebar-label{
    opacity:0;
    height:0;
    padding:0;
    margin:0;
}

body.sidebar-collapsed .bs-sidebar nav a{
    justify-content:center;
    padding:12px 0;
    gap:0;
}

body.sidebar-collapsed .bs-sidebar nav a .label{
    display:none;
}

body.sidebar-collapsed .sidebar-collapse-btn i{
    transform:rotate(180deg);
}

body.sidebar-collapsed #sideNav{
    margin-top:34px;
}

.bs-scroll-area{
    margin-top:64px;
    margin-left:260px;
    height:calc(100vh - 64px);
    overflow-y:auto;
    transition:margin-left .25s ease;
}

body.sidebar-collapsed .bs-scroll-area{
    margin-left:76px;
}

.bs-layout{
    width:100%;
    max-width:1400px;
    margin:0 auto;
    padding:0 40px 100px; /* sebelumnya 60px */
    margin-top:-30px;
}

.bs-content{
    max-width:100%;
    min-width:0;
}

.bs-section{
    display:none;
    background:#fff;
    border-radius:18px;
    padding:34px;
    box-shadow:0 10px 26px rgba(0,0,0,.05);
    border:1px solid #F0F5F0;
    animation:bsFadeIn .3s ease;
}

.bs-section.active{
    display:block;
}

@keyframes bsFadeIn{
    from{ opacity:0; transform:translateY(6px); }
    to{ opacity:1; transform:translateY(0); }
}

.bs-section-head{
    margin-bottom:22px;
}

.bs-section-head .tag{
    color:#2e7d32;
    font-size:12px;
    font-weight:700;
    text-transform:uppercase;
    letter-spacing:1px;
}

.bs-section-head h2{
    font-size:23px;
    color:#1c5d2e;
    margin-top:6px;
}

.bs-section-head p{
    color:#666;
    font-size:14px;
    margin-top:8px;
    line-height:23px;
    max-width:760px;
}

/* Tentang */
.about-grid{
    display:flex;
    gap:28px;
    align-items:flex-start;
    flex-wrap:wrap;
}

.about-text{
    flex:1;
    min-width:280px;
    color:#555;
    font-size:14.5px;
    line-height:25px;
    text-align:justify;
}

.about-goal{
    flex:1;
    min-width:260px;
    background:#F6FBF6;
    border:1px solid #E3F1E4;
    border-radius:14px;
    padding:20px;
    transition:.25s;
}

.about-goal:hover{
    transform:translateY(-6px);
    box-shadow:0 14px 26px rgba(0,0,0,.08);
}

.about-goal h4{
    color:#1c5d2e;
    font-size:14px;
    margin-bottom:12px;
}

.about-goal ul{
    list-style:none;
    display:flex;
    flex-direction:column;
    gap:10px;
}

.about-goal li{
    display:flex;
    gap:10px;
    font-size:13.5px;
    color:#555;
    line-height:20px;
}

.about-goal li i{
    color:#2e7d32;
    margin-top:2px;
    flex-shrink:0;
}

/* Jenis Sampah */
.jenis-grid{
    display:grid;
    grid-template-columns:repeat(3,minmax(0,1fr));
    gap:18px;
}

.jenis-card{
    background:#F6FBF6;
    border:1px solid #E3F1E4;
    border-radius:16px;
    padding:22px;
    text-align:center;
    transition:.25s;
}

.jenis-card:hover{
    transform:translateY(-6px);
    box-shadow:0 14px 26px rgba(0,0,0,.08);
}

.jenis-icon{
    width:60px;
    height:60px;
    border-radius:16px;
    background:#E1F5E3;
    color:#2e7d32;
    font-size:26px;
    display:flex;
    align-items:center;
    justify-content:center;
    margin:0 auto 14px;
}

.jenis-card h4{
    font-size:15px;
    color:#1c5d2e;
    margin-bottom:6px;
}

.jenis-card p{
    font-size:12.5px;
    color:#777;
    line-height:19px;
}

/* Cara Memilah */
.memilah-grid{
    display:grid;
    grid-template-columns:repeat(2,minmax(0,1fr));
    gap:14px;
}

.memilah-item{
    display:flex;
    gap:14px;
    background:#F6FBF6;
    border:1px solid #E3F1E4;
    border-radius:14px;
    padding:16px;
    transition:.25s;
}

.memilah-item:hover{
    transform:translateY(-6px);
    box-shadow:0 14px 26px rgba(0,0,0,.08);
}

.memilah-item .num{
    width:32px;
    height:32px;
    flex-shrink:0;
    border-radius:10px;
    background:#2e7d32;
    color:#fff;
    font-size:13px;
    font-weight:700;
    display:flex;
    align-items:center;
    justify-content:center;
}

.memilah-item h5{
    font-size:13.5px;
    color:#1c5d2e;
    margin-bottom:4px;
}

.memilah-item p{
    font-size:12.5px;
    color:#777;
    line-height:18px;
}

/* Alur Menabung - timeline */
.alur-track{
    display:flex;
    gap:0;
    overflow-x:auto;
    padding-bottom:10px;
    position:relative;
}

.alur-track::before{
    content:'';
    position:absolute;
    top:24px;
    left:10%;
    right:10%;
    height:2px;
    background:#DDF2DF;
    z-index:0;
}

.alur-step{
    flex:1;
    min-width:150px;
    text-align:center;
    position:relative;
    padding:0 10px;
}

.alur-circle{
    width:48px;
    height:48px;
    border-radius:50%;
    background:#2e7d32;
    color:#fff;
    display:flex;
    align-items:center;
    justify-content:center;
    font-weight:700;
    font-size:15px;
    margin:0 auto 12px;
    position:relative;
    z-index:1;
}

.alur-step h5{
    font-size:13px;
    color:#1c5d2e;
    margin-bottom:5px;
}

.alur-step p{
    font-size:11.5px;
    color:#888;
    line-height:16px;
}

/* Manfaat */
.manfaat-grid{
    display:grid;
    grid-template-columns:repeat(2,minmax(0,1fr));
    gap:18px;
}

.manfaat-card{
    border-radius:16px;
    padding:22px;
    transition:.25s;
}

.manfaat-card:hover{
    transform:translateY(-6px);
    box-shadow:0 14px 26px rgba(0,0,0,.08);
}

.manfaat-card.lingkungan{
    background:#F0FAF1;
    border:1px solid #DCEFDD;
}

.manfaat-card.ekonomi{
    background:#FFF8ED;
    border:1px solid #F4E7CE;
}

.manfaat-card h4{
    display:flex;
    align-items:center;
    gap:10px;
    font-size:15px;
    margin-bottom:14px;
}

.manfaat-card.lingkungan h4{ color:#1c5d2e; }
.manfaat-card.ekonomi h4{ color:#8a5a00; }

.manfaat-card ul{
    list-style:none;
    display:flex;
    flex-direction:column;
    gap:9px;
}

.manfaat-card li{
    display:flex;
    gap:8px;
    font-size:13px;
    color:#555;
    line-height:19px;
}

.manfaat-card.lingkungan li i{ color:#2e7d32; margin-top:2px;}
.manfaat-card.ekonomi li i{ color:#c98a1c; margin-top:2px;}

/* Jadwal */
.jadwal-grid{
    display:grid;
    grid-template-columns:repeat(3,minmax(0,1fr));
    gap:16px;
}

.jadwal-card{
    background:#F6FBF6;
    border:1px solid #E3F1E4;
    border-radius:14px;
    padding:20px;
    text-align:center;
    transition:.25s;
}

.jadwal-card:hover{
    transform:translateY(-6px);
    box-shadow:0 14px 26px rgba(0,0,0,.08);
}

.jadwal-card i{
    font-size:22px;
    color:#2e7d32;
    margin-bottom:10px;
    display:block;
}

.jadwal-card .label{
    font-size:11px;
    text-transform:uppercase;
    letter-spacing:.5px;
    color:#9AA79B;
    margin-bottom:4px;
}

.jadwal-card .value{
    font-size:14.5px;
    font-weight:600;
    color:#1c5d2e;
}

.jadwal-note{
    margin-top:16px;
    background:#FFF8ED;
    border:1px solid #F4E7CE;
    border-radius:12px;
    padding:14px 18px;
    font-size:13px;
    color:#8a5a00;
    display:flex;
    gap:10px;
    align-items:flex-start;
}

/* Lokasi */
.lokasi-wrap{
    display:flex;
    gap:22px;
    flex-wrap:wrap;
}

.lokasi-map{
    flex:1.4;
    min-width:280px;
    border-radius:14px;
    overflow:hidden;
    border:1px solid #E3F1E4;
    min-height:280px;
}

.lokasi-map iframe{
    width:100%;
    height:100%;
    min-height:280px;
    border:0;
    display:block;
}

.lokasi-info{
    flex:1;
    min-width:240px;
    background:#F6FBF6;
    border:1px solid #E3F1E4;
    border-radius:14px;
    padding:22px;
}

.lokasi-info h4{
    font-size:14px;
    color:#1c5d2e;
    margin-bottom:12px;
}

.lokasi-info p{
    font-size:13.5px;
    color:#555;
    line-height:22px;
    margin-bottom:16px;
}

.lokasi-btn{
    display:inline-flex;
    align-items:center;
    gap:8px;
    background:#2e7d32;
    color:#fff;
    text-decoration:none;
    padding:10px 18px;
    border-radius:30px;
    font-size:13px;
    font-weight:600;
    transition:.2s;
}

.lokasi-btn:hover{ background:#1B5E20; }

/* Pengurus & Kontak */
.pengurus-grid{
    display:grid;
    grid-template-columns:repeat(3,minmax(0,1fr));
    gap:16px;
}

.pengurus-card{
    background:#F6FBF6;
    border:1px solid #E3F1E4;
    border-radius:16px;
    padding:20px;
    text-align:center;
    transition:.25s;
}

.pengurus-card:hover{
    transform:translateY(-6px);
    box-shadow:0 14px 26px rgba(0,0,0,.08);
}

.pengurus-avatar{
    width:60px;
    height:60px;
    border-radius:50%;
    background:#E1F5E3;
    color:#2e7d32;
    font-size:24px;
    display:flex;
    align-items:center;
    justify-content:center;
    margin:0 auto 12px;
}

.pengurus-card h5{
    font-size:14.5px;
    color:#1c5d2e;
    margin-bottom:3px;
}

.pengurus-card .jabatan{
    font-size:12px;
    color:#888;
    margin-bottom:14px;
}

.wa-btn{
    display:inline-flex;
    align-items:center;
    gap:6px;
    background:#2e7d32;
    color:#fff;
    text-decoration:none;
    padding:8px 14px;
    border-radius:30px;
    font-size:12.5px;
    font-weight:600;
    transition:.2s;
}

.wa-btn:hover{ background:#1B5E20; }

/* Galeri */
.galeri-grid{
    display:grid;
    grid-template-columns:repeat(3,minmax(0,1fr));
    gap:14px;
}

.galeri-item{
    position:relative;
    border-radius:14px;
    overflow:hidden;
    aspect-ratio:4/3;
    background:#EFF5EF;
    transition:.25s;
}

.galeri-item:hover{
    transform:translateY(-6px);
    box-shadow:0 14px 26px rgba(0,0,0,.15);
}

.galeri-item img{
    width:100%;
    height:100%;
    object-fit:cover;
    display:block;
}

.galeri-fallback{
    display:none;
    position:absolute;
    inset:0;
    align-items:center;
    justify-content:center;
    flex-direction:column;
    gap:6px;
    color:#B7C6B8;
    font-size:26px;
    background:#EFF5EF;
}

.galeri-fallback span{
    font-size:11px;
    color:#9AA79B;
}

.galeri-caption{
    position:absolute;
    left:0; right:0; bottom:0;
    background:linear-gradient(180deg,transparent,rgba(0,0,0,.55));
    color:#fff;
    font-size:12px;
    padding:20px 12px 10px;
}

/* ============ FOOTER ============ */

footer{
    position: fixed;
    left:0;
    right:0;
    bottom:0;
    width:auto;

    background:linear-gradient(135deg,#1B5E20 0%,#123F16 100%);
    color:#fff;
    text-align:center;
    padding:20px 12px;
    z-index:270;
}

footer p{ font-size:14px; }

/* ============ RESPONSIVE ============ */

@media (max-width: 1100px){
    .jenis-grid, .pengurus-grid, .galeri-grid, .jadwal-grid{
        grid-template-columns:repeat(2,minmax(0,1fr));
    }
    .manfaat-grid{ grid-template-columns:minmax(0,1fr); }
}

@media (max-width: 900px){

    .subnav{ padding:0 16px; }
    .container{ padding:0 24px; }

    .sidebar-toggle-mobile{ display:flex; }

    .sidebar-collapse-btn{ display:none; }

    .bs-scroll-area{
        margin-left:0 !important;
    }

    .bs-layout{
        padding:0 24px 50px;
    }

    .bs-sidebar{
        width:260px;
        top:64px;
        bottom:0;
        transform:translateX(-100%);
        box-shadow:4px 0 24px rgba(0,0,0,.15);
    }

    body.sidebar-mobile-open .bs-sidebar{
        transform:translateX(0);
    }

    .bs-content{ max-width:100%; }

    .bs-section{ padding:24px; }

    .memilah-grid{ grid-template-columns:minmax(0,1fr); }

    .alur-track{
        flex-direction:column;
        gap:22px;
    }

    .alur-track::before{ display:none; }

    .lokasi-wrap{ flex-direction:column; }
}

@media (max-width: 600px){
    .jenis-grid, .pengurus-grid, .galeri-grid, .jadwal-grid{
        grid-template-columns:minmax(0,1fr);
    }

    .bs-hero h1{ font-size:26px; }
    .bs-hero p{ font-size:14px; }
}

    </style>
</head>
<body>

<!-- ============ SUB NAVBAR ============ -->
<header class="subnav-wrapper">
    <div class="subnav">
        <div class="subnav-left">
            <a href="/" class="back-link">
                <i class="bi bi-arrow-left"></i>
            </a>
            <div class="subnav-title">
                <strong>Bank Sampah</strong>
            </div>
        </div>

        <button class="sidebar-toggle-mobile" id="sidebarToggleMobile">
            <i class="bi bi-list"></i> Fitur
        </button>
    </div>
</header>

<!-- ============ SIDEBAR (FIXED, DI LUAR AREA SCROLL) ============ -->
<aside class="bs-sidebar" id="bsSidebar">
    <button class="sidebar-collapse-btn" id="sidebarCollapseBtn" aria-label="Ciutkan menu">
        <i class="bi bi-chevron-left"></i>
    </button>
    <div class="bs-sidebar-label">Fitur Bank Sampah</div>
    <nav id="sideNav">
        <a href="#tentang" data-tab="tentang" class="active"><i class="bi bi-info-circle"></i><span class="label">Tentang</span></a>
        <a href="#jenis" data-tab="jenis"><i class="bi bi-recycle"></i><span class="label">Jenis Sampah</span></a>
        <a href="#memilah" data-tab="memilah"><i class="bi bi-funnel"></i><span class="label">Cara Memilah</span></a>
        <a href="#alur" data-tab="alur"><i class="bi bi-arrow-repeat"></i><span class="label">Alur Menabung</span></a>
        <a href="#jadwal" data-tab="jadwal"><i class="bi bi-calendar-check"></i><span class="label">Jadwal</span></a>
        <a href="#lokasi" data-tab="lokasi"><i class="bi bi-geo-alt"></i><span class="label">Lokasi</span></a>
        <a href="#pengurus" data-tab="pengurus"><i class="bi bi-people"></i><span class="label">Pengurus & Kontak</span></a>
        <a href="#galeri" data-tab="galeri"><i class="bi bi-images"></i><span class="label">Galeri Kegiatan</span></a>
    </nav>
</aside>

<!-- ============ AREA SCROLL (HERO + KONTEN) ============ -->
<main class="bs-scroll-area" id="bsScrollArea">

<!-- ============ HERO (isi berubah sesuai menu aktif) ============ -->
<section class="bs-hero">
    <div class="container">
        <span class="eyebrow" id="heroEyebrow"><i class="bi bi-recycle"></i> <span id="heroTag">Tentang</span></span>
        <h1 id="heroTitle">Kenali Bank Sampah</h1>
        <p id="heroDesc">Bank Sampah adalah program pengelolaan sampah dengan sistem menabung, warga menyetorkan sampah yang sudah dipilah dan mendapatkan nilai dari sampah tersebut.</p>
    </div>
</section>

<!-- ============ KONTEN ============ -->
<div class="bs-layout">

    <div class="bs-content">

        <!-- TENTANG (termasuk Manfaat) -->
        <section class="bs-section active" id="tentang">
            <div class="bs-section-head">
                <span class="tag">Tentang</span>
                <h2>Apa itu Bank Sampah?</h2>
            </div>
            <div class="about-grid">
                <div class="about-text">
                    Bank Sampah adalah tempat pengelolaan sampah dengan sistem
                    seperti menabung di bank, warga menyetorkan sampah yang sudah
                    dipilah, lalu dicatat nilainya dan dapat diambil dalam bentuk
                    saldo. Di Desa Bantarjaya, Bank Sampah dikelola sebagai bagian
                    dari program kerja KKN untuk mendorong warga lebih peduli
                    terhadap sampah rumah tangga, khususnya botol plastik, kaleng,
                    dan kardus yang masih bisa didaur ulang dan memiliki nilai jual.
                </div>
                <div class="about-goal">
                    <h4>Tujuan Bank Sampah</h4>
                    <ul>
                        <li><i class="bi bi-check-circle"></i> Mengurangi volume sampah yang dibuang ke TPA</li>
                        <li><i class="bi bi-check-circle"></i> Membiasakan warga memilah sampah dari rumah</li>
                        <li><i class="bi bi-check-circle"></i> Memberi nilai ekonomi dari sampah yang dikelola</li>
                        <li><i class="bi bi-check-circle"></i> Membangun lingkungan desa yang lebih bersih dan sehat</li>
                    </ul>
                </div>
            </div>

            <div class="bs-section-head" style="margin-top:30px;">
                <span class="tag">Manfaat</span>
                <h2>Manfaat Bank Sampah</h2>
            </div>
            <div class="manfaat-grid">
                <div class="manfaat-card lingkungan">
                    <h4><i class="bi bi-tree"></i> Bagi Lingkungan</h4>
                    <ul>
                        <li><i class="bi bi-check2"></i> Mengurangi sampah yang menumpuk di TPA</li>
                        <li><i class="bi bi-check2"></i> Menekan pencemaran tanah dan air</li>
                        <li><i class="bi bi-check2"></i> Mendukung daur ulang plastik, kaleng, dan kardus</li>
                        <li><i class="bi bi-check2"></i> Menumbuhkan kebiasaan hidup bersih warga</li>
                    </ul>
                </div>
                <div class="manfaat-card ekonomi">
                    <h4><i class="bi bi-cash-coin"></i> Bagi Ekonomi Warga</h4>
                    <ul>
                        <li><i class="bi bi-check2"></i> Sampah bernilai jual, bukan sekadar dibuang</li>
                        <li><i class="bi bi-check2"></i> Saldo tabungan bisa dicairkan sewaktu-waktu</li>
                        <li><i class="bi bi-check2"></i> Menambah penghasilan tambahan rumah tangga</li>
                        <li><i class="bi bi-check2"></i> Melatih warga mengelola tabungan dari sampah</li>
                    </ul>
                </div>
            </div>
        </section>

        <!-- JENIS SAMPAH -->
        <section class="bs-section" id="jenis">
            <div class="bs-section-head">
                <span class="tag">Jenis Sampah Diterima</span>
                <h2>3 Jenis Sampah yang Bisa Ditabung</h2>
                <p>Untuk tahap ini, Bank Sampah Desa Bantarjaya hanya menerima 3 jenis sampah berikut.</p>
            </div>
            <div class="jenis-grid">
                <div class="jenis-card">
                    <div class="jenis-icon"><i class="bi bi-cup-straw"></i></div>
                    <h4>Botol Plastik</h4>
                    <p>Botol air mineral, botol minuman kemasan. Kosongkan isi dan buang tutupnya sebelum disetor.</p>
                </div>
                <div class="jenis-card">
                    <div class="jenis-icon"><i class="bi bi-trash2"></i></div>
                    <h4>Kaleng</h4>
                    <p>Kaleng minuman atau makanan. Bilas hingga bersih dari sisa makanan/minuman.</p>
                </div>
                <div class="jenis-card">
                    <div class="jenis-icon"><i class="bi bi-box-seam"></i></div>
                    <h4>Kardus</h4>
                    <p>Kardus bekas kemasan. Lipat rapi dan pastikan dalam kondisi kering.</p>
                </div>
            </div>
        </section>

        <!-- CARA MEMILAH -->
        <section class="bs-section" id="memilah">
            <div class="bs-section-head">
                <span class="tag">Edukasi</span>
                <h2>Cara Memilah Sampah dengan Benar</h2>
                <p>Ikuti langkah sederhana ini di rumah sebelum sampah dibawa ke Bank Sampah.</p>
            </div>
            <div class="memilah-grid">
                <div class="memilah-item">
                    <div class="num">1</div>
                    <div>
                        <h5>Pisahkan dari sampah basah</h5>
                        <p>Pisahkan botol plastik, kaleng, dan kardus dari sampah organik atau sampah basah lainnya.</p>
                    </div>
                </div>
                <div class="memilah-item">
                    <div class="num">2</div>
                    <div>
                        <h5>Bersihkan dari sisa isi</h5>
                        <p>Bilas botol dan kaleng agar tidak bau dan tidak mengundang lalat/semut.</p>
                    </div>
                </div>
                <div class="memilah-item">
                    <div class="num">3</div>
                    <div>
                        <h5>Kumpulkan per jenis</h5>
                        <p>Simpan dalam wadah/karung terpisah untuk botol plastik, kaleng, dan kardus.</p>
                    </div>
                </div>
                <div class="memilah-item">
                    <div class="num">4</div>
                    <div>
                        <h5>Simpan di tempat kering</h5>
                        <p>Hindari tempat lembab agar kardus tidak rusak dan kaleng tidak berkarat.</p>
                    </div>
                </div>
                <div class="memilah-item">
                    <div class="num">5</div>
                    <div>
                        <h5>Siap disetor</h5>
                        <p>Bawa sampah yang sudah terpilah ke Bank Sampah sesuai jadwal operasional.</p>
                    </div>
                </div>
            </div>
        </section>

        <!-- ALUR MENABUNG -->
        <section class="bs-section" id="alur">
            <div class="bs-section-head">
                <span class="tag">Cara Menabung Sampah</span>
                <h2>Alur dari Rumah sampai Bank Sampah</h2>
                <p>Berikut tahapan menabung sampah, mulai dari memilah di rumah hingga saldo tercatat.</p>
            </div>
            <div class="alur-track">
                <div class="alur-step">
                    <div class="alur-circle">1</div>
                    <h5>Pilah di Rumah</h5>
                    <p>Pisahkan & bersihkan botol plastik, kaleng, kardus</p>
                </div>
                <div class="alur-step">
                    <div class="alur-circle">2</div>
                    <h5>Bawa ke Bank Sampah</h5>
                    <p>Datang sesuai jadwal operasional yang berlaku</p>
                </div>
                <div class="alur-step">
                    <div class="alur-circle">3</div>
                    <h5>Timbang</h5>
                    <p>Sampah ditimbang oleh petugas per jenisnya</p>
                </div>
                <div class="alur-step">
                    <div class="alur-circle">4</div>
                    <h5>Dicatat</h5>
                    <p>Berat & nilai dicatat di buku tabungan warga</p>
                </div>
                <div class="alur-step">
                    <div class="alur-circle">5</div>
                    <h5>Saldo Tersimpan</h5>
                    <p>Saldo bertambah dan bisa diambil sewaktu-waktu</p>
                </div>
            </div>
        </section>

        <!-- JADWAL -->
        <section class="bs-section" id="jadwal">
            <div class="bs-section-head">
                <span class="tag">Jadwal</span>
                <h2>Jadwal Operasional Bank Sampah</h2>
            </div>
            <div class="jadwal-grid">
                <div class="jadwal-card">
                    <i class="bi bi-calendar-week"></i>
                    <div class="label">Hari</div>
                    <div class="value">Setiap Sabtu</div>
                </div>
                <div class="jadwal-card">
                    <i class="bi bi-clock"></i>
                    <div class="label">Jam</div>
                    <div class="value">08.00 - 10.00 WIB</div>
                </div>
                <div class="jadwal-card">
                    <i class="bi bi-geo"></i>
                    <div class="label">Frekuensi</div>
                    <div class="value">2x per bulan</div>
                </div>
            </div>
        </section>

        <!-- LOKASI -->
        <section class="bs-section" id="lokasi">
            <div class="bs-section-head">
                <span class="tag">Lokasi</span>
                <h2>Lokasi Bank Sampah</h2>
            </div>
            <div class="lokasi-wrap">
                <div class="lokasi-map">
                    <iframe
                        src="https://maps.google.com/maps?q=Desa%20Bantarjaya%2C%20Pebayuran%2C%20Kabupaten%20Bekasi&output=embed"
                        loading="lazy"
                        referrerpolicy="no-referrer-when-downgrade"
                        allowfullscreen>
                    </iframe>
                </div>
                <div class="lokasi-info">
                    <h4>Alamat Bank Sampah</h4>
                    <p>
                        Desa Bantarjaya, Jl. Raya Pebayuran, Kp. Pintu (RT.03/RW.03),
                        Kode Pos 17710.
                    </p>
                    <a class="lokasi-btn" href="https://maps.google.com/?q=Desa+Bantarjaya+Pebayuran" target="_blank" rel="noopener">
                        <i class="bi bi-signpost-2"></i> Buka di Google Maps
                    </a>
                </div>
            </div>
        </section>

        <!-- PENGURUS & KONTAK -->
        <section class="bs-section" id="pengurus">
            <div class="bs-section-head">
                <span class="tag">Pengurus & Kontak</span>
                <h2>Pengurus Bank Sampah</h2>
                <p>Hubungi pengurus berikut untuk informasi seputar Bank Sampah.</p>
            </div>
            <div class="pengurus-grid">
                <div class="pengurus-card">
                    <div class="pengurus-avatar"><i class="bi bi-person"></i></div>
                    <h5> Bpk Wakil Ebo</h5>
                    <div class="jabatan">Pengurus Bank Sampah</div>
                    <a class="wa-btn" href="https://wa.me/6285691008745" target="_blank" rel="noopener">
                        <i class="bi bi-whatsapp"></i> Hubungi
                    </a>
                </div>
            </div>
        </section>

        <!-- GALERI -->
        <section class="bs-section" id="galeri">
            <div class="bs-section-head">
                <span class="tag">Dokumentasi</span>
                <h2>Galeri Kegiatan</h2>
                <p>Dokumentasi kegiatan mahasiswa KKN Universitas Buana Perjuangan Karawang dalam pelaksanaan Program Bank Sampah di Desa Bantarjaya.</p>
            </div>
            <div class="galeri-grid">
                <div class="galeri-item">
                    <img src="{{ asset('images/1.jpg') }}" alt="Peresmian Bank Sampah" onerror="this.style.display='none'; this.nextElementSibling.style.display='flex';">
                    <div class="galeri-fallback"><i class="bi bi-image"></i><span>images/1.jpg</span></div>
                    <div class="galeri-caption">Peresmian Bank Sampah Desa Bantarjaya</div>
                </div>
                <div class="galeri-item">
                    <img src="{{ asset('images/2.jpg') }}" alt="Peresmian Bank Sampah" onerror="this.style.display='none'; this.nextElementSibling.style.display='flex';">
                    <div class="galeri-fallback"><i class="bi bi-image"></i><span>images/2.jpg</span></div>
                    <div class="galeri-caption">Peresmian Bank Sampah Desa Bantarjaya</div>
                </div>
                <div class="galeri-item">
                    <img src="{{ asset('images/3.jpg') }}" alt="Penempatan fasilitas Bank Sampah" onerror="this.style.display='none'; this.nextElementSibling.style.display='flex';">
                    <div class="galeri-fallback"><i class="bi bi-image"></i><span>images/3.jpg</span></div>
                    <div class="galeri-caption">Penempatan fasilitas di lokasi yang ditentukan</div>
                </div>
            </div>
        </section>

    </div>
</div>

<footer>
    <p>© 2026 KKN Desa Bantarjaya - Universitas Buana Perjuangan Karawang</p>
</footer>

</main>

<script>
    // Konten hero yang berubah sesuai menu yang aktif
    const heroData = {
        tentang: {
            tag: 'Tentang',
            title: 'Kenali Bank Sampah',
            desc: 'Bank Sampah adalah program pengelolaan sampah dengan sistem menabung. Warga menyetorkan sampah yang sudah dipilah dan mendapatkan nilai dari sampah tersebut.',
            showTypes: true
        },
        jenis: {
            tag: 'Jenis Sampah',
            title: 'Kenali Jenis Sampah yang Diterima',
            desc: 'Bank Sampah Desa Bantarjaya menerima 3 jenis sampah bernilai ekonomi: botol plastik, kaleng, dan kardus. Berikut penjelasan masing-masing jenisnya.',
            showTypes: false
        },
        memilah: {
            tag: 'Edukasi',
            title: 'Cara Memilah Sampah dengan Benar',
            desc: 'Ikuti langkah sederhana berikut sebelum sampah dibawa ke Bank Sampah, mulai dari memisahkan hingga menyimpannya dengan rapi.',
            showTypes: false
        },
        alur: {
            tag: 'Cara Menabung',
            title: 'Alur Menabung Sampah',
            desc: 'Kenali tahapan menabung sampah, mulai dari memilah di rumah sampai saldo tercatat di buku tabungan warga.',
            showTypes: false
        },
        jadwal: {
            tag: 'Jadwal',
            title: 'Jadwal Operasional Bank Sampah',
            desc: 'Simak jadwal rutin kegiatan Bank Sampah agar tidak ketinggalan waktu menyetor sampah.',
            showTypes: false
        },
        lokasi: {
            tag: 'Lokasi',
            title: 'Lokasi Bank Sampah',
            desc: 'Temukan lokasi Bank Sampah Desa Bantarjaya melalui peta dan alamat lengkap berikut.',
            showTypes: false
        },
        pengurus: {
            tag: 'Pengurus & Kontak',
            title: 'Pengurus Bank Sampah',
            desc: 'Hubungi pengurus Bank Sampah untuk informasi lebih lanjut seputar penyetoran dan tabungan sampah.',
            showTypes: false
        },
        galeri: {
            tag: 'Dokumentasi',
            title: 'Galeri Kegiatan',
            desc: 'Dokumentasi kegiatan mahasiswa KKN Universitas Buana Perjuangan Karawang dalam pelaksanaan Program Bank Sampah di Desa Bantarjaya.',
            showTypes: false
        }
    };

    const heroTag = document.getElementById('heroTag');
    const heroTitle = document.getElementById('heroTitle');
    const heroDesc = document.getElementById('heroDesc');
    const heroTypes = document.getElementById('heroTypes');

    function updateHero(tabId){
        const data = heroData[tabId];
        if(!data) return;
        heroTag.textContent = data.tag;
        heroTitle.textContent = data.title;
        heroDesc.textContent = data.desc;
        if(heroTypes) heroTypes.style.display = data.showTypes ? 'flex' : 'none';
    }

    // Toggle sidebar di mobile (overlay drawer)
    const sidebarToggleMobile = document.getElementById('sidebarToggleMobile');
    const bsSidebar = document.getElementById('bsSidebar');

    sidebarToggleMobile.addEventListener('click', function(){
        document.body.classList.toggle('sidebar-mobile-open');
    });

    // Toggle ciutkan sidebar (desktop) -> jadi ikon saja
    const sidebarCollapseBtn = document.getElementById('sidebarCollapseBtn');
    sidebarCollapseBtn.addEventListener('click', function(){
        document.body.classList.toggle('sidebar-collapsed');
    });

    // Tab switch: klik menu sidebar -> tampilkan hanya section itu, sembunyikan yang lain
    const navLinks = document.querySelectorAll('#sideNav a');
    const sections = document.querySelectorAll('.bs-section');
    const bsScrollArea = document.getElementById('bsScrollArea');

    function showTab(tabId){
        sections.forEach(function(section){
            section.classList.toggle('active', section.getAttribute('id') === tabId);
        });
        navLinks.forEach(function(link){
            link.classList.toggle('active', link.getAttribute('data-tab') === tabId);
        });
        updateHero(tabId);
        // Scroll ke atas area konten setiap ganti tab (navbar & sidebar tidak ikut scroll)
        bsScrollArea.scrollTo({ top: 0, behavior: 'smooth' });
    }

    navLinks.forEach(function(link){
        link.addEventListener('click', function(e){
            e.preventDefault();
            const tabId = link.getAttribute('data-tab');
            showTab(tabId);
            document.body.classList.remove('sidebar-mobile-open');

            // Update URL hash tanpa memicu scroll browser bawaan
            history.replaceState(null, '', '#' + tabId);
        });
    });

    // Kalau halaman dibuka dengan hash (misal dari link luar: bank-sampah.html#jadwal)
    const initialTab = window.location.hash ? window.location.hash.substring(1) : 'tentang';
    if(document.getElementById(initialTab)){
        showTab(initialTab);
    }
</script>

</body>
</html>