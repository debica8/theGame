<?php
include_once 'dbconnection.php';

//DOHVAĆANJE VARIJABLI IZ GET
$koga = $_GET['koga'];
$id = $_GET['id'];

//BRIŠE ILI IGRAČA ILI PAR OVISNO O VARIJABLI KOGA
if($koga == 'igrac'){
    $sql = "DELETE FROM igraci WHERE id=".$id;
    $c->query($sql);
    
    $sql = "DELETE FROM parovi WHERE id_prvog_igraca =".$id." OR id_drugog_igraca = ".$id;
    $c->query($sql);
    
    $sql = "DELETE FROM rezultati_kazne_nagrade WHERE id_igraca =".$id;
    $c->query($sql);
}
elseif($koga == 'par'){
    $sql = "DELETE FROM parovi WHERE id=".$id;
    $c->query($sql);
}
elseif($koga == 'kazna'){
    $sql = "DELETE FROM rezultati_kazne_nagrade WHERE id=".$id;
    $c->query($sql);
}

//PREUSMJERAVANJE NATRAG NA POČETNU STRANICU
header("Location: index.php");