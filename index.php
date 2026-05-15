<?php
$name = "Irish Catherine B. Francisco";
$title = "AERIS - Portfolio";
$description = "Photography, Film Production, Writing, Graphic Design";
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title><?= $name ?> | Portfolio</title>

<link rel="preconnect" href="https://fonts.googleapis.com">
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
    --card:#111827;
    --text:#ffffff;
    --muted:#94a3b8;
    --accent:#38bdf8;
    --accent2:#8b5cf6;
    --border:rgba(255,255,255,0.08);
}

body{
    font-family:'Inter',sans-serif;
    background: radial-gradient(circle at top left,#172554 0%,#070b14 45%);
    color:var(--text);
    overflow-x:hidden;
}

/* CONTAINER */
.container{
    width:min(1150px,92%);
    margin:auto;
}

/* HEADER + NAVBAR */
.site-header{
    width:100%;
}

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
    color:white;
}

/* HERO */
.hero{
    min-height:90vh;
    display:grid;
    grid-template-columns:1.1fr 0.9fr;
    align-items:center;
    gap:70px;
}

.hero-text h3{
    color:var(--accent);
    letter-spacing:1px;
    margin-bottom:18px;
    font-weight:500;
}

.hero-text h1{
    font-size:4.5rem;
    line-height:1;
    margin-bottom:25px;
}

.hero-text p{
    color:var(--muted);
    line-height:1.8;
    font-size:1.05rem;
    margin-bottom:35px;
    max-width:600px;
}

.buttons{
    display:flex;
    gap:18px;
    flex-wrap:wrap;
}

.btn{
    text-decoration:none;
    padding:14px 28px;
    border-radius:14px;
    font-weight:600;
    transition:0.3s ease;
}

.btn-primary{
    background:linear-gradient(135deg,var(--accent),var(--accent2));
    color:black;
}

.btn-primary:hover{
    transform:translateY(-4px);
    box-shadow:0 10px 30px rgba(56,189,248,0.3);
}

.btn-secondary{
    border:1px solid var(--border);
    color:white;
    background:rgba(255,255,255,0.03);
}

.btn-secondary:hover{
    background:rgba(255,255,255,0.06);
}

/* CARD */
.card{
    position:relative;
    background:rgba(255,255,255,0.05);
    border:1px solid var(--border);
    border-radius:28px;
    padding:30px;
    backdrop-filter:blur(18px);
    overflow:hidden;
}

.card::before{
    content:"";
    position:absolute;
    width:220px;
    height:220px;
    background:var(--accent2);
    filter:blur(100px);
    top:-50px;
    right:-50px;
    opacity:0.45;
}

.profile{
    width:100%;
    border-radius:20px;
    object-fit:cover;
    border:1px solid rgba(255,255,255,0.08);
}

/* RESPONSIVE */
@media(max-width:900px){

    .hero{
        grid-template-columns:1fr;
        padding:40px 0 70px;
    }

    .hero-text h1{
        font-size:3rem;
    }

    .nav-links{
        display:none;
    }
}

</style>
</head>

<body>

<!-- HEADER -->
<header class="site-header">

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

</header>

<!-- HERO -->
<section class="hero container">

    <div class="hero-text">

        <h3><?= strtoupper($title) ?></h3>

        <h1>
            Creative work<br>
            with clarity<br>
            and purpose.
        </h1>

        <p><?= $description ?></p>

        <div class="buttons">
            <a href="project.php" class="btn btn-primary">View Projects</a>
            <a href="contact.php" class="btn btn-secondary">Hire Me</a>
        </div>

    </div>

    <div class="card">
        <img
            src="My portfolio\PhotographerWriterGraphic Designer (8.5 x 11 in).png"
            alt="Profile"
            class="profile"
        >
    </div>

</section>

</body>
</html>