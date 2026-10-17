---
paths:
  - '*'
---

# General

## PowerShell git commit messages
On Windows PowerShell, pass `git commit -m` as a plain quoted string (or a PowerShell here-string). Do not use bash HEREDOC (`$(cat <<'EOF'...)`) — it leaves a literal `EOF` in the message. Verify with `git log -1 --format="%B"`.

## Commit message text must not contain git commit
On Windows under Cursor, do not put the literal words `git commit` inside a `-m` message. Cursor's shell injects a Co-authored-by `--trailer` wherever it sees that phrase; mid-message injection makes PowerShell fail on `<`. Prefer wording like "commit messages" instead.
