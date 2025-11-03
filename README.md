# YAMO - Gestion de Caisse Régie

## 🚀 Installation Rapide

### **Problème de base de données résolu ! ✅**

Si vous rencontrez une erreur de connexion à la base de données, consultez :
- **📖 Guide d'installation complet :** [`GUIDE_INSTALLATION_COMPLET.md`](./GUIDE_INSTALLATION_COMPLET.md)
- **🔧 Guide de résolution d'erreurs :** [`GUIDE_RESOLUTION_ERREURS_BDD.md`](./GUIDE_RESOLUTION_ERREURS_BDD.md)
- **🧪 Test de connexion :** `test_connexion.php`

### **Installation en 3 étapes :**

1. **Installer PostgreSQL :**
   ```bash
   sudo apt install postgresql postgresql-contrib
   sudo systemctl start postgresql
   ```

2. **Configurer la base :**
   ```bash
   sudo -u postgres psql -c "\i install/create_database.sql"
   sudo -u postgres psql -c "\c caisse_regie caisse_user"
   sudo -u postgres psql -c "\i database/schema.sql"
   ```

3. **Configurer l'application :**
   ```bash
   cp config/config_example.php config/config_local.php
   # Éditer config_local.php avec vos paramètres
   ```

---

## 📋 Description du Projet

YAMO est une application web moderne de gestion de caisse régie développée en **PHP/PostgreSQL**. Elle offre une solution complète pour la gestion financière des entreprises, avec une interface utilisateur intuitive et des fonctionnalités professionnelles.

### 🎯 Objectif Principal

Faciliter la gestion financière quotidienne en fournissant un outil unifié pour :
- 📊 **Suivi des transactions bancaires**
- 🛒 **Gestion des achats et des dépenses**  
- 🏪 **Gestion des ventes et des revenus**
- 👥 **Administration des tiers (clients/fournisseurs)**
- 📁 **Gestion documentaire (factures, devis, etc.)**
- 📈 **Rapports et statistiques financières**

---

## 🏗️ Architecture Technique

### Stack Technologique

| Composant | Technologie | Version | Rôle |
|-----------|-------------|---------|------|
| **Backend** | PHP | 7.4+ | Logique métier et APIs |
| **Base de données** | PostgreSQL | 12+ | Stockage des données |
| **Frontend** | JavaScript ES6+ | - | Interface utilisateur dynamique |
| **CSS Framework** | Tailwind CSS | 2.2.19 | Design moderne et responsive |
| **Graphiques** | Chart.js | 3.x | Visualisation des données |
| **Documents** | jsPDF | 2.5.1 | Génération PDF |
| **Tableurs** | SheetJS | 0.18.5 | Export Excel |
| **Icônes** | Font Awesome | 6.4.0 | Interface utilisateur |

### 🎨 Design Pattern

- **Architecture MVC** - Séparation claire entre modèles, vues et contrôleurs
- **API RESTful** - Endpoints standardisés pour les opérations CRUD
- **Single Page Application (SPA)** - Interface dynamique sans rechargement
- **Responsive Design** - Compatible desktop, tablette et mobile

---

## 📂 Structure du Projet

