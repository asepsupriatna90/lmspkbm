# 📝 Commit Convention — PKBM THI

Konvensi commit yang ketat memastikan history yang clean, mudah dibaca, dan otomatis-parseable.

---

## Format

```
<type>(<scope>): <subject>

<body>

<footer>
```

---

## Type

Harus salah satu:

| Type | Description | Example |
|------|-------------|---------|
| **feat** | New feature | `feat(academic): add tahun ajaran management` |
| **fix** | Bug fix | `fix(lms): correct quiz scoring calculation` |
| **refactor** | Code refactoring (no feature/fix) | `refactor(core): extract dashboard service` |
| **perf** | Performance improvement | `perf(db): add indexes on enrollment queries` |
| **test** | Test additions/changes | `test(academic): add tahun ajaran validation` |
| **docs** | Documentation only | `docs(readme): update installation steps` |
| **chore** | Build, CI, dependencies | `chore: upgrade Laravel to 8.83` |
| **style** | Formatting (no code change) | `style: fix PSR-12 violations` |
| **ci** | CI/CD configuration | `ci: add GitHub Actions workflow` |

---

## Scope

Module atau komponen yang di-affect:

```
academic       → Academic management (tahun ajaran, semester, kelas)
enrollment     → Student enrollment
lms            → Learning management system
cbt            → Computer-based testing
cms            → Content management
core           → Auth, dashboards, layouts
settings       → System configuration
media          → File management
db             → Database/migrations
api            → API endpoints
ui             → UI/Components/Views
```

**Rules:**
- ✅ Use lowercase
- ✅ Use singular form
- ✅ Be specific, not "misc" or "other"

---

## Subject

Deskripsi singkat:

- ✅ Imperative mood ("add" bukan "added" atau "adds")
- ✅ Lowercase first letter
- ✅ No period at end
- ✅ Max 50 characters
- ✅ In English

```
✅ feat(lms): add quiz auto-grading
❌ feat(lms): Added quiz auto-grading
❌ feat(lms): add quiz auto-grading.
❌ feat(lms): Quiz auto-grading feature added
```

---

## Body (Optional)

Penjelasan detail, pertanyaan "Why?" bukan "What?":

- Jelaskan motivasi perubahan
- Kontras dengan behavior sebelumnya
- Line wrap pada 72 characters
- Separate multiple paragraphs dengan blank line

```
The quiz auto-grading feature was required because manual grading
created bottleneck with 500+ submissions per week.

This implementation uses basic pattern matching for multiple choice
and manual review queue for essays. Performance tested with 1000
concurrent submissions.
```

---

## Footer (Optional)

Referensi issues dan breaking changes:

```
Closes #123
Closes #456

BREAKING CHANGE: quiz scoring formula changed from average to sum
```

**Breaking Changes** harus dimulai dengan "BREAKING CHANGE:"

---

## Examples

### Example 1: Simple Feature

```
feat(academic): add tahun ajaran activation/archiving

Allow admin to activate or archive academic years, preventing
accidental data deletion while maintaining historical records.
```

### Example 2: Bug Fix with Issue Reference

```
fix(lms): correct quiz progress calculation

Quiz progress was counting incomplete submissions as completed.
Now only counts submissions with score > 0.

Closes #234
```

### Example 3: Performance Improvement

```
perf(db): add composite index on classroom_subject queries

Dashboard load time reduced from 850ms to 120ms by adding
index on (kelas_id, subject_id, status) composite key.
```

### Example 4: Breaking Change

```
refactor(api): standardize API response format

Change from array responses to object wrapper:
{
  "success": true,
  "data": {...},
  "meta": {...}
}

Closes #567

BREAKING CHANGE: API response format changed. Old clients will break.
Update API documentation and mobile app accordingly.
```

### Example 5: Documentation

```
docs: add GitHub Actions CI/CD guide

Document CI/CD pipeline setup, branch protection rules,
and deployment strategy.
```

### Example 6: Chore

```
chore: update dependencies

- Laravel 8.82 → 8.83
- nwidart/laravel-modules 9.0 → 9.1
- Tailwind CSS 2.2.19 → 3.0.0

Tested with full test suite - all passing.
```

---

## Multi-Commit Feature

Ketika feature memerlukan multiple commits:

```
feat(lms): implement quiz auto-grading system

Commits:
1. feat(lms): add quiz_gradings table migration
2. feat(lms): add QuizGradingService class
3. feat(lms): add auto-grading logic to QuizController
4. test(lms): add auto-grading tests
5. docs: add quiz auto-grading documentation
```

---

## Automated Tooling

### husky + commitlint

Install git hooks untuk enforce convention:

```bash
npm install --save-dev husky commitlint @commitlint/config-conventional

npx husky install
npx husky add .husky/commit-msg 'npx --no -- commitlint --edit "$1"'
```

**commitlint.config.js:**
```javascript
module.exports = {
  extends: ['@commitlint/config-conventional'],
  rules: {
    'type-enum': [2, 'always', [
      'feat', 'fix', 'refactor', 'perf', 'test',
      'docs', 'chore', 'style', 'ci'
    ]],
    'subject-case': [2, 'never', ['start-case', 'pascal-case']],
    'subject-full-stop': [2, 'never', '.'],
    'subject-max-length': [2, 'always', 50]
  }
};
```

Sekarang commit yang tidak sesuai akan ditolak:

```bash
$ git commit -m "added new feature"
✖   subject must use imperative, present tense: "added new feature"
```

---

## Best Practices

### DO ✅

- ✅ Use imperative, present tense
- ✅ Reference issues with "Closes #123"
- ✅ Explain WHY, not WHAT
- ✅ Keep commits atomic (single concern)
- ✅ Sign commits with GPG key
- ✅ Squash during PR merge

### DON'T ❌

- ❌ Use past tense ("added", "fixed")
- ❌ Leave empty subject
- ❌ Commit mixed concerns (mix feature+refactor)
- ❌ Write vague descriptions
- ❌ Use "misc", "update", "fix bugs"
- ❌ Commit to main directly

---

## Validation Checklist

Sebelum `git commit`:

- [ ] Subject imperative mood?
- [ ] Type valid?
- [ ] Subject under 50 chars?
- [ ] Scope relevant?
- [ ] Body explains WHY?
- [ ] Issue reference if applicable?
- [ ] No trailing punctuation?

---

**Last Updated:** May 13, 2026
