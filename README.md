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

Arrangement "1..*" -- "1..*" Instrument : utilise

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

