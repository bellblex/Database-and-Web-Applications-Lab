# Atlas
 
> "Guiding Projects with Resilience and Support."
 
Atlas is a web application for managing collaborative projects. Teams can create projects, organise and assign tasks, follow deadlines in a calendar, discuss in a project forum and receive real-time notifications.
 
Developed for the **Database and Web Applications Laboratory (LBAW)** course at FEUP, 2025/26 (group lbaw25136).
 
## Features
 
- Projects with members, roles, colours, favourites and archiving
- Tasks with assignees, deadlines and status, plus a calendar view
- Project forum for team discussion
- Email invitations and password recovery
- Real-time notifications
- Search across projects and tasks
- Sign in with Google (OAuth)
- Administration area for managing users and projects
 
## Tech stack
 
| Area | Technology |
|---|---|
| Back end | Laravel (PHP) |
| Database | PostgreSQL |
| Styling | Tailwind CSS |
| Calendar | FullCalendar |
| Authentication | Google OAuth 2.0 |
| Email | Mailtrap |
| Real-time notifications | Pusher |
 
## Getting started
 
### Requirements
 
- Docker and Docker Compose
- PHP 8 and Composer
- Node.js and npm
 
### Installation
 
```bash
git clone https://github.com/bellblex/Database-and-Web-Applications-Lab.git
cd Database-and-Web-Applications-Lab
composer install
npm install
cp .env.example .env    # then fill in the database, Mailtrap, Pusher and Google OAuth keys
php artisan key:generate
docker compose up -d    # starts PostgreSQL
php artisan db:seed     # creates the schema and sample data
npm run build
php artisan serve
```
 
The app is then available at http://localhost:8000.
 
### Test accounts
 
| Role | Email | Password |
|---|---|---|
| Administrator | _add here_ | _add here_ |
| Regular user | _add here_ | _add here_ |
 
## Documentation
 
The full project documentation is in the [wiki](https://github.com/bellblex/Database-and-Web-Applications-Lab/wiki):
 
1. [ER: Requirements Specification](https://github.com/bellblex/Database-and-Web-Applications-Lab/wiki/1.-ER---Requirements-Specification)
2. [EBD: Database Specification](https://github.com/bellblex/Database-and-Web-Applications-Lab/wiki/2.-EBD---Database-Specification)
3. [EAP: Architecture Specification and Prototype](https://github.com/bellblex/Database-and-Web-Applications-Lab/wiki/3.-EAP---Architecture-Specification-and-Prototype)
4. [PA: Product and Presentation](https://github.com/bellblex/Database-and-Web-Applications-Lab/wiki/4.-PA---Product-and-Presentation)
 
## Authors
 
- Eduarda Magno, up202305236@up.pt
- Henrique Gonçalves, up202307344@up.pt
- Luís Martins, up202304025@up.pt
- Tiago Oliveira, up202304762@up.pt
 
## Project status
 
Completed in December 2025 as part of the LBAW course. The project is no longer in active development.
