# Repository Agent Instructions

## Release data before GitHub push

Before pushing code to GitHub for this repository:

1. Check the latest releases for `markvayson/CST` (GitHub releases API or releases page).
2. Update `tools/data/tools_data.json` to reflect the 4 latest releases.
3. Keep these fields accurate for the newest release:
   - `latest`
   - `date` (format like `Nov 28, 2026`)
   - `download_url` (latest release asset URL)
   - `versions` entries with `url` and `notes` for the 4 latest releases
4. Preserve the existing `description` unless the user asks to change it.

Note: `tools/data/tools_data.json` may be gitignored in this repo; still update it locally before pushing/deploying.