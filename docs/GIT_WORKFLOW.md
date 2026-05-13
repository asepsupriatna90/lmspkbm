# 🔄 Daily Git Workflow — PKBM THI

Panduan step-by-step untuk daily development workflow.

---

## ✨ Morning: Start of Day

### 1. Sync with Develop

```bash
# Checkout develop
git checkout develop

# Pull latest changes
git pull origin develop

# Check status
git status
```

**Output harus:**
```
On branch develop
Your branch is up to date with 'origin/develop'.

nothing to commit, working tree clean
```

---

## 🛠️ Development: During Work

### 2. Create Feature Branch

```bash
# Create from develop
git checkout -b feature/module-description

# Example:
git checkout -b feature/academic-semester-crud

# Verify branch
git branch -a
```

**Output:**
```
  develop
* feature/academic-semester-crud
  main
  remotes/origin/develop
  remotes/origin/main
```

### 3. Make Changes

```bash
# Create files/edit code
code .

# Check what changed
git status

# Stage changes
git add .

# Or stage specific files
git add app/Models/Semester.php
git add database/migrations/2024_05_13_*.php

# View staged changes
git diff --staged
```

### 4. Commit with Convention

```bash
# Single commit
git commit -m "feat(academic): add semester CRUD endpoints"

# If multiple changes
git commit -m "feat(academic): add semester management

- Create SeemsterController with CRUD methods
- Add semester migration with proper constraints
- Add SeemsterRequest validation

Closes #123"
```

**Commit Message Checklist:**
- [ ] Type: feat, fix, refactor, docs, chore?
- [ ] Scope: correct module?
- [ ] Subject: imperative mood, < 50 chars?
- [ ] Body: explains WHY, not WHAT?
- [ ] Footer: issue reference?

### 5. Push to Remote

```bash
# Push feature branch
git push origin feature/academic-semester-crud

# If first time pushing this branch:
# git push -u origin feature/academic-semester-crud

# Verify push
git log origin/feature/academic-semester-crud --oneline | head -5
```

---

## 🔄 Code Review: Pull Request

### 6. Create Pull Request on GitHub

**On GitHub.com:**
1. Click "Compare & pull request"
2. Base: `develop` ← Compare: `feature/academic-semester-crud`
3. Fill PR template:

```markdown
## Description
Implements semester management system for academic module.

## Changes
- Add Semester model with validations
- Create SeemsterController with index/create/store/edit/update/destroy
- Add database migration for semesters table
- Add form validation in SemesterRequest

## Testing
- Unit tests for Semester model
- Feature tests for CRUD endpoints
- Manual testing completed

Closes #234
```

### 7. Wait for Review

- CI/CD checks run automatically
- Team lead reviews code
- Address feedback if any:

```bash
# Make requested changes
code...

# Commit (no need for full feature branch)
git add .
git commit -m "refactor: incorporate code review feedback"

# Push
git push origin feature/academic-semester-crud

# GitHub auto-updates PR
```

### 8. PR Approved ✅

Once approved by team lead and CI passes:

**On GitHub:** Click "Squash and merge"

```
Squash and merge combines all commits into 1 clean commit.
```

---

## 🎉 End of Day: Cleanup

### 9. Delete Local Branch

```bash
# Switch back to develop
git checkout develop

# Pull latest
git pull origin develop

# Delete feature branch
git branch -d feature/academic-semester-crud

# Verify deletion
git branch
```

### 10. Before Leaving

```bash
# Verify develop is clean
git status
# Should show: "nothing to commit, working tree clean"

# Optional: Stash any uncommitted work
git stash  # Save work for next day
```

---

## 📊 Common Workflow Commands

### View Branches

```bash
# List local branches
git branch

# List remote branches
git branch -r

# List all branches
git branch -a

# Delete branch
git branch -d feature/name
git branch -D feature/name  # Force delete
```

### View Commit History

```bash
# Last 10 commits on current branch
git log --oneline -10

# Commits on develop but not feature
git log develop..feature/name

# Commits by person
git log --author="John" --oneline

# Specific date range
git log --since="2024-05-01" --until="2024-05-13"
```

### Undo Changes

```bash
# Unstage file (don't remove changes)
git restore --staged filename.php

# Discard uncommitted changes
git restore filename.php

# Revert last commit (keep changes)
git reset --soft HEAD~1

# Revert last commit (discard changes)
git reset --hard HEAD~1

# Undo specific commit
git revert <commit-hash>
```

### Stash (Temporary Save)

