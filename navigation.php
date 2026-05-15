```php id="navfixed1"
<?php
$page_courante = basename($_SERVER['PHP_SELF']);
?>

<nav class="navbar">

    <div class="nav-container">

        <!-- LOGO -->
        <a href="index.php" class="logo">
            Oumar.
        </a>

        <!-- LINKS -->
        <ul class="nav-links">

            <li>
                <a href="index.php"
                   class="<?= $page_courante === 'index.php' ? 'active' : '' ?>">
                    Accueil
                </a>
            </li>

            <li>
                <a href="about.php"
                   class="<?= $page_courante === 'about.php' ? 'active' : '' ?>">
                    À propos
                </a>
            </li>

            <li>
                <a href="projets.php"
                   class="<?= $page_courante === 'projets.php' ? 'active' : '' ?>">
                    Projets
                </a>
            </li>

            <li>
                <a href="cv.php"
                   class="<?= $page_courante === 'cv.php' ? 'active' : '' ?>">
                    CV
                </a>
            </li>

            <li>
                <a href="contact.php"
                   class="<?= $page_courante === 'contact.php' ? 'active' : '' ?>">
                    Contact
                </a>
            </li>

        </ul>

        <!-- ACTIONS -->
        <div class="nav-actions">

            <!-- MODE SOMBRE -->
            <button class="theme-toggle">
                <i class="fas fa-moon"></i>
            </button>

            <!-- MENU MOBILE -->
            <button class="menu-btn">
                <i class="fas fa-bars"></i>
            </button>

        </div>

    </div>

</nav>
```

