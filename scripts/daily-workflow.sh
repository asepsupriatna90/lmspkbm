#!/bin/bash
# Daily Git Workflow Script for PKBM THI (Unix/Linux/macOS)
# This script automates common daily git operations

clear

echo ""
echo "===================================================="
echo "  PKBM THI - Daily Git Workflow"
echo "===================================================="
echo ""

show_menu() {
    echo "Please select an option:"
    echo ""
    echo "1. [START DAY] Sync with develop branch"
    echo "2. [CREATE] New feature branch"
    echo "3. [STATUS] Check git status"
    echo "4. [COMMIT] Stage and commit changes"
    echo "5. [PUSH] Push changes to remote"
    echo "6. [END DAY] Clean up and summary"
    echo "7. [HELP] Show help and best practices"
    echo "8. Exit"
    echo ""
    read -p "Enter your choice (1-8): " choice
}

start_day() {
    echo ""
    echo "[*] Switching to develop branch..."
    git checkout develop
    echo "[*] Pulling latest changes..."
    git pull origin develop
    echo ""
    echo "[+] Done! Develop branch is up-to-date."
    echo ""
    read -p "Press enter to continue..."
}

create_feature() {
    echo ""
    read -p "Enter feature branch name (e.g., academic-semester-crud): " feature_name
    echo "[*] Creating branch: feature/$feature_name..."
    git checkout -b feature/$feature_name
    echo "[+] Feature branch created!"
    echo "[*] Use this branch for your work."
    echo ""
    read -p "Press enter to continue..."
}

check_status() {
    echo ""
    git status
    echo ""
    read -p "Press enter to continue..."
}

commit() {
    echo ""
    echo "[*] Current changes:"
    git status --short
    echo ""
    read -p "Enter commit type (feat/fix/refactor/docs/chore): " commit_type
    read -p "Enter scope (academic/lms/cbt/core): " commit_scope
    read -p "Enter commit message: " commit_msg

    echo ""
    echo "[*] Staging all changes..."
    git add .

    echo "[*] Creating commit..."
    git commit -m "$commit_type($commit_scope): $commit_msg"

    echo ""
    echo "[+] Commit created successfully!"
    echo ""
    read -p "Press enter to continue..."
}

push() {
    echo ""
    echo "[*] Current branch:"
    git rev-parse --abbrev-ref HEAD

    read -p "Are you sure you want to push? (y/n): " confirm
    if [[ "$confirm" == "y" || "$confirm" == "Y" ]]; then
        git push origin
        echo "[+] Push completed!"
    else
        echo "[!] Push cancelled."
    fi
    echo ""
    read -p "Press enter to continue..."
}

end_day() {
    echo ""
    echo "=== END OF DAY SUMMARY ==="
    echo ""
    echo "[*] Current branch:"
    git rev-parse --abbrev-ref HEAD

    echo ""
    echo "[*] Uncommitted changes:"
    git status --short

    echo ""
    echo "[*] Recent commits:"
    git log --oneline -5

    echo ""
    echo "[*] Verifying status is clean..."
    git status

    echo ""
    echo "Recommended next actions:"
    echo "- Push any remaining changes"
    echo "- Delete feature branch after PR merge"
    echo "- Update task status"
    echo ""
    read -p "Press enter to continue..."
}

show_help() {
    clear
    echo ""
    echo "===================================================="
    echo "  HELP - Git Workflow Best Practices"
    echo "===================================================="
    echo ""
    echo "DAILY WORKFLOW:"
    echo "1. Start day: Sync with develop (option 1)"
    echo "2. Create feature branch (option 2)"
    echo "3. Make changes in your code editor"
    echo "4. Commit changes frequently (option 4)"
    echo "5. Push to remote before leaving (option 5)"
    echo "6. Create PR on GitHub"
    echo "7. After PR merge, clean up (option 6)"
    echo ""
    echo "COMMIT CONVENTION:"
    echo "Format: type(scope): message"
    echo "Examples:"
    echo "  - feat(academic): add semester CRUD"
    echo "  - fix(lms): correct progress calculation"
    echo "  - refactor(core): extract dashboard service"
    echo "  - docs: update README"
    echo "  - chore: update dependencies"
    echo ""
    echo "TYPES:"
    echo "  - feat = New feature"
    echo "  - fix = Bug fix"
    echo "  - refactor = Code refactoring"
    echo "  - perf = Performance improvement"
    echo "  - test = Test additions"
    echo "  - docs = Documentation"
    echo "  - chore = Build/config/dependencies"
    echo ""
    echo "SCOPES:"
    echo "  - academic = Academic management"
    echo "  - lms = Learning management"
    echo "  - cbt = Computer-based testing"
    echo "  - cms = Content management"
    echo "  - core = Authentication/layouts"
    echo "  - ui = UI/Components"
    echo ""
    echo "BRANCH NAMING:"
    echo "  - feature/module-description"
    echo "  - bugfix/issue-description"
    echo "  - hotfix/critical-issue"
    echo ""
    echo "BEST PRACTICES:"
    echo "[+] Always sync develop before starting work"
    echo "[+] Create descriptive commit messages"
    echo "[+] Commit frequently (not all at once)"
    echo "[+] Push before end of day"
    echo "[+] Delete merged branches to keep repo clean"
    echo "[-] Never push directly to main/develop"
    echo "[-] Never use generic messages like \"update\" or \"fix bugs\""
    echo ""
    read -p "Press enter to continue..."
}

# Main loop
while true; do
    show_menu
    
    case $choice in
        1) start_day ;;
        2) create_feature ;;
        3) check_status ;;
        4) commit ;;
        5) push ;;
        6) end_day ;;
        7) show_help ;;
        8) 
            echo ""
            echo "Goodbye!"
            exit 0
            ;;
        *)
            echo ""
            echo "[!] Invalid choice. Please enter 1-8."
            echo ""
            read -p "Press enter to continue..."
            ;;
    esac
    
    clear
    echo ""
    echo "===================================================="
    echo "  PKBM THI - Daily Git Workflow"
    echo "===================================================="
    echo ""
done
