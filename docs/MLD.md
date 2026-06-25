# Modèle logique de données

```text
UTILISATEURS = (
  #id BIGINT,
  nom VARCHAR(100), prenom VARCHAR(100),
  email VARCHAR(190) UNIQUE, telephone VARCHAR(20),
  password VARCHAR(255), role ENUM(user, admin),
  created_at TIMESTAMP, updated_at TIMESTAMP
)

AGENCES = (
  #id BIGINT,
  ville VARCHAR(100) UNIQUE,
  created_at TIMESTAMP, updated_at TIMESTAMP
)

TRAJETS = (
  #id BIGINT,
  date_depart DATETIME, date_arrivee DATETIME,
  places_totales TINYINT, places_disponibles TINYINT,
  agence_depart_id BIGINT => AGENCES.id,
  agence_arrivee_id BIGINT => AGENCES.id,
  utilisateur_id BIGINT => UTILISATEURS.id,
  created_at TIMESTAMP, updated_at TIMESTAMP
)
```

Cardinalités : un utilisateur propose 0,N trajets ; chaque trajet a exactement un auteur. Une agence est le départ de 0,N trajets et l'arrivée de 0,N trajets ; chaque trajet possède exactement une agence de départ et une agence d'arrivée.
