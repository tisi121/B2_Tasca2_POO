# Gestor de tasques MVC

Aplicació de gestió de tasques en PHP natiu amb les operacions CRUD, PDO i MySQL.

## Requisits

- PHP amb les extensions `pdo_mysql` i `mbstring`.
- MySQL en marxa (per exemple, el servei de XAMPP).
- Apache per utilitzar `.htaccess`, o el servidor integrat de PHP.

## Posada en marxa

1. Importa `database.sql` una sola vegada des de phpMyAdmin o des del client MySQL; el fitxer afegeix les dades d'exemple.
2. Si el teu MySQL no utilitza `localhost`, l'usuari `root` o una contrasenya buida, actualitza el DSN i les credencials a `config/Database.php`.
3. Des de la carpeta del projecte, inicia el servidor integrat:

   ```powershell
   php -S localhost:8000 -t . index.php
   ```

4. Obre `http://localhost:8000/` al navegador. Les rutes també funcionen si l'aplicació es troba en una subcarpeta.

Per utilitzar Apache, activa `mod_rewrite` i permet les regles `.htaccess` al directori del projecte.