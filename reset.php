<?php
include_once 'dbconnection.php';

$sql = "DELETE FROM rezultati";
$c->query($sql);

$sql = "UPDATE kompas SET kompas = 1";
$c->query($sql);

$sql = "UPDATE kompas SET statistika = 0";
$c->query($sql);

$sql = "DELETE FROM parovi";
$c->query($sql);

$sql = "ALTER TABLE `parovi` AUTO_INCREMENT=0;";
$c->query($sql);

$sql = "DELETE FROM igraci";
$c->query($sql);

$sql = "ALTER TABLE `igraci` AUTO_INCREMENT=0;";
$c->query($sql);

header("Location: index.php");