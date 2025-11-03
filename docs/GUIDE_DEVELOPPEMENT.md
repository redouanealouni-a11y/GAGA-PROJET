# Guide de Développement - YAMO

## 🎯 Objectif du Guide

Ce guide s'adresse aux développeurs qui souhaitent contribuer au projet YAMO, l'étendre ou le maintenir. Il couvre l'environnement de développement, les conventions de codage, les processus de développement et les bonnes pratiques.

---

## 🛠️ Environnement de Développement

### Prérequis pour le Développement

**Outils Essentiels :**
```bash
# Serveur de développement
PHP 7.4+ avec extensions
PostgreSQL 12+
Apache 2.4+ ou Nginx 1.18+

# Outils de développement
Git
Composer (gestion dépendances PHP)
Node.js (pour outils frontend optionnels)
PHPUnit (tests unitaires)
Xdebug (débogage)
```

**Extensions PHP Requises :**
```bash
# Vérifier les extensions installées
php -m | grep -E "(pdo_pgsql|json|mbstring|curl|openssl)"

# Installer sur Ubuntu/Debian
sudo apt install php7.4-pgsql php7.4-json php7.4-mbstring php7.4-curl php7.4-openssl

# Installer sur CentOS/RHEL
sudo yum install php-pdo php-pgsql php-json php-mbstring php-curl php-openssl
```

### Configuration de l'Environnement

**1. Clone du Repository :**
```bash
git clone <repository-url> yamo-dev
cd yamo-dev

# Créer une branche de développement
git checkout -b feature/nouvelle-fonctionnalite
```

**2. Configuration Base de Données :**
```bash
# Créer une base de données de développement
createdb yamo_dev

# Utiliser le script de développement
psql -d yamo_dev -f install/create_database.sql

# Importer des données de test (optionnel)
psql -d yamo_dev -f tests/fixtures/sample_data.sql
```

**3. Configuration Application :**
```php
<?php
// config/development.php
define('DB_HOST', 'localhost');
define('DB_PORT', '5432');
define('DB_NAME', 'yamo_dev'); // Base de développement
define('DB_USER', 'dev_user');
define('DB_PASS', 'dev_password');

// Configuration développement
define('DEBUG_MODE', true);
define('LOG_LEVEL', 'debug');
define('ALLOWED_ORIGIN', 'http://localhost:8080');

// Cache désactivé en développement
define('CACHE_ENABLED', false);
?>
```

**4. Serveur de Développement :**
```bash
# Option 1: Serveur PHP intégré
php -S localhost:8080 -t .

# Option 2: Apache avec Virtual Host
# Créer /etc/apache2/sites-available/yamo-dev.conf
<VirtualHost *:8080>
    DocumentRoot /path/to/yamo-dev
    ServerName yamo-dev.local
    
    <Directory /path/to/yamo-dev>
        AllowOverride All
        Require all granted
    </Directory>
    
    ErrorLog ${APACHE_LOG_DIR}/yamo-dev_error.log
    CustomLog ${APACHE_LOG_DIR}/yamo-dev_access.log combined
</VirtualHost>
```

---

## 📋 Processus de Développement

### Workflow Git Standard

```bash
# 1. Synchroniser avec le repository principal
git fetch origin
git checkout main
git pull origin main

# 2. Créer une branche de fonctionnalité
git checkout -b feature/nouvelle-fonctionnalite

# 3. Développer et committer régulièrement
git add .
git commit -m "feat: ajout de la nouvelle fonctionnalité

- Ajout de l'endpoint API
- Interface utilisateur mise à jour
- Tests unitaires ajoutés"

# 4. Pousser la branche
git push origin feature/nouvelle-fonctionnalite

# 5. Créer une Pull Request
# → Code review sur GitHub/GitLab
# → Tests automatisés
# → Merge après approbation
```

### Types de Commits

