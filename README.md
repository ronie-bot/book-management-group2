# Book Management System

A small web app for a librarian or admin to keep a record of books: add, view, search, update and delete them, with categories stored in their own table. Built by a student team using Git and GitHub.

## Features
- Add, list, edit and delete books (delete asks for confirmation)
- Search by title or author and filter by category
- Manage categories (add / list)
- Dashboard with total books and categories
- All SQL uses PDO prepared statements; all output is escaped

## Tech Stack
- PHP 8.2 (Apache)
- MySQL 8.0
- Docker and Docker Compose
- phpMyAdmin (database viewer)

## Setup
1. Clone the repository and open the folder.
2. Copy the environment file: `copy .env.example .env` (Windows) or `cp .env.example .env` (macOS/Linux)
3. Start everything: `docker compose up -d --build`
4. Wait about 15 seconds on the first start, then open:
   - App: http://localhost:8080
   - phpMyAdmin: http://localhost:8081 (user `book_user`, password `book_password`)
5. Stop with `docker compose down` (use `docker compose down -v` to reset the database).

`.env` is never committed. Only `.env.example` is in the repository.

## Team Members and Roles

| Member | Role | Branches |
| :--- | :--- | :--- |
| Angeles | Main Lead / Repo Maintainer & DevOps | `feature/docker-setup`, `feature/dashboard`, `docs/readme` |
| Jomar | Database Engineer & Categories Developer | `feature/database-setup`, `feature/manage-categories` |
| Justine | Backend Developer (Add & Search/Filter) | `feature/add-book`, `feature/list-search-books` |
| Regie | Backend & UI Developer (Edit/Delete & Styling) | `feature/edit-delete-book`, `feature/ui-styling` |

## Merge Conflict Log

Angeles (`feature/dashboard`) and Justine (`fix/dashboard-heading`) both edited the `<h1>` heading in `src/index.php`.

1. Angeles's PR was reviewed and merged into `main` first.
2. Justine's PR then showed a conflict on `src/index.php`.
3. Justine resolved it locally: checked out her branch, ran `git pull origin main`, kept the correct heading, removed the conflict markers, then committed and pushed.

**The conflict on GitHub:**

![Conflict on GitHub](docs/images/conflict-github.png)

**The conflict markers in the editor:**

![Conflict markers](docs/images/conflict-markers.png)

**The resolved commit:**

![Resolved conflict](docs/images/conflict-resolved.png)

## Running with Docker

1. Copy the environment file: `copy .env.example .env` (Windows) or `cp .env.example .env` (macOS/Linux)
2. Start the containers: `docker compose up -d --build`
3. Open http://localhost:8080 (app) and http://localhost:8081 (phpMyAdmin)
