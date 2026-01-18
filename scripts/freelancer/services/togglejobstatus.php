<?php
/**
 * Toggles a job status between open and closed for the job owner.
 */
class togglejobstatus extends JK_Action implements JXK_Action
{
    public function addAction()
    {
        $userId = currentUserId();
        if (!$userId) {
            header("Location: entry?error=" . urlencode("Please log in to manage jobs."));
            exit();
        }

        $jobId = isset($_GET['job_id']) ? intval($_GET['job_id']) : 0;
        if ($jobId <= 0) {
            header("Location: fdashboard?action=managejobs&error=" . urlencode("Job not found."));
            exit();
        }

        $job = getJobPost($GLOBALS['JX_db'], $jobId);
        if (!$job || intval($job['user_id']) !== $userId) {
            header("Location: fdashboard?action=managejobs&error=" . urlencode("You do not have access to this job."));
            exit();
        }

        $nextStatus = ($job['status'] ?? 'open') === 'open' ? 'closed' : 'open';
        updateJobStatus($GLOBALS['JX_db'], $jobId, $userId, $nextStatus);

        header("Location: fdashboard?action=managejobs&success=" . urlencode("Job status updated."));
        exit();
    }
}