**Convention Conventional Commits :**
```bash
# Fonctionnalité
git commit -m "feat: ajout du module de reporting"

# Correction de bug
git commit -m "fix: correction de la validation des montants"

# Documentation
git commit -m "docs: mise à jour de l'API documentation"

# Refactoring
git commit -m "refactor: optimisation de la classe Database"

# Test
git commit -m "test: ajout des tests unitaires pour l'API transactions"
```

### Standards de Branches

```
main                    # Production (protégé)
├── develop            # Intégration continue
├── feature/*          # Nouvelles fonctionnalités
├── hotfix/*           # Corrections urgentes
└── release/*          # Préparation des versions
```

---

## 💻 Conventions de Codage

### Standards PHP

**1. Structure des Fichiers :**
```php
<?php
/**
 * ============================================
 * DESCRIPTION DU FICHIER/CLASSE
 * ============================================
 * 
 * Description détaillée de ce que fait ce fichier
 * ou cette classe, son rôle dans l'application.
 * 
 * @package YAMO
 * @author Nom du Développeur
 * @version 1.0.0
 * @date 2025-11-03
 */

// ============================================
// CHARGEMENT DES DÉPENDANCES
// ============================================

require_once '../config/database.php';
require_once '../classes/Transaction.php';

// ============================================
// FONCTIONS UTILITAIRES
// ============================================

/**
 * Description de la fonction
 * 
 * @param string $param1 Description du paramètre
 * @param array $param2 Description du paramètre
 * @return array Description du retour
 * @throws Exception Description des exceptions possibles
 */
function maFonction($param1, $param2 = []) {
    // Corps de la fonction
    
    return [
        'success' => true,
        'data' => $result
    ];
}

// ============================================
// TRAITEMENT PRINCIPAL
// ============================================

try {
    // Logique principale
    
} catch (Exception $e) {
    // Gestion d'erreur
    http_response_code(500);
    echo json_encode([
        'success' => false,
        'message' => $e->getMessage()
    ]);
}
?>
```

**2. Nommage :**
```php
<?php
// Classes : PascalCase
class TransactionService {}

// Constantes : UPPER_CASE
define('MAX_RECORDS', 100);

// Variables et fonctions : camelCase
$transactionAmount = 1000.50;
function calculateTotal() {}

// Propriétés privées : camelCase avec underscore
private $databaseConnection;
private $cacheManager;

// Propriétés publiques : PascalCase
public $LastError;
public $TotalCount;
?>
```

