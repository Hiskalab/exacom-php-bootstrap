<?php $title = "EXACOM - GALERIE"?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $title ?></title>
    <link rel="stylesheet" href="./styles/styles.css">
    <link rel="stylesheet" href="./styles/bootstrap.css">
    <link rel="icon" type="image/png" href="./img/favicon.png">
</head>
<body>
    <?php include("require/header.php")?>
    <main>
        <div class="container-fluid container ps-0 pe-0">
            <nav aria-label="breadcrumb ">
                <ol class="breadcrumb container ps-0 m-0">
                    <li class="breadcrumb-item"><a href="index.php">Accueil</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Galerie</li>
                </ol>
            </nav>
        </div>
        <h1 class="h1-presentation">Galerie</h1>
        <div class="container-fluid container ps-0 pe-0">
            <div class="row row-cols-1 row-cols-md-4 g-3 mb-3">
                <div class="col">
                    <div class="card h-100 overflow-hidden rounded-1 border-0">
                        <img src="./img/slider-1.jpg" class="card-img-top" alt="...">
                    </div>
                </div>
                <div class="col">
                    <div class="card h-100 overflow-hidden rounded-1 border-0">
                        <img src="./img/slider-2.jpg" class="card-img-top" alt="...">
                    </div>
                </div>
                <div class="col">
                    <div class="card h-100 overflow-hidden rounded-1 border-0">
                        <img src="./img/slider-3.jpg" class="card-img-top" alt="...">
                    </div>
                </div>
                <div class="col">
                    <div class="ccard h-100 overflow-hidden rounded-1 border-0">
                        <img src="./img/slider-1.jpg" class="card-img-top" alt="...">
                    </div>
                </div>
            </div>
            <div class="row row-cols-1 row-cols-md-4 g-3 mb-3">
                <div class="col">
                    <div class="card h-100 overflow-hidden rounded-1 border-0">
                        <img src="./img/slider-1.jpg" class="card-img-top" alt="...">
                    </div>
                </div>
                <div class="col">
                    <div class="card h-100 overflow-hidden rounded-1 border-0">
                        <img src="./img/slider-2.jpg" class="card-img-top" alt="...">
                    </div>
                </div>
                <div class="col">
                    <div class="card h-100 overflow-hidden rounded-1 border-0">
                        <img src="./img/slider-3.jpg" class="card-img-top" alt="...">
                    </div>
                </div>
                <div class="col">
                    <div class="card h-100 overflow-hidden rounded-1 border-0">
                        <img src="./img/slider-1.jpg" class="card-img-top" alt="...">
                    </div>
                </div>
            </div>
            <div class="row row-cols-1 row-cols-md-4 g-3 mb-3">
                <div class="col">
                    <div class="card h-100 overflow-hidden rounded-1 border-0">
                        <img src="./img/slider-1.jpg" class="card-img-top" alt="...">
                    </div>
                </div>
                <div class="col">
                    <div class="card h-100 overflow-hidden rounded-1 border-0">
                        <img src="./img/slider-2.jpg" class="card-img-top" alt="...">
                    </div>
                </div>
                <div class="col">
                    <div class="card h-100 overflow-hidden rounded-1 border-0">
                        <img src="./img/slider-3.jpg" class="card-img-top" alt="...">
                    </div>
                </div>
                <div class="col">
                    <div class="card h-100 overflow-hidden rounded-1 border-0">
                        <img src="./img/slider-1.jpg" class="card-img-top" alt="...">
                    </div>
                </div>
            </div>
        </div>
    </main>
    <?php include("require/footer.php")?>
</body>
</html>