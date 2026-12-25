# QA & Anti-Slop Follow-Up Report 005 (2026-12-26)

**Approved Items Fixed:** `#1, #2, #3, #5, #6, #7, #9`
**Unapproved Items Untouched:** `#4, #8, #10`

## Summary of Fixes
1. **#1 (Unused jQuery CDN):** Removed `jquery-3.7.1.min.js` from `resources/views/layouts/app.blade.php`.
2. **#2 & #7 (Admin Portal Cleanup):** Removed `PIC: Nayla Assyifa • Epic 1`, `Basis Data Aktif SQLite`, `"Kelompok 5"`, verbose subtitle, and 4 dense stat cards in `resources/views/admin/submissions.blade.php`, replacing them with a compact 4-pill status strip (`Menunggu`, `Disetujui`, `Ditolak`, `+XP Cair`) and real `POST /logout`.
3. **#3 & #6 (Real Laravel Auth, Register, RBAC, & Unified Active User):**
   - Added `app/Http/Controllers/AuthController.php` (`GET/POST /login`, `GET/POST /register`, `POST /logout`) and `app/Http/Middleware/EnsureAdmin.php`.
   - Protected internal routes with `auth` and `/admin/*` with `['auth', EnsureAdmin::class]` (`403 Forbidden` for non-admin).
   - Replaced client-side mock login in `resources/views/auth/login.blade.php` (empty inputs with placeholders + optional demo fill buttons) and added `resources/views/auth/register.blade.php`.
   - Unified `auth()->user()` across `layouts/app.blade.php`, `DashboardController`, `LeaderboardController`, `SubmissionController`, `TeamController`, and `PortfolioController`.
4. **#5 (44px Touch Targets):** Raised tab switches, filter pills, `Terima`/`Tolak` buttons, and Portfolio social buttons to `min-h-[44px]` / `w-11 h-11` in `resources/views/teams/index.blade.php` and `resources/views/portfolio/index.blade.php`.
5. **#9 (Copy Hygiene):** Cleaned residual `"Kelompok 5"` labels in `layouts/app.blade.php`, `missions/register.blade.php`, and `auth/login.blade.php`.
