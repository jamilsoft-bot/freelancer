<?php

$st = isset($_GET['action']) ? $_GET['action'] : "fhome";
$action = new $st();

$userdata = fetchuserprofile($_SESSION['user_id']);


?>
<!doctype html>
<html lang="en">

<!-- Mirrored from www.vasterad.com/themes/hireo_21/dashboard.html by HTTrack Website Copier/3.x [XR&CO'2014], Wed, 17 Dec 2025 08:06:47 GMT -->

<head>

	<!-- Basic Page Needs
================================================== -->
	<title>Hireo</title>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1">

	<!-- CSS
================================================== -->
	<link rel="stylesheet" href="assets/lib/bs5/css/bootstrap.min.css">
	<link rel="stylesheet" href="assets/lib/w3/w3.css">
	<link rel="stylesheet" href="scripts/freelancer/themes/light/css/style.css">
	<link rel="stylesheet" href="scripts/freelancer/themes/light/css/colors/blue.css">

</head>

<body class="gray">

	<!-- Wrapper -->
	<div id="wrapper">

		<?php include "components/nav.php" ?>

		<!-- Dashboard Container -->
		<div class="dashboard-container">

			<!-- Dashboard Sidebar
	================================================== -->
			<div class="dashboard-sidebar">
				<div class="dashboard-sidebar-inner" data-simplebar>
					<div class="dashboard-nav-container">

						<!-- Responsive Navigation Trigger -->
						<a href="#" class="dashboard-responsive-nav-trigger">
							<span class="hamburger hamburger--collapse">
								<span class="hamburger-box">
									<span class="hamburger-inner"></span>
								</span>
							</span>
							<span class="trigger-title">Dashboard Navigation</span>
						</a>

						<!-- Navigation -->
						<div class="dashboard-nav">
							<div class="dashboard-nav-inner">

								<ul data-submenu-title="Start">
									<li class="active"><a href="fdashboard"><i class="icon-material-outline-dashboard"></i> Dashboard</a></li>
									<li><a href="#"><i class="icon-material-outline-question-answer"></i> Messages <span class="nav-tag">2</span></a></li>
									<li><a href="#"><i class="icon-material-outline-star-border"></i> Bookmarks</a></li>
									<li><a href="?action=comingsoon"><i class="icon-material-outline-rate-review"></i> Reviews</a></li>
									<li><a href="?action=myproposals"><i class="icon-material-outline-gavel"></i> My Proposals</a></li>
									<li><a href="?action=contracts"><i class="icon-material-outline-assignment"></i> Contracts</a></li>
								</ul>

								<ul data-submenu-title="Organize and Manage">
									<li><a href="#"><i class="icon-material-outline-business-center"></i> Jobs</a>
										<ul>
											<li><a href="?action=managejobs">Manage Jobs <span class="nav-tag">3</span></a></li>
											<li><a href="?action=comingsoon">Manage Candidates</a></li>
											<li><a href="?action=fpostjob">Post a Job</a></li>
										</ul>
									</li>
									<li><a href="#"><i class="icon-material-outline-assignment"></i> Tasks</a>
										<ul>
											<li><a href="?action=managetasks">Manage Tasks <span class="nav-tag">2</span></a></li>
											<li><a href="?action=comingsoon">Manage Bidders</a></li>
											<li><a href="?action=comingsoon">My Active Bids <span class="nav-tag">4</span></a></li>
											<li><a href="?action=fposttask">Post a Task</a></li>
										</ul>
									</li>
								</ul>

								<ul data-submenu-title="Account">
									<li><a href="fupdateprofile"><i class="icon-material-outline-settings"></i> Settings</a></li>
									<li><a href="logout"><i class="icon-material-outline-power-settings-new"></i> Logout</a></li>
								</ul>

							</div>
						</div>
						<!-- Navigation / End -->

					</div>
				</div>
			</div>
			<!-- Dashboard Sidebar / End -->


			<!-- Dashboard Content
	================================================== -->
			<?php
			//require_once "components/nav.php";
			// $st = isset($_GET['action'])?$_GET['action']:"home";
			// $action = new $st();
			if (!$action->reqlogin()) {
				//$action->addAction();
				header("entry");
			} else {
				$action->addAction();
			}

			//require_once "components/footer.php";

			?>
			<!-- Dashboard Content / End -->

		</div>
		<!-- Dashboard Container / End -->

	</div>
	<!-- Wrapper / End -->
	
	<!-- Apply for a job popup
================================================== -->
	<div id="small-dialog" class="zoom-anim-dialog mfp-hide dialog-with-tabs">

		<!--Tabs -->
		<div class="sign-in-form">

			<ul class="popup-tabs-nav">
				<li><a href="#tab">Add Note</a></li>
			</ul>

			<div class="popup-tabs-container">

				<!-- Tab -->
				<div class="popup-tab-content" id="tab">

					<!-- Welcome Text -->
					<div class="welcome-text">
						<h3>Do Not Forget 😎</h3>
					</div>

					<!-- Form -->
					<form method="post" id="add-note">

						<select class="selectpicker with-border default margin-bottom-20" data-size="7" title="Priority">
							<option>Low Priority</option>
							<option>Medium Priority</option>
							<option>High Priority</option>
						</select>

						<textarea name="textarea" cols="10" placeholder="Note" class="with-border"></textarea>

					</form>

					<!-- Button -->
					<button class="button full-width button-sliding-icon ripple-effect" type="submit" form="add-note">Add Note <i class="icon-material-outline-arrow-right-alt"></i></button>

				</div>

			</div>
		</div>
	</div>
	<!-- Apply for a job popup / End -->


	<!-- Scripts
================================================== -->
	<script src="scripts/freelancer/themes/light/js/jquery-3.4.1.min.js"></script>
	<script src="scripts/freelancer/themes/light/js/jquery-migrate-3.1.0.min.html"></script>
	<script src="scripts/freelancer/themes/light/js/mmenu.min.js"></script>
	<script src="scripts/freelancer/themes/light/js/tippy.all.min.js"></script>
	<script src="scripts/freelancer/themes/light/js/simplebar.min.js"></script>
	<script src="scripts/freelancer/themes/light/js/bootstrap-slider.min.js"></script>
	<script src="scripts/freelancer/themes/light/js/bootstrap-select.min.js"></script>
	<script src="scripts/freelancer/themes/light/js/snackbar.js"></script>
	<script src="scripts/freelancer/themes/light/js/clipboard.min.js"></script>
	<script src="scripts/freelancer/themes/light/js/counterup.min.js"></script>
	<script src="scripts/freelancer/themes/light/js/magnific-popup.min.js"></script>
	<script src="scripts/freelancer/themes/light/js/slick.min.js"></script>
	<script src="scripts/freelancer/themes/light/js/custom.js"></script>

	<!-- Snackbar // documentation: https://www.polonel.com/snackbar/ -->
	<script>
		// Snackbar for user status switcher
		$('#snackbar-user-status label').click(function() {
			Snackbar.show({
				text: 'Your status has been changed!',
				pos: 'bottom-center',
				showAction: false,
				actionText: "Dismiss",
				duration: 3000,
				textColor: '#fff',
				backgroundColor: '#383838'
			});
		});
	</script>

	<script src="scripts/freelancer/themes/light/js/chart.min.js"></script>
	<script>
		Chart.defaults.global.defaultFontFamily = "Nunito";
		Chart.defaults.global.defaultFontColor = '#888';
		Chart.defaults.global.defaultFontSize = '14';

		var ctx = document.getElementById('chart').getContext('2d');

		var chart = new Chart(ctx, {
			type: 'line',

			// The data for our dataset
			data: {
				labels: ["January", "February", "March", "April", "May", "June"],
				// Information about the dataset
				datasets: [{
					label: "Views",
					backgroundColor: 'rgba(42,65,232,0.08)',
					borderColor: '#2a41e8',
					borderWidth: "3",
					data: [0, 0, 0, 0, 0, 0],
					pointRadius: 5,
					pointHoverRadius: 5,
					pointHitRadius: 10,
					pointBackgroundColor: "#fff",
					pointHoverBackgroundColor: "#fff",
					pointBorderWidth: "2",
				}]
			},

			// Configuration options
			options: {

				layout: {
					padding: 10,
				},

				legend: {
					display: false
				},
				title: {
					display: false
				},

				scales: {
					yAxes: [{
						scaleLabel: {
							display: false
						},
						gridLines: {
							borderDash: [6, 10],
							color: "#d8d8d8",
							lineWidth: 1,
						},
					}],
					xAxes: [{
						scaleLabel: {
							display: false
						},
						gridLines: {
							display: false
						},
					}],
				},

				tooltips: {
					backgroundColor: '#333',
					titleFontSize: 13,
					titleFontColor: '#fff',
					bodyFontColor: '#fff',
					bodyFontSize: 13,
					displayColors: false,
					xPadding: 10,
					yPadding: 10,
					intersect: false
				}
			},


		});
	</script>

</body>

</html>
