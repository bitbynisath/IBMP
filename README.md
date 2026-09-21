# IBMP — Git Development & Pull Request Flow

## 1. First Time Clone & Setup

```powershell
cd C:\xampp\htdocs

git clone https://github.com/naflyalpha-dev/IBMP.git

cd IBMP

git checkout develop

composer install

npm install

copy .env.example .env

php artisan key:generate

php artisan migrate

php artisan storage:link
```

Start the project:

```powershell
php artisan serve
```

---

# 2. Start a New Task

Always start from the latest `develop`.

```powershell
git checkout develop
git fetch --all
git pull origin develop
```

Create your own task branch:

```powershell
git checkout -b feature/your-task
```

Example:

```powershell
git checkout -b feature/crm-customer
```

Now work on your assigned task.

---

# 3. Save Your Changes

Check your changes:

```powershell
git status
```

Review changes:

```powershell
git diff
```

Add changes:

```powershell
git add .
```

Commit:

```powershell
git commit -m "feat: add CRM customer"
```

Push your branch:

```powershell
git push -u origin feature/crm-customer
```

---

# 4. Create Pull Request

Open:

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

Click:

**Create pull request**

Wait for the Team Lead/code reviewer to review the Pull Request.

---

# 5. If Develop Has Changed

While you are working on your feature, other developers may merge changes into `develop`.

Before your Pull Request is merged, update your branch.

### Step 1 — Switch to develop

```powershell
git checkout develop
```

### Step 2 — Fetch latest changes

```powershell
git fetch --all
```

### Step 3 — Update develop

```powershell
git pull origin develop
```

### Step 4 — Go back to your branch

```powershell
git checkout feature/crm-customer
```

### Step 5 — Merge develop into your branch

```powershell
git merge develop
```

The direction is:

```text
develop
   │
   │ merge
   ▼
your feature branch
```

**Do not do this:**

```text
your feature branch
        │
        ▼
     develop
```

That is the Pull Request/merge direction handled when your work is ready.

---

# 6. If There Are Merge Conflicts

If Git reports conflicts:

```text
CONFLICT
```

Check the conflicted files:

```powershell
git status
```

Open the files and resolve the conflicts.

You may see:

```text
<<<<<<< HEAD
Your changes
=======
Changes from develop
>>>>>>> develop
```

Keep the correct code, remove the conflict markers, and save the files.

Then:

```powershell
git add .
```

Complete the merge:

```powershell
git commit -m "merge: update feature branch with develop"
```

---

# 7. Push Your Updated Branch

After successfully merging `develop` into your branch:

```powershell
git push origin feature/crm-customer
```

Your existing Pull Request will automatically receive the new changes.

---

# 8. Complete Flow

```text
                 DEVELOP
                    │
                    ▼
              Create Branch
                    │
                    ▼
             YOUR FEATURE BRANCH
                    │
                    ▼
                  WORK
                    │
                    ▼
                 COMMIT
                    │
                    ▼
                  PUSH
                    │
                    ▼
              CREATE PR
                    │
                    ▼
            DEVELOP CHANGES
                    │
                    ▼
       ┌────────────────────────┐
       │ Update Your Branch     │
       └────────────────────────┘
                    │
                    ▼
          git checkout develop
                    │
                    ▼
             git fetch --all
                    │
                    ▼
          git pull origin develop
                    │
                    ▼
        git checkout your-branch
                    │
                    ▼
           git merge develop
                    │
             ┌──────┴──────┐
             │             │
          Conflict       No Conflict
             │             │
          Resolve          │
             │             │
             └──────┬──────┘
                    ▼
                  TEST
                    │
                    ▼
              git push
                    │
                    ▼
              UPDATE PR
                    │
                    ▼
              CODE REVIEW
                    │
                    ▼
             MERGE → DEVELOP
```

# 9. Exact Commands — Quick Reference

### New task

```powershell
git checkout develop
git fetch --all
git pull origin develop

git checkout -b feature/your-task
```

### Save work

```powershell
git add .
git commit -m "feat: your task"
git push -u origin feature/your-task
```

### Update your branch with latest develop

```powershell
git checkout develop
git fetch --all
git pull origin develop

git checkout feature/your-task
git merge develop
```

### If conflict occurs

```powershell
git status

# Resolve conflicts

git add .
git commit -m "merge: resolve conflicts with develop"

git push origin feature/your-task
```

### Create/Update Pull Request

```text
your feature branch
        ↓
      develop
```

---

# 10. Golden Rule

There are **two different merge directions** in the development process:

### Update your branch

```text
develop
   ↓
your branch

git merge develop
```

### Submit completed work

```text
your branch
   ↓
develop

GitHub Pull Request
```

**Always update your feature branch from `develop` before requesting final approval/merge.**