**3. Documentation PHPDoc :**
```php
<?php
/**
 * Service pour la gestion des transactions bancaires
 * 
 * Cette classe encapsule toute la logique métier liée aux
 * transactions financières : création, validation, calcul
 * de soldes, génération de rapports.
 * 
 * @package YAMO\Services
 * @author MiniMax Agent
 * @since 1.0.0
 */
class TransactionService 
{
    /**
     * Base de données connection
     * @var PDO
     */
    private $db;
    
    /**
     * Cache manager
     * @var CacheManager
     */
    private $cache;
    
    /**
     * Constructor with dependency injection
     * 
     * @param PDO $database Database connection instance
     * @param CacheManager $cache Cache manager instance
     */
    public function __construct(PDO $database, CacheManager $cache = null)
    {
        $this->db = $database;
        $this->cache = $cache;
    }
    
    /**
     * Crée une nouvelle transaction
     * 
     * Valide les données d'entrée, calcule les totaux,
     * enregistre la transaction en base et met à jour
     * le solde du compte correspondant.
     * 
     * @param array $transactionData {
     *     @type string   $type              Type de transaction (deposit/withdrawal/transfer)
     *     @type float    $amount            Montant de la transaction
     *     @type string   $description       Description de la transaction
     *     @type string   $account_id        ID du compte concerné
     *     @type string   $category          Catégorie (optionnel)
     *     @type string   $date              Date d'opération (optionnel, today by default)
     * }
     * @return array {
     *     @type bool     $success           Indique si l'opération a réussi
     *     @type array    $data              Données de la transaction créée
     *     @type string   $message           Message de confirmation ou d'erreur
     * }
     * @throws InvalidArgumentException Si les données sont invalides
     * @throws PDOException             Si erreur de base de données
     */
    public function createTransaction(array $transactionData): array
    {
        // Validation
        $this->validateTransactionData($transactionData);
        
        try {
            // Démarrer transaction DB
            $this->db->beginTransaction();
            
            // Traitement
            $result = $this->processTransaction($transactionData);
            
            // Valider transaction DB
            $this->db->commit();
            
            // Nettoyer cache
            if ($this->cache) {
                $this->cache->delete("account_balance_{$transactionData['account_id']}");
            }
            
            return [
                'success' => true,
                'data' => $result,
                'message' => 'Transaction créée avec succès'
            ];
            
        } catch (Exception $e) {
            // Annuler transaction DB
            $this->db->rollBack();
            
            throw $e;
        }
    }
    
    /**
     * Valide les données de transaction
     * 
     * @param array $data Données à valider
     * @throws InvalidArgumentException Si données invalides
     * @private
     */
    private function validateTransactionData(array $data): void
    {
        $required = ['type', 'amount', 'description', 'account_id'];
        
        foreach ($required as $field) {
            if (!isset($data[$field]) || empty($data[$field])) {
                throw new InvalidArgumentException("Champ requis manquant: {$field}");
            }
        }
        
        // Validation du type
        $validTypes = ['deposit', 'withdrawal', 'transfer'];
        if (!in_array($data['type'], $validTypes)) {
            throw new InvalidArgumentException("Type invalide: {$data['type']}");
        }
        
        // Validation du montant
        if (!is_numeric($data['amount']) || $data['amount'] <= 0) {
            throw new InvalidArgumentException("Montant invalide: {$data['amount']}");
        }
    }
}
?>
```

### Standards JavaScript

