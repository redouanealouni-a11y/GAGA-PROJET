# Guide Utilisateur - YAMO

## 🎯 Bienvenue dans YAMO

YAMO est votre solution complète de gestion financière. Ce guide vous accompagne dans l'utilisation quotidienne de l'application pour gérer vos finances d'entreprise de manière efficace et professionnelle.

---

## 🚀 Première Connexion

### Accès à l'Application

1. **Ouvrir votre navigateur** (Chrome, Firefox, Safari, Edge)
2. **Accéder à l'URL** fournie par votre administrateur système
3. **Page d'accueil** : Le dashboard principal s'affiche automatiquement

### Interface Principale

```
┌─────────────────────────────────────────────────────────────┐
│  🏠 YAMO - Gestion de Caisse Régie       [🔔] [⚙️] [👤]  │
├─────────────────────────────────────────────────────────────┤
│                                                             │
│  ┌─────────────┐  ┌─────────────┐  ┌─────────────┐          │
│  │💰 Solde Total│  │📊 Trans. Jour│  │🛒 Achats Mois│          │
│  │  25 430 €   │  │      12      │  │     8       │          │
│  └─────────────┘  └─────────────┘  └─────────────┘          │
│                                                             │
│  ┌─────────────────────────────────────────────────────┐   │
│  │  📈 Évolution des Finances (6 derniers mois)       │   │
│  │  [Graphique en courbe avec revenus/dépenses]       │   │
│  └─────────────────────────────────────────────────────┘   │
│                                                             │
│  ┌─────────────┐  ┌─────────────┐  ┌─────────────┐          │
│  │➕ Nouveau   │  │📋 Voir Tout │  │📊 Rapports  │          │
│  │   Achat     │  │Transactions │  │   Détaillés │          │
│  └─────────────┘  └─────────────┘  └─────────────┘          │
└─────────────────────────────────────────────────────────────┘
```

---

## 🏠 Dashboard Principal

### Cartes de Synthèse

**💰 Solde Total :**
- Affiche la somme de tous vos comptes bancaires
- Mise à jour en temps réel après chaque transaction
- Couleur verte si positif, rouge si négatif

**📊 Transactions du Jour :**
- Nombre de transactions enregistrées aujourd'hui
- Clic pour accéder directement à la liste
- Triées par heure d'enregistrement

**🛒 Achats du Mois :**
- Total des achats enregistrés ce mois
- Inclut les factures fournisseurs et dépenses
- Lien vers le module achats détaillé

### Graphique d'Évolution

**📈 Évolution des Finances :**
- Graphique en courbe sur 6 mois
- Courbe verte : Revenus (ventes, dépôts)
- Courbe rouge : Dépenses (achats, retraits)
- Zone ombrée : Bénéfices/pertes

**Actions du Graphique :**
- **Hover** : Détails d'un mois spécifique
- **Clic** : Accès aux rapports du mois sélectionné
- **Légende** : Masquer/afficher les courbes

---

## 💳 Gestion des Transactions

### Ajouter une Transaction

**1. Accéder au Module :**
- Clic sur "➕ Nouvelle Transaction" (dashboard)
- Ou navigation : Menu → Transactions → Ajouter

**2. Formulaire de Saisie :**

```
┌─────────────────────────────────────────────────────────┐
│  ➕ Nouvelle Transaction                              │
├─────────────────────────────────────────────────────────┤
│                                                         │
│  Type de Transaction:  [Virement ▼]                   │
│  Compte:               [Compte Courant ▼]             │
│  Montant:              [1 000.50 €]                   │
│  Description:          [Paiement client ABC...]       │
│  Catégorie:            [Ventes ▼]                     │
│  Date:                 [03/11/2025]                   │
│  Référence:            [VIR-2025-001] (optionnel)     │
│                                                         │
│  ┌─────────────────────────────────────────────────┐   │
│  │         [💾 Enregistrer]  [❌ Annuler]        │   │
│  └─────────────────────────────────────────────────┘   │
└─────────────────────────────────────────────────────────┘
```

**3. Types de Transactions :**

