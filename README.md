# Book Management System

A small PHP 8.2 and MySQL 8.0 application for managing a book catalog and its categories.

This guide covers team responsibilities, pull request reviews, and useful project commands.


## Team Roles, Assignments & PR Reviewers

| Member Name | Role | Assigned Issue(s) | Owned Files & Features | Branch Name(s) | Designated PR Reviewer |
| :--- | :--- | :--- | :--- | :--- | :--- |
| **DINONG, JOSHUEL M.** | Project Lead / Repo Maintainer, DevOps & QA | Issue #1, Issue #5, Issue #8 | Repo & Docker setup (`Dockerfile`, `docker-compose.yml`, `.env.example`, `.gitignore`), Book List & Search/Filter (`src/index.php`, `src/books/list.php`), `PLAN.md`, QA Testing, `README.md` screenshots & Merge Conflict Log (PR #17) | `feature/docker-setup`, `feature/list-search-books`, `feature/add-plan-md`, `feature/qa-docs`, `feature/conflict-a`, `feature/conflict-b` | **EVANGELISTA, WILM AAROS A.** |
| **DELGRA, MARK DOMINIC N.** | Database Engineer & Categories Developer | Issue #2, Issue #3 | Database schema & seed data (`database/init.sql`), PDO connection (`src/config/db.php`), Manage Categories (`src/categories/index.php`) | `feature/database-setup`, `feature/categories` | **DEJAYCO, LESLIE MAE E.** |
| **DEJAYCO, LESLIE MAE E.** | Backend Developer (Create) | Issue #4 | Add Book form, server-side validation, and PDO insert query (`src/books/add.php`) | `feature/add-book` | **ESTORES, KATELYN SHERRELL P.** |
| **ESTORES, KATELYN SHERRELL P.** | Backend Developer (Update) | Issue #6 | Edit Book pre-filled form, category dropdown, and PDO update query (`src/books/edit.php`) | `feature/edit-book` | **DELGRA, MARK DOMINIC N.** |
| **EVANGELISTA, WILM AAROS A.** | Backend & Frontend/UI Developer (Delete & Styling) | Issue #7 | Delete Book confirmation (`src/books/delete.php`), shared layout/CSS/JS (`src/includes/`, `src/assets/`) | `feature/delete-book`, `feature/ui-styling` | **DINONG, JOSHUEL M.** |


---

## How to Review & Merge a Pull Request (Team Guide)

Every Pull Request requires **at least 1 comment and 1 approval** from your designated reviewer before merging into `main`:

1. **Open the Pull Request:** Go to the **Pull requests** tab on GitHub and click the PR assigned to you for review.
2. **Inspect the Code (`Files changed` tab):**
   - Verify that all SQL queries use **PDO prepared statements** (`prepare()` and `execute()`).
   - Verify that user outputs are escaped with `htmlspecialchars()`.
   - Verify that no `.env` file or hardcoded database passwords were committed.
   - Verify that the author edited only their assigned files (unless resolving a planned merge conflict).
3. **Test Locally (Recommended):**
   ```bash
   git fetch origin
   git checkout <teammate-branch-name>
   docker compose up -d --build
   Open http://localhost:8080 and confirm the feature works without errors.

4. **Leave a Comment & Approve:**
   - Click **Review changes** (top right of the **Files changed** tab).
   - Write at least one constructive comment (e.g., `"Tested locally in Docker, prepared statements and form validation work properly."`).
   - Select **Approve** and click **Submit review**.

5. **Merge & Update the Board:**
   - Click **Merge pull request** → **Confirm merge**, then click **Delete branch**.
   - Confirm the linked Issue closes automatically and move its card to **Done** on the **Book Management Board**.

---

---

### 2. Include This in Your Feature Branch Commits

Make sure you are on `feature/list-search-books` (not `main`), save `README.md`, and commit it cleanly:

```bash
git add README.md
git commit -m "Document team roles, PR reviewers, and pull request review guide in README"

## Features

- Search by book title or author and filter by category.
- Add, edit, and confirm deletion of books.
- Add categories and see the number of books in each.
- PDO prepared queries, HTML output escaping, and server-side validation.

## Useful commands

```sh
docker compose logs -f web db
docker compose down
```