**1. Structure des Modules :**
```javascript
/**
 * ============================================
 * MODULE DE GESTION DES ACHATS
 * ============================================
 * 
 * Ce module gère toutes les opérations liées aux achats :
 * création, modification, suppression, validation,
 * et interaction avec l'API pieces_tresorerie.php.
 * 
 * @module Purchases
 * @author MiniMax Agent
 * @version 1.0.0
 */

import { ApiClient } from '../core/api-client.js';
import { FormValidator } from '../utils/form-validator.js';
import { Cache } from '../core/cache.js';

/**
 * Service principal pour la gestion des achats
 */
class PurchaseService 
{
    /**
     * Constructor avec injection de dépendances
     * @param {Object} options - Options de configuration
     */
    constructor(options = {}) {
        this.apiClient = options.apiClient || new ApiClient();
        this.validator = options.validator || new FormValidator();
        this.cache = options.cache || new Cache();
        
        this.config = {
            endpoint: 'api/pieces_tresorerie.php',
            cacheTimeout: 300000, // 5 minutes
            maxRetries: 3
        };
        
        // État du module
        this.state = {
            purchases: [],
            isLoading: false,
            editingId: null,
            filters: {}
        };
    }
    
    /**
     * Initialise le module et ses événements
     */
    async init() {
        try {
            // Charger les données en cache ou depuis l'API
            await this.loadPurchases();
            
            // Configurer les gestionnaires d'événements
            this.setupEventHandlers();
            
            console.log('✅ Module Purchases initialisé');
        } catch (error) {
            console.error('❌ Erreur lors de l\'initialisation:', error);
            throw error;
        }
    }
    
    /**
     * Charge la liste des achats
     * @param {Object} filters - Filtres optionnels
     * @returns {Promise<Array>} Liste des achats
     */
    async loadPurchases(filters = {}) {
        this.state.isLoading = true;
        
        try {
            // Vérifier le cache d'abord
            const cacheKey = `purchases_${JSON.stringify(filters)}`;
            let purchases = this.cache.get(cacheKey);
            
            if (!purchases) {
                // Appel API si pas de cache
                const response = await this.apiClient.get(
                    `${this.config.endpoint}?action=list&type=achat`,
                    { params: filters }
                );
                
                if (!response.success) {
                    throw new Error(response.message);
                }
                
                purchases = response.data.purchases;
                
                // Mettre en cache
                this.cache.set(cacheKey, purchases, this.config.cacheTimeout);
            }
            
            this.state.purchases = purchases;
            this.state.filters = filters;
            
            return purchases;
            
        } catch (error) {
            console.error('❌ Erreur lors du chargement:', error);
            throw error;
        } finally {
            this.state.isLoading = false;
        }
    }
    
    /**
     * Sauvegarde un achat
     * @param {Object} purchaseData - Données de l'achat
     * @returns {Promise<Object>} Résultat de la sauvegarde
     */
    async savePurchase(purchaseData) {
        try {
            // Validation des données
            const validation = this.validator.validatePurchase(purchaseData);
            if (!validation.isValid) {
                throw new Error(`Validation échouée: ${validation.errors.join(', ')}`);
            }
            
            // Préparation des données
            const processedData = this.processPurchaseData(purchaseData);
            
            // Déterminer si c'est une création ou modification
            const action = this.state.editingId ? 'update_achat' : 'create_achat';
            const url = this.state.editingId 
                ? `${this.config.endpoint}?action=${action}&id=${this.state.editingId}`
                : `${this.config.endpoint}?action=${action}`;
            
            // Appel API
            const response = await this.apiClient.post(url, processedData);
            
            if (!response.success) {
                throw new Error(response.message);
            }
            
            // Mettre à jour le cache
            this.cache.delete('purchases_*');
            
            // Réinitialiser l'état d'édition
            this.state.editingId = null;
            
            return response.data;
            
        } catch (error) {
            console.error('❌ Erreur lors de la sauvegarde:', error);
            throw error;
        }
    }
    
    /**
     * Traite et normalise les données d'achat
     * @private
     */
    processPurchaseData(data) {
        return {
            // Mapping vers les noms de colonnes DB
            label: data.description || data.reference || 'Achat',
            montantttc: parseFloat(data.montant_ttc) || 0,
            cletypedocument: 'facture_achat',
            cletiers: data.fournisseur_id || null,
            reference: data.reference || null,
            date: data.date_facture || new Date().toISOString().split('T')[0],
            dateecheance: data.date_echeance || null,
            note: data.notes_internes || null,
            clecompte: data.compte_id || null,
            payement: data.mode_paiement || null,
            
            // Calculs automatiques
            montantht: data.montant_ht || this.calculateHT(data.montant_ttc),
            totaltva: data.totaltva || this.calculateTVA(data.montant_ttc),
            tauxtva: data.taux_tva || 19.00,
            remise: data.remise || 0,
            timbre: data.timbre || 0,
            cleetatdocument: 'brouillon'
        };
    }
    
    /**
     * Calcule le montant HT depuis le TTC
     * @private
     */
    calculateHT(montantTTC, tauxTVA = 19) {
        if (!montantTTC) return 0;
        return Math.round((montantTTC / (1 + tauxTVA / 100)) * 100) / 100;
    }
    
    /**
     * Calcule la TVA depuis le TTC
     * @private
     */
    calculateTVA(montantTTC, tauxTVA = 19) {
        if (!montantTTC) return 0;
        const ht = this.calculateHT(montantTTC, tauxTVA);
        return Math.round((montantTTC - ht) * 100) / 100;
    }
}

export default PurchaseService;
```

---

## 🧪 Tests et Qualité

### Configuration PHPUnit

**1. Installation :**
```bash
composer require --dev phpunit/phpunit
composer require --dev phpunit/php-code-coverage
```

