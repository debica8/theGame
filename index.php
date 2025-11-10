<!DOCTYPE html>
<html>
    <head>
        <meta charset="UTF-8">
        <title>THE game</title>
        <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.4.1/css/bootstrap.min.css" integrity="sha384-Vkoo8x4CGsO3+Hhxv8T/Q5PaXtkKtu6ug5TOeNV6gBiFeWPGFN9MuhOf23Q9Ifjh" crossorigin="anonymous">
        <link rel="stylesheet" href="css/the_css.css">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
    </head>
    <body>
        <?php
            include_once 'dbconnection.php';
            include_once 'funkcije.php';
            
            if($_COOKIE['role'] != 'Admin'){
                header("Location: index_za_igrace.php");
            }
            
            $s = True;
            
            if(isset($_GET['statistika']) && $_GET['statistika'] == True){
                $sql = "UPDATE kompas SET statistika = True";
                $c->query($sql);
                
                $s = False;
            }
            elseif(isset($_GET['statistika']) && $_GET['statistika'] == False){
                $sql = "UPDATE kompas SET statistika = False";
                $c->query($sql);
                
                $s = True;
            }
            
            if(isset($_GET['pomijesaj'])){
                pomijesaj($_GET['pomijesaj'], $c);
            }
            
            $sql = "SELECT * FROM kompas";
            $kompas = $c->query($sql)->fetch_assoc();
            
        ?>
        <div>
            <div class='samoPadding'>
                <h4>Pomiješaj:</h4><br>
                <a type="button" class="btn btn-secondary" href="index.php?pomijesaj=pitanja">Pitanja!</a>
                <a type="button" class="btn btn-warning" href="index.php?pomijesaj=parovi">Parove!</a>
                <a type="button" class="btn btn-info" href="index.php?pomijesaj=igraci">Igrače!</a>
            </div>
            <div class='samoPadding'>
                <h4>Ostale opcije:</h4><br>
                <a type="button" class="btn btn-dark" href="reset.php">Reset.</a>
                <a type="button" class="btn btn-success" href="index.php?statistika=<?=$s?>">Toggle statistiku!</a>
            </div>
            <div class='samoPadding'>
            <a type="button" class="btn btn-light" href="index_za_igrace.php">Index za igrače</a>
            </div><br><br>

            <div id='igrajDiv'>
                <h4>Kompas: <?=$kompas['kompas']?></h4>
                <h4>Statistika:
                    <?=$kompas['statistika'] == 0 ? 'OFF' : 'ON';?>
                </h4>
            </div><br><br>

            <h2>IGRAČI:</h2>
            <ul class="list-group">
                <?php
                $sql = "SELECT * FROM igraci";
                $igraci = $c->query($sql);

                while($i = $igraci->fetch_assoc()) {
                    echo '<li class="list-group-item">'.$i['nickname'].' #'.$i['redni_br'].'<a href="brisi.php?koga=igrac&id='.$i["id"].'" type="button" class="btn btn-danger btn-sm float-right">Obriši</a></li>';
                }
                ?>
            </ul><br><br>

            <h2>PAROVI:</h2>
            <ul class="list-group">
                <?php
                $sql = "SELECT * FROM parovi";

                $parovi = $c->query($sql);

                while($i = $parovi->fetch_assoc()) {
                    echo '<li class="list-group-item">'.$i['nickname'].' #'.$i['redni_br'].'<a href="brisi.php?koga=par&id='.$i["id"].'" type="button" class="btn btn-danger btn-sm float-right">Obriši</a></li>';
                }
                ?>
            </ul>
        </div><br>
        <script src="https://code.jquery.com/jquery-3.4.1.slim.min.js" integrity="sha384-J6qa4849blE2+poT4WnyKhv5vZF5SrPo0iEjwBvKU7imGFAV0wwj1yYfoRSJoZ+n" crossorigin="anonymous"></script>
        <script src="https://cdn.jsdelivr.net/npm/popper.js@1.16.0/dist/umd/popper.min.js" integrity="sha384-Q6E9RHvbIyZFJoft+2mJbHaEWldlvI9IOYy5n3zV9zzTtmI3UksdQRVvoxMfooAo" crossorigin="anonymous"></script>
    </body>
</html>