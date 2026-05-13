# 🚀 GitHub Setup & Next Steps — PKBM THI

Panduan lengkap untuk setup repository di GitHub dan push ke production.

---

## ✅ Checklist Sebelum Push ke GitHub

### Local Repository (✅ SELESAI)

- [x] `.gitignore` configured (Laravel enterprise standard)
- [x] `.gitattributes` configured (line endings)
- [x] README.md created (profesional)
- [x] `.github/workflows/ci.yml` created (GitHub Actions)
- [x] Dokumentasi workflow created:
  - [x] BRANCHING_STRATEGY.md
  - [x] COMMIT_CONVENTION.md
  - [x] GIT_WORKFLOW.md
  - [x] DEPLOYMENT_STRATEGY.md
- [x] Daily workflow scripts created:
  - [x] `scripts/daily-workflow.bat` (Windows)
  - [x] `scripts/daily-workflow.sh` (Unix/Linux/macOS)
- [x] Initial git commit done
- [x] Clean working tree (no uncommitted changes)

### GitHub Repository (⏳ TODO)

- [ ] Create GitHub organization/account
- [ ] Create repository: `lmspkbm`
- [ ] Configure branch protection
- [ ] Setup deployment secrets
- [ ] Configure webhooks
- [ ] Add team members

---

## 📋 Step-by-Step GitHub Setup

### 1. Create GitHub Repository

**On GitHub.com:**

1. Click **+** → **New repository**
2. Fill in:
   - **Repository name**: `lmspkbm`
   - **Description**: "Enterprise Laravel Modular Architecture untuk PKBM THI Platform"
   - **Visibility**: Private (or Public)
   - **Initialize repository**: ❌ (no, we have existing code)
3. Click **Create repository**

**After creation, GitHub shows:**
```
…or push an existing repository from the command line

git remote add origin https://github.com/asepsupriatna90/lmspkbm.git
git branch -M main
git push -u origin main
```

### 2. Add Remote & Push Initial Commit

```bash
cd c:\laragon\www\lmspkbm

# Add GitHub as remote
git remote add origin https://github.com/asepsupriatna90/lmspkbm.git

# Verify remote
git remote -v

# Rename branch to main
git branch -M main

# Push to GitHub
git push -u origin main
```

**Expected output:**
```
Enumerating objects: 450, done.
Counting objects: 100% (450/450), done.
Delta compression using up to 8 threads
Compressing objects: 100% (350/350), done.
Writing objects: 100% (450/450), 2.50 MiB, done.
remote: Validating objects: 100%

To github.com:asepsupriatna90/lmspkbm.git
 * [new branch]      main -> main
Branch 'main' is tracking 'origin/main'.
```

### 3. Create Develop Branch

```bash
# Create develop branch from main
git checkout -b develop

# Push to GitHub
git push -u origin develop

# Verify both branches
git branch -a
```

**Expected output:**
```
* develop
  main
  remotes/origin/develop
  remotes/origin/main
```

### 4. Configure Branch Protection

**On GitHub.com → Settings → Branches:**

#### For `main` Branch

1. Click **Add rule**
2. Branch name pattern: `main`
3. Enable:
   - [x] Require a pull request before merging
     - Require approvals: 1
     - Dismiss stale PR approvals: Yes
   - [x] Require status checks to pass before merging
     - Status checks: Select all GitHub Actions
   - [x] Require branches to be up to date before merging
4. Click **Create**

#### For `develop` Branch

1. Click **Add rule**
2. Branch name pattern: `develop`
3. Enable:
   - [x] Require a pull request before merging
     - Require approvals: 1
   - [x] Require status checks to pass before merging
4. Click **Create**

### 5. Configure Deployment Secrets

**On GitHub.com → Settings → Secrets and variables → Actions:**

Add these secrets for GitHub Actions deployment:

```
DEPLOY_HOST=your-production-server.com
DEPLOY_USER=deploy
DEPLOY_KEY=(paste SSH private key content)
DEPLOY_PORT=22
PRODUCTION_URL=https://lms.pkbmthi.local
```

**How to create SSH key:**
```bash
# Generate key locally
ssh-keygen -t rsa -b 4096 -f ~/.ssh/id_rsa_deploy

# Get public key (copy to server)
cat ~/.ssh/id_rsa_deploy.pub

# Get private key (paste to GitHub secret)
cat ~/.ssh/id_rsa_deploy | base64
```