**2. Configuration phpunit.xml :**
```xml
<?xml version="1.0" encoding="UTF-8"?>
<phpunit bootstrap="tests/bootstrap.php"
         backupGlobals="false"
         colors="true"
         convertErrorsToExceptions="true"
         convertNoticesToExceptions="true"
         convertWarningsToExceptions="true"
         processIsolation="false"
         stopOnFailure="false">
    
    <testsuites>
        <testsuite name="YAMO Test Suite">
            <directory>tests</directory>
        </testsuite>
    </testsuites>
    
    <coverage processUncoveredFiles="true">
        <include>
            <directory suffix=".php">api</directory>
            <directory suffix=".php">classes</directory>
        </include>
        <exclude>
            <directory>vendor</directory>
            <directory>tests</directory>
        </exclude>
    </coverage>
</phpunit>
```

**3. Exemple de Test Unitaire :**
```php
<?php
/**
 * Tests pour la classe TransactionService
 */
use PHPUnit\Framework\TestCase;

class TransactionServiceTest extends TestCase
{
    private $pdo;
    private $service;
    
    protected function setUp(): void
    {
        // Base de données de test en mémoire
        $this->pdo = new PDO('sqlite::memory:');
        $this->pdo->exec(file_get_contents(__DIR__ . '/../database/test_schema.sql'));
        
        // Instance du service
        $this->service = new TransactionService($this->pdo);
    }
    
    public function testCreateValidTransaction()
    {
        // Données de test
        $data = [
            'type' => 'deposit',
            'amount' => 1000.50,
            'description' => 'Test deposit',
            'account_id' => '123e4567-e89b-12d3-a456-426614174000'
        ];
        
        // Exécution
        $result = $this->service->createTransaction($data);
        
        // Assertions
        $this->assertTrue($result['success']);
        $this->assertArrayHasKey('data', $result);
        $this->assertEquals('Test deposit', $result['data']['description']);
    }
    
    public function testInvalidTransactionThrowsException()
    {
        $this->expectException(InvalidArgumentException::class);
        
        $data = [
            'type' => 'invalid_type',
            'amount' => -100,
            'description' => '',
            'account_id' => ''
        ];
        
        $this->service->createTransaction($data);
    }
    
    public function testTransactionValidation()
    {
        $this->expectException(InvalidArgumentException::class);
        $this->expectExceptionMessage('Champ requis manquant');
        
        $data = [
            'type' => 'deposit',
            // 'amount' manquant
            'description' => 'Test'
        ];
        
        $this->service->createTransaction($data);
    }
}
?>
```

### Tests d'Intégration API

**1. Test Client API :**
```php
<?php
/**
 * Tests d'intégration pour les APIs YAMO
 */
class ApiIntegrationTest extends TestCase
{
    private $baseUrl = 'http://localhost:8080/api';
    
    public function testCreateTransactionAPI()
    {
        $data = [
            'type' => 'deposit',
            'amount' => 500.00,
            'description' => 'API Test Transaction',
            'account_id' => 'test-account-id'
        ];
        
        $response = $this->makeApiRequest('POST', 'transactions.php', $data);
        
        $this->assertEquals(200, $response['status']);
        $this->assertTrue($response['data']['success']);
        $this->assertArrayHasKey('data', $response['data']);
    }
    
    public function testListTransactionsAPI()
    {
        $response = $this->makeApiRequest('GET', 'transactions.php?action=list');
        
        $this->assertEquals(200, $response['status']);
        $this->assertTrue($response['data']['success']);
        $this->assertArrayHasKey('data', $response['data']);
        $this->assertArrayHasKey('transactions', $response['data']['data']);
    }
    
    private function makeApiRequest($method, $endpoint, $data = null)
    {
        $url = $this->baseUrl . '/' . $endpoint;
        
        $options = [
            'http' => [
                'method' => $method,
                'header' => 'Content-Type: application/json'
            ]
        ];
        
        if ($data) {
            $options['http']['content'] = json_encode($data);
        }
        
        $context = stream_context_create($options);
        $response = file_get_contents($url, false, $context);
        
        return [
            'status' => $http_response_header[0] ?? '200',
            'data' => json_decode($response, true)
        ];
    }
}
?>
```

### Tests JavaScript (Jest)

