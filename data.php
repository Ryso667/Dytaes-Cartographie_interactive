<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestion des données - Dystaes</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css"/>

    <style>
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap');
        
        * {
            font-family: 'Inter', sans-serif;
        }
        
        .gradient-bg {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        }
        
        .glass-effect {
            background: rgba(255, 255, 255, 0.1);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.2);
        }
        
        .card-hover {
            transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
        }
        
        .card-hover:hover {
            transform: translateY(-8px) scale(1.02);
            box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.25);
        }
        
        .upload-zone {
            transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
            background: linear-gradient(135deg, #f8fafc 0%, #e2e8f0 100%);
            border: 2px dashed #cbd5e1;
        }
        
        .upload-zone:hover {
            transform: translateY(-4px);
            border-color: #667eea;
            background: linear-gradient(135deg, #f1f5f9 0%, #e2e8f0 100%);
            box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.1), 0 10px 10px -5px rgba(0, 0, 0, 0.04);
        }
        
        .upload-zone.dragover {
            border-color: #667eea;
            background: linear-gradient(135deg, #eff6ff 0%, #dbeafe 100%);
            transform: scale(1.02);
        }
        
        .button-primary {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            position: relative;
            overflow: hidden;
        }
        
        .button-primary::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.2), transparent);
            transition: left 0.5s;
        }
        
        .button-primary:hover::before {
            left: 100%;
        }
        
        .button-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.1), 0 10px 10px -5px rgba(0, 0, 0, 0.04);
        }
        
        .button-secondary {
            background: linear-gradient(135deg, #fbbf24 0%, #f59e0b 100%);
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        }
        
        .button-secondary:hover {
            transform: translateY(-2px);
            box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.1), 0 10px 10px -5px rgba(0, 0, 0, 0.04);
        }
        
        .button-success {
            background: linear-gradient(135deg, #10b981 0%, #059669 100%);
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        }
        
        .button-success:hover {
            transform: translateY(-2px);
            box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.1), 0 10px 10px -5px rgba(0, 0, 0, 0.04);
        }
        

        
        .message-animation {
            animation: slideInUp 0.5s cubic-bezier(0.4, 0, 0.2, 1);
        }
        
        @keyframes slideInUp {
            from {
                transform: translateY(20px);
                opacity: 0;
            }
            to {
                transform: translateY(0);
                opacity: 1;
            }
        }
        
        .pulse-animation {
            animation: pulse 2s cubic-bezier(0.4, 0, 0.6, 1) infinite;
        }
        
        @keyframes pulse {
            0%, 100% {
                opacity: 1;
            }
            50% {
                opacity: .5;
            }
        }
        
        .floating-animation {
            animation: floating 3s ease-in-out infinite;
        }
        
        @keyframes floating {
            0% { transform: translateY(0px); }
            50% { transform: translateY(-10px); }
            100% { transform: translateY(0px); }
        }
        
        .custom-scrollbar::-webkit-scrollbar {
            width: 6px;
        }
        
        .custom-scrollbar::-webkit-scrollbar-track {
            background: #f1f5f9;
            border-radius: 3px;
        }
        
        .custom-scrollbar::-webkit-scrollbar-thumb {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            border-radius: 3px;
        }
        
        .custom-scrollbar::-webkit-scrollbar-thumb:hover {
            background: linear-gradient(135deg, #5a67d8 0%, #6b46c1 100%);
        }
        
        .icon-glow {
            filter: drop-shadow(0 0 8px rgba(102, 126, 234, 0.6));
        }
        
        .text-gradient {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }
        
        .stats-card {
            background: linear-gradient(135deg, rgba(255, 255, 255, 0.9) 0%, rgba(255, 255, 255, 0.7) 100%);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.2);
        }
    </style>
