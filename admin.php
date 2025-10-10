<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin - Dystaes</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css"
     integrity="sha256-p4NxAoJBhIIN+hmNHrzRCf9tD/miZyoHS5obTRR9BMY=" crossorigin=""/>
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"
     integrity="sha256-20nQCchB9co0qIjJZRGuk2/Z9VM+kNiyxNV1lvTlZBo=" crossorigin=""></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css"/>
</head>
<body class="bg-gray-100 min-h-screen flex flex-col">
   
    <main class="flex-grow flex flex-col md:flex-row bg-gray-100">
    <!-- Sidebar -->
    <aside class="w-full md:w-80 bg-[#f5f7eb] p-6 border-r border-gray-200 flex flex-col items-center">
        <h2 class="text-4xl font-light text-gray-800 mb-8">Accueil</h2>
        <a href="#" class="w-full mb-4 py-3 px-4 rounded border border-[#bfcba8] bg-[#dde4bb] text-lg font-normal text-gray-800 hover:bg-[#c3d69b] transition text-center">Accueil</a>
        <a href="admin_filters.php" class="w-full mb-4 py-3 px-4 rounded border border-[#bfcba8] bg-[#dde4bb] text-lg font-normal text-gray-800 hover:bg-[#c3d69b] transition text-center">Gestion des filtres</a>
        <a href="data.php" class="w-full mb-4 py-3 px-4 rounded border border-[#bfcba8] bg-[#dde4bb] text-lg font-normal text-gray-800 hover:bg-[#c3d69b] transition text-center">Gestion des données</a>
    </aside>
    <!-- Carte -->
    <section class="flex-1 flex flex-col md:flex-row">
        <div class="w-full h-96 md:w-full md:h-full p-6">
            <div id="map-admin" class="h-full w-full rounded-lg shadow"></div>
        </div>
    </section>
