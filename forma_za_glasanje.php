<!-- ISPIŠI TRENUTNO PITANJE -->
<div class="samoPadding"><b><?=$p['pitanje']?></b></div>

<hr>

<?php

while($i = $opcije->fetch_assoc()) {

    $bijelaIliCrna = odrediBoju((int)hexdec(substr($i["color"], 1, 2)),
            (int)hexdec(substr($i["color"], 3, 2)),
            (int)hexdec(substr($i["color"], 5, 2)));

?>

    <!-- RADIO GUMBI I NJIHOVI LABLES ZA GLASANJE -->
    <div>
        <input type="radio" class="btn-check" value="<?=$i["id"]?>" name="id" id="<?=$i["nickname"]?>"
               autocomplete="off" required oninvalid="this.setCustomValidity('Nisi glasao/la!!')">
        <label class="btn glasanjeGumb"
               style=
               "color: <?=$bijelaIliCrna?>;
               background-color: <?=$i["color"]?>;"
               for="<?=$i["nickname"]?>"
        >

            <?=$i["nickname"]?>

        </label>
    </div>

<?php } ?>

<!-- NITKO GUMB -->
<input type="radio" class="btn-check" value="0" name="id" id="nitko" autocomplete="off" >
<label class="btn glasanjeGumb" style="background-color: grey;" for="nitko">
    Nitko
</label><br><br>

<button type="submit" class="btn btn-info"  style="float: right;">Glasaj</button>