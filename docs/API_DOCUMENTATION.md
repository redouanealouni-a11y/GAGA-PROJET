# Documentation API - YAMO

## Vue d'ensemble

Cette documentation décrit en détail toutes les APIs REST de YAMO, leurs endpoints, paramètres, formats de réponse et exemples d'utilisation.

---

## 📋 Configuration Générale

### Headers HTTP Standards

Tous les endpoints YAMO utilisent les headers suivants :

```http
Content-Type: application/json
Access-Control-Allow-Origin: *
Access-Control-Allow-Methods: GET, POST, PUT, DELETE, OPTIONS
Access-Control-Allow-Headers: Content-Type, Authorization
```

### Format de Réponse Standard

**Succès (200/201) :**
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

**Erreur (400/404/500) :**
```json
{
    "success": false,
    "error": "VALIDATION_ERROR",
    "message": "Description détaillée de l'erreur",
    "details": {
        "field": "email",
        "value": "invalid-email",
        "rule": "format"
    },
    "timestamp": "2025-11-03T16:17:45Z"
}
```

---

## 🏦 API Transactions

**Base URL :** `/api/transactions.php`

### Description
Gère les transactions bancaires (mouvements de compte) : dépôts, retraits, virements, etc.

### Endpoints

#### Créer une Transaction
```http
POST /api/transactions.php
```

**Paramètres Body JSON :**
```json
{
    "type": "deposit|withdrawal|transfer",
    "amount": 1000.50,
    "description": "Vente produit ABC",
    "account_id": "uuid-du-compte",
    "category": "ventes|achats|divers",
    "date": "2025-11-03", // Optionnel, par défaut aujourd'hui
    "reference": "TXN-2025-001", // Optionnel
    "destination_account_id": "uuid-compte-destination" // Pour les virements uniquement
}
```

**Règles de Validation :**
- `type` : Obligatoire, doit être "deposit", "withdrawal" ou "transfer"
- `amount` : Obligatoire, doit être un nombre positif
- `description` : Obligatoire, chaîne de 1-255 caractères
- `account_id` : Obligatoire, doit exister dans la base
- `category` : Optionnel, défaut "divers"
- `destination_account_id` : Obligatoire pour les transferts

**Exemples :**

*Dépôt :*
```json
{
    "type": "deposit",
    "amount": 2500.00,
    "description": "Paiement client XYZ",
    "account_id": "123e4567-e89b-12d3-a456-426614174000",
    "category": "ventes"
}
```

*Virement :*
```json
{
    "type": "transfer",
    "amount": 500.00,
    "description": "Virement interne",
    "account_id": "123e4567-e89b-12d3-a456-426614174000",
    "destination_account_id": "987fcdeb-51a2-43d1-9c4f-123456789abc",
    "category": "divers"
}
```

#### Lister les Transactions
```http
GET /api/transactions.php?action=list&page=1&limit=50&account_id=uuid&category=ventes&date_from=2025-01-01&date_to=2025-12-31
```

**Paramètres Query :**
- `action` : "list" (obligatoire)
- `page` : Numéro de page (défaut: 1)
- `limit` : Nombre d'éléments par page (défaut: 50, max: 100)
- `account_id` : Filtrer par compte (optionnel)
- `category` : Filtrer par catégorie (optionnel)
- `date_from` : Date de début (format YYYY-MM-DD)
- `date_to` : Date de fin (format YYYY-MM-DD)
- `search` : Recherche textuelle dans description (optionnel)

#### Obtenir une Transaction
```http
GET /api/transactions.php?action=get&id=uuid-transaction
```

**Réponse :**
```json
{
    "success": true,
    "data": {
        "id": "uuid-transaction",
        "type": "deposit",
        "amount": 2500.00,
        "description": "Paiement client XYZ",
        "account_id": "uuid-compte",
        "category": "ventes",
        "date": "2025-11-03",
        "created_at": "2025-11-03T10:30:00Z",
        "account": {
            "nom": "Compte Courant",
            "numero": "12345678901"
        }
    }
}
```

