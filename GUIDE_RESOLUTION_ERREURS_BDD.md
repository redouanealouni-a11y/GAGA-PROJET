# 🚨 Guide de Résolution - Erreur de Connexion à la Base de Données

## 📋 **Problèmes Identifiés et Solutions**

### **✅ Problème 1 : Erreur de syntaxe PHP** 
**STATUS : RÉSOLU** ✓

**Problème :** Il y avait un bloc de code mal formaté dans `Database.php` qui empêchait l'application de démarrer.

**Solution :** J'ai corrigé la syntaxe et créé un constructeur approprié pour la classe Database.

---

## 🔧 **Configuration de la Base de Données PostgreSQL**

### **Étape 1 : Créer le fichier de configuration personnalisé**

Copiez le fichier de configuration exemple :

```bash
cd /workspace/YAMO_clean/config
cp config_example.php config_local.php
```

### **Étape 2 : Modifier les paramètres de connexion**

Éditez le fichier `config_local.php` avec vos paramètres PostgreSQL :

```php
<?php
// ================================================================
// CONFIGURATION DE LA BASE DE DONNÉES
// ================================================================

// Adresse du serveur PostgreSQL (localhost si en local)
define('DB_HOST', 'localhost'); // ou l'IP de votre serveur PostgreSQL

// Port PostgreSQL (5432 par défaut)
define('DB_PORT', '5432');

// Nom de la base de données que vous avez créée
define('DB_NAME', 'caisse_regie'); // à remplacer par le nom de votre BDD

// Nom d'utilisateur PostgreSQL
define('DB_USER', 'postgres'); // ou votre nom d'utilisateur

// Mot de passe PostgreSQL
define('DB_PASS', 'votre_mot_de_passe_real'); // VOTRE MOT DE PASSE RÉEL
?>
```

### **Étape 3 : Vérifier la base de données PostgreSQL**

**Option A : Si PostgreSQL n'est pas installé :**
```bash
# Installer PostgreSQL (Ubuntu/Debian)
sudo apt update
sudo apt install postgresql postgresql-contrib

# Démarrer le service PostgreSQL
sudo systemctl start postgresql
sudo systemctl enable postgresql
```

**Option B : Si PostgreSQL est installé :**
```bash
# Vérifier que PostgreSQL fonctionne
sudo systemctl status postgresql

# Se connecter au serveur PostgreSQL
sudo -u postgres psql

# Dans PostgreSQL, créer votre base de données :
CREATE DATABASE caisse_regie;
CREATE USER caisse_user WITH PASSWORD 'votre_mot_de_passe';
GRANT ALL PRIVILEGES ON DATABASE caisse_regie TO caisse_user;
\q
```

### **Étape 4 : Créer les tables de la base de données**

Utilisez le script d'installation fourni :

```bash
cd /workspace/YAMO_clean/install
# Exécuter le script de création de base de données
# (adaptez selon votre environnement - fichier .sql ou .psql)
```

### **Étape 5 : Tester la connexion**

Créez un fichier de test simple :

```php
<?php
require_once __DIR__ . '/config/database.php';

try {
    $db = Database::getInstance();
    $pdo = $db->getConnection();
    
    // Test simple de connexion
    $stmt = $pdo->query("SELECT version()");
    $version = $stmt->fetch();
    
    echo "✅ Connexion à la base de données réussie !<br>";
    echo "Version PostgreSQL : " . $version['version'] . "<br>";
    
} catch (Exception $e) {
    echo "❌ Erreur de connexion : " . $e->getMessage() . "<br>";
    
    echo "<h3>Paramètres actuels :</h3>";
    echo "Host: " . DB_HOST . "<br>";
    echo "Port: " . DB_PORT . "<br>";
    echo "Database: " . DB_NAME . "<br>";
    echo "User: " . DB_USER . "<br>";
    echo "Password: " . (empty(DB_PASS) ? '(vide)' : 'défini') . "<br>";
}
?>
```

---

## 🐛 **Problèmes Courants et Solutions**

### **Erreur "could not connect to server"**
**Cause :** PostgreSQL n'est pas démarré ou inaccessible  
**Solution :**
```bash
sudo systemctl start postgresql
sudo systemctl status postgresql
```

### **Erreur "could not connect to server: Connection refused"**
**Cause :** Port incorrect ou PostgreSQL écoute sur un port différent  
**Solution :**
```bash
# Vérifier sur quel port PostgreSQL écoute
sudo netstat -tlnp | grep postgres
```

### **Erreur "FATAL: password authentication failed"**
**Cause :** Nom d'utilisateur ou mot de passe incorrect  
**Solution :**
1. Vérifiez vos identifiants dans `config_local.php`
2. Dans PostgreSQL, réinitialisez le mot de passe :
```sql
ALTER USER postgres PASSWORD 'nouveau_mot_de_passe';
```

### **Erreur "database does not exist"**
**Cause :** La base de données n'a pas été créée  
**Solution :**
```sql
CREATE DATABASE caisse_regie;
```

### **Erreur "permission denied for database"**
**Cause :** L'utilisateur n'a pas les droits sur la base de données  
**Solution :**
```sql
GRANT ALL PRIVILEGES ON DATABASE caisse_regie TO caisse_user;
```

---

## 🔍 **Diagnostic Complet**

### **Commandes de diagnostic PostgreSQL :**

```bash
# 1. Vérifier que PostgreSQL est installé
dpkg -l | grep postgresql

# 2. Vérifier que PostgreSQL fonctionne
sudo systemctl status postgresql

# 3. Vérifier les ports utilisés
sudo netstat -tlnp | grep postgres

# 4. Tester la connexion locale
sudo -u postgres psql -c "SELECT version();"

# 5. Lister les bases de données
sudo -u postgres psql -c "\l"
```

### **Test de connexion avec psql :**
```bash
# Tester avec les paramètres de config_local.php
psql -h localhost -p 5432 -U postgres -d caisse_regie
```

---

## 📝 **Résumé des Actions**

1. ✅ **Erreur de syntaxe PHP corrigée**
2. 🔧 **Créer `config/config_local.php` avec vos paramètres**
3. 🔧 **Vérifier que PostgreSQL est installé et démarré**
4. 🔧 **Créer la base de données `caisse_regie`**
5. 🔧 **Exécuter le script d'installation des tables**
6. 🔧 **Tester la connexion**

---

## 🆘 **Support**

Si vous rencontrez toujours des problèmes, vérifiez :

1. ✅ Que tous les paramètres dans `config_local.php` sont corrects
2. ✅ Que PostgreSQL est démarré : `sudo systemctl status postgresql`
3. ✅ Que la base de données existe : `sudo -u postgres psql -c "\l"`
4. ✅ Que l'utilisateur a les droits sur la base de données

**Erreur exacte ?** Copiez le message d'erreur exact pour un diagnostic plus précis.

---

**Status :** Problème de syntaxe résolu. Configuration de la BDD à finaliser. ✅