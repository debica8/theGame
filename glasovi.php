<?php
header('Content-Type: application/json');

include_once 'dbconnection.php';

//DOHVATI BROJ PITANJA
$rbr = $_GET['rbr'];

//DOHVATI IGRAČE KOJI JOŠ NISU GLASALI
$sql = "SELECT nickname FROM igraci WHERE id NOT IN (SELECT id_igraca_koji_je_glasao FROM rezultati WHERE id_pitanja = ".$rbr.")";
$result = $c->query($sql);

//IZAĐI AKO SU SVI GLASALI
if ($result->num_rows === 0) {
    echo json_encode(['done' => true]);
    exit;
}

//POSPREMI IGRAČE KOJI NISU GLSALI U ARRAY
$not_voted = [];
while ($row = $result->fetch_assoc()) {
    $not_voted[] = $row['nickname'];
}

//POŠALJI ARRAY NA ISPIS
echo json_encode(['done' => false, 'not_voted' => $not_voted]);
exit;