---

## 📄 API Pièces de Trésorerie

**Base URL :** `/api/pieces_tresorerie.php`

### Description
Gère les documents commerciaux (achats, ventes, factures, devis).

### Endpoints

#### Créer un Achat
```http
POST /api/pieces_tresorerie.php?action=create_achat
```

**Paramètres Body JSON :**
```json
{
    "label": "Achat fournitures bureau",
    "montantttc": 150.00,
    "cletiers": "uuid-fournisseur",
    "reference": "FACT-2025-001",
    "date": "2025-11-03",
    "dateecheance": "2025-12-03", // Optionnel
    "montantht": 126.05, // Optionnel, calculé automatiquement
    "totaltva": 23.95, // Optionnel, calculé automatiquement
    "tauxtva": 19.00, // Optionnel, défaut 19
    "remise": 0.00, // Optionnel
    "note": "Note interne optionnelle",
    "clecompte": "uuid-compte", // Optionnel
    "payement": "especes|cheque|virement|carte" // Optionnel
}
```

**Règles de Validation :**
- `label` : Obligatoire, description de l'achat
- `montantttc` : Obligatoire, montant total TTC
- `cletiers` : Obligatoire, ID du fournisseur
- `reference` : Optionnel, numéro de facture
- `date` : Optionnel, défaut aujourd'hui
- Les montants HT/TVA sont calculés automatiquement si non fournis

#### Créer une Vente
```http
POST /api/pieces_tresorerie.php?action=create_vente
```

**Paramètres identiques à create_achat, mais :**
- `cletiers` doit être un client (pas un fournisseur)
- Type de document automatiquement défini comme "facture_vente"

#### Lister les Documents
```http
GET /api/pieces_tresorerie.php?action=list&type=achat&page=1&limit=50
```

**Paramètres Query :**
- `action` : "list" (obligatoire)
- `type` : "achat" ou "vente" (optionnel)
- `cletiers` : Filtrer par tiers (optionnel)
- `cleetatdocument` : Filtrer par état (brouillon, valide, paye) (optionnel)
- `date_from` / `date_to` : Filtrer par date (optionnel)
- `search` : Recherche textuelle (optionnel)

---

## 👥 API Tiers

**Base URL :** `/api/tiers.php`

### Description
Gère les entités commerciales : clients et fournisseurs.

### Endpoints

#### Lister les Tiers
```http
GET /api/tiers?type=fournisseur&page=1&limit=50
```

**Paramètres Query :**
- `type` : "client", "fournisseur" ou null (tous)
- `page` : Numéro de page (défaut: 1)
- `limit` : Nombre d'éléments par page (défaut: 50)
- `search` : Recherche textuelle dans nom/email (optionnel)

**Réponse :**
```json
{
    "success": true,
    "data": {
        "tiers": [
            {
                "id": "uuid-tier",
                "nom": "Entreprise ABC SARL",
                "type": "fournisseur",
                "email": "contact@abc.fr",
                "telephone": "+33123456789",
                "adresse": "123 Rue Example, 75000 Paris",
                "siret": "12345678901234", // Optionnel
                "tva_intra": "FR12345678901", // Optionnel
                "created_at": "2025-11-03T10:30:00Z"
            }
        ],
        "pagination": {
            "page": 1,
            "limit": 50,
            "total": 25,
            "pages": 1
        }
    }
}
```

#### Créer un Tiers
```http
POST /api/tiers
Content-Type: application/json

{
    "nom": "Nouveau Client SARL",
    "type": "client|fournisseur",
    "email": "contact@nouveau-client.fr",
    "telephone": "+33987654321",
    "adresse": "456 Nouvelle Rue, 69000 Lyon",
    "siret": "98765432109876", // Optionnel
    "tva_intra": "FR98765432109" // Optionnel
}
```