```
YAMO/
├── 📄 index.php                 # Interface utilisateur principale
├── 📄 README.md                 # Documentation du projet
├── 📄 LICENSE                   # Licence MIT
├── 📄 .gitignore               # Exclusions Git
├── 📄 DEPLOYMENT.md            # Guide de déploiement
├── 📁 api/                     # APIs REST (Backend)
│   ├── 🏦 transactions.php       # Gestion des transactions bancaires
│   ├── 📄 pieces_tresorerie.php # Documents commerciaux (achats/ventes)
│   ├── 👥 tiers.php            # Gestion des tiers (clients/fournisseurs)
│   ├── 💰 comptes.php          # Comptes bancaires
│   ├── 📁 categories.php       # Catégories de produits/services
│   ├── 📄 suppliers.php        # Fournisseurs spécialisés
│   ├── 📄 settings.php         # Configuration système
│   ├── 📁 upload_document.php  # Upload de documents
│   ├── 📁 delete_document.php  # Suppression de documents
│   └── 📁 download_document.php # Téléchargement de documents
├── 📁 classes/                 # Classes PHP (Modèles)
│   ├── 🗄️ Database.php          # Singleton de connexion DB
│   ├── 💳 Transaction.php      # Modèle transaction bancaire
│   ├── 👥 Tiers.php            # Modèle tiers
│   └── 💰 Compte.php           # Modèle compte bancaire
├── 📁 config/                  # Configuration
│   ├── 🔧 config_example.php   # Modèle de configuration
│   └── 🗄️ database.php         # Paramètres base de données
├── 📁 includes/                # Fonctions utilitaires
│   └── 🛠️ helpers.php          # Fonctions d'aide
├── 📁 install/                 # Installation et déploiement
│   ├── 🗄️ create_database.sql  # Script création DB
│   ├── 🔧 check_requirements.php # Vérification prérequis
│   ├── ⚙️ setup_postgresql.sql # Configuration PostgreSQL
│   ├── 🚀 install.bat          # Installation Windows
│   └── 🚀 start_server.bat     # Démarrage Windows
├── 📁 js/                      # JavaScript Frontend
│   ├── 🎯 main.js             # Script principal de l'application
│   └── 📁 purchases/          # Module gestion des achats
│       ├── 🛒 purchases-save.js     # Sauvegarde des achats
│       ├── 🗃️ purchases-data.js     # Gestion des données achats
│       ├── 🧮 purchases-validation.js # Validation des formulaires
│       ├── 🧭 purchases-navigation.js # Navigation du module
│       ├── 🖼️ purchases-modal.js     # Interface modale
│       └── 📊 purchases-index.js     # Page d'index du module
└── 📁 logs/                   # Fichiers de logs (généré automatiquement)
```

---

## 🚀 Installation et Configuration

### Prérequis Système

**Serveur Web :**
- PHP >= 7.4 avec extensions :
  - `pdo_pgsql` (connexion PostgreSQL)
  - `json` (manipulation JSON)
  - `mbstring` (encodage chaînes)
  - `curl` (requêtes HTTP)
  - `openssl` (sécurité)

**Base de Données :**
- PostgreSQL >= 12
- Extensions : `uuid-ossp` (identifiants uniques)

**Outils Recommandés :**
- Apache 2.4+ ou Nginx 1.18+
- Composer (gestion des dépendances PHP)
- Git (versioning)

### 📥 Installation Détaillée

#### 1. Configuration de la Base de Données

```sql
-- Se connecter à PostgreSQL
psql -U postgres

-- Créer la base de données
CREATE DATABASE yamo_db;

-- Créer un utilisateur dédié (optionnel mais recommandé)
CREATE USER yamo_user WITH PASSWORD 'mot_de_passe_securise';
GRANT ALL PRIVILEGES ON DATABASE yamo_db TO yamo_user;

-- Se connecter à la base
\c yamo_db

-- Activer l'extension UUID
CREATE EXTENSION IF NOT EXISTS "uuid-ossp";
```

#### 2. Configuration de l'Application

```bash
# 1. Cloner/télécharger le projet
git clone <repository-url> yamo
cd yamo

# 2. Copier la configuration exemple
cp config/config_example.php config/config.php

# 3. Éditer la configuration
nano config/config.php
```

**Modifier `config/config.php` :**
```php
<?php
// Configuration de la base de données
define('DB_HOST', 'localhost');
define('DB_PORT', '5432');
define('DB_NAME', 'yamo_db');
define('DB_USER', 'yamo_user');
define('DB_PASS', 'votre_mot_de_passe');

// Configuration CORS (production)
define('ALLOWED_ORIGIN', 'https://votredomaine.com');

// Autres configurations...
?>
```

#### 3. Importation du Schéma

```bash
# Importer la structure de la base de données
psql -U yamo_user -d yamo_db -f install/create_database.sql

# Vérifier l'installation
php install/check_requirements.php
```

#### 4. Configuration du Serveur Web

