<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Statistiques - Dystaes</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css"
     integrity="sha256-p4NxAoJBhIIN+hmNHrzRCf9tD/miZyoHS5obTRR9BMY=" crossorigin=""/>
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"
     integrity="sha256-20nQCchB9co0qIjJZRGuk2/Z9VM+kNiyxNV1lvTlZBo=" crossorigin=""></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css"/>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>
<body class="bg-gray-100 min-h-screen flex flex-col">
    <main class="flex-grow flex flex-col md:flex-row bg-gray-100">
    <!-- Sidebar -->
    <aside class="w-full md:w-80 bg-[#f5f7eb] p-6 border-r border-gray-200 flex flex-col items-center">
        <h2 class="text-4xl font-light text-gray-800 mb-8">Statistiques</h2>
        <a href="admin.php" class="w-full mb-4 py-3 px-4 rounded border border-[#bfcba8] bg-[#dde4bb] text-lg font-normal text-gray-800 hover:bg-[#c3d69b] transition text-center">Accueil</a>
        <a href="admin_filters.php" class="w-full mb-4 py-3 px-4 rounded border border-[#bfcba8] bg-[#dde4bb] text-lg font-normal text-gray-800 hover:bg-[#c3d69b] transition text-center">Gestion des filtres</a>
        <a href="data.php" class="w-full mb-4 py-3 px-4 rounded border border-[#bfcba8] bg-[#dde4bb] text-lg font-normal text-gray-800 hover:bg-[#c3d69b] transition text-center">Gestion des données</a>
    </aside>
    
    
    <script src="stats.js"></script>
    
</body>
</html>
