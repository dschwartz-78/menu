#!/bin/bash
# Script pour renommer tous les fichiers d'un dossier pour supprimer ces chaînes de caractères des noms de fichier : "cuisine_", "frigo-normal_", "frigo-boissons_", "etagere_", "kallax_", "frigo-boissons-dessus_".

# Dossier cible (par défaut le dossier courant)
DIR="."

cd "$DIR" || exit 1

# Liste des chaînes à retirer
patterns=("cuisine_" "frigo-normal_" "frigo-boissons_" "etagere_" "kallax_" "frigo-boissons-dessus_")

for file in *; do
    new="$file"
    for p in "${patterns[@]}"; do
        new="${new//$p/}"
    done

    # Renommer si le nom change
    if [[ "$new" != "$file" ]]; then
        mv "$file" "$new"
        echo "Renommé : $file → $new"
    fi
done

