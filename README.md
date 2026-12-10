# Centre de Formation
 
A web application built with **Laravel 13** to manage a training center: programs (filières), trainees (stagiaires) and their enrollments (inscriptions).
 
Built as a learning project following the course *Développement d'applications Web avec Laravel 13* (ISTA Agadir).
 
## Features
 
- **Filières**: full CRUD (list, create, show, edit, delete) with server-side validation and pagination
- **Stagiaires**: full CRUD, photo upload, search by name / first name / email
- **Inscriptions**: enroll a stagiaire in a filière using dropdowns, with a rule preventing duplicates (same stagiaire + filière + school year)
- Eloquent relationships (`hasMany` / `belongsTo`) and eager loading to avoid the N+1 problem
- Shared Blade layout with Bootstrap 5, active navigation link and flash messages
 
## Tech stack
 
- PHP 8.3+
- Laravel 13
- MySQL / MariaDB
- Blade + Bootstrap 5.3 (CDN)
 
## Database schema
 
```
filieres ──< inscriptions >── stagiaires
```
 
| Table | Columns |
|---|---|
| `filieres` | id, code (unique), nom, description, timestamps |
| `stagiaires` | id, nom, prenom, email (unique), date_naissance, photo, timestamps |
| `inscriptions` | id, stagiaire_id (FK), filiere_id (FK), date_inscription, annee_scolaire, statut, timestamps |
 
`inscriptions` has a unique constraint on `(stagiaire_id, filiere_id, annee_scolaire)`.
 
## Installation
 
```bash
git clone <repository-url> centre-formation
cd centre-formation
 
composer install
cp .env.example .env
php artisan key:generate
```
 
Create an empty database named `centre_formation`, then configure `.env`:
 
```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=centre_formation
DB_USERNAME=root
DB_PASSWORD=
```
 
Run the migrations, seed sample data, link the storage folder (needed for photos) and start the server:
 
```bash
php artisan migrate
php artisan db:seed --class=FiliereSeeder
php artisan storage:link
php artisan serve
```
 
Open <http://127.0.0.1:8000>.
 
## Routes
 
| Resource | URL | Controller |
|---|---|---|
| Home | `/` | view |
| Contact | `/contact` | view |
| Filières | `/filieres` | `FiliereController` (resource) |
| Stagiaires | `/stagiaires` | `StagiaireController` (resource) |
| Inscriptions | `/inscriptions` | `InscriptionController` (index, create, store, destroy) |
 
List all routes with `php artisan route:list`.
 
## Project structure
 
```
app/
├── Http/Controllers/    FiliereController, StagiaireController, InscriptionController
└── Models/              Filiere, Stagiaire, Inscription
database/
├── migrations/
└── seeders/             FiliereSeeder
resources/views/
├── layouts/app.blade.php
├── filieres/  stagiaires/  inscriptions/
├── home.blade.php
└── contact.blade.php
routes/web.php
```
 
## Useful commands
 
```bash
php artisan make:model Xxx -m                              # model + migration
php artisan make:controller XxxController --resource --model=Xxx
php artisan migrate / migrate:rollback / migrate:status
php artisan migrate:fresh --seed                           # reset the database (deletes data)
php artisan tinker                                         # test Eloquent in the console
```
 
## Roadmap
 
- [x] Environment, routing, MVC, Blade layout
- [x] Migrations, seeders, Eloquent
- [x] CRUD with validation
- [x] Relationships and eager loading
- [x] File upload, search, pagination
- [ ] Authentication, middleware and policies
- [ ] REST API with API Resources and Sanctum
- [ ] Feature tests
 
## Author
 
Built by *Your Name* as part of the TSDDOWFS program, ISTA Agadir.
 