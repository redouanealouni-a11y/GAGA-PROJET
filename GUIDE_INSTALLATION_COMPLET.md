# 🚀 Guide d'Installation Complet - YAMO

## 📋 **Prérequis**

### **1. Serveur Web et PHP**
- PHP 7.4 ou supérieur
- Serveur web (Apache, Nginx, ou PHP built-in server)
- Extensions PHP requises :
  - `pdo`
  - `pdo_pgsql`
  - `intl`
  - `json`

### **2. Base de Données PostgreSQL**
- PostgreSQL 9.6 ou supérieur
- Accès administrateur (superuser postgres)

### **3. Vérification des Extensions PHP**

```bash
# Vérifier les extensions installées
php -m | grep -E "(pdo|pdo_pgsql|intl|json)"
```

---

## 🛠️ **Installation Étape par Étape**

### **Étape 1 : Installation de PostgreSQL**

#### **Ubuntu/Debian :**
```bash
# Mettre à jour le système
sudo apt update

# Installer PostgreSQL
sudo apt install postgresql postgresql-contrib

# Démarrer et activer PostgreSQL
sudo systemctl start postgresql
sudo systemctl enable postgresql

# Vérifier l'installation
sudo systemctl status postgresql
```

#### **macOS :**
```bash
# Avec Homebrew
brew install postgresql
brew services start postgresql
```

