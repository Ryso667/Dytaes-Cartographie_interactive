// gestion des filtres(coté Admin)

document.getElementById('filter-form').addEventListener('submit', function (e) {
    e.preventDefault();
    
    console.log('filters.js chargé');
    const nom = this.elements['nom'].value.trim();
    const propriete = document.getElementById('filter-criteria').value;
    const valeurs = this.elements['valeur'].value.split(',').map(v => v.trim()).filter(v => v);

    console.log({ nom, propriete, valeurs });
    fetch('save_filters.php', {
      method: 'POST',
      headers: { 'Content-Type': 'application/json' },
      body: JSON.stringify({
        nom: nom,
        propriete: propriete,
        valeurs: valeurs
      })
    })
    .then(res => res.json())
    .then(data => {
      if (data.success) {
        document.getElementById('confirmation').classList.remove('hidden');
        this.reset();
        setTimeout(() => {
          document.getElementById('confirmation').classList.add('hidden');
        }, 3000);
      } else {
        alert('Erreur : ' + data.message);
      }
    });
  });