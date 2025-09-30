<header class="header">
    <div class="container">
        <div class="header-content">
            <div class="logo">
                        <h1>
                            <a href="/" style="display: flex; align-items: center; gap: 16px;">
                                <img src="images/logo.png" alt="Логотип Advantex" style="height:60px;">
                                Advantex
                            </a>
                        </h1>
            </div>
            <nav class="navigation">
                 <div class="mobile-language-switcher">
                    <a href="?lang=pl" class="<?php echo $lang == 'pl' ? 'active' : ''; ?>">PL</a>
                    <a href="?lang=en" class="<?php echo $lang == 'en' ? 'active' : ''; ?>">EN</a>
                </div>
                <ul>
                    <li><a href="/"><?php echo $text['home']; ?></a></li>
                    <li><a href="renovation.php"><?php echo $text['renovation']; ?></a></li>
                    <li><a href="bathrooms.php"><?php echo $text['bathroom']; ?></a></li>
                    <li><a href="stretch-ceilings.php"><?php echo $text['stretch_ceiling']; ?></a></li>
                    <li><a href="contact.php"><?php echo $text['contact']; ?></a></li>
                </ul>
            </nav>
            <div class="language-switcher">
                <a href="?lang=pl" class="<?php echo $lang == 'pl' ? 'active' : ''; ?>">PL</a>
                <a href="?lang=en" class="<?php echo $lang == 'en' ? 'active' : ''; ?>">EN</a>
            </div>
            <div class="mobile-menu-toggle" onclick="toggleMobileMenu()">
                <span></span>
                <span></span>
                <span></span>
            </div>
        </div>
    </div>
</header>