<?php
$name = "Irish Catherine B. Francisco";
?>

<!DOCTYPE html>
<html lang="en">
<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Photography | <?= $name ?></title>

<link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;500;600;700&display=swap" rel="stylesheet">

<style>

/* RESET */
*{
    margin:0;
    padding:0;
    box-sizing:border-box;
}

/* ROOT */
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
    background: radial-gradient(circle at top left,#172554 0%,#070b14 45%);
    color:var(--text);
}

/* NAV + CONTAINER */
.container{
    width:min(1250px,92%);
    margin:auto;
}

/* NAV */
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
}

.nav-links a:hover{
    color:#fff;
}

/* HEADER */
.page-header{
    text-align:center;
    padding:70px 0 40px;
}

.page-header h1{
    font-size:3.5rem;
}

.page-header p{
    color:var(--muted);
}

/* SECTION */
.section{
    padding:40px 0 90px;
}

.section-title{
    text-align:center;
    font-size:2rem;
    margin-bottom:40px;
    color:var(--accent);
}

/* =====================================================
   ONLY FIX: CENTER WRAPPER
===================================================== */
.gallery-center{
    display:flex;
    justify-content:center;
    width:100%;
}

/* MASONRY GRID (UNCHANGED FUNCTION, ONLY CENTERED) */
.photo-grid,
.nouveau-grid{
    column-count:4;
    column-gap:24px;

    max-width:1200px;
    width:100%;
}

/* RESPONSIVE */
@media(max-width:1000px){
    .photo-grid,
    .nouveau-grid{
        column-count:3;
    }
}

@media(max-width:700px){
    .photo-grid,
    .nouveau-grid{
        column-count:2;
    }
}

@media(max-width:500px){
    .photo-grid,
    .nouveau-grid{
        column-count:1;
    }
}

/* CARD */
.photo-card{
    break-inside:avoid;
    margin-bottom:24px;

    border-radius:20px;
    overflow:hidden;

    border:1px solid var(--border);
    background:rgba(255,255,255,0.03);

    transition:0.3s ease;
}

.photo-card:hover{
    transform:translateY(-6px);
    border-color:rgba(56,189,248,0.45);
}

/* IMAGE */
.photo-card img{
    width:100%;
    height:auto;
    display:block;
}

</style>

</head>

<body>

<!-- NAV -->
<div class="container">
    <nav>
        <div class="logo"><?= $name ?><span>.</span></div>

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
    <h1>Photography</h1>
    <p>Capturing moments, emotion, and visual storytelling</p>
</div>
</section>


<!-- NOUVEAU -->
<section class="section">
<div class="container">

<h2 class="section-title">NOUVEAU Magazine Photos</h2>

<div class="gallery-center">
<div class="photo-grid">

    <div class="photo-card"><img src="My portfolio/NOUVEAU/nouveau1.jpg"></div>
    <div class="photo-card"><img src="My portfolio/NOUVEAU/nouveau2.jpg"></div>
    <div class="photo-card"><img src="My portfolio/NOUVEAU/nouveau3.jpg"></div>
    <div class="photo-card"><img src="My portfolio/NOUVEAU/nouveau4.jpg"></div>
    <div class="photo-card"><img src="My portfolio/NOUVEAU/nouveau5.jpg"></div>
    <div class="photo-card"><img src="My portfolio/NOUVEAU/nouveau6.jpg"></div>
    <div class="photo-card"><img src="My portfolio/NOUVEAU/nouveau7.jpg"></div>
    <div class="photo-card"><img src="My portfolio/NOUVEAU/nouveau8.jpg"></div>
    <div class="photo-card"><img src="My portfolio/NOUVEAU/nouveau9.jpg"></div>
    <div class="photo-card"><img src="My portfolio/NOUVEAU/nouveau10.jpg"></div>
    <div class="photo-card"><img src="My portfolio/NOUVEAU/nouveau11.jpg"></div>
    <div class="photo-card"><img src="My portfolio/NOUVEAU/nouveau12.jpg"></div>
    <div class="photo-card"><img src="My portfolio/NOUVEAU/nouveau13.jpg"></div>
    <div class="photo-card"><img src="My portfolio/NOUVEAU/nouveau14.jpg"></div>
    <div class="photo-card"><img src="My portfolio/NOUVEAU/nouveau15.jpg"></div>
    <div class="photo-card"><img src="My portfolio/NOUVEAU/nouveau16.jpg"></div>
    <div class="photo-card"><img src="My portfolio/NOUVEAU/nouveau17.jpg"></div>
    <div class="photo-card"><img src="My portfolio/NOUVEAU/nouveau18.jpg"></div>
    <div class="photo-card"><img src="My portfolio/NOUVEAU/nouveau19.jpg"></div>
    <div class="photo-card"><img src="My portfolio/NOUVEAU/nouveau20.jpg"></div>
    <div class="photo-card"><img src="My portfolio/NOUVEAU/nouveau21.jpg"></div>

