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
    <title><?php echo $text['site_title']; ?> - Advantex</title>
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="css/responsive.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
</head>
<body>
    <?php include 'includes/header.php'; ?>
    <main>
        <!-- Hero Section -->
        <section class="hero" style="background: url('images/renovation45.jpg') center center/cover no-repeat; color: white; position: relative;">
            <div style="position:absolute;top:0;left:0;width:100%;height:100%;background:rgba(40,40,40,0.55);z-index:1;"></div>
            <div class="container" style="position:relative;z-index:2;">
                <div class="hero-content">
                    <h1><?php echo $text['hero_title']; ?></h1>
                    <p><?php echo $text['hero_subtitle']; ?></p>
                     <!-- <div class="service-area-notice">
                        <p><strong><?php echo $text['service_area_info']; ?></strong></p>
                    </div> -->
                    <a href="#services" class="btn btn-primary"><?php echo $text['learn_more']; ?></a>
                </div>
            </div>
        </section>
        <!-- Services Section -->
        <section id="services" class="services">
            <div class="container">
                <h2><?php echo $text['our_services']; ?></h2>
                <div class="services-grid">
                    <a href="renovation.php" class="service-card" style="text-decoration: none; color: inherit; display: block;">
                        <div class="service-icon">🏠</div>
                        <h3><?php echo $text['apartment_renovation']; ?></h3>
                        <p><?php echo $text['apartment_renovation_desc']; ?></p>
                    </a>
                    <a href="bathrooms.php" class="service-card" style="text-decoration: none; color: inherit; display: block;">
                        <div class="service-icon">🛁</div>
                        <h3><?php echo $text['bathrooms']; ?></h3>
                        <p><?php echo $text['bathrooms_desc']; ?></p>
                    </a>
                    <a href="stretch-ceilings.php" class="service-card" style="text-decoration: none; color: inherit; display: block;">
                        <div class="service-icon">🏗️</div>
                        <h3><?php echo $text['stretch_ceilings']; ?></h3>
                        <p><?php echo $text['stretch_ceilings_desc']; ?></p>
                    </a>
                </div>
            </div>
        </section>
        <!-- Advantages Section -->
        <section class="advantages">
            <div class="container">
                <h2><?php echo $text['why_choose_us']; ?></h2>
                <div class="advantages-grid">
                    <div class="advantage-item">
                        <div class="advantage-icon">⭐</div>
                        <h3><?php echo $text['advantage1_title']; ?></h3>
                        <p><?php echo $text['advantage1_desc']; ?></p>
                    </div>
                    <div class="advantage-item">
                        <div class="advantage-icon">🔧</div>
                        <h3><?php echo $text['advantage2_title']; ?></h3>
                        <p><?php echo $text['advantage2_desc']; ?></p>
                    </div>
                    <div class="advantage-item">
                        <div class="advantage-icon">⚡</div>
                        <h3><?php echo $text['advantage3_title']; ?></h3>
                        <p><?php echo $text['advantage3_desc']; ?></p>
                    </div>
                    <div class="advantage-item">
                        <div class="advantage-icon">💰</div>
                        <h3><?php echo $text['advantage4_title']; ?></h3>
                        <p><?php echo $text['advantage4_desc']; ?></p>
                    </div>
                </div>
            </div>
        </section>
        <!-- FAQ Section -->
        <section class="faq">
            <div class="container">
                <h2><?php echo $text['faq_title']; ?></h2>
                <div class="faq-container">
                    <div class="faq-item">
                        <div class="faq-question" onclick="toggleFAQ(this)">
                            <h3><?php echo $text['faq1_question']; ?></h3>
                            <span class="faq-toggle">+</span>
                        </div>
                        <div class="faq-answer">
                            <p><?php echo $text['faq1_answer']; ?></p>
                        </div>
                    </div>
                    <div class="faq-item">
                        <div class="faq-question" onclick="toggleFAQ(this)">
                            <h3><?php echo $text['faq2_question']; ?></h3>
                            <span class="faq-toggle">+</span>
                        </div>
                        <div class="faq-answer">
                            <p><?php echo $text['faq2_answer']; ?></p>
                        </div>
                    </div>
                    <div class="faq-item">
                        <div class="faq-question" onclick="toggleFAQ(this)">
                            <h3><?php echo $text['faq3_question']; ?></h3>
                            <span class="faq-toggle">+</span>
                        </div>
                        <div class="faq-answer">
                            <p><?php echo $text['faq3_answer']; ?></p>
                        </div>
                    </div>
                    <div class="faq-item">
                        <div class="faq-question" onclick="toggleFAQ(this)">
                            <h3><?php echo $text['faq4_question']; ?></h3>
                            <span class="faq-toggle">+</span>
                        </div>
                        <div class="faq-answer">
                            <p><?php echo $text['faq4_answer']; ?></p>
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