- **💰 Dépôt :** Argent qui entre sur le compte
  - Ventes encaissées
  - Remboursements
  - Intérêts bancaires

- **💸 Retrait :** Argent qui sort du compte
  - Paiements fournisseurs
  - Frais bancaires
  - Retraits d'espèces

- **🔄 Virement :** Mouvement entre comptes
  - Transfert d'épargne vers compte courant
  - Répartition entre comptes professionnels

**4. Validation Automatique :**
- ✅ Vérification du solde disponible (retraits/virements)
- ✅ Validation du format des montants
- ✅ Contrôle de cohérence des dates

### Historique des Transactions

**📋 Liste des Transactions :**

```
┌─────────────────────────────────────────────────────────────┐
│  📋 Historique des Transactions          [🔍 Recherche]   │
├─────────────────────────────────────────────────────────────┤
│                                                             │
│  📅 Date    │ Type    │ Description           │ Montant    │
│  ──────────────────────────────────────────────────────────│
│  03/11/25   │ 💰      │ Vente produit ABC     │ +2 500,00€│
│  03/11/25   │ 💸      │ Achat fournitures     │ -150,50€  │
│  02/11/25   │ 🔄      │ Virement interne      │ +1 000€   │
│  02/11/25   │ 💰      │ Paiement client XYZ   │ +850,00€  │
│                                                             │
│  [◀ Précédent]  Page 1/5  [Suivant ▶]                   │
└─────────────────────────────────────────────────────────────┘
```

**Filtres Disponibles :**
- **📅 Période :** Aujourd'hui, 7 jours, 30 jours, personnalisé
- **💳 Compte :** Tous les comptes ou compte spécifique
- **🏷️ Catégorie :** Filtrer par type de transaction
- **🔍 Recherche :** Texte libre dans la description

**Actions sur les Transactions :**
- **👁️ Voir :** Détails complets de la transaction
- **✏️ Modifier :** Changer description, catégorie (si pas validée)
- **🗑️ Supprimer :** Suppression avec confirmation

---

## 🛒 Gestion des Achats

### Créer un Nouvel Achat

**1. Accès au Module :**
- Clic sur "➕ Nouvel Achat" (dashboard)
- Ou menu : Achats → Nouveau

**2. Formulaire d'Achat :**

```
┌─────────────────────────────────────────────────────────────┐
│  🛒 Nouvel Achat                                        │
├─────────────────────────────────────────────────────────────┤
│                                                             │
│  Informations Obligatoires:                                │
│  Fournisseur:           [Entreprise ABC SARL ▼]          │
│  Référence:             [FACT-2025-001]                  │
│  Montant TTC:           [1 250,00 €]                     │
│  Date facture:          [03/11/2025]                     │
│                                                             │
│  Informations Complémentaires:                             │
│  Description:           [Achat matériel informatique...]   │
│  Date échéance:         [03/12/2025] (optionnel)         │
│  Compte bancaire:       [Compte Courant ▼] (optionnel)   │
│  Mode de paiement:      [Virement ▼] (optionnel)         │
│  Notes internes:        [Commentaire privé...]           │
│                                                             │
│  ┌─────────────────────────────────────────────────────┐   │
│  │     [💾 Enregistrer & Fermer]  [❌ Annuler]        │   │
│  └─────────────────────────────────────────────────────┘   │
└─────────────────────────────────────────────────────────────┘
```

**3. Calculs Automatiques :**
- **Montant HT :** Calculé automatiquement (TTC ÷ 1.19)
- **TVA :** Calculée automatiquement (TTC - HT)
- **Taux TVA :** 19% par défaut, modifiable

**4. États d'Achat :**
- **📝 Brouillon :** Création, modification possible
- **✅ Validé :** Confirmé, plus de modification
- **💰 Payé :** Réglé, enlace avec compte bancaire

### Liste des Achats

**📊 Tableau de Bord Achats :**

