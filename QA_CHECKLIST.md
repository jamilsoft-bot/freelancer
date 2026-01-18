# QA Checklist

## Authentication
1. Register a freelancer account via `register` and complete onboarding wizard.
2. Register a client account via `register` and complete onboarding wizard.
3. Log in via `entry` and verify redirect to `freelancer` dashboard.
4. Log out via `logout` and confirm session is cleared and login page shown.

## Client Job Flow
1. Log in as a client (premium).
2. Go to Dashboard → Jobs → Post a Job and submit the form.
3. Confirm the job appears in Dashboard → Manage Jobs.
4. Toggle job status (open/closed) and confirm status badge updates.

## Freelancer Proposal Flow
1. Log in as a freelancer (standard).
2. Browse jobs via `?action=jobs` and open a job detail.
3. Submit a proposal (cover letter, bid amount, duration).
4. Verify proposal appears in Dashboard → My Proposals with status `submitted`.

## Hiring & Contract Flow
1. Log in as the client who created the job.
2. Open Dashboard → Manage Jobs → View Proposals for the job.
3. Accept a proposal and confirm a contract is created.
4. Open Dashboard → Contracts and set status to `active` (client).
5. Log in as freelancer and set status to `delivered`.
6. Log back in as client and set status to `approved`.

## Access Control
1. Attempt to open job proposals for a job owned by another user (should be blocked).
2. Attempt to update contract status as a user not in the contract (should be blocked).
