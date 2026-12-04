# IBMP – Integrated Business Management Platform

**One Organization. One Platform. Complete Business Visibility.**

IBMP (Integrated Business Management Platform) is a centralized enterprise management system developed for Alpha. It integrates multiple business units, branches, departments, employees, marketing, campaign management, finance, sales, customer management, and operational workflows into one unified platform.

---

## 1. Project Overview

### Main Objectives

- Centralize business operations across Alpha.
- Manage multiple business units and branches.
- Integrate marketing and campaign management.
- Manage customer inquiries, leads, and sales.
- Manage course and treatment operations.
- Centralize customer information.
- Manage budgets, payments, and financial verification.
- Monitor employee activities and performance.
- Provide management dashboards and reports.

### Initial Business Units

1. Courses
2. Treatment

**Note:** Consultancy management is planned for a future phase.

---

## 2. Technology Stack

| Component | Technology |
|---|---|
| Backend | Laravel / PHP |
| Frontend | Blade / HTML / CSS / JavaScript |
| Database | MySQL |
| UI Framework | Bootstrap |
| Version Control | Git |
| Repository Hosting | GitHub |
| Local Development | XAMPP |

---

## 3. GitHub Repository

**Repository:** https://github.com/bitbynisath/IBMP.git

### Branch Structure

| Branch | Purpose |
|---|---|
| `main` | Production-ready code |
| `develop` | Shared development and integration |
| `feature/*` | Individual developer tasks |

### Development Workflow

All developers must work on their own feature branches. Changes must be submitted through Pull Requests to `develop`.

```text
main
  |
  └── develop
        |
        ├── feature/organization-management
        ├── feature/employee-management
        ├── feature/customer-management
        ├── feature/course-management
        └── feature/treatment-management
```

---

# 4. First-Time Setup

## 4.1 Clone the Repository

```bash
git clone https://github.com/bitbynisath/IBMP.git
```

Open the cloned project directory and enter:

```bash
cd IBMP
```

## 4.2 Checkout the Develop Branch

```bash
git fetch --all
git checkout develop
git pull origin develop
```

## 4.3 Install PHP Dependencies

```bash
composer install
```

## 4.4 Configure Environment File

Create your local environment file:

```bash
copy .env.example .env
```

Configure the database settings in `.env`.

Example:

```env
APP_NAME=IBMP
APP_ENV=local
APP_KEY=
APP_DEBUG=true
APP_URL=http://127.0.0.1:8000

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=ibmp
DB_USERNAME=root
DB_PASSWORD=
```

**Important:** These are example local settings. Use the database credentials provided for your development environment.

## 4.5 Create the Database

Create a MySQL database named:

```text
ibmp
```

You can create it using phpMyAdmin or another MySQL database management tool.

## 4.6 Generate Application Key

```bash
php artisan key:generate
```

## 4.7 Run Database Migrations

```bash
php artisan migrate
```

**Important:**
- Never commit your `.env` file.
- Do not run destructive database commands without approval.
- Coordinate migration changes with other developers.
- Run seeders only when they are included in the project's setup instructions.

## 4.8 Start the Laravel Application

```bash
php artisan serve
```

Open the application:

```text
http://127.0.0.1:8000
```

---

# 5. Development Method

Every developer must create a separate feature branch for their assigned task.

## 5.1 Update the Develop Branch Before Starting

Before starting a new task, get the latest development code:

```bash
git fetch --all
git checkout develop
git pull origin develop
```

## 5.2 Create a Feature Branch

Create a branch based on your assigned task:

```bash
git checkout -b feature/your-task
```

Examples:

```bash
git checkout -b feature/customer-management
git checkout -b feature/employee-management
git checkout -b feature/course-management
git checkout -b feature/treatment-booking
git checkout -b feature/budget-management
```

**Naming convention:**

```text
feature/module-name
```

Use clear and meaningful branch names.

## 5.3 Develop Your Assigned Module

Complete your assigned task on your feature branch.

Before committing, check the changed files:

```bash
git status
```

Review your changes and make sure you do not accidentally include `.env`, credentials, or unnecessary generated files.

## 5.4 Commit Your Changes

```bash
git add .
git commit -m "feat: implement customer management"
```

Use meaningful commit messages.

### Commit Message Prefixes

| Prefix | Purpose |
|---|---|
| `feat:` | New feature |
| `fix:` | Bug fix |
| `refactor:` | Code improvement |
| `docs:` | Documentation changes |
| `style:` | Code formatting |
| `test:` | Test-related changes |
| `chore:` | Maintenance tasks |

## 5.5 Update Your Feature Branch with Latest Develop

Before pushing your work, update your feature branch with the latest changes from `develop`.

```bash
git fetch --all
git checkout develop
git pull origin develop
git checkout feature/your-task
git merge develop
```

If conflicts occur, resolve them using Section 6.

## 5.6 Push Your Feature Branch

After resolving conflicts and testing your code:

```bash
git push -u origin feature/your-task
```

For subsequent pushes:

```bash
git push
```

## 5.7 Create a Pull Request

Go to the GitHub repository.

1. Open the **Pull Requests** section.
2. Click **New Pull Request**.
3. Select your feature branch as the compare branch.
4. Select `develop` as the base branch.
5. Add a clear title and description.
6. Submit the Pull Request.
7. Wait for code review and approval.

**Important:** Do not merge your own Pull Request unless you have been authorized to do so.