**Apache (.htaccess dans le dossier root) :**
```apache
RewriteEngine On
RewriteCond %{REQUEST_FILENAME} !-f
RewriteCond %{REQUEST_FILENAME} !-d
RewriteRule ^(.*)$ index.php [QSA,L]

# Sécurité
<Files "config/config.php">
    Order allow,deny
    Deny from all
</Files>

# Compression GZIP
<IfModule mod_deflate.c>
    AddOutputFilterByType DEFLATE text/plain
    AddOutputFilterByType DEFLATE text/html
    AddOutputFilterByType DEFLATE text/xml
    AddOutputFilterByType DEFLATE text/css
    AddOutputFilterByType DEFLATE application/xml
    AddOutputFilterByType DEFLATE application/xhtml+xml
    AddOutputFilterByType DEFLATE application/rss+xml
    AddOutputFilterByType DEFLATE application/javascript
    AddOutputFilterByType DEFLATE application/x-javascript
</IfModule>
```

**Nginx :**
```nginx
server {
    listen 80;
    server_name votredomaine.com;
    root /path/to/yamo;
    index index.php;

    # Routing des fichiers PHP
    location / {
        try_files $uri $uri/ /index.php?$query_string;
    }

    location ~ \.php$ {
        fastcgi_pass unix:/var/run/php/php7.4-fpm.sock;
        fastcgi_index index.php;
        include fastcgi_params;
        fastcgi_param SCRIPT_FILENAME $document_root$fastcgi_script_name;
    }

    # Sécurisation des fichiers de configuration
    location ~ ^/(config|logs)/ {
        deny all;
        return 403;
    }
}
```

#### 5. Permissions des Fichiers

```bash
# Créer le dossier logs avec permissions d'écriture
mkdir -p logs
chmod 755 logs
chown www-data:www-data logs

# Permissions des fichiers
chmod -R 644 .
chmod 755 api/
chmod 755 js/
chmod 755 classes/
chmod 600 config/config.php  # Sécuriser la configuration
```

---

## 🎮 Guide d'Utilisation

### Interface Principale

L'interface de YAMO se compose de plusieurs modules :

#### 🏠 Dashboard Principal
- **Statistiques en temps réel** : Solde des comptes, transactions du jour
- **Graphiques** : Évolution des revenus/dépenses, répartition par catégorie
- **Accès rapide** : Boutons pour les actions fréquentes

#### 💳 Gestion des Transactions
- **Ajouter une transaction** : Dépôt, retrait, virement
- **Historique** : Liste paginée avec filtres
- **Catégorisation** : Classification des mouvements

#### 🛒 Gestion des Achats
- **Nouvel achat** : Création de factures fournisseurs
- **Suivi** : État de traitement (brouillon, validé, payé)
- **Documents** : Association de pièces jointes

#### 👥 Gestion des Tiers
- **Clients** : Base de données clients pour les ventes
- **Fournisseurs** : Gestion des partenaires d'approvisionnement
- **Contacts** : Informations complètes (adresse, téléphone, email)

### 🔧 Fonctionnalités Avancées

#### Génération de Documents
- **PDF** : Factures, devis, bons de commande
- **Excel** : Export des données pour analyse externe
- **Templates** : Modèles personnalisables

#### Rapports et Statistiques
- **Balance** : Position financière par période
- **Profit & Perte** : Analyse de rentabilité
- **Trésorerie** : Prévision des flux de liquidités

#### Gestion Documentaire
- **Upload** : Association de documents aux transactions
- **Organisation** : Classification par type et date
- **Accès** : Téléchargement sécurisé

---

## 🔌 Documentation API

### Endpoints Disponibles

#### 🏦 Transactions (`/api/transactions.php`)

```http
# Créer une transaction
POST /api/transactions.php
Content-Type: application/json

{
    "type": "deposit",           # "deposit", "withdrawal", "transfer"
    "amount": 1000.50,
    "description": "Vente produit X",
    "account_id": "uuid-compte",
    "category": "ventes"
}

# Lister les transactions
GET /api/transactions.php?action=list&page=1&limit=50

# Obtenir une transaction spécifique
GET /api/transactions.php?action=get&id=uuid-transaction
```

#### 📄 Pièces de Trésorerie (`/api/pieces_tresorerie.php`)

