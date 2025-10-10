function createReadOnlyPopup(coord) {
    return `
        <div class="p-2">
            <h3 class="font-bold mb-2">${(coord.properties && (coord.properties['Nom complet'] || coord.properties.nom_complet)) || ''}</h3>
            <p><strong>Type:</strong> ${(coord.properties && (coord.properties['Type de structure'] || coord.properties.type_structure)) || ''}</p>
            <p><strong>Département:</strong> ${(coord.properties && (coord.properties['Département'] || coord.properties.departement)) || ''}</p>
            <p><strong>Localités d'intervention:</strong> ${(coord.properties && (coord.properties["Localités d'intervention"] || coord.properties.localites_intervention)) || ''}</p>
            <p><strong>Adresse:</strong> ${(coord.properties && (coord.properties['Adresse'] || coord.properties.adresse)) || ''}</p>
            <p><strong>Site web:</strong> ${coord.properties && (coord.properties['Site internet'] || coord.properties.site_internet) ? `<a href="${coord.properties['Site internet'] || coord.properties.site_internet}" target="_blank">${coord.properties['Site internet'] || coord.properties.site_internet}</a>` : ''}</p>
            <p><strong>Téléphone:</strong> ${(coord.properties && (coord.properties['Contact téléphone'] || coord.properties.contact_telephone)) || ''}</p>
            <p><strong>Mail:</strong> ${(coord.properties && (coord.properties['Contact mail'] || coord.properties.contact_mail)) || ''}</p>
        </div>
    `;
}

function addMarker(coord) {
    const marker = L.marker([coord.latitude, coord.longitude]).addTo(map);
    marker.bindPopup(createReadOnlyPopup(coord));
    return marker;
}

function clearAllMarkers() {
    map.eachLayer((layer) => {
        if (layer instanceof L.Marker) {
            map.removeLayer(layer);
        }
    });
}

// Fonction pour nettoyer complètement la carte
function cleanMap() {
    // Supprimer tous les marqueurs
    clearAllMarkers();
    
    // Réinitialiser la vue de la carte
    map.setView([14.45, -14.45], 6);
    
    console.log('Carte nettoyée avec succès');
}

// Afficher depuis un tableau de coordonnées { latitude, longitude, properties }
function displayCoordinatesArray(coords) {
    if (!Array.isArray(coords)) return;
    clearAllMarkers();
    coords.forEach(c => {
        if (typeof c.latitude === 'number' && typeof c.longitude === 'number') {
            addMarker(c);
        }
    });
}

function displayMarkers(features) {
    features.forEach(feature => {
        if (
            feature.geometry &&
            feature.geometry.type === 'Point' &&
            Array.isArray(feature.geometry.coordinates)
        ) {
            const latitude = feature.geometry.coordinates[1];
            const longitude = feature.geometry.coordinates[0];
            addMarker({
                latitude,
                longitude,
                properties: feature.properties
            });
        }
    });
}

// Chargement initial - priorité localStorage, sinon fallback API
document.addEventListener('DOMContentLoaded', function() {
    try {
        const stored = localStorage.getItem('mapCoordinates');
        if (stored) {
            const coords = JSON.parse(stored);
            if (Array.isArray(coords) && coords.length > 0) {
                displayCoordinatesArray(coords);
                window.allFeatures = coords; // pour la recherche éventuelle
                return;
            }
        }
    } catch (e) {
        console.warn('Lecture localStorage échouée:', e);
    }

    // Fallback: charger depuis l'API si pas de données locales
    fetch('get_organisations_coordinates.php')
        .then(response => response.json())
        .then(data => {
            if (data && data.success && Array.isArray(data.coordinates)) {
                displayCoordinatesArray(data.coordinates);
                window.allFeatures = data.coordinates;
            }
        })
        .catch(() => {});
});

// Synchronisation temps réel: écouter les changements de localStorage
window.addEventListener('storage', function(e) {
    if (e.key === 'mapCoordinates') {
        try {
            const coords = JSON.parse(e.newValue || '[]');
            displayCoordinatesArray(coords);
            window.allFeatures = coords;
            console.log('Index synchronisé depuis localStorage');
        } catch (err) {
            console.warn('Synchronisation échouée:', err);
        }
    }
});

function enableSearchWhenReady() {
    console.log("Vérification du chargement des données...", window.allFeatures);
    if (window.allFeatures && Array.isArray(window.allFeatures) && window.allFeatures.length > 0) {
        searchBtn.disabled = false;
        noResultsMessage.classList.add("hidden");
        console.log("Bouton activé !");
    } else {
        setTimeout(enableSearchWhenReady, 200);
    }
}
