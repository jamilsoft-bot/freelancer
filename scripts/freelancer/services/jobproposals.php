<?php
/**
 * Shows proposals for a client-owned job.
 */
class jobproposals extends JK_Action implements JXK_Action
{
    public function addAction()
    {
        $userId = currentUserId();
        if (!$userId) {
            header("Location: entry?error=" . urlencode("Please log in to view proposals."));
            exit();
        }

        $jobId = isset($_GET['job_id']) ? intval($_GET['job_id']) : 0;
        $job = $jobId > 0 ? getJobPost($GLOBALS['JX_db'], $jobId) : null;

        if (!$job || intval($job['user_id']) !== $userId) {
            header("Location: fdashboard?action=managejobs&error=" . urlencode("You do not have access to this job."));
            exit();
        }

        include "scripts/freelancer/themes/light/job-proposals.php";
    }
}