```bash
# Save uncommitted work
git stash

# List all stashes
git stash list

# Apply latest stash
git stash pop

# Apply specific stash
git stash apply stash@{0}

# Drop stash
git stash drop stash@{0}
```

### Rebase (Update feature branch)

```bash
# Get latest develop
git fetch origin develop

# Rebase feature on latest develop
git rebase origin/develop

# If conflicts occur, resolve then:
git add .
git rebase --continue

# Or abort if needed:
git rebase --abort
```

---

## 🐛 Troubleshooting

### Merge Conflict in Feature

```bash
# Pull develop to get latest
git fetch origin develop
git rebase origin/develop

# See conflicts
git status
# Shows: both modified: filename.php

# Open file, resolve conflicts manually
# Then mark as resolved:
git add filename.php
git rebase --continue
```

### Accidentally Committed to Wrong Branch

```bash
# Save commit hash
git log --oneline | head -1
# Shows: abc123 fix: my change

# Undo commit locally
git reset --soft HEAD~1

# Create correct branch and commit
git checkout -b feature/correct-name
git commit -m "feat(module): proper message"
```

### Lost Commits?

```bash
# Show all commits (including deleted branches)
git reflog

# Recover commit
git checkout -b recovery <commit-hash>
```

---

## ⏰ Multi-Day Feature

Jika feature > 1 hari kerja:

### Day 1
```bash
git checkout -b feature/complex-feature
# ... work ...
git commit -m "feat(module): part 1 - database setup"
git push origin feature/complex-feature
```

### Day 2
```bash
git checkout feature/complex-feature
git pull origin feature/complex-feature

# Sync with latest develop
git fetch origin develop
git rebase origin/develop

# ... continue work ...
git commit -m "feat(module): part 2 - controller implementation"
git push origin feature/complex-feature
```

### Day 3
```bash
git checkout feature/complex-feature
git pull origin feature/complex-feature

# ... finish work ...
git commit -m "feat(module): part 3 - tests and documentation"
git push origin feature/complex-feature

# Create PR on GitHub
```

---

## 🚀 Release Process

### Create Release Branch

```bash
git checkout develop
git pull origin develop

git checkout -b release/1.2.0
```

### Update Version

```bash
# Update in multiple files:
# - composer.json: version
# - .env: APP_VERSION
# - CHANGELOG.md

git add .
git commit -m "chore: bump version to 1.2.0"
git push origin release/1.2.0
```

### Merge to Main

```bash
git checkout main
git pull origin main

git merge --no-ff release/1.2.0 -m "Release v1.2.0"
git tag -a v1.2.0 -m "Version 1.2.0"

git push origin main
git push origin --tags
```

### Back-Merge to Develop

```bash
git checkout develop
git pull origin develop

git merge --no-ff release/1.2.0

git push origin develop

# Delete release branch
git branch -d release/1.2.0
git push origin --delete release/1.2.0
```

---

## 🔐 Security Tips

### Signing Commits (Optional)

```bash
# Setup GPG key
gpg --gen-key
git config --global user.signingkey <KEY_ID>

# Sign commits
git commit -S -m "feat: secure commit"

# Verify signature
git log --show-signature
```

### Sensitive Data

```bash
# NEVER commit:
# .env files
# vendor/
# node_modules/
# storage/logs
# credentials, API keys

# Check before commit:
git diff --staged | grep -i "password\|secret\|api_key"
```

---

## 📊 Status Check Checklist

**Before pushing:**

- [ ] `git status` shows clean working tree after commit?
- [ ] Commit message follows convention?
- [ ] Code tested locally (npm run dev, php artisan test)?
- [ ] No console errors/warnings?
- [ ] Proper scope in commit?

**Before PR:**

- [ ] Feature branch is latest?
- [ ] No merge conflicts?
- [ ] All commits squashable?
- [ ] PR description complete?

**Before merge:**

- [ ] CI/CD passed?
- [ ] Code reviewed?
- [ ] Tests coverage maintained?
- [ ] Documentation updated?

---

## 🎯 Quick Command Aliases

```bash
# Add to ~/.bashrc or ~/.zshrc

alias gs="git status"
alias ga="git add"
alias gc="git commit -m"
alias gp="git push"
alias gpl="git pull"
alias gcb="git checkout -b"
alias gco="git checkout"
alias glog="git log --oneline -10"
alias gbr="git branch"
```

Usage:
```bash
gs          # git status
ga .        # git add .
gc "feat: message"  # git commit -m "feat: message"
gp          # git push
```

---

**Last Updated:** May 13, 2026  
**Version:** 1.0
