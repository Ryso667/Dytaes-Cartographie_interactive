<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestion des Filtres - Administration</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css"/>
    <style>
        /* Styles spécifiques pour cette page, si nécessaire, peuvent être ajoutés ici */
        #filterFormContainer {
            display: none; /* Le formulaire est caché par défaut */
        }
        .container-content {
            max-width: 900px;
            margin: auto;
            padding: 20px;
        }
    </style>
</head>
<body class="bg-gray-100 min-h-screen flex flex-col">
   
 
    <main class="flex-grow flex flex-col md:flex-row bg-gray-100">
        <!-- Sidebar -->
        <aside class="w-full md:w-80 bg-[#f5f7eb] p-6 border-r border-gray-200 flex flex-col items-center">
            <h2 class="text-4xl font-light text-gray-800 mb-8">Gestion des filtres</h2>
            <a href="admin.php" class="w-full mb-4 py-3 px-4 rounded border border-[#bfcba8] bg-[#dde4bb] text-lg font-normal text-gray-800 hover:bg-[#c3d69b] transition text-center">Accueil</a>
            <a href="admin_filters.php" class="w-full mb-4 py-3 px-4 rounded border border-[#bfcba8] bg-[#dde4bb] text-lg font-normal text-gray-800 hover:bg-[#c3d69b] transition text-center">Gestion des filtres</a>
            <a href="data.php" class="w-full mb-4 py-3 px-4 rounded border border-[#bfcba8] bg-[#dde4bb] text-lg font-normal text-gray-800 hover:bg-[#c3d69b] transition text-center">Gestion des données</a>
        </aside>

        <!-- Contenu principal -->
        <section class="flex-1 flex flex-col items-center justify-center p-6">
            <div class="w-full max-w-xl bg-white rounded-lg shadow-lg p-8 relative">
                <!-- Bouton Ajouter un filtre -->
                <button id="show-filter-form" class="w-full flex items-center justify-center gap-3 bg-gradient-to-r from-blue-500 to-blue-700 hover:from-blue-600 hover:to-blue-800 text-white font-bold text-lg px-6 py-3 rounded-full shadow-lg transition mb-8">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-7 w-7" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" /></svg>
                    Ajouter un filtre
                </button>
                <!-- Liste des filtres existants (exemple statique, bien centrée sous le bouton) -->
                <div id="filters-list" class="space-y-4 mb-4">
                    <div class="bg-white border border-gray-200 rounded-lg shadow p-4">
                        <div class="font-bold text-lg text-gray-800 mb-2">Localités d'intervention</div>
                        <div class="text-sm text-gray-600 mb-2">
                            <span class="font-semibold">Propriété :</span> Localités d'intervention
                        </div>
                        <div class="flex flex-wrap gap-2">
                            <span class="bg-blue-100 text-blue-700 text-xs px-2 py-1 rounded-full">Dakar</span>
                            <span class="bg-blue-100 text-blue-700 text-xs px-2 py-1 rounded-full">Thies</span>
                            <span class="bg-blue-100 text-blue-700 text-xs px-2 py-1 rounded-full">Ziguinchor</span>
                        </div>
                    </div>
                </div>
                <!-- Modale du formulaire d'ajout -->
                <div id="filter-modal" class="fixed inset-0 bg-black bg-opacity-40 flex items-center justify-center z-50 hidden">
                    <div class="bg-white rounded-xl shadow-2xl p-8 w-full max-w-lg relative animate-fade-in">
                        <h2 class="text-2xl font-bold text-gray-700 mb-6 text-center">Ajouter un filtre</h2>
                        <form id="filter-form" class="space-y-6">
                            <div>
                                <label class="block font-semibold text-gray-700 mb-1">Nom du filtre</label>
                                <input type="text" name="nom" class="w-full border border-gray-300 px-4 py-2 rounded focus:ring-2 focus:ring-blue-400 focus:outline-none" required>
                            </div>
                            <div>
                                <label class="block font-semibold text-gray-700 mb-1">Critère à filtrer</label>
                                <select id="filter-criteria" class="w-full border border-gray-300 px-4 py-2 rounded focus:ring-2 focus:ring-blue-400 focus:outline-none" required>
                                    <option value="Type de structure">Type de structure</option>
                                    <option value="Localités d'intervention">Localités d'intervention</option>
                                </select>
                            </div>
                            <div>
                                <label class="block font-semibold text-gray-700 mb-1">Valeurs possibles <span class="text-xs text-gray-500">(séparées par des virgules)</span></label>
                                <input type="text" name="Valeur" class="w-full border border-gray-300 px-4 py-2 rounded focus:ring-2 focus:ring-blue-400 focus:outline-none" required>
                            </div>
                            <div class="flex gap-2">
                                <button type="submit" class="flex-1 bg-blue-500 hover:bg-blue-600 text-white font-semibold px-4 py-2 rounded transition">Ajouter le filtre</button>
                                <button type="button" id="cancel-filter-form" class="flex-1 bg-gray-300 hover:bg-gray-400 text-gray-800 font-semibold px-4 py-2 rounded transition">Annuler</button>
                            </div>
                        </form>
                        <p id="confirmation" class="mt-4 text-green-600 hidden">Filtre ajouté avec succès !</p>
                    </div>
                </div>
            </div>
        </section>
    </main>
   
    <script>
    document.addEventListener('DOMContentLoaded', function () {
        const filterForm = document.getElementById('filter-form');
        if (!filterForm) return;

        function notifyFiltersUpdated() {
            try { localStorage.setItem('filtersVersion', String(Date.now())); } catch (e) {}
        }

        filterForm.addEventListener('submit', function (e) {
            e.preventDefault();

            const nom = this.elements['nom'].value.trim();
            const propriete = document.getElementById('filter-criteria').value;
            const valeurs = this.elements['Valeur'].value.split(',').map(v => v.trim()).filter(v => v);

            fetch('save_filters.php', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify({ nom, propriete, valeurs })
            })
            .then(res => res.json())
            .then(data => {
                if (data.success) {
                    document.getElementById('confirmation').classList.remove('hidden');
                    this.reset();
                    setTimeout(() => {
                        document.getElementById('confirmation').classList.add('hidden');
                    }, 3000);
                    chargerFiltres();
                    document.getElementById('filter-modal').classList.add('hidden');
                    notifyFiltersUpdated();
                } else {
                    alert('Erreur : ' + data.message);
                }
            });
        });

        // Fonction pour afficher tous les filtres depuis le serveur
        function chargerFiltres() {
            fetch('get_filters.php')
                .then(res => res.json())
                .then(filtres => {
                    const container = document.getElementById('filters-list');
                    if (!container) return;
                    container.innerHTML = '';
                    if (!Array.isArray(filtres) || filtres.length === 0) {
                        container.innerHTML = '<p class="text-gray-500">Aucun filtre enregistré pour le moment.</p>';
                        return;
                    }
                    filtres.forEach((filtre) => {
                        const div = document.createElement('div');
                        div.className = 'bg-white border border-gray-200 rounded-lg shadow p-4';
                        const valeurs = (filtre.valeurs || []).map(v => `<span class="bg-blue-100 text-blue-700 text-xs px-2 py-1 rounded-full">${v}</span>`).join('');
                        div.innerHTML = `
                            <div class="font-bold text-lg text-gray-800 mb-2">${filtre.nom}</div>
                            <div class="text-sm text-gray-600 mb-2"><span class="font-semibold">Propriété :</span> ${filtre.propriete}</div>
                            <div class="flex flex-wrap gap-2 mb-4">${valeurs}</div>
                            <div class="flex gap-2">
                                <button class="btn-modifier bg-blue-500 hover:bg-blue-600 text-white px-3 py-1 rounded transition" data-id="${filtre.id}">Modifier</button>
                                <button class="btn-supprimer bg-red-500 hover:bg-red-600 text-white px-3 py-1 rounded transition" data-id="${filtre.id}">Supprimer</button>
                            </div>
                        `;
                        container.appendChild(div);
                    });
                    // Ajout des listeners après affichage
                    document.querySelectorAll('.btn-supprimer').forEach(btn => {
                        btn.addEventListener('click', function() {
                            if (confirm('Voulez-vous vraiment supprimer ce filtre ?')) {
                                supprimerFiltre(parseInt(this.dataset.id, 10));
                            }
                        });
                    });
                    document.querySelectorAll('.btn-modifier').forEach(btn => {
                        btn.addEventListener('click', function() {
                            const id = parseInt(this.dataset.id, 10);
                            const f = filtres.find(x => x.id === id);
                            if (f) ouvrirModaleModification(f);
                        });
                    });
                });
        }

        // Suppression d'un filtre
        function supprimerFiltre(id) {
            fetch('supprimer_filtre.php', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify({ id })
            })
            .then(res => res.json())
            .then(data => {
                if (data.success) {
                    chargerFiltres();
                    notifyFiltersUpdated();
                } else {
                    alert('Erreur lors de la suppression');
                }
            });
        }

        // Ouverture de la modale de modification
        function ouvrirModaleModification(filtre) {
            let modale = document.createElement('div');
            modale.className = 'fixed inset-0 bg-black bg-opacity-40 flex items-center justify-center z-50';
            modale.innerHTML = `
                <div class="bg-white rounded-xl shadow-2xl p-8 w-full max-w-lg relative animate-fade-in">
                    <h2 class="text-2xl font-bold text-gray-700 mb-6 text-center">Modifier le filtre</h2>
                    <form id="modif-form" class="space-y-6">
                        <div>
                            <label class="block font-semibold text-gray-700 mb-1">Nom du filtre</label>
                            <input type="text" name="nom" class="w-full border border-gray-300 px-4 py-2 rounded focus:ring-2 focus:ring-blue-400 focus:outline-none" value="${filtre.nom}" required>
                        </div>
                        <div>
                            <label class="block font-semibold text-gray-700 mb-1">Critère à filtrer</label>
                            <select name="propriete" class="w-full border border-gray-300 px-4 py-2 rounded focus:ring-2 focus:ring-blue-400 focus:outline-none" required>
                                <option value="Type de structure" ${filtre.propriete === 'Type de structure' ? 'selected' : ''}>Type de structure</option>
                                <option value="Localités d'intervention" ${filtre.propriete === "Localités d'intervention" ? 'selected' : ''}>Localités d'intervention</option>
                            </select>
                        </div>
                        <div>
                            <label class="block font-semibold text-gray-700 mb-1">Valeurs possibles <span class="text-xs text-gray-500">(séparées par des virgules)</span></label>
                            <input type="text" name="valeurs" class="w-full border border-gray-300 px-4 py-2 rounded focus:ring-2 focus:ring-blue-400 focus:outline-none" value="${(filtre.valeurs || []).join(', ')}" required>
                        </div>
                        <div class="flex gap-2">
                            <button type="submit" class="flex-1 bg-blue-500 hover:bg-blue-600 text-white font-semibold px-4 py-2 rounded transition">Enregistrer</button>
                            <button type="button" id="cancel-modif" class="flex-1 bg-gray-300 hover:bg-gray-400 text-gray-800 font-semibold px-4 py-2 rounded transition">Annuler</button>
                        </div>
                    </form>
                </div>`;
            document.body.appendChild(modale);
            modale.querySelector('#cancel-modif').onclick = () => modale.remove();
            modale.querySelector('#modif-form').onsubmit = function(e) {
                e.preventDefault();
                const nom = this.elements['nom'].value.trim();
                const propriete = this.elements['propriete'].value;
                const valeurs = this.elements['valeurs'].value.split(',').map(v => v.trim()).filter(v => v);
                fetch('modifier_filtre.php', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify({ id: filtre.id, nom, propriete, valeurs })
                })
                .then(res => res.json())
                .then(data => {
                    if (data.success) {
                        modale.remove();
                        chargerFiltres();
                        notifyFiltersUpdated();
                    } else {
                        alert('Erreur lors de la modification');
                    }
                });
            };
            modale.addEventListener('click', function(e) { if (e.target === modale) modale.remove(); });
        }

        chargerFiltres();
    });
    </script>
    <script>
// Affichage/masquage de la modale du formulaire d'ajout de filtre
const showBtn = document.getElementById('show-filter-form');
const filterModal = document.getElementById('filter-modal');
const cancelBtn = document.getElementById('cancel-filter-form');
if (showBtn && filterModal) {
    showBtn.addEventListener('click', function() {
        filterModal.classList.remove('hidden');
    });
}
if (cancelBtn && filterModal) {
    cancelBtn.addEventListener('click', function() {
        filterModal.classList.add('hidden');
    });
}
// Fermer la modale si on clique en dehors du formulaire
if (filterModal) {
    filterModal.addEventListener('click', function(e) {
        if (e.target === filterModal) {
            filterModal.classList.add('hidden');
        }
    });
}
</script>
</body>
</html> 