```
┌─────────────────────────────────────────────────────────────┐
│  🛒 Mes Achats                                [➕ Nouveau] │
├─────────────────────────────────────────────────────────────┤
│                                                             │
│  ┌─ Filtres: ─┬─ Période: ─┬─ État: ─┬─ [🔍 Recherche] ┐   │
│  │[Toutes ▼]  │[30 jours ▼]│[Tous ▼]  │                 │   │
│  └────────────┴─────────────┴─────────┴─────────────────┘   │
│                                                             │
│  Référence     │Fournisseur          │Montant │État        │
│  ──────────────────────────────────────────────────────────│
│  FACT-2025-001│Entreprise ABC SARL  │1 250€  │📝Brouillon │
│  FACT-2025-002│Fournisseur XYZ Ltd  │890€    │✅Validé    │
│  FACT-2025-003│Prestataire Service  │2 150€  │💰Payé      │
│                                                             │
│  [◀ Précédent]  Page 1/3  [Suivant ▶]                   │
└─────────────────────────────────────────────────────────────┘
```

**Actions Disponibles :**
- **👁️ Voir :** Détails complets et pièces jointes
- **✏️ Modifier :** Si en état brouillon uniquement
- **✅ Valider :** Confirmer l'achat (brouillon → validé)
- **💰 Marquer Payé :** Indiquer le règlement
- **📎 Documents :** Ajouter/scar/télécharger fichiers

---

## 👥 Gestion des Tiers

### Ajouter un Fournisseur/Client

**1. Accès :**
- Menu : Tiers → Nouveau
- Ou depuis un achat : "➕ Ajouter fournisseur"

**2. Formulaire Tiers :**

```
┌─────────────────────────────────────────────────────────────┐
│  👥 Nouveau Tiers                                      │
├─────────────────────────────────────────────────────────────┤
│                                                             │
│  Type:                 [Fournisseur ▼]                    │
│  Nom:                  [Entreprise ABC SARL]              │
│  Email:                [contact@abc.fr]                   │
│  Téléphone:            [+33 1 23 45 67 89]               │
│                                                             │
│  Adresse:                                             │
│  Rue:                   [123 Rue de la République]       │
│  Code postal:           [75001]                          │
│  Ville:                 [Paris]                          │
│  Pays:                  [France]                         │
│                                                             │
│  Informations Légales:                                   │
│  SIRET:                 [123 456 789 01234]              │
│  TVA Intracommunautaire: [FR12345678901] (optionnel)     │
│                                                             │
│  ┌─────────────────────────────────────────────────────┐   │
│  │         [💾 Enregistrer]  [❌ Annuler]            │   │
│  └─────────────────────────────────────────────────────┘   │
└─────────────────────────────────────────────────────────────┘
```

### Liste et Recherche des Tiers

**🔍 Recherche Rapide :**
- **Barre de recherche :** Nom, email, téléphone
- **Filtre par type :** Tous, Clients, Fournisseurs
- **Tri :** Nom, date de création, activité

**👥 Cartes Tiers :**
```
┌─────────────────┐  ┌─────────────────┐  ┌─────────────────┐
│ 👤 Entreprise    │  │ 🏢 Client Corp  │  │ 🔧 Prestataire  │
│ ABC SARL        │  │ SAS             │  │ Auto Service    │
│                 │  │                 │  │                 │
│ 📧 contact@abc  │  │ 📧 contact@corp │  │ 📧 contact@auto │
│ 📞 01 23 45...  │  │ 📞 01 98 76...  │  │ 📞 06 12 34...  │
│                 │  │                 │  │                 │
│ [👁️ Voir]        │  │ [👁️ Voir]        │  │ [👁️ Voir]        │
│ [✏️ Modifier]    │  │ [✏️ Modifier]    │  │ [✏️ Modifier]    │
└─────────────────┘  └─────────────────┘  └─────────────────┘
```

---

## 📊 Rapports et Statistiques

### Balance Comptable

**📈 Vue d'Ensemble Financière :**

```
┌─────────────────────────────────────────────────────────────┐
│  📊 Balance Comptable - Novembre 2025                    │
├─────────────────────────────────────────────────────────────┤
│                                                             │
│  Solde Initial:           23 450,00 €                     │
│  Total Revenus:          +15 680,50 €                     │
│  Total Dépenses:         -13 250,75 €                     │
│  ──────────────────────────────────────────                │
│  Solde Final:             25 879,75 €                     │
│                                                             │
│  ┌─────────────────────────────────────────────────────┐   │
│  │  [💾 Exporter PDF]  [📊 Graphiques]  [📧 Envoyer]  │   │
│  └─────────────────────────────────────────────────────┘   │
└─────────────────────────────────────────────────────────────┘
```

