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
        
        if($_POST){
            $pitanje = $_POST['pitanje'];
            
            $sql = "INSERT INTO pitanja (pitanje, redni_br) VALUES ('".$pitanje."', 0)";
            $c->query($sql);
        }
        ?>
        <div class="container">
            <hr>
            <h3>Dodavanje novog pitanja</h3>
            <form method="POST" action="dodaj.php" accept-charset="UTF-8">
                <div class="form-group">
                  <label for="pitanje">Unesi svoje pitanje:</label>
                  <input type="text" class="form-control" name="pitanje">
                </div>
                <button type="submit" class="btn btn-primary">Unesi</button>
            </form>
            <hr>
            <a type="button" class="btn btn-success float-right" href="index_za_igrace.php">Igraj!</a>
        </div>
        <script src="https://code.jquery.com/jquery-3.4.1.slim.min.js" integrity="sha384-J6qa4849blE2+poT4WnyKhv5vZF5SrPo0iEjwBvKU7imGFAV0wwj1yYfoRSJoZ+n" crossorigin="anonymous"></script>
        <script src="https://cdn.jsdelivr.net/npm/popper.js@1.16.0/dist/umd/popper.min.js" integrity="sha384-Q6E9RHvbIyZFJoft+2mJbHaEWldlvI9IOYy5n3zV9zzTtmI3UksdQRVvoxMfooAo" crossorigin="anonymous"></script>
        <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.4.1/js/bootstrap.min.js" integrity="sha384-wfSDF2E50Y2D1uUdj0O3uMBJnjuUD4Ih7YwaYd1iqfktj0Uod8GCExl3Og8ifwB6" crossorigin="anonymous"></script>
    </body>
</html>