</div>
</div>
</div>
</section>

<!-- URBN. -->
<section class="section">
<div class="container">

<h2 class="section-title">URBN. Magazine Photos</h2>

<div class="gallery-center">
<div class="photo-grid">

    <div class="photo-card"><img src="My portfolio\urbn\20.jpg"></div>
    <div class="photo-card"><img src="My portfolio\urbn\3.jpg"></div>
    <div class="photo-card"><img src="My portfolio\urbn\4.jpg"></div>
    <div class="photo-card"><img src="My portfolio\urbn\5.jpg"></div>
    <div class="photo-card"><img src="My portfolio\urbn\6.jpg"></div>
    <div class="photo-card"><img src="My portfolio\urbn\7.jpg"></div>
    <div class="photo-card"><img src="My portfolio\urbn\8.jpg"></div>
    <div class="photo-card"><img src="My portfolio\urbn\9.jpg"></div>
    <div class="photo-card"><img src="My portfolio\urbn\10.jpg"></div>
    <div class="photo-card"><img src="My portfolio\urbn\11.jpg"></div>
    <div class="photo-card"><img src="My portfolio\urbn\12.jpg"></div>
    <div class="photo-card"><img src="My portfolio\urbn\13.jpg"></div>
    <div class="photo-card"><img src="My portfolio\urbn\14.jpg"></div>
    <div class="photo-card"><img src="My portfolio\urbn\15.jpg"></div>
    <div class="photo-card"><img src="My portfolio\urbn\16.jpg"></div>
    <div class="photo-card"><img src="My portfolio\urbn\18.jpg"></div>
    <div class="photo-card"><img src="My portfolio\urbn\17.jpg"></div>
    <div class="photo-card"><img src="My portfolio\urbn\19.jpg"></div>
    <div class="photo-card"><img src="My portfolio\urbn\2.jpg"></div>
    <div class="photo-card"><img src="My portfolio\urbn\1.jpg"></div>
    
</div>
</div>
</div>
</section>


<!-- EPHEMERA -->
<section class="section">
<div class="container">

<h2 class="section-title">Ephemera Exhibit</h2>

<div class="gallery-center">
<div class="photo-grid">

    <div class="photo-card"><img src="My portfolio/Exhibit/received_704346172299935.jpeg"></div>
    <div class="photo-card"><img src="My portfolio/Exhibit/received_872644718751187.jpeg"></div>
    <div class="photo-card"><img src="My portfolio/Exhibit/received_1209322301119871.jpeg"></div>
    <div class="photo-card"><img src="My portfolio/Exhibit/received_4179199319062102.jpeg"></div>
    <div class="photo-card"><img src="My portfolio/Exhibit/received_32513346954978127.jpeg"></div>

</div>
</div>

</div>
</section>

<!-- BAYANINO -->
<section class="section">
<div class="container">

<h2 class="section-title">BAYANINO Exhibit</h2>

<div class="gallery-center">
<div class="photo-grid">

    <div class="photo-card"><img src="My portfolio/bayanino/FRANCISCO_WHITECOLLAR_portrait1.jpg"></div>
    <div class="photo-card"><img src="My portfolio/bayanino/FRANCISCO_WHITECOLLAR_portrait2.jpg"></div>
    <div class="photo-card"><img src="My portfolio/bayanino/FRANCISCO_WHITECOLLAR_still life.jpg"></div>
    <div class="photo-card"><img src="My portfolio/bayanino/FRANCISCO_WHITECOLLAR_stilllife2.jpg"></div>
    <div class="photo-card"><img src="My portfolio/bayanino/IMG_3875.jpg"></div>
    <div class="photo-card"><img src="My portfolio/bayanino/IMG_20231215_120537.jpg"></div>
    <div class="photo-card"><img src="My portfolio/bayanino/received_2568412819996506.jpg"></div>

</div>
</div>

</div>
</section>

</body>
</html>