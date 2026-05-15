<?php
$name = "Irish Catherine B. Francisco";
include 'header.php';
$title = "AERIS - Portfolio";
?>

<!DOCTYPE html>
<html lang="en">
<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Contact | <?= $name ?></title>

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
    width:min(900px,92%);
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

/* CONTACT CENTER */
.contact-section{
    min-height:80vh;
    display:flex;
    align-items:center;
    justify-content:center;
    text-align:center;
    padding:60px 0;
}

.tag{
    color:var(--accent);
    letter-spacing:2px;
    font-size:0.85rem;
    font-weight:600;
    margin-bottom:18px;
}

.title{
    font-size:3.8rem;
    line-height:1.1;
    margin-bottom:20px;
}

.subtitle{
    color:var(--muted);
    line-height:1.8;
    margin-bottom:50px;
    max-width:600px;
    margin-left:auto;
    margin-right:auto;
}

/* INFO BOXES CENTERED */
.info-grid{
    display:flex;
    flex-direction:column;
    gap:18px;
    align-items:center;
}

.info-box{
    width:100%;
    max-width:500px;
    background:rgba(255,255,255,0.04);
    border:1px solid var(--border);
    border-radius:18px;
    padding:22px;
    backdrop-filter:blur(14px);
    transition:0.3s ease;
}

.info-box:hover{
    transform:translateY(-4px);
    border-color:rgba(56,189,248,0.4);
}

.info-label{
    color:var(--accent);
    font-size:0.85rem;
    margin-bottom:6px;
}

.info-value{
    font-weight:500;
}

/* RESPONSIVE */
@media(max-width:768px){

    .title{
        font-size:2.6rem;
    }

}

</style>

</head>

<body>

<!-- CONTACT SECTION -->
<section class="contact-section">

    <div class="container">

        <div class="tag">GET IN TOUCH</div>

        <div class="title">
            Let's create<br>
            something amazing.
        </div>

        <div class="subtitle">
           My On-the-Job Training (OJT) requires a total of 300 hours, 
           and I am available to start on June 15, 2026.

        </div>

        <div class="info-grid">

            <div class="info-box">
                <div class="info-label">Email</div>
                <div class="info-value">franciscoirishcatherine@gmail.com</div>
            </div>

            <div class="info-box">
                <div class="info-label">Location</div>
                <div class="info-value">Lipa City, Batangas</div>
            </div>

        </div>

    </div>

</section>

</body>
</html>