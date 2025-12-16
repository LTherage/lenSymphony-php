# LenSymphony-Web

## Présentation du projet

LenSymphony-Web est une application web dédiée au partage de partitions musicales et de leurs arrangements.  
Elle permet aux utilisateurs de consulter des partitions, de proposer des arrangements instrumentaux et d’interagir via des commentaires et des likes.
```plantuml
@startuml
title MCD - LenSymphony-Web
hide empty members

class Utilisateur {
email
username
avatar
role
}

class Partition {
titre
compositeur
genre
description
dateAjout
}

class Arrangement {
nom
description
dateAjout
}

class Arrangement_Instrument {
numeroPiste
}

class Instrument {
nom
}

class Commentaire {
titre
contenu
note
datePublication
}

class Like {
type
}

Utilisateur "1" -- "0..*" Partition : crée
Utilisateur "1" -- "0..*" Arrangement : arrange
Partition "1" -- "0..*" Arrangement : possède

Arrangement "*" -- "*" Instrument
(Arrangement, Instrument) .. "0..*" Arrangement_Instrument

Utilisateur "1" -- "0..*" Commentaire : écrit
Arrangement "1" -- "0..*" Commentaire : reçoit

Utilisateur "1" -- "0..*" Like : exprime
Arrangement "1" -- "0..*" Like : reçoit

newpage
hide empty members

title MLD - LenSymphony-Web

class Utilisateur {
id : INT <<PK>>
email : VARCHAR(255)
username : VARCHAR(50)
avatar : VARCHAR(255)
role : ENUM
}

class Partition {
id : INT <<PK>>
titre : VARCHAR(50)
compositeur : VARCHAR(50)
genre : VARCHAR(20)
description : TEXT
dateAjout : DATETIME
utilisateur_id : INT <<FK>>
}

class Arrangement {
id : INT <<PK>>
nom : VARCHAR(50)
description : TEXT
dateAjout : DATETIME
utilisateur_id : INT <<FK>>
partition_id : INT <<FK>>
}

class Instrument {
id : INT <<PK>>
nom : VARCHAR(50)
}

class Arrangement_Instrument {
arrangement_id : INT <<FK>>
instrument_id : INT <<FK>>
numeroPiste : INT
}

class Commentaire {
id : INT <<PK>>
titre : VARCHAR(50)
contenu : TEXT
note : INT
datePublication : DATETIME
utilisateur_id : INT <<FK>>
arrangement_id : INT <<FK>>
}

class Like {
id : INT <<PK>>
type : ENUM
utilisateur_id : INT <<FK>>
arrangement_id : INT <<FK>>
}

Utilisateur "1" -- "0..*" Partition : FK utilisateur_id
Utilisateur "1" -- "0..*" Arrangement : FK utilisateur_id
Partition "1" -- "0..*" Arrangement : FK partition_id


Utilisateur "1" -- "0..*" Commentaire : FK utilisateur_id
Arrangement "1" -- "0..*" Commentaire : FK arrangement_id

Utilisateur "1" -- "0..*" Like : FK utilisateur_id
Arrangement "1" -- "0..*" Like : FK arrangement_id

@enduml
```

## Dictionnaire de données de lensymphony-web

---

### Table : Utilisateur

| Nom de la table | Nom du champ | Type de données | Contraintes | Description |
|----------------|-------------|----------------|-------------|-------------|
| Utilisateur | id | INT | PRIMARY KEY, AUTO_INCREMENT | Identifiant unique de l’utilisateur |
| Utilisateur | email | VARCHAR(255) | NOT NULL, UNIQUE | Adresse e-mail de l’utilisateur |
| Utilisateur | username | VARCHAR(50) | NOT NULL | Nom d’utilisateur |
| Utilisateur | avatar | VARCHAR(255) | NULLABLE | Chemin vers l’avatar de l’utilisateur |
| Utilisateur | role | ENUM | NOT NULL | Rôle de l’utilisateur (utilisateur, administrateur) |

---

### Table : Partition

| Nom de la table | Nom du champ | Type de données | Contraintes | Description |
|----------------|-------------|----------------|-------------|-------------|
| Partition | id | INT | PRIMARY KEY, AUTO_INCREMENT | Identifiant unique de la partition |
| Partition | titre | VARCHAR(50) | NOT NULL | Titre de la partition |
| Partition | compositeur | VARCHAR(50) | NOT NULL | Nom du compositeur |
| Partition | genre | VARCHAR(20) | NOT NULL | Genre musical |
| Partition | description | TEXT | NULLABLE | Description de la partition |
| Partition | dateAjout | DATETIME | NOT NULL | Date d’ajout de la partition |
| Partition | utilisateur_id | INT | FOREIGN KEY, NOT NULL | Utilisateur ayant créé la partition |

---

### Table : Arrangement