#### Mettre à jour un Tiers
```http
PUT /api/tiers/{id}
Content-Type: application/json

{
    "nom": "Nom modifié",
    "email": "nouveau@email.fr"
}
```

#### Supprimer un Tiers
```http
DELETE /api/tiers/{id}
```

---

## 💰 API Comptes

**Base URL :** `/api/comptes.php`

### Description
Gère les comptes bancaires et leurs soldes.

### Endpoints

#### Lister les Comptes
```http
GET /api/comptes
```

**Réponse :**
```json
{
    "success": true,
    "data": {
        "comptes": [
            {
                "id": "uuid-compte",
                "nom": "Compte Courant",
                "numero": "12345678901",
                "banque": "Banque Exemple",
                "type": "courant|epargne|carte",
                "solde": 15250.75,
                "devise": "EUR",
                "date_derniere_operations": "2025-11-03",
                "created_at": "2025-01-15T09:00:00Z"
            }
        ]
    }
}
```

#### Obtenir le Solde d'un Compte
```http
GET /api/comptes/{id}/solde
```

#### Créer un Compte
```http
POST /api/comptes
Content-Type: application/json

{
    "nom": "Compte Épargne",
    "numero": "98765432109",
    "banque": "Banque Exemple",
    "type": "epargne",
    "solde_initial": 5000.00
}
```

---

## 🔐 Gestion des Erreurs

### Codes d'Erreur Standards

| Code | Description | Exemple |
|------|-------------|---------|
| `VALIDATION_ERROR` | Données d'entrée invalides | Format email incorrect |
| `NOT_FOUND` | Ressource inexistante | ID tiers introuvable |
| `DUPLICATE_ENTRY` | Doublon détecté | Numéro facture existant |
| `CONSTRAINT_VIOLATION` | Violation contrainte DB | Clé étrangère manquante |
| `PERMISSION_DENIED` | Accès interdit | Action non autorisée |
| `SERVER_ERROR` | Erreur interne serveur | Problème base de données |

### Messages d'Erreur Détaillés

```json
{
    "success": false,
    "error": "VALIDATION_ERROR",
    "message": "Les données fournies ne sont pas valides",
    "details": {
        "field_errors": {
            "email": "Format email invalide",
            "montantttc": "Le montant doit être positif"
        },
        "global_errors": [
            "Le fournisseur spécifié n'existe pas"
        ]
    },
    "timestamp": "2025-11-03T16:17:45Z"
}
```

---

## 🧪 Tests et Développement

### Utiliser avec cURL

**Créer une transaction :**
```bash
curl -X POST http://localhost/api/transactions.php \
  -H "Content-Type: application/json" \
  -d '{
    "type": "deposit",
    "amount": 1000.00,
    "description": "Test API",
    "account_id": "uuid-compte"
  }'
```

**Lister les fournisseurs :**
```bash
curl "http://localhost/api/tiers?type=fournisseur"
```

### Utiliser avec JavaScript

```javascript
// Créer un achat
const response = await fetch('/api/pieces_tresorerie.php?action=create_achat', {
    method: 'POST',
    headers: {
        'Content-Type': 'application/json'
    },
    body: JSON.stringify({
        label: 'Achat test',
        montantttc: 100.00,
        cletiers: 'uuid-fournisseur'
    })
});

const result = await response.json();
if (result.success) {
    console.log('Achat créé:', result.data);
} else {
    console.error('Erreur:', result.message);
}
```

---

## 📊 Limites et Performances

### Limites de l'API
- **Pagination** : Maximum 100 éléments par page
- **Rate Limiting** : 1000 requêtes par heure par IP
- **Payload** : Maximum 10MB par requête
- **Timeouts** : 30 secondes maximum par requête

### Optimisations Recommandées
- Utiliser la pagination pour les grandes listes
- Filtrer les données avec les paramètres query
- Mettre en cache les données fréquemment accédées
- Utiliser les индекс de base de données appropriés

---

*Documentation API YAMO v1.0*  
*Dernière mise à jour : 2025-11-03*