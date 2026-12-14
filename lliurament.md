# Lliurament — Tasca 02: Gestor de tasques MVC

## Solució

Aplicació PHP amb separació Model-Vista-Controlador, routing propi, connexió PDO Singleton i operacions CRUD per a les tasques. Inclou validació centralitzada, missatges flash d'un sol ús, pàgines 404/500 i interfície responsive amb Bootstrap.

## Fitxers creats o completats

- `index.php`, `Router.php` i `.htaccess`: entrada única, rutes fixes i dinàmiques, basePath automàtic i redirecció de peticions.
- `config/Database.php`, `models/Tasca.php`, `controllers/`: connexió Singleton i lògica CRUD.
- `helpers/`: missatges flash, validació i càrrega de vistes.
- `views/` i `assets/css/style.css`: pàgines, formularis, breadcrumbs, confirmació d'eliminació, estats buits i estils responsive.
- `database.sql`: base de dades, taula i dades d'exemple; no esborra dades preexistents.
- `README.md`: requisits i instruccions d'arrencada.

## Com executar-la

1. Inicia MySQL.
2. Importa `database.sql` a MySQL/phpMyAdmin.
3. Si cal, adapta les credencials a `config/Database.php` (per defecte: `localhost`, usuari `root`, contrasenya buida).
4. Des de la carpeta de l'aplicació, executa `php -S localhost:8000 -t . index.php`.
5. Obre `http://localhost:8000/`.

## Comprovacions

La sintaxi de tots els fitxers PHP s'ha validat amb `php -l`. També s'han provat les operacions CRUD HTTP, els missatges flash, la validació, les rutes i la resposta 404 amb una instància temporal de MariaDB.

El vídeo demostratiu dura 48 segons i mostra la creació, lectura, edició, eliminació, un error de validació i la pàgina 404. El vídeo i el guió de gravació es lliuren com a fitxers separats.

## Pendents externs

- El codi encara no s'ha publicat al repositori remot indicat.
- La instància temporal de MariaDB s'ha utilitzat per a les proves; la instal·lació XAMPP existent no s'ha modificat perquè les seves taules internes no es poden iniciar correctament.
- Les regles `.htaccess` no s'han pogut provar amb Apache; les rutes s'han validat amb el servidor integrat de PHP.
