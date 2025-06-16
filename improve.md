- Quand un champ est de type "text" ond doit pouvoir indiquer si on veut un champ enrichi ou pas.
- Pouvoir indiquer si dans l'entité on aura une image principal.
- Pouvoir reordonner les champs dans l'entité
- pouvoir lier une entité à une autre entité dans une relation n-1 et n-n
- Rediriger la configuration du module vers le controller



Quand on lie deux tables en 1-n il faut:
- dans la table n il faut ajouter l'id de la table 1
- Dans les commandes remplacer les "getDescription_short" par "getDescriptionShort" il faut utiliser le camelcase pour les méthode (ComamndHandler et CommandBuilder) et même dans les entité.