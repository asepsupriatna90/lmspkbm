# 🔀 Branching Strategy — PKBM THI

## Overview

PKBM THI menggunakan **Git Flow** dengan modifikasi untuk production-ready workflow.

---

## Branch Structure

```
main                    (production)
  ↑
  └─ release/*         (release branches)
       ↑
       └─ develop      (integration branch)
            ↑
            ├─ feature/*    (new features)
            ├─ bugfix/*     (bug fixes)
            └─ hotfix/*     (emergency fixes)
```

---

## Branch Naming Convention

### Main Branches (Protected)

| Branch | Purpose | Protection | Merge From |
|--------|---------|-----------|-----------|
| `main` | Production release | ✅ Require PR + CI | release/* |
| `develop` | Integration & QA | ✅ Require PR | feature/*, bugfix/* |

### Support Branches (Temporary)

| Branch Type | Pattern | Example | Created From | Merge To |
|-------------|---------|---------|--------------|----------|
| Feature | `feature/<name>` | `feature/academic-crud` | develop | develop (PR) |
| Bugfix | `bugfix/<issue>` | `bugfix/lms-progress-calc` | develop | develop (PR) |
| Hotfix | `hotfix/<issue>` | `hotfix/critical-auth-bug` | main | main + develop |
| Release | `release/<version>` | `release/1.2.0` | develop | main |

### Feature Branch Naming Rules

```
feature/<module>-<description>

Examples:
✅ feature/academic-tahun-ajaran-crud
✅ feature/lms-quiz-auto-grading
✅ feature/cbt-exam-token-system
❌ feature/stuff          (too vague)
❌ feature/AAAA-fixes     (not descriptive)
```

---

## Workflow Rules

### 1️⃣ Starting a Feature

```bash
# 1. Ensure develop is up-to-date
git checkout develop
git pull origin develop

# 2. Create feature branch
git checkout -b feature/module-description

# 3. Make changes, test, commit
# Follow commit convention

# 4. Push to remote
git push origin feature/module-description
```

### 2️⃣ Creating a Pull Request

**PR Title Format:**
```
[<MODULE>] <Brief description>

Examples:
[ACADEMIC] Add tahun ajaran CRUD endpoints
[LMS] Fix quiz progress calculation
[CBT] Implement exam token system
```

**PR Description Template:**
```markdown
## Description
Brief explanation of changes

## Changes
- Change 1
- Change 2

## Related Issue
Closes #123

## Testing
- [ ] Unit tests added
- [ ] Feature tests added
- [ ] Manual testing done

## Checklist
- [ ] Code follows style guide
- [ ] Database migrations included
- [ ] Documentation updated
- [ ] No console errors/warnings
```

### 3️⃣ Code Review & Merge

**Merge Requirements:**
- ✅ At least 1 approval from team lead
- ✅ All CI/CD checks passed
- ✅ No conflicts with develop
- ✅ Tests coverage maintained (>70%)

**Merge Strategy:**
```bash
# Feature → Develop: SQUASH (keep history clean)
# Develop → Main: MERGE (preserve history)
# Hotfix: FAST-FORWARD (minimal changes)
```

### 4️⃣ Release Process

```bash
# 1. Create release branch
git checkout -b release/1.2.0 develop

# 2. Version bump & changelog
# Edit version in composer.json, .env, etc.

# 3. Final testing on release branch

# 4. Merge to main
git checkout main
git merge --no-ff release/1.2.0 -m "Release 1.2.0"
git tag -a v1.2.0 -m "Version 1.2.0"

# 5. Merge back to develop
git checkout develop
git merge --no-ff release/1.2.0

# 6. Delete release branch
git branch -d release/1.2.0
```

### 5️⃣ Hotfix Process

```bash
# 1. Create hotfix branch from main
git checkout -b hotfix/critical-bug main

# 2. Fix issue immediately
code changes...
git commit -m "fix: critical authentication bug"

# 3. Merge to main with tag
git checkout main
git merge --no-ff hotfix/critical-bug
git tag -a v1.1.1 -m "Hotfix v1.1.1"

# 4. Merge back to develop
git checkout develop
git merge --no-ff hotfix/critical-bug

# 5. Delete hotfix branch
git branch -d hotfix/critical-bug
```

---

## Protection Rules

### Main

```
- Require pull request reviews before merging (1 approval)
- Require status checks to pass before merging
- Require branches to be up to date before merging
- Include administrators (NO bypass)
- Restrict who can push to matching branches
```

### Develop

```
- Require pull request reviews before merging (1 approval)
- Require status checks to pass before merging
- Require branches to be up to date before merging
- Include administrators (CAN bypass in emergencies)
- Dismiss stale pull request approvals
```

---

## CI/CD Integration

### Automatic Checks on PR

When PR is created:
- ✅ Run PHPStan
- ✅ Run PHP-CS-Fixer
- ✅ Run Unit Tests
- ✅ Run Feature Tests
- ✅ Build assets
- ✅ Coverage check (>70%)

**PR cannot merge until all checks pass.**

---

## Examples

### Example 1: Simple Feature

```bash
# Start
git checkout develop && git pull
git checkout -b feature/academic-semester-crud

# Work
# ... create controller, migration, tests ...
git add .
git commit -m "feat(academic): add semester management CRUD"
git push origin feature/academic-semester-crud

# PR on GitHub, review & merge
```

### Example 2: Bug Fix with Multiple Commits

```bash
# Start
git checkout develop && git pull
git checkout -b bugfix/lms-progress-calculation

# Make changes
git commit -m "fix(lms): correct progress percentage formula"
git commit -m "test(lms): add progress calculation tests"
git push origin bugfix/lms-progress-calculation

# Squash merge to develop (1 commit in history)
```

### Example 3: Hotfix

```bash
# Critical production bug found
git checkout main && git pull
git checkout -b hotfix/auth-session-timeout

# Quick fix
git commit -m "fix: prevent session timeout on every page load"
git push origin hotfix/auth-session-timeout

# Merge to main + develop immediately
```

---

## Best Practices

### DO ✅

- ✅ Create feature branches from `develop`
- ✅ Use descriptive branch names
- ✅ Keep branches small (1-3 days work)
- ✅ Delete merged branches
- ✅ Use `-m` message on merge commits
- ✅ Tag releases on `main`
- ✅ Review before merging

### DON'T ❌

- ❌ Push directly to main/develop
- ❌ Create branches from feature branches
- ❌ Leave old branches hanging
- ❌ Merge without review
- ❌ Use `git push -f` on shared branches
- ❌ Commit to main without tag
- ❌ Skip CI/CD checks

---

## Troubleshooting

### Merge Conflict

```bash
# During PR merge
git fetch origin
git checkout feature/your-branch
git merge origin/develop

# Resolve conflicts
git add .
git commit -m "chore: resolve merge conflicts"
git push origin feature/your-branch
```

### Accidental Commit to Main

```bash
# Remove commit from main
git log main | head -3
git revert <commit-hash>
git push origin main

# Create feature branch
git checkout -b feature/recover-changes
git cherry-pick <commit-hash>
```

---

## GitHub Webhook (Optional)

Integrate Slack notifications:

```
Settings → Webhooks → Add webhook
Payload URL: https://your-slack-webhook-url
Content type: application/json
Events: Push, Pull requests
```

---

**Last Updated:** May 13, 2026