**Comptes Détailés :**
- **Compte Courant :** 18 750,00 €
- **Compte Épargne :** 7 129,75 €
- **Carte Bancaire :** -0,00 € (non utilisé)

### Profit & Perte

**💰 Analyse de Rentabilité :**

```
┌─────────────────────────────────────────────────────────────┐
│  💰 Profit & Perte - Novembre 2025                       │
├─────────────────────────────────────────────────────────────┤
│                                                             │
│  RECETTES:                                                 │
│  Ventes de produits        12 450,00 €                    │
│  Prestations de service     3 230,50 €                    │
│  ────────────────────────────────────────                │
│  Total Recettes            15 680,50 €                    │
│                                                             │
│  DÉPENSES:                                                │
│  Achats de marchandises     8 950,25 €                    │
│  Frais généraux             2 180,50 €                    │
│  Salaires                   2 120,00 €                    │
│  ────────────────────────────────────────                │
│  Total Dépenses            13 250,75 €                    │
│                                                             │
│  RÉSULTAT NET               2 429,75 €                    │
│  Marge nette                 15,5 %                       │
└─────────────────────────────────────────────────────────────┘
```

### Export de Données

**📄 Formats Disponibles :**
- **PDF :** Rapport complet avec graphiques
- **Excel :** Données tabulaires pour analyse
- **CSV :** Import dans autres logiciels comptables

**🎯 Exports Personnalisés :**
- **Période :** Mois, trimestre, année ou personnalisée
- **Contenu :** Tous comptes ou sélection
- **Niveau de détail :** Synthèse ou détaillé ligne par ligne

---

## 📁 Gestion Documentaire

### Upload de Documents

**📎 Joindre des Fichiers :**

**1. Dans une Transaction :**
- Clic sur "📎 Ajouter document"
- Glisser-déposer ou sélectionner
- Formats : PDF, JPG, PNG, DOC, DOCX
- Taille maximum : 10 MB par fichier

**2. Dans un Achat :**
- Section "Documents" du formulaire
- Associer facture, bon de commande, etc.
- Nommage automatique ou personnalisé

### Organisation des Documents

**📂 Système de Classification :**
```
📁 Documents/
├── 🧾 Factures/
│   ├── Entrantes/2025/
│   └── Sortantes/2025/
├── 📋 Contrats/
│   ├── Fournisseurs/
│   └── Prestataires/
├── 📊 Relevés Bancaires/
│   ├── 2025/
│   └── Archive/
└── 🗂️ Divers/
```

**🔍 Recherche de Documents :**
- **Nom de fichier :** Correspondance texte
- **Type :** PDF, image, document
- **Date :** Période de création
- **Associé à :** Transaction ou achat spécifique

---

## ⚙️ Configuration Personnelle

### Paramètres Utilisateur

**👤 Profil :**
```
┌─────────────────────────────────────────────────────────────┐
│  👤 Mon Profil                                        │
├─────────────────────────────────────────────────────────────┤
│                                                             │
│  Nom d'utilisateur:       [john.doe]                     │
│  Nom complet:             [Jean Dupont]                   │
│  Email:                   [jean.dupont@entreprise.fr]    │
│                                                             │
│  Thème:                   [Clair ▼]                       │
│  Langue:                  [Français ▼]                    │
│  Fuseau horaire:          [Europe/Paris ▼]                │
│                                                             │
│  Notifications:                                          │
│  ☑️ Nouveaux achats                                     │
│  ☑️ Rappels d'échéance                                   │
│  ☑️ Rapports hebdomadaires                               │
│                                                             │
│  [💾 Sauvegarder]  [❌ Annuler]                        │
└─────────────────────────────────────────────────────────────┘
```

### Préférences d'Affichage

