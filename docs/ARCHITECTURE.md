# Architecture du Système - YAMO

## Vue d'ensemble de l'Architecture

YAMO suit une architecture **MVC (Model-View-Controller)** moderne avec des APIs RESTful, optimisée pour les applications web de gestion financière.

---

## 🏗️ Diagramme d'Architecture

```
┌─────────────────────────────────────────────────────────────┐
│                    COUCHE PRÉSENTATION                      │
├─────────────────────────────────────────────────────────────┤
│  🖥️  Interface Utilisateur (index.php)                      │
│     ├─ Dashboard Principal                                  │
│     ├─ Modules de Gestion (Achats, Transactions, etc.)     │
│     └─ Composants UI (Tailwind CSS + Font Awesome)         │
├─────────────────────────────────────────────────────────────┤
│  ⚡  JavaScript Frontend (SPA)                              │
│     ├─ main.js (Logique principale)                        │
│     ├─ Module Purchases (Gestion achats)                   │
│     ├─ API Client (Communication avec backend)             │
│     └─ Utils (Validation, Formatage, etc.)                 │
└─────────────────────────────────────────────────────────────┘
                              │
                              ▼
┌─────────────────────────────────────────────────────────────┐
│                    COUCHE MÉTIER (APIs)                     │
├─────────────────────────────────────────────────────────────┤
│  🌐  APIs RESTful                                           │
│     ├─ transactions.php (Mouvements bancaires)             │
│     ├─ pieces_tresorerie.php (Documents commerciaux)       │
│     ├─ tiers.php (Clients/Fournisseurs)                    │
│     ├─ comptes.php (Comptes bancaires)                     │
│     ├─ categories.php (Catégories produits/services)       │
│     └─ document_manager.php (Gestion fichiers)             │
├─────────────────────────────────────────────────────────────┤
│  🔧  Classes Métier                                         │
│     ├─ Transaction.php (Modèle transaction)                │
│     ├─ Tiers.php (Modèle tiers)                           │
│     ├─ Compte.php (Modèle compte)                         │
│     └─ Database.php (Connexion DB - Singleton)             │
└─────────────────────────────────────────────────────────────┘
                              │
                              ▼
┌─────────────────────────────────────────────────────────────┐
│                      COUCHE DONNÉES                        │
├─────────────────────────────────────────────────────────────┤
│  🗄️  Base de Données PostgreSQL                             │
│     ├─ Tables Principales                                  │
│     │  ├─ transactions (Mouvements bancaires)              │
│     │  ├─ pieces_tresorerie (Documents commerciaux)        │
│     │  ├─ tiers (Clients/Fournisseurs)                    │
│     │  ├─ comptes (Comptes bancaires)                     │
│     │  └─ categories (Catégories)                         │
│     ├─ Contraintes et Relations                           │
│     └─ Index de Performance                               │
└─────────────────────────────────────────────────────────────┘
```

---

## 🏛️ Architecture des Données

### Modèle Conceptuel

#### Entités Principales

**1. Transactions (Mouvements Bancaires)**
```sql
transactions {
    id: UUID (PK)
    type: ENUM ('deposit', 'withdrawal', 'transfer')
    amount: DECIMAL
    description: TEXT
    account_id: UUID (FK → comptes.id)
    category: VARCHAR
    date_operation: DATE
    created_at: TIMESTAMP
}
```

**2. Pièces de Trésorerie (Documents Commerciaux)**
```sql
pieces_tresorerie {
    id: UUID (PK)
    cletypedocument: ENUM ('facture_achat', 'facture_vente', 'devis')
    cletiers: UUID (FK → tiers.id)
    reference: VARCHAR
    date: DATE
    label: TEXT
    montantttc: DECIMAL
    montantht: DECIMAL
    totaltva: DECIMAL
    tauxtva: DECIMAL
    clecompte: UUID (FK → comptes.id) -- Optionnel
    cleetatdocument: ENUM ('brouillon', 'valide', 'paye')
    created_at: TIMESTAMP
}
```

**3. Tiers (Entités Commerciales)**
```sql
tiers {
    id: UUID (PK)
    nom: VARCHAR
    type: ENUM ('client', 'fournisseur')
    email: VARCHAR
    telephone: VARCHAR
    adresse: TEXT
    siret: VARCHAR (Optionnel)
    tva_intra: VARCHAR (Optionnel)
    created_at: TIMESTAMP
}
```

