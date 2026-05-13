# GitHub Repository Configuration

## Branch Protection Rules

```
Protected branches:
- main
- develop
```

### Main Branch

✅ **Require pull request reviews before merging**
- Number of approvals: 1
- Dismiss stale pull request approvals: Yes
- Require review from code owners: No

✅ **Require status checks to pass before merging**
- Status checks:
  - ci/cd-workflow (GitHub Actions)
  - tests
  - code-standards
  - static-analysis

✅ **Require branches to be up to date before merging**
✅ **Require code owner review**: Optional
✅ **Restrict who can push to matching branches**: Admins only

### Develop Branch

✅ **Require pull request reviews before merging**
- Number of approvals: 1
- Dismiss stale pull request approvals: No
- Require review from code owners: No

✅ **Require status checks to pass before merging**
- Status checks: Same as main

✅ **Require branches to be up to date before merging**
✅ **Allow force pushes**: No
✅ **Allow deletions**: No (but can delete after merge)

---

## Repository Settings

### General

- Repository name: `lmspkbm`
- Description: "Enterprise Laravel Modular Architecture untuk PKBM THI Platform"
- Visibility: Private (or Public)
- Default branch: `develop`

### Access

- Admin role: 
  - Asep Supriatna (@asepsupriatna90)
- Maintainer role:
  - Senior developers
- Developer role:
  - Junior developers

### Features

- Wikis: Enabled
- Issues: Enabled
- Projects: Enabled
- Discussions: Disabled

---

## Labels

Create labels for issue organization:

```
Type:
  - bug (red)
  - enhancement (blue)
  - documentation (purple)
  - chore (gray)
  - question (light blue)

Module:
  - academic (yellow)
  - lms (green)
  - cbt (orange)
  - cms (pink)
  - core (red)
  - ui/ux (purple)

Priority:
  - critical (red)
  - high (orange)
  - medium (yellow)
  - low (green)

Status:
  - in-progress (blue)
  - blocked (red)
  - review (yellow)
  - ready (green)
```

---

## Milestones

```
Milestone: Phase 1 - Foundation
- Due: May 31, 2026
- Status: In Progress
- Issues: 15

Milestone: Phase 2 - Academic Management
- Due: June 30, 2026
- Status: Planned
- Issues: 12

Milestone: Phase 3 - LMS & Enrollment
- Due: July 31, 2026
- Status: Planned
- Issues: 18

Milestone: Phase 4 - CBT & Monitoring
- Due: August 31, 2026
- Status: Planned
- Issues: 14

Milestone: Phase 5 - Reporting & Advanced
- Due: September 30, 2026
- Status: Planned
- Issues: 10
```

---

## Webhooks & Integrations

### GitHub Actions
- Enabled: CI/CD pipeline in `.github/workflows/ci.yml`

### Slack Integration (Optional)
```
Incoming Webhook: https://hooks.slack.com/services/YOUR/WEBHOOK/URL

Events:
- Push to main/develop
- Pull request created/merged
- Deployment status
```

### Code Coverage (Optional)
```
Service: Codecov
Integration: codecov/codecov-action
```

---

## Team Setup

### Organization

Invite team members:
```
- @asepsupriatna90 (Owner)
- @senior-dev (Maintainer)
- @mid-dev (Developer)
- @junior-dev (Developer)
```

### Permissions

```
Owner:
- Full access
- Can change settings
- Can merge PR

Maintainer:
- Can approve PRs
- Can manage issues
- Can release

Developer:
- Can create branches
- Can create PRs
- Cannot merge to main
```

---

## Deployment Secrets

Configure in GitHub Settings → Secrets:

```
DEPLOY_HOST=production.server.com
DEPLOY_USER=deploy
DEPLOY_KEY=(SSH private key)
DEPLOY_PORT=22
PRODUCTION_URL=https://lms.pkbmthi.local

SLACK_WEBHOOK_URL=(for notifications)
DATABASE_BACKUP_LOCATION=(for backups)
```

---

## Code Owners

Create `.github/CODEOWNERS`:

```
# Academic Module
Modules/Academic/ @senior-dev

# LMS Module
Modules/LMS/ @mid-dev

# CBT Module
Modules/CBT/ @mid-dev

# Documentation
docs/ @senior-dev
README.md @senior-dev

# GitHub Configuration
.github/ @owner

# Database Migrations
database/ @senior-dev
```

---

## Security

- Enable branch protection (✓ done above)
- Require status checks (✓ done above)
- Enable secret scanning
- Enable dependabot alerts
- Enable code scanning (GitHub Advanced Security)

---

## GitHub Actions Secrets

Configure in Settings → Secrets and variables → Actions:

### Environment Variables
```
APP_ENV=production
APP_DEBUG=false
LOG_CHANNEL=stack
CACHE_DRIVER=redis
QUEUE_CONNECTION=redis
```

### Deployment Credentials
```
SSH_PRIVATE_KEY=(base64-encoded SSH key)
DATABASE_PASSWORD=(production DB password)
APP_KEY=(Laravel APP_KEY)
```

---

## Documentation Links

- [.gitignore](.gitignore)
- [.gitattributes](.gitattributes)
- [README.md](README.md)
- [Branching Strategy](docs/BRANCHING_STRATEGY.md)
- [Commit Convention](docs/COMMIT_CONVENTION.md)
- [Git Workflow](docs/GIT_WORKFLOW.md)
- [Deployment Strategy](docs/DEPLOYMENT_STRATEGY.md)
- [CI/CD Pipeline](.github/workflows/ci.yml)

---

## First-Time GitHub Setup

```bash
# 1. Create repository on GitHub.com
# - Name: lmspkbm
# - Owner: asepsupriatna90
# - Private: Yes
# - Initialize with: Nothing (we have existing repo)

# 2. Add remote
git remote add origin https://github.com/asepsupriatna90/lmspkbm.git

# 3. Rename branch
git branch -M main

# 4. Push initial commit
git push -u origin main
git push -u origin develop

# 5. Configure branch protection in GitHub Settings
# See rules above

# 6. Create teams and add collaborators
```

---

**Last Updated:** May 13, 2026
