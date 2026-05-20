# GitHub Workflow

Purpose
- Standardize how releases and updates are created and published so System Update Engine can consume them.

Release process
1. Create a semver tag and publish a GitHub Release (attach `changelog.md` or release notes).
2. Sign releases if possible (GPG) and publish signature artifacts.
3. Include `version.json` at repo root with fields: `version`, `channel`, `released_at`, `commit`.

CI recommendations (optional)
- Build artifacts (zip) and attach to releases.
- Run static analysis and test suite on PRs, and require passing checks before merging to `main`/`stable`.

Version discovery
- System Update Engine will query GitHub Releases API and compare `version.json` or release tag.

Permissions
- Use a GitHub token with minimal read access for release checks; for automatic deployment use a deployment key scoped to repository.

Offline-first local preparation (required before remote binding)
1. Ensure local repository is clean enough for checkpointing (`git status`, inspect staged/unstaged scope).
2. Normalize ignore rules for Laravel and local generated artifacts before creating sync commits.
3. Remove local-only artifacts (audit exports, route index dumps, temporary reports) from workspace root.
4. Ensure local branch model exists: `main` as stable baseline, `develop` as integration branch, `feature/*` for scoped work.
5. Create local rollback checkpoint tags before major merges.
6. Do not add `origin` or push until offline validation and documentation sync are complete.
