<!DOCTYPE html>
<html lang="it">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <link rel="icon" href="img/favicon/favicon.png" type="image/png">
  <meta name="description" content="Sito professionale con video background, form e sezioni responsive.">
  <title>Chafik Zioudi - Dev</title>

  <!-- CSS -->
  <link rel="stylesheet" href="css/style.css">

  <!-- AOS CSS -->
  <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">

  <!-- Google Fonts -->
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@100&display=swap" rel="stylesheet">
  <style>
    body{
      background: linear-gradient(to bottom,#45a049,#f3f3f3)
    }
  .privacy-info {
    max-width: 800px;
    margin: 60px auto;
    padding: 40px 30px;
    background-color: #f3f3f3;
    border-radius: 12px;
    box-shadow: 0 4px 12px rgba(0, 0, 0, 0.05);
    font-family:  "Winky Rough", sans-serif;
    color: #141313;
    line-height: 1.6;
  }

  .privacy-info h1 {
    font-size: 28px;
    color: #45a049;
    font-weight: 700;
    margin-bottom: 20px;
    text-align: center;
    border-bottom: 2px solid #45a049;
    padding-bottom: 10px;
  }

  .privacy-info h2 {
    font-size: 20px;
    color: #45a049;
    font-weight: 600;
    margin-top: 30px;
    margin-bottom: 10px;
  }

  .privacy-info p {
    font-size: 15px;
    margin-bottom: 15px;
  }

  .privacy-info ul {
    padding-left: 20px;
    margin-bottom: 15px;
  }

  .privacy-info ul li {
    font-size: 15px;
    margin-bottom: 5px;
  }

  @media (max-width: 768px) {
    .privacy-info {
      padding: 20px 15px;
    }

    .privacy-info h1 {
      font-size: 24px;
    }

    .privacy-info h2 {
      font-size: 18px;
    }

    .privacy-info p,
    .privacy-info ul li {
      font-size: 14px;
    }
  }
</style>

</head>
<body>

  <?php require_once "footer-header/hader.php"; ?>

  <div id="it">
    <div class="privacy-info">
      <h1>Privacy Policy</h1>

      <p>
        In questa pagina ti spiego come vengono trattati i dati personali raccolti tramite questo sito web.
      </p>

      <h2>1. Titolare del trattamento</h2>
      <p>
        Titolare del trattamento è <strong>Chafik Zioudi – Web Developer</strong><br>
        Email di contatto: <strong>info@chz-devweb.com</strong>
      </p>

      <h2>2. Quali dati raccogliamo</h2>
      <p>
        Tramite il modulo contatti potrei raccogliere i seguenti dati:<br>
        – Nome<br>
        – Indirizzo email<br>
        – Testo del messaggio
      </p>

      <h2>3. Finalità del trattamento</h2>
      <p>
        I dati raccolti vengono utilizzati unicamente per rispondere alle richieste inviate tramite il modulo di contatto presente nel sito.
      </p>

      <h2>4. Modalità e durata della conservazione</h2>
      <p>
        I dati inviati tramite il modulo vengono conservati in forma digitale solo per il tempo necessario a fornire una risposta e non vengono ceduti a terzi.
      </p>

      <h2>5. Cookie</h2>
      <p>
        Questo sito utilizza solo cookie tecnici necessari al funzionamento. Non utilizza cookie di profilazione o marketing.
      </p>

      <h2>6. Diritti dell’utente</h2>
      <p>
        In qualsiasi momento puoi chiedere:
       
        Puoi farlo inviando una richiesta all’indirizzo: <strong>info@chz-devweb.com</strong>
      </p>

      <h2>7. Aggiornamenti</h2>
      <p>
        Questa informativa può essere aggiornata nel tempo. Ti invito a consultare periodicamente questa pagina.
      </p>
    </div>
  </div>

  <?php require_once "footer-header/footer.php"; ?>
</body>
</html>
