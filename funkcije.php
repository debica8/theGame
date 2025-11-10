<?php

function odrediBoju($crvena, $zelena, $plava){
    
    $rezultat = $crvena*0.299 + $zelena*0.587 + $plava*0.114;

    if ($rezultat > 210){
        return "#63615b";
    }
    else{
        return "#ffffff";
    }
    
}

function odrediBojuGumba($boja){
    
    $crvena = (int)hexdec(substr($boja, 1, 2));
    $zelena = (int)hexdec(substr($boja, 3, 2));
    $plava = (int)hexdec(substr($boja, 5, 2));
    $rezultat = $crvena*0.299 + $zelena*0.587 + $plava*0.114;
    $faktor = 0.35;

    if ($rezultat < 128) {
        //POSVIJETLI
        $novaCrvena = min(255, $crvena + (255 - $crvena) * $faktor);
        $novaZelena = min(255, $zelena + (255 - $zelena) * $faktor);
        $novaPlava  = min(255, $plava  + (255 - $plava)  * $faktor);
    } else {
        //POTAMNI
        $novaCrvena = $crvena * (1 - $faktor);
        $novaZelena = $zelena * (1 - $faktor);
        $novaPlava  = $plava  * (1 - $faktor);
    }

    return sprintf("#%02X%02X%02X", $novaCrvena, $novaZelena, $novaPlava);
    
}

function postaviParove($id, $nick, $boja, $c){
    $sql = "SELECT * FROM igraci";
    $igraci = $c->query($sql);
    $igraci_lista = $igraci->fetch_all();

    if($igraci->num_rows > 1){
        for ($i = 0; $i < $igraci->num_rows-1; $i++){
            $par_nickname = $nick." i ".$igraci_lista[$i][1];
            $par_color = substr($boja, 0, 4).substr($igraci_lista[$i][2], 4, 3);

            $sql = "INSERT INTO parovi (nickname, color, id_prvog_igraca, id_drugog_igraca) VALUES ('"
                    .$par_nickname."', '".$par_color."', '".$id."', '".$igraci_lista[$i][0]."')";
            $c->query($sql);
        }
    }
}

function dodajIgraca($nick, $boja, $c, $role = 'none'){
    
    //PROVJERA POSTOJI LI VEĆ
    $sql = "SELECT nickname, color FROM igraci WHERE nickname = '".$nick."' AND color = '".$boja."'";

    //AKO NE ONDA DODAJE
    if(!$c->query($sql)->num_rows){
        
        $sql = "INSERT INTO igraci (nickname, color) VALUES ('".$nick."', '".$boja."')";
        $c->query($sql);
        
        //ODREĐIVANJE BOJE GUMBA IZBORNIKA
        $gumbBoja = odrediBojuGumba($boja);

        //UZIMANJE DODIJELJENOG ID-JA IZ BAZE
        $sql = "SELECT id FROM igraci WHERE nickname = '".$nick."' AND color = '".$boja."'";
        $id = $c->query($sql)->fetch_assoc()['id'];

        //POSTAVLJANJE COOKIESA
        setcookie('id', $id, time() + 43200, "/");
        setcookie('nickname', $nick, time() + 43200, "/");
        setcookie('color', $boja, time() + 43200, "/");
        setcookie('menuButtonColor', $gumbBoja, time() + 43200, "/");
        setcookie('trenutno_pitanje', 0, time() + 43200, "/");
        if($role == 'Admin'){
            setcookie('role', 'Admin', time() + 43200, "/");
        }
        else{
            setcookie('role', 'none', time() + 43200, "/");
        }

        //POSTAVLJANJE PAROVA
        postaviParove($id, $nick, $boja, $c); 
                
    }

    header("Refresh:0");
    
}

function ukloniIgraca($id, $c){
    
    $sql = "DELETE FROM igraci WHERE id=".$id;
    $c->query($sql);

    $sql = "DELETE FROM parovi WHERE id_prvog_igraca =".$id." OR id_drugog_igraca = ".$id;
    $c->query($sql);

    $sql = "DELETE FROM rezultati_kazne_nagrade WHERE id_igraca =".$id;
    $c->query($sql);

    setcookie('id', "", time() - 43200, "/");
    setcookie('nickname', "", time() - 43200, "/");
    setcookie('color', "", time() - 43200, "/");
    setcookie('menuButtonColor', "", time() - 43200, "/");
    setcookie('trenutno_pitanje', "", time() - 43200, "/");
    setcookie('vrijeme_pocetka', "", time() - 43200, "/");
    setcookie('role', "", time() - 43200, "/");

    header("Location: index_za_igrace.php");
    
}

function pomijesaj($tablica, $c){
    
    $sql = "SELECT id FROM ".$tablica;
    $uk = $c->query($sql)->num_rows;

    $svi_id = $c->query($sql)->fetch_all();
    $svi_brojevi = array();

    for ($i = 0; $i < $uk; $i++) {
        $x = rand(1, $uk);
        while(in_array($x, $svi_brojevi)){
            $x = rand(1, $uk);
        }
        array_push($svi_brojevi, $x);
        $sql = "UPDATE ".$tablica." SET redni_br=".$x." WHERE id=".$svi_id[$i][0]."";
        $c->query($sql);
    }
    
}

function ispisiRezultat($tablica, $rezultati){
    
    echo '<ul class="list-group">';

        while ($i = $tablica->fetch_assoc()) {

        $broj = 0;

        while ($r = $rezultati->fetch_assoc()){
            if($i['id'] == $r['id_igraca_koji_je_primio_glas']){
                $broj++;
            }
        }
        $rezultati->data_seek(0);

        if($broj != 0){
            echo '<li class="list-group-item" style="color: black;">'.$i['nickname'].' pije '.$broj.' gutljaj/a.</li>';
        }

    }

    echo '</ul><br>';
    
}