| Nom de la table | Nom du champ | Type de données | Contraintes | Description |
|----------------|-------------|----------------|-------------|-------------|
| Arrangement | id | INT | PRIMARY KEY, AUTO_INCREMENT | Identifiant unique de l’arrangement |
| Arrangement | nom | VARCHAR(50) | NOT NULL | Nom de l’arrangement |
| Arrangement | description | TEXT | NULLABLE | Description de l’arrangement |
| Arrangement | dateAjout | DATETIME | NOT NULL | Date d’ajout de l’arrangement |
| Arrangement | utilisateur_id | INT | FOREIGN KEY, NOT NULL | Utilisateur ayant créé l’arrangement |
| Arrangement | partition_id | INT | FOREIGN KEY, NOT NULL | Partition associée |

---

### Table : Instrument

| Nom de la table | Nom du champ | Type de données | Contraintes | Description |
|----------------|-------------|----------------|-------------|-------------|
| Instrument | id | INT | PRIMARY KEY, AUTO_INCREMENT | Identifiant unique de l’instrument |
| Instrument | nom | VARCHAR(50) | NOT NULL | Nom de l’instrument |

---

### Table : Arrangement_Instrument

| Nom de la table | Nom du champ | Type de données | Contraintes | Description |
|----------------|-------------|----------------|-------------|-------------|
| Arrangement_Instrument | arrangement_id | INT | FOREIGN KEY, NOT NULL | Référence vers l’arrangement |
| Arrangement_Instrument | instrument_id | INT | FOREIGN KEY, NOT NULL | Référence vers l’instrument |
| Arrangement_Instrument | numeroPiste | INT |  NOT NULL | Numéro de la piste de l’instrument dans l’arrangement |

---

### Table : Commentaire

| Nom de la table | Nom du champ | Type de données | Contraintes | Description |
|----------------|-------------|----------------|-------------|-------------|
| Commentaire | id | INT | PRIMARY KEY, AUTO_INCREMENT | Identifiant unique du commentaire |
| Commentaire | titre | VARCHAR(50) | NOT NULL | Titre du commentaire |
| Commentaire | contenu | TEXT | NOT NULL | Contenu du commentaire |
| Commentaire | note | INT | NOT NULL | Note attribuée à l’arrangement |
| Commentaire | datePublication | DATETIME | NOT NULL | Date de publication |
| Commentaire | utilisateur_id | INT | FOREIGN KEY, NOT NULL | Utilisateur auteur du commentaire |
| Commentaire | arrangement_id | INT | FOREIGN KEY, NOT NULL | Arrangement commenté |

---

### Table : Like

| Nom de la table | Nom du champ | Type de données | Contraintes | Description |
|----------------|-------------|----------------|-------------|-------------|
| Like | id | INT | PRIMARY KEY, AUTO_INCREMENT | Identifiant unique du like |
| Like | type | ENUM | NOT NULL | Type d’interaction (like ou dislike) |
| Like | utilisateur_id | INT | FOREIGN KEY, NOT NULL | Utilisateur à l’origine du like |
| Like | arrangement_id | INT | FOREIGN KEY, NOT NULL | Arrangement concerné |


## Installation rapide du projet

### 1. Cloner le dépôt

git clone <URL_DU_DEPOT>
cd <nom_du_projet>

### 2. Installer les dépendances PHP

composer install

### 3. Créer le fichier `.env` et la clé d’application

cp .env.example .env # ou copy .env.example .env sous Windows
php artisan key:generate

Configurer la base de données dans `.env` (`DB_DATABASE`, `DB_USERNAME`, `DB_PASSWORD`, etc.). [web:347]

### 4. Migrer (et éventuellement seed) la base

php artisan migrate

ou

php artisan migrate --seed

[web:340]

### 5. Configurer le stockage (storage)

Les fichiers MusicXML et WAV sont stockés dans `storage/app/public`.  
Pour les rendre accessibles depuis le navigateur, créer le lien symbolique :

php artisan storage:link

Cela crée `public/storage` → `storage/app/public`. [web:95][web:333]

Sur Linux/macOS, s’assurer que les dossiers sont écrivable :

chmod -R 775 storage bootstrap/cache

### 6. Placer le JAR Java

Le JAR de LenSymphony doit être présent dans :

java/LenSymphony.jar

Le code utilise `base_path('java/LenSymphony.jar')` pour le trouver. [web:293]

Ne pas mettre ce fichier dans `storage/`, mais bien dans `java` à la racine du projet.

### 7. Java requis

La conversion WAV nécessite Java installé sur la machine :

Si la commande n’est pas reconnue, installer Java (JRE/JDK) et ajouter `java` au PATH. [web:328]

### 8. Lancer le serveur de développement

Puis ouvrir dans le navigateur :

`php artisan serve`

Les partitions peuvent être créées, les fichiers MusicXML uploadés, puis les arrangements générés.  
Le bouton “Générer l’audio” produit un fichier WAV dans `storage/app/public/partitions`, accessible via `public/storage/partitions/...`. [web:95]

### IMPORTANT :

En raison du .jar fait dans la partie 1, notre site ne peut que générer un fichier unique (.wav).
Ce qui veut dire qu'une partition ne peut avoir qu'au maximum 1 arrangement/wav.
Si vous voulez tester avec d'autres arrangements, il faut supprimer le fichier .wav nouvellement créé et recréer/associer le nouvel arrangement.
