<?php
$name = "Irish Catherine B. Francisco";
?>

<!DOCTYPE html>
<html lang="en">
<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Logo Design | <?= $name ?></title>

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
    padding:60px 0 30px;
}

.page-header h1{
    font-size:3.5rem;
    margin-bottom:10px;
}

.page-header p{
    color:var(--muted);
}

/* GRID */
.logo-grid{
    display:grid;
    grid-template-columns:repeat(auto-fit, minmax(200px, 1fr));
    gap:25px;
    padding:50px 0 100px;
}

/* SQUARE CARD */
.logo-card{
    background:rgba(255,255,255,0.04);
    border:1px solid var(--border);
    border-radius:22px;
    backdrop-filter:blur(14px);
    transition:0.3s ease;

    aspect-ratio:1 / 1;      /* PERFECT SQUARE */
    display:flex;
    align-items:center;
    justify-content:center;
    padding:20px;
    overflow:hidden;
}

.logo-card:hover{
    transform:translateY(-6px);
    border-color:rgba(56,189,248,0.4);
}

/* LOGO FIT */
.logo-card img{
    width:100%;
    height:100%;
    object-fit:contain;      /* keeps original logo shape */
    padding:10px;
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

        <h1>Logo Design</h1>
        <p>Film logos I created.</p>

    </div>

</section>

<!-- GRID -->
<section>

    <div class="container">

        <div class="logo-grid">

            <div class="logo-card">
                <img src="My portfolio\Logo\LOGO1.png" alt="Logo 1">
            </div>

            <div class="logo-card">
                <img src="My portfolio\Logo\LOGO2.png" alt="Logo 2">
            </div>

            <div class="logo-card">
                <img src="My portfolio\Logo\LOGO3.png" alt="Logo 3">
            </div>

            <div class="logo-card">
                <img src="My portfolio\Logo\EDUKASION.png" alt="Logo 4">
            </div>

        </div>

    </div>

</section>

</body>
</html>