<?php
/**
 * Displays active contracts for the logged-in user.
 */
class contracts extends JK_Action implements JXK_Action
{
    public function addAction()
    {
        if (!currentUserId()) {
            header("Location: entry?error=" . urlencode("Please log in to view contracts."));
            exit();
        }

        include "scripts/freelancer/themes/light/contracts.php";
    }
}
