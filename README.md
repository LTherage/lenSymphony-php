# LenSymphony-Web

## Présentation du projet

LenSymphony-Web est une application web dédiée au partage de partitions musicales et de leurs arrangements.  
Elle permet aux utilisateurs de consulter des partitions, de proposer des arrangements instrumentaux et d’interagir via des commentaires et des likes.
```plantuml
@startuml
title MCD - LenSymphony-Web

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

Arrangement "1" -- "0..*" Arrangement_Instrument : contient
Instrument "1" -- "0..*" Arrangement_Instrument : utilisé dans

Utilisateur "1" -- "0..*" Commentaire : écrit
Arrangement "1" -- "0..*" Commentaire : reçoit

Utilisateur "1" -- "0..*" Like : exprime
Arrangement "1" -- "0..*" Like : reçoit

newpage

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

Arrangement "1" -- "0..*" Arrangement_Instrument
Instrument "1" -- "0..*" Arrangement_Instrument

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

