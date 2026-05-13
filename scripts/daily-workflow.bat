@echo off
REM Daily Git Workflow Script for PKBM THI
REM This script automates common daily git operations

cls
echo.
echo ====================================================
echo   PKBM THI - Daily Git Workflow
echo ====================================================
echo.

:menu
echo Please select an option:
echo.
echo 1. [START DAY] Sync with develop branch
echo 2. [CREATE] New feature branch
echo 3. [STATUS] Check git status
echo 4. [COMMIT] Stage and commit changes
echo 5. [PUSH] Push changes to remote
echo 6. [END DAY] Clean up and summary
echo 7. [HELP] Show help and best practices
echo 8. Exit
echo.
set /p choice="Enter your choice (1-8): "

if "%choice%"=="1" goto start_day
if "%choice%"=="2" goto create_feature
if "%choice%"=="3" goto check_status
if "%choice%"=="4" goto commit
if "%choice%"=="5" goto push
if "%choice%"=="6" goto end_day
if "%choice%"=="7" goto help
if "%choice%"=="8" goto end
goto invalid

:start_day
echo.
echo [*] Switching to develop branch...
git checkout develop
echo [*] Pulling latest changes...
git pull origin develop
echo.
echo [+] Done! Develop branch is up-to-date.
echo.
pause
goto menu

:create_feature
echo.
set /p feature_name="Enter feature branch name (e.g., academic-semester-crud): "
echo [*] Creating branch: feature/%feature_name%...
git checkout -b feature/%feature_name%
echo [+] Feature branch created!
echo [*] Use this branch for your work.
echo.
pause
goto menu

:check_status
echo.
git status
echo.
pause
goto menu

:commit
echo.
echo [*] Current changes:
git status --short
echo.
set /p commit_type="Enter commit type (feat/fix/refactor/docs/chore): "
set /p commit_scope="Enter scope (academic/lms/cbt/core): "
set /p commit_msg="Enter commit message: "

echo.
echo [*] Staging all changes...
git add .

echo [*] Creating commit...
git commit -m "%commit_type%(%commit_scope%): %commit_msg%"

echo.
echo [+] Commit created successfully!
echo.
pause
goto menu

:push
echo.
echo [*] Current branch:
git rev-parse --abbrev-ref HEAD

set /p confirm="Are you sure you want to push? (y/n): "
if /i "%confirm%"=="y" (
    git push origin
    echo [+] Push completed!
) else (
    echo [!] Push cancelled.
)
echo.
pause
goto menu

:end_day
echo.
echo === END OF DAY SUMMARY ===
echo.
echo [*] Current branch:
git rev-parse --abbrev-ref HEAD

echo.
echo [*] Uncommitted changes:
git status --short

echo.
echo [*] Recent commits:
git log --oneline -5

echo.
echo [*] Verifying status is clean...
git status

echo.
echo Recommended next actions:
echo - Push any remaining changes
echo - Delete feature branch after PR merge
echo - Update task status
echo.
pause
goto menu

:help
cls
echo.
echo ====================================================
echo   HELP - Git Workflow Best Practices
echo ====================================================
echo.
echo DAILY WORKFLOW:
echo 1. Start day: Sync with develop (option 1)
echo 2. Create feature branch (option 2)
echo 3. Make changes in your code editor
echo 4. Commit changes frequently (option 4)
echo 5. Push to remote before leaving (option 5)
echo 6. Create PR on GitHub
echo 7. After PR merge, clean up (option 6)
echo.
echo COMMIT CONVENTION:
echo Format: type(scope): message
echo Examples:
echo   - feat(academic): add semester CRUD
echo   - fix(lms): correct progress calculation
echo   - refactor(core): extract dashboard service
echo   - docs: update README
echo   - chore: update dependencies
echo.
echo TYPES:
echo   - feat = New feature
echo   - fix = Bug fix
echo   - refactor = Code refactoring
echo   - perf = Performance improvement
echo   - test = Test additions
echo   - docs = Documentation
echo   - chore = Build/config/dependencies
echo.
echo SCOPES:
echo   - academic = Academic management
echo   - lms = Learning management
echo   - cbt = Computer-based testing
echo   - cms = Content management
echo   - core = Authentication/layouts
echo   - ui = UI/Components
echo.
echo BRANCH NAMING:
echo   - feature/module-description
echo   - bugfix/issue-description
echo   - hotfix/critical-issue
echo.
echo BEST PRACTICES:
echo [+] Always sync develop before starting work
echo [+] Create descriptive commit messages
echo [+] Commit frequently (not all at once)
echo [+] Push before end of day
echo [+] Delete merged branches to keep repo clean
echo [-] Never push directly to main/develop
echo [-] Never use generic messages like "update" or "fix bugs"
echo.
pause
goto menu

:invalid
echo.
echo [!] Invalid choice. Please enter 1-8.
echo.
pause
goto menu

:end
echo.
echo Goodbye!
exit /b 0