**4. Comptes Bancaires**
```sql
comptes {
    id: UUID (PK)
    nom: VARCHAR
    numero: VARCHAR
    banque: VARCHAR
    type: ENUM ('courant', 'epargne', 'carte')
    solde: DECIMAL
    devise: VARCHAR (défaut: 'EUR')
    created_at: TIMESTAMP
}
```

### Relations entre Entités

```
┌─────────────┐       ┌──────────────┐       ┌─────────────┐
│  Tiers      │◄──────┤Transactions  │       │ Comptes     │
│             │       │              │       │             │
│ - id        │       │ - account_id │◄──────┤ - id        │
│ - type      │       │ - amount     │       │ - nom       │
│ - nom       │       │ - type       │       │ - solde     │
└─────────────┘       └──────────────┘       └─────────────┘
       ▲                     ▲                       ▲
       │                     │                       │
       │       ┌─────────────┴───────────────────────┘
       │       │
       │       ▼
       │  ┌─────────────────┐
       └─►│ Pieces_tresorer │
          │                 │
          │ - cletiers      │
          │ - montantttc    │
          │ - type          │
          └─────────────────┘
```

---

## 🌐 Architecture des APIs

### Pattern RESTful

Chaque ressource suit les conventions REST :

```
Ressource: /api/{resource}.php

GET    /{resource}.php          → Lister (avec pagination)
GET    /{resource}.php?id={id}  → Obtenir un élément
POST   /{resource}.php          → Créer
PUT    /{resource}.php?id={id}  → Modifier
DELETE /{resource}.php?id={id}  → Supprimer
```

### Flux de Données API

```
┌─────────────┐    1. Requête HTTP     ┌─────────────┐
│   Client    │─────────────────────►│    API      │
│ (Frontend)  │                       │ (PHP)       │
└─────────────┘                       └─────────────┘
       ▲                                    │
       │                                    ▼
       │                            ┌─────────────┐
       │                            │ Validation  │
       │                            │  & Routing  │
       │                            └─────────────┘
       │                                    │
       │                                    ▼
       │                            ┌─────────────┐
       │                            │ Business    │
       │                            │  Logic      │
       │                            └─────────────┘
       │                                    │
       │                                    ▼
       │                            ┌─────────────┐
       │                            │   Database  │
       │                            │ (PostgreSQL)│
       │                            └─────────────┘
       │                                    │
       │                                    ▼
       │                            ┌─────────────┐
       │                            │   Response  │
       │                            │    (JSON)   │
       │                            └─────────────┘
       │                                    │
       └────────────────────────────────────┘
```

### Structure Standard d'une API

```php
<?php
// 1. Configuration Headers et CORS
header('Content-Type: application/json');
// ...

// 2. Chargement des dépendances
require_once '../config/database.php';
require_once '../classes/Transaction.php';

// 3. Récupération des paramètres
$method = $_SERVER['REQUEST_METHOD'];
$action = $_GET['action'] ?? '';

// 4. Routing des méthodes HTTP
switch ($method) {
    case 'GET':
        handleGet($db, $action);
        break;
    case 'POST':
        $input = json_decode(file_get_contents('php://input'), true);
        handlePost($db, $input, $action);
        break;
    // ...
}

// 5. Fonctions de traitement
function handleGet($db, $action) {
    switch ($action) {
        case 'list':
            // Logique de listing avec pagination
            break;
        case 'get':
            // Logique de récupération d'un élément
            break;
    }
}

function handlePost($db, $input, $action) {
    // Validation des données
    validateInput($input);
    
    // Traitement métier
    $result = processData($db, $input);
    
    // Réponse JSON
    jsonResponse([
        'success' => true,
        'data' => $result,
        'message' => 'Opération réussie'
    ]);
}
?>
```

---

## 🎨 Architecture Frontend

### Structure JavaScript

