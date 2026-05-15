<?php
$name = "Irish Catherine B. Francisco";
?>

<!DOCTYPE html>
<html lang="en">
<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Poster Design | <?= $name ?></title>

<link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;500;600;700&display=swap" rel="stylesheet">

<style>

/* RESET */
*{
    margin:0;
    padding:0;
    box-sizing:border-box;
}

/* ROOT COLORS */
:root{
    --bg:#070b14;
    --text:#ffffff;
    --muted:#94a3b8;
    --accent:#38bdf8;
    --border:rgba(255,255,255,0.08);
}

/* BODY */
body{
    font-family:'Inter',sans-serif;
    background:
        radial-gradient(circle at top left,#172554 0%,#070b14 45%);
    color:var(--text);
}

/* CONTAINER */
.container{
    width:min(1100px,92%);
    margin:auto;
}

/* NAVBAR */
nav{
    display:flex;
    justify-content:space-between;
    align-items:center;
    padding:28px 0;
}

/* LOGO */
.logo{
    font-size:1.3rem;
    font-weight:700;
}

.logo span{
    color:var(--accent);
}

/* NAV LINKS */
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

/* PAGE HEADER */
.page-header{
    text-align:center;
    padding:70px 0 40px;
}

.page-header h1{
    font-size:3.5rem;
    margin-bottom:10px;
}

.page-header p{
    color:var(--muted);
    font-size:1rem;
}

/* SECTION */
.section{
    padding:30px 0 80px;
}

/* SECTION TITLE */
.section-title{
    font-size:2rem;
    margin-bottom:30px;
    text-align:center;
}

/* =========================
   BRAND CAMPAIGN GRID
========================= */

.campaign-grid{
    display:grid;
    grid-template-columns:repeat(auto-fit,minmax(320px,1fr));
    gap:25px;
}

.campaign-card{
    background:rgba(255,255,255,0.03);
    border:1px solid var(--border);
    border-radius:22px;
    overflow:hidden;
    padding:10px;

    aspect-ratio:16 / 10;

    transition:0.35s ease;
}

.campaign-card:hover{
    transform:translateY(-8px);
    border-color:rgba(56,189,248,0.45);
    box-shadow:0 10px 30px rgba(0,0,0,0.35);
}

.campaign-card img{
    width:100%;
    height:100%;
    object-fit:contain;
    display:block;

    transition:0.35s ease;
}

.campaign-card:hover img{
    transform:scale(1.03);
}

/* =========================
   PORTRAIT GRID
========================= */

.portrait-grid{
    display:grid;
    grid-template-columns:repeat(auto-fit,minmax(260px,1fr));
    gap:25px;
}

.portrait-card{
    background:rgba(255,255,255,0.03);
    border:1px solid var(--border);
    border-radius:22px;
    overflow:hidden;
    padding:10px;

    aspect-ratio:3 / 4;

    transition:0.35s ease;
}

.portrait-card:hover{
    transform:translateY(-8px);
    border-color:rgba(56,189,248,0.45);
    box-shadow:0 10px 30px rgba(0,0,0,0.35);
}

.portrait-card img{
    width:100%;
    height:100%;
    object-fit:contain;
    display:block;

    transition:0.35s ease;
}

.portrait-card:hover img{
    transform:scale(1.03);
}

/* RESPONSIVE */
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

<!-- NAVBAR -->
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

<!-- HEADER -->
<section class="page-header">

    <div class="container">

        <h1>Poster Design</h1>

        <p>
            Visual communication and creative advertising posters
        </p>

    </div>

</section>

<!-- =========================
     BRAND CAMPAIGN SECTION
========================= -->

<section class="section">

    <div class="container">

        <h2 class="section-title">
            Brand Campaign
        </h2>

        <div class="campaign-grid">

            <div class="campaign-card">
                <img src="images/campaign1.jpg" alt="Campaign 1">
            </div>

            <div class="campaign-card">
                <img src="images/campaign2.jpg" alt="Campaign 2">
            </div>

            <div class="campaign-card">
                <img src="images/campaign3.jpg" alt="Campaign 3">
            </div>

            <div class="campaign-card">
                <img src="images/campaign4.jpg" alt="Campaign 4">
            </div>

            <div class="campaign-card">
                <img src="images/campaign5.jpg" alt="Campaign 5">
            </div>

            <div class="campaign-card">
                <img src="images/campaign6.jpg" alt="Campaign 6">
            </div>

        </div>

    </div>

</section>

<!-- =========================
     PORTRAIT POSTERS
========================= -->

<section class="section">

    <div class="container">

        <h2 class="section-title">
            Portrait Posters
        </h2>

        <div class="portrait-grid">

            <div class="portrait-card">
                <img src="images/poster1.jpg" alt="Poster 1">
            </div>

            <div class="portrait-card">
                <img src="images/poster2.jpg" alt="Poster 2">
            </div>

            <div class="portrait-card">
                <img src="images/poster3.jpg" alt="Poster 3">
            </div>

        </div>

    </div>

</section>

</body>
</html>