---

# 6. Handling Git Merge Conflicts

A merge conflict occurs when Git cannot automatically combine changes from different branches.

For example, another developer may modify the same file that you have modified.

## 6.1 Identify the Conflict

When you run:

```bash
git merge develop
```

Git may display a message such as:

```text
CONFLICT (content): Merge conflict in app/Models/User.php
Automatic merge failed; fix conflicts and then commit the result.
```

Check the conflicted files:

```bash
git status
```

## 6.2 Open the Conflicted File

Open the conflicted file in Visual Studio Code.

You may see:

```php
<<<<<<< HEAD

// Your feature branch code

=======

// Incoming develop branch code

>>>>>>> develop
```

Explanation:

- `<<<<<<< HEAD`: Your current feature branch changes.
- `=======`: Separates the two versions.
- `>>>>>>> develop`: Incoming changes from the develop branch.

## 6.3 Resolve the Conflict

Read both versions carefully.

Choose the correct solution:

- Keep your changes if they are required.
- Keep incoming changes if they contain the correct implementation.
- Combine both changes if both are necessary.
- Discuss with the relevant developer if you are unsure.

After resolving the conflict, remove all conflict markers:

```text
<<<<<<< HEAD
=======
>>>>>>> develop
```

Do not blindly select **Accept Current** or **Accept Incoming**. Understand the code before deciding.

## 6.4 Check the Resolved Files

After resolving all conflicts:

```bash
git status
```

Review the changes:

```bash
git diff
```

Make sure all conflict markers have been removed and the code is correct.

## 6.5 Test Your Application

Run the relevant tests:

```bash
php artisan test
```

Also test the affected functionality manually where necessary.

## 6.6 Complete the Merge

After resolving all conflicts and testing:

```bash
git add .
git commit -m "fix: resolve merge conflicts with develop"
```

## 6.7 Push Your Updated Feature Branch

```bash
git push
```

Your existing Pull Request will automatically receive the updated commits.

### If You Want to Cancel the Merge

If you have not completed the merge and want to cancel it:

```bash
git merge --abort
```

This returns your working tree to its state before the merge started.

### Important Conflict Rules

- Never delete another developer's code without understanding its purpose.
- Never blindly accept current or incoming changes.
- Never use `git push --force` to fix a normal merge conflict.
- Contact the relevant module owner or project maintainer if you cannot resolve a conflict safely.
- Always test the affected functionality after resolving conflicts.

---

# 7. After Your Pull Request Is Merged

Once your Pull Request has been reviewed and merged into `develop`, update your local development branch.

```bash
git checkout develop
git pull origin develop
```

You can then create a new feature branch for your next task.

---

# 8. Important Development Rules

Every developer must follow these rules.

1. Never push directly to `main`.
2. Never push directly to `develop`.
3. Always work on a separate feature branch.
4. Always update `develop` before starting a new task.
5. Create Pull Requests for all feature changes.
6. Do not merge your own Pull Request unless authorized.
7. Never commit `.env` files or sensitive credentials.
8. Do not use force push without explicit maintainer approval.
9. Use meaningful commit messages.
10. Test your code before creating a Pull Request.
11. Coordinate database migrations with other developers.
12. Do not modify another developer's assigned module without coordination.
13. Resolve merge conflicts carefully.
14. Keep your feature branch updated with `develop`.

---

# 9. Branch Protection Policy

The following branches must be protected:

| Branch | Protection |
|---|---|
| `main` | Pull Request and approval required |
| `develop` | Pull Request and approval required |

### Recommended GitHub Protection Settings

- Require a Pull Request before merging.
- Require at least one approval.
- Dismiss stale approvals when new commits are pushed.
- Require conversation resolution before merging.
- Require status checks when CI/CD checks are configured.
- Block force pushes.
- Block branch deletion.
- Do not allow junior developers to bypass protection rules.

Only authorized maintainers should manage protected branch settings and production releases.

---

# 10. Complete Git Workflow Reference

Use this workflow for normal development.

### Step 1: Get Latest Develop

```bash
git fetch --all
git checkout develop
git pull origin develop
```

### Step 2: Create Feature Branch

```bash
git checkout -b feature/your-task
```

### Step 3: Develop and Commit

```bash
git status
git add .
git commit -m "feat: implement assigned module"
```

### Step 4: Update Feature Branch

```bash
git fetch --all
git checkout develop
git pull origin develop
git checkout feature/your-task
git merge develop
```

Resolve any conflicts and test your code.

### Step 5: Push Feature Branch

```bash
git push -u origin feature/your-task
```

### Step 6: Create Pull Request

```text
Base branch: develop
Compare branch: feature/your-task
```

### Step 7: After Approval and Merge

```bash
git checkout develop
git pull origin develop
```

---

# 11. Project Collaboration

All developers must coordinate their work to avoid unnecessary conflicts.

- Follow the assigned module responsibilities.
- Communicate before modifying shared files.
- Coordinate changes to database migrations and shared models.
- Review Pull Requests carefully.
- Keep the `develop` branch stable.
- Report blockers and technical issues to the project maintainer.

---

## 12. License

This project is proprietary software developed for Alpha.

Unauthorized copying, distribution, or commercial use is not permitted without permission from the project owner.

---

**IBMP – Integrated Business Management Platform**

*One Organization. One Platform. Complete Business Visibility.*#   I B M P 
 
 