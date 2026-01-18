
<?php session_start();
 $successMsg = $_SESSION['success'] ?? '';
$errorMsg = $_SESSION['error'] ?? '';

// Cancella messaggi dopo visualizzazione
unset($_SESSION['success'], $_SESSION['error']);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <link rel="icon" href="img/favicon/favicon.png" type="image/png">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Sito professionale con video background, form e sezioni responsive.">
     <meta name="robots" content="index, follow">
    <meta name="author" content="Chafik Zioudi">
    <meta name="keywords" content="web design, sviluppo web, front-end, back-end, chafik, developer">

    <title>chafik zioudi -Dev</title>
    <link rel="stylesheet" href="css/style.css">
<!-- AOS CSS -->
            <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
            <link rel="preconnect" href="https://fonts.googleapis.com">
            <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@100&display=swap" rel="stylesheet">
</head>
<body>
    
<?php require_once "footer-header/hader.php"; ?>
      <div id="it">
        <?php require_once "lingua/italiano.php"; ?>
       </div>
        <div id="eng">
           <?php require_once "lingua/inglese.php"; ?>
        </div>
        <div id="fr">
          <?php require_once "lingua/francese.php"; ?>
        </div>
        <div class="info-web">
        <img src="img/SVG/email.svg" alt="">
        <h3>info@chz-devweb.com</h3>
        </div>

<?php require_once "footer-header/footer.php";?>
<!-- codice JavaScript-->
<script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
<script src="js/jav.js"></script>
</body>
</html>