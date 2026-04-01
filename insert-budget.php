<?php

require_once "./initialise.php";

if(isset($_GET['action'])){

    $naam = $_GET['naam'];
    $budget = $_GET['budget'];

    $sql = "
        INSERT INTO budget(
        naam,
        budget
        )
        VALUES(
            :naam,
            :budget
        )";

    $prep = $pdo->prepare($sql);
    $prep->bindParam(':naam', $naam);
    $prep->bindValue(':budget', $budget);
    try {
        $prep->execute();
    } catch(PDOException $e){
        echo $e->getMessage();
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
     <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    <title>Document</title>
</head>
<body class="bg-secondary-subtle">

    <nav class="navbar navbar-expand-lg bg-body-tertiary">
        <div class="container-fluid">

            <a class="navbar-brand" href="#">Navbar</a>

            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNavAltMarkup" aria-controls="navbarNavAltMarkup" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            
            <div class="collapse navbar-collapse" id="navbarNavAltMarkup">
                <div class="navbar-nav">
                    <a class="nav-link active" aria-current="page" href="main-page.php">Home</a>
                    <a class="nav-link" href="#">Features</a>
                    <a class="nav-link" href="insert-budget.php">Nieuw Budget</a>
                </div>
            </div>
        </div>
    </nav>

    <form method="GET" class="d-flex justify-content-center ">
        <div class="container my-3 ">
            <div class="row my-2">
                <div class="col">
                    <label for="naam">Naam van je nieuwe budget: </label><br>
                    <input type="text" name="naam" id="naam" >
                </div>
            </div>
            <div class="row my-2">
                <div class="col">
                    <label for="budget">Hoeveel budget wil je reserveren: </label><br>
                    <input type="number" name="budget" id="budget" min="1" max="99999">
                </div>
            </div>
            <div class="row">
                <div class="col">
                    <input type="submit" name="action" id="action">
                </div>
            </div>
        </div>
    </form>


<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
</body>
<footer>
    <p class="d-flex justify-content-center my-5">footer >:)</p>
</footer>
</html>

