<?php

require_once "./initialise.php";

$stmt_bug = $pdo->query("SELECT * FROM uitgaven ORDER BY id DESC");
$budget_items = $pdo->query("SELECT * FROM budget")->fetchAll();

if (isset($_POST['opslaan'])) {
    echo 'saved';
    
    $prijs = (int) ($_POST['prijs'] ?? 0);
    $beschrijving =  $_POST['beschrijving'];
    $budget_selected = $_POST['budget'];

    if(ISPOND){
        $prijs = $prijs * RATE;
    }

    $sql = "
        INSERT INTO uitgaven (
            beschrijving,
            prijs,
            datum,
            budget
    
        ) VALUES (
            :beschrijving,
            :prijs,
            NOW(),
            :budget
        )"
    ;

    $prep = $pdo->prepare($sql);
    $prep->bindParam(':beschrijving', $beschrijving);
    $prep->bindValue(':prijs', $prijs);
    $prep->bindParam(':budget', $budget_selected);

    try{
        $prep->execute();
    } catch(PDOException $e){
        echo $e->getMessage();
    }
    unset($_GET['opslaan']);
    $stmt_bug = $pdo->query("SELECT * FROM uitgaven");
}
?>
<!DOCTYPE html>
<html lang="nl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>cas boekje</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    <link rel="stylesheet" href="style.css">
</head>

<body class="d-flex justify-content-center text-align-center flex-column bg-secondary-subtle">

    <nav class="navbar navbar-expand-lg bg-body-tertiary">
        <div class="container-fluid">

            <a class="navbar-brand" href="#">budgeteren</a>
            
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNavAltMarkup" aria-controls="navbarNavAltMarkup" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="navbarNavAltMarkup">
                <div class="navbar-nav">
                <a class="nav-link active" aria-current="page" href="#">Home</a>
                <a class="nav-link" href="#">Features</a>
                <a class="nav-link" href="insert-budget.php">Nieuw Budget</a>
            </div>

            <form method="GET">
                <div class="btn">
                    <div><input  type="submit" name="euro" class="btn btn-primary" value="&euro;"></div>
                </div>
                <div class="btn">
                    <div><input name="pond" type="submit" class="btn btn-info" value="&pound;"> </div>
                </div>
            </form>
        </div>
    </nav>

    <h1 class="d-flex justify-content-center text-align-center">Uitgaven trekker</h1> <br>
    <h2 class="d-flex justify-content-center text-align-center mb-4">vul hier je inkomsten en uitgaven in:</h2> 

    <!-- alle info in het form word naar regel 9 gestuurd en daar verwerkt -->

    <form method="POST" class="d-flex justify-content-around container">   
        <div class="row">

            <div class="col">
                <label for="prijs">Voer hier je bedrag in (+,-):</label>
                <input type="number" name="prijs" id="prijs" max='99999' min='1'>
            </div>

            <div class="col">
                <label for="beschrijving" class="beschr">Beschrijving:</label>
                <input class="" name="beschrijving" id="beschrijving"><br>
            </div>

            <div class="col">
                <label for="budget">select budget:</label>
                <select name="budget" id="budget" class="w-75">
                    <option value="" label="select one"></option>
                        <?php foreach($budget_items as $item) { ?>                     
                            <option value="<?= $item['naam'] ?>"><?= $item['naam']?>
                        <?php }?>
                    </option> 
                </select>
            </div>

            <!-- wat stuurt submit? HET HELE FORM! -->

            <div class="col mt-3">
                <input class="my-1" type="submit" name="opslaan" id="opslaan" value="opslaan"><br>
            </div>
        </div>
    </form>
   
    <div class="d-flex justify-content-around flex-direction-row mt-5 container">
        <div class="row p-5 d-flex flex-direction-colum">

            <div class="col ">
                <div class="row text-transparent h3 fw-bold" style="visibility: hidden;">check?</div>
                <div class="row h3 fw-bold">doelen:</div>
                <div class="row">dit is hoeveel je hebt:</div>
            </div>

            <?php foreach($budget_items as $item) { ?> 
                <div class="col flex-direction-column justify-content-around mx-5">
                
                    <div class="row h3 fw-bold">
                        <?= $item['naam'] ?> 
                    </div>

                    <div class="row h3 fw-bold" style="white-space: nowrap;">
                        <?php
                        //het budget, waar je naar toe probeert te werken
                        if(ISPOND):
                            echo POND . $item['budget'] * RATE;
                        else: 
                            echo EURO . $item['budget']; 
                        endif;
                        ?>      
                    </div>

                    <div class="row">
                        <?php
                        //staat hier omdat $item nodig is in de query
                        $query = "
                            SELECT SUM(prijs) as total FROM uitgaven
                            WHERE budget = '{$item['naam']}'";

                        $prow = $pdo->prepare($query);
                        $sum = $pdo->query($query);
                        $sum_all = $sum->fetchAll()?>

                        <?php  foreach($sum_all as $row) {
                            // totaal geld wat je hebt in je budget
                            if(ISPOND):
                                echo POND . $row['total']  * RATE;
                            else: 
                            echo EURO . $row['total']; 
                            endif;                                    
                        } 
                        ?>
                    </div>

                    <!-- dit is het if statement verantwoordelijk voor de stoplichten -->

                    <?php  foreach($sum_all as $row){?>
                        <div class="row">
                            <div class="p-0">
                                <?php if($row['total'] >= $item['budget']) { ?>
                                    <img src="kleurtjes/groen.png"  alt="Groen"     class=" img-fluid" style="width: 100px; height: 80px;">

                                <?php } elseif($row['total'] >= $item['budget'] - 150 ) { ?>
                                    <img src="kleurtjes/oranje.jpg" alt="Oranje"    class=" img-fluid" style="width: 100px; height: 80px;">

                                <?php } else { ?>
                                    <img src="kleurtjes/rood.png"   alt="Rood"      class=" img-fluid" style="width: 100px; height: 80px;">

                                <?php } ?>                
                            </div>
                        </div>
                    <?php } ?>
                </div>
            <?php } //foreach ?>             
        </div>
    </div>

    <table class="mx-4  border">
        <tr class="h3">
            <th>prijs</th>
            <th>beschrijving</th>
            <th>datum</th>
            <th>budget</th>
        </tr>
        <!-- dit is het loopje dat verantwoordelijk is voor de output in de tabel -->

        <?php while ($row = $stmt_bug->fetch()) { ?>
            <tr class="h5">
                <td class="cell">
                    <?php
                    if (ISPOND):
                        echo POND . $row['prijs'] * RATE;
                    else:
                        echo EURO . $row['prijs']; 
                    endif;
                    ?>
                </td>
                <td class="cell"><?= $row['beschrijving'] ?></td>
                <td class="cell"><?= $row['datum'] ?></td>
                <td class="cell"><?= $row['budget'] ?></td>
            </tr>
        <?php } ?>
    </table>   
   
    <footer>
        <p class="d-flex justify-content-center my-5">footer >:)</p>
    </footer>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
</body>
</html>