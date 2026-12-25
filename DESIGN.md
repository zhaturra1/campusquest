# CampusQuest Design Direction (`DESIGN.md`)

**Project:** CampusQuest: Gamifikasi Pengembangan Diri Mahasiswa (Kelompok 5 - S1 Teknologi Informasi, Telkom University)  
**Visual Origin:** Google Stitch ("Clean & Soft Academic Gamification UI")  

---

## 1. Purpose-Gate Decisions (`R-01`, `R-04`, `R-09`, `R-10`, `R-11`)

Per `antislop-ui`, every visual pattern inherited from the Google Stitch design system is governed by an explicit hierarchy and functional purpose:

- **Color & Primary Hierarchy (`R-01`, `R-29` - Unified Navy, Bright Blue & Lime System)**:
  - **Warm Canvas (`#FBFBFA`) & Periwinkle Surfaces (`#EDF0FD`, `#EEF5FF`, border `#C2CDFF`)**: Replaces grey backgrounds and purple drop-shadows across both public and signed-in views with crisp flat surfaces.
  - **Core Navy (`#000B7F`, 16.9:1) & Royal Blue (`#0047BB`, 8.18:1 with white)**: Governs headings, active sidebar states (`primary-container`), and primary progression bars (`from-[#000B7F] to-[#0057D9]`).
  - **Deliberate Accent Lime (`#CBF36A` with `#143D2D` forest ink, 7.46:1)** & **Bright Cyan (`#0096FF` with `#091128` ink, 6.12:1)**: Reserved for live XP status pills, unlocked badge highlights, active rank markers, and primary conversion CTAs.
  - **Semantic Status Tokens (WCAG AA Verified)**:
    - `badge-emerald` (`#047857`, 5.48:1 with white): Approved / Verified status (`Disetujui`).
    - `badge-gold` (`#854D0E` / `#92400E`, 6.77:1 on `#FEF9E7`): High-value achievements and rank #1 podium indicators.
    - `badge-sky` (`#0369A1`, 5.36:1 on `#EBF5FB`): Academic & organizational category tags.
    - `error` (`#BA1A1A` / `#93000A` on `#FFDAD6`): Revision required or rejected status (`Ditolak`).

- **Iconography (`R-04`)**:
  - **XP & Gamification Indicators**: Semantic academic and achievement icons (`military_tech`, `workspace_premium`, `school`, `verified`, `task_alt`, `emoji_events`) are used for badges, levels, and academic verification; `bolt` is restricted to inline numeric `+XP` reward pills where it serves as the unit symbol for Experience Points.

- **Context Badges Above Page Headings (`R-09`)**:
  - Top-of-page context pills above `<h1>` are used strictly to communicate **module ownership (PIC & Epic number)** or **active institutional context** (e.g., faculty/NIM or database sync status) rather than repeating the `<h1>` text.

- **Backdrop Blur Cap (`R-10`)**:
  - `backdrop-blur` is capped at **at most 1 elevated navigation layer per view** (the sticky/floating top header bar over scrolling content). Modal backdrops use solid translucent scrims (`bg-black/40` or `bg-slate-900/50`) without stacking multiple blur layers.

- **Shape & Border Radius Hierarchy (`R-11`)**:
  - **Containers & Cards**: `rounded-[20px]` to `rounded-[24px]` (`1.25rem`–`1.5rem`) for soft academic card grouping.
  - **Form Inputs, Selects & Textareas**: `rounded-xl` (`0.75rem`) or `rounded-2xl` (`1rem`) to clearly distinguish editable fields from buttons.
  - **Buttons, Navigation Links & Status Tags**: `rounded-full` (`9999px`) to preserve the signature Google Stitch pill-button affordance.

---

## 2. Typography & Layout (`R-31`)

- **Font Family**: `Inter` (`400` body, `500` medium, `600` semibold labels/subheadings, `700`–`800` display headings) for high legibility across dense academic tables, NIM identifiers, and XP counters.
- **Layout Grid**:
  - **Desktop (`lg` and above)**: Left floating sidebar (`280px` student portal / `288px` admin verifier) + `12-column` responsive content grid (`8 cols` primary workspace + `4 cols` summary/inspector).
  - **Mobile (`< 1024px`)**: Single-column vertical flow with off-canvas drawer navigation (`min-w-[44px] min-h-[44px]` touch targets) and zero horizontal overflow.

---

## 3. Public Landing Page & SSO Portal Direction (`/` & `/login`)

Inspired by the editorial clarity of `youthmentalhealth.global` (`R-30` adapted to CampusQuest's academic domain without copying external assets):

- **Warm Canvas & Flat Editorial Blocks (`R-01`, `R-12`, `R-29`)**:
  - **Warm Canvas (`#FBFBFA`)**: Replaces cold grey backgrounds and floating drop-shadow cards on public pages with generous whitespace and crisp `1px` periwinkle borders (`#C2CDFF`).
  - **Core Navy Ink (`#000B7F`, 16.9:1 on `#FBFBFA`) & Cyan-Blue (`#0096FF` with `#0B132B` ink, 6.12:1; `#0047BB` section surface with `#FFFFFF`, 8.18:1)**: Establishes clear typographic authority and primary interactive emphasis.
  - **Deliberate Accent Lime (`#CBF36A` with `#1D4B3A` forest ink, 7.46:1)** & **Soft Lilac (`#D6DDFB` / `#EDF0FD` with `#000B7F` ink, 12.1:1)**: Used strictly on data-bento blocks to separate verified campus metrics from narrative sections.
- **Typography (`R-06`)**:
  - **`Plus Jakarta Sans`** (`500` medium display headings at `40px-56px`, `600` section headings) paired with **`Inter`** (`400-600` UI & data labels) so large headlines feel open, modern, and welcoming rather than heavy.
- **Identity Motifs (`Part 3`)**:
  - Asymmetric floating pill navbar (`rounded-tl-[4px] rounded-tr-[32px] rounded-br-[32px] rounded-bl-[32px]`), inline SVG badge chips inside the `<h1>` headline connected by a subtle dotted path, and notched bottom-left white action tabs on featured quest cards.

---

## 4. Liveliness Dials (`R-37`)

```text
Dial: ENERGY 2 / RHYTHM 3 / MOTION 2
```
- **ENERGY 2 (Balanced)**: Warm, confident academic clarity with high-contrast flat color blocks and zero arcade clutter.
- **RHYTHM 3 (Varied)**: Public landing page alternates airy centered hero typography, a 2-column flat stat bento, a deep-blue notched-card showcase, and an asymmetric sticky 6-module index.
- **MOTION 2 (Smooth Transitions)**: Subtle hover elevation, button accent slide, and drawer transitions that stop cleanly under `prefers-reduced-motion: reduce`.
