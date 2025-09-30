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
    <title><?php echo $text['bathrooms']; ?> - Advantex</title>
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="css/responsive.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
</head>
<body>
    <?php include 'includes/header.php'; ?>
    <main>
        <section class="hero" style="background: url('images/bathroom16.jpg') center center/cover no-repeat; color: white; position: relative;">
            <div style="position:absolute;top:0;left:0;width:100%;height:100%;background:rgba(40,40,40,0.55);z-index:1;"></div>
            <div class="container" style="position:relative;z-index:2;">
                <div class="hero-content">
                    <h1><?php echo $text['bathrooms']; ?></h1>
                    <p><?php echo $text['bathrooms_desc']; ?></p>
                </div>
            </div>
        </section>
        <section class="advantages">
            <div class="container">
                <h2><?php echo $text['why_choose_us']; ?></h2>
                <div class="advantages-grid">
                    <div class="advantage-item">
                        <div class="advantage-icon">🛁</div>
                        <h3><?php echo $lang == 'pl' ? 'Nowoczesny design' : 'Modern Design'; ?></h3>
                        <p><?php echo $lang == 'pl' ? 'Projektujemy łazienki zgodnie z najnowszymi trendami.' : 'We design bathrooms according to the latest trends.'; ?></p>
                    </div>
                    <div class="advantage-item">
                        <div class="advantage-icon">💧</div>
                        <h3><?php echo $lang == 'pl' ? 'Jakościowe materiały' : 'Quality Materials'; ?></h3>
                        <p><?php echo $lang == 'pl' ? 'Używamy tylko sprawdzonych, wodoodpornych materiałów.' : 'We use only proven, waterproof materials.'; ?></p>
                    </div>
                    <div class="advantage-item">
                        <div class="advantage-icon">🔧</div>
                        <h3><?php echo $lang == 'pl' ? 'Fachowa instalacja' : 'Professional Installation'; ?></h3>
                        <p><?php echo $lang == 'pl' ? 'Doświadczeni hydraulicy i elektricy.' : 'Experienced plumbers and electricians.'; ?></p>
                    </div>
                    <div class="advantage-item">
                        <div class="advantage-icon">⏱️</div>
                        <h3><?php echo $lang == 'pl' ? 'Szybka realizacja' : 'Fast Completion'; ?></h3>
                        <p><?php echo $lang == 'pl' ? 'Standardową łazienkę wykańczamy w 2-3 tygodnie.' : 'We finish a standard bathroom in 2-3 weeks.'; ?></p>
                    </div>
                </div>
            </div>
        </section>
        <section class="process-steps">
            <div class="container">
                <h2><?php echo $lang == 'pl' ? 'Etapy wykończenia łazienki' : 'Bathroom Installation Stages'; ?></h2>
                <div class="steps-grid">
                    <div class="step-item">
                        <div class="step-number">1</div>
                        <h3><?php echo $lang == 'pl' ? 'Projekt i pomiary' : 'Design and Measurements'; ?></h3>
                        <p><?php echo $lang == 'pl' ? 'Dokładne pomiary, projekt 3D, dobór materiałów.' : 'Precise measurements, 3D design, material selection.'; ?></p>
                    </div>
                    <div class="step-item">
                        <div class="step-number">2</div>
                        <h3><?php echo $lang == 'pl' ? 'Demontaż' : 'Dismantling'; ?></h3>
                        <p><?php echo $lang == 'pl' ? 'Usunięcie starych wykończeń i wyposażenia.' : 'Removal of old finishes and equipment.'; ?></p>
                    </div>
                    <div class="step-item">
                        <div class="step-number">3</div>
                        <h3><?php echo $lang == 'pl' ? 'Instalacje' : 'Installations'; ?></h3>
                        <p><?php echo $lang == 'pl' ? 'Nowe instalacje wodne, kanalizacyjne i elektryczne.' : 'New water, sewage and electrical installations.'; ?></p>
                    </div>
                    <div class="step-item">
                        <div class="step-number">4</div>
                        <h3><?php echo $lang == 'pl' ? 'Hydroizolacja' : 'Waterproofing'; ?></h3>
                        <p><?php echo $lang == 'pl' ? 'Profesjonalna hydroizolacja ścian i podłogi.' : 'Professional waterproofing of walls and floor.'; ?></p>
                    </div>
                    <div class="step-item">
                        <div class="step-number">5</div>
                        <h3><?php echo $lang == 'pl' ? 'Wykończenia' : 'Finishing'; ?></h3>
                        <p><?php echo $lang == 'pl' ? 'Płytki, armatura, meble łazienkowe.' : 'Tiles, fittings, bathroom furniture.'; ?></p>
                    </div>
                </div>
            </div>
        </section>
        <section class="gallery-section">
            <div class="container">
                <h2><?php echo $lang == 'pl' ? 'Nasze realizacje' : 'Our Work'; ?></h2>
                <div class="gallery-grid">
                    <div class="gallery-item" onclick="openModal('images/bathroom1.jpg')">
                        <img src="images/bathroom1.jpg">
                        <div class="overlay"><span>🔍</span></div>
                    </div>
                    <div class="gallery-item" onclick="openModal('images/bathroom2.jpg')">
                        <img src="images/bathroom2.jpg">
                        <div class="overlay"><span>🔍</span></div>
                    </div>
                    <div class="gallery-item" onclick="openModal('images/bathroom3.jpg')">
                        <img src="images/bathroom3.jpg">
                        <div class="overlay"><span>🔍</span></div>
                    </div>
                    <div class="gallery-item" onclick="openModal('images/bathroom4.jpg')">
                        <img src="images/bathroom4.jpg">
                        <div class="overlay"><span>🔍</span></div>
                    </div>
                    <div class="gallery-item" onclick="openModal('images/bathroom5.jpg')">
                        <img src="images/bathroom5.jpg">
                        <div class="overlay"><span>🔍</span></div>
                    </div>
                    <div class="gallery-item" onclick="openModal('images/bathroom6.jpg')">
                        <img src="images/bathroom6.jpg" >
                        <div class="overlay"><span>🔍</span></div>
                    </div>
                    <div class="gallery-item" onclick="openModal('images/bathroom7.jpg')">
                        <img src="images/bathroom7.jpg">
                        <div class="overlay"><span>🔍</span></div>
                    </div>
                    <div class="gallery-item" onclick="openModal('images/bathroom8.jpg')">
                        <img src="images/bathroom8.jpg">
                        <div class="overlay"><span>🔍</span></div>
                    </div>
                    <div class="gallery-item" onclick="openModal('images/bathroom9.jpg')">
                        <img src="images/bathroom9.jpg">
                        <div class="overlay"><span>🔍</span></div>
                    </div>
                    <div class="gallery-item" onclick="openModal('images/bathroom10.jpg')">
                        <img src="images/bathroom10.jpg">
                        <div class="overlay"><span>🔍</span></div>
                    </div>
                    <div class="gallery-item" onclick="openModal('images/bathroom11.jpg')">
                        <img src="images/bathroom11.jpg">
                        <div class="overlay"><span>🔍</span></div>
                    </div>
                    <div class="gallery-item" onclick="openModal('images/bathroom12.jpg')">
                        <img src="images/bathroom12.jpg">
                        <div class="overlay"><span>🔍</span></div>
                    </div>
                    <div class="gallery-item" onclick="openModal('images/bathroom13.jpg')">
                        <img src="images/bathroom13.jpg">
                        <div class="overlay"><span>🔍</span></div>
                    </div>
                    <div class="gallery-item" onclick="openModal('images/bathroom14.jpg')">
                        <img src="images/bathroom14.jpg">
                        <div class="overlay"><span>🔍</span></div>
                    </div>
                    <div class="gallery-item" onclick="openModal('images/bathroom15.jpg')">
                        <img src="images/bathroom15.jpg">
                        <div class="overlay"><span>🔍</span></div>
                    </div>
                    <div class="gallery-item" onclick="openModal('images/bathroom16.jpg')">
                        <img src="images/bathroom16.jpg">
                        <div class="overlay"><span>🔍</span></div>
                    </div>
                     <div class="gallery-item" onclick="openModal('images/bathroom17.jpg')">
                        <img src="images/bathroom17.jpg">
                        <div class="overlay"><span>🔍</span></div>
                    </div>
                </div>
        </section>
    </main>
    <!-- Image Modal -->
    <div id="imageModal" class="modal">
        <span class="close" onclick="closeModal()">&times;</span>
        <img class="modal-content" id="modalImage">
        <a class="prev" onclick="changeImage(-1)">&#10094;</a>
        <a class="next" onclick="changeImage(1)">&#10095;</a>
    </div>
    <?php include 'includes/footer.php'; ?>
    <script src="js/main.js"></script>
</body>
</html>