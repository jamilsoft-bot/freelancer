<?php
$userId = currentUserId();
$user = fetchuserprofile($userId);
$contracts = getUserContracts($GLOBALS['JX_db'], $userId);
$isClient = ($user['account_type'] ?? '') === 'premium';
?>
<div class="dashboard-content-container" data-simplebar>
	<div class="dashboard-content-inner">
		<?php if (isset($_GET['error'])) { ?>
			<div class="notification error"><?php echo htmlspecialchars($_GET['error']); ?></div>
		<?php } ?>
		<?php if (isset($_GET['success'])) { ?>
			<div class="notification success"><?php echo htmlspecialchars($_GET['success']); ?></div>
		<?php } ?>

		<div class="dashboard-headline">
			<h3>Your Contracts</h3>
			<nav id="breadcrumbs" class="dark">
				<ul>
					<li><a href="fdashboard">Dashboard</a></li>
					<li>Contracts</li>
				</ul>
			</nav>
		</div>

		<div class="row">
			<div class="col-xl-12">
				<div class="dashboard-box margin-top-0">
					<div class="headline">
						<h3><i class="icon-material-outline-assignment"></i> Active Contracts</h3>
					</div>
					<div class="content">
						<ul class="dashboard-box-list">
							<?php if (empty($contracts)) { ?>
								<li>
									<div class="invoice-list-item">
										<strong>No contracts yet.</strong>
									</div>
								</li>
							<?php } else { ?>
								<?php foreach ($contracts as $contract) { ?>
									<li>
										<div class="invoice-list-item">
											<strong><?php echo htmlspecialchars($contract['job_title'] ?? 'Job'); ?></strong>
											<ul>
												<li>Status: <?php echo htmlspecialchars(ucfirst($contract['status'])); ?></li>
											</ul>
										</div>
										<div class="buttons-to-right always-visible">
											<?php if ($contract['status'] === 'pending' && $isClient) { ?>
												<a href="fapi?action=contractstatus&contract_id=<?php echo $contract['id']; ?>&status=active" class="button ripple-effect">Activate</a>
											<?php } elseif ($contract['status'] === 'active' && !$isClient) { ?>
												<a href="fapi?action=contractstatus&contract_id=<?php echo $contract['id']; ?>&status=delivered" class="button ripple-effect">Mark Delivered</a>
											<?php } elseif ($contract['status'] === 'delivered' && $isClient) { ?>
												<a href="fapi?action=contractstatus&contract_id=<?php echo $contract['id']; ?>&status=approved" class="button ripple-effect">Approve</a>
											<?php } ?>
										</div>
									</li>
								<?php } ?>
							<?php } ?>
						</ul>
					</div>
				</div>
			</div>
		</div>

		<div class="dashboard-footer-spacer"></div>
		<div class="small-footer margin-top-15">
			<div class="small-footer-copyrights">
				© 2026 <strong>Jamilsoft Technologies</strong>. All Rights Reserved.
			</div>
		</div>
	</div>
</div>