```
js/
├── main.js                    # Point d'entrée principal
│   ├── Config & Utils         # Configuration globale
│   ├── Event Handlers         # Gestionnaires d'événements
│   ├── API Client             # Communication avec backend
│   └── State Management       # État global de l'app
├── purchases/                 # Module achats
│   ├── purchases-save.js     # Sauvegarde des achats
│   ├── purchases-modal.js    # Interface modale
│   ├── purchases-data.js     # Gestion des données
│   ├── purchases-validation.js # Validation
│   └── purchases-navigation.js # Navigation
└── components/               # Composants réutilisables
    ├── api-client.js         # Client HTTP générique
    ├── form-validator.js     # Validation formulaires
    └── ui-helpers.js         # Assistants UI
```

### Pattern d'Application

```javascript
// Structure type d'un module
const PurchasesModule = {
    // Configuration du module
    config: {
        apiEndpoint: 'api/pieces_tresorerie.php',
        validationRules: { /* règles */ },
        ui: { /* sélecteurs DOM */ }
    },
    
    // État du module
    state: {
        currentPurchases: [],
        isLoading: false,
        editingId: null
    },
    
    // Initialisation
    init() {
        this.bindEvents();
        this.loadPurchases();
    },
    
    // Gestionnaires d'événements
    bindEvents() {
        document.getElementById('new-purchase-btn')
            .addEventListener('click', this.openModal.bind(this));
    },
    
    // Méthodes métier
    async savePurchase(data) {
        // Validation
        const validation = this.validate(data);
        if (!validation.valid) {
            throw new Error('Données invalides');
        }
        
        // Appel API
        return await this.apiCall('create_achat', data);
    },
    
    // Communication API
    async apiCall(action, data) {
        const response = await fetch(`${this.config.apiEndpoint}?action=${action}`, {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify(data)
        });
        
        return await response.json();
    }
};
```

---

## 🗄️ Architecture Base de Données

### Design Pattern : Repository

Chaque entité majeure a sa classe Repository :

```php
class TransactionRepository {
    private $db;
    
    public function __construct($database) {
        $this->db = $database;
    }
    
    public function create($data) {
        $sql = "INSERT INTO transactions (type, amount, description, account_id) 
                VALUES (:type, :amount, :description, :account_id)";
        
        $stmt = $this->db->prepare($sql);
        $stmt->execute([
            ':type' => $data['type'],
            ':amount' => $data['amount'],
            ':description' => $data['description'],
            ':account_id' => $data['account_id']
        ]);
        
        return $this->db->lastInsertId();
    }
    
    public function findById($id) {
        $sql = "SELECT t.*, c.nom as compte_nom 
                FROM transactions t 
                LEFT JOIN comptes c ON t.account_id = c.id 
                WHERE t.id = :id";
        
        $stmt = $this->db->prepare($sql);
        $stmt->execute([':id' => $id]);
        
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }
    
    public function findAll($filters = []) {
        $sql = "SELECT t.*, c.nom as compte_nom 
                FROM transactions t 
                LEFT JOIN comptes c ON t.account_id = c.id 
                WHERE 1=1";
        
        $params = [];
        
        // Ajouter les filtres dynamiquement
        if (!empty($filters['account_id'])) {
            $sql .= " AND t.account_id = :account_id";
            $params[':account_id'] = $filters['account_id'];
        }
        
        if (!empty($filters['date_from'])) {
            $sql .= " AND t.date_operation >= :date_from";
            $params[':date_from'] = $filters['date_from'];
        }
        
        $sql .= " ORDER BY t.date_operation DESC";
        
        // Pagination
        if (isset($filters['limit'])) {
            $offset = (($filters['page'] ?? 1) - 1) * $filters['limit'];
            $sql .= " LIMIT :limit OFFSET :offset";
            $params[':limit'] = $filters['limit'];
            $params[':offset'] = $offset;
        }
        
        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}
```

### Stratégies d'Optimisation

**1. Index de Performance**
```sql
-- Index pour les requêtes fréquentes
CREATE INDEX idx_transactions_date ON transactions(date_operation);
CREATE INDEX idx_transactions_account ON transactions(account_id);
CREATE INDEX idx_pieces_tresorerie_tiers ON pieces_tresorerie(cletiers);
CREATE INDEX idx_pieces_tresorerie_date ON pieces_tresorerie(date);

-- Index composites pour les requêtes complexes
CREATE INDEX idx_transactions_account_date ON transactions(account_id, date_operation);
CREATE INDEX idx_pieces_tiers_type_date ON pieces_tresorerie(cletiers, cletypedocument, date);
```