</head>
<body class="bg-gradient-to-br from-slate-50 via-blue-50 to-indigo-100 min-h-screen">
   

    <main class="flex flex-1">
        <!-- Sidebar -->
        <aside class="w-80 bg-[#f5f7eb] p-6 border-r border-gray-200 flex flex-col items-center shadow-lg">
        <h2 class="text-4xl font-light text-gray-800 mb-8">Gestion des données</h2>
            <a href="admin.php" class="w-full mb-4 py-3 px-4 rounded border border-[#bfcba8] bg-[#dde4bb] text-lg font-normal text-gray-800 hover:bg-[#c3d69b] transition text-center">Accueil</a>
            <a href="admin_filters.php" class="w-full mb-4 py-3 px-4 rounded border border-[#bfcba8] bg-[#dde4bb] text-lg font-normal text-gray-800 hover:bg-[#c3d69b] transition text-center">Gestion des filtres</a>
            <a href="data.php" class="w-full mb-4 py-3 px-4 rounded border border-[#bfcba8] bg-[#c3d69b] text-lg font-bold text-[#43773B] shadow-md transition text-center">Gestion des données</a>
        </aside>

        <!-- Contenu principal -->
        <section class="flex-1 p-8 overflow-y-auto custom-scrollbar">
            <div class="max-w-6xl mx-auto">

                <!-- Zone d'import principale -->
                <div class="bg-white rounded-3xl shadow-2xl p-8 mb-8 card-hover">
                    <div class="text-center mb-8">
                        <div class="w-20 h-20 bg-gradient-to-br from-blue-500 to-purple-600 rounded-2xl flex items-center justify-center mx-auto mb-4 shadow-lg">
                            <i class="fas fa-cloud-upload-alt text-white text-3xl floating-animation"></i>
                        </div>
                        <h2 class="text-3xl font-bold text-gray-800 mb-2">Import de données</h2>
                        <p class="text-gray-600">Glissez-déposez votre fichier Excel ou cliquez pour sélectionner</p>
                    </div>

                    <!-- Zone de dépôt de fichier Excel -->
                    <form id="upload-form" action="import_organisations_improved.php" method="post" enctype="multipart/form-data" class="w-full">
                        <label for="excel-file" class="upload-zone flex flex-col items-center justify-center rounded-2xl p-12 cursor-pointer">
                            <div class="w-24 h-24 bg-gradient-to-br from-blue-100 to-purple-100 rounded-2xl flex items-center justify-center mb-6 shadow-lg">
                                <i class="fas fa-file-excel text-4xl text-blue-600 icon-glow"></i>
                            </div>
                            <span id="upload-text" class="text-xl text-gray-700 text-center font-medium mb-2">Déposez votre fichier Excel ici</span>
                            <p class="text-gray-500 text-center">Formats supportés : .xlsx, .xls</p>
                            <input id="excel-file" name="excel-file" type="file" accept=".xlsx,.xls" class="hidden" />
                        </label>
                        
                        <!-- Bouton d'import -->
                        <div class="mt-8">
                            <button id="import-btn" type="button" class="button-primary w-full px-8 py-4 text-white rounded-2xl font-semibold text-lg shadow-lg disabled:opacity-50 disabled:cursor-not-allowed">
                                <i class="fas fa-upload mr-3"></i>Importer en base de données
                            </button>
                        </div>
                        
                        <!-- Message de statut (toast) -->
                        <div id="message" role="alert" aria-live="polite" tabindex="-1" class="hidden fixed top-4 right-4 z-50 px-5 py-4 rounded-xl shadow-xl message-animation"></div>
                    </form>
                </div>

                <!-- Section des templates -->
                <div class="bg-white rounded-3xl shadow-2xl p-8 mb-8 card-hover">
                    <div class="text-center mb-8">
                        <div class="w-16 h-16 bg-gradient-to-br from-green-500 to-teal-600 rounded-2xl flex items-center justify-center mx-auto mb-4 shadow-lg">
                            <i class="fas fa-download text-white text-2xl"></i>
                        </div>
                        <h2 class="text-2xl font-bold text-gray-800 mb-2">Templates disponibles</h2>
                        <p class="text-gray-600">Téléchargez nos modèles pour faciliter la préparation de vos données</p>
                    </div>
                    
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <button id="download-template-vide" class="w-full px-8 py-4 bg-amber-100 hover:bg-amber-200 text-amber-800 border border-amber-300 rounded-2xl font-semibold text-lg shadow-lg hover:shadow-xl transition-all duration-300">
                            <i class="fas fa-file-plus mr-3"></i>Template vide
                        </button>
                        <button id="download-exemple-template" class="w-full px-8 py-4 bg-amber-100 hover:bg-amber-200 text-amber-800 border border-amber-300 rounded-2xl font-semibold text-lg shadow-lg hover:shadow-xl transition-all duration-300">
                            <i class="fas fa-file-alt mr-3"></i>Exemple template
                        </button>
                    </div>
                </div>

                <!-- Section de visualisation -->
                <div class="bg-white rounded-3xl shadow-2xl p-8 card-hover">
                    <div class="text-center mb-8">
                        <div class="w-16 h-16 bg-gradient-to-br from-purple-500 to-pink-600 rounded-2xl flex items-center justify-center mx-auto mb-4 shadow-lg">
                            <i class="fas fa-map-marked-alt text-white text-2xl"></i>
                        </div>
                        <h2 class="text-2xl font-bold text-gray-800 mb-2">Visualisation sur carte</h2>
                        <p class="text-gray-600">Chargez vos données importées pour les visualiser sur la carte interactive</p>
                    </div>
                    
                    <button id="load-coordinates-btn" class="button-success w-full px-8 py-4 text-white rounded-2xl font-semibold text-lg shadow-lg hover:shadow-xl transition-all duration-300">
                        <i class="fas fa-map-marker-alt mr-3"></i>Charger les coordonnées sur la carte
                    </button>
                    

                </div>
            </div>
        </section>
    </main>

    <script>

        
        const input = document.getElementById('excel-file');
        const text = document.getElementById('upload-text');
        const message = document.getElementById('message');
        let fileLoaded = false;
        
        // Affiche un toast garanti visible en haut à droite, puis l'enlève
        function showToast(htmlContent, type = 'success', durationMs = 9000) {
            const toast = document.createElement('div');
            const base = 'fixed top-4 right-4 px-5 py-4 rounded-xl shadow-xl text-white text-sm md:text-base z-[9999] message-animation';
            const bg = type === 'success' ? 'bg-green-600' : type === 'error' ? 'bg-red-600' : 'bg-blue-600';
            toast.className = base + ' ' + bg;
            toast.innerHTML = htmlContent;
            document.body.appendChild(toast);
            // Accessibilité
            toast.setAttribute('role', 'alert');
            toast.setAttribute('aria-live', 'polite');
            toast.tabIndex = -1;
            toast.focus({ preventScroll: true });
            setTimeout(() => {
                toast.remove();
            }, durationMs);
        }
        
        // Animation d'entrée des cartes
        const observerOptions = {
            threshold: 0.1,
            rootMargin: '0px 0px -50px 0px'
        };
        
        const observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.style.opacity = '1';
                    entry.target.style.transform = 'translateY(0)';
                }
            });
        }, observerOptions);
        
        document.querySelectorAll('.card-hover').forEach(card => {
            card.style.opacity = '0';
            card.style.transform = 'translateY(30px)';
            card.style.transition = 'all 0.6s cubic-bezier(0.4, 0, 0.2, 1)';
            observer.observe(card);
        });
        
        input.addEventListener('change', function(e) {
            if (input.files.length > 0) {
                text.textContent = 'Fichier chargé : ' + input.files[0].name;
                fileLoaded = true;
                message.classList.add('hidden');
                
                // Ajouter une animation de succès
                const uploadZone = document.querySelector('.upload-zone');
                uploadZone.style.borderColor = '#10b981';
                uploadZone.style.background = 'linear-gradient(135deg, #f0fdf4 0%, #dcfce7 100%)';
                
                setTimeout(() => {
                    uploadZone.style.borderColor = '#cbd5e1';
                    uploadZone.style.background = 'linear-gradient(135deg, #f8fafc 0%, #e2e8f0 100%)';
                }, 2000);
            } else {
                text.textContent = 'Déposez votre fichier Excel ici';
                fileLoaded = false;
            }
        });
        
        // Drag & drop feedback amélioré
        const label = document.querySelector('label[for="excel-file"]');
        
        label.addEventListener('dragover', (e) => {
            e.preventDefault();
            label.classList.add('dragover');
        });
        
        label.addEventListener('dragleave', (e) => {
            e.preventDefault();
            label.classList.remove('dragover');
        });
        
        label.addEventListener('drop', (e) => {
            e.preventDefault();
            label.classList.remove('dragover');
            input.files = e.dataTransfer.files;
            input.dispatchEvent(new Event('change'));
        });
        
        // Gestionnaires pour les boutons de téléchargement
        document.getElementById('download-template-vide').addEventListener('click', function() {
            const link = document.createElement('a');
            link.href = 'assets/Template_vide.xlsx';
            link.download = 'Template_vide.xlsx';
            document.body.appendChild(link);
            link.click();
            document.body.removeChild(link);
            
            // Animation de succès
            this.innerHTML = '<i class="fas fa-check mr-3"></i>Téléchargé !';
            this.style.background = 'linear-gradient(135deg, #10b981 0%, #059669 100%)';
            setTimeout(() => {
                this.innerHTML = '<i class="fas fa-file-plus mr-3"></i>Template vide';
                this.style.background = 'linear-gradient(135deg, #fbbf24 0%, #f59e0b 100%)';
            }, 2000);
        });
        
        document.getElementById('download-exemple-template').addEventListener('click', function() {
            const link = document.createElement('a');
            link.href = 'assets/EXEMPLE_Template.xlsx';
            link.download = 'EXEMPLE_Template.xlsx';
            document.body.appendChild(link);
            link.click();
            document.body.removeChild(link);
            
            // Animation de succès
            this.innerHTML = '<i class="fas fa-check mr-3"></i>Téléchargé !';
            this.style.background = 'linear-gradient(135deg, #10b981 0%, #059669 100%)';
            setTimeout(() => {
                this.innerHTML = '<i class="fas fa-file-alt mr-3"></i>Exemple template';
                this.style.background = 'linear-gradient(135deg, #fbbf24 0%, #f59e0b 100%)';
            }, 2000);
        });
        
        // Gestionnaire pour le bouton d'import
        document.getElementById('import-btn').addEventListener('click', function() {
            if (!fileLoaded) {
                message.textContent = "Veuillez d'abord charger un fichier Excel.";
                message.className = 'mt-6 px-6 py-4 text-center rounded-2xl border border-red-300 bg-red-50 text-red-700 message-animation';
                message.classList.remove('hidden');
                setTimeout(() => { message.classList.add('hidden'); }, 4000);
                return;
            }
            
            // Désactiver le bouton pendant l'import
            const importBtn = document.getElementById('import-btn');
            importBtn.disabled = true;
            importBtn.innerHTML = '<i class="fas fa-spinner fa-spin mr-3"></i>Import en cours...';
            
            // Afficher le message de chargement
            message.textContent = 'Import en cours...';
            message.className = 'mt-6 px-6 py-4 text-center rounded-2xl border border-blue-300 bg-blue-50 text-blue-700 message-animation';
            message.classList.remove('hidden');
            
            // Préparer les données pour l'import
            const formData = new FormData(document.getElementById('upload-form'));
            
            // Effectuer l'import
            fetch('import_organisations_improved.php', {
                method: 'POST',
                body: formData
            })
            .then(response => response.json())
            .then(data => {
                // Masquer l'ancien message inline si visible
                message.classList.add('hidden');

                if (data.success) {
                    showToast('Importation réussite', 'success', 9000);
                } else {
                    showToast(data.message || 'Erreur lors de l\'import', 'error', 6000);
                }
            })
            .catch(error => {
                console.error('Erreur:', error);
                // Masquer l'ancien message inline
                message.classList.add('hidden');
                showToast('Erreur lors de l\'import.', 'error', 6000);
            })
            .finally(() => {
                // Réactiver le bouton
                importBtn.disabled = false;
                importBtn.innerHTML = '<i class="fas fa-upload mr-3"></i>Importer en base de données';
            });
        });
        
        // Gestionnaire pour le bouton de chargement des coordonnées
        document.getElementById('load-coordinates-btn').addEventListener('click', function() {
            // Animation de chargement
            this.innerHTML = '<i class="fas fa-spinner fa-spin mr-3"></i>Chargement...';
            this.disabled = true;
            
            fetch('get_organisations_coordinates.php')
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        // Stocker les coordonnées dans le localStorage pour les utiliser dans admin.php
                        localStorage.setItem('mapCoordinates', JSON.stringify(data.coordinates));
                        // Rediriger vers admin.php
                        window.location.href = 'admin.php';
                    } else {
                        message.textContent = data.message;
                        message.className = 'mt-6 px-6 py-4 text-center rounded-2xl border border-red-300 bg-red-50 text-red-700 message-animation';
                        message.classList.remove('hidden');
                        setTimeout(() => { message.classList.add('hidden'); }, 4000);
                    }
                    
                    // Réactiver le bouton
                    this.innerHTML = '<i class="fas fa-map-marker-alt mr-3"></i>Charger les coordonnées sur la carte';
                    this.disabled = false;
                })
                .catch(error => {
                    console.error('Erreur:', error);
                    message.textContent = 'Erreur lors du chargement des coordonnées';
                    message.className = 'mt-6 px-6 py-4 text-center rounded-2xl border border-red-300 bg-red-50 text-red-700 message-animation';
                    message.classList.remove('hidden');
                    setTimeout(() => { message.classList.add('hidden'); }, 4000);
                    
                    // Réactiver le bouton
                    this.innerHTML = '<i class="fas fa-map-marker-alt mr-3"></i>Charger les coordonnées sur la carte';
                    this.disabled = false;
                });
        });


    </script>
</body>
</html> 