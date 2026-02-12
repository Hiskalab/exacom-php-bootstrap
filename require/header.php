<?php
$currentpage = basename($_SERVER["PHP_SELF"]);
?>
<header>
    <div class="container-fluid container ps-0 pe-0">
        <nav class="navbar navbar-expand-lg">
            <div class="container-fluid container ps-0 pe-0">
                <span>
                    <a class="navbar-brand" href="index.php"><img src="./img/exacom.png" width="100%" height="30"></img></a>
                </span>
                <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNavAltMarkup" aria-controls="navbarNavAltMarkup" aria-expanded="false" aria-label="Toggle navigation">
                    <span class="navbar-toggler-icon"></span>
                </button>
                <div class="collapse navbar-collapse"   id="navbarNavAltMarkup">
                    <div class="navbar-nav">
                        <a class="nav-link <?=$currentpage == 'index.php' ? 'active' : '' ?>" href="index.php">Accueil</a>
                        <a class="nav-link <?=$currentpage == 'presentation.php' ? 'active' : '' ?>" href="presentation.php">Présentation</a>
                        <a class="nav-link <?=$currentpage == 'galerie.php' ? 'active' : '' ?>" href="galerie.php">Galerie</a>
                        <a class="nav-link <?=$currentpage == 'contact.php' ? 'active' : '' ?>" href="contact.php">Contact</a>
                    </div>
                </div>
            </div>
        </nav>
    </div>
</header>