</main>
   
    <script>
        // Carte identique à index.html
        var map = L.map('map-admin').setView([14.4974, -14.4524], 6);
        var planLayer = L.tileLayer('https://tile.openstreetmap.org/{z}/{x}/{y}.png', {
            maxZoom: 19,
            attribution: '&copy; <a href="http://www.openstreetmap.org/copyright">OpenStreetMap</a>'
        });
        planLayer.addTo(map);

        // Variable globale pour stocker les coordonnées
        let globalCoordinates = [];
        // Registre des marqueurs par clé unique
        const markersByKey = new Map();

        function getCoordKey(coordOrProps) {
            const props = coordOrProps.properties || coordOrProps;
            const name = (props && (props.nom_complet || props['Nom complet'])) || '';
            const lat = coordOrProps.latitude ?? coordOrProps.lat ?? '';
            const lon = coordOrProps.longitude ?? coordOrProps.lng ?? '';
            return `${name}::${lat},${lon}`;
        }

        function buildPopupHtml(props) {
            let html = `<div class=\"p-2\">`;
            const title = props.nom_complet || props['Nom complet'] || '';
            html += `<h3 class=\"font-bold mb-2\">${title}</h3>`;
            const fields = [
                { label: 'Type de structure', key: 'type_structure' },
                { label: 'Département', key: 'departement' },
                { label: "Localités d'intervention", key: 'localites_intervention' },
                { label: 'Adresse', key: 'adresse' },
                { label: 'Site internet', key: 'site_internet' },
                { label: 'Contact téléphone', key: 'contact_telephone' },
                { label: 'Contact mail', key: 'contact_mail' }
            ];
            fields.forEach(({ label, key }) => {
                const raw = props[key];
                const display = (raw !== null && raw !== undefined && String(raw).trim() !== '') ? String(raw).trim() : '—';
                if (key === 'site_internet' && display !== '—') {
                    html += `<p><strong>${label}:</strong> <a href=\"${display}\" target=\"_blank\">${display}</a></p>`;
                } else {
                    html += `<p><strong>${label}:</strong> ${display}</p>`;
                }
            });
            const uniqueName = title || '';
            html += `</div>`;
            html += `<div class=\"mt-3 pt-2 border-t border-gray-200 flex gap-2\">`+
                    `<button class=\"btn-modifier bg-blue-600 hover:bg-blue-700 text-white text-sm px-3 py-2 rounded\" data-nom=\"${uniqueName.replace(/\"/g, '&quot;')}\">`+
                    `<i class=\"fas fa-edit mr-1\"></i>Modifier</button>`+
                    `<button class=\"btn-supprimer bg-red-600 hover:bg-red-700 text-white text-sm px-3 py-2 rounded\" data-nom=\"${uniqueName.replace(/\"/g, '&quot;')}\">`+
                    `<i class=\"fas fa-trash mr-1\"></i>Supprimer</button>`+
                    `</div>`;
            return html;
        }

        // Afficher les coordonnées sur la carte
        function displayCoordinatesOnMap(coordinates) {
            // Supprimer anciens marqueurs
            map.eachLayer((layer) => {
                if (layer instanceof L.Marker) {
                    map.removeLayer(layer);
                }
            });
            markersByKey.clear();

            globalCoordinates = Array.isArray(coordinates) ? coordinates : [];

            globalCoordinates.forEach((coord) => {
                if (coord && typeof coord.latitude === 'number' && typeof coord.longitude === 'number') {
                    const marker = L.marker([coord.latitude, coord.longitude]).addTo(map);
                    const props = coord.properties || {};
                    marker.bindPopup(buildPopupHtml(props));
                    const key = getCoordKey(coord);
                    markersByKey.set(key, marker);
                }
            });
        }

        // Charger depuis localStorage au chargement
        window.addEventListener('load', function() {
            try {
                const stored = localStorage.getItem('mapCoordinates');
                if (stored) {
                    const coords = JSON.parse(stored);
                    displayCoordinatesOnMap(coords);
                    console.log('Marqueurs chargés depuis la base via localStorage');
                } else {
                    console.log('Aucune coordonnée trouvée. Utilisez le bouton sur data.php.');
                }
            } catch (e) {
                console.error('Erreur de chargement des coordonnées:', e);
            }
        });

        // Délégation d'événements pour les boutons des popups
        document.addEventListener('click', function(e) {
            const modBtn = e.target.closest('.btn-modifier');
            const delBtn = e.target.closest('.btn-supprimer');
            if (modBtn) {
                const name = modBtn.getAttribute('data-nom');
                const idx = globalCoordinates.findIndex(c => {
                    const p = c.properties || {};
                    return p.nom_complet === name || p['Nom complet'] === name;
                });
                if (idx >= 0) {
                    modifyPoint(idx);
                }
            } else if (delBtn) {
                const name = delBtn.getAttribute('data-nom');
                const idx = globalCoordinates.findIndex(c => {
                    const p = c.properties || {};
                    return p.nom_complet === name || p['Nom complet'] === name;
                });
                if (idx >= 0) {
                    deletePoint(idx);
                }
            }
        });

        // Fonction pour modifier un point (prompt modal)
        function modifyPoint(index) {
            if (index < 0 || index >= globalCoordinates.length) return;
            const coord = globalCoordinates[index];
            const props = coord.properties || {};

            const modal = document.createElement('div');
            modal.className = 'fixed inset-0 bg-black/50 flex items-center justify-center z-[9999]';
            modal.innerHTML = `
                <div class="bg-white rounded-lg w-full max-w-lg p-6 shadow-2xl">
                    <div class="flex justify-between items-center mb-4">
                        <h3 class="text-lg font-semibold text-gray-800">Modifier l'organisation</h3>
                        <button class="text-gray-400 hover:text-gray-600" data-close>
                            <i class="fas fa-times"></i>
                        </button>
                    </div>
                    <form id="edit-form" class="space-y-3">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Nom complet</label>
                            <input name="nom_complet" value="${props.nom_complet || props['Nom complet'] || ''}" class="w-full px-3 py-2 border rounded" required />
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Type de structure</label>
                            <input name="type_structure" value="${props.type_structure || ''}" class="w-full px-3 py-2 border rounded" />
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Département</label>
                            <input name="departement" value="${props.departement || ''}" class="w-full px-3 py-2 border rounded" />
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Localités d'intervention</label>
                            <input name="localites_intervention" value="${props.localites_intervention || props["Localités d'intervention"] || ''}" class="w-full px-3 py-2 border rounded" />
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Adresse</label>
                            <input name="adresse" value="${props.adresse || ''}" class="w-full px-3 py-2 border rounded" />
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Site internet</label>
                            <input name="site_internet" value="${props.site_internet || ''}" class="w-full px-3 py-2 border rounded" placeholder="https://exemple.com" />
                        </div>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-3">
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Téléphone</label>
                                <input name="contact_telephone" value="${props.contact_telephone || props['Contact téléphone'] || ''}" class="w-full px-3 py-2 border rounded" />
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Email</label>
                                <input name="contact_mail" value="${props.contact_mail || props['Contact mail'] || ''}" type="email" class="w-full px-3 py-2 border rounded" />
                            </div>
                        </div>
                        <div class="flex gap-3 pt-3">
                            <button type="submit" class="flex-1 bg-blue-600 hover:bg-blue-700 text-white py-2 rounded">Sauvegarder</button>
                            <button type="button" data-close class="flex-1 bg-gray-200 hover:bg-gray-300 text-gray-800 py-2 rounded">Annuler</button>
                        </div>
                    </form>
                </div>
            `;
            document.body.appendChild(modal);

            function close() { modal.remove(); }
            modal.addEventListener('click', (e) => { if (e.target === modal || e.target.hasAttribute('data-close')) close(); });

            document.getElementById('edit-form').addEventListener('submit', function(e) {
                e.preventDefault();
                const formData = new FormData(e.target);
                const data = Object.fromEntries(formData.entries());
                data.latitude = coord.latitude;
                data.longitude = coord.longitude;

                fetch('update_organisation.php', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify(data)
                })
                .then(r => r.json())
                .then(res => {
                    if (res && res.success) {
                        const oldCoord = globalCoordinates[index];
                        const oldKey = getCoordKey(oldCoord);
                        // Mettre à jour localement les propriétés
                        const updatedProps = {
                            nom_complet: data.nom_complet,
                            type_structure: data.type_structure || '',
                            departement: data.departement || '',
                            localites_intervention: data.localites_intervention || '',
                            adresse: data.adresse || '',
                            site_internet: data.site_internet || '',
                            contact_telephone: data.contact_telephone || '',
                            contact_mail: data.contact_mail || ''
                        };
                        globalCoordinates[index].properties = updatedProps;
                        // Si lat/lon ont changé, mettre à jour également
                        if (typeof data.latitude !== 'undefined') globalCoordinates[index].latitude = Number(data.latitude);
                        if (typeof data.longitude !== 'undefined') globalCoordinates[index].longitude = Number(data.longitude);

                        localStorage.setItem('mapCoordinates', JSON.stringify(globalCoordinates));

                        // Mettre à jour le marqueur existant
                        const newKey = getCoordKey(globalCoordinates[index]);
                        if (newKey !== oldKey) {
                            // Identité modifiée: supprimer ancien marqueur et en créer un nouveau
                            const oldMarker = markersByKey.get(oldKey);
                            if (oldMarker) { map.removeLayer(oldMarker); markersByKey.delete(oldKey); }
                            const m = L.marker([globalCoordinates[index].latitude, globalCoordinates[index].longitude]).addTo(map);
                            m.bindPopup(buildPopupHtml(updatedProps));
                            markersByKey.set(newKey, m);
                        } else {
                            const marker = markersByKey.get(newKey);
                            if (marker) marker.setPopupContent(buildPopupHtml(updatedProps));
                        }
                        close();
                    } else {
                        console.error('Erreur modification:', res && res.message);
                    }
                })
                .catch(err => { console.error('Erreur modification:', err); });
            });
        }

        // Popup de confirmation de suppression
        function deletePoint(index) {
            if (index < 0 || index >= globalCoordinates.length) return;
            const coord = globalCoordinates[index];
            const name = (coord.properties && (coord.properties.nom_complet || coord.properties['Nom complet'])) || '';

            const modal = document.createElement('div');
            modal.className = 'fixed inset-0 bg-black/50 flex items-center justify-center z-[9999]';
            modal.innerHTML = `
                <div class="bg-white rounded-lg w-full max-w-md p-6 shadow-2xl">
                    <div class="text-center">
                        <div class="mx-auto flex items-center justify-center h-12 w-12 rounded-full bg-red-100 mb-4">
                            <i class="fas fa-exclamation-triangle text-red-600 text-xl"></i>
                        </div>
                        <h3 class="text-lg font-semibold text-gray-800 mb-2">Confirmer la suppression</h3>
                        <p class="text-gray-600 mb-6">Supprimer l'organisation <span class="font-semibold">${name}</span> ?</p>
                        <div class="flex gap-3">
                            <button id="btn-confirm-delete" class="flex-1 bg-red-600 hover:bg-red-700 text-white py-2 rounded">Supprimer</button>
                            <button data-close class="flex-1 bg-gray-200 hover:bg-gray-300 text-gray-800 py-2 rounded">Annuler</button>
                        </div>
                    </div>
                </div>
            `;
            document.body.appendChild(modal);

            function close() { modal.remove(); }
            modal.addEventListener('click', (e) => { if (e.target === modal || e.target.hasAttribute('data-close')) close(); });

            document.getElementById('btn-confirm-delete').addEventListener('click', function() {
                fetch('delete_organisation.php', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify({ nom_complet: name })
                })
                .then(r => r.json())
                .then(res => {
                    if (res && res.success) {
                        const oldCoord = globalCoordinates[index];
                        const key = getCoordKey(oldCoord);
                        const marker = markersByKey.get(key);
                        if (marker) { map.removeLayer(marker); markersByKey.delete(key); }
                        // Retirer du tableau
                        globalCoordinates.splice(index, 1);
                        localStorage.setItem('mapCoordinates', JSON.stringify(globalCoordinates));
                        close();
                        map.closePopup();
                    } else {
                        console.error('Erreur suppression:', res && res.message);
                    }
                })
                .catch(err => { console.error('Erreur suppression:', err); });
            });
        }
    </script>
</body>
</html> 