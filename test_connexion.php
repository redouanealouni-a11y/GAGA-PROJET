<?php
/**
 * ============================================
 * TEST DE CONNEXION À LA BASE DE DONNÉES - YAMO
 * ============================================
 * 
 * Ce fichier permet de diagnostiquer les problèmes de connexion
 * à la base de données PostgreSQL.
 * 
 * USAGE:
 * Placez ce fichier dans le dossier YAMO_clean/
 * Accédez via : http://votre-domaine/test_connexion.php
 * 
 * @author MiniMax Agent
 * @version 1.0.0
 */

// Inclure la configuration
require_once 'config/database.php';

?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Test de Connexion - YAMO</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            max-width: 800px;
            margin: 50px auto;
            padding: 20px;
            background-color: #f5f5f5;
        }
        .container {
            background: white;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }
        .success {
            color: #28a745;
            background: #d4edda;
            padding: 15px;
            border: 1px solid #c3e6cb;
            border-radius: 5px;
            margin: 10px 0;
        }
        .error {
            color: #721c24;
            background: #f8d7da;
            padding: 15px;
            border: 1px solid #f5c6cb;
            border-radius: 5px;
            margin: 10px 0;
        }
        .info {
            color: #004085;
            background: #cce7ff;
            padding: 15px;
            border: 1px solid #b3d7ff;
            border-radius: 5px;
            margin: 10px 0;
        }
        .config {
            background: #f8f9fa;
            padding: 15px;
            border: 1px solid #dee2e6;
            border-radius: 5px;
            margin: 10px 0;
            font-family: monospace;
        }
        h1 {
            color: #333;
            border-bottom: 3px solid #007bff;
            padding-bottom: 10px;
        }
        h2 {
            color: #555;
            margin-top: 30px;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>🔧 Test de Connexion à la Base de Données - YAMO</h1>
        
        <?php
        
        // Test de chargement de la configuration
        echo "<h2>📋 1. Configuration</h2>";
        echo "<div class='info'>";
        echo "<strong>Mode Debug :</strong> " . (APP_DEBUG ? 'Activé ✅' : 'Désactivé ❌') . "<br>";
        echo "<strong>Version Application :</strong> " . APP_VERSION . "<br>";
        echo "<strong>Nom Application :</strong> " . APP_NAME . "<br>";
        echo "</div>";
        
        // Affichage des paramètres de connexion
        echo "<h3>🔗 Paramètres de Connexion</h3>";
        echo "<div class='config'>";
        echo "<strong>Host :</strong> " . DB_HOST . "<br>";
        echo "<strong>Port :</strong> " . DB_PORT . "<br>";
        echo "<strong>Base de données :</strong> " . DB_NAME . "<br>";
        echo "<strong>Utilisateur :</strong> " . DB_USER . "<br>";
        echo "<strong>Mot de passe :</strong> " . (empty(DB_PASS) ? '(vide)' : '(défini ✅)') . "<br>";
        echo "</div>";
        
        // Test de connexion
        echo "<h2>🔌 2. Test de Connexion</h2>";
        
        try {
            echo "<div class='info'>Tentative de connexion...</div>";
            
            // Créer l'instance Database
            $database = Database::getInstance();
            
            // Récupérer la connexion PDO
            $pdo = $database->getConnection();
            
            // Test 1 : Version de PostgreSQL
            $stmt = $pdo->query("SELECT version()");
            $version = $stmt->fetch();
            
            echo "<div class='success'>";
            echo "<strong>✅ Connexion réussie !</strong><br>";
            echo "Version PostgreSQL : " . $version['version'] . "<br>";
            echo "</div>";
            
            // Test 2 : Tables existantes
            echo "<h2>📊 3. Tables de la Base de Données</h2>";
            
            $tables = [
                'pieces_tresorerie',
                'transactions',
                'tiers',
                'comptes',
                'categories'
            ];
            
            foreach ($tables as $table) {
                try {
                    $stmt = $pdo->prepare("SELECT COUNT(*) as count FROM {$table} LIMIT 1");
                    $stmt->execute();
                    $count = $stmt->fetch();
                    
                    echo "<div class='success'>✅ Table '{$table}' existe</div>";
                    
                } catch (PDOException $e) {
                    echo "<div class='error'>❌ Table '{$table}' n'existe pas ou erreur : " . $e->getMessage() . "</div>";
                }
            }
            
            // Test 3 : Requête de test
            echo "<h2>🔍 4. Requête de Test</h2>";
            
            try {
                // Test avec une requête simple si les tables existent
                $stmt = $pdo->query("SELECT CURRENT_TIMESTAMP as maintenant");
                $result = $stmt->fetch();
                
                echo "<div class='success'>";
                echo "<strong>✅ Requête de test réussie</strong><br>";
                echo "Timestamp du serveur : " . $result['maintenant'] . "<br>";
                echo "</div>";
                
            } catch (PDOException $e) {
                echo "<div class='error'>❌ Erreur lors de la requête de test : " . $e->getMessage() . "</div>";
            }
            
            // Test 4 : Statut de la connexion
            echo "<h2>📡 5. État de la Connexion</h2>";
            
            $isConnected = $database->isConnected();
            $inTransaction = $database->inTransaction();
            
            echo "<div class='config'>";
            echo "<strong>Connexion active :</strong> " . ($isConnected ? 'Oui ✅' : 'Non ❌') . "<br>";
            echo "<strong>Transaction en cours :</strong> " . ($inTransaction ? 'Oui ❌' : 'Non ✅') . "<br>";
            echo "<strong>PDO Drivers disponibles :</strong> " . implode(', ', PDO::getAvailableDrivers()) . "<br>";
            echo "</div>";
            
            echo "<div class='success'>";
            echo "<h3>🎉 Diagnostic Terminé - Base de Données Opérationnelle !</h3>";
            echo "Votre configuration PostgreSQL fonctionne correctement.";
            echo "</div>";
            
        } catch (Exception $e) {
            echo "<div class='error'>";
            echo "<h3>❌ Erreur de Connexion</h3>";
            echo "<strong>Message :</strong> " . $e->getMessage() . "<br>";
            
            // Conseils de dépannage
            echo "<h4>💡 Conseils de Résolution :</h4>";
            echo "<ul>";
            
            if (strpos($e->getMessage(), 'could not connect') !== false) {
                echo "<li><strong>PostgreSQL n'est pas démarré :</strong> Vérifiez que PostgreSQL fonctionne avec <code>sudo systemctl status postgresql</code></li>";
            }
            
            if (strpos($e->getMessage(), 'Connection refused') !== false) {
                echo "<li><strong>Port incorrect :</strong> Vérifiez que PostgreSQL écoute sur le port " . DB_PORT . "</li>";
            }
            
            if (strpos($e->getMessage(), 'password authentication failed') !== false) {
                echo "<li><strong>Identifiants incorrects :</strong> Vérifiez votre nom d'utilisateur et mot de passe dans config/config_local.php</li>";
            }
            
            if (strpos($e->getMessage(), 'database') !== false && strpos($e->getMessage(), 'does not exist') !== false) {
                echo "<li><strong>Base de données inexistante :</strong> Créez la base de données 'caisse_regie' dans PostgreSQL</li>";
            }
            
            echo "<li><strong>Guide complet :</strong> Consultez le fichier <code>GUIDE_RESOLUTION_ERREURS_BDD.md</code></li>";
            echo "</ul>";
            echo "</div>";
            
            // Suggestions
            echo "<h2>🔧 Étapes Suivantes</h2>";
            echo "<div class='info'>";
            echo "<h4>1. Vérifier la configuration :</h4>";
            echo "<pre>Vérifiez que le fichier config/config_local.php existe et contient vos paramètres corrects</pre>";
            echo "<h4>2. Installer PostgreSQL :</h4>";
            echo "<pre>sudo apt install postgresql postgresql-contrib</pre>";
            echo "<h4>3. Démarrer PostgreSQL :</h4>";
            echo "<pre>sudo systemctl start postgresql</pre>";
            echo "<h4>4. Créer la base de données :</h4>";
            echo "<pre>sudo -u postgres psql -c \"CREATE DATABASE caisse_regie;\"</pre>";
            echo "</div>";
        }
        
        // Informations système
        echo "<h2>💻 6. Informations Système</h2>";
        echo "<div class='config'>";
        echo "<strong>Version PHP :</strong> " . PHP_VERSION . "<br>";
        echo "<strong>Système :</strong> " . php_uname() . "<br>";
        echo "<strong>Extensions PDO :</strong> " . implode(', ', PDO::getAvailableDrivers()) . "<br>";
        echo "<strong>Extensions PostgreSQL :</strong> " . (extension_loaded('pgsql') ? 'Installée ✅' : 'Non installée ❌') . "<br>";
        echo "<strong>Extensions PDO PostgreSQL :</strong> " . (extension_loaded('pdo_pgsql') ? 'Installée ✅' : 'Non installée ❌') . "<br>";
        echo "</div>";
        
        ?>
        
        <hr style="margin: 30px 0;">
        <p style="text-align: center; color: #666; font-size: 12px;">
            <strong>YAMO - Test de Connexion Base de Données</strong><br>
            Ce fichier doit être supprimé en production pour des raisons de sécurité.
        </p>
    </div>
</body>
</html>