### 6. Add Team Members

**On GitHub.com → Settings → Collaborators:**

1. Click **Add people**
2. Search for username
3. Select role:
   - Admin: Full access
   - Maintain: Can merge PRs
   - Write: Can create branches
   - Triage: Can manage issues
   - Read: Can view only

---

## 🔧 Local Development Setup

### First-Time Developer Setup

```bash
# 1. Clone repository
git clone https://github.com/asepsupriatna90/lmspkbm.git
cd lmspkbm

# 2. Configure git
git config user.name "Your Name"
git config user.email "your.email@example.com"

# 3. Setup environment
cp .env.example .env
php artisan key:generate

# 4. Install dependencies
composer install
npm install

# 5. Database
php artisan migrate
php artisan db:seed

# 6. Build assets
npm run dev

# 7. Start server
php artisan serve
```

### Daily Development

```bash
# Start day
git checkout develop
git pull origin develop

# Create feature branch
git checkout -b feature/your-feature-name

# ... work ...

# Commit with convention
git commit -m "feat(module): clear description"

# Push to GitHub
git push origin feature/your-feature-name

# Create PR on GitHub
# After approval, merge via GitHub
```

---

## 📊 Git Workflow Commands Quick Reference

### Branch Operations

```bash
# List branches
git branch -a

# Create branch
git checkout -b feature/name

# Switch branch
git checkout develop

# Delete branch (local)
git branch -d feature/name

# Delete branch (remote)
git push origin --delete feature/name
```

### Status & History

```bash
# Current status
git status

# Recent commits
git log --oneline -10

# Commits per person
git log --author="Name" --oneline

# Changes not staged
git diff
```

### Commit & Push

```bash
# Stage all changes
git add .

# Stage specific file
git add path/to/file

# Commit
git commit -m "type(scope): message"

# Push
git push origin branch-name

# Push with tracking
git push -u origin branch-name
```

### Sync with Develop

```bash
# Get latest develop
git fetch origin develop

# Rebase on develop
git rebase origin/develop

# Or merge develop
git merge origin/develop
```

---

## 🔍 Verify Repository Is Clean

Before pushing to GitHub, ensure everything is production-ready:

```bash
# 1. Check for uncommitted changes
git status
# Should show: "nothing to commit, working tree clean"

# 2. Verify no sensitive data
git diff HEAD | grep -E "password|secret|api_key|AWS_"
# Should return nothing

# 3. Check .gitignore
cat .gitignore | grep -E "vendor|node_modules|\.env"
# Should show these are ignored

# 4. Verify vendor is not tracked
git ls-files | grep vendor
# Should return nothing (vendor is ignored)

# 5. Verify node_modules not tracked
git ls-files | grep node_modules
# Should return nothing

# 6. Test production build
npm run production
php artisan optimize
# Should complete without errors
```

---

## 🚀 Initial Push Checklist

### Before `git push origin main`

- [ ] All `.gitignore` rules correct
- [ ] No `.env` files in git history
- [ ] No `vendor/` directory in git
- [ ] No `node_modules/` in git
- [ ] `composer.lock` included (✓)
- [ ] `package-lock.json` included (✓)
- [ ] `README.md` complete
- [ ] Workflow documentation complete
- [ ] CI/CD workflow configured
- [ ] Initial commit is atomic

### After First Push

- [ ] Verify on GitHub.com
- [ ] Check Actions tab (workflows run)
- [ ] Verify branch protection works
- [ ] Test branch protection by attempting direct push:
  ```bash
  echo "test" >> test.txt
  git add test.txt
  git commit -m "test"
  git push origin main
  # Should fail with: "Repository push rejected"
  ```

---

## 🎯 First PR Test

### Create Test PR (to verify workflow)

```bash
# 1. Create test branch
git checkout -b feature/test-pr

# 2. Make small change
echo "# Test PR" >> docs/TEST.md

# 3. Commit
git add .
git commit -m "docs: test PR workflow"

# 4. Push
git push -u origin feature/test-pr

# 5. Create PR on GitHub
# - Title: "[TEST] Verify PR workflow"
# - Description: "This is a test PR to verify workflow"
# - Link to: No issue

# 6. Wait for CI/CD to pass
# 7. Self-approve & merge
# 8. Delete branch
# 9. Verify develop updated
```