```http
# Créer un achat
POST /api/pieces_tresorerie.php?action=create_achat
Content-Type: application/json

{
    "label": "Achat fournitures bureau",
    "montantttc": 150.00,
    "cletiers": "uuid-fournisseur",
    "reference": "FACT-2025-001",
    "date": "2025-11-03"
}

# Créer une vente
POST /api/pieces_tresorerie.php?action=create_vente
Content-Type: application/json

{
    "label": "Vente prestation service",
    "montantttc": 2000.00,
    "cletiers": "uuid-client",
    "reference": "DEV-2025-001",
    "date": "2025-11-03"
}

# Lister les documents
GET /api/pieces_tresorerie.php?action=list&type=achat
```

#### 👥 Tiers (`/api/tiers.php`)

```http
# Lister tous les tiers
GET /api/tiers

# Filtrer par type
GET /api/tiers?type=fournisseur  # ou "client"

# Créer un nouveau tiers
POST /api/tiers
Content-Type: application/json

{
    "nom": "Entreprise ABC",
    "type": "fournisseur",
    "email": "contact@abc.com",
    "telephone": "+33123456789",
    "adresse": "123 Rue Example, 75000 Paris"
}

# Mettre à jour un tiers
PUT /api/tiers/123
Content-Type: application/json

{
    "nom": "Nouveau nom",
    "email": "nouveau@email.com"
}
```

#### 💰 Comptes (`/api/comptes.php`)

```http
# Lister les comptes bancaires
GET /api/comptes

# Obtenir le solde d'un compte
GET /api/comptes/{id}/solde

# Créer un nouveau compte
POST /api/comptes
Content-Type: application/json

{
    "nom": "Compte Courant",
    "numero": "12345678901",
    "banque": "Banque Exemple",
    "type": "courant"
}
```

### Codes de Réponse HTTP

| Code | Signification | Usage |
|------|---------------|-------|
| `200` | Success | Opération réussie |
| `201` | Created | Ressource créée |
| `400` | Bad Request | Données invalides |
| `401` | Unauthorized | Authentification requise |
| `403` | Forbidden | Accès interdit |
| `404` | Not Found | Ressource inexistante |
| `500` | Internal Error | Erreur serveur |

### Format de Réponse Standard

```json
{
    "success": true,
    "data": {
        // Données de la réponse
    },
    "message": "Opération réussie",
    "timestamp": "2025-11-03T16:17:45Z"
}
```

En cas d'erreur :
```json
{
    "success": false,
    "error": "Code d'erreur",
    "message": "Description de l'erreur",
    "details": {
        // Informations supplémentaires
    }
}
```

---

## 🛡️ Sécurité

### Mesures de Sécurité Implémentées

#### 🔐 Authentification et Autorisation
- **Validation des sessions** : Vérification des tokens d'accès
- **Protection CSRF** : Tokens pour éviter les attaques cross-site
- **Sessions sécurisées** : Configuration appropriée des cookies

#### 🛡️ Protection des Données
- **Requêtes préparées PDO** : Prévention des injections SQL
- **Sanitisation des entrées** : Nettoyage des données utilisateur
- **Encodage UTF-8** : Gestion correcte des caractères spéciaux
- **Chiffrement** : Stockage sécurisé des données sensibles

#### 🚫 Sécurité de l'Application
- **Headers de sécurité** : Configuration CORS appropriée
- **Validation côté serveur** : Vérification de toutes les entrées
- **Gestion d'erreurs** : Logging sans exposition d'informations
- **Permissions de fichiers** : Restrictions d'accès appropriées

#### 🔒 Configuration Recommandée

**Production (php.ini) :**
```ini
; Désactiver l'affichage des erreurs
display_errors = Off
log_errors = On
error_log = /var/log/php_errors.log

; Sécurité des sessions
session.cookie_httponly = On
session.cookie_secure = On
session.use_strict_mode = On

; Protection XSS
html_errors = Off
```

**Serveur Web :**
```apache
# Masquer les fichiers sensibles
<Files ~ "\.(htaccess|htpasswd|ini|log|sh|inc|bak)$">
    Order allow,deny
    Deny from all
</Files>

# Headers de sécurité
Header always set X-Content-Type-Options nosniff
Header always set X-Frame-Options DENY
Header always set X-XSS-Protection "1; mode=block"
```

