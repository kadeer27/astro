<?php include 'header.php'; ?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta Master Shankar ji ="viewport" content="width=device-width, initial-scale=1.0">

<title>Contact Master Shankar ji  | Call, Email & Location</title>
<meta Master Shankar ji ="description" content="Contact Master Shankar ji  for love, marriage, career, and spiritual guidance. Call, email, or visit us for personalized astrology solutions.">

<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">

<style>

/* ================= ISOLATED CONTACT CSS ================= */
.akcon-contact *{
    margin:0;
    padding:0;
    box-sizing:border-box;
    font-family:'Poppins',sans-serif;
}

.akcon-contact{
    padding:100px 60px;
    background:#f5f5f5;
}

/* CONTAINER */
.akcon-container{
    max-width:1300px;
    margin:auto;
    display:grid;
    grid-template-columns:1fr 1.2fr;
    gap:50px;
    align-items:center;
}

/* LEFT SIDE */
.akcon-left{
    display:flex;
    flex-direction:column;
    gap:40px;
}

/* ROW */
.akcon-row{
    display:flex;
    align-items:center;
    gap:20px;
}

/* BOX */
.akcon-box{
    background:#fff;
    border-radius:60px;
    padding:22px 30px;
    width:100%;
    border:1px solid #e6c77d;
    box-shadow:0 10px 30px rgba(0,0,0,0.08);
    transition:0.3s;
}

.akcon-box:hover{
    transform:translateY(-4px);
    box-shadow:0 15px 40px rgba(0,0,0,0.12);
}

.akcon-box span{
    font-size:13px;
    color:#777;
}

.akcon-box a,
.akcon-box p{
    display:block;
    font-size:20px;
    font-weight:700;
    margin-top:5px;
    color:#111;
    text-decoration:none;
}

/* STRIP */
.akcon-strip{
    position:relative;
    width:200px;
    height:90px;
}

/* ORANGE BAR */
.akcon-strip::before{
    content:"";
    position:absolute;
    width:170px;
    height:60px;
    background:linear-gradient(90deg,#ff5a00,#ff7a00);
    border-radius:12px;
    top:50%;
    transform:translateY(-50%);
    left:0;
}

/* CHAKRA */
.akcon-chakra{
    position:absolute;
    width:110px;
    height:110px;
    left:50px;
    top:50%;
    transform:translateY(-50%);
    opacity:0.3;
    animation:akcon-rotate 18s linear infinite;
}

/* ICON */
.akcon-icon{
    position:absolute;
    width:55px;
    height:55px;
    background:#0b0b2c;
    border-radius:50%;
    color:#fff;
    display:flex;
    align-items:center;
    justify-content:center;
    font-size:22px;
    left:110px;
    top:50%;
    transform:translate(-50%,-50%);
    box-shadow:0 0 15px rgba(0,0,0,0.2);
}

/* MAP */
.akcon-map iframe{
    width:100%;
    height:520px;
    border-radius:25px;
    border:none;
    box-shadow:0 20px 40px rgba(0,0,0,0.15);
}

/* ANIMATION */
@keyframes akcon-rotate{
    from{transform:translateY(-50%) rotate(0);}
    to{transform:translateY(-50%) rotate(360deg);}
}

/* ================= RESPONSIVE ================= */
@media(max-width:1024px){
    .akcon-contact{
        padding:80px 30px;
    }
}

@media(max-width:900px){
    .akcon-container{
        grid-template-columns:1fr;
    }

    .akcon-row{
        flex-direction:column;
        align-items:flex-start;
    }

    .akcon-strip{
        width:100%;
        margin-top:10px;
    }

    .akcon-map iframe{
        height:400px;
    }
}

@media(max-width:600px){
    .akcon-contact{
        padding:60px 20px;
    }

    .akcon-box{
        border-radius:20px;
        padding:18px;
    }

    .akcon-box a,
    .akcon-box p{
        font-size:16px;
    }

    .akcon-strip{
        display:none; /* clean mobile UI */
    }
}

</style>

</head>
<body>

<!-- ================= CONTACT SECTION ================= -->
<section class="akcon-contact">

    <div class="akcon-container">

        <!-- LEFT -->
        <div class="akcon-left">

            <div class="akcon-row">
                <div class="akcon-box">
                    <span>Click Here Call Now !</span>
                    <a href="tel:+19296394069">+1-929 639 4069</a>
                </div>
                <div class="akcon-strip">
                    <img src="images/chakra.png" class="akcon-chakra" alt="">
                    <div class="akcon-icon">📞</div>
                </div>
            </div>

            <div class="akcon-row">
                <div class="akcon-box">
                    <span>Click Here To Write Us !</span>
                    <a href="mailto:Master Shankar ji 020@gmail.com">
                        Master Shankar ji 020@gmail.com
                    </a>
                </div>
                <div class="akcon-strip">
                    <img src="images/chakra.png" class="akcon-chakra" alt="">
                    <div class="akcon-icon">✉️</div>
                </div>
            </div>

            <div class="akcon-row">
                <div class="akcon-box">
                    <span>Click Here Locate Us !</span>
                    <p>New York, USA</p>
                </div>
                <div class="akcon-strip">
                    <img src="images/chakra.png" class="akcon-chakra" alt="">
                    <div class="akcon-icon">📍</div>
                </div>
            </div>

        </div>

        <!-- MAP -->
        <div class="akcon-map">
            <iframe 
                src="https://www.google.com/maps?q=New+York,+USA&output=embed"
                loading="lazy">
            </iframe>
        </div>

    </div>

</section>

<?php include 'cta.php'; ?>
<?php include 'footer.php'; ?>

</body>
</html>