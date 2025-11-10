<!DOCTYPE html>
<html>
    <head>
        <meta charset="UTF-8">
        <title>THE stats</title>
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
        <link href="https://getbootstrap.com/docs/5.2/assets/css/docs.css" rel="stylesheet">
        <link rel="stylesheet" href="css/the_css.css">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
    </head>
    <body>
        <?php
        include_once 'dbconnection.php';
        
        $baza = 'pitanja';
        ?>

        <div id="nagrade" class="carousel slide page-content">

            <div class="carousel-indicators">
              <button type="button" data-bs-target="#nagrade" data-bs-slide-to="0" aria-label="Slide 1" class="active" aria-current="true"></button>
              <button type="button" data-bs-target="#nagrade" data-bs-slide-to="1" aria-label="Slide 2"></button>
              <button type="button" data-bs-target="#nagrade" data-bs-slide-to="2" aria-label="Slide 3"></button>
              <button type="button" data-bs-target="#nagrade" data-bs-slide-to="3" aria-label="Slide 4"></button>
              <button type="button" data-bs-target="#nagrade" data-bs-slide-to="4" aria-label="Slide 5"></button>
              <button type="button" data-bs-target="#nagrade" data-bs-slide-to="5" aria-label="Slide 6"></button>
              <button type="button" data-bs-target="#nagrade" data-bs-slide-to="6" aria-label="Slide 7"></button>
              <button type="button" data-bs-target="#nagrade" data-bs-slide-to="7" aria-label="Slide 8"></button>
              <button type="button" data-bs-target="#nagrade" data-bs-slide-to="8" aria-label="Slide 9"></button>
              <button type="button" data-bs-target="#nagrade" data-bs-slide-to="9" aria-label="Slide 10"></button>
              <button type="button" data-bs-target="#nagrade" data-bs-slide-to="10" aria-label="Slide 11"></button>
              <button type="button" data-bs-target="#nagrade" data-bs-slide-to="11" aria-label="Slide 12"></button>
              <button type="button" data-bs-target="#nagrade" data-bs-slide-to="12" aria-label="Slide 13"></button>
              <button type="button" data-bs-target="#nagrade" data-bs-slide-to="13" aria-label="Slide 14"></button>
              <button type="button" data-bs-target="#nagrade" data-bs-slide-to="14" aria-label="Slide 15"></button>
              <button type="button" data-bs-target="#nagrade" data-bs-slide-to="15" aria-label="Slide 16"></button>
              <button type="button" data-bs-target="#nagrade" data-bs-slide-to="16" aria-label="Slide 17"></button>
              <button type="button" data-bs-target="#nagrade" data-bs-slide-to="17" aria-label="Slide 18"></button>
              <button type="button" data-bs-target="#nagrade" data-bs-slide-to="18" aria-label="Slide 19"></button>
              <button type="button" data-bs-target="#nagrade" data-bs-slide-to="19" aria-label="Slide 20"></button>
            </div>

            <div class="carousel-inner">
            
              <?php
                //IGRAČ S NAJVIŠE GLASOVA
                $sql =
                        "SELECT r.id_igraca_koji_je_primio_glas, i.nickname, count(r.id) as 'broj_glasova'
                        FROM `rezultati` AS r
                        JOIN `igraci` AS i ON r.id_igraca_koji_je_primio_glas = i.id
                        JOIN `$baza` AS p ON r.id_pitanja = p.redni_br
                        WHERE p.tip_pitanja != 'par'
                        AND r.id_igraca_koji_je_primio_glas != 0
                        GROUP BY r.id_igraca_koji_je_primio_glas
                        ORDER BY count(r.id) DESC
                        LIMIT 1";

                $rezultat = $c->query($sql)->fetch_assoc();
              ?>

              <div class="carousel-item active">
                <img src="awards/TheMeanGirl.png" class="d-block w-100">
                <div class="carousel-caption d-md-block">
                  <h1><?=$rezultat['nickname']?></h1>
                  <p>dobiva nagradu</p>
                  <h5>The Mean Girl</h5>
                  <p><small>Igrač/ica sa sveukupno najviše glasova. (<?=$rezultat['broj_glasova']?>)</small></p>
                  <a type="button" class="btn btn-outline-light d-block w-100" href="index_za_igrace.php">Natrag</a>
                  <br>
                </div>
              </div>

              <?php
                //IGRAČ S NAJMANJE GLASOVA
                $sql =
                        "SELECT r.id_igraca_koji_je_primio_glas, i.nickname, count(r.id) as 'broj_glasova'
                        FROM `rezultati` AS r
                        JOIN `igraci` AS i ON r.id_igraca_koji_je_primio_glas = i.id
                        JOIN `$baza` AS p ON r.id_pitanja = p.redni_br
                        WHERE p.tip_pitanja != 'par'
                        AND r.id_igraca_koji_je_primio_glas != 0
                        GROUP BY r.id_igraca_koji_je_primio_glas
                        ORDER BY count(r.id)
                        LIMIT 1";

                $rezultat = $c->query($sql)->fetch_assoc();
              ?>

              <div class="carousel-item">
                <img src="awards/HelloDarknessMyOldFriend.png" class="d-block w-100">
                <div class="carousel-caption d-md-block">
                  <h1><?=$rezultat['nickname']?></h1>
                  <p>dobiva nagradu</p>
                  <h5>Hello Darkness, My Old Friend...</h5>
                  <p><small>Igrač/ica sa sveukupno najmanje glasova. (<?=$rezultat['broj_glasova']?>)</small></p>
                  <a type="button" class="btn btn-outline-light d-block w-100" href="index_za_igrace.php">Natrag</a>
                  <br>
                </div>
              </div>
                
              <?php
                //PAR S NAJVIŠE GLASOVA
                $sql =
                        "SELECT r.id_igraca_koji_je_primio_glas, i.nickname, count(r.id) as 'broj_glasova'
                        FROM `rezultati` AS r
                        JOIN `parovi` AS i ON r.id_igraca_koji_je_primio_glas = i.id
                        JOIN `$baza` AS p ON r.id_pitanja = p.redni_br
                        WHERE p.tip_pitanja = 'par'
                        AND r.id_igraca_koji_je_primio_glas != 0
                        GROUP BY r.id_igraca_koji_je_primio_glas
                        ORDER BY count(r.id) DESC
                        LIMIT 1";

                $rezultat = $c->query($sql)->fetch_assoc();
              ?>

              <div class="carousel-item">
                <img src="awards/ThePerfectCouple.png" class="d-block w-100">
                <div class="carousel-caption d-md-block">
                  <h1><?=$rezultat['nickname']?></h1>
                  <p>dobivaju nagradu</p>
                  <h5>The Perfect Couple</h5>
                  <p><small>Par sa sveukupno najviše glasova. (<?=$rezultat['broj_glasova']?>)</small></p>
                  <a type="button" class="btn btn-outline-light d-block w-100" href="index_za_igrace.php">Natrag</a>
                  <br>
                </div>
              </div>
                
              <?php
                //IGRAČ KOJI JE NAJVIŠE PUTA GLASAO ZA SEBE
                $sql =
                        "SELECT r.id_igraca_koji_je_primio_glas, i.nickname, count(r.id) as 'broj_glasova'
                        FROM `rezultati` AS r
                        JOIN `igraci` AS i ON r.id_igraca_koji_je_primio_glas = i.id
                        JOIN `$baza` AS p ON r.id_pitanja = p.redni_br
                        WHERE p.tip_pitanja != 'par'
                        AND r.id_igraca_koji_je_primio_glas = r.id_igraca_koji_je_glasao
                        GROUP BY r.id_igraca_koji_je_primio_glas
                        ORDER BY count(r.id) DESC
                        LIMIT 1";

                $rezultat = $c->query($sql)->fetch_assoc();
              ?>

              <div class="carousel-item">
                <img src="awards/TheNarcissist.png" class="d-block w-100">
                <div class="carousel-caption d-md-block"">
                  <h1><?=$rezultat['nickname']?></h1>
                  <p>dobiva nagradu</p>
                  <h5>The Narcissist</h5>
                  <p><small>Igrač/ica koji/a je najviše puta glasao/la za samog/u sebe. (<?=$rezultat['broj_glasova']?>)</small></p>
                  <a type="button" class="btn btn-outline-light d-block w-100" href="index_za_igrace.php">Natrag</a>
                  <br>
                </div>
              </div>
                
              <?php
                //IGRAČ S NAJVIŠE SLIKA GLASOVA
                $sql =
                        "SELECT r.id_igraca_koji_je_primio_glas, i.nickname, count(r.id) as 'broj_glasova'
                        FROM `rezultati` AS r
                        JOIN `igraci` AS i ON r.id_igraca_koji_je_primio_glas = i.id
                        JOIN `$baza` AS p ON r.id_pitanja = p.redni_br
                        WHERE p.tip_pitanja = 'slika'
                        AND r.id_igraca_koji_je_primio_glas != 0
                        GROUP BY r.id_igraca_koji_je_primio_glas
                        ORDER BY count(r.id) DESC
                        LIMIT 1";

                $rezultat = $c->query($sql)->fetch_assoc();
              ?>

              <div class="carousel-item">
                <img src="awards/SpittingImage.png" class="d-block w-100">
                <div class="carousel-caption d-md-block"">
                  <h1><?=$rezultat['nickname']?></h1>
                  <p>dobiva nagradu</p>
                  <h5>Spitting Image</h5>
                  <p><small>Igrač/ica koji/a je dobila najviše glasova na slikama. (<?=$rezultat['broj_glasova']?>)</small></p>
                  <a type="button" class="btn btn-outline-light d-block w-100" href="index_za_igrace.php">Natrag</a>
                  <br>
                </div>
              </div>
                
              <?php
                //IGRAČ S NAJVIŠE GLASANJA ZA NIKOGA
                $sql =
                        "SELECT r.id_igraca_koji_je_glasao, i.nickname, count(r.id) as 'broj_glasova'
                        FROM `rezultati` AS r
                        JOIN `igraci` AS i ON r.id_igraca_koji_je_glasao = i.id
                        WHERE r.id_igraca_koji_je_primio_glas = 0
                        GROUP BY r.id_igraca_koji_je_glasao
                        ORDER BY count(r.id) DESC
                        LIMIT 1";

                $rezultat = $c->query($sql)->fetch_assoc();
              ?>

              <div class="carousel-item">
                <img src="awards/Libra.png" class="d-block w-100">
                <div class="carousel-caption d-md-block"">
                  <h1><?php echo $rezultat['nickname'] ?></h1>
                  <p>dobiva nagradu</p>
                  <h5>Yeah, I'm a Libra, How Did You Know?</h5>
                  <p><small>Igrač/ica koji/a je najviše puta glasao/la za nikoga. (<?=$rezultat['broj_glasova']?>)</small></p>
                  <a type="button" class="btn btn-outline-light d-block w-100" href="index_za_igrace.php">Natrag</a>
                  <br>
                </div>
              </div>
                
              <?php
                //IGRAČ KOJI JE VIŠE PUTA GLASAO ZA NEKOG IGRAČA NEGO ITKO ZA IKOG DRUGOG
                $sql =
                        "SELECT x.id_igraca_koji_je_glasao, x.nickname, x.id_igraca_koji_je_primio_glas, y.nickname as nickname2, x.broj_glasova FROM
                        (
                            SELECT r.id_igraca_koji_je_glasao, i.nickname, r.id_igraca_koji_je_primio_glas, count(r.id) as 'broj_glasova'
                            FROM `rezultati` AS r
                            JOIN `igraci` AS i ON r.id_igraca_koji_je_glasao = i.id
                            JOIN `$baza` as p ON r.id_pitanja = p.redni_br
                            WHERE p.tip_pitanja != 'par'
                            AND r.id_igraca_koji_je_primio_glas != 0
                            AND r.id_igraca_koji_je_primio_glas != r.id_igraca_koji_je_glasao
                            GROUP BY r.id_igraca_koji_je_glasao, r.id_igraca_koji_je_primio_glas
                            ORDER BY count(r.id) DESC
                            ) as x
                        LEFT JOIN `igraci` as y ON x.id_igraca_koji_je_primio_glas = y.id
                        LIMIT 1";

                $rezultat = $c->query($sql)->fetch_assoc();
              ?>

              <div class="carousel-item">
                <img src="awards/Number1Fan.png" class="d-block w-100">
                <div class="carousel-caption d-md-block"">
                  <h1><?=$rezultat['nickname']?></h1>
                  <p>dobiva nagradu</p>
                  <h5>#1 Fan</h5>
                  <p><small>za glasanje za <b><?=$rezultat['nickname2']?></b> više puta nego itko za ikojeg/u
                          drugog/u igrača/icu. (<?=$rezultat['broj_glasova']?>)</small></p>
                  <a type="button" class="btn btn-outline-light d-block w-100" href="index_za_igrace.php">Natrag</a>
                  <br>
                </div>
              </div>
                
              <?php
                //IGRAČ ČIJA JE BOJA ISTA KAO POZADINA IGRE
                $sql =
                        "SELECT nickname, color
                        FROM `igraci`
                        WHERE color = '#ccccff'
                        LIMIT 1";

                $rezultat = $c->query($sql)->fetch_assoc();
              ?>

              <div class="carousel-item">
                <?php
                if(isset($rezultat['color']) && $rezultat['color'] == '#ccccff'){
                ?>
                <img src="awards/1In16777216.png" class="d-block w-100">
                <div class="carousel-caption d-md-block"">
                  <h1><?=$rezultat['nickname']?></h1>
                  <p>dobiva nagradu</p>
                  <h5>1 In A 16,777,216</h5>
                  <p><small>Igrač/ica koji/a je izabrao/la boju imena identičnu onoj pozadini igre.</small></p>
                  <a type="button" class="btn btn-outline-light d-block w-100" href="index_za_igrace.php">Natrag</a>
                  <br>
                </div>
                <?php }else{ ?>
                <img src="awards/1In16777216_secret.png" class="d-block w-100">
                <div class="carousel-caption d-md-block"">
                  <h1>?????</h1>
                  <p>dobiva nagradu</p>
                  <h5>1 In A 16,777,216</h5>
                  <p><small>???????????????????????????????????</small></p>
                  <a type="button" class="btn btn-outline-light d-block w-100" href="index_za_igrace.php">Natrag</a>
                  <br>
                </div>
                <?php } ?>
              </div>
                
              <?php
                //IGRAČ KOJI JE U PROSJEKU NAJSPORIJE ODGOVARAO NA PITANJA
                $sql =
                        "SELECT r.id_igraca_koji_je_glasao, i.nickname, avg(r.proteklo_vrijeme) as 'average'
                        FROM `rezultati` AS r
                        JOIN `igraci` AS i ON r.id_igraca_koji_je_glasao = i.id
                        GROUP BY r.id_igraca_koji_je_glasao
                        ORDER BY avg(r.proteklo_vrijeme) DESC
                        LIMIT 1";

                $rezultat = $c->query($sql)->fetch_assoc();
              ?>

              <div class="carousel-item">
                <img src="awards/TheTaleOfTheTortoise.png" class="d-block w-100">
                <div class="carousel-caption d-md-block"">
                  <h1><?=$rezultat['nickname']?></h1>
                  <p>dobiva nagradu</p>
                  <h5>The Tale Of The Tortoise...</h5>
                  <p><small>Igrač/ica koji/a je u prosjeku najsporije odgovarao/la na pitanja. (<?=(int)$rezultat['average']?>s)</small></p>
                  <a type="button" class="btn btn-outline-light d-block w-100" href="index_za_igrace.php">Natrag</a>
                  <br>
                </div>
              </div>
                
              <?php
                //IGRAČ KOJI U PROSJEKU NAJBRŽE ODGOVARAO NA PITANJA
                $sql =
                        "SELECT r.id_igraca_koji_je_glasao, i.nickname, avg(r.proteklo_vrijeme) as 'average'
                        FROM `rezultati` AS r
                        JOIN `igraci` AS i ON r.id_igraca_koji_je_glasao = i.id
                        GROUP BY r.id_igraca_koji_je_glasao
                        ORDER BY avg(r.proteklo_vrijeme)
                        LIMIT 1";

                $rezultat = $c->query($sql)->fetch_assoc();
              ?>

              <div class="carousel-item">
                <img src="awards/AndTheHare.png" class="d-block w-100">
                <div class="carousel-caption d-md-block"">
                  <h1><?=$rezultat['nickname']?></h1>
                  <p>dobiva nagradu</p>
                  <h5>...And The Hare</h5>
                  <p><small>Igrač/ica koji/a je u prosjeku najbrže odgovarao/la na pitanja. (<?=(int)$rezultat['average']?>s)</small></p>
                  <a type="button" class="btn btn-outline-light d-block w-100" href="index_za_igrace.php">Natrag</a>
                  <br>
                </div>
              </div>
                
              <?php
                //IGRAČ KOJI JE NAJBRŽE ODGOVORIO NA PITANJE
                $sql =
                        "SELECT r.id_igraca_koji_je_glasao, i.nickname, r.id_pitanja, p.pitanje, r.min FROM
                        (
                            SELECT id_igraca_koji_je_glasao, id_pitanja, min(proteklo_vrijeme) as 'min'
                            FROM `rezultati`
                            GROUP BY id_igraca_koji_je_glasao, id_pitanja
                            ORDER BY min(proteklo_vrijeme)
                            LIMIT 1
                        ) as r
                        JOIN `igraci` as i ON r.id_igraca_koji_je_glasao = i.id
                        JOIN `$baza` as p ON r.id_pitanja = p.redni_br";

                $rezultat = $c->query($sql)->fetch_assoc();
              ?>

              <div class="carousel-item">
                <img src="awards/Kachow.png" class="d-block w-100">
                <div class="carousel-caption d-md-block"">
                  <h1><?=$rezultat['nickname']?></h1>
                  <p>dobiva nagradu</p>
                  <h5>Ka-Chow!</h5>
                  <p><small>Najbrži odgovor u cijeloj igri (<?=(int)$rezultat['min']?>s) i to na 
                      pitanje: <?=$rezultat['pitanje']?></small></p>
                  <a type="button" class="btn btn-outline-light d-block w-100" href="index_za_igrace.php">Natrag</a>
                  <br>
                </div>
              </div>
                
              <?php
                //IGRAČ KOJI JE NAJSPORIJE ODGOVORIO NA PITANJE
                $sql =
                        "SELECT r.id_igraca_koji_je_glasao, i.nickname, r.id_pitanja, p.pitanje, r.min FROM
                        (
                            SELECT id_igraca_koji_je_glasao, id_pitanja, min(proteklo_vrijeme) as 'min'
                            FROM `rezultati`
                            GROUP BY id_igraca_koji_je_glasao, id_pitanja
                            ORDER BY min(proteklo_vrijeme) DESC
                            LIMIT 1
                        ) as r
                        JOIN `igraci` as i ON r.id_igraca_koji_je_glasao = i.id
                        JOIN `$baza` as p ON r.id_pitanja = p.redni_br";

                $rezultat = $c->query($sql)->fetch_assoc();
              ?>

              <div class="carousel-item">
                <img src="awards/InternetExplorer.png" class="d-block w-100">
                <div class="carousel-caption d-md-block"">
                  <h1><?=$rezultat['nickname']?></h1>
                  <p>dobiva nagradu</p>
                  <h5>Did You Use Internet Explorer For This One?</h5>
                  <p><small>Najsporiji odgovor u cijeloj igri (<?php echo (int) $rezultat['min'] ?>s) i to na 
                      pitanje: <?=$rezultat['pitanje']?></small></p>
                  <a type="button" class="btn btn-outline-light d-block w-100" href="index_za_igrace.php">Natrag</a>
                  <br>
                </div>
              </div>
                
              <?php
                //PITANJE NA KOJE JE NAJBRŽE ODGOVORENO
                $sql =
                        "SELECT r.id_pitanja, p.pitanje, sum(proteklo_vrijeme) as 'sum'
                        FROM `rezultati` as r
                        JOIN `$baza` as p ON r.id_pitanja = p.redni_br
                        GROUP BY id_pitanja
                        ORDER BY sum(proteklo_vrijeme)
                        LIMIT 1";

                $rezultat = $c->query($sql)->fetch_assoc();
              ?>

              <div class="carousel-item">
                <img src="awards/ThankYouNext.png" class="d-block w-100">
                <div class="carousel-caption d-md-block"">
                  <h1>"<?=$rezultat['pitanje']?>"</h1>
                  <p>dobiva nagradu</p>
                  <h5>Thank You, Next</h5>
                  <p><small>Pitanje na koje je najbrže odgovoreno.</small></p>
                  <a type="button" class="btn btn-outline-light d-block w-100" href="index_za_igrace.php">Natrag</a>
                  <br>
                </div>
              </div>
                
              <?php
                //PITANJE NA KOJE JE NAJSPORIJE ODGOVORENO
                $sql =
                        "SELECT r.id_pitanja, p.pitanje, sum(proteklo_vrijeme) as 'sum'
                        FROM `rezultati` as r
                        JOIN `$baza` as p ON r.id_pitanja = p.redni_br
                        GROUP BY id_pitanja
                        ORDER BY sum(proteklo_vrijeme) DESC
                        LIMIT 1";

                $rezultat = $c->query($sql)->fetch_assoc();
              ?>

              <div class="carousel-item">
                <img src="awards/WhatIsThisATest.png" class="d-block w-100">
                <div class="carousel-caption d-md-block"">
                  <h1>"<?=$rezultat['pitanje']?>"</h1>
                  <p>dobiva nagradu</p>
                  <h5>What Is This, A Test??</h5>
                  <p><small>Pitanje na koje je najsporije odgovoreno.</small></p>
                  <a type="button" class="btn btn-outline-light d-block w-100" href="index_za_igrace.php">Natrag</a>
                  <br>
                </div>
              </div>
                
              <?php
                //OSOBA KOJA JE NAJVIŠE PUTA GLASALA ZA OSOBU KOJA JE DOBILA NAJMANJE GLASOVA
                $sql =
                        "WITH igrac_s_najmanje_glasova AS (
                        SELECT r.id_igraca_koji_je_primio_glas, COUNT(r.id)
                        FROM `rezultati` AS r
                        JOIN `igraci` AS i ON r.id_igraca_koji_je_primio_glas = i.id
                        JOIN `$baza` AS p ON r.id_pitanja = p.redni_br
                        WHERE p.tip_pitanja != 'par' AND r.id_igraca_koji_je_primio_glas != 0
                        GROUP BY r.id_igraca_koji_je_primio_glas, i.nickname
                        ORDER BY COUNT(r.id)
                        LIMIT 1
                        )

                        SELECT r.id_igraca_koji_je_glasao, i.nickname, COUNT(r.id_igraca_koji_je_primio_glas) AS broj_glasova
                        FROM `rezultati` AS r
                        JOIN `igraci` AS i ON r.id_igraca_koji_je_glasao = i.id
                        WHERE r.id_igraca_koji_je_primio_glas IN (
                                SELECT id_igraca_koji_je_primio_glas
                                FROM igrac_s_najmanje_glasova
                            )
                        GROUP BY r.id_igraca_koji_je_glasao, i.nickname
                        ORDER BY COUNT(r.id_igraca_koji_je_primio_glas) DESC
                        LIMIT 1";

                $rezultat = $c->query($sql)->fetch_assoc();
              ?>

              <div class="carousel-item">
                <img src="awards/PityParty.png" class="d-block w-100">
                <div class="carousel-caption d-md-block"">
                  <h1><?=$rezultat['nickname']?></h1>
                  <p>dobiva nagradu</p>
                  <h5>Pity Party</h5>
                  <p><small>Igrač/ica koji/a je najviše puta glasao/la za igrača/icu koji/a je dobio/la najmanje
                          glasova. (<?=(int)$rezultat['broj_glasova']?>)</small></p>
                  <a type="button" class="btn btn-outline-light d-block w-100" href="index_za_igrace.php">Natrag</a>
                  <br>
                </div>
              </div>
                
              <?php
                //IGRAČ KOJA JE NAJVIŠE PUTA GLASALA ZA IGRAČA KOJA JE DOBILA NAJMANJE GLASOVA
                $sql =
                        "WITH igrac_s_najvise_glasova AS (
                        SELECT r.id_igraca_koji_je_primio_glas, COUNT(r.id)
                        FROM `rezultati` AS r
                        JOIN `igraci` AS i ON r.id_igraca_koji_je_primio_glas = i.id
                        JOIN `$baza` AS p ON r.id_pitanja = p.redni_br
                        WHERE p.tip_pitanja != 'par' AND r.id_igraca_koji_je_primio_glas != 0
                        GROUP BY r.id_igraca_koji_je_primio_glas, i.nickname
                        ORDER BY COUNT(r.id) DESC
                        LIMIT 1
                        )

                        SELECT r.id_igraca_koji_je_glasao, i.nickname, COUNT(r.id_igraca_koji_je_primio_glas) AS broj_glasova
                        FROM `rezultati` AS r
                        JOIN `igraci` AS i ON r.id_igraca_koji_je_glasao = i.id
                        WHERE r.id_igraca_koji_je_primio_glas IN (
                                SELECT id_igraca_koji_je_primio_glas
                                FROM igrac_s_najvise_glasova
                            )
                        GROUP BY r.id_igraca_koji_je_glasao, i.nickname
                        ORDER BY COUNT(r.id_igraca_koji_je_primio_glas) DESC
                        LIMIT 1";

                $rezultat = $c->query($sql)->fetch_assoc();
              ?>

              <div class="carousel-item">
                <img src="awards/ParasocialRelationship.png" class="d-block w-100">
                <div class="carousel-caption d-md-block"">
                  <h1><?=$rezultat['nickname']?></h1>
                  <p>dobiva nagradu</p>
                  <h5>Parasocial Relationship</h5>
                  <p><small>Igrač/ica koji/a je najviše puta glasao/la za igrača/icu koji/a je dobio/la najviše
                          glasova. (<?=(int)$rezultat['broj_glasova']?>)</small></p>
                  <a type="button" class="btn btn-outline-light d-block w-100" href="index_za_igrace.php">Natrag</a>
                  <br>
                </div>
              </div>
                
              <?php
                //IGRAČI KOJI SU DOBILI OD SVAKOG IGRAČA BAREM JEDAN GLAS
                $sql =
                        "SELECT y.id_igraca_koji_je_primio_glas, i.nickname
                        FROM (
                            SELECT x.id_igraca_koji_je_primio_glas, COUNT(x.id_igraca_koji_je_glasao) as broj_glasova
                            FROM (
                                SELECT DISTINCT r.id_igraca_koji_je_primio_glas, r.id_igraca_koji_je_glasao
                                FROM `rezultati` as r
                                JOIN `$baza` as p ON r.id_pitanja = p.redni_br
                                WHERE tip_pitanja != 'par' AND id_igraca_koji_je_primio_glas != 0
                            ) as x
                            GROUP BY x.id_igraca_koji_je_primio_glas
                        ) as y
                        JOIN `igraci` AS i ON y.id_igraca_koji_je_primio_glas = i.id
                        WHERE y.broj_glasova = (
                        SELECT COUNT(*) FROM `igraci`
                        )";

                $rezultat = $c->query($sql);
              ?>

              <div class="carousel-item">
                <img src="awards/LinkedIn.png" class="d-block w-100">
                <div class="carousel-caption d-md-block"">
                  <h1>
                  <?php while($i = $rezultat->fetch_assoc()) {
                    echo $i['nickname'].', ';
                  } ?>
                  </h1>
                  <p>dobiva(ju) nagradu</p>
                  <h5>LinkedIn</h5>
                  <p><small>Igrač(i)/ica(e) koji/a/e je/su dobio/la(li/le) barem jedan glas od svakog igrača/ice.</small></p>
                  <a type="button" class="btn btn-outline-light d-block w-100" href="index_za_igrace.php">Natrag</a>
                  <br>
                </div>
              </div>
                
              <?php
                //IGRAČI KOJI NISU DOBILI BAREM JEDAN GLAS OD SVAKOG IGRAČA
                $sql =
                        "SELECT y.id_igraca_koji_je_primio_glas, i.nickname
                        FROM (
                            SELECT x.id_igraca_koji_je_primio_glas, COUNT(x.id_igraca_koji_je_glasao) as broj_glasova
                            FROM (
                                SELECT DISTINCT r.id_igraca_koji_je_primio_glas, r.id_igraca_koji_je_glasao
                                FROM `rezultati` as r
                                JOIN `$baza` as p ON r.id_pitanja = p.redni_br
                                WHERE tip_pitanja != 'par' AND id_igraca_koji_je_primio_glas != 0
                            ) as x
                            GROUP BY x.id_igraca_koji_je_primio_glas
                        ) as y
                        JOIN `igraci` AS i ON y.id_igraca_koji_je_primio_glas = i.id
                        WHERE y.broj_glasova != (
                        SELECT COUNT(*) FROM `igraci`
                        )";

                $rezultat = $c->query($sql);
              ?>

              <div class="carousel-item">
                <img src="awards/TheWeakestLink.png" class="d-block w-100">
                <div class="carousel-caption d-md-block"">
                  <h1>
                  <?php while($i = $rezultat->fetch_assoc()) {
                    echo $i['nickname'].', ';
                  } ?>
                  </h1>
                  <p>dobiva(ju) nagradu</p>
                  <h5>The Weakest Link(s)</h5>
                  <p><small>Igrač(i)/ica(e) koji/a/e nije/su dobio/la(li/le) barem jedan glas od svakog igrača/ice.</small></p>
                  <a type="button" class="btn btn-outline-light d-block w-100" href="index_za_igrace.php">Natrag</a>
                  <br>
                </div>
              </div>
                
              <?php
                //IGRAČ KOJI JE DOBIO GLASOVE OD NAJMANJE RAZLIČITIH IGRAČA
                $sql =
                        "SELECT x.id_igraca_koji_je_primio_glas, i.nickname, COUNT(x.id_igraca_koji_je_glasao) as broj_glasova
                        FROM (
                            SELECT DISTINCT r.id_igraca_koji_je_primio_glas, r.id_igraca_koji_je_glasao
                            FROM `rezultati` as r
                            JOIN `$baza` as p ON r.id_pitanja = p.redni_br
                            WHERE tip_pitanja != 'par' AND id_igraca_koji_je_primio_glas != 0
                        ) as x
                        JOIN `igraci` AS i ON x.id_igraca_koji_je_primio_glas = i.id
                        GROUP BY x.id_igraca_koji_je_primio_glas
                        ORDER BY COUNT(x.id_igraca_koji_je_glasao)
                        LIMIT 1";

                $rezultat = $c->query($sql)->fetch_assoc();
              ?>

              <div class="carousel-item">
                <img src="awards/Underground.png" class="d-block w-100">
                <div class="carousel-caption d-md-block"">
                  <h1><?=$rezultat['nickname']?></h1>
                  <p>dobiva nagradu</p>
                  <h5>They're Pretty Underground, You've Probably Never Heard Of Them</h5>
                  <p><small>Igrač/ica koji/a je dobio/la glasove od najmanje različitih igrača.
                      (<?=(int)$rezultat['broj_glasova']?>)</small></p>
                  <a type="button" class="btn btn-outline-light d-block w-100" href="index_za_igrace.php">Natrag</a>
                  <br>
                </div>
              </div>
                
              <?php
                //IGRAČ KOJI JE GLASAO ZA NAJMANJE RAZLIČITIH LJUDI
                $sql =
                        "SELECT x.id_igraca_koji_je_glasao, i.nickname, COUNT(x.id_igraca_koji_je_primio_glas) as broj_glasova
                        FROM (
                            SELECT DISTINCT r.id_igraca_koji_je_primio_glas, r.id_igraca_koji_je_glasao
                            FROM `rezultati` as r
                            JOIN `$baza` as p ON r.id_pitanja = p.redni_br
                            WHERE tip_pitanja != 'par' AND id_igraca_koji_je_primio_glas != 0
                        ) as x
                        JOIN `igraci` AS i ON x.id_igraca_koji_je_glasao = i.id
                        GROUP BY x.id_igraca_koji_je_glasao
                        ORDER BY COUNT(x.id_igraca_koji_je_glasao)
                        LIMIT 1";

                $rezultat = $c->query($sql)->fetch_assoc();
              ?>

              <div class="carousel-item">
                <img src="awards/Gatekeeper.png" class="d-block w-100">
                <div class="carousel-caption d-md-block"">
                  <h1><?=$rezultat['nickname']?></h1>
                  <p>dobiva nagradu</p>
                  <h5>Gatekeeper</h5>
                  <p><small>Igrač/ica koji/a je glasao/la za najmanje različitih igrača.
                      (<?=(int)$rezultat['broj_glasova']?>)</small></p>
                  <a type="button" class="btn btn-outline-light d-block w-100" href="index_za_igrace.php">Natrag</a>
                  <br>
                </div>
              </div>

            </div>

            <button class="carousel-control-prev" type="button" data-bs-target="#nagrade" data-bs-slide="prev">
              <span class="carousel-control-prev-icon" aria-hidden="true"></span>
              <span class="visually-hidden">Previous</span>
            </button>
            <button class="carousel-control-next" type="button" data-bs-target="#nagrade" data-bs-slide="next">
              <span class="carousel-control-next-icon" aria-hidden="true"></span>
              <span class="visually-hidden">Next</span>
            </button>
        </div>   
        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.bundle.min.js"></script>
    </body>
</html>