---

## 🧪 Tests et Validation

### Tests Automatisés

#### 🧩 Tests Unitaires
```bash
# Exécuter les tests PHP
phpunit tests/

# Tests spécifiques aux APIs
php tests/api/transactions_test.php
php tests/api/pieces_tresorerie_test.php
```

#### 🌐 Tests d'Intégration
```bash
# Test complet de l'installation
php install/check_requirements.php

# Test de connexion à la base de données
php -r "include 'config/database.php'; echo (new Database())->testConnection() ? 'OK' : 'FAILED';"
```

#### 🔍 Tests de Sécurité
```bash
# Audit des permissions de fichiers
find . -type f -exec ls -la {} \; | grep -v 644

# Vérification des en-têtes de sécurité
curl -I http://localhost/

# Test de pénétration basique
nikto -h http://localhost/
```

### Tests Manuels

#### ✅ Checklist de Validation

**Interface Utilisateur :**
- [ ] Chargement correct de la page principale
- [ ] Navigation fluide entre les modules
- [ ] Responsive design sur mobile/tablette
- [ ] Affichage correct des graphiques

**Fonctionnalités Core :**
- [ ] Création d'un nouveau tiers
- [ ] Ajout d'une transaction bancaire
- [ ] Création d'un achat (pièce de trésorerie)
- [ ] Upload et téléchargement de documents

**APIs :**
- [ ] Tous les endpoints retournent du JSON valide
- [ ] Gestion correcte des erreurs HTTP
- [ ] Validation des paramètres d'entrée
- [ ] Respect des formats de réponse

---

## 🚀 Déploiement et Production

### 🔧 Configuration Production

#### Variables d'Environnement
```bash
# .env (ne pas committer ce fichier)
DB_HOST=production-db-host
DB_NAME=yamo_production
DB_USER=yamo_prod_user
DB_PASS=super_secure_password

ALLOWED_ORIGIN=https://votredomaine.com
DEBUG_MODE=false
LOG_LEVEL=error
```

#### Configuration Serveur Optimisée

**Apache avec ModSecurity :**
```apache
# Configuration de performance
<IfModule mod_expires.c>
    ExpiresActive On
    ExpiresByType text/css "access plus 1 month"
    ExpiresByType application/javascript "access plus 1 month"
    ExpiresByType image/png "access plus 1 year"
    ExpiresByType image/jpg "access plus 1 year"
    ExpiresByType image/jpeg "access plus 1 year"
</IfModule>

# Cache du navigateur
<IfModule mod_headers.c>
    <FilesMatch "\.(css|js|png|jpg|jpeg|gif|ico|svg)$">
        Header set Cache-Control "max-age=31536000, public"
    </FilesMatch>
</IfModule>
```

**Nginx avec Cache :**
```nginx
# Cache statique
location ~* \.(css|js|png|jpg|jpeg|gif|ico|svg)$ {
    expires 1y;
    add_header Cache-Control "public, immutable";
}

# Compression
gzip on;
gzip_types text/plain text/css application/json application/javascript;
```

#### Monitoring et Logs

**Configuration des Logs :**
```php
// config/monitoring.php
define('LOG_FILE', __DIR__ . '/../logs/application.log');
define('ERROR_LOG', __DIR__ . '/../logs/error.log');
define('ACCESS_LOG', __DIR__ . '/../logs/access.log');

// Rotation automatique
ini_set('log_errors_max_len', 10485760); // 10MB max
ini_set('error_log', ERROR_LOG);
```

**Script de Monitoring :**
```bash
#!/bin/bash
# check_health.sh

# Vérifier l'état de PostgreSQL
sudo systemctl status postgresql

# Vérifier l'état d'Apache/Nginx
sudo systemctl status apache2

# Vérifier l'espace disque
df -h

# Vérifier les logs d'erreur
tail -f /var/log/apache2/error.log | grep -i error

# Test de l'API
curl -f http://localhost/api/tiers || echo "API DOWN"
```

### 📊 Performance et Optimisation

