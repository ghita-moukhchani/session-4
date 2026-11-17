
# MCD complet - Blog

## 1. Les entités et leurs attributs

| Entité | Attributs |
|---|---|
| VILLE | <u>id_ville</u>, nom_ville |
| AUTEUR | <u>id_auteur</u>, nom_auteur, prenom_auteur, email_auteur |
| ARTICLE | <u>id_article</u>, titre_article, contenu_article, date_publication, statut_article, image_article |
| CATEGORIE | <u>id_categorie</u>, nom_categorie |

## 2. Les relations et les cardinalités

| Entité 1 | Cardinalité | Relation | Cardinalité | Entité 2 |
|---|---|---|---|---|
| VILLE | 0,N | habite | 1,1 | AUTEUR |
| AUTEUR | 0,N | rédige | 1,1 | ARTICLE |
| CATEGORIE | 0,N | regroupe | 1,1 | ARTICLE |

## 3. Vérification du MCD

- Les 4 entités sont présentes.
- Les 3 relations sont présentes.
- Les cardinalités sont correctes.
- L'attribut calculé duree_lecture est absent.
