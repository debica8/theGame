<!DOCTYPE html>
<html>
    <head>
        <meta charset="UTF-8">
        <title>THE game</title>
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
        <link href="https://getbootstrap.com/docs/5.2/assets/css/docs.css" rel="stylesheet">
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
        
        echo '<br>';
        
        //UZMI UKUPNI BROJ PITANJA
        $sql = "SELECT id FROM pitanja";
        $ukupno = $c->query($sql)->num_rows;
        
        
        //POŠALJI IGRAČA NA END PAGE AKO NEMA VIŠE PITANJA
        $rbr = $_GET['rbr'];
        if($rbr > $ukupno){
            header("Location: kraj.php");
        }
        
        //POSPREMI CIJELI KOMPAS U VARIJABLU KOMPAS
        $sql = "SELECT * FROM kompas";
        $cijeli_kompas = $c->query($sql)->fetch_assoc();
        
        //POŠALJI IGRAČA NA DOBRO PITANJE AKO JE NA KRIVOM PITANJU
        $kompas = $cijeli_kompas['kompas'];
        
        if($rbr != $kompas){
            header("Location: the_game.php?rbr=".$kompas);
        }
        
        //ZAPOČNI TIMER
        $vrijeme_pocetka = date("h:i:sa");
        
        //STAVI TRENUTNO PITANJE I VRIJEME U COOKIE AKO JOŠ NIJE BILO POSTAVLJENO ZA TRENUTNO PITANJE
        if(isset($_COOKIE['trenutno_pitanje']) && $_COOKIE['trenutno_pitanje'] != $rbr){
            setcookie('trenutno_pitanje', $rbr, time() + 30000, "/");
            setcookie('vrijeme_pocetka', $vrijeme_pocetka, time() + 30000, "/");

            header("Refresh:0");
        }

        $sql = "SELECT pitanje, tip_pitanja, ime_slike FROM pitanja WHERE redni_br=".$rbr;

        $p = $c->query($sql)->fetch_assoc();
        
        ?>
        
        <div class="container">

            <?php
            
            //GAME PAGE ZA NORMALNA I SLIKA PITANJA
            if($p['tip_pitanja'] == 'normalno' || $p['tip_pitanja'] == 'slika'){
                
                //AKO JE PITANJE SLIKA, POKAŽI SLIKU
                if($p['tip_pitanja'] == 'slika'){
                    echo '<img src="photos/'.$p['ime_slike'].'" width = "100%">';
                }

                //UZIMANJE SVIH IGRAČA
                $sql = "SELECT * FROM igraci";
                $opcije = $c->query($sql);
                $broj_igraca = $opcije->num_rows;

                echo '<form method="POST" action="iduce.php?rbr='.$rbr.'">';

                    include_once 'forma_za_glasanje.php';

                echo '</form>';
                
            }

            //GAME PAGE ZA PAR PITANJA
            elseif($p['tip_pitanja'] == 'par'){
                
                //PROVJERA KOLIKO IMA IGRAČA
                $sql = "SELECT id FROM igraci";
                $broj_igraca = $c->query($sql)->num_rows;

                //DOHVATI ONOLIKO PAROVA KOLIKO JE IGRAČA
                $sql = "SELECT * FROM parovi ORDER BY redni_br LIMIT ".$broj_igraca;
                $opcije = $c->query($sql);

                echo '<form method="POST" action="iduce.php?rbr='.$rbr.'">';

                    include_once 'forma_za_glasanje.php';

                echo '</form>';
                
            }

            //GAME PAGE ZA POJEDINAC PITANJA

            elseif($p['tip_pitanja'] == 'pojedinac'){
                
                //UZIMANJE POJEDINCA
                $sql = "SELECT id, nickname FROM igraci ORDER BY redni_br LIMIT 1";

                $pitanje_nickname = $c->query($sql)->fetch_assoc()['nickname'];
                $pitanje_nickname_id = $c->query($sql)->fetch_assoc()['id'];

                //ZAMIJENI PLACEHOLDER S IMENOM POJEDINCA
                $p['pitanje'] = str_replace('_', $pitanje_nickname, $p['pitanje']);

                //QUERY ZA UZIMANJE SVIH IGRAČA OSIM POJEDINCA
                $sql = "SELECT * FROM igraci WHERE id != ".$pitanje_nickname_id;
                $opcije = $c->query($sql);
                $broj_igraca = $opcije->num_rows + 1;

                echo '<form method="POST" action="iduce.php?rbr='.$rbr.'&id='.$pitanje_nickname_id.'">';

                    include_once 'forma_za_glasanje.php';

                echo '</form>';
                
            }

            ?>

        </div>
        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.bundle.min.js"></script>
    </body>
</html>