**🎨 Personnalisation Interface :**
- **Thème :** Clair, Sombre, Auto
- **Dashboard :** Widgets à afficher
- **Trier par défaut :** Date, Montant, Type
- **Items par page :** 25, 50, 100

---

## 🆘 Aide et Support

### FAQ - Questions Fréquentes

**Q: Comment modifier une transaction déjà validée ?**
R: Les transactions validées ne peuvent plus être modifiées. Contactez l'administrateur pour une correction si nécessaire.

**Q: Puis-je importer mes données depuis un autre logiciel ?**
R: Oui, utilisez les formats CSV ou Excel. Consultez l'aide "Import de données" pour les formats requis.

**Q: Comment faire une sauvegarde de mes données ?**
R: Les sauvegardes sont automatiques. Pour une sauvegarde manuelle, utilisez "Rapports" > "Exporter toutes les données".

**Q: Que faire en cas d'erreur "Solde insuffisant" ?**
R: Vérifiez que le montant est correct et que le compte sélectionné a suffisamment de fonds.

**Q: Comment supprimer définitivement une donnée ?**
R: Les suppressions sont définitives. Une confirmation est toujours demandée avant suppression.

### Raccourcis Clavier

**⌨️ Raccourcis Utiles :**
- **Ctrl + N :** Nouvelle transaction
- **Ctrl + F :** Rechercher
- **Ctrl + S :** Sauvegarder (formulaires)
- **Escape :** Fermer modal/annuler
- **F5 :** Actualiser la page

### Messages d'Erreur Courants

**❌ "Connexion à la base de données échouée"**
- Redémarrer l'application
- Contacter l'administrateur système

**❌ "Fichier trop volumineux"**
- Limite : 10 MB par fichier
- Compresser le document ou le diviser

**❌ "Format de date invalide"**
- Utiliser le format JJ/MM/AAAA
- Exemple : 03/11/2025

**❌ "Montant invalide"**
- Utiliser uniquement des chiffres et virgules
- Exemple : 1234,56

---

## 📞 Support Technique

### Contacter l'Assistance

**📧 Email Support :**
- support@yamo-app.com
- Réponse sous 24h ouvrées

**📱 Hotline :**
- Numéro : +33 (0)1 XX XX XX XX
- Horaires : 9h-18h, lundi-vendredi

**💬 Chat en Ligne :**
- Disponible sur l'interface
- Bouton "Aide" en bas à droite

### Information à Fournir

**Pour un Support Rapide :**
1. **Description du problème :** Ce qui ne fonctionne pas
2. **Étapes reproduites :** Comment reproduire l'erreur
3. **Navigateur utilisé :** Chrome, Firefox, Safari, Edge
4. **Capture d'écran :** Si pertinent
5. **Données concerned :** ID de transaction, référence d'achat, etc.

**Exemple :**
```
Problème : Impossible d'enregistrer un nouvel achat
Navigateur : Chrome 119
Étapes : 
1. Aller dans Achats → Nouveau
2. Remplir tous les champs obligatoires
3. Cliquer sur "Enregistrer"
Erreur : "Validation échouée"
Screenshot : [capture d'écran jointe]
```

---

## 🔒 Sécurité et Bonnes Pratiques

### Protection de vos Données

**🔐 Mot de Passe :**
- Minimum 8 caractères
- Mélange lettres, chiffres, symboles
- Changement régulier recommandé

**🚫 Partage d'Accès :**
- Ne jamais partager vos identifiants
- Se déconnecter sur ordinateur partagé
- Utiliser des sessions privées sur navigateur public

**💾 Sauvegardes :**
- Exports réguliers des données importantes
- Sauvegarde sur support externe recommandée
- Vérification périodique des sauvegardes

### Bonnes Pratiques

**✅ À Faire :**
- Vérifier les montants avant validation
- Utiliser des références claires
- Associer systématiquement les documents
- Contrôler régulièrement les soldes

**❌ À Éviter :**
- Ne jamais supprimer des données validées sans contrôle
- Éviter les montants négatifs
- Ne pas utiliser de caractères spéciaux dans les descriptions
- Éviter les saisies incomplètes

---

*Guide Utilisateur YAMO v1.0*  
*Dernière mise à jour : 2025-11-03*