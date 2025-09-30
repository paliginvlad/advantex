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
    <title><?php echo $text['apartment_renovation']; ?> - Advantex</title>
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="css/responsive.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
</head>
<body>
    <?php include 'includes/header.php'; ?>
    <main>
        <section class="hero" style="position:relative;background: url('images/renovation68.jpg') center center/cover no-repeat; color: white;">
            <div style="position:absolute;top:0;left:0;width:100%;height:100%;background:rgba(40,40,40,0.55);z-index:1;"></div>
            <div class="container" style="position:relative;z-index:2;">
                <div class="hero-content">
                    <h1><?php echo $text['apartment_renovation']; ?></h1>
                    <p><?php echo $text['apartment_renovation_desc']; ?></p>
                </div>
            </div>
        </section>
        <section class="advantages">
            <div class="container">
                <h2><?php echo $text['why_choose_us']; ?></h2>
                <div class="advantages-grid">
                    <div class="advantage-item">
                        <div class="advantage-icon">🏠</div>
                        <h3><?php echo $lang == 'pl' ? 'Kompleksowość' : 'Comprehensive Service'; ?></h3>
                        <p><?php echo $lang == 'pl' ? 'Zajmujemy się wszystkimi aspektami remontu - od projektu po sprzątanie.' : 'We handle all aspects of renovation - from design to cleaning.'; ?></p>
                    </div>
                    <div class="advantage-item">
                        <div class="advantage-icon">⚡</div>
                        <h3><?php echo $lang == 'pl' ? 'Szybka realizacja' : 'Fast Completion'; ?></h3>
                        <p><?php echo $lang == 'pl' ? 'Dotrzymujemy ustalonych terminów dzięki doświadczonemu zespołowi.' : 'We meet deadlines thanks to our experienced team.'; ?></p>
                    </div>
                    <div class="advantage-item">
                        <div class="advantage-icon">🎯</div>
                        <h3><?php echo $lang == 'pl' ? 'Jakość wykonania' : 'Quality Workmanship'; ?></h3>
                        <p><?php echo $lang == 'pl' ? 'Używamy najlepszych materiałów i nowoczesnych technologii.' : 'We use the best materials and modern technologies.'; ?></p>
                    </div>
                    <div class="advantage-item">
                        <div class="advantage-icon">🛡️</div>
                        <h3><?php echo $lang == 'pl' ? 'Gwarancja' : 'Warranty'; ?></h3>
                        <p><?php echo $lang == 'pl' ? 'Udzielamy 2-letniej gwarancji na wszystkie wykonane prace.' : 'We provide a 2-year warranty on all completed work.'; ?></p>
                    </div>
                </div>
            </div>
        </section>
        <section class="process-steps">
            <div class="container">
                <h2><?php echo $lang == 'pl' ? 'Etapy remontu mieszkania' : 'Apartment Renovation Stages'; ?></h2>
                <div class="steps-grid">
                    <div class="step-item">
                        <div class="step-number">1</div>
                        <h3><?php echo $lang == 'pl' ? 'Konsultacja i projekt' : 'Consultation and Design'; ?></h3>
                        <p><?php echo $lang == 'pl' ? 'Spotkanie, omówienie potrzeb, pomiary i przygotowanie projektu.' : 'Meeting, discussing needs, measurements, and project preparation.'; ?></p>
                    </div>
                    <div class="step-item">
                        <div class="step-number">2</div>
                        <h3><?php echo $lang == 'pl' ? 'Przygotowanie' : 'Preparation'; ?></h3>
                        <p><?php echo $lang == 'pl' ? 'Zabezpieczenie mebli, demontaż starych wykończeń.' : 'Furniture protection, dismantling old finishes.'; ?></p>
                    </div>
                    <div class="step-item">
                        <div class="step-number">3</div>
                        <h3><?php echo $lang == 'pl' ? 'Prace budowlane' : 'Construction Work'; ?></h3>
                        <p><?php echo $lang == 'pl' ? 'Instalacje elektryczne, hydrauliczne, tynkowanie, wylewki.' : 'Electrical, plumbing installations, plastering, screeds.'; ?></p>
                    </div>
                    <div class="step-item">
                        <div class="step-number">4</div>
                        <h3><?php echo $lang == 'pl' ? 'Wykończenia' : 'Finishing'; ?></h3>
                        <p><?php echo $lang == 'pl' ? 'Malowanie, układanie płytek, montaż podłóg.' : 'Painting, tile laying, floor installation.'; ?></p>
                    </div>
                    <div class="step-item">
                        <div class="step-number">5</div>
                        <h3><?php echo $lang == 'pl' ? 'Finalizacja' : 'Finalization'; ?></h3>
                        <p><?php echo $lang == 'pl' ? 'Montaż wyposażenia, sprzątanie, odbiór techniczny.' : 'Equipment installation, cleaning, technical acceptance.'; ?></p>
                    </div>
                </div>
            </div>
        </section>
        <section class="gallery-section">
            <div class="container">
                <h2><?php echo $lang == 'pl' ? 'Nasze realizacje' : 'Our Work'; ?></h2>
                <div class="gallery-grid">
                    <div class="gallery-item" onclick="openModal('images/renovation1.jpg')">
                        <img src="images/renovation1.jpg">
                        <div class="overlay"><span>🔍</span></div>
                    </div>
                    <div class="gallery-item" onclick="openModal('images/renovation2.jpg')">
                        <img src="images/renovation2.jpg">
                        <div class="overlay"><span>🔍</span></div>
                    </div>
                    <div class="gallery-item" onclick="openModal('images/renovation3.jpg')">
                        <img src="images/renovation3.jpg">
                        <div class="overlay"><span>🔍</span></div>
                    </div>
                    <div class="gallery-item" onclick="openModal('images/renovation4.jpg')">
                        <img src="images/renovation4.jpg">
                        <div class="overlay"><span>🔍</span></div>
                    </div>
                    <div class="gallery-item" onclick="openModal('images/renovation5.jpg')">
                        <img src="images/renovation5.jpg">
                        <div class="overlay"><span>🔍</span></div>
                    </div>
                    <div class="gallery-item" onclick="openModal('images/renovation6.jpg')">
                        <img src="images/renovation6.jpg">
                        <div class="overlay"><span>🔍</span></div>
                    </div>
                    <div class="gallery-item" onclick="openModal('images/renovation7.jpg')">
                        <img src="images/renovation7.jpg">
                        <div class="overlay"><span>🔍</span></div>
                    </div>
                    <div class="gallery-item" onclick="openModal('images/renovation8.jpg')">
                        <img src="images/renovation8.jpg">
                        <div class="overlay"><span>🔍</span></div>
                    </div>
                    <div class="gallery-item" onclick="openModal('images/renovation9.jpg')">
                        <img src="images/renovation9.jpg">
                        <div class="overlay"><span>🔍</span></div>
                    </div>
                    <div class="gallery-item" onclick="openModal('images/renovation10.jpg')">
                        <img src="images/renovation10.jpg">
                        <div class="overlay"><span>🔍</span></div>
                    </div>
                    <div class="gallery-item" onclick="openModal('images/renovation11.jpg')">
                        <img src="images/renovation11.jpg">
                        <div class="overlay"><span>🔍</span></div>
                    </div>
                    <div class="gallery-item" onclick="openModal('images/renovation12.jpg')">
                        <img src="images/renovation12.jpg">
                        <div class="overlay"><span>🔍</span></div>
                    </div>
                    <div class="gallery-item" onclick="openModal('images/renovation13.jpg')">
                        <img src="images/renovation13.jpg">
                        <div class="overlay"><span>🔍</span></div>
                    </div>
                    <div class="gallery-item" onclick="openModal('images/renovation14.jpg')">
                        <img src="images/renovation14.jpg">
                        <div class="overlay"><span>🔍</span></div>
                    </div>
                    <div class="gallery-item" onclick="openModal('images/renovation15.jpg')">
                        <img src="images/renovation15.jpg">
                        <div class="overlay"><span>🔍</span></div>
                    </div>
                    <div class="gallery-item" onclick="openModal('images/renovation16.jpg')">
                        <img src="images/renovation16.jpg">
                        <div class="overlay"><span>🔍</span></div>
                    </div>
                    <div class="gallery-item" onclick="openModal('images/renovation17.jpg')">
                        <img src="images/renovation17.jpg">
                        <div class="overlay"><span>🔍</span></div>
                    </div>
                    <div class="gallery-item" onclick="openModal('images/renovation18.jpg')">
                        <img src="images/renovation18.jpg">
                        <div class="overlay"><span>🔍</span></div>
                    </div>
                    <div class="gallery-item" onclick="openModal('images/renovation19.jpg')">
                        <img src="images/renovation19.jpg">
                        <div class="overlay"><span>🔍</span></div>
                    </div>
                    <div class="gallery-item" onclick="openModal('images/renovation20.jpg')">
                        <img src="images/renovation20.jpg">
                        <div class="overlay"><span>🔍</span></div>
                    </div>
                    <div class="gallery-item" onclick="openModal('images/renovation21.jpg')">
                        <img src="images/renovation21.jpg">
                        <div class="overlay"><span>🔍</span></div>
                    </div>
                    <div class="gallery-item" onclick="openModal('images/renovation22.jpg')">
                        <img src="images/renovation22.jpg">
                        <div class="overlay"><span>🔍</span></div>
                    </div>
                    <div class="gallery-item" onclick="openModal('images/renovation23.jpg')">
                        <img src="images/renovation23.jpg">
                        <div class="overlay"><span>🔍</span></div>
                    </div>
                    <div class="gallery-item" onclick="openModal('images/renovation24.jpg')">
                        <img src="images/renovation24.jpg">
                        <div class="overlay"><span>🔍</span></div>
                    </div>
                    <div class="gallery-item" onclick="openModal('images/renovation25.jpg')">
                        <img src="images/renovation25.jpg">
                        <div class="overlay"><span>🔍</span></div>
                    </div>
                    <div class="gallery-item" onclick="openModal('images/renovation26.jpg')">
                        <img src="images/renovation26.jpg">
                        <div class="overlay"><span>🔍</span></div>
                    </div>
                    <div class="gallery-item" onclick="openModal('images/renovation27.jpg')">
                        <img src="images/renovation27.jpg">
                        <div class="overlay"><span>🔍</span></div>
                    </div>
                    <div class="gallery-item" onclick="openModal('images/renovation28.jpg')">
                        <img src="images/renovation28.jpg">
                        <div class="overlay"><span>🔍</span></div>
                    </div>
                    <div class="gallery-item" onclick="openModal('images/renovation29.jpg')">
                        <img src="images/renovation29.jpg">
                        <div class="overlay"><span>🔍</span></div>
                    </div>
                    <div class="gallery-item" onclick="openModal('images/renovation30.jpg')">
                        <img src="images/renovation30.jpg">
                        <div class="overlay"><span>🔍</span></div>
                    </div>
                    <div class="gallery-item" onclick="openModal('images/renovation31.jpg')">
                        <img src="images/renovation31.jpg">
                        <div class="overlay"><span>🔍</span></div>
                    </div>
                    <div class="gallery-item" onclick="openModal('images/renovation32.jpg')">
                        <img src="images/renovation32.jpg">
                        <div class="overlay"><span>🔍</span></div>
                    </div>
                    <div class="gallery-item" onclick="openModal('images/renovation33.jpg')">
                        <img src="images/renovation33.jpg">
                        <div class="overlay"><span>🔍</span></div>
                    </div>
                    <div class="gallery-item" onclick="openModal('images/renovation34.jpg')">
                        <img src="images/renovation34.jpg">
                        <div class="overlay"><span>🔍</span></div>
                    </div>
                    <div class="gallery-item" onclick="openModal('images/renovation35.jpg')">
                        <img src="images/renovation35.jpg">
                        <div class="overlay"><span>🔍</span></div>
                    </div>
                    <div class="gallery-item" onclick="openModal('images/renovation36.jpg')">
                        <img src="images/renovation36.jpg">
                        <div class="overlay"><span>🔍</span></div>
                    </div>
                    <div class="gallery-item" onclick="openModal('images/renovation37.jpg')">
                        <img src="images/renovation37.jpg">
                        <div class="overlay"><span>🔍</span></div>
                    </div>
                    <div class="gallery-item" onclick="openModal('images/renovation38.jpg')">
                        <img src="images/renovation38.jpg">
                        <div class="overlay"><span>🔍</span></div>
                    </div>
                    <div class="gallery-item" onclick="openModal('images/renovation39.jpg')">
                        <img src="images/renovation39.jpg">
                        <div class="overlay"><span>🔍</span></div>
                    </div>
                    <div class="gallery-item" onclick="openModal('images/renovation40.jpg')">
                        <img src="images/renovation40.jpg">
                        <div class="overlay"><span>🔍</span></div>
                    </div>
                    <div class="gallery-item" onclick="openModal('images/renovation41.jpg')">
                        <img src="images/renovation41.jpg">
                        <div class="overlay"><span>🔍</span></div>
                    </div>
                    <div class="gallery-item" onclick="openModal('images/renovation42.jpg')">
                        <img src="images/renovation42.jpg">
                        <div class="overlay"><span>🔍</span></div>
                    </div>
                    <div class="gallery-item" onclick="openModal('images/renovation43.jpg')">
                        <img src="images/renovation43.jpg">
                        <div class="overlay"><span>🔍</span></div>
                    </div>
                    <div class="gallery-item" onclick="openModal('images/renovation44.jpg')">
                        <img src="images/renovation44.jpg">
                        <div class="overlay"><span>🔍</span></div>
                    </div>
                    <div class="gallery-item" onclick="openModal('images/renovation45.jpg')">
                        <img src="images/renovation45.jpg">
                        <div class="overlay"><span>🔍</span></div>
                    </div>
                    <div class="gallery-item" onclick="openModal('images/renovation46.jpg')">
                        <img src="images/renovation46.jpg">
                        <div class="overlay"><span>🔍</span></div>
                    </div>
                    <div class="gallery-item" onclick="openModal('images/renovation47.jpg')">
                        <img src="images/renovation47.jpg">
                        <div class="overlay"><span>🔍</span></div>
                    </div>
                    <div class="gallery-item" onclick="openModal('images/renovation48.jpg')">
                        <img src="images/renovation48.jpg">
                        <div class="overlay"><span>🔍</span></div>
                    </div>
                    <div class="gallery-item" onclick="openModal('images/renovation49.jpg')">
                        <img src="images/renovation49.jpg">
                        <div class="overlay"><span>🔍</span></div>
                    </div>
                    <div class="gallery-item" onclick="openModal('images/renovation50.jpg')">
                        <img src="images/renovation50.jpg">
                        <div class="overlay"><span>🔍</span></div>
                    </div>
                    <div class="gallery-item" onclick="openModal('images/renovation51.jpg')">
                        <img src="images/renovation51.jpg">
                        <div class="overlay"><span>🔍</span></div>
                    </div>
                    <div class="gallery-item" onclick="openModal('images/renovation52.jpg')">
                        <img src="images/renovation52.jpg">
                        <div class="overlay"><span>🔍</span></div>
                    </div>
                    <div class="gallery-item" onclick="openModal('images/renovation53.jpg')">
                        <img src="images/renovation53.jpg">
                        <div class="overlay"><span>🔍</span></div>
                    </div>
                    <div class="gallery-item" onclick="openModal('images/renovation54.jpg')">
                        <img src="images/renovation54.jpg">
                        <div class="overlay"><span>🔍</span></div>
                    </div>
                    <div class="gallery-item" onclick="openModal('images/renovation55.jpg')">
                        <img src="images/renovation55.jpg">
                        <div class="overlay"><span>🔍</span></div>
                    </div>
                    <div class="gallery-item" onclick="openModal('images/renovation56.jpg')">
                        <img src="images/renovation56.jpg">
                        <div class="overlay"><span>🔍</span></div>
                    </div>
                    <div class="gallery-item" onclick="openModal('images/renovation57.jpg')">
                        <img src="images/renovation57.jpg">
                        <div class="overlay"><span>🔍</span></div>
                    </div>
                    <div class="gallery-item" onclick="openModal('images/renovation58.jpg')">
                        <img src="images/renovation58.jpg">
                        <div class="overlay"><span>🔍</span></div>
                    </div>
                    <div class="gallery-item" onclick="openModal('images/renovation59.jpg')">
                        <img src="images/renovation59.jpg">
                        <div class="overlay"><span>🔍</span></div>
                    </div>
                    <div class="gallery-item" onclick="openModal('images/renovation60.jpg')">
                        <img src="images/renovation60.jpg">
                        <div class="overlay"><span>🔍</span></div>
                    </div>
                    <div class="gallery-item" onclick="openModal('images/renovation61.jpg')">
                        <img src="images/renovation61.jpg">
                        <div class="overlay"><span>🔍</span></div>
                    </div>
                    <div class="gallery-item" onclick="openModal('images/renovation62.jpg')">
                        <img src="images/renovation62.jpg">
                        <div class="overlay"><span>🔍</span></div>
                    </div>
                    <div class="gallery-item" onclick="openModal('images/renovation63.jpg')">
                        <img src="images/renovation63.jpg">
                        <div class="overlay"><span>🔍</span></div>
                    </div>
                    <div class="gallery-item" onclick="openModal('images/renovation64.jpg')">
                        <img src="images/renovation64.jpg">
                        <div class="overlay"><span>🔍</span></div>
                    </div>
                    <div class="gallery-item" onclick="openModal('images/renovation65.jpg')">
                        <img src="images/renovation65.jpg">
                        <div class="overlay"><span>🔍</span></div>
                    </div>
                    <div class="gallery-item" onclick="openModal('images/renovation66.jpg')">
                        <img src="images/renovation66.jpg">
                        <div class="overlay"><span>🔍</span></div>
                    </div>
                    <div class="gallery-item" onclick="openModal('images/renovation67.jpg')">
                        <img src="images/renovation67.jpg">
                        <div class="overlay"><span>🔍</span></div>
                    </div>
                    <div class="gallery-item" onclick="openModal('images/renovation68.jpg')">
                        <img src="images/renovation68.jpg">
                        <div class="overlay"><span>🔍</span></div>
                    </div>
                    <div class="gallery-item" onclick="openModal('images/renovation69.jpg')">
                        <img src="images/renovation69.jpg">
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