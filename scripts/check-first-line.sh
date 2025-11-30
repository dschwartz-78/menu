#!/bin/bash
# Script pour vérifier que la première ligne de chaque fichier d'un dossier est unique dans ce dossier.

# Dossier ciblé (par défaut le dossier courant)
DIR="."

cd "$DIR" || exit 1

echo "Vérification de l'unicité de la première ligne pour tous les fichiers du dossier : $DIR"
echo

declare -A seen
duplicates=false

for file in *; do
    [[ -f "$file" ]] || continue

    # Lire la première ligne
    first_line=$(head -n 1 "$file")

    if [[ -n "${seen[$first_line]}" ]]; then
        echo "❌ Doublon détecté : première ligne identique"
        echo "   Ligne : '$first_line'"
        echo "   Fichiers :"
        echo "     - ${seen[$first_line]}"
        echo "     - $file"
        duplicates=true
    else
        seen["$first_line"]="$file"
    fi
done

echo
if $duplicates; then
    echo "⚠️  Des fichiers ont la même première ligne."
else
    echo "✅  Toutes les premières lignes des fichiers sont uniques."
fi

