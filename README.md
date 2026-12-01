# Student Records CRUD

A CRUD web app (PHP + MySQL backend, JavaScript frontend) built by a team using Git, GitHub and VS Code.

<<<<<<< HEAD
Team motto: Build together, succeed together.
=======
Team mottos:
- Capoy: Clean code, smooth merges, zero chaos.
- Caporal: We fork the problems, merge the talent, and ship the future.
- Cosme: If it isn't tested, it isn't done.
- Cruz: Learn together, build together, succeed together.
>>>>>>> main

## Team

| Member | Role | Feature | Branch |
|--------|------|---------|--------|
| Cosino | Team Leader / Repo Maintainer | Setup, database | 
| Capoy | Full-stack developer | Create | `feature/create` |
| Caporal | Full-stack developer | Read + search | `feature/read` |
| Cosme | Full-stack developer | Update | `feature/update` |
| Cruz | Full-stack developer / UI | Delete + styling | `feature/delete` |
| De Leon | Documentation | README and seed data | `feature/setup-docs` |

## Setup

1. Install and start Docker (Apache, PHP 8, MySQL/MariaDB, phpMyAdmin).
2. Clone this repo inside your docker web folder, for example `C:\docker-php83\src`:
   `git clone https://github.com/itskaiworks/student-records-crud.git`
3. Open phpMyAdmin, choose Import, select `database/database.sql` and click Import.
4. Optional: import `database/seed.sql` to add 5 sample students.
5. Open http://localhost:8083/student-records-crud/

## Team rules

1. Nobody pushes directly to `main`. All changes go through a pull request.
2. Every PR needs one approval from the assigned reviewer.
3. Pull the latest `main` before each session.
4. Commit small and often.
