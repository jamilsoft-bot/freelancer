<!-- Dashboard Content
	================================================== -->
<div class="dashboard-content-container" data-simplebar>
		<?php f_delete_item('user_posts','post_id') ?>

	<div class="dashboard-content-inner">
		<?php if (isset($_GET['error'])) { ?>
			<div class="notification error"><?php echo htmlspecialchars($_GET['error']); ?></div>
		<?php } ?>
		<?php if (isset($_GET['success'])) { ?>
			<div class="notification success"><?php echo htmlspecialchars($_GET['success']); ?></div>
		<?php } ?>

		<!-- Dashboard Headline -->
		<div class="dashboard-headline">
			<h3>Manage Jobs</h3>

			<!-- Breadcrumbs -->
			<nav id="breadcrumbs" class="dark">
				<ul>
					<li><a href="#">Home</a></li>
					<li><a href="#">Dashboard</a></li>
					<li>Manage Jobs</li>
				</ul>
			</nav>
		</div>

		<!-- Row -->
		<div class="row">

			<!-- Dashboard Box -->
			<div class="col-xl-12">
				<div class="dashboard-box margin-top-0">

					<!-- Headline -->
					<div class="headline">
						<h3><i class="icon-material-outline-business-center"></i> My Job Listings</h3>
					</div>

					<div class="content">
						<ul class="dashboard-box-list">
							
						<?php 
						
						
						$jobs = getUserJobs($GLOBALS['JX_db'], intval($_SESSION['user_id']));

						foreach ($jobs as $job) {
							include "scripts/freelancer/themes/light/components/user-job-card.php"; 
						}


						?>

						</ul>
					</div>
				</div>
			</div>

		</div>
		<!-- Row / End -->

		<!-- Footer -->
		<div class="dashboard-footer-spacer"></div>
		<div class="small-footer margin-top-15">
			<div class="small-footer-copyrights">
				© 2019 <strong>Hireo</strong>. All Rights Reserved.
			</div>
			<ul class="footer-social-links">
				<li>
					<a href="#" title="Facebook" data-tippy-placement="top">
						<i class="icon-brand-facebook-f"></i>
					</a>
				</li>
				<li>
					<a href="#" title="Twitter" data-tippy-placement="top">
						<i class="icon-brand-twitter"></i>
					</a>
				</li>
				<li>
					<a href="#" title="Google Plus" data-tippy-placement="top">
						<i class="icon-brand-google-plus-g"></i>
					</a>
				</li>
				<li>
					<a href="#" title="LinkedIn" data-tippy-placement="top">
						<i class="icon-brand-linkedin-in"></i>
					</a>
				</li>
			</ul>
			<div class="clearfix"></div>
		</div>
		<!-- Footer / End -->

	</div>
</div>
<!-- Dashboard Content / End -->

</div>
<!-- Dashboard Container / End -->

</div>
<!-- Wrapper / End -->
