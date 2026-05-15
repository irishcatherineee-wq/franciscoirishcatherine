<?php

$name = "Irish Catherine B. Francisco";
include 'header.php';
$title = "Photography, Film Production, Writing, Graphic Design";

?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title><?= $name ?> | About</title>

<link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">

<style>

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

/* NAVBAR (UNIFIED) */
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

/* PROFILE SECTION */
.profile-section{
    padding:80px 0 120px;
}

.profile-wrapper{
    display:grid;
    grid-template-columns:1fr 1fr;
    gap:70px;
    align-items:center;
}

/* TEXT STYLING */
.section-tag{
    display:inline-block;
    color:var(--accent);
    letter-spacing:1px;
    font-size:0.9rem;
    margin-bottom:20px;
    font-weight:600;
}

.profile-left h2{
    font-size:3rem;
    line-height:1.1;
    margin-bottom:25px;
}

.profile-description{
    color:var(--muted);
    line-height:1.9;
    margin-bottom:40px;
}

/* INFO GRID */
.profile-info{
    display:grid;
    grid-template-columns:repeat(2,1fr);
    gap:18px;
}

.info-card{
    background:rgba(255,255,255,0.04);
    border:1px solid var(--border);
    border-radius:20px;
    padding:22px;
    backdrop-filter:blur(14px);
    transition:0.3s ease;
}

.info-card:hover{
    transform:translateY(-5px);
    border-color:rgba(56,189,248,0.3);
}

.info-card span{
    color:var(--muted);
    font-size:0.85rem;
    display:block;
    margin-bottom:8px;
}

/* IMAGE */
.glass-card{
    background:rgba(255,255,255,0.05);
    border:1px solid var(--border);
    border-radius:30px;
    padding:25px;
    backdrop-filter:blur(18px);
}

.about-image{
    width:100%;
    border-radius:24px;
    object-fit:cover;
}

/* FOOTER */
footer{
    border-top:1px solid var(--border);
    padding:35px 0;
    text-align:center;
    color:var(--muted);
    margin-top:80px;
}

/* RESPONSIVE */
@media(max-width:900px){

    .profile-wrapper{
        grid-template-columns:1fr;
    }

    .profile-left h2{
        font-size:2.4rem;
    }

    .profile-info{
        grid-template-columns:1fr;
    }

    .nav-links{
        display:none;
    }
}

</style>

</head>

<body>


<!-- PROFILE -->
<section class="profile-section">

    <div class="container">

        <div class="profile-wrapper">

            <div class="profile-left">

                <div class="section-tag">ABOUT ME</div>

                <h2>
                    Creative work<br>
                    With Clarity and Purpose
                </h2>

                <p class="profile-description">
                    I specialize in Photography, Graphic Design, Writing, and Production, combining creativity and technical skill to bring ideas to life. I enjoy creating visually compelling content and meaningful stories that connect with audiences while maintaining high-quality results.
                </p>

                <div class="profile-info">

                    <div class="info-card">
                        <span>Name</span>
                        <h4><?= $name ?></h4>
                    </div>

                    <div class="info-card">
                        <span>Specialization</span>
                        <h4><?= $title ?></h4>
                    </div>

                    <div class="info-card">
                        <span>Email</span>
                        <h4>franciscoirishcatherine@gmail.com</h4>
                    </div>

                    <div class="info-card">
                        <span>Location</span>
                        <h4>Lipa City, Batangas</h4>
                    </div>

                </div>

            </div>

            <div class="profile-right">

                <div class="glass-card">

                    <img src="images\PhotographerWriterGraphic Designer (8.5 x 11 in).png"
                         alt="Profile Image"
                         class="about-image">

                </div>

            </div>

        </div>

    </div>

</section>

</body>
</html>