**1. Configuration Jest :**
```json
// package.json
{
  "scripts": {
    "test": "jest",
    "test:watch": "jest --watch",
    "test:coverage": "jest --coverage"
  },
  "devDependencies": {
    "jest": "^29.0.0",
    "@testing-library/dom": "^9.0.0"
  },
  "jest": {
    "testEnvironment": "jsdom",
    "setupFilesAfterEnv": ["<rootDir>/tests/setup.js"],
    "collectCoverageFrom": [
      "js/**/*.js",
      "!js/tests/**"
    ]
  }
}
```

**2. Test JavaScript :**
```javascript
/**
 * Tests pour le service PurchaseService
 */
import PurchaseService from '../js/purchases/purchases-service.js';
import { ApiClient } from '../js/core/api-client.js';

// Mock du client API
jest.mock('../js/core/api-client.js');

describe('PurchaseService', () => {
    let service;
    let mockApiClient;
    
    beforeEach(() => {
        mockApiClient = new ApiClient();
        service = new PurchaseService({
            apiClient: mockApiClient
        });
    });
    
    test('should save a valid purchase', async () => {
        // Mock de la réponse API
        mockApiClient.post.mockResolvedValue({
            success: true,
            data: { id: '123', label: 'Test Purchase' }
        });
        
        const purchaseData = {
            description: 'Test Purchase',
            montant_ttc: 100.00,
            fournisseur_id: 'supplier-123',
            reference: 'TEST-001'
        };
        
        const result = await service.savePurchase(purchaseData);
        
        expect(result.id).toBe('123');
        expect(mockApiClient.post).toHaveBeenCalledWith(
            expect.stringContaining('create_achat'),
            expect.objectContaining({
                label: 'Test Purchase',
                montantttc: 100.00
            })
        );
    });
    
    test('should validate required fields', async () => {
        const invalidData = {
            description: 'Test'
            // montant_ttc manquant
        };
        
        await expect(service.savePurchase(invalidData))
            .rejects.toThrow('Validation échouée');
    });
});
```

---

## 🚀 Déploiement et CI/CD

### Configuration GitHub Actions

**.github/workflows/ci.yml :**
```yaml
name: YAMO CI/CD Pipeline

on:
  push:
    branches: [ main, develop ]
  pull_request:
    branches: [ main ]

jobs:
  test:
    runs-on: ubuntu-latest
    
    services:
      postgres:
        image: postgres:12
        env:
          POSTGRES_PASSWORD: postgres
          POSTGRES_DB: yamo_test
        options: >-
          --health-cmd pg_isready
          --health-interval 10s
          --health-timeout 5s
          --health-retries 5
    
    steps:
    - uses: actions/checkout@v3
    
    - name: Setup PHP
      uses: shivammathur/setup-php@v2
      with:
        php-version: '7.4'
        extensions: pdo, pdo_pgsql, json, mbstring
        tools: composer:v2
    
    - name: Setup Node.js
      uses: actions/setup-node@v3
      with:
        node-version: '16'
        cache: 'npm'
    
    - name: Install PHP Dependencies
      run: composer install --no-dev --optimize-autoloader
    
    - name: Install Node Dependencies
      run: npm install
    
    - name: Setup Database
      run: |
        psql -h localhost -U postgres -d yamo_test -f install/create_database.sql
    
    - name: Run PHP Tests
      run: ./vendor/bin/phpunit --coverage-clover coverage.xml
    
    - name: Run JavaScript Tests
      run: npm test
    
    - name: Code Quality Check
      run: |
        ./vendor/bin/phpcs api/ classes/ --standard=PSR12
    
    - name: Upload Coverage
      uses: codecov/codecov-action@v3
      with:
        file: ./coverage.xml

  deploy:
    needs: test
    runs-on: ubuntu-latest
    if: github.ref == 'refs/heads/main'
    
    steps:
    - name: Deploy to Production
      run: |
        # Script de déploiement
        echo "Déploiement en production..."
```

### Script de Déploiement