**2. Pagination Efficace**
```sql
-- Utilisation de LIMIT et OFFSET avec index
SELECT * FROM transactions 
WHERE account_id = ? AND date_operation >= ? 
ORDER BY date_operation DESC 
LIMIT 20 OFFSET 40;
```

**3. Requêtes Optimisées**
```sql
-- Éviter le SELECT * pour les listes
SELECT id, type, amount, description, date_operation 
FROM transactions 
WHERE account_id = ? 
ORDER BY date_operation DESC 
LIMIT 50;

-- Utiliser COUNT avec les mêmes filtres
SELECT COUNT(*) as total 
FROM transactions 
WHERE account_id = ? AND date_operation >= ?;
```

---

## 🔒 Architecture de Sécurité

### Couche Authentification

```php
class SecurityManager {
    /**
     * Validation des tokens CSRF
     */
    public function validateCSRF($token) {
        return isset($_SESSION['csrf_token']) && 
               hash_equals($_SESSION['csrf_token'], $token);
    }
    
    /**
     * Génération de token CSRF
     */
    public function generateCSRF() {
        $token = bin2hex(random_bytes(32));
        $_SESSION['csrf_token'] = $token;
        return $token;
    }
    
    /**
     * Sanitisation des données d'entrée
     */
    public function sanitizeInput($input) {
        if (is_array($input)) {
            return array_map([$this, 'sanitizeInput'], $input);
        }
        return htmlspecialchars(strip_tags(trim($input)), ENT_QUOTES, 'UTF-8');
    }
    
    /**
     * Validation des permissions
     */
    public function checkPermission($action, $resource) {
        // Logique de contrôle d'accès
        return $this->userHasPermission($this->getCurrentUser(), $action, $resource);
    }
}
```

### Configuration de Sécurité

**Headers de Sécurité :**
```php
// Dans chaque API
header('X-Content-Type-Options: nosniff');
header('X-Frame-Options: DENY');
header('X-XSS-Protection: 1; mode=block');
header('Strict-Transport-Security: max-age=31536000; includeSubDomains');
```

**Protection CSRF :**
```javascript
// Ajouter automatiquement le token CSRF aux requêtes
function apiCall(url, options = {}) {
    const csrfToken = document.querySelector('meta[name="csrf-token"]').content;
    
    options.headers = {
        ...options.headers,
        'X-CSRF-Token': csrfToken
    };
    
    return fetch(url, options);
}
```

---

## 📊 Architecture de Performance

### Cache Application

```php
class CacheManager {
    private $cacheDir;
    
    public function __construct($cacheDir = '../cache/') {
        $this->cacheDir = $cacheDir;
        if (!is_dir($this->cacheDir)) {
            mkdir($this->cacheDir, 0755, true);
        }
    }
    
    public function get($key) {
        $file = $this->cacheDir . md5($key) . '.cache';
        
        if (file_exists($file)) {
            $data = unserialize(file_get_contents($file));
            
            // Vérifier l'expiration
            if ($data['expires'] > time()) {
                return $data['value'];
            }
            
            // Supprimer le fichier expiré
            unlink($file);
        }
        
        return null;
    }
    
    public function set($key, $value, $ttl = 3600) {
        $file = $this->cacheDir . md5($key) . '.cache';
        $data = [
            'value' => $value,
            'expires' => time() + $ttl
        ];
        
        file_put_contents($file, serialize($data));
    }
}
```

### Optimisation Frontend

**Chargement Différé :**
```javascript
// Chargement à la demande des modules
const loadModule = (moduleName) => {
    return import(`./modules/${moduleName}.js`).then(module => {
        return module.default();
    });
};

// Lazy loading des données
const loadDataOnScroll = () => {
    const observer = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                loadMoreData();
                observer.unobserve(entry.target);
            }
        });
    });
};
```

---

## 🚀 Évolutivité et Maintenance

### Structure Modulaire

Le code est organisé en modules indépendants :

```
src/
├── modules/          # Modules métier
│   ├── transactions/ # Module transactions
│   ├── purchases/    # Module achats
│   └── reports/      # Module rapports
├── core/             # Classes fondamentales
│   ├── Database.php
│   ├── Security.php
│   └── Cache.php
├── services/         # Services transversaux
│   ├── EmailService.php
│   ├── PdfService.php
│   └── ExportService.php
└── utils/            # Utilitaires
    ├── DateHelper.php
    ├── NumberHelper.php
    └── StringHelper.php
```

