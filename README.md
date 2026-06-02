# Application de Gestion des Étudiants et Professeurs

## 📋 Description
Application orientée objet en PHP permettant de gérer des informations sur les étudiants et les professeurs.

## 🏗️ Structure du Projet

```
GestionPersonne/
├── classes/
│   ├── Personne.php      (Classe parent)
│   ├── Etudiant.php      (Hérite de Personne)
│   └── Professeur.php    (Hérite de Personne)
├── index.php             (Fichier principal)
└── README.md
```

## 📚 Classes

### 1. **Personne** (Classe Parent)
- **Attributs:** nom, prénom, âge
- **Méthodes:**
  - `__construct($nom, $prenom, $age)` - Constructeur
  - `afficher()` - Affiche les informations

### 2. **Etudiant** (Hérite de Personne)
- **Attributs supplémentaires:** note
- **Méthodes:**
  - `__construct($nom, $prenom, $age, $note)` - Constructeur
  - `afficher()` - Affiche les informations avec le statut
  - `estAdmis()` - Retourne "ADMIS" si note >= 10, sinon "NON ADMIS"

### 3. **Professeur** (Hérite de Personne)
- **Attributs supplémentaires:** spécialité
- **Méthodes:**
  - `__construct($nom, $prenom, $age, $specialite)` - Constructeur
  - `afficher()` - Affiche les informations

## 🚀 Utilisation

1. Assurez-vous que PHP est installé sur votre machine
2. Ouvrez un terminal dans le répertoire du projet
3. Lancez un serveur PHP local:
   ```bash
   php -S localhost:8000
   ```
4. Accédez à l'application via votre navigateur:
   ```
   http://localhost:8000
   ```

## 📝 Exemple de Données

- **Étudiant:** Admed Ali, 20 ans, note: 15 → ADMIS
- **Professeur:** Sara Karim, 40 ans, spécialité: Développement Web

## 🎯 Concepts Utilisés

✅ Programmation Orientée Objet (POO)
✅ Héritage avec `extends`
✅ Utilisation de `$this` pour accéder aux attributs
✅ Méthode `parent::` pour appeler les méthodes de la classe parent
✅ Modificateurs d'accès (protected, private, public)
✅ Documentation en commentaires

