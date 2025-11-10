 <!DOCTYPE html>
<html>
    <head>
        <meta charset="UTF-8">
        <title>THE game</title>
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
        <link rel="stylesheet" href="css/the_css.css">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
    </head>
    <body>
        <?php
        
            //GENERIRANJE RANDOM BOJE ZA COLOR PICKER
            $random_boja = '#'.substr(str_shuffle('ABCDEF0123456789'), 0, 6);
            
        ?>
        
        <!-- HOME PAGE ZA DODAVANJE ADMINA U IGRU -->
        <div class="container">
            
            <h3>Dodaj admina u igru...</h3>
            <form method="POST" action="index_za_igrace.php" id="formDodavanjeAdmina">
                <div class="form-group">
                  <label class="indexLabel" for="nick">Nadimak:</label>
                  <input type="text" class="form-control" name="nick" required>
                </div>
                <div class="form-group">
                  <label class="indexLabel" for="boja">Boja:</label>
                  <input type="color" class="form-control" name="boja" value="<?=$random_boja?>">
                  <br>
                </div>
                <input type="hidden" class="form-control" name="role" value="Admin">
                <p class="text-center"><button type="submit" class="btn btn-primary">Unesi</button></p>
            </form>
                
        </div>
        
        <script src="https://code.jquery.com/jquery-3.4.1.slim.min.js" integrity="sha384-J6qa4849blE2+poT4WnyKhv5vZF5SrPo0iEjwBvKU7imGFAV0wwj1yYfoRSJoZ+n" crossorigin="anonymous"></script>
        <script src="https://cdn.jsdelivr.net/npm/popper.js@1.16.0/dist/umd/popper.min.js" integrity="sha384-Q6E9RHvbIyZFJoft+2mJbHaEWldlvI9IOYy5n3zV9zzTtmI3UksdQRVvoxMfooAo" crossorigin="anonymous"></script>
        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
    </body>
</html>