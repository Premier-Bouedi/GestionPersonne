# 📚 APPLICATION DE GESTION DES ÉTUDIANTS ET PROFESSEURS

## 🎯 Vue d'ensemble

Application orientée objet développée en **PHP moderne** permettant de gérer des informations sur les étudiants et les professeurs. Cette application démontre les principes fondamentaux de la programmation orientée objet : **héritage**, **encapsulation** et **polymorphisme**.

---

## 📁 Structure du Projet

```
GestionPersonne/
│
├── src/                          # Répertoire contenant les classes
│   ├── Personne.php             # Classe parente
│   ├── Etudiant.php             # Classe héritant de Personne
│   └── Professeur.php           # Classe héritant de Personne
│
├── autoload.php                 # Chargeur automatique PSR-4
├── index.php                    # Interface web (ancienne version)
├── index_new.php                # Interface web (nouvelle version)
├── test.php                     # Script de test en console
│
├── README.md                    # Documentation (ce fichier)
└── ARCHITECTURE.md              # Architecture détaillée
```

---

## 🏛️ Architecture OOP

### Hiérarchie des Classes

```
┌─────────────────────────────┐
│        Personne             │
│  (Classe parente)           │
├─────────────────────────────┤
│ - nom (protected)           │
│ - prenom (protected)        │
│ - age (protected)           │
├─────────────────────────────┤
│ + __construct()             │
│ + afficher()                │
│ + getNom()                  │
│ + getPrenom()               │
│ + getAge()                  │
└─────────────────────────────┘
        ▲           ▲
        │           │
        │ extends   │ extends
        │           │
        │           │
 ┌──────┴────┐  ┌───┴─────────┐
 │ Etudiant  │  │ Professeur  │
 └───────────┘  └─────────────┘
```

### 1️⃣ Classe **Personne** (Classe Parente)

**Responsabilité:** Définir les attributs et méthodes communs à toutes les personnes.

```php
class Personne
{
    protected $nom;      // Accessible aux classes enfants
    protected $prenom;
    protected $age;

    public function __construct($nom, $prenom, $age) { ... }
    public function afficher() { ... }
}
```

**Caractéristiques:**
- Attributs **protégés** pour permettre l'accès aux classes enfants
- Constructeur pour initialisation
- Méthode `afficher()` pour affichage basique
- Getters pour accéder aux attributs

---

### 2️⃣ Classe **Etudiant** (Héritage)

**Responsabilité:** Gérer les informations spécifiques aux étudiants et leur statut d'admission.

```php
class Etudiant extends Personne
{
    private $note;  // Attribut spécifique et privé

    public function __construct($nom, $prenom, $age, $note) 
    {
        parent::__construct($nom, $prenom, $age);  // Appel du parent
        $this->note = $note;
    }

    public function afficher() { ... }
    public function estAdmis() { ... }
}
```

**Méthodes spécifiques:**

| Méthode | Description | Retour |
|---------|-------------|--------|
| `estAdmis()` | Vérifie l'admission (note >= 10) | "ADMIS" ou "NON ADMIS" |
| `getNote()` | Récupère la note | float |
| `setNote()` | Modifie la note | void |

**Exemple d'utilisation:**
```php
$etudiant = new Etudiant("Ahmed", "Ali", 20, 15);
echo $etudiant->estAdmis();  // Affiche: ADMIS
```

---

### 3️⃣ Classe **Professeur** (Héritage)

**Responsabilité:** Gérer les informations spécifiques aux professeurs, notamment leur spécialité.

```php
class Professeur extends Personne
{
    private $specialite;  // Attribut spécifique et privé

    public function __construct($nom, $prenom, $age, $specialite)
    {
        parent::__construct($nom, $prenom, $age);
        $this->specialite = $specialite;
    }

    public function afficher() { ... }
}
```

**Méthodes spécifiques:**

| Méthode | Description | Retour |
|---------|-------------|--------|
| `getSpecialite()` | Récupère la spécialité | string |
| `setSpecialite()` | Modifie la spécialité | void |

---

## 💻 Utilisation

### Option 1: Exécution en Console

