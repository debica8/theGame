<?php

include_once 'funkcije.php';

$bijelaIliCrna = odrediBoju((int)hexdec(substr($_COOKIE['color'], 1, 2)),
        (int)hexdec(substr($_COOKIE['color'], 3, 2)),
        (int)hexdec(substr($_COOKIE['color'], 5, 2)));

$gumbBoja = $_COOKIE['menuButtonColor'];

$bijelaIliCrnaGumbIzbornika = odrediBoju((int)hexdec(substr($_COOKIE['menuButtonColor'], 1, 2)),
        (int)hexdec(substr($_COOKIE['menuButtonColor'], 3, 2)),
        (int)hexdec(substr($_COOKIE['menuButtonColor'], 5, 2)));

$sql = "SELECT statistika FROM kompas";
$statistika = $c->query($sql)->fetch_assoc()['statistika'];

?>

<div class="custom-navbar" style="color: <?=$bijelaIliCrna?>; background-color: <?=$_COOKIE['color']?>;">
    
    <div class="dropdown d-inline">
        
        <button class="btn btn-secondary btn-sm dropdown-toggle-new"
            style="background-color: <?=$gumbBoja?>; border-color: <?=$bijelaIliCrna?>; color: <?=$bijelaIliCrnaGumbIzbornika?>;"
            type="button" id="dropdownMenuButton" data-bs-toggle="dropdown" aria-expanded="false">=
        </button>
        
        <ul class="dropdown-menu" aria-labelledby="dropdownMenuButton">
            <li><a class="dropdown-item" href="index_za_igrace.php">Početna</a></li>
            <?php if($statistika == 1){ ?>
            <li><a class="dropdown-item" href="the_stats.php">Statistika</a></li>
            <?php } else{ ?>
            <li><a class="dropdown-item disabled" href="the_stats.php">Statistika</a></li>
            <?php }
            if($_COOKIE['role'] == 'Admin'){
            ?>
            <li><a class="dropdown-item" href="index.php">Upravljačka ploča</a></li>
            <?php } ?>
        </ul>
        
    </div>
    
    <span class="nickname">
        <?=$_COOKIE["nickname"]?>
        <?php echo $_COOKIE['role'] == 'Admin' ? ' (admin)' : ''; ?>
    </span>
    
</div>