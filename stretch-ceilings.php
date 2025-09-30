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
    <title><?php echo $text['stretch_ceilings']; ?> - Advantex</title>
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="css/responsive.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
</head>
<body>
    <?php include 'includes/header.php'; ?>
    <main>
        <section class="hero" style="background: url('images/glossy10.jpg') center center/cover no-repeat; color: white; position: relative;">
            <div style="position:absolute;top:0;left:0;width:100%;height:100%;background:rgba(40,40,40,0.55);z-index:1;"></div>
            <div class="container" style="position:relative;z-index:2;">
                <div class="hero-content">
                    <h1><?php echo $text['stretch_ceilings']; ?></h1>
                    <p><?php echo $text['stretch_ceilings_desc']; ?></p>
                </div>
            </div>
        </section>
        <section class="advantages">
            <div class="container">
                <h2><?php echo $text['why_choose_us']; ?></h2>
                <div class="advantages-grid">
                    <div class="advantage-item">
                        <div class="advantage-icon">🏗️</div>
                        <h3><?php echo $lang == 'pl' ? 'Szybki montaż' : 'Quick Installation'; ?></h3>
                        <p><?php echo $lang == 'pl' ? 'Montaż sufitu w jednym pomieszczeniu trwa 2-4 godziny.' : 'Ceiling installation in one room takes 2-4 hours.'; ?></p>
                    </div>
                    <div class="advantage-item">
                        <div class="advantage-icon">💧</div>
                        <h3><?php echo $lang == 'pl' ? 'Wodoodporność' : 'Waterproof'; ?></h3>
                        <p><?php echo $lang == 'pl' ? 'Chroni przed zalaniem z góry.' : 'Protects against flooding from above.'; ?></p>
                    </div>
                    <div class="advantage-item">
                        <div class="advantage-icon">🎨</div>
                        <h3><?php echo $lang == 'pl' ? 'Różnorodność wzorów' : 'Pattern Variety'; ?></h3>
                        <p><?php echo $lang == 'pl' ? 'Setki kolorów i wykończeń do wyboru.' : 'Hundreds of colors and finishes to choose from.'; ?></p>
                    </div>
                    <div class="advantage-item">
                        <div class="advantage-icon">✨</div>
                        <h3><?php echo $lang == 'pl' ? 'Bez kurzu' : 'Dust-Free'; ?></h3>
                        <p><?php echo $lang == 'pl' ? 'Montaż bez brudu i konieczności wynoszenia mebli.' : 'Installation without mess and need to move furniture.'; ?></p>
                    </div>
                </div>
            </div>
        </section>
        <section class="process-steps">
            <div class="container">
                <h2><?php echo $lang == 'pl' ? 'Etapy montażu sufitu napinanych' : 'Stretch Ceiling Installation Stages'; ?></h2>
                <div class="steps-grid">
                    <div class="step-item">
                        <div class="step-number">1</div>
                        <h3><?php echo $lang == 'pl' ? 'Pomiar i wycena' : 'Measurement and Quote'; ?></h3>
                        <p><?php echo $lang == 'pl' ? 'Dokładny pomiar pomieszczenia i przygotowanie oferty.' : 'Precise room measurement and quote preparation.'; ?></p>
                    </div>
                    <div class="step-item">
                        <div class="step-number">2</div>
                        <h3><?php echo $lang == 'pl' ? 'Przygotowanie' : 'Preparation'; ?></h3>
                        <p><?php echo $lang == 'pl' ? 'Zabezpieczenie mebli, przygotowanie narzędzi.' : 'Furniture protection, tool preparation.'; ?></p>
                    </div>
                    <div class="step-item">
                        <div class="step-number">3</div>
                        <h3><?php echo $lang == 'pl' ? 'Montaż profili' : 'Profile Installation'; ?></h3>
                        <p><?php echo $lang == 'pl' ? 'Montaż profili nośnych wzdłuż ścian.' : 'Installation of supporting profiles along walls.'; ?></p>
                    </div>
                    <div class="step-item">
                        <div class="step-number">4</div>
                        <h3><?php echo $lang == 'pl' ? 'Rozciągnięcie folii' : 'Film Stretching'; ?></h3>
                        <p><?php echo $lang == 'pl' ? 'Podgrzanie i rozciągnięcie folii sufitowej.' : 'Heating and stretching of ceiling film.'; ?></p>
                    </div>
                    <div class="step-item">
                        <div class="step-number">5</div>
                        <h3><?php echo $lang == 'pl' ? 'Wykończenie' : 'Finishing'; ?></h3>
                        <p><?php echo $lang == 'pl' ? 'Montaż oświetlenia i wykończenie brzegów.' : 'Lighting installation and edge finishing.'; ?></p>
                    </div>
                </div>
            </div>
        </section>
        <section class="gallery-section">
            <div class="container">
                <h2><?php echo $lang == 'pl' ? 'Nasze realizacje' : 'Our Work'; ?></h2>
                <div class="ceiling-tabs">
                    <button class="ceiling-tab active" onclick="showCeilingTab('matte')"><?php echo $lang == 'pl' ? 'Matowe' : 'Matte'; ?></button>
                    <button class="ceiling-tab" onclick="showCeilingTab('glossy')"><?php echo $lang == 'pl' ? 'Błyszczące' : 'Glossy'; ?></button>
                </div>
                <div class="gallery-grid">
                    <div class="gallery-item" data-ceiling-type="matte" onclick="openModal('images/matte1.jpg')">
                        <img src="images/matte1.jpg">
                        <div class="overlay"><span>🔍</span></div>
                    </div>
                    <div class="gallery-item" data-ceiling-type="matte" onclick="openModal('images/matte2.jpg')">
                        <img src="images/matte2.jpg">
                        <div class="overlay"><span>🔍</span></div>
                    </div>
                    <div class="gallery-item" data-ceiling-type="glossy" onclick="openModal('images/glossy1.jpg')" style="display: none;">
                        <img src="images/glossy1.jpg">
                        <div class="overlay"><span>🔍</span></div>
                    </div>
                    <div class="gallery-item" data-ceiling-type="glossy" onclick="openModal('images/glossy2.jpg')" style="display: none;">
                        <img src="images/glossy2.jpg">
                        <div class="overlay"><span>🔍</span></div>
                    </div>
                    <div class="gallery-item" data-ceiling-type="glossy" onclick="openModal('images/glossy3.jpg')" style="display: none;">
                        <img src="images/glossy3.jpg">
                        <div class="overlay"><span>🔍</span></div>
                    </div>
                    <div class="gallery-item" data-ceiling-type="glossy" onclick="openModal('images/glossy4.jpg')" style="display: none;">
                        <img src="images/glossy4.jpg">
                        <div class="overlay"><span>🔍</span></div>
                    </div>
                    <div class="gallery-item" data-ceiling-type="glossy" onclick="openModal('images/glossy5.jpg')" style="display: none;">
                        <img src="images/glossy5.jpg">
                        <div class="overlay"><span>🔍</span></div>
                    </div>
                    <div class="gallery-item" data-ceiling-type="glossy" onclick="openModal('images/glossy6.jpg')" style="display: none;">
                        <img src="images/glossy6.jpg">
                        <div class="overlay"><span>🔍</span></div>
                    </div>
                    <div class="gallery-item" data-ceiling-type="glossy" onclick="openModal('images/glossy7.jpg')" style="display: none;">
                        <img src="images/glossy7.jpg">
                        <div class="overlay"><span>🔍</span></div>
                    </div>
                    <div class="gallery-item" data-ceiling-type="glossy" onclick="openModal('images/glossy8.jpg')" style="display: none;">
                        <img src="images/glossy8.jpg">
                        <div class="overlay"><span>🔍</span></div>
                    </div>
                    <div class="gallery-item" data-ceiling-type="glossy" onclick="openModal('images/glossy9.jpg')" style="display: none;">
                        <img src="images/glossy9.jpg">
                        <div class="overlay"><span>🔍</span></div>
                    </div>
                    <div class="gallery-item" data-ceiling-type="glossy" onclick="openModal('images/glossy10.jpg')" style="display: none;">
                        <img src="images/glossy10.jpg">
                        <div class="overlay"><span>🔍</span></div>
                    </div>
                    <div class="gallery-item" data-ceiling-type="glossy" onclick="openModal('images/glossy11.jpg')" style="display: none;">
                        <img src="images/glossy11.jpg">
                        <div class="overlay"><span>🔍</span></div>
                    </div>
                    <div class="gallery-item" data-ceiling-type="glossy" onclick="openModal('images/glossy12.jpg')" style="display: none;">
                        <img src="images/glossy12.jpg">
                        <div class="overlay"><span>🔍</span></div>
                    </div>
                    <div class="gallery-item" data-ceiling-type="glossy" onclick="openModal('images/glossy13.jpg')" style="display: none;">
                        <img src="images/glossy13.jpg">
                        <div class="overlay"><span>🔍</span></div>
                    </div>
                </div>
            </div>
        </section>
        <section class="advantages" style="background: #f8f9fa;">
            <div class="container">
                <h2><?php echo $lang == 'pl' ? 'Zalety sufitów napinanych' : 'Advantages of Stretch Ceilings'; ?></h2>
                <div class="advantages-grid">
                    <div class="advantage-item">
                        <div class="advantage-icon">🛡️</div>
                        <h3><?php echo $lang == 'pl' ? 'Nie pękają' : 'They do not crack'; ?></h3>
                        <p><?php echo $lang == 'pl' ? 'Sufity napinane nie pękają ani nie odkształcają się z czasem.' : 'Stretch ceilings do not crack or deform over time.'; ?></p>
                    </div>
                    <div class="advantage-item">
                        <div class="advantage-icon">💧</div>
                        <h3><?php echo $lang == 'pl' ? 'Odporność na wilgoć' : 'Moisture resistant'; ?></h3>
                        <p><?php echo $lang == 'pl' ? 'Są odporne na wilgoć, dlatego można je montować w kuchniach i łazienkach.' : 'They are moisture resistant, so they can be installed in kitchens and bathrooms.'; ?></p>
                    </div>
                    <div class="advantage-item">
                        <div class="advantage-icon">🎨</div>
                        <h3><?php echo $lang == 'pl' ? 'Dowolny kolor' : 'Any color'; ?></h3>
                        <p><?php echo $lang == 'pl' ? 'Dostępne w dowolnym kolorze według Twojego wyboru.' : 'They come in any color of your choice.'; ?></p>
                    </div>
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