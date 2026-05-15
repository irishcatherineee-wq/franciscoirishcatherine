<?php
$name = "Irish Catherine B. Francisco";
?>

<!DOCTYPE html>
<html lang="en">
<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Magazine Spreads | <?= $name ?></title>

<link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;500;600;700&display=swap" rel="stylesheet">

<style>

/* RESET */
*{
    margin:0;
    padding:0;
    box-sizing:border-box;
}

:root{
    --bg:#070b14;
    --text:#ffffff;
    --muted:#94a3b8;
    --accent:#38bdf8;
    --border:rgba(255,255,255,0.08);
}

body{
    font-family:'Inter',sans-serif;
    background: radial-gradient(circle at top left,#172554 0%,#070b14 45%);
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

/* HEADER */
.page-header{
    text-align:center;
    padding:70px 0 30px;
}

.page-header h1{
    font-size:3.5rem;
    margin-bottom:10px;
}

.page-header p{
    color:var(--muted);
}

/* SECTION TITLE (ONLY TEXT CENTER FIX) */
.section-title{
    font-size:1.8rem;
    margin:60px 0 20px;
    color:var(--accent);
    text-align:center;
}

/* GRID (UNCHANGED) */
.spread-grid{
    display:grid;
    grid-template-columns:repeat(auto-fit, minmax(280px, 1fr));
    gap:25px;
}

/* CARD (UNCHANGED) */
.spread-card{
    background:rgba(255,255,255,0.03);
    border:1px solid var(--border);
    border-radius:20px;
    padding:6px;
    overflow:hidden;

    display:flex;
    align-items:center;
    justify-content:center;

    transition:0.3s ease;
}

/* HOVER */
.spread-card:hover{
    transform:translateY(-6px);
    border-color:rgba(56,189,248,0.4);
}

/* IMAGE (UNCHANGED) */
.spread-card img{
    width:100%;
    height:100%;
    object-fit:contain;
    display:block;
    transform:scale(1.05);
    transition:0.3s ease;
}

.spread-card:hover img{
    transform:scale(1.12);
}

/* RESPONSIVE */
@media(max-width:900px){

    .page-header h1{
        font-size:2.5rem;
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

        <h1>Magazine Spreads</h1>
        <p>Editorial layout and double-page compositions</p>

    </div>

</section>

<!-- URBN -->
<div class="container">

    <div class="section-title">URBN.</div>

    <div class="spread-grid">

        <div class="spread-card"><img src="My portfolio/Magazine Spreads/URBN. are2.jpg" alt=""></div>
        <div class="spread-card"><img src="My portfolio/Magazine Spreads/URBN. are3.jpg" alt=""></div>
        <div class="spread-card"><img src="My portfolio/Magazine Spreads/URBN. are4.jpg" alt=""></div>
        <div class="spread-card"><img src="My portfolio/Magazine Spreads/URBN. are5.jpg" alt=""></div>
        <div class="spread-card"><img src="My portfolio/Magazine Spreads/URBN. are6.jpg" alt=""></div>
        <div class="spread-card"><img src="My portfolio/Magazine Spreads/URBN. are7.jpg" alt=""></div>

    </div>
</div>

<!-- MUSE -->
<div class="container">

    <div class="section-title">MUSE</div>

    <div class="spread-grid">

        <div class="spread-card"><img src="My portfolio\Magazine Spreads\i2.jpg" alt=""></div>
        <div class="spread-card"><img src="My portfolio\Magazine Spreads\i22.jpg" alt=""></div>
        <div class="spread-card"><img src="My portfolio\Magazine Spreads\i23.jpg" alt=""></div>
        <div class="spread-card"><img src="My portfolio\Magazine Spreads\i24.jpg" alt=""></div>

    </div>

</div>

<br><br>

</body>
</html>