#### **Windows :**
1. Télécharger PostgreSQL depuis [postgresql.org](https://postgresql.org/download/)
2. Installer avec les paramètres par défaut
3. Démarrer le service depuis les services Windows

### **Étape 2 : Configuration de la Base de Données**

#### **Méthode 1 : Script Automatique**

```bash
# Se connecter en tant que superutilisateur PostgreSQL
sudo -u postgres psql

# Exécuter le script de création
\i /chemin/vers/YAMO_clean/install/create_database.sql

# Se connecter à la nouvelle base
\c caisse_regie caisse_user

# Exécuter le schéma
\i /chemin/vers/YAMO_clean/database/schema.sql

# Sortir de PostgreSQL
\q
```

#### **Méthode 2 : Commandes Manuelles**

```sql
-- Connexion en tant que postgres
sudo -u postgres psql

-- Créer l'utilisateur
CREATE USER caisse_user WITH 
    PASSWORD 'caisse_password_123'
    CREATEDB LOGIN;

-- Créer la base de données
CREATE DATABASE caisse_regie 
    WITH OWNER caisse_user
    ENCODING 'UTF8'
    LC_COLLATE = 'en_US.UTF-8'
    LC_CTYPE = 'en_US.UTF-8'
    TEMPLATE template0;

-- Accorder les privilèges
GRANT ALL PRIVILEGES ON DATABASE caisse_regie TO caisse_user;

-- Se connecter à la base
\c caisse_regie caisse_user

-- Exécuter le schéma (copier le contenu de database/schema.sql)
-- ... (coller le contenu du fichier schema.sql ici)
```

### **Étape 3 : Configuration de l'Application**

#### **Créer le fichier de configuration :**

```bash
cd /chemin/vers/YAMO_clean/config
cp config_example.php config_local.php
```

#### **Éditer config_local.php :**

```php
<?php
// Configuration de la base de données
define('DB_HOST', 'localhost');          // Adresse du serveur
define('DB_PORT', '5432');               // Port PostgreSQL
define('DB_NAME', 'caisse_regie');       // Nom de la base
define('DB_USER', 'caisse_user');        // Utilisateur créé
define('DB_PASS', 'caisse_password_123'); // Mot de passe

// Configuration de l'application
define('APP_DEBUG', true);               // false en production
define('APP_NAME', 'Gestion de Caisse YAMO');
define('APP_VERSION', '2.0.0');

// Sécurité
define('APP_SECRET_KEY', 'votre_cle_secrete_unique_ici_2025');

// CORS (à personnaliser en production)
define('ALLOWED_ORIGIN', '*');
?>
```

### **Étape 4 : Test de la Connexion**

```bash
# Accéder au fichier de test via navigateur web :
# http://votre-domaine/YAMO_clean/test_connexion.php

# Ou ligne de commande :
php test_connexion.php
```

**✅ Si tout fonctionne, vous verrez :**
- Connexion réussie
- Tables existantes détectées
- Version PostgreSQL affichée

### **Étape 5 : Démarrage du Serveur Web**

#### **Option A : Serveur Web Local (Recommandé)**

**Apache :**
```bash
# Ubuntu/Debian
sudo apt install apache2 libapache2-mod-php
sudo systemctl start apache2
sudo systemctl enable apache2

# Copier les fichiers dans le dossier web
sudo cp -r YAMO_clean/* /var/www/html/
```

**Nginx :**
```bash
# Ubuntu/Debian
sudo apt install nginx php-fpm
sudo systemctl start nginx
sudo systemctl enable nginx

# Configurer Nginx pour PHP et copier les fichiers
```

#### **Option B : Serveur de Développement PHP**

```bash
cd /chemin/vers/YAMO_clean
php -S localhost:8000
```

Puis accéder à : `http://localhost:8000`

---

## 🔧 **Configuration des Permissions**

### **Sur Linux/MacOS :**

```bash
# Définir le propriétaire correct
sudo chown -R www-data:www-data /chemin/vers/YAMO_clean/

# Permissions pour les fichiers
sudo chmod 644 /chemin/vers/YAMO_clean/*.php
sudo chmod 755 /chemin/vers/YAMO_clean/

# Permissions pour les dossiers
sudo chmod 755 /chemin/vers/YAMO_clean/*/
sudo chmod 755 /chemin/vers/YAMO_clean/config/
sudo chmod 644 /chemin/vers/YAMO_clean/config/*.php

# Permissions pour les logs (si besoin)
sudo chmod 755 /chemin/vers/YAMO_clean/logs/
```

---

## 🐛 **Dépannage Common**

### **Erreur "Extension pdo_pgsql not found"**

**Linux :**
```bash
sudo apt install php-pgsql
sudo systemctl restart apache2  # ou nginx
```

**macOS :**
```bash
brew install php
brew services start php
```

**Windows :**
1. Éditer php.ini
2. Décommenter : `extension=pdo_pgsql`
3. Redémarrer Apache/PHP

### **Erreur "Connection refused"**

```bash
# Vérifier que PostgreSQL fonctionne
sudo systemctl status postgresql

# Vérifier qu'il écoute sur le bon port
sudo netstat -tlnp | grep postgres

# Si nécessaire, redémarrer PostgreSQL
sudo systemctl restart postgresql
```

### **Erreur "permission denied"**

```sql
-- Dans PostgreSQL, en tant que postgres :
ALTER USER caisse_user WITH SUPERUSER;
```

### **Erreur "database does not exist"**

```sql
-- Créer la base de données
CREATE DATABASE caisse_regie OWNER caisse_user;
```

---

## ✅ **Vérification de l'Installation**

### **1. Test de l'Application Web**
1. Accéder à `http://votre-domaine/YAMO_clean/`
2. Vérifier que la page d'accueil s'affiche
3. Tester les fonctionnalités de base

### **2. Test de l'API**
1. Accéder à `http://votre-domaine/YAMO_clean/api/transactions.php?action=list`
2. Vérifier que la réponse JSON s'affiche

### **3. Test de la Base de Données**
1. Utiliser `test_connexion.php`
2. Vérifier que toutes les tables existent
3. Vérifier que les requêtes fonctionnent

---

## 🔒 **Sécurité - Production**

### **Avant de déployer en production :**

1. **Désactiver le mode debug :**
   ```php
   define('APP_DEBUG', false);
   ```

2. **Supprimer les fichiers de test :**
   ```bash
   rm test_connexion.php
   ```

3. **Configurer CORS :**
   ```php
   define('ALLOWED_ORIGIN', 'https://votre-domaine.com');
   ```

4. **Sécuriser la base de données :**
   - Changer le mot de passe postgres
   - Utiliser un mot de passe fort pour caisse_user
   - Configurer des sauvegardes automatiques

5. **HTTPS :**
   - Installer un certificat SSL
   - Configurer la redirection HTTP → HTTPS

---

## 📞 **Support**

### **En cas de problème :**

1. **Consultez le guide de dépannage :**
   - `GUIDE_RESOLUTION_ERREURS_BDD.md`

2. **Vérifiez les logs :**
   - PHP : `/var/log/php_errors.log`
   - Apache : `/var/log/apache2/error.log`
   - PostgreSQL : `/var/log/postgresql/postgresql-*.log`

3. **Tests de diagnostic :**
   - `test_connexion.php`
   - `install/check_requirements.php`

4. **Informations utiles à fournir :**
   - Version de PHP (`php -v`)
   - Version de PostgreSQL (`psql --version`)
   - Message d'erreur exact
   - Contenu de `config/config_local.php`

---

## 🎉 **Installation Terminée !**

Une fois l'installation terminée, vous devriez avoir :

- ✅ Application web accessible
- ✅ Base de données configurée
- ✅ API fonctionnelle
- ✅ Tests de connexion réussis

**Votre application YAMO est prête à être utilisée !**

---

**📧 Besoin d'aide ?** Consultez la documentation complète dans le dossier `docs/` ou reportez-vous au guide de dépannage.