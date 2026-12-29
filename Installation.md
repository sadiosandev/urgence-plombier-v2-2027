# Urgence Dépannage Plomberie Serrurier Montpellier

## Installation Laravel 8

1. Sauvegarder le site actuel, son fichier .env, ses médias et sa base. Décompresser dans un nouveau répertoire. Les dépendances vendor proviennent de l’archive initiale. Prévoir une revue des dépendances historiques avant publication.
2. Reprendre le .env du site avec son APP_KEY. Configurer APP_URL en HTTPS, APP_DEBUG=false, APP_ENV=production, la connexion à une copie de la base existante et le SMTP. Aucune migration nouvelle. Les migrations seules ne restaurent ni les villes, ni les comptes, ni les articles.
3. Pointer le serveur web uniquement vers public/ et autoriser PHP à écrire dans storage et bootstrap/cache. Utiliser la version PHP compatible avec les dépendances de votre installation Laravel actuelle.
4. Exécuter php artisan optimize:clear puis php artisan route:list. Vérifier le chargement des images et synchroniser les éventuels médias ajoutés depuis la sauvegarde.
5. Tester /, /conseils, /tarifs, /urgence/nous-contacter, le blog et une commune réelle. Contrôler /services/{ville} et /urgence/plomberie-depannage/{slug}, puis les variantes serrurerie et chauffage. Les deux URL historiques en -depannage-montpellier ont leur propre contenu.
6. Contrôler le destinataire du formulaire dans app/Http/Controllers/PageController.php et faire un essai avec une boîte de test. Confirmer que le numéro est enregistré sur WhatsApp. Vérifier les coordonnées, les horaires, les mentions légales et les informations sur le traitement des demandes avant ouverture au public.

## Personnalisation

- DEPANNAGE_TEL=0646217592 et DEPANNAGE_WHATSAPP=33646217592 sont les valeurs par défaut dans config/depannage.php. Le lien WhatsApp ouvre une conversation préremplie. Le bouton de téléphone ouvre le composeur.
- Les vues publiques se trouvent dans resources/views/atelier.php et atelier-content.php. Les styles, scripts, polices et photos optimisées se trouvent dans public/atelier.
- Les intentions de recherche « urgence » et « pas cher » sont réparties dans les titres, les contenus métier et les questions fréquentes. Les variantes locales utilisent le nom issu de la base. Aucun prix chiffré n’est publié.
- L’aperçu HTML indépendant utilise des communes d’exemple et un formulaire désactivé. Ne pas le publier à la place de Laravel.
