<?php
$name = "Irish Catherine B. Francisco";
?>

<!DOCTYPE html>
<html lang="en">
<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Production | <?= $name ?></title>

<link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">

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
    width:min(1150px,92%);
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
    padding:60px 0 20px;
}

.page-header h1{
    font-size:3.5rem;
    margin-bottom:10px;
}

.page-header p{
    color:var(--muted);
}

/* SECTION TITLE */
.section-title{
    margin:60px 0 20px;
    font-size:1.3rem;
    color:var(--accent);
    text-align:center;
    letter-spacing:1px;
}

/* GALLERY (ADAPTIVE SIZE) */
.gallery{
    display:grid;
    grid-template-columns:repeat(auto-fit, minmax(280px, 1fr));
    gap:18px;
    margin-bottom:60px;
}

.gallery img{
    width:100%;
    height:auto;              /* keep original proportions */
    max-height:520px;         /* prevents overly tall images */
    object-fit:contain;       /* no cropping */
    border-radius:18px;
    border:1px solid var(--border);
    background:rgba(255,255,255,0.02);
    transition:0.3s ease;
    cursor:pointer;
}

.gallery img:hover{
    transform:scale(1.03);
    border-color:rgba(56,189,248,0.4);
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

        <h1>Production</h1>
        <p>Film works and festival entries</p>

    </div>

</section>

<!-- FILM SECTION -->
<div class="container">

    <div class="section-title">FILM PROJECTS</div>

    <div class="gallery">

        <img src="My portfolio\Films\Echoes.jpg" alt="Film 1">
        <img src="My portfolio\Films\3a9d85a1-579f-496d-8ad3-27482fdfb260.jpg" alt="Film 2">
        <img src="My portfolio\Films\FINAL 1.jpg" alt="Film 3">
        <img src="images/film4.jpg" alt="Film 4">

    </div>

</div>

<!-- FILM FEST SECTION -->
<div class="container">

    <div class="section-title">FILM FESTIVAL</div>

    <div class="gallery">

        <img src="images\681229556_1378303710985220_7798036815489659252_n.jpg" alt="Film Fest 1">
        <img src="images\694652625_1392418049573786_197934799049863524_n.jpg" alt="Film Fest 2">

    </div>

</div>

</body>
</html>