# Système d'import des organisations

## Installation

1. **Installer Composer** (si pas déjà installé) :
   ```bash
   # Sur macOS avec Homebrew
   brew install composer
   
   # Ou télécharger depuis https://getcomposer.org/
   ```

2. **Installer les dépendances PHP** :
   ```bash
   composer install
   ```

## Utilisation

### 1. Préparer le fichier Excel

Le fichier Excel doit contenir une première ligne avec les en-têtes des colonnes. Le système reconnaît automatiquement les colonnes suivantes :

**Colonnes reconnues :**
- **Nom complet** (obligatoire) : nom de l'organisation
- **Type de structure** : type d'organisation
- **Département** : département/région
- **Adresse** : adresse physique
- **Localités d'intervention** : zones d'intervention
- **Longitude** : coordonnée longitude (format décimal)
- **Latitude** : coordonnée latitude (format décimal)
- **Contact mail** : adresse email
- **Site internet** : URL du site web
- **Contact téléphone** : numéro de téléphone

**Exemples d'en-têtes reconnus :**
- `nom complet`, `nom`, `nom_organisation`, `organisation`
- `type de structure`, `type structure`, `type`, `catégorie`
- `département`, `departement`, `region`, `région`
- `longitude`, `long`, `lon`, `coord_x`
- `latitude`, `lat`, `coord_y`

### 2. Importer le fichier

1. Aller sur la page `data.php`
2. Glisser-déposer le fichier Excel dans la zone de dépôt
3. Cliquer sur "Importer en base de données"
4. Le système traite le fichier et affiche le résultat

### 3. Afficher sur la carte

1. Après l'import, cliquer sur "Charger les coordonnées sur la carte"
2. Redirection automatique vers `admin.php` avec les marqueurs affichés

## Fonctionnalités

- **Mapping automatique** : Reconnaissance intelligente des colonnes
- **Gestion des doublons** : Mise à jour automatique si l'organisation existe déjà
- **Validation des données** : Vérification des coordonnées et données obligatoires
- **Gestion des erreurs** : Rapport détaillé des problèmes rencontrés
- **Support multi-format** : Fichiers .xlsx et .xls

## Structure de la base de données

La table `organisation` doit avoir la structure suivante :

```sql
CREATE TABLE `organisation` (
  `id_organisation` bigint UNSIGNED NOT NULL AUTO_INCREMENT,
  `nom_complet` varchar(255) NOT NULL,
  `type_structure` varchar(100) DEFAULT NULL,
  `departement` varchar(100) DEFAULT NULL,
  `adresse` text,
  `localites_intervention` text,
  `longitude` decimal(10,7) DEFAULT NULL,
  `latitude` decimal(10,7) DEFAULT NULL,
  `contact_mail` varchar(255) DEFAULT NULL,
  `site_internet` varchar(255) DEFAULT NULL,
  `contact_telephone` varchar(50) DEFAULT NULL,
  PRIMARY KEY (`id_organisation`),
  UNIQUE KEY `uk_nom_complet` (`nom_complet`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
```

## Fichiers du système

- `import_organisations.php` : Logique d'import des fichiers Excel
- `get_organisations_coordinates.php` : Récupération des coordonnées pour la carte
- `Connect.php` : Configuration de la connexion à la base de données
- `data.php` : Interface utilisateur pour l'import
- `admin.php` : Affichage de la carte avec les marqueurs

## Dépannage

### Erreur "Class 'PhpOffice\PhpSpreadsheet\IOFactory' not found"
- Vérifier que Composer est installé
- Exécuter `composer install` dans le répertoire du projet

### Erreur de connexion à la base de données
- Vérifier les paramètres dans `Connect.php`
- S'assurer que MySQL est démarré
- Vérifier que la base `Dytaes_db` existe

### Fichier non reconnu
- Vérifier l'extension du fichier (.xlsx ou .xls)
- S'assurer que le fichier n'est pas corrompu
- Vérifier que la première ligne contient des en-têtes 