<!DOCTYPE html>
<html>
    <head>
        <meta charset="UTF-8">
        <title>THE game</title>
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
        <link rel="stylesheet" href="css/the_css.css">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
    </head>
    <body>
        <?php
        include_once 'dbconnection.php';
        include_once 'funkcije.php';
        
        if(isset($_COOKIE['id'])){
            include 'traka_imena.php';
        }
        
        echo '';
        
        //DODAVANJE IGRAČA U IGRU
        if($_POST){
            if($_POST['role']){
                dodajIgraca($_POST['nick'], $_POST['boja'], $c, $_POST['role']);
            }
            else{
                dodajIgraca($_POST['nick'], $_POST['boja'], $c);
            }
            
        }
        
        //UKLANJANJE IGRAČA, PAROVA, KAZNI/NAGRADA I COOKIESA
        if(isset($_GET['id'])){ ukloniIgraca($_GET['id'], $c); }
        
        //GENERIRANJE RANDOM BOJE ZA COLOR PICKER
        $random_boja = '#'.substr(str_shuffle('ABCDEF0123456789'), 0, 6);
        
        ?>
        
        <!-- HOME PAGE ZA DODAVANJE U IGRU -->
        <div class="container">
            
            <?php if(!isset($_COOKIE['id'])){ ?>
            
                <h3>Dodaj se u igru...</h3>
                <form method="POST" action="index_za_igrace.php" id="formDodavanjeIgraca">
                    <div class="form-group">
                      <label class="indexLabel" for="nick">Nadimak:</label>
                      <input type="text" class="form-control" name="nick" required>
                    </div>
                    <div class="form-group">
                      <label class="indexLabel" for="boja">Boja:</label>
                      <input type="color" class="form-control" name="boja" value="<?=$random_boja?>">
                      <br>
                    </div>
                    <p class="text-center"><button type="submit" class="btn btn-primary">Unesi</button></p>
                </form>
            <?php
         
            }
            
            if(isset($_COOKIE['id'])){
                
            ?>
            
            <!-- HOME PAGE NAKON DODAVANJA U IGRU -->
            <h3>Ukloni se iz igre...</h3>
            <div id="ukloniDiv">
            <a href="index_za_igrace.php?id=<?=$_COOKIE['id']?>" type="button" class="btn btn-danger">Ukloni me</a>
            </div>
            
            <?php
            $sql = "SELECT kompas FROM kompas";
            $kompas = $c->query($sql)->fetch_assoc()['kompas'];

            if($kompas == 1){
                echo '<h3>...ili počni igru!</h3>';
            }
            else{
                echo '<h3>...ili nastavi igru!</h3>';
            }
            
            echo '<div id="igrajDiv">';

            if($kompas == 1){
                    echo '<a type="button" class="btn btn-success" href="the_game.php?rbr=1">Igraj!</a><br><br>';
                }
                else{
                    echo '<a type="button" class="btn btn-success" href="the_game.php?rbr='.$kompas.'">Nastavi!</a><br><br>';
                }


                echo '<ul class="list-group">';

                    $sql = "SELECT * FROM igraci";
                    $igraci = $c->query($sql);

                    while($i = $igraci->fetch_assoc()) {
                        
                        $bijelaIliCrna = odrediBoju((int)hexdec(substr($i["color"], 1, 2)),
                                (int)hexdec(substr($i["color"], 3, 2)),
                                (int)hexdec(substr($i["color"], 5, 2)));

                        echo '<li class="list-group-item"'
                                . 'style='
                                . '"background-color: '.$i["color"].';'
                                . 'color: '.$bijelaIliCrna.';"'
                            . '>';
                                
                        echo '<div>'.$i['nickname'].'</div>';

                    }
                
                echo '</ul></div>';
                }
                ?>
        </div>
        <script src="https://code.jquery.com/jquery-3.4.1.slim.min.js" integrity="sha384-J6qa4849blE2+poT4WnyKhv5vZF5SrPo0iEjwBvKU7imGFAV0wwj1yYfoRSJoZ+n" crossorigin="anonymous"></script>
        <script src="https://cdn.jsdelivr.net/npm/popper.js@1.16.0/dist/umd/popper.min.js" integrity="sha384-Q6E9RHvbIyZFJoft+2mJbHaEWldlvI9IOYy5n3zV9zzTtmI3UksdQRVvoxMfooAo" crossorigin="anonymous"></script>
        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
    </body>
</html>