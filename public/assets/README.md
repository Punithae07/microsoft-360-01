Move existing `assets/` into `public/assets/` for Laravel public access.

Recommended PowerShell commands (run in project root):

```powershell
# Create public/assets if not present (already created)
Move-Item -Path .\assets\* -Destination .\public\assets\ -Force -Verbose
Remove-Item -Path .\assets -Recurse -Force -ErrorAction SilentlyContinue
```

If you prefer to keep the `assets/` folder at repository root, ensure your web server points to the project root or adjust asset references accordingly.
