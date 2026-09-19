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

## 1. Update Develop Before Starting

```powershell
git checkout develop
git pull
```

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

After pushing the branch:

### Step 1

Open the IBMP repository in GitHub:

```text
https://github.com/naflyalpha-dev/IBMP
```

### Step 2

GitHub will normally show:

```text
Compare & pull request
```

Click:

**Compare & pull request**

### Step 3

Make sure the branches are:

```text
base: develop
compare: feature/crm-customer
```

The direction must be:

```text
feature/crm-customer
          ↓
       develop
```

### Step 4

Enter a clear Pull Request title.

Example:

```text
feat: Add CRM Customer Management
```

### Step 5

Add a description.

Example:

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

### Step 6

Click:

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
    │   Push Again
    │       ↓
    │   Same Pull Request
    │
    └── Approved
            ↓
       Merge to develop
```

If changes are requested, make the corrections locally:

```powershell
git add .
git commit -m "fix: update CRM customer validation"
git push
```

The existing Pull Request will automatically update.

---

# 9. After Pull Request Is Merged

Do not continue using the old branch for the next task.

Update `develop`:

```powershell
git checkout develop
git pull
```

Create a new branch:

```powershell
git checkout -b feature/new-task
```

---

# Complete Development Flow

```text
                 FIRST TIME
                     │
                     ▼
                   CLONE
                     │
                     ▼
                   SETUP
                     │
                     ▼
                  develop
                     │
                     ▼
              CREATE BRANCH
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
              GITHUB PULL REQUEST
                     │
                     ▼
              feature → develop
                     │
                     ▼
               CODE REVIEW
                     │
              ┌──────┴──────┐
              │             │
           Changes       Approved
           Required          │
              │              ▼
              │           MERGE
              │              │
              └──────►       ▼
                         develop
                            │
                            ▼
                       git pull
                            │
                            ▼
                      NEXT TASK
```

# Important Rules

1. **Never work directly on `develop`.**
2. **Create a new branch for every task.**
3. **One task = one feature branch.**
4. **Push your feature branch to GitHub.**
5. **Create a Pull Request from your branch → `develop`.**
6. **Do not merge your own Pull Request unless authorized.**
7. **If changes are requested, fix them and push again to the same branch.**
8. **After the PR is merged, update `develop` before starting the next task.**
9. **Do not delete or modify another developer's branch.**
10. **Work only on your assigned module/task.**
