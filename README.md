# Menu
Menu of the drinks available at home.

# Concept

## YAML properties
  - id : unique id
  - name : displayed name
  - category_id (FK → categories)
  - description (optional)
  - vol (volume d'alcool dans la boisson, optional)
  - location : frigo, étagère, ...
  - thumbnail_path (nullable; for list page later)
  - image_path (nullable; full picture for detail page later)
  - is_hidden (to hide items ingredients used only for cocktails)
  - tags
  - is_available (to hide items without deleting)
  - is_cooled
  - for_guests 

Add a property at the end of each yaml file :
```bash
for file in data/drinks/*.yaml; do
    printf "for_guests: true\n" >> "$file"
done
```

Nomenclature des fichiers YAML
- <category id sur 3 chiffres><nombre sur 3 chiffres>_<name_in_camelcase>
  - Permet de lister garder le classement dans l'arborescence, groupé par catégorie.
  - Permet d'avoir 100 boissons par catégorie.
- Primary key = <category id sur 3 chiffres><nombre sur 3 chiffres>
- Exemple :
  - catégorie eau plate `631`, `id=000` `631000_eau-plate.yaml`



# Installation

## Check if port is used
```bash
lsof -i :8000
lsof -i :8001
```

## Installation
```bash
brew install libyaml
brew install libyaml pkg-config
brew --prefix libyaml

pecl list
pecl install yaml
php -m | grep yaml

brew services restart php
brew services list
```

## Run php server
/opt/homebrew/bin/php -S 0.0.0.0:8001 --docroot .


## Liste des fichiers
- index.html : graphic, static
- index2.php : graphic, CSV
- drinks.php : unsorted, single YAML file
- drinks2.php : bug
- drinks4.php : Works
- drinks5.php : Add dark mode
- drinks6.php : Play sound on 5x clic
- drinks7.php : Capitalise the first lettre of a each entry.


## Install php dependencies
```bash
php -r "copy('https://getcomposer.org/installer', 'composer-setup.php');"
php -r "if (hash_file('sha384', 'composer-setup.php') === 'c8b085408188070d5f52bcfe4ecfbee5f727afa458b2573b8eaaf77b3419b0bf2768dc67c86944da1544f06fa544fd47') { echo 'Installer verified'.PHP_EOL; } else { echo 'Installer corrupt'.PHP_EOL; unlink('composer-setup.php'); exit(1); }"
php composer-setup.php
php -r "unlink('composer-setup.php');"
php composer.phar init
php composer.phar require symfony/yaml:^4.4
php composer.phar update symfony/yaml
```
