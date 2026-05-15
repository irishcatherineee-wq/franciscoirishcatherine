<?php
$name = "Irish Catherine B. Francisco";
include 'header.php';
?>

<!DOCTYPE html>
<html lang="en">
<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Projects | <?= $name ?></title>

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

/* HEADER (FIXED STRUCTURE) */
.site-header{
    width:100%;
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

/* HEADER TEXT */
.projects-header{
    text-align:center;
    padding:70px 0 30px;
}

.projects-header h5{
    color:var(--accent);
    letter-spacing:2px;
    font-size:0.85rem;
    margin-bottom:15px;
}

.projects-header h1{
    font-size:3.5rem;
    margin-bottom:15px;
}

.projects-header p{
    color:var(--muted);
    max-width:600px;
    margin:auto;
    line-height:1.8;
}

/* CENTER WRAPPER (PROPER CENTERING FIX) */
.projects-wrapper{
    min-height:60vh;
    display:flex;
    justify-content:center;
    align-items:center;
    padding:50px 0 100px;
}

/* GRID */
.projects-grid{
    display:grid;
    grid-template-columns:repeat(3, 1fr);
    gap:22px;
    width:100%;
}

/* SQUARE CARD */
.project-card{
    position:relative;
    display:block;
    aspect-ratio:1 / 1;

    border-radius:22px;
    overflow:hidden;

    border:1px solid var(--border);
    background:rgba(255,255,255,0.04);

    transition:0.3s ease;
    text-decoration:none;
}

/* HOVER */
.project-card:hover{
    transform:translateY(-6px);
    border-color:rgba(56,189,248,0.5);
}

/* IMAGE */
.project-card img{
    width:100%;
    height:100%;
    object-fit:cover;
    transition:0.4s ease;
}

/* ZOOM */
.project-card:hover img{
    transform:scale(1.07);
}

/* LABEL */
.overlay{
    position:absolute;
    bottom:14px;
    left:50%;
    transform:translateX(-50%);

    background:rgba(0,0,0,0.45);
    padding:6px 14px;
    border-radius:12px;

    font-size:0.95rem;
    font-weight:600;
    color:white;

    backdrop-filter:blur(6px);
}

/* RESPONSIVE */
@media(max-width:900px){

    .projects-grid{
        grid-template-columns:1fr;
    }

    .projects-header h1{
        font-size:2.5rem;
    }

    .nav-links{
        display:none;
    }
}

</style>

</head>

<body>


<!-- TITLE -->
<section class="projects-header">

    <div class="container">

        <h5>MY WORKS</h5>
        <h1>Creative Projects</h1>
        <p>Here's a collection of my works.</p>

    </div>

</section>

<!-- GRID -->
<section class="projects-wrapper">

    <div class="container">

        <div class="projects-grid">

          <a href="photography.php" class="project-card">
                <img src="My portfolio/2.png" alt="Photography">
                <div class="overlay">Photography</div>
            </a>

            <a href="production.php" class="project-card">
                <img src="My portfolio/3.png" alt="Production">
                <div class="overlay">Production</div>
            </a>

             <a href="magazine-cover.php" class="project-card">
                <img src="images\graphic imnida.png" alt="Magazine Cover">
                <div class="overlay">Graphic Design</div>
            </a>

        </div>

    </div>

</section>

</body>
</html>