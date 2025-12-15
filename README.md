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

@enduml
```
