<?php
include_once 'dbconnection.php';

$vrijeme_pocetka = $_COOKIE['vrijeme_pocetka'];

$vrijeme_kraja = date("h:i:sa");

$vrijeme = strtotime($vrijeme_kraja) - strtotime($vrijeme_pocetka);

$id_igraca_koji_je_primio_glas = $_POST['id'];
$id_pitanja = $_GET['rbr'];
$id_igraca_koji_je_glasao = $_COOKIE['id'];

$sql = "SELECT id_igraca_koji_je_glasao, id_pitanja FROM rezultati WHERE id_igraca_koji_je_glasao = '".$id_igraca_koji_je_glasao."' AND id_pitanja = '".$id_pitanja."'";
            
if(!$c->query($sql)->num_rows){
    $sql = "SELECT id FROM rezultati WHERE id_pitanja = ".$id_pitanja;
    $brpitanjazasad = $c->query($sql)->num_rows;

    $sql = "SELECT id FROM igraci";
    $brigraca = $c->query($sql)->num_rows;

    if($brpitanjazasad < $brigraca){
        $sql = "INSERT INTO rezultati (id_pitanja, id_igraca_koji_je_primio_glas, id_igraca_koji_je_glasao, proteklo_vrijeme) VALUES (".
                $id_pitanja.", ".$id_igraca_koji_je_primio_glas.", ".$id_igraca_koji_je_glasao.", ".$vrijeme.")";
        $c->query($sql);
    }
}

if(isset($_GET['id'])){
    header("Location: rezultat.php?rbr=".$id_pitanja."&id=".$_GET['id']);
}
else{
    header("Location: rezultat.php?rbr=".$id_pitanja);
}