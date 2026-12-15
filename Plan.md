# Project Plan & Task Distribution

- **Project:** Book Management System
- **Repository:** `book-management`
- **Tech Stack:** PHP 8.2 (Apache), MySQL 8.0, Docker + Docker Compose

---

## 1. Task Distribution Plan

| Member  | Role                                          | Assigned Tasks / Features                        | Branch Name(s)                                   | Target Date          |
| :------ | :-------------------------------------------- | :----------------------------------------------- | :----------------------------------------------- | :------------------- |
| Angeles, Aaron  | Main Lead / Repo Maintainer & DevOps          | Repo setup, branch protection, Issues & board,   | `feature/docker-setup`,                          | Next Lab Schedule    |
|         |                                               | Docker config, Dashboard (`src/index.php`),      | `feature/dashboard`                              |                      |
|         |                                               | and `README.md`                                  |                                                  |                      |
| Aquino, Jomar   | Database Engineer & Categories Developer      | DB schema & seed (`database/init.sql`),          | `feature/database-setup`,                        | Next Lab Schedule    |
|         |                                               | PDO config (`src/config/db.php`), and            | `feature/manage-categories`                      |                      |
|         |                                               | Categories CRUD (`src/categories/index.php`)     |                                                  |                      |
| Aquino, Justine | Backend Developer (Add & Search/Filter)       | Add book form (`src/books/add.php`),             | `feature/add-book`,                              | Next Lab Schedule    |
|         |                                               | Book list, title/author search & category        | `feature/list-search-books`                      |                      |
|         |                                               | filter (`src/books/list.php`)                    |                                                  |                      |
| Apues, Regie    | Backend & UI Developer (Edit/Delete & UI)     | Edit book (`src/books/edit.php`), Delete book    | `feature/edit-delete-book`,                      | Next Lab Schedule    |
|         |                                               | (`src/books/delete.php`), CSS & JS confirmation  | `feature/ui-styling`                             |                      |
|         |                                               | (`src/assets/css/style.css`, `script.js`)        |                                                  |                      |

---

## 2. Team Agreements

- **Branch Naming:**
  - Use `feature/<short-name>` for new features (e.g., `feature/add-book`).
  - Use `fix/<short-name>` for bug fixes or conflict exercises (e.g., `fix/dashboard-heading`).
- **Commit Message Format:**
  - Use short, verb-first messages (e.g., `Add search by author on book list`).
  - Every member must have at least **5 meaningful commits** under their own GitHub account.
- **Pull Request & Review Rule:**
  - Never push directly to `main`.
  - Every Pull Request requires at least **1 comment** and **1 approval** before merging.
- **Coding & Security Standards:**
  - All SQL queries must use PDO prepared statements (`$pdo->prepare()` and `$stmt->execute()`)—never `$pdo->query()`.
  - Never commit `.env` or real passwords; keep `.env` in `.gitignore` and commit only `.env.example`.
- **Peer Review Rotation:**
  - **Angeles**'s PRs reviewed by **Regie**
  - **Jomar**'s PRs reviewed by **Angeles**
  - **Justine**'s PRs reviewed by **Jomar**
  - **Regie**'s PRs reviewed by **Justine**
- **Communication:**
  - Group chat for daily progress updates, PR review alerts, and coordinating the merge conflict exercise.

---

## 3. Planned GitHub Issues

Track all issues on the GitHub Projects board across: **To Do** -> **In Progress** -> **In Review** -> **Done**.

1. **Issue #1** — *Assignee: Angeles*
   - Configure Docker Compose environment (`web`, `db`, `phpmyadmin`) in `Dockerfile`, `docker-compose.yml`, and `.env.example`.
2. **Issue #2** — *Assignee: Jomar*
   - Create `categories` and `books` tables with seed data in `database/init.sql` and PDO connection in `src/config/db.php`.
3. **Issue #3** — *Assignee: Angeles*
   - Build Library Dashboard overview in `src/index.php`.
4. **Issue #4** — *Assignee: Justine*
   - Implement Add Book form and prepared insert query in `src/books/add.php`.
5. **Issue #5** — *Assignee: Justine*
   - Implement List Books, Search (title/author), and Category Filter in `src/books/list.php`.
6. **Issue #6** — *Assignee: Regie*
   - Implement Edit Book (`src/books/edit.php`) and Delete Book with confirmation (`src/books/delete.php`).
7. **Issue #7** — *Assignee: Jomar*
   - Implement Categories management (add & list) in `src/categories/index.php`.
8. **Issue #8** — *Assignee: Regie*
   - Build application stylesheet (`src/assets/css/style.css`) and delete confirmation script (`src/assets/js/script.js`).
9. **Issue #9** — *Assignee: Angeles & Justine*
   - Execute and document merge conflict resolution on `src/index.php` in `README.md`.