### Points d'Extension

**1. Ajout d'un Nouveau Module :**
```php
// 1. Créer la classe du module
class NewModule {
    public function process() {
        // Logique métier
    }
}

// 2. Créer l'API correspondante
// api/new_module.php

// 3. Ajouter les routes JavaScript
// js/modules/new-module.js

// 4. Intégrer dans l'interface
// index.php
```

**2. Services Transversaux :**
```php
class NotificationService {
    public function sendEmail($to, $subject, $body) {
        // Service d'envoi d'emails
    }
    
    public function sendSMS($to, $message) {
        // Service d'envoi de SMS
    }
}

// Utilisable dans tous les modules
$notification = new NotificationService();
$notification->sendEmail($userEmail, 'Nouveau achat créé', $content);
```

---

## 📝 Conventions de Codage

### Standards PHP

- **PSR-12** pour le formatage du code
- **DocBlocks** pour la documentation des fonctions
- **Nommage** : camelCase pour les variables, PascalCase pour les classes
- **Constantes** : UPPER_CASE avec underscores

```php
<?php
/**
 * Classe pour la gestion des transactions bancaires
 * 
 * @package YAMO
 * @author MiniMax Agent
 * @version 1.0.0
 */
class TransactionService 
{
    /** @var Database Instance de la base de données */
    private $database;
    
    /** @var CacheManager Gestionnaire de cache */
    private $cache;
    
    /**
     * Constructeur avec injection de dépendances
     * 
     * @param Database $database Instance de base de données
     * @param CacheManager $cache Gestionnaire de cache
     */
    public function __construct(Database $database, CacheManager $cache = null)
    {
        $this->database = $database;
        $this->cache = $cache;
    }
    
    /**
     * Crée une nouvelle transaction
     * 
     * @param array $transactionData Données de la transaction
     * @return array Résultat de l'opération
     * @throws InvalidArgumentException Si les données sont invalides
     */
    public function createTransaction(array $transactionData): array
    {
        // Validation
        $this->validateTransactionData($transactionData);
        
        // Traitement
        $result = $this->processTransaction($transactionData);
        
        return [
            'success' => true,
            'data' => $result,
            'message' => 'Transaction créée avec succès'
        ];
    }
}
?>
```

### Standards JavaScript

- **ES6+** pour la syntaxe moderne
- **Modules ES6** pour l'organisation du code
- **Async/Await** pour la gestion asynchrone
- **JSDoc** pour la documentation

```javascript
/**
 * Service pour la gestion des achats
 * @module Purchases
 */

class PurchaseService {
    /**
     * Constructeur
     * @param {ApiClient} apiClient - Client API configuré
     */
    constructor(apiClient) {
        this.apiClient = apiClient;
        this.config = {
            endpoint: 'api/pieces_tresorerie.php',
            cacheTimeout: 300000 // 5 minutes
        };
    }
    
    /**
     * Sauvegarde un achat
     * @param {Object} purchaseData - Données de l'achat
     * @returns {Promise<Object>} Résultat de la sauvegarde
     * @throws {ValidationError} Si les données sont invalides
     */
    async savePurchase(purchaseData) {
        // Validation
        this.validatePurchaseData(purchaseData);
        
        // Appel API
        const response = await this.apiClient.post(
            `${this.config.endpoint}?action=create_achat`,
            purchaseData
        );
        
        if (!response.success) {
            throw new Error(response.message);
        }
        
        return response.data;
    }
    
    /**
     * Valide les données d'achat
     * @param {Object} data - Données à valider
     * @throws {ValidationError} Si la validation échoue
     * @private
     */
    validatePurchaseData(data) {
        const required = ['label', 'montantttc', 'cletiers'];
        
        for (const field of required) {
            if (!data[field]) {
                throw new ValidationError(`Champ requis manquant: ${field}`);
            }
        }
        
        if (data.montantttc <= 0) {
            throw new ValidationError('Le montant doit être positif');
        }
    }
}

export default PurchaseService;
```

---

*Architecture YAMO v1.0*  
*Documentation technique complète*  
*Dernière mise à jour : 2025-11-03*