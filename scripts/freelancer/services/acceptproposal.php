<?php
/**
 * Accepts a proposal, updates status, and creates a contract.
 */
class acceptproposal extends JK_Action implements JXK_Action
{
    public function addAction()
    {
        $userId = currentUserId();
        if (!$userId) {
            header("Location: entry?error=" . urlencode("Please log in to accept proposals."));
            exit();
        }

        $jobId = isset($_GET['job_id']) ? intval($_GET['job_id']) : 0;
        $applicationId = isset($_GET['application_id']) ? intval($_GET['application_id']) : 0;

        $job = $jobId > 0 ? getJobPost($GLOBALS['JX_db'], $jobId) : null;
        if (!$job || intval($job['user_id']) !== $userId) {
            header("Location: fdashboard?action=managejobs&error=" . urlencode("Unauthorized access."));
            exit();
        }

        $application = getApplication($GLOBALS['JX_db'], $applicationId);
        if (!$application || intval($application['post_id']) !== $jobId) {
            header("Location: fdashboard?action=jobproposals&job_id={$jobId}&error=" . urlencode("Proposal not found."));
            exit();
        }

        updateApplicationStatus($GLOBALS['JX_db'], $applicationId, 'accepted', 'Proposal accepted');
        updateJobStatus($GLOBALS['JX_db'], $jobId, $userId, 'closed');

        $contractId = createContract(
            $GLOBALS['JX_db'],
            $jobId,
            $applicationId,
            $userId,
            intval($application['user_id'])
        );

        createNotification(
            $GLOBALS['JX_db'],
            intval($application['user_id']),
            'Proposal Accepted',
            'Your proposal has been accepted. A contract has been created.',
            'status_update',
            $applicationId,
            null,
            'fdashboard?action=contracts'
        );

        $redirect = $contractId ? "fdashboard?action=contracts&success=" . urlencode("Contract created.") : "fdashboard?action=jobproposals&job_id={$jobId}&success=" . urlencode("Proposal accepted.");
        header("Location: {$redirect}");
        exit();
    }
}
