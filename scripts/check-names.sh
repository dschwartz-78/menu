#!/bin/bash
# Script pour vérifier que tous les noms de fichier d'un dossier commencent tous par exactement 6 chiffres.

# Dossier ciblé (par défaut le dossier courant)
DIR="."

cd "$DIR" || exit 1

echo "Vérification des noms de fichiers dans : $DIR"
echo

all_ok=true

for file in *; do
    # Ignorer les dossiers ou fichiers spéciaux
    [[ -f "$file" ]] || continue

    if [[ "$file" =~ ^[0-9]{6}.*$ ]]; then
        echo "✔️  $file"
    else
        echo "❌  $file"
        all_ok=false
    fi
done

echo
if $all_ok; then
    echo "✅ Tous les fichiers commencent bien par 6 chiffres."
else
    echo "⚠️ Certains fichiers ne commencent PAS par 6 chiffres."
fi