```bash
cd c:\Users\sadub\Desktop\GestionPersonne
php test.php
```

**Résultat:**
```
====================================================
   APPLICATION DE GESTION DES ÉTUDIANTS ET PROFESSEURS
====================================================

--- INFORMATIONS DE L'ÉTUDIANT ---
Création: Etudiant(nom='Ahmed', prenom='Ali', age=20, note=15)
------------------------------------
Nom: Ahmed
Prénom: Ali
Âge: 20
Note: 15
Statut: ADMIS

--- INFORMATIONS DU PROFESSEUR ---
Création: Professeur(nom='Sara', prenom='Karim', age=40, specialite='Développement Web')
------------------------------------
Nom: Sara
Prénom: Karim
Âge: 40
Spécialité: Développement Web

====================================================
                    RÉSUMÉ D'ADMISSION
====================================================
Étudiant: Ali Ahmed (Note: 15) -> ADMIS
====================================================
```

### Option 2: Exécution via Serveur Web

```bash
php -S localhost:8000
```

Puis ouvrir dans le navigateur:
- **Version améliorée:** `http://localhost:8000/index_new.php`
- **Version simple:** `http://localhost:8000/index.php`

---

## 🔑 Concepts OOP Utilisés

### ✅ Encapsulation
```php
protected $nom;    // Accessible aux enfants, pas de l'extérieur
private $note;     // Accessible uniquement dans la classe
public function getNom() { ... }  // Accès contrôlé
```

### ✅ Héritage
```php
class Etudiant extends Personne { ... }
class Professeur extends Personne { ... }
```

### ✅ Polymorphisme
```php
// Chaque classe redéfinit afficher()
$etudiant->afficher();    // Affiche avec note
$professeur->afficher();  // Affiche avec spécialité
$personne->afficher();    // Affiche informations basiques
```

### ✅ Utilisation de `$this`
```php
public function afficher()
{
    echo "Nom: " . $this->nom . "\n";      // Accès à l'attribut
    echo "Statut: " . $this->estAdmis() . "\n";  // Appel de méthode
}
```

### ✅ Appel du Constructeur Parent
```php
public function __construct($nom, $prenom, $age, $note)
{
    parent::__construct($nom, $prenom, $age);  // Initialise Personne
    $this->note = $note;
}
```

---

## 📊 Données de Test

### Étudiant
```php
$etudiant = new Etudiant(
    nom: "Ahmed",
    prenom: "Ali",
    age: 20,
    note: 15
);
// Résultat: ADMIS (15 >= 10)
```

### Professeur
```php
$professeur = new Professeur(
    nom: "Sara",
    prenom: "Karim",
    age: 40,
    specialite: "Développement Web"
);
```

---

## 🎨 Qualités du Code

✨ **Code Professionnel:**
- ✅ Commentaires PHPDoc détaillés
- ✅ Noms de variables explicites
- ✅ Structure logique et hiérarchique
- ✅ Respect des conventions PSR
- ✅ Encapsulation stricte
- ✅ Réutilisabilité via héritage
- ✅ Facilement maintenable et extensible

---

## 🚀 Améliorations Possibles

1. **Validation des données:**
   ```php
   if ($note < 0 || $note > 20) {
       throw new Exception("Note invalide");
   }
   ```

2. **Interface commune:**
   ```php
   interface Affichable {
       public function afficher();
   }
   ```

3. **Traits pour code partagé:**
   ```php
   trait Exportable {
       public function toArray() { ... }
   }
   ```

4. **Base de données:**
   ```php
   class EtudiantRepository {
       public function save(Etudiant $e) { ... }
   }
   ```

---

## 📝 Normes et Standards

- **PSR-1**: Basic Coding Standard
- **PSR-2**: Coding Style Guide
- **PSR-4**: Autoloading Standard
- **PHPDoc**: Documentation Standard

---

## 👨‍💻 Version PHP

Requiert: **PHP 7.4 ou supérieur**

---

## 📄 Licence

Libre d'utilisation à des fins éducatives.

---

**Créé le:** 2026  
**Développé par:** Expert PHP OOP  
**Dernière modification:** Juin 2026
