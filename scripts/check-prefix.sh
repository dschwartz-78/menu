#!/bin/bash
# Script pour vérifier que les 6 premiers caractères des noms de fichier de tous les fichiers d'un dossier sont uniques dans ce dossier.

# Dossier cible (par défaut le dossier courant)
DIR="."

cd "$DIR" || exit 1

echo "Vérification de l'unicité des 6 premiers caractères dans : $DIR"
echo

declare -A seen
duplicates=false

for file in *; do
    [[ -f "$file" ]] || continue

    prefix="${file:0:6}"

    if [[ -n "${seen[$prefix]}" ]]; then
        echo "❌ Doublon trouvé : '$prefix' pour les fichiers :"
        echo "   - ${seen[$prefix]}"
        echo "   - $file"
        duplicates=true
    else
        seen[$prefix]="$file"
    fi
done

echo
if $duplicates; then
    echo "⚠️  Des doublons ont été détectés dans les 6 premiers caractères."
else
    echo "✅  Tous les fichiers ont des préfixes de 6 caractères uniques."
fi

