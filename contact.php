<?php
session_start();
$lang = isset($_SESSION['lang']) ? $_SESSION['lang'] : 'pl';
if (isset($_GET['lang'])) {
    $_SESSION['lang'] = $_GET['lang'];
    $lang = $_GET['lang'];
}
include 'includes/language.php';
?>
<!DOCTYPE html>
<html lang="<?php echo $lang; ?>">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <title><?php echo $text['contact']; ?> - Advantex</title>
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="css/responsive.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
</head>
<body>
    <?php include 'includes/header.php'; ?>
    <main>
        <section class="hero" style="position: relative;">
            <div style="position:absolute;top:0;left:0;width:100%;height:100%;background:rgba(40,40,40,0.55);z-index:1;"></div>
            <div class="container" style="position:relative;z-index:2;">
                <div class="hero-content">
                    <h1><?php echo $text['contact']; ?></h1>
                    <p><?php echo $lang == 'pl' ? 'Skontaktuj się z nami, aby omówić swój projekt' : 'Contact us to discuss your project'; ?></p>
                </div>
            </div>
        </section>
        <section class="contact-section" style="padding: 4rem 0;">
            <div class="container">
                <div class="contact-content" style="display: grid; grid-template-columns: 1fr 1fr; gap: 3rem; align-items: start;">
                    <div class="contact-info">
                        <div class="contact-item" style="margin-bottom: 2rem;">
                            <h3><?php echo $text['phone']; ?></h3>
                            <p><a href="tel:+48123456789" style="text-decoration:none;color:inherit;">+48 693 514 289</a></p>
                        </div>
                        <div class="contact-item" style="margin-bottom: 2rem;">
                            <h3><?php echo $text['email']; ?></h3>
                            <p><a href="mailto:jannacorp@gmail.com" style="text-decoration:none;color:inherit;">jannacorp@gmail.com</a></p>
                        </div>
                        <div class="contact-item" style="margin-bottom: 2rem;">
                            <h3><?php echo $text['working_hours']; ?></h3>
                            <p><?php echo $text['weekdays']; ?><br>
                            <?php echo $text['weekend']; ?></p>
                        </div>
                        <div class="contact-item" style="margin-bottom: 2rem;">
                            <h3><?php echo $text['company_data']; ?></h3>
                            <p>NIP: 6783178928</p>
                        </div>
                        <div class="contact-item" style="margin-bottom: 2rem;">
                            <h3><?php echo $text['service_area']; ?></h3>
                            <p><strong><?php echo $text['service_area_info']; ?></strong></p>
                        </div>
                        <div class="contact-item" style="margin-bottom: 2rem;">
                            <h3><?php echo $lang == 'pl' ? 'Media społecznościowe' : 'Social Media'; ?></h3>
                            <div class="social-links" style="margin-top: 1rem;">
                                <a href="https://www.facebook.com/profile.php?id=100081200075617&rdid=2mJbdgw2dAhgOAp5#" target="_blank">Facebook</a>
                                <a href="https://www.instagram.com/advantex_jana?igsh=djJwdjd6bGNoZG03" target="_blank">Instagram</a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </main>
    <?php include 'includes/footer.php'; ?>
    <script src="js/main.js"></script>
</body>
</html>