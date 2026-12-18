# Task Distribution Plan — Book Management System (Group 3)

## Group Information
- **Repository:** `joshuel-dinong/book-management-group3`
- **Tech Stack:** PHP 8.2 (PDO), MySQL 8.0, Docker & Docker Compose
- **GitHub Project Board:** Book Management Group 3 (Public)

## Task Distribution Plan

| Member Name | Role | Assigned Tasks / Features | Branch Name(s) | Target Date |
| :--- | :--- | :--- | :--- | :--- |
| **Dinong, Joshuel M.** | Project Lead / Repo Maintainer & Backend Dev | Repo & Docker setup (Issue #1), List Books & Search/Filter by title/author/category (Issue #5), `index.php` dashboard, `PLAN.md` | `feature/list-search-books`, `feature/add-plan-md` | Dec 14, 2026 |
| **Delgra, Mark Dominic N.** | Database Engineer & Backend Dev | Database schema (`database/init.sql`), seed data & PDO connection (`src/config/db.php`) (Issue #2), Manage Categories — add/list (Issue #3) | `feature/database-setup`, `feature/categories` | 12/18/2026 |
| **Dejayco** | Backend Developer | Add Book form, validation & PDO insert query (Issue #4) | `feature/add-book` | 12/18/2026 |
| **Estores** | Backend Developer | Edit Book pre-filled form & PDO update query (Issue #6) | `feature/edit-book` | 12/18/2026 |
| **Evangelista, Wilm Aaros A.** | Backend, UI/UX & QA Tester | Delete Book with confirmation prompt & UI/CSS styling (Issue #7), QA Testing, Merge Conflict Log & `README.md` screenshots (Issue #8) | `feature/delete-book-ui`, `feature/qa-docs` | 12/18/2026 |

## Team Agreements
- **Branch naming:** `feature/<short-name>` or `fix/<short-name>` (example: `feature/add-book`)
- **Commit message format:** Short verb-first message (example: `Add search by author on book list`)
- **Minimum commits:** At least **5 meaningful commits** per member using their GitHub email
- **Review rule:** Every Pull Request requires at least **1 approval** (with at least 1 comment) from another member before merging
- **Main branch rule:** No one pushes directly to `main`
- **Security rule:** Use PDO prepared statements for all queries; never commit `.env` or real passwords (commit `.env.example` only)
- **Communication:** Group chat, GitHub Issues, and the GitHub Projects board (`To Do` → `In Progress` → `In Review` → `Done`)
