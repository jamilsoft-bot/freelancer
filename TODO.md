# Remaining Work

## Messaging (P1)
- **Feature:** Replace the static inbox/thread markup with DB-backed conversations tied to contracts or jobs.
- **Location:** `scripts/freelancer/containers/messages.php` lines 2-120.
- **Status:** Missing (UI placeholders only).
- **Dependencies:** `messages` table (already in `installer/freelancer.sql`), message create/read APIs, contract-aware participant logic.
- **Priority:** P1.

## Reviews (P1)
- **Feature:** Implement review submission and display after contract completion.
- **Location:** `scripts/freelancer/themes/light/dashboard.php` line 66 (reviews link still routes to `comingsoon`).
- **Status:** Missing (no review UI/action wired).
- **Dependencies:** `reviews` table (already in `installer/freelancer.sql`), review submission form, review list per contract.
- **Priority:** P1.

## Notifications UI wiring (P1)
- **Feature:** Replace static notification dropdown entries with real DB notifications.
- **Location:** `scripts/freelancer/themes/light/components/nav.php` lines 143-205.
- **Status:** Partial (static list, no DB integration).
- **Dependencies:** `notifications` table and read/mark-as-read endpoints.
- **Priority:** P1.

## Job search & filters (P2)
- **Feature:** Wire keyword search, filters, and pagination to job browse results.
- **Location:** `scripts/freelancer/containers/jobs.php` lines 2-120.
- **Status:** Partial (filters are static only).
- **Dependencies:** query parameters, DB filtering helpers, pagination controls.
- **Priority:** P2.
