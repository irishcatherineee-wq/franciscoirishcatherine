<?php
$name = "Irish Catherine B. Francisco";
?>

<!DOCTYPE html>
<html lang="en">
<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Creative Portfolio | <?= $name ?></title>

<link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;500;600;700&display=swap" rel="stylesheet">

<style>

/* =========================
   RESET
========================= */
*{
    margin:0;
    padding:0;
    box-sizing:border-box;
}

/* =========================
   ROOT
========================= */
:root{
    --bg:#070b14;
    --text:#ffffff;
    --muted:#94a3b8;
    --accent:#38bdf8;
    --border:rgba(255,255,255,0.08);
}

/* =========================
   BODY
========================= */
body{
    font-family:'Inter',sans-serif;
    background:
    radial-gradient(circle at top left,#172554 0%,#070b14 45%);
    color:var(--text);
}

/* =========================
   CONTAINER
========================= */
.container{
    width:min(1150px,92%);
    margin:auto;
}

/* =========================
   NAVBAR
========================= */
nav{
    display:flex;
    justify-content:space-between;
    align-items:center;
    padding:28px 0;
}

.logo{
    font-size:1.3rem;
    font-weight:700;
}

.logo span{
    color:var(--accent);
}

.nav-links{
    display:flex;
    gap:30px;
}

.nav-links a{
    text-decoration:none;
    color:var(--muted);
    transition:0.3s ease;
}

.nav-links a:hover{
    color:#fff;
}

/* =========================
   HEADER
========================= */
.page-header{
    text-align:center;
    padding:70px 0 50px;
}

.page-header h1{
    font-size:3.8rem;
    margin-bottom:12px;
}

.page-header p{
    color:var(--muted);
    font-size:1rem;
}

/* =========================
   SECTION
========================= */
.section{
    padding:40px 0 90px;
}

.section-title{
    font-size:2rem;
    text-align:center;
    margin-bottom:35px;
    color:var(--accent);
}

/* =========================
   COMMON CARD
========================= */
.card{
    background:rgba(255,255,255,0.03);
    border:1px solid var(--border);
    border-radius:22px;
    overflow:hidden;
    transition:0.35s ease;
}

.card:hover{
    transform:translateY(-8px);
    border-color:rgba(56,189,248,0.45);
    box-shadow:0 10px 30px rgba(0,0,0,0.35);
}

.card img{
    width:100%;
    height:100%;
    object-fit:contain;
    display:block;
    transition:0.35s ease;
}

.card:hover img{
    transform:scale(1.03);
}

/* =====================================================
   BRAND CAMPAIGN
===================================================== */
.campaign-grid{
    display:grid;
    grid-template-columns:repeat(auto-fit,minmax(320px,1fr));
    gap:25px;
}

.campaign-card{
    aspect-ratio:16 / 10;
    padding:10px;
}

/* =====================================================
   PORTRAIT POSTERS
===================================================== */
.portrait-grid{
    display:grid;
    grid-template-columns:repeat(auto-fit,minmax(260px,1fr));
    gap:25px;
}

.portrait-card{
    aspect-ratio:3 / 4;
    padding:10px;
}

/* =====================================================
   MAGAZINE SPREADS
===================================================== */
.spread-grid{
    display:grid;
    grid-template-columns:repeat(auto-fit,minmax(280px,1fr));
    gap:25px;
}

.spread-card{
    padding:8px;
}

/* =====================================================
   MAGAZINE COVERS
===================================================== */
.cover-grid{
    display:grid;
    grid-template-columns:repeat(auto-fit,minmax(280px,1fr));
    gap:25px;
}

.cover-card{
    position:relative;
    aspect-ratio:3 / 4;
    padding:10px;
}

/* COVER LABEL */
.overlay{
    position:absolute;
    bottom:14px;
    left:50%;
    transform:translateX(-50%);
    background:rgba(0,0,0,0.45);
    padding:6px 14px;
    border-radius:12px;
    font-size:0.9rem;
    font-weight:600;
    backdrop-filter:blur(6px);
}

/* =====================================================
   LOGO DESIGN
===================================================== */
.logo-grid{
    display:grid;
    grid-template-columns:repeat(auto-fit,minmax(220px,1fr));
    gap:25px;
}

.logo-card{
    aspect-ratio:1 / 1;
    padding:20px;

    display:flex;
    align-items:center;
    justify-content:center;
}

.logo-card img{
    width:100%;
    height:100%;
    object-fit:contain;
}

/* =========================
   RESPONSIVE
========================= */
@media(max-width:900px){

    .page-header h1{
        font-size:2.5rem;
    }

    .section-title{
        font-size:1.6rem;
    }

    .nav-links{
        display:none;
    }

}

</style>

</head>

<body>

<!-- =========================
     NAVBAR
========================= -->
<div class="container">

    <nav>

        <div class="logo">
            <?= $name ?><span>.</span>
        </div>

        <div class="nav-links">
            <a href="index.php">Home</a>
            <a href="project.php">Projects</a>
            <a href="about.php">About</a>
            <a href="contact.php">Contact</a>
        </div>

    </nav>

</div>

<!-- =========================
     HEADER
========================= -->
<section class="page-header">

    <div class="container">

        <h1>Creative Portfolio</h1>

        <p>
            Posters, magazine spreads, editorial layouts,
            publication designs, and logo creations
        </p>

    </div>

</section>

<!-- =====================================================
     URBN MAGAZINE SPREADS
===================================================== -->

<section class="section">

    <div class="container">

        <h2 class="section-title">
            URBN. Magazine Spreads
        </h2>

        <div class="spread-grid">

            <div class="card spread-card">
                <img src="My portfolio/Magazine Spreads/URBN. are2.jpg" alt="">
            </div>

            <div class="card spread-card">
                <img src="My portfolio/Magazine Spreads/URBN. are3.jpg" alt="">
            </div>

            <div class="card spread-card">
                <img src="My portfolio/Magazine Spreads/URBN. are4.jpg" alt="">
            </div>

            <div class="card spread-card">
                <img src="My portfolio/Magazine Spreads/URBN. are5.jpg" alt="">
            </div>

            <div class="card spread-card">
                <img src="My portfolio/Magazine Spreads/URBN. are6.jpg" alt="">
            </div>

            <div class="card spread-card">
                <img src="My portfolio/Magazine Spreads/URBN. are7.jpg" alt="">
            </div>

        </div>
        
    </div>

</section>


<!-- =====================================================
     MUSE MAGAZINE SPREADS
===================================================== -->

<section class="section">

    <div class="container">

        <h2 class="section-title">
            MUSE Magazine Spreads
        </h2>

        <div class="spread-grid">

            <div class="card spread-card">
                <img src="My portfolio/Magazine Spreads/i2.jpg" alt="">
            </div>

            <div class="card spread-card">
                <img src="My portfolio/Magazine Spreads/i22.jpg" alt="">
            </div>

            <div class="card spread-card">
                <img src="My portfolio/Magazine Spreads/i23.jpg" alt="">
            </div>

            <div class="card spread-card">
                <img src="My portfolio/Magazine Spreads/i24.jpg" alt="">
            </div>

        </div>

    </div>

</section>

<!-- =====================================================
     MAGAZINE COVERS
===================================================== -->

<section class="section">

    <div class="container">

        <h2 class="section-title">
            Magazine Covers
        </h2>

        <div class="cover-grid">

            <div class="card cover-card">
                <img src="My portfolio/Magazine Cover/Muse.png" alt="">
                <div class="overlay">Cover 1</div>
            </div>

            <div class="card cover-card">
                <img src="My portfolio/Magazine Cover/NOUVEAU Cover.jpg" alt="">
                <div class="overlay">Cover 2</div>
            </div>

            <div class="card cover-card">
                <img src="My portfolio/Magazine Cover/Screenshot 2026-04-30 165527.png" alt="">
                <div class="overlay">Cover 3</div>
            </div>

            <div class="card cover-card">
                <img src="My portfolio/Magazine Cover/URBN. Original Layout.jpg" alt="">
                <div class="overlay">Cover 4</div>
            </div>

        </div>

    </div>

</section>

<!-- =====================================================
     LOGO DESIGN
===================================================== -->

<section class="section">

    <div class="container">

        <h2 class="section-title">
            Logo Design
        </h2>

        <div class="logo-grid">

            <div class="card logo-card">
                <img src="My portfolio/Logo/LOGO1.png" alt="Logo 1">
            </div>

            <div class="card logo-card">
                <img src="My portfolio/Logo/LOGO2.png" alt="Logo 2">
            </div>

            <div class="card logo-card">
                <img src="My portfolio/Logo/LOGO3.png" alt="Logo 3">
            </div>

            <div class="card logo-card">
                <img src="My portfolio/Logo/EDUKASION.png" alt="Logo 4">
            </div>

        </div>

    </div>

</section>

<!-- =====================================================
     BRAND CAMPAIGN
===================================================== -->

<section class="section">

    <div class="container">

        <h2 class="section-title">
            Brand Campaign
        </h2>

        <div class="campaign-grid">

            <div class="card campaign-card">
                <img src="My portfolio\Posters\MARCH.png" alt="">
            </div>

            <div class="card campaign-card">
                <img src="My portfolio\Posters\April 4 - Products (2).png" alt="">
            </div>

            <div class="card campaign-card">
                <img src="My portfolio\Posters\April 4 - Products (3).png" alt="">
            </div>

            <div class="card campaign-card">
                <img src="My portfolio\Posters\April 4 - Products (4).png" alt="">
            </div>

            <div class="card campaign-card">
                <img src="My portfolio\Posters\April 4 - Products (5).png" alt="">
            </div>

            <div class="card campaign-card">
                <img src="My portfolio\Posters\April 5 - BDAY Cakes.png" alt="">
            </div>

            <div class="card campaign-card">
                <img src="My portfolio\Posters\April 4 - Products.png" alt="">
            </div>

        </div>

    </div>

</section>

<!-- =====================================================
     PORTRAIT POSTERS
===================================================== -->

<section class="section">

    <div class="container">

        <h2 class="section-title">
            Portrait Posters
        </h2>

        <div class="portrait-grid">

            <div class="card portrait-card">
                <img src="My portfolio\Posters\1.png" alt="">
            </div>

            <div class="card portrait-card">
                <img src="My portfolio\Posters\2.png" alt="">
            </div>

            <div class="card portrait-card">
                <img src="My portfolio\Posters\DAPATFULL_PAGE_BONAK.jpg" alt="">
            </div>

              <div class="card portrait-card">
                <img src="My portfolio\Posters\POSTER1.png" alt="">
            </div>

        </div>

    </div>

</section>


</body>
</html>