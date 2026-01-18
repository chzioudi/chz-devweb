<section class="video-section">
        <video autoplay muted loop playsinline class="video-bg">
            <source src="img/video.mp4" type="video/mp4" />
        </video>
        <div class="overlay">
            <h1 class="video-testo">Soluzioni web moderne</h1>
            <p class="video-sottotesto">
                Il web è un ecosistema in continua evoluzione che connette persone, idee e tecnologie. La sua natura dinamica mi ispira a continuare a imparare e a costruire esperienze digitali significative.
              </p>
        </div>
</section>
    <div class="content" id="content" data-aos="fade-up">
      <h1 data-aos="fade-down" data-aos-delay="100">Web design, sviluppo e performance</h1>
      <div class="content-center">
        <div class="job" data-aos="zoom-in-right" data-aos-delay="200">
        <h2>Grafica per il web</h2>
          <img src="img/code1.webp" alt="" class="ico">
          <p>Illustrator</p>
          <p>Photoshop</p>
          <p>Figma</p>
          <p>InDesign</p>
          <p>Creazione loghi</p>
          <p>UI/UX Design</p>
          <p>Prototipazione interfacce</p>
        </div>

        <div class="job" data-aos="zoom-in-up" data-aos-delay="300">
          <h2>Front-end developer</h2>
          <img src="img/code3.webp" alt="" class="ico">
          <p>HTML5</p>
          <p>CSS3</p>
          <p>JavaScript (ES6+)</p>
          <p>Bootstrap</p>
          <p>React</p>
          <p>Vue.js</p>
          <p>Responsive Design</p>
          <p>Performance Optimization</p>
        </div>

        <div class="job" data-aos="zoom-in-left" data-aos-delay="400">
          <h2>Back-end developer</h2>
          <img src="img/code2.webp" alt="" class="ico">
          <p>Node.js</p>
          <p>Express</p>
          <p>PHP</p>
          <p>MySQL</p>
          <p>MongoDB</p>
          <p>API RESTful</p>
          <p>Autenticazione JWT</p>
          <p>Integrazione con CMS</p>
        </div>

      </div>
    </div>
   <div class="preventivo" id="form">
      <div class="preventivo-info">
      <h2>Progetto e sviluppo soluzioni digitali personalizzate – Chiedi un preventivo gratuito per iniziare.</h2>
      
     <p>
       Sono uno sviluppatore web full stack e web designer, specializzato nella realizzazione di siti moderni, funzionali e curati dal punto di vista grafico.
      Progetto e sviluppo soluzioni digitali su misura, combinando competenze tecniche e design per offrirti un'esperienza online completa, efficace e professionale.

      Compila il modulo per ricevere una consulenza gratuita e scoprire come posso aiutarti a trasformare la tua idea in un sito performante e visivamente efficace.
     </p>
     <p style="color: #45a049; font-weight:600; font-size:20px">
      Cosa posso fare per te:
     </p>
      <div class="row-ui-ux">
        <ul>
          <li>Sviluppo di siti web vetrina ed e-commerce</li>
          <li>Web design e grafica per il digitale</li>
          <li>UX/UI design responsive e accessibile</li>
          <li>Integrazioni personalizzate e automazioni</li>
          <li>Analisi e ottimizzazione della struttura del sito</li>
          <li>Consulenza digitale per attività e brand</li>
        </ul>
        <img src="img/foto-brand.png" alt="Brand">
      </div>
    </div>
</div>
<div class="form scroll-smooth">
  <form action="contact.php" method="POST" class="form-msg">
    <div class="row">
      <div class="input-group">
        <input type="text" name="nome" id="nome" required placeholder="Nome...">
      </div>
      <div class="input-group">
        <input type="text" name="cognome" id="cognome" required placeholder="Cognome...">
      </div>
    </div>

    <div class="row">
      <div class="input-group">
        <input type="email" name="email" id="email" placeholder="Email..." required>
      </div>
      <div class="input-group">
        <input type="text" name="tel" id="tel" maxlength="20" pattern="[\d+ ]{7,20}" placeholder="Numero di telefono...">
      </div>
    </div>

    <div class="row">
      <input type="text" name="oggetto" id="oggetto" placeholder="Oggetto...">
    </div>

    <div class="row">
      <textarea name="msg" id="msg" placeholder="Scrivi il tuo messaggio..." required></textarea>
    </div>

    <!-- ✅ Checkbox privacy -->
    <div class="row">
        <label class="privacy">
            <input type="checkbox" name="privacy" required>
            <span>
            Ho letto e accetto la 
            <a href="privacy.php" target="_blank" class="privacy-a">Privacy Policy</a> 
            e le condizioni sul trattamento dei dati.
            </span>
        </label>
        </div>


    <input type="submit" value="Invia">

    <!-- Mostra messaggi -->
    <?php if (isset($successMsg) && $successMsg): ?>
      <p class="success"><?= $successMsg ?></p>
    <?php elseif (isset($errorMsg) && $errorMsg): ?>
      <p class="error"><?= $errorMsg ?></p>
    <?php endif; ?>
    </form>
</div>
    <section class="faq-section scroll-smooth">
      <h2 class="faq-title">Domande Frequenti</h2>

      <div class="faq-item" id="faq-item">
        <button class="faq-question">Perché è importante avere un sito web?</button>
        <div class="faq-answer">
          <p>Un sito web è la base della tua presenza digitale. Ti permette di essere trovato online, raccontare chi sei, presentare i tuoi servizi e raggiungere nuovi clienti in modo professionale.</p>
        </div>
      </div>

      <div class="faq-item">
        <button class="faq-question">Non basta avere solo i social?</button>
        <div class="faq-answer">
          <p>I social sono importanti, ma non bastano. Un sito web è uno spazio tuo, senza limiti di formato, pubblicità o algoritmi. Hai il controllo totale su come ti presenti e su cosa vuoi comunicare.</p>
        </div>
      </div>

      <div class="faq-item">
        <button class="faq-question">Come può un sito web aiutarmi a trovare più clienti?</button>
        <div class="faq-answer">
          <p>Un sito ben progettato può attirare utenti dai motori di ricerca (SEO), convincere i visitatori grazie a contenuti chiari e call to action efficaci, e permettere contatti diretti o vendite online.</p>
        </div>
      </div>

      <div class="faq-item">
        <button class="faq-question">E se non ho nulla da scrivere?</button>
        <div class="faq-answer">
          <p>Hai molto più da raccontare di quanto pensi: chi sei, cosa offri, i tuoi valori, i tuoi lavori passati, le domande frequenti… Ti aiutiamo a costruire tutto, passo dopo passo.</p>
        </div>
      </div>

      <div class="faq-item">
        <button class="faq-question">Serve anche se ho una piccola attività?</button>
        <div class="faq-answer">
          <p>Sì, soprattutto se sei piccolo: un sito ti permette di competere anche con realtà più grandi, costruendo un’identità forte e professionale, e facendo emergere il tuo valore unico.</p>
        </div>
      </div>
    </section>
