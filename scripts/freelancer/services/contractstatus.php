<?php
/**
 * Updates contract status with role-based authorization.
 */
class contractstatus extends JK_Action implements JXK_Action
{
    public function addAction()
    {
        $userId = currentUserId();
        if (!$userId) {
            header("Location: entry?error=" . urlencode("Please log in to update contracts."));
            exit();
        }

        $contractId = isset($_GET['contract_id']) ? intval($_GET['contract_id']) : 0;
        $nextStatus = $_GET['status'] ?? '';

        $allowedStatuses = ['active', 'delivered', 'approved'];
        if ($contractId <= 0 || !in_array($nextStatus, $allowedStatuses, true)) {
            header("Location: fdashboard?action=contracts&error=" . urlencode("Invalid contract status."));
            exit();
        }

        $contract = getContract($GLOBALS['JX_db'], $contractId);
        if (!$contract || (intval($contract['client_id']) !== $userId && intval($contract['freelancer_id']) !== $userId)) {
            header("Location: fdashboard?action=contracts&error=" . urlencode("Contract not accessible."));
            exit();
        }

        $user = fetchuserprofile($userId);
        $isClient = ($user['account_type'] ?? '') === 'premium';

        $currentStatus = $contract['status'];
        $allowed = ($currentStatus === 'pending' && $nextStatus === 'active' && $isClient)
            || ($currentStatus === 'active' && $nextStatus === 'delivered' && !$isClient)
            || ($currentStatus === 'delivered' && $nextStatus === 'approved' && $isClient);

        if (!$allowed) {
            header("Location: fdashboard?action=contracts&error=" . urlencode("You cannot perform this action."));
            exit();
        }

        updateContractStatus($GLOBALS['JX_db'], $contractId, $userId, $nextStatus);

        $notifyUserId = $isClient ? intval($contract['freelancer_id']) : intval($contract['client_id']);
        createNotification(
            $GLOBALS['JX_db'],
            $notifyUserId,
            'Contract Updated',
            'Contract status updated to ' . $nextStatus . '.',
            'contract',
            null,
            null,
            'fdashboard?action=contracts'
        );

        header("Location: fdashboard?action=contracts&success=" . urlencode("Contract updated."));
        exit();
    }
}
