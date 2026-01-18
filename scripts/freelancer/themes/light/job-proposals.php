<?php
$applications = getApplicationsByPost($GLOBALS['JX_db'], $job['post_id'], 'job');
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
			<h3>Proposals for "<?php echo htmlspecialchars($job['title']); ?>"</h3>
			<nav id="breadcrumbs" class="dark">
				<ul>
					<li><a href="fdashboard">Dashboard</a></li>
					<li><a href="?action=managejobs">Manage Jobs</a></li>
					<li>Proposals</li>
				</ul>
			</nav>
		</div>

		<div class="row">
			<div class="col-xl-12">
				<div class="dashboard-box margin-top-0">
					<div class="headline">
						<h3><i class="icon-material-outline-supervisor-account"></i> Proposals</h3>
					</div>
					<div class="content">
						<ul class="dashboard-box-list">
							<?php if (empty($applications)) { ?>
								<li>
									<div class="invoice-list-item">
										<strong>No proposals submitted yet.</strong>
									</div>
								</li>
							<?php } else { ?>
								<?php foreach ($applications as $application) { ?>
									<li>
										<div class="invoice-list-item">
											<strong>Bid: $<?php echo htmlspecialchars($application['bid_amount']); ?></strong>
											<ul>
												<li>Duration: <?php echo htmlspecialchars($application['estimated_duration']); ?></li>
												<li>Status: <?php echo htmlspecialchars(ucfirst($application['status'])); ?></li>
											</ul>
											<p><?php echo nl2br(htmlspecialchars($application['cover_letter'])); ?></p>
										</div>
										<div class="buttons-to-right always-visible">
											<?php if ($application['status'] !== 'accepted') { ?>
												<a href="fapi?action=acceptproposal&application_id=<?php echo $application['id']; ?>&job_id=<?php echo $job['post_id']; ?>" class="button ripple-effect">Accept Proposal</a>
											<?php } else { ?>
												<span class="button green ripple-effect">Accepted</span>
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
