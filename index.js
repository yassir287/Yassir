/* Gestion du formulaire de contact */
const contactForm = document.getElementById('contactForm');
const nomInput = document.getElementById('nom');
const mailInput = document.getElementById('mail');
const sentMsg = document.getElementById('sentMsg');

/* Événement de soumission du formulaire */
contactForm.addEventListener('submit', async (e) => {
  e.preventDefault();
  
  // Récupération et nettoyage des valeurs
  const nom = nomInput.value.trim();
  const mail = mailInput.value.trim();
  
  // Validation
  if (!nom || !mail) {
    alert('Veuillez remplir le nom et l\'adresse email.');
    return;
  }
  
  // Validation email
  const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
  if (!emailRegex.test(mail)) {
    alert('Veuillez entrer une adresse email valide.');
    return;
  }
  
  // Envoi des données via AJAX
  try {
    const formData = new FormData(contactForm);
    const response = await fetch('traitement.php', {
      method: 'POST',
      body: formData
    });
    
    const data = await response.json();
    
    if (response.ok) {
      // Affichage du message de succès
      if (sentMsg) {
        sentMsg.style.display = 'block';
        sentMsg.style.color = 'green';
        sentMsg.textContent = data.succes;
      }
      
      // Réinitialisation du formulaire
      contactForm.reset();
      
      // Masquer le message après 4 secondes
      setTimeout(() => {
        if (sentMsg) {
          sentMsg.style.display = 'none';
        }
      }, 4000);
    } else {
      alert(data.erreur || 'Erreur lors de l\'envoi');
    }
  } catch (err) {
    alert('Erreur de communication avec le serveur');
  }
});