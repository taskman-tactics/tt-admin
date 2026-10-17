---
paths:
  - '*'
---

# General

## PowerShell git commit messages
On Windows PowerShell, pass `git commit -m` as a plain quoted string (or a PowerShell here-string). Do not use bash HEREDOC (`$(cat <<'EOF'...)`) — it leaves a literal `EOF` in the message. Verify with `git log -1 --format="%B"`.

## Commit message text must not contain git commit
On Windows under Cursor, do not put the literal words `git commit` inside a `-m` message. Cursor's shell injects a Co-authored-by `--trailer` wherever it sees that phrase; mid-message injection makes PowerShell fail on `<`. Prefer wording like "commit messages" instead.

## Herd workspaces clone from base branch
Herd `workspaces create` clones from the site's base branch (usually `main`), even with `local: true`. Uncommitted or feature-branch work is not included. Before comparison workspaces that need auth/login (e.g. Admin + developer logins), put that work on the base branch first, or port it into each workspace after create.

## Herd workspace subagents use absolute clone paths
After Herd `workspaces create`, do not tell subagents to call `move_agent_to_cloned_root` — it fails ("Subagents cannot move their workspace root"). Pass each subagent the absolute clone path and require Shell/`working_directory` and file edits to use that path. Parent agent stays on the main repo root.
