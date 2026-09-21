# IBMP — Simple Developer Setup & Development Method

## First Time Setup

### 1. Clone Project

```powershell
cd C:\xampp\htdocs

git clone https://github.com/naflyalpha-dev/IBMP.git

cd IBMP
```

### 2. Switch to Develop

```powershell
git checkout develop
```

### 3. Install Dependencies

```powershell
composer install
```

```powershell
npm install
```

### 4. Create Environment

```powershell
copy .env.example .env
```

Configure the `.env` file.

### 5. Setup Application

```powershell
php artisan key:generate
```

```powershell
php artisan migrate
```

```powershell
php artisan storage:link
```

### 6. Start Project

```powershell
php artisan serve
```

---

# Development Method

## 1. Update Develop Before Starting a New Task

Always make sure your local `develop` is up to date:

```powershell
git checkout develop
git fetch --all
git pull origin develop
```

---

## 2. Create Your Task Branch

Create a new branch for each task:

```powershell
git checkout -b feature/your-task
```

Example:

```powershell
git checkout -b feature/crm-customer
```

---

## 3. Develop Your Task

Make the required changes.

Check your changes:

```powershell
git status
```

Review your changes:

```powershell
git diff
```

---

## 4. Add Changes

```powershell
git add .
```

---

## 5. Commit Changes

Use a clear commit message:

```powershell
git commit -m "feat: add CRM customer"
```

---

## 6. Push Your Branch

```powershell
git push -u origin feature/crm-customer
```

---

# 7. Create Pull Request in GitHub

After pushing the branch, open:

```text
https://github.com/naflyalpha-dev/IBMP
```

Click:

**Compare & pull request**

Make sure:

```text
base:    develop
compare: feature/crm-customer
```

The direction must be:

```text
feature/crm-customer
          ↓
       develop
```

Add a clear title:

```text
feat: Add CRM Customer Management
```

Add a description explaining:

```text
## Changes
- Added customer management
- Added customer validation
- Added customer API
- Added customer database migration

## Testing
- Customer creation tested
- Customer update tested
- Customer deletion tested

## Module
CRM
```

Then click:

**Create pull request**

---

# 8. Pull Request Review

The Team Lead reviews the Pull Request.

```text
Developer
    │
    ▼
Feature Branch
    │
    ▼
GitHub Pull Request
    │
    ▼
Team Lead Review
    │
    ├── Changes Required
    │       ↓
    │   Developer Fixes
    │       ↓
    │   Commit
    │       ↓
    │   Push
    │       ↓
    │   Same Pull Request
    │
    └── Approved
            ↓
       Merge to develop
```

If changes are requested:

```powershell
git add .
git commit -m "fix: update CRM customer validation"
git push
```

The existing Pull Request will automatically update.

---

# 9. After the Pull Request Is Merged

Once your Pull Request has been merged into `develop`, update your local `develop`:

```powershell
git checkout develop
git fetch --all
git pull origin develop
```

For a **new task**, create a new branch:

```powershell
git checkout -b feature/new-task
```

---

# 10. Update Your Existing Feature Branch with Latest Develop

If your current feature branch is still being developed while other changes have already been merged into `develop`, you must update your branch before continuing.

### Step 1 — Go to develop

```powershell
git checkout develop
```

### Step 2 — Fetch latest changes

```powershell
git fetch --all
```

### Step 3 — Pull latest develop

```powershell
git pull origin develop
```

### Step 4 — Go back to your feature branch

```powershell
git checkout your-branch
```

Example:

```powershell
git checkout feature/crm-customer
```

### Step 5 — Merge develop into your branch

```powershell
git merge develop
```

The flow is:

```text
develop
   │
   │ latest changes
   ▼
your feature branch
```

### Step 6 — Resolve conflicts if there are any

If Git reports conflicts:

```text
CONFLICT
```

Open the conflicted files and resolve them.

Then:

```powershell
git add .
```

Complete the merge:

```powershell
git commit -m "merge: update feature with develop"
```

### Step 7 — Push your updated branch

```powershell
git push origin your-branch
```

Example:

```powershell
git push origin feature/crm-customer
```

---

# 11. Important: Correct Merge Direction

When updating your feature branch, use:

```text
develop
   │
   ▼
your branch
```

Commands:

```powershell
git checkout develop
git fetch --all
git pull origin develop

git checkout your-branch
git merge develop

git push origin your-branch
```

Do **not** use:

```text
your branch
      ↓
   develop
```

for simply updating your feature branch.

Your feature branch should receive the latest changes from `develop`.

---

# Complete Development Flow

```text
                    CLONE
                      │
                      ▼
                    SETUP
                      │
                      ▼
                  CHECKOUT
                  develop
                      │
                      ▼
              FETCH + PULL DEVELOP
                      │
                      ▼
              CREATE FEATURE BRANCH
                      │
                      ▼
                    WORK
                      │
                      ▼
                 git add .
                      │
                      ▼
                 git commit
                      │
                      ▼
                  git push
                      │
                      ▼
             CREATE GITHUB PR
                      │
                      ▼
              feature → develop
                      │
                      ▼
                CODE REVIEW
                 /        \
                /          \
        Changes Required   Approved
              │               │
              ▼               ▼
           Fix + Push       MERGE
              │               │
              └──→ PR ←───────┘
                              │
                              ▼
                           develop
                              │
                              ▼
                     FETCH + PULL DEVELOP
                              │
                              ▼
                         NEXT TASK
```

---

# If Your Feature Is Still in Progress

When other developers merge changes into `develop` while you are working:

```powershell
git checkout develop
git fetch --all
git pull origin develop

git checkout your-branch
git merge develop

# Resolve conflicts if required

git add .
git commit -m "merge: update feature with develop"

git push origin your-branch
```

Then continue your work.

---

# Developer Golden Rules

1. **Never work directly on `main`.**
2. **Never work directly on `develop`.**
3. **Create a separate branch for every task.**
4. **Always pull the latest `develop` before starting a new task.**
5. **Keep long-running feature branches updated with `develop`.**
6. **Merge `develop` → your branch when updating your branch.**
7. **Resolve conflicts before pushing.**
8. **Push your feature branch to GitHub.**
9. **Create a Pull Request: `your branch → develop`.**
10. **Do not merge your own Pull Request unless authorized.**
11. **After the PR is merged, update `develop` before starting the next task.**
12. **Work only on your assigned module/task.**

## Quick Reference

### New task

```powershell
git checkout develop
git fetch --all
git pull origin develop

git checkout -b feature/your-task
```

### Save your work

```powershell
git add .
git commit -m "feat: description"
git push origin your-branch
```

### Update an existing branch

```powershell
git checkout develop
git fetch --all
git pull origin develop

git checkout your-branch
git merge develop

# Resolve conflicts if required

git push origin your-branch
```

### Finish task

```text
Your Branch
     ↓
   GitHub
     ↓
Pull Request
     ↓
  develop
     ↓
Code Review
     ↓
   Merge
```