#### Base de Données
```sql
-- Index recommandés
CREATE INDEX idx_transactions_date ON transactions(date_operation);
CREATE INDEX idx_transactions_compte ON transactions(compte_id);
CREATE INDEX idx_pieces_tiers ON pieces_tresorerie(cletiers);
CREATE INDEX idx_pieces_date ON pieces_tresorerie(date);

-- Statistiques pour l'optimiseur
ANALYZE transactions;
ANALYZE pieces_tresorerie;
ANALYZE tiers;
```

#### Cache Application
```php
// Exemple d'implémentation de cache
class CacheManager {
    private $cache_dir = '../cache/';
    
    public function get($key) {
        $file = $this->cache_dir . md5($key) . '.cache';
        if (file_exists($file) && (time() - filemtime($file)) < 3600) {
            return unserialize(file_get_contents($file));
        }
        return null;
    }
    
    public function set($key, $data) {
        $file = $this->cache_dir . md5($key) . '.cache';
        file_put_contents($file, serialize($data));
    }
}
```

---

## 🛠️ Maintenance et Support

### 📅 Maintenance Régulière

#### Tâches Quotidiennes
- [ ] Vérifier les logs d'erreur
- [ ] Surveiller l'utilisation de l'espace disque
- [ ] Contrôler les performances de la base de données

#### Tâches Hebdomadaires
- [ ] Sauvegarde complète de la base de données
- [ ] Nettoyage des fichiers temporaires
- [ ] Vérification des mises à jour de sécurité

#### Tâches Mensuelles
- [ ] Analyse des performances et optimisation
- [ ] Mise à jour des dépendances (PHP, PostgreSQL)
- [ ] Test de restauration des sauvegardes

### 🔧 Dépannage Courant

#### Problèmes Fréquents

**Erreur de Connexion Base de Données :**
```bash
# Vérifier l'état de PostgreSQL
sudo systemctl status postgresql

# Tester la connexion manuellement
psql -h localhost -U yamo_user -d yamo_db

# Vérifier la configuration
cat config/config.php | grep DB_
```

**Erreur 500 Internal Server Error :**
```bash
# Vérifier les logs Apache/Nginx
tail -f /var/log/apache2/error.log
tail -f /var/log/nginx/error.log

# Vérifier les logs PHP
tail -f /var/log/php_errors.log

# Vérifier les permissions
ls -la logs/
chmod 755 logs/
```

**Interface ne se Charge pas :**
```bash
# Vérifier les fichiers JavaScript
curl -I http://localhost/js/main.js
curl -I http://localhost/js/purchases/purchases-save.js

# Vérifier les dépendances CDN
curl -I https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css
```

### 📞 Support et Contribution

#### 📧 Contact
- **Développeur** : MiniMax Agent
- **Email** : support@yamo-app.com
- **Documentation** : Consulter ce README et `/docs/`

#### 🤝 Contribution
1. Fork le projet
2. Créer une branche feature (`git checkout -b feature/nouvelle-fonctionnalite`)
3. Committer les changements (`git commit -am 'Ajout nouvelle fonctionnalité'`)
4. Pousser vers la branche (`git push origin feature/nouvelle-fonctionnalite`)
5. Créer une Pull Request

#### 📄 Licence
Ce projet est sous licence **MIT**. Voir le fichier [LICENSE](LICENSE) pour plus de détails.

---

## 📈 Roadmap et Évolution

### 🎯 Version 1.1 (Prévue)
- [ ] Système d'authentification complet
- [ ] Gestion multi-utilisateurs avec rôles
- [ ] API de synchronisation avec logiciels comptables
- [ ] Module de facturation automatique

### 🔮 Version 1.2 (Future)
- [ ] Application mobile React Native
- [ ] Intégration bancaire (Open Banking)
- [ ] Intelligence artificielle pour la prédiction de trésorerie
- [ ] Tableau de bord exécutif avancé

### 🎨 Améliorations Continues
- [ ] Interface utilisateur modernisée
- [ ] Amélioration des performances
- [ ] Extensions et plugins tiers
- [ ] Documentation multilingue

---

**© 2025 YAMO - Gestion de Caisse Régie**  
*Développé avec ❤️ par MiniMax Agent*