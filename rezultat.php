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
        
        //UZMI REDNI BROJ PITANJA
        $rbr = $_GET['rbr'];
        
        //UZMI IGRAČE KOJI NISU GLASALI
        $sql = "SELECT id, nickname FROM igraci WHERE id NOT IN ( SELECT id_igraca_koji_je_glasao FROM rezultati WHERE id_pitanja = ".$rbr." )";
        $nisu_glasali = $c->query($sql);
        
        //UZMI SVE IGRAČE
        $sql = "SELECT * FROM igraci";
        $igraci = $c->query($sql);
        $broj_igraca = $igraci->num_rows;
        
        //UZMI REZULTATE ZA TRENUTNO PITANJE
        $sql = "SELECT * FROM rezultati WHERE id_pitanja =".$rbr;
        $rezultati = $c->query($sql);
        
        //KOLIKO JE GLASOVA DOBIO ODGOVOR NITKO
        $sql = "SELECT * FROM rezultati WHERE id_igraca_koji_je_primio_glas = 0 AND id_pitanja = ".$rbr;
        $nule = $c->query($sql)->num_rows;
        
        //UZMI TRENUTNO PITANJE
        $sql = "SELECT pitanje, tip_pitanja, ime_slike FROM pitanja WHERE redni_br=".$rbr;
        $cijelo_pitanje = $c->query($sql)->fetch_assoc();
        
        $tip_pitanja = $cijelo_pitanje['tip_pitanja'];
        $ime_slike = $cijelo_pitanje['ime_slike'];
        $pitanje = $cijelo_pitanje['pitanje'];
        
        //AKO NEMA IGRAČA KOJI NISU GLASALI, ISPIŠI REZULTAT
        if(!$nisu_glasali->num_rows){
        
            //ZVUK DA SU REZULTATI GOTOVI
            echo '<script src=scripts/zvuk.js></script>';
            
            //AKO JE TIP PITANJA POJEDINAC, DOHVATI POJEDINCA I UBACI GA U PITANJE, INAČE OSTAJE NORMALNO PITANJE
            if($tip_pitanja == 'pojedinac'){
                $sql = "SELECT nickname FROM igraci WHERE id=".$_GET['id'];
                $pitanje = str_replace('_', $c->query($sql)->fetch_assoc()['nickname'], $pitanje);
            }
            
            ?>
            
            <!-- ISPIŠI TRENUTNO PITANJE -->
            <div class="container">
                
                <div id="pitanjeRezultat"><?=$pitanje?></div>

                <?php

                //AKO JE PITANJE SLIKA, POKAŽI UMANJENU VERZIJU SLIKE
                if($tip_pitanja == 'slika'){
                    echo '<img src="photos/'.$ime_slike.'" width = "25%"><br><br>';
                }

                //POSEBNA PORUKA ZA SLUČAJ DA SU SVI IGRAČI GLASALI ZA NIKOGA
                if($nule == $broj_igraca){
                    echo '<div class="alert alert-warning" role="alert">Nitko ne pije. Ali pošto to nije zabavno, svi piju!! >:D</div>';
                }
                
                if($tip_pitanja == 'normalno' ||  $tip_pitanja == 'slika' || $tip_pitanja == 'pojedinac'){
                    
                    //POKAŽI REZULTATE ZA NORMALNO, POJEDINAC I SLIKA PITANJE
                    ispisiRezultat($igraci, $rezultati);
                    
                }
                else if($tip_pitanja == 'par'){

                    //POKAŽI REZULTATE ZA PAR PITANJE
                    $sql = "SELECT * FROM parovi";
                    $parovi = $c->query($sql);

                    ispisiRezultat($parovi, $rezultati);

                }

                //POSTAVI KOMPAS NA IDUĆE PITANJE
                $rbr++;
                $sql = "UPDATE kompas SET kompas = ".$rbr;
                $c->query($sql);

                //PROVJERI KOJEG JE TIPA IDUĆE PITANJE
                $sql = "SELECT tip_pitanja FROM pitanja WHERE redni_br=".$rbr;
                $tip_iduceg_pitanja = $c->query($sql)->fetch_assoc()['tip_pitanja'];

                //AKO JE IDUĆE PITANJE PAR, POMIJEŠAJ PAROVE
                if($tip_iduceg_pitanja == 'par' && $_COOKIE['role'] == 'Admin'){
                    pomijesaj('parovi', $c);
                }
                //AKO JE IDUĆE PITANJE POJEDINAC, POMIJEŠAJ IGRAČE
                else if($tip_iduceg_pitanja == 'pojedinac' && $_COOKIE['role'] == 'Admin'){
                    pomijesaj('igraci', $c);
                }

                ?>

                <!-- GUMB IDUĆE PITANJE KOJI SE POJAVLJUJE NAKON 1.6s -->
                <a id="delayedButton" type="button" href="the_game.php?rbr=<?=$rbr?>" class="btn btn-info float-right">
                    Iduće pitanje
                </a>
                
            </div>
        
            <script src="scripts/odgodiGumb.js"></script>
            
            <?php
            
        }
        //WAIT PAGE DOK NE GLASAJU SVI IGRAČI
        else {
            
            ?>
            <div class="container text-center mt-5">
                <div class="alert alert-info">Čekaj odgovore ostalih igrača...</div>
                <div id="nisuGlasali">
                    <h6>Nisu glasali:</h6>
                    <div id="notVoted"></div>
                </div>
            </div>

            <!-- SKRIPTA ZA ČEKANJE DA SVI GLASAJU -->
            <script>
                const rbr = <?= $rbr ?>;
                <?php if ($tip_pitanja == 'pojedinac'){ ?>
                    const lokacija = 1;
                    const id = <?=$_GET['id']?>;
                <?php }else{ ?>
                    const lokacija = 0;
                <?php } ?>
            </script>
            <script src='scripts/cekanjeDaSviGlasaju.js'></script>  
            
        <?php } ?>
        
        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.bundle.min.js"></script>
    </body>
</html>