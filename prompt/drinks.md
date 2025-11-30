[join file categories.yaml]

Create files for populating a database of drinks.
Populate the fields.
Each entry is a separate YAML file.
Match the categories IDs with those from categories.yaml.
YAML properties:
  - id
  - name
  - category_id (FK → categories)
  - description (optional)
  - vol (volume d'alcool dans la boisson, optional)
  - location
  - thumbnail_path (nullable; for list page later)
  - image_path (nullable; full picture for detail page later)
  - is_hidden (to hide items ingredients used only for cocktails)
  - tags
  - is_available (to hide items without deleting)
  - is_cooled

Create files for the following entries (sorted by location) :
- cuisine : eau plate, jus de pamplemousse, chocolat chaud
- Frigo normal (set is_cooled to true) : eau pétillante, lait entier, lait végétal, 
- Frigo boissons (set is_cooled to true) : ginger beer, eau tonique, limonade au concombre, limonade à la lavande, cidre Léontine, cidre poiré, cidre de Normandie, bière Augustiner Hell, bière ASTRA Urtyp, Ratsherren Pils, vin blanc Cauhapé Éclipse, vin blanc Molitor, rosé Listel cubi, 
- Frigo boissons dessus : lait végétal, lait végétal au café, 
- Cave : 
- Étagère : Suze, pineau de Charentes, ratafia, vermouth HELMUT, gin DRILLING, GIN SUL, vodka Saint Petersbourg, Grand Marnier, rhum, pastis, whisky Talisker 10 ans, whisky Glenmorangie Sauternes Cask, liqueur de lavande, Chartreuse
- KALLAX : Antésite anis, Antésite cola, Antésite bergamote pamplemousse, Antésite pin eucalyptus, Antésite 100 ans, vin chaud, floc de Gascogne, crème de cassis, crème de violette, triple sec, liqueur de châtaigne, apérol, Saint Germain, liqueur de sapin, liqueur de lavande, liqueur de génépi, liqueur de rose, liqueur de thym, liqueur de mélèze, eau de vie de pomme, eau de vie de cerise, Cachaça, Jägermeister

Set the flags : 
- is_hidden to false
- is_available to true

Populate the tags with these : français, allemand, écossais, irlandais, alcool fort/faible, sans alcool, région (Charentes, Champagne, …).
Create missing tags.

Write one file at a time, and then you will finally zip all the files in a single zip.

---

Now create entries for some other popular drinks, with the is_available flag set to false.







---

Antésite anis, Antésite cola, Antésite bergamote pamplemousse, Antésite pin eucalyptus, Antésite 100 ans, 
eau plate, eau pétillante, lait entier, lait végétal, 
ginger beer, jus de pamplemousse, eau tonique, limonade au concombre, limonade à la lavande, chocolat chaud, 
cidre Léontine, cidre poiré, cidre de Normandie, 
bière Augustiner Hell, bière ASTRA Urtyp, Ratsherren Pils,
vin blanc La Verrerie Hautes Collines, vin blanc Cauhapé Éclipse, vin blanc Cauhapé Quatre Temps, vin blanc Molitor, 
vin chaud, 
rosé Listel cubi, 
Suze, pineau de Charentes, ratafia, vermouth HELMUT, floc de Gascogne, 
crème de cassis, crème de violette, triple sec, liqueur de châtaigne, apérol, Saint Germain, 
champagne Tarlant, champagne Bonnaire, champagne Legrand-Latour, champagne Bouvet, Sekt Cuvée blanche 
gin DRILLING, GIN SUL, vodka Saint Petersbourg, Grand Marnier, Sekt, 
rhum, pastis, whisky, whisky écossais, whisky irlandais, 
liqueur de lavande, liqueur de sapin, liqueur de lavande, liqueur de génépi, liqueur de rose, liqueur de thym, liqueur de mélèze
eau de vie de pomme, eau de vie de cerise, Cachaça, 
Chartreuse, Jägermeister
Talisker 10 ans, Glenmorangie Sauternes Cask, 
