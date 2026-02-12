<?php $title = "EXACOM - ACCUEIL"?>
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
        <div id="carouselExampleIndicators" class="carousel slide">
            <div class="carousel-indicators">
                <button type="button" data-bs-target="#carouselExampleIndicators" data-bs-slide-to="0" class="active" aria-current="true" aria-label="Slide 1"></button>
                <button type="button" data-bs-target="#carouselExampleIndicators" data-bs-slide-to="1" aria-label="Slide 2"></button>
                <button type="button" data-bs-target="#carouselExampleIndicators" data-bs-slide-to="2" aria-label="Slide 3"></button>
            </div>
            <div class="carousel-inner">
                <div class="carousel-item active">
                    <img src="./img/slider-1.jpg" class="d-block w-100" alt="...">
                </div>
                <div class="carousel-item">
                    <img src="./img/slider-2.jpg" class="d-block w-100" alt="...">
                </div>
                <div class="carousel-item">
                    <img src="./img/slider-3.jpg" class="d-block w-100" alt="...">
                </div>
            </div>
            <button class="carousel-control-prev" type="button" data-bs-target="#carouselExampleIndicators" data-bs-slide="prev">
                <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                <span class="visually-hidden">Previous</span>
            </button>
            <button class="carousel-control-next" type="button" data-bs-target="#carouselExampleIndicators" data-bs-slide="next">
                <span class="carousel-control-next-icon" aria-hidden="true"></span>
                <span class="visually-hidden">Next</span>
            </button>
        </div>
        <h1>
            <div>L'Agence Digitale</div>
            <div> au plus près de vos besoins</div>
        </h1>
        <div class="container-fluid container ps-0 pe-0">
            <div class="row row-cols-1 row-cols-md-3 g-4">
                <div class="col">
                    <div class="card h-100">
                        <img src="./img/slider-1.jpg" class="card-img-top" alt="...">
                        <div class="card-body">
                            <p class="card-text">Same quick example text to build on the card title and make up the bulk of the card's content.</p>
                            <p class="card-text">Same quick example text to build on the card title and make up the bulk of the card's content.</p>
                            <p class="card-text">Same quick example text to build on the card title and make up the bulk of the card's content.</p>
                        </div>
                    </div>
                </div>
                <div class="col">
                    <div class="card h-100">
                        <img src="./img/slider-2.jpg" class="card-img-top" alt="...">
                        <div class="card-body">
                            <p class="card-text">Same quick example text to build on the card title and make up the bulk of the card's content.</p>
                            <p class="card-text">Same quick example text to build on the card title and make up the bulk of the card's content.</p>
                            <p class="card-text">Same quick example text to build on the card title and make up the bulk of the card's content.</p>
                        </div>
                    </div>
                </div>
                <div class="col">
                    <div class="card h-100">
                        <img src="./img/slider-3.jpg" class="card-img-top" alt="...">
                        <div class="card-body">
                            <p class="card-text">Same quick example text to build on the card title and make up the bulk of the card's content.</p>
                            <p class="card-text">Same quick example text to build on the card title and make up the bulk of the card's content.</p>
                            <p class="card-text">Same quick example text to build on the card title and make up the bulk of the card's content.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </main>
    <?php include("require/footer.php")?>
    <script src="./js/bootstrap.bundle.js"></script>
</body>
</html>