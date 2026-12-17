# 🎤 Moodle Quiz Report Plugin: Oral & Practical Exam Evaluator (`quiz_oralexam`)

[![Moodle Plugin CI](https://github.com/engfeda-ui/quiz_oralexam/actions/workflows/ci.yml/badge.svg?branch=master)](https://github.com/engfeda-ui/quiz_oralexam/actions/workflows/ci.yml)
[![Moodle Compatibility](https://img.shields.io/badge/Moodle-4.0%20to%205.2%2B-orange.svg?style=flat-square)](https://moodle.org)
[![PHP Version](https://img.shields.io/badge/PHP-8.1%20%7C%208.2%20%7C%208.3-blue.svg?style=flat-square)](https://php.net)
[![Database](https://img.shields.io/badge/Database-PostgreSQL%20%7C%20MySQL%20%7C%20MariaDB-purple.svg?style=flat-square)](https://docs.moodle.org)
[![License](https://img.shields.io/badge/License-GPL%20v3-green.svg?style=flat-square)](http://www.gnu.org/copyleft/gpl.html)
[![Version](https://img.shields.io/badge/Version-v1.7.1-blue.svg?style=flat-square)](https://github.com/engfeda-ui/moodle-quiz_oralexam)

A specialized Moodle Quiz Report sub-plugin designed for **in-person Oral and Practical Examinations (OSCE, Oral Defenses, and Technical Workshop assessments)**. It allows examiners and instructors to directly assess and grade students question-by-question live on behalf of the student without requiring student self-submission, while linking each question directly to its competency from `qbank_comp_ext`.

---

## ✨ Features

- **🎯 Examiner Live Scoring Station:** Evaluate candidates in real-time question-by-question during oral exams, lab demonstrations, or OSCE assessments.
- **🏷️ Prominent Header Competency Badges:** Live competency pill integrated directly into each question card header with dedicated color themes, icons, and localized Arabic/English competency names (Operation, Troubleshooting, Testing & Inspection, Safety).
- **💓 Concurrent-Session Alerts (Exam Pulse, new in v1.7.0):** Declared feature. The quiz attempt page sends a small heartbeat every 15 seconds; a session is live if its last pulse is within 90 seconds. If the same attempt is alive from two different IP addresses at once, trainers see an alert on the concurrent-session alerts page (`/mod/quiz/report/oralexam/pulsealerts.php?id=<cmid>`). Alert only — it never blocks, stops, or ejects a student, and a network switch is not flagged. Per-quiz switch in Quiz settings under "Concurrent-session alerts", **enabled by default**; site-wide settings (master switch, interval, live window, retention) under Site administration. Recorded data stays on the Moodle server: user, quiz, attempt, IP address, session fingerprint, first/last pulse times; deleted after 30 days by default via a scheduled task. **Optional declared Edafi forwarding (new in v1.7.1, disabled by default):** if a site admin sets the Edafi pulse-alert URL (e.g. `https://edafi.date/api/pulse-alerts`) and token in the plugin settings, one JSON POST is sent to that endpoint with an `Authorization: Bearer <token>` header when concurrent sessions are detected — at most once per attempt every 5 minutes, however often the heartbeat fires. The payload contains only `{student, email, quiz, attemptid, sessions, ips, time, source: "moodle-oralexam-pulse"}` (student name, email, quiz name, attempt id, live session count, live IP addresses, time). Leave the URL or token empty to keep forwarding completely off; the token is stored only in the plugin settings, never in code. Alert only — forwarding never blocks, stops, or ejects a student, and a delivery failure never interrupts the exam.
- **🎛️ Dynamic Multi-Model Auto-Discovery & Filtering:** Automatically discovers exam models (Model A, B, C, D, E, etc.) directly from question bank tags or markup without manual configuration. Exams with 3 models show 3 buttons; exams with 4 or 5 models dynamically show 4 or 5 buttons; exams without models cleanly hide the filter bar completely.
- **🎙️ Live In-Browser Voice Recording:** Record student verbal responses live question-by-question using lightweight, crystal-clear Opus audio compression with instant preview and Moodle File API secure storage.
- **🔄 Multi-Attempt Navigation & Retakes:** Seamless attempt switcher tabs to browse and review past attempts, hear their audio answers, or start a dedicated new attempt (Retake).
- **⚡ One-Click Quick Scores:** Instant scoring buttons for `0% (Zero)`, `50% (Half)`, and `100% (Full)` alongside fine-tuned decimal inputs for maximum grading efficiency.
- **📊 Real-Time Gradebook Synchronization:** Automatically records question attempts, step data, and sum of grades directly into core Moodle gradebook tables ({quiz_attempts}, {quiz_grades}) upon submission.
- **🧭 Dynamic Candidate Roster:**
  - Responsive sidebar list with live candidate search by student name or academic ID number.
  - Cohort and group filtering seamlessly integrated with Moodle course groups.
  - Instant visual status indicators: compact circular pending status (🕒) and evaluated score pill (e.g. `30 pts`).
- **🎯 Competency Tagging & Mapping:** Pulls competency tags directly from questions mapped via `qbank_comp_ext`, providing examiners with clear mastery rubrics.
- **🛡️ Enterprise-Ready Integrations:**
  - **Security Companion:** Seamlessly pairs with [`quizaccess_oralexam`](https://github.com/engfeda-ui/quizaccess_oralexam) to prevent students from attempting oral exams independently.
  - **GDPR Privacy Compliance:** Implements Moodle's Privacy Subsystem (`null_provider`) adhering to GDPR regulations.
  - **Localization Support:** Full bilingual English and Arabic (`ar`) language packs included.
  - **CI/CD Ready:** Automated GitHub Actions workflows using `moodle-plugin-ci`.

---

## 📋 Requirements

| Dependency | Required Version / Compatibility |
| :--- | :--- |
| **Moodle Framework** | Moodle 4.0 to 5.2+ (Tested against Moodle 4.5/5.0+ stable branches) |
| **PHP Runtime** | PHP 8.1, PHP 8.2, PHP 8.3 |
| **Database System** | PostgreSQL 13+, MySQL 8.0+, or MariaDB 10.5+ |
| **Recommended Sub-Plugin** | [`quizaccess_oralexam`](https://github.com/engfeda-ui/quizaccess_oralexam) (to restrict student self-attempts) |

---

## 🚀 Installation

1. **Download & Extract:** Download the repository source.
2. **Directory Placement:** Copy the `oralexam` folder into your Moodle quiz reports directory:
   ```bash
   moodle/mod/quiz/report/oralexam
   ```
3. **Database Upgrade:** Run Moodle CLI upgrade or navigate to Site Administration -> Notifications:
   ```bash
   php admin/cli/upgrade.php
   ```

---

## 🔒 Security & Access Control

- **`quiz/oralexam:view`**: Allows examiners to view oral evaluations and candidate rosters.
- **`quiz/oralexam:evaluate`**: Allows authorized examiners to record marks and finalize oral exam evaluations.
- **`quizaccess_oralexam` integration**: Automatically prevents students from attempting or self-submitting answers during oral examinations.

---

## 🛠️ Usage & Workflow

1. Create a standard **Quiz** and add your oral questions (or pull questions with competency tags from the question bank).
2. Under **Quiz Settings > Extra restrictions on attempts**, set **Oral / Practical Examination Mode** to **Yes**.
3. When the oral examination session starts:
   - The instructor opens the Quiz and selects **Results > Oral Evaluation** from the secondary navigation tab.
   - Select a student from the sidebar candidate list.
   - Grade each question live as the student responds verbally or performs the task.
   - (Optional) Record the student's verbal answer using the **Record Voice Answer** button.
   - Enter optional examiner notes/feedback for each question.
   - Click **Save & Finalize Assessment** — the grade and voice recordings are immediately committed to Moodle.

---

## 📋 Changelog

### v1.7.1 (2026121701) - 2026-12-17
- **Optional Declared Edafi Pulse-Alert Forwarding (disabled by default):**
  - New site settings `edafiurl` and `edafitoken` (password field) under Site administration > Plugins > Quiz reports > Oral exam. Both default to empty, which disables forwarding completely; the token lives only in the plugin settings, never in code.
  - When the same attempt is live from two different IP addresses at once, one JSON POST is sent to the configured URL (e.g. `https://edafi.date/api/pulse-alerts`) with `Authorization: Bearer <token>` and body `{student, email, quiz, attemptid, sessions, ips, time, source: "moodle-oralexam-pulse"}` — no other data.
  - Throttled to at most one alert per attempt every 5 minutes (new `quiz_oralexam_pulsealert` table, pruned by the existing cleanup task), so heartbeats never flood Edafi. Redirects are not followed, so the token is never forwarded to another host.
  - Alert only: forwarding never blocks, stops, or ejects a student, and a delivery failure never interrupts the exam or the heartbeat.
  - Declared in the privacy provider (external location link) and in the per-quiz pulse help text (English and Arabic).

### v1.7.0 (2026121700) - 2026-12-17
- **Concurrent-Session Alerts (Exam Pulse):** Declared heartbeat (every 15 seconds, live window 90 seconds) on the quiz attempt page; the same attempt alive from two different IP addresses at once is flagged for trainers on the concurrent-session alerts page. Alert only — never blocks or ejects a student. Per-quiz switch (enabled by default) plus site-wide settings; pulse data deleted after 30 days by default via a scheduled task.

### v1.6.0 (2026102900) - 2026-10-29
- **Dynamic Exam Models Auto-Discovery & Universal Filtering Engine:**
  - **Server-Side Auto-Detection (
eport.php)**: Implemented extract_question_models() to automatically discover and sort model variants (Model A, B, C, D, E, etc.) across question cards from HTML classes (oral-model-*), data attributes (data-model), or textual designations (Model (X), :Model (X), نموذج (X)).
  - **Dynamic Template Rendering (evaluation_sheet.mustache)**: Converted static hardcoded buttons into dynamic mustache loops ({{#hasmodels}} ... {{#modellist}}). The model filter bar only displays when models actually exist in the exam, perfectly sizing to the exact number of models (e.g. 3 models for standard exams, 4 models for PSP-D, 5 models for PSP-T), and automatically hides on non-model exams.
  - **Dynamic Card Tagging**: Added data-card-models attributes to question cards for instant zero-latency client-side filtering.
  - **Universal JavaScript Filter Engine (evaluator.js & evaluator.min.js)**: Updated ilterOralModel() to support any model code dynamically without hardcoding. Seamlessly filters both embedded sub-model blocks and dedicated per-model question cards, while properly synchronizing candidate general feedback note tags ([Model D], etc.).
  - **Enhanced Color Palette (styles.css)**: Added dedicated theme colors for Model D (purple), Model E (teal), Model F (rose) alongside RTL support for extended model variants.

### v1.5.8 (2026100900) — 2026-10-09
- **Security & Privacy Hardening (Audit Fixes):**
  - **Real Privacy Provider:** Replaced false `null_provider` with a full provider declaring the `audio_recordings` file area, plus export and deletion for GDPR compliance.
  - **IDOR Fixed:** Candidate fallback and grade POST now require course enrollment and active-group membership.
  - **Defence in Depth:** `submit_evaluation()` now enforces `quiz/oralexam:evaluate` internally.
  - **Upload Hardening:** Strict base64 decoding, site/course size caps, and audio MIME sniffing (webm/mp4/ogg only).
  - **pluginfile Tightened:** Attempt-to-quiz binding, `slot_N` filename whitelist, and examiner-only audio access.
- **Performance:** Batched question/competency/audio preloads in `get_quiz_questions()` (was ~120 queries per candidate view).

### v1.5.7 (2026-09-28)
- **Live Readiness Indicator, Auto-Save Draft Recovery & Real-Time UX Hardening:**
  - **Sticky Footer Live Readiness Indicator (`#readinessPill`)**: Real-time status pill positioned next to the live total score. While grading, it shows a subtle amber badge with the count of remaining unrated questions (`Remaining: 3` / `المتبقي: 3 أسئلة`). As soon as the final question receives a score, it smoothly shifts to glowing emerald green (`Ready to Finalize ✓` / `جاهز للاعتماد النهائي ✓`).
  - **Zero-Loss Auto-Save Draft Recovery**: Automatically captures entered marks, slot feedback, and general notes in `sessionStorage` in real-time. If the page is accidentally refreshed or navigated away from, in-progress evaluations are instantly recovered on re-entry.
  - **Animated Submission Spinner Feedback**: Replaces static text with an animated FontAwesome spinner (`<i class="fa fa-circle-o-notch fa-spin mr-2"></i>`) and disabled state during submission, preventing double-click submissions while large audio buffers are being processed.
  - **Clean Draft Invalidation**: Automatically clears stored session drafts upon confirmed submission to ensure subsequent evaluations start fresh.
  - **Compiled AMD Production Bundle**: Recompiled `amd/build/evaluator.min.js` incorporating live readiness and draft recovery logic.

### v1.5.6 (2026-09-28)
- **Strict All-Questions-Rated Validation & Dynamic In-Page Error Alerts:**
  - **Strict Mandatory Grading Enforcement**: Implemented a mandatory pre-submission guard in `amd/src/evaluator.js` that blocks saving if any question in the current model deck is missing a grade.
  - **Visual Missing-Mark Highlights**: Questions without marks are instantly highlighted with a glowing red border (`.qcard-missing-mark`). As soon as an examiner enters a mark or clicks a quick score (`0%`, `50%`, `100%`), the red highlight automatically clears.
  - **In-Page Alert Banner & Auto-Scroll**: Displays a prominent localized alert banner (`#unratedQuestionsAlert`) above the evaluation footer indicating the exact number of missing questions, and smoothly scrolls to and focuses the first unrated question card.
  - **Compiled AMD Production Bundle**: Recompiled `amd/build/evaluator.min.js` with the updated validation engine.

### v1.5.5 (2026-09-28)
- **Eliminate Dialog Suppression Block, Form Multipart Encoding & Direct Submission Reliability:**
  - **Eliminated `window.confirm` Blocker**: Removed `window.confirm()` from the submission flow in `amd/src/evaluator.js`. In modern Chromium/Edge browsers where dialogs are suppressed or muted, `window.confirm()` silently returns `false`, causing `e.preventDefault()` to cancel the submit action entirely. The Save & Finalize button now executes immediate submission without dialog dependence.
  - **Direct Submit Event & Click Delegation**: Attached direct click handler on `submitOralExamBtn` (`data-action="submit-eval"`) alongside form `submit` event with an `isSubmitting` guard to guarantee immediate, duplicate-safe execution.
  - **Multipart Form Encoding (`multipart/form-data`)**: Added `enctype="multipart/form-data"` to `oralExamForm` in `templates/evaluation_sheet.mustache` to ensure high-performance binary transport and avoid `+` to space URL-encoding corruption in base64 audio payloads.
  - **Base64 Audio Server Decoding Safeguard (`evaluator.php`)**: Added `str_replace(' ', '+', $rawb64)` before `base64_decode` in `evaluator::submit_evaluation()` for rock-solid audio decoding resilience.
  - **Compiled AMD Production Bundle**: Recompiled `amd/build/evaluator.min.js` with the updated non-blocking submission workflow.

### v1.5.4 (2026-09-28)
- **Synchronous Assessment Submission, Audio Save Guarantee & AMD Migration Hardening:**
  - **Fixed Unresponsive Save & Finalize Assessment Button**: Resolved the submit button freeze caused by calling `window.confirm()` inside an asynchronous Promise (`Str.get_strings`), which modern browser security policies block as an unprompted modal dialog. Moved confirmation messages directly into template data attributes on the evaluation form (`data-confirm-finish`, `data-unrated-warning`, `data-submitting`), enabling immediate synchronous confirmation inside the trusted user click gesture.
  - **Guaranteed Audio Recording Persistence (`stopAllRecordingsAndWait`)**: Resolved the issue where audio recordings were lost upon page refresh. Implemented an asynchronous encoding pipeline (`activeEncodings`) that halts active recordings and awaits base64 `FileReader` completion before submitting the form via `HTMLFormElement.prototype.submit.call(form)`.
  - **Fixed Attempt Navigation Tab Labeling (`report.php`)**: Corrected attempt tabs rendering as `Question #1 (33 pts)` instead of `Attempt #1 (33 pts)` by changing string lookup from `questionno` to `'#' . $fatt->attempt`.
  - **Mutual Exclusive Recording Guard**: Automatically terminates any ongoing audio recording when starting a new recording on another question to prevent hardware conflict and audio buffer leakage.
  - **Enhanced Live Total Stepper Event Binding**: Added event listener for `change` in addition to `input` on `.mark-input` to immediately update live total calculations when using spinner arrows or pasting marks.

### v1.5.3 (2026-09-28)
- **AMD Module Production Build & Exam Model Filter Restoration:**
  - **Compiled AMD Production Bundle (`amd/build/evaluator.min.js`)**: Generated and packaged the minified AMD production bundle and source map (`evaluator.min.js`, `evaluator.min.js.map`). In production Moodle environments, missing build artifacts cause 404 handler aborts that prevented the `quiz_oralexam/evaluator` module and its DOM event delegation from initializing.
  - **Restored Exam Model Filter Switcher**: Resolved the issue where clicking Model filter buttons (`Model (A)`, `Model (B)`, `Model (C)`, `All Models`) did not isolate questions. Verified that selecting any model variant instantly filters question decks in real time.
  - **Hardened Model Filter CSS & Selectors**: Enhanced `.oralexam-questions-deck.filter-model-*` CSS rules to seamlessly support uppercase model class variations (`.oral-model-A`, `.oral-model-B`, `.oral-model-C`) and custom `[data-model]` attributes.
  - **Normalized Model Filter Value Sanitization**: Normalized model attribute parsing in `amd/src/evaluator.js` with `.toLowerCase()` to ensure uniform matching across different question bank formats.

### v1.5.2 (2026-09-26)
- **Official Moodle Plugins Directory & UI Icons (`pix/`):**
  - **Moodle Plugins Directory Icon**: Created high-resolution 1024x1024, 512x512, and 256x256 PNG icons (`pix/icon.png`, `pix/icon_256.png`, `pix/icon_1024.png`) tailored for directory listing, search results, and plugin cards.
  - **Vector SVG Icon (`pix/icon.svg`)**: Designed scalable vector graphic icon featuring a studio vocal microphone, sound waves, and evaluation checklist badge with glow accents, compatible with Moodle 4.x/5.x theme engine and high-DPI displays.
  - **Moodle Directory Compliance**: Satisfies Moodle Plugins Directory approval requirement for official plugin branding assets.

### v1.5.1 (2026-09-25)
- **CodeSniffer Hotfix & PSR Compliance**: Resolved PSR-12 and PSR-2 coding standard warnings and errors across `report.php` and `lib.php`.

### v1.5.0 (2026-09-25)
- **Mustache Output API & AMD Module Migration**: Fully migrated report rendering to Mustache templates (`report_main`, `evaluation_sheet`, `not_oral_banner`) and AMD JavaScript module (`quiz_oralexam/evaluator`).

### v1.4.5 (2026-09-25)
- **Zero-Tolerance Moodle CodeSniffer & PHPDoc Compliance (CI Passing):**
  - **Resolved All Line Length Violations**: Wrapped all lines exceeding 132/180 characters in `report.php` and `classes/evaluator.php` to strictly comply with Moodle CodeSniffer standards.
  - **Fixed PHPDoc Completeness**: Added missing `@param array $audiodata` documentation for `evaluator::submit_evaluation()`.
  - **Standardized Array Syntax**: Converted legacy `array()` syntax to modern short syntax `[]` in `lib.php:quiz_oralexam_pluginfile()`.
  - **Variable Naming Standard**: Eliminated underscores from all local variables in `report.php:format_competency_badge()` (`$labelar`, `$labelen`, `$isar`, `$displaytext`).
  - **Inline Comment Formatting**: Fixed terminal punctuation in inline comments.

### v1.4.4 (2026-09-22)
- **Resolved Moodle Plugins Directory Approval Review Feedback:**
  - **Added Root License File (#2)**: Included official GNU General Public License v3 (`LICENSE`) file in the plugin root.
  - **Eliminated Circular Dependency (#6)**: Removed hard requirement on `quizaccess_oralexam` in `version.php`, allowing independent installation of either plugin in any order, with graceful degradation.
  - **Fixed Unrated Warning Placeholder & Eliminated PHP Warning (#7)**: Rewrote `$string['unratedwarning']` using single quotes to preserve the `{$a}` placeholder for Moodle's string API and eliminate undefined variable runtime warnings.
  - **Pure Language File String Syntax (#4)**: Removed all string concatenation (`.`) operators across `lang/en/quiz_oralexam.php` and `lang/ar/quiz_oralexam.php`.
  - **Localized User-Facing Text (#3)**: Replaced hard-coded `Academic ID` with official localized string `$string['academicid']`.
  - **Relocated Sample Question Bank (#8)**: Moved sample question bank file out of the plugin root into `samples/` documentation directory.

### v1.4.3 (2026-09-13)
- **Sanitized Examiner Notes & Fixed Audio Player HTML Leak in Comments:**
  - **Isolated Feedback Text from Audio Markup (`clean_manual_comment`)**: Introduced robust audio markup extraction ensuring examiner feedback notes (`feedback[$slot]`) contain strictly pure human text comments, completely eliminating raw `<div class="oralexam-review-player">` and `<audio>` HTML tags from polluting examiner input fields.
  - **Protected Audio Player Embedding with Delimiters (`<!-- ORALEXAM_AUDIO_START/END -->`)**: Wrapped the embedded review audio card inside discrete HTML comment markers, preventing nested `<div>` regex truncation and stopping player duplication / stacked audio tags on repeated evaluations.
  - **Clean Attempt Review in Moodle (`review.php`)**: Resolved duplicate and orphaned `<audio>` tags in Moodle's native quiz review page, restoring clean layout and single-player playback per question.

### v1.4.2 (2026-09-10)
- **Comprehensive RTL & Bi-Directional Layout Support:**
  - **Native RTL Alignment for Questions & Model Cards**: Enforced right-to-left text direction (`direction: rtl; text-align: right; unicode-bidi: isolate;`) on `.oral-q-container`, `.oral-model`, and `.qcard-questiontext`.
  - **Seamless Mixed Arabic & English Rendering**: Arabic question phrasing, technical English terminology (e.g. `Fixed Water Spray`), punctuation (e.g. `؟`), and model badges render in proper reading order, regardless of whether Moodle's UI language is set to English (`dir="ltr"`) or Arabic (`dir="rtl"`).
  - **Right-Border Accent Alignment**: Perfectly aligned model visual card borders on the right side next to the text start.
  - **Dynamic Input Auto-Direction (`dir="auto"`)**: Added auto text direction detection for per-question examiner notes and the overall remarks textarea.

### v1.4.1 (2026-09-10)
- **Prominent Header Competency Badges & Dedicated Theming:**
  - **Header-Integrated Competency Pill**: Promoted the competency indicator directly into each question card's header next to the question number, giving examiners immediate visual clarity.
  - **Color-Coded Mastery Domains**:
    - ⚙️ **Operation (التشغيل)**: Royal Blue theme.
    - 🔧 **Troubleshooting (استكشاف الأعطال)**: Amber / Orange theme.
    - 📋 **Testing & Inspection (الفحص والتفتيش)**: Violet / Purple theme.
    - 🛡️ **Safety (السلامة المهنية)**: Emerald / Green theme.
  - **Clean Bilingual Titles**: Formats raw technical tags (e.g. `comp-Operation`) into clean, human-readable titles in Arabic & English (`الجدارة: التشغيل (Operation)`).

### v1.4.0 (2026-09-10)
- **Instant Multi-Model Switcher & Candidate Model Auto-Documentation:**
  - **Interactive Model Filter Bar**: Added an ergonomic model switcher bar (`[ All Models ]`, `[ 🔹 Model A ]`, `[ 🔸 Model B ]`, `[ 🟢 Model C ]`) directly above the question deck on the evaluation station.
  - **Dynamic Card Filtering**: Clicking any model button instantly filters all 40 questions on screen, displaying only the selected candidate's model variant with zero cognitive clutter.
  - **Automatic Attempt Model Tagging**: Selecting a model automatically prefixes the candidate's general remarks with the model token (`[النموذج A]` / `[Model A]`), ensuring transparent academic traceability.
  - **Overall Examiner Remarks Card**: Introduced an overarching remarks card allowing examiners to record global communication, demeanor, and technical observations.
  - **40-Question Multi-Model GIFT Bank**: Bundled a complete 40-question, 3-model balanced GIFT question bank (`oral_exam_40_questions_bank.gift.txt`) covering Operation, Troubleshooting, Testing & Inspection, and Safety competencies.

### v1.3.2 (2026-09-09)
- **Realistic Duration Tracking & Prominent Audio Player Review Card:**
  - **Accurate Duration Tracking**: Added `evaluation_started_at` session tracking to record real elapsed oral evaluation times, completely eliminating the false `now` duration bug (caused by 0-second difference) and preventing multi-day duration anomalies.
  - **Prominent Review Attempt Audio Card**: Upgraded the embedded audio player inside Moodle's native `review.php` comments with a styled, branded emerald card (`🎙️ Student Audio Answer`) ensuring instant visual prominence.

### v1.3.1 (2026-09-09)
- **Ultra-Low Bitrate Speech Tuning & Multi-Format Compression:**
  - **16 kbps Mono Voice Compression**: Configured `MediaRecorder` with `audioBitsPerSecond: 16000` and stream constraints (`channelCount: 1`, `sampleRate: 16000`, `noiseSuppression: true`, `echoCancellation: true`), slashing audio file sizes down to ~90–120 KB per minute (up to ~80% footprint reduction).
  - **Multi-Container Support (`WebM` / `MP4` / `OGG`)**: Enhanced `evaluator.php` to seamlessly store, detect, and stream audio across modern desktop and mobile browsers (including Safari iOS) without format incompatibilities.

### v1.3.0 (2026-09-09)
- **Multi-Attempt Switcher Tabs & In-Browser Voice Recording:**
  - **Multi-Attempt Navigation Tabs**: When viewing an evaluated candidate, examiners can seamlessly switch between past finished attempts (Attempt #1, Attempt #2...) to review past marks, notes, and audio answers.
  - **Explicit Retake Initiation**: Dedicated `[ ➕ Record New Attempt (Retake) ]` action button opens a fresh, blank evaluation form without overwriting previous attempts.
  - **Live HTML5 Voice Recording**: Integrated MediaRecorder per question allowing examiners to record student oral answers live in lightweight Opus WebM/MP4 format with live timers and instant playback preview.
  - **Enterprise Audio Storage & Dual-View Playback**: Audio recordings are saved securely in Moodle File Storage API (`audio_recordings`) via `lib.php:quiz_oralexam_pluginfile()` and play back both in the Oral Evaluation station and within Moodle's native Review Attempt (`review.php`) page.

### v1.2.1 (2026-09-09)
- **Disable Oral Evaluation Station for Regular Quizzes:**
  - When opening the Oral Evaluation report tab on a regular (non-oral) quiz, the grading station, candidate roster, and score inputs are completely hidden.
  - Displays an informative, friendly advisory card explaining that direct grading is disabled because the quiz is not designated as an oral exam.
  - Provides a direct action button for teachers to enable Oral Exam mode in Quiz Settings if they intended it to be an oral assessment.
  - Strictly blocks any incoming POST submissions if the quiz is not an oral exam.

### v1.2.0 (2026-09-09)
- **Critical Bug Fix — Prevent Accidental Oral Exam Conversion:**
  - Removed the dangerous auto-enable block in `report.php` that was silently converting any regular quiz to an oral exam the moment a teacher opened the Oral Evaluation tab.
  - Oral exam mode (`oralexamenabled`) must now be explicitly set by a teacher through the quiz Settings form (`Edit settings`); it is never toggled automatically on page load.
  - This prevents the permanent lock-out of students from regular quizzes that had already been completed.

### v1.1.9 (2026-09-08)
- **Enforced Sub-Plugin Dependency (`quizaccess_oralexam`):** Declared `$plugin->dependencies['quizaccess_oralexam'] = 2026090800` in `version.php`. Moodle installer will now automatically require both `quiz_oralexam` and `quizaccess_oralexam` to be installed together, preventing standalone installations and ensuring strict student access control and automatic evaluation locking.

### v1.1.8 (2026-09-08)
- **Enhanced Candidate Card Typography & Compact Status Badges:** Replaced the wide text-heavy `Pending Evaluation` label with a sleek, circular pending clock icon badge (🕒) with native tooltip hover. Expanded the left sidebar width to `365px` to provide ample breathing room for full student names and academic ID pills without text truncations, while retaining the score badge (`30 pts`) for evaluated candidates.

### v1.1.7 (2026-09-08)
- **Fixed Candidate List Collapsing / Shrinking in All Participants View:** Fixed CSS flexbox layout issue where `.oralexam-candidate-item` lacked `flex-shrink: 0` and `min-height: 52px`, causing all 40 student cards in the "All participants" sidebar to squish into 18px empty bars when squeezed inside the flex container. Added explicit scroll boundaries (`max-height: 720px`, `min-height: 0`, `flex: 1 1 auto`) to ensure smooth scrolling and complete visibility of student names, IDs, and evaluation status badges.

### v1.1.6 (2026-09-08)
- **Fixed PHP Type Hint Mismatch (`cm_info` vs `stdClass`):** Removed rigid `\stdClass` type hint on `$cm`, `$quiz`, and `$course` in `evaluator::submit_evaluation()`. In Moodle 4.x/5.x, `$cm` is an instance of `\cm_info`, which caused a PHP `TypeError` during evaluation submission.
- **Upgraded Exception Handling:** Changed `catch (\Exception $e)` to `catch (\Throwable $e)` in `report.php` to safely capture any potential runtime errors or type errors and display user-friendly notifications.

### v1.1.5 (2026-09-08)
- **Fixed Form POST Routing & Redirect Loop:** Added mandatory hidden routing fields (`id`, `mode=oralexam`, `sesskey`, `action=submitevaluation`, and `studentid`) and used unescaped `$PAGE->url->out(false)` to prevent query parameters from being stripped by browser form submissions.

### v1.1.4 (2026-09-08)
- **Comprehensive Security & Architecture Audit:**
  - Converted batch queries in `evaluator::get_candidates()` to parameterized prepared statements using `$DB->get_in_or_equal()`.
  - Added strict capabilities `quiz/oralexam:view` and `quiz/oralexam:evaluate`.
  - Replaced native `alert()` and `confirm()` with non-blocking modern UI dialogues.

### v1.1.3 (2026-09-08)
- **Multi-Attempt Auto-Increment & Zero-Fill Unrated Questions:**
  - Submitting an evaluation for an already-graded student now automatically increments the attempt number.
  - Automatically assigns `0.0` to unrated questions upon confirmation.

### v1.0.0 (2026-09-07)
- **Initial Release:** Core oral evaluation interface, question card layout, quick scores, and direct Moodle Gradebook synchronization.

---

## 📜 License

Licensed under the [GNU General Public License, Version 3](http://www.gnu.org/copyleft/gpl.html).
