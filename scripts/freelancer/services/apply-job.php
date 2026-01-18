<?php
class applyjob extends JK_Action implements JXK_Action
{
    private $native = "";
    public function __construct()
    {
        $this->setTitle("Explore Available Jobs ");
        $this->setTopic("Madarasatu Haniyfatid deneel Islam");
        //$this->setText("")
    }
    public function addAction()
    {
        $conn = $GLOBALS['JX_db'];
        $jobId = isset($_GET['id']) ? intval($_GET['id']) : 0;
        $job = $jobId > 0 ? getJobPost($conn, $jobId) : null;

        if (!$job) {
            header("Location: ?action=jobs&error=" . urlencode("Job not found."));
            exit();
        }

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $userId = currentUserId();
            if (!$userId) {
                header("Location: entry?error=" . urlencode("Please log in to apply."));
                exit();
            }

            $user = fetchuserprofile($userId);
            if (($user['account_type'] ?? '') === 'premium') {
                header("Location: ?action=applyjob&id={$jobId}&error=" . urlencode("Clients cannot submit proposals."));
                exit();
            }

            if (intval($job['user_id']) === $userId) {
                header("Location: ?action=applyjob&id={$jobId}&error=" . urlencode("You cannot apply to your own job."));
                exit();
            }

            $coverLetter = sanitizeText($_POST['cover_letter'] ?? '');
            $bidAmount = floatval($_POST['bid_amount'] ?? 0);
            $duration = sanitizeText($_POST['estimated_duration'] ?? '');

            if ($coverLetter === '' || $bidAmount <= 0 || $duration === '') {
                header("Location: ?action=applyjob&id={$jobId}&error=" . urlencode("Please complete all required fields."));
                exit();
            }

            createApplication($conn, $userId, $jobId, 'job', $coverLetter, $bidAmount, $duration, 'freelancer');
            createNotification(
                $conn,
                intval($job['user_id']),
                "New Proposal",
                "A freelancer submitted a proposal for your job.",
                "proposal",
                $jobId,
                null,
                "fdashboard?action=jobproposals&job_id=" . $jobId
            );

            header("Location: ?action=myproposals&success=" . urlencode("Proposal submitted."));
            exit();
        }

        include "scripts/freelancer/containers/apply-job.php";
    }

   
   
}
