<?php $title = "EXACOM - Contact"?>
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
                    <li class="breadcrumb-item active" aria-current="page">Contact</li>
                </ol>
            </nav>
        </div>
        <h1 class="h1-presentation">Contact</h1>
        <div class="container-fluid container ps-0 pe-0">
            <div class="container-p">
                <form>
                    <div class="mb-3">
                        <label for="exampleFormControlInput1" class="form-label">Nom</label>
                        <input type="email" class="form-control" id="exampleFormControlInput1" placeholder="Votre Nom...">
                    </div>
                    <div class="mb-3">
                        <label for="exampleFormControlInput1" class="form-label">Prénom</label>
                        <input type="email" class="form-control" id="exampleFormControlInput1" placeholder="Votre Prénom...">
                    </div>
                    <div class="mb-3">
                        <label for="exampleFormControlInput1" class="form-label">Email address</label>
                        <input type="email" class="form-control" id="exampleFormControlInput1" placeholder="Votre Email...">
                    </div>
                    <div class="mb-3">
                        <label for="exampleFormControlTextarea1" class="form-label">Example textarea</label>
                        <textarea class="form-control" id="exampleFormControlTextarea1" rows="3"></textarea>
                    </div>
                    <button type="submit" class="btn btn-primary">Sign in</button>
                </form>
            </div>
        </div>
    </main>
    <?php include("require/footer.php")?>
</body>
</html>