<?php
/**
 * Shows proposals submitted by the logged-in freelancer.
 */
class myproposals extends JK_Action implements JXK_Action
{
    public function addAction()
    {
        if (!currentUserId()) {
            header("Location: entry?error=" . urlencode("Please log in to view your proposals."));
            exit();
        }

        include "scripts/freelancer/themes/light/my-proposals.php";
    }
}
