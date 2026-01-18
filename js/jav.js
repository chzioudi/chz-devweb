    document.addEventListener("DOMContentLoaded", function () {
  const hamburger = document.getElementById("hamburger");
  const navLinks = document.getElementById("navLinks");

  hamburger.addEventListener("click", () => {
    navLinks.classList.toggle("active");
  });
});

AOS.init();

 // Funzione per cambiare lingua
  function showLang(lang) {
    document.getElementById('eng').style.display = (lang === 'en') ? 'block' : 'none';
    document.getElementById('it').style.display = (lang === 'it') ? 'block' : 'none';
    document.getElementById('fr').style.display = (lang === 'fr') ? 'block' : 'none';
  }

  // Aspetta che il DOM sia pronto
  document.addEventListener('DOMContentLoaded', function () {
    // Bottoni desktop
    document.getElementById('btn-it').addEventListener('click', () => showLang('it'));
    document.getElementById('btn-en').addEventListener('click', () => showLang('en'));
    document.getElementById('btn-fr').addEventListener('click', () => showLang('fr'));

    // Bottoni mobile (usano classi, seleziona tutti)
    document.querySelector('.btn-it').addEventListener('click', () => showLang('it'));
    document.querySelector('.btn-en').addEventListener('click', () => showLang('en'));
    document.querySelector('.btn-fr').addEventListener('click', () => showLang('fr'));

    // Mostra contenuto inglese di default
    showLang('en');
  });
   const questions = document.querySelectorAll('.faq-question');

  questions.forEach(q => {
    q.addEventListener('click', () => {
      // Chiude le altre
      questions.forEach(other => {
        if (other !== q) {
          other.classList.remove('active');
          other.nextElementSibling.style.maxHeight = null;
        }
      });

      // Attiva o disattiva questa
      q.classList.toggle('active');
      const answer = q.nextElementSibling;
      if (q.classList.contains('active')) {
        answer.style.maxHeight = answer.scrollHeight + "px";
      } else {
        answer.style.maxHeight = null;
      }
    });
  });