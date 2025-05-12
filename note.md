Je veux un formulaire de construction de module prestashop.
le formulaire aura les champs et tabs suivant
- moduleName: pour le nom du module
- authorName: pour le nom de l'auteur
- pouvoir ajouter plusieurs entités. quand on cliquer pour ajouter une entité, une sous-section s'affiche permetant:
    - Indiquer le nom de l'entité
    - Indiquer si l'entité est multilangue
    - Pouvoir ajouter des champs à l'entité
    - Pour chaque champs ajouter à l'entité, il faut indiquer si c'est un champ de type multilangue ou pas.
    - les types de champs qu'on peut ajouter sont:(Date, Entier, Decimal, Chaine de caractère, Text, Enum, Booleen)
- Pouvoir ajouter des controller en admin
- Pour chaque controller ajouter en admin, on peut indiquer si ce controller est lier à une entité ou pas, s'il est lier à une entité on sélectionne l'entité en question pour les lier.
- Pouvoir ajouter un controller en front et indiquer également s'il est lier à une entité et faire la liaison avec l'entité
- Pouvoir ajouter des tables pour la base de donnée.
- pour chaque table on peut indiquer les champs
- et pour chaque champs, les types de champs qu'on peut avoir sont:(Date, Entier, Decimal, Chaine de caractère, Text, Enum, Booleen)
- Pouvoir ajouter des hooks qui seront lier au module, on pourra indiquer le nom du hook manuellement s'il s'agit d'un hook personaliser ou alors sélectionnner par mis une liste prédéfinie de hook de prestashop. tu peux regarder en ligne pour avoir une liste plus exaustive ici "https://devdocs.prestashop-project.org/8/modules/concepts/hooks/list-of-hooks/"
- Et pour chaque hook on peut indiquer s'il doit afficher les information d'une entité en particulier ou pas.

Dans le formulaire j'aimerais ajouter un tab que je vais appelé features, ce tab me permet d'ajouter autant de features pour les pages prestashop. Pour chaque feature je doit choisir l'une des pages suivante : Produit, Categorie, Marque, Fournisseur. et pour chaque feature que j'ajoute je doit également ajouter les champs et pour chaque champs, les types de champs qu'on peut avoir sont:(Date, Entier, Decimal, Chaine de caractère, Text, Enum, Booleen)