**deploy.sh :**
```bash
#!/bin/bash
# Script de déploiement automatisé

set -e  # Arrêter en cas d'erreur

echo "🚀 Début du déploiement YAMO..."

# Variables
BRANCH=${1:-main}
DEPLOY_DIR="/var/www/yamo"
BACKUP_DIR="/var/backups/yamo/$(date +%Y%m%d_%H%M%S)"

# Vérifications
echo "📋 Vérifications pré-déploiement..."
if [ ! -f ".env" ]; then
    echo "❌ Fichier .env manquant"
    exit 1
fi

# Sauvegarde
echo "💾 Sauvegarde de l'existant..."
sudo mkdir -p $BACKUP_DIR
sudo rsync -av $DEPLOY_DIR/ $BACKUP_DIR/

# Mise à jour du code
echo "📥 Mise à jour du code..."
git fetch origin
git checkout $BRANCH
git pull origin $BRANCH

# Installation des dépendances
echo "📦 Installation des dépendances..."
composer install --no-dev --optimize-autoloader

# Tests
echo "🧪 Exécution des tests..."
./vendor/bin/phpunit
npm test

# Migration de base de données
echo "🗄️ Migration de la base de données..."
php install/migrate.php

# Nettoyage du cache
echo "🧹 Nettoyage du cache..."
php artisan cache:clear

# Redémarrage des services
echo "🔄 Redémarrage des services..."
sudo systemctl reload apache2
sudo systemctl restart php7.4-fpm

# Vérification post-déploiement
echo "✅ Vérification post-déploiement..."
curl -f http://localhost/api/tiers || exit 1

echo "🎉 Déploiement terminé avec succès!"
echo "📝 Logs disponibles dans: $BACKUP_DIR"
```

---

## 📚 Ressources et Outils

### Outils de Développement Recommandés

**1. IDE et Éditeurs :**
- **VS Code** avec extensions PHP, PostgreSQL, JavaScript
- **PhpStorm** (IDE complet pour PHP)
- **DataGrip** (Client PostgreSQL)

**2. Extensions VS Code :**
```json
{
  "recommendations": [
    "bmewburn.vscode-intelephense-client",
    "ms-vscode.vscode-json",
    "bradlc.vscode-tailwindcss",
    "ms-vscode.vscode-typescript-next",
    "ms-vscode.vscode-eslint"
  ]
}
```

**3. Debugging :**
```php
// Configuration Xdebug (php.ini)
zend_extension=xdebug.so
xdebug.mode=debug
xdebug.start_with_request=yes
xdebug.client_host=localhost
xdebug.client_port=9003
xdebug.log=/var/log/xdebug.log
```

### Scripts Utiles

**1. Script de Développement :**
```bash
#!/bin/bash
# dev.sh - Environnement de développement

echo "🛠️ Configuration de l'environnement de développement..."

# Démarrer PostgreSQL
sudo systemctl start postgresql

# Créer la base de développement
createdb yamo_dev 2>/dev/null || true

# Importer le schéma
psql -d yamo_dev -f install/create_database.sql

# Démarrer le serveur PHP
php -S localhost:8080 -t . &
SERVER_PID=$!

echo "✅ Serveur démarré sur http://localhost:8080"
echo "🗄️ Base de données: yamo_dev"
echo "🔄 Appuyez sur Ctrl+C pour arrêter"

# Garder le script en vie
wait $SERVER_PID
```

**2. Script de Reset :**
```bash
#!/bin/bash
# reset.sh - Reset complet de l'environnement

echo "🔄 Reset de l'environnement de développement..."

# Arrêter les services
pkill -f "php -S"

# Supprimer la base
dropdb yamo_dev 2>/dev/null || true

# Recréer la base
createdb yamo_dev
psql -d yamo_dev -f install/create_database.sql

# Nettoyer le cache
rm -rf cache/* logs/*

echo "✅ Environnement réinitialisé!"
```

---

*Guide de Développement YAMO v1.0*  
*Pour les développeurs Contributeurs*  
*Dernière mise à jour : 2025-11-03*