---

## 📈 GitHub Actions CI/CD

### Monitor Workflow

**On GitHub.com → Actions:**
- View all workflow runs
- See test results
- View logs
- Trace build failures

### Workflow Triggers

```yaml
on:
  push:
    branches: [ develop, main ]
  pull_request:
    branches: [ develop, main ]
```

**Triggered when:**
- Push to `develop` or `main` → Runs tests
- PR to `develop` or `main` → Runs tests
- PR merge → Triggers auto-deployment (if main)

---

## 🔐 Security Best Practices

### Before Production Deployment

- [ ] Secrets configured (DEPLOY_* secrets)
- [ ] SSH key setup on production server
- [ ] Firewall allows only SSH from CI/CD IPs
- [ ] Database backups enabled
- [ ] Error logs not publicly accessible
- [ ] `.env.production` not in repository
- [ ] SSL/HTTPS enabled on production

### Ongoing Security

- [ ] Enable GitHub Advanced Security
- [ ] Monitor dependabot alerts
- [ ] Regular security audits
- [ ] Keep dependencies updated
- [ ] Review collaborator access monthly

---

## 📚 Documentation Links

After pushing to GitHub, documentation available at:

```
Repository: https://github.com/asepsupriatna90/lmspkbm

Documentation:
├── README.md                           (overview)
├── docs/BRANCHING_STRATEGY.md         (branch rules)
├── docs/COMMIT_CONVENTION.md          (commit standards)
├── docs/GIT_WORKFLOW.md               (daily workflow)
├── docs/DEPLOYMENT_STRATEGY.md        (deployment)
├── docs/project-analysis.md           (architecture audit)
└── docs/blueprint-checklist.md        (feature matrix)

Workflow:
├── .github/workflows/ci.yml           (GitHub Actions)
├── .github/GITHUB_SETUP.md            (repository config)
├── .gitignore                          (ignore rules)
└── .gitattributes                      (line endings)

Scripts:
├── scripts/daily-workflow.bat         (Windows)
└── scripts/daily-workflow.sh          (Unix/Linux)
```

---

## 🎓 Learning Resources

### Git & GitHub

- [Git Handbook](https://guides.github.com/introduction/git-handbook/)
- [GitHub Flow](https://guides.github.com/introduction/flow/)
- [Pro Git Book](https://git-scm.com/book/en/v2)

### GitHub Actions

- [GitHub Actions Documentation](https://docs.github.com/en/actions)
- [Actions Marketplace](https://github.com/marketplace?type=actions)

### Laravel Deployment

- [Laravel Forge](https://forge.laravel.com/)
- [Ploi.io](https://ploi.io/)
- [Envoyer](https://envoyer.io/)

---

## ❓ Troubleshooting

### "fatal: 'origin' does not appear to be a 'git' repository"

```bash
# Check remote configuration
git remote -v

# Should show:
# origin  https://github.com/asepsupriatna90/lmspkbm.git (fetch)
# origin  https://github.com/asepsupriatna90/lmspkbm.git (push)

# If missing, add:
git remote add origin https://github.com/asepsupriatna90/lmspkbm.git
```

### "Repository push rejected"

This is **expected** after branch protection is enabled. Means protection is working! ✅

```bash
# To merge, create PR instead:
git push -u origin feature/name
# Then create PR on GitHub
```

### "Permission denied (publickey)"

SSH key not configured. Either:

```bash
# Option 1: Use HTTPS with token
git clone https://github.com/asepsupriatna90/lmspkbm.git

# Option 2: Setup SSH key
ssh-keygen -t rsa -b 4096 -f ~/.ssh/id_rsa
cat ~/.ssh/id_rsa.pub  # Copy to GitHub Settings → SSH Keys
```

---

## 📞 Support & Questions

- 📖 Read documentation in `docs/` folder
- 🐛 Report issues on GitHub Issues
- 💬 Discuss in GitHub Discussions
- 📧 Email: dev@pkbmthi.local

---

**Last Updated:** May 13, 2026  
**Repository:** https://github.com/asepsupriatna90/lmspkbm
