<?php
class userpostapi extends JK_Action implements JXK_Action
{
    private $native = "";
    public function __construct()
    {
        $this->setTitle("Projects list  ");
        $this->setTopic("");
        //$this->setText("")
    }
    public function addAction()
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $userId = currentUserId();
            if (!$userId) {
                header("Location: entry?error=" . urlencode("Please log in to post a job."));
                exit();
            }

            $user = fetchuserprofile($userId);
            if (($user['account_type'] ?? '') !== 'premium') {
                header("Location: fdashboard?action=fpostjob&error=" . urlencode("Only clients can post jobs."));
                exit();
            }

            $data = [
                'title' => sanitizeText($_POST['title'] ?? ''),
                'jobtype' => sanitizeText($_POST['jobtype'] ?? ''),
                'category' => sanitizeText($_POST['category'] ?? ''),
                'location' => sanitizeText($_POST['location'] ?? ''),
                'minbudget' => floatval($_POST['minbudget'] ?? 0),
                'maxbudget' => floatval($_POST['maxbudget'] ?? 0),
                'keywords' => sanitizeText($_POST['keywords'] ?? ''),
                'description' => sanitizeText($_POST['description'] ?? ''),
                'attachment' => null,
            ];

            if ($data['title'] === '' || $data['jobtype'] === '' || $data['category'] === '' || $data['location'] === '' || $data['description'] === '') {
                header("Location: fdashboard?action=fpostjob&error=" . urlencode("Please complete all required fields."));
                exit();
            }

            if ($data['minbudget'] > $data['maxbudget']) {
                header("Location: fdashboard?action=fpostjob&error=" . urlencode("Minimum budget cannot exceed maximum budget."));
                exit();
            }

            if (isset($_FILES['files'])) {
                $data['attachment'] = uploadJobAttachment($_FILES['files']);
            }

            $postId = createJobPost($GLOBALS['JX_db'], $userId, $data);
            if (!$postId) {
                header("Location: fdashboard?action=fpostjob&error=" . urlencode("Unable to post job. Please try again."));
                exit();
            }

            header("Location: fdashboard?action=managejobs&success=" . urlencode("Job posted successfully."));
            exit();
        }
    }

   
   
}
