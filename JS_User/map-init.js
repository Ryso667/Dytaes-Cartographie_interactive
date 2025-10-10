// Initialisation de la carte pour index.html
var map = L.map('map').setView([14.45, -14.45], 6);

// Couche Plan (OpenStreetMap)
var planLayer = L.tileLayer('https://tile.openstreetmap.org/{z}/{x}/{y}.png', {
    maxZoom: 19,
    attribution: '&copy; <a href="http://www.openstreetmap.org/copyright">OpenStreetMap</a>'
});

// Couche Satellite (Esri World Imagery)
var satelliteLayer = L.tileLayer('https://server.arcgisonline.com/ArcGIS/rest/services/World_Imagery/MapServer/tile/{z}/{y}/{x}', {
    maxZoom: 19,
    attribution: 'Tiles &copy; Esri &mdash; Source: Esri, i-cubed, USDA, USGS, AEX, GeoEye, Getmapping, Aerogrid, IGN, IGP, UPR-EGP, and the GIS User Community'
});

// Ajout de la couche Plan par défaut
planLayer.addTo(map);

// Gestion des boutons
const btnPlan = document.getElementById('btn-plan');
const btnSatellite = document.getElementById('btn-satellite');

function setActiveButton(activeBtn, inactiveBtn) {
    activeBtn.classList.add('bg-green-700', 'text-white');
    activeBtn.classList.remove('bg-white', 'text-black', 'bg-gray-100');
    inactiveBtn.classList.add('bg-white', 'text-black');
    inactiveBtn.classList.remove('bg-green-700', 'text-white', 'bg-gray-100');
}

// Initial state
setActiveButton(btnPlan, btnSatellite);

btnPlan.addEventListener('click', function() {
    if (!map.hasLayer(planLayer)) {
        map.removeLayer(satelliteLayer);
        planLayer.addTo(map);
        setActiveButton(btnPlan, btnSatellite);
    }
});

btnSatellite.addEventListener('click', function() {
    if (!map.hasLayer(satelliteLayer)) {
        map.removeLayer(planLayer);
        satelliteLayer.addTo(map);
        setActiveButton(btnSatellite, btnPlan);
    }
});

