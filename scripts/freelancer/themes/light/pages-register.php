<!doctype html>
<html lang="en">

<!-- Mirrored from www.vasterad.com/themes/hireo_21/pages-register.html by HTTrack Website Copier/3.x [XR&CO'2014], Wed, 17 Dec 2025 08:07:08 GMT -->

<head>

	<!-- Basic Page Needs
================================================== -->
	<title>Hireo</title>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1">

	<!-- CSS
================================================== -->
	<link rel="stylesheet" href="scripts/freelancer/themes/light/css/style.css">
	<link rel="stylesheet" href="scripts/freelancer/themes/light/css/colors/blue.css">

</head>

<body>

	<!-- Wrapper -->
	<div id="wrapper">

		<?php include "components/nav.php" ?>
		<!-- Titlebar
================================================== -->
		<div id="titlebar" class="gradient">
			<div class="container">
				<div class="row">
					<div class="col-md-12">

						<h2>Register</h2>

						<!-- Breadcrumbs -->
						<nav id="breadcrumbs" class="dark">
							<ul>
								<li><a href="#">Home</a></li>
								<li>Register</li>
							</ul>
						</nav>

					</div>
				</div>
			</div>
		</div>


		<!-- Page Content
================================================== -->
		<div class="container">
			<div class="row">
				<div class="col-xl-5 offset-xl-3">

					<div class="login-register-page">
						<!-- Welcome Text -->
						<div class="welcome-text">
							<h3 style="font-size: 26px;">Let's create your account!</h3>
							<span>Already have an account? <a href="entry">Log In!</a></span>
						</div>
						<?php if (isset($_GET['error'])) { ?>
							<div class="notification error"><?php echo htmlspecialchars($_GET['error']); ?></div>
						<?php } ?>
						<form method="post" action="processreg" id="register-account-formx">

						<!-- Account Type -->
						<div class="account-type">
							<div>
								<input type="radio" name="account_type" value="standard" id="freelancer-radio" class="account-type-radio" checked />
								<label for="freelancer-radio" class="ripple-effect-dark"><i class="icon-material-outline-account-circle"></i> Freelancer</label>
							</div>

							<div>
								<input type="radio" name="account_type" value="premium" id="employer-radio" class="account-type-radio" />
								<label for="employer-radio" class="ripple-effect-dark"><i class="icon-material-outline-business-center"></i> Employer</label>
							</div>
						</div>

						<!-- Form -->
							<div class="input-with-icon-left">
								<i class="icon-material-baseline-mail-outline"></i>
								<input type="text" class="input-text with-border" name="email" id="emailaddress-register" placeholder="Email Address" required />
							</div>

							<div class="input-with-icon-left" title="Should be at least 8 characters long" data-tippy-placement="bottom">
								<i class="icon-material-outline-lock"></i>
								<input type="password" class="input-text with-border" name="password" id="password-register" placeholder="Password" required />
							</div>

							<div class="input-with-icon-left">
								<i class="icon-material-outline-lock"></i>
								<input type="text" class="input-text with-border" name="fullname" id="password-repeat-registexr" placeholder="Full name" required />
							</div>
							<input type="submit" name="regbtn" value="register" class="button full-width button-sliding-icon ripple-effect margin-top-10">
							<!-- Button -->
						</form>

						<!-- Social Login -->
						<div class="social-login-separator"><span>or</span></div>
						<div class="social-login-buttons">
							<button class="facebook-login ripple-effect"><i class="icon-brand-facebook-f"></i> Register via Facebook</button>
							<button class="google-login ripple-effect"><i class="icon-brand-google-plus-g"></i> Register via Google+</button>
						</div>
					</div>

				</div>
			</div>
		</div>


		<!-- Spacer -->
		<div class="margin-top-70"></div>
		<!-- Spacer / End-->

		<!-- Footer
================================================== -->
		<div id="footer">

			<!-- Footer Top Section -->
			<div class="footer-top-section">
				<div class="container">
					<div class="row">
						<div class="col-xl-12">

							<!-- Footer Rows Container -->
							<div class="footer-rows-container">

								<!-- Left Side -->
								<div class="footer-rows-left">
									<div class="footer-row">
										<div class="footer-row-inner footer-logo">
											<img src="images/logo2.png" alt="">
										</div>
									</div>
								</div>

								<!-- Right Side -->
								<div class="footer-rows-right">

									<!-- Social Icons -->
									<div class="footer-row">
										<div class="footer-row-inner">
											<ul class="footer-social-links">
												<li>
													<a href="#" title="Facebook" data-tippy-placement="bottom" data-tippy-theme="light">
														<i class="icon-brand-facebook-f"></i>
													</a>
												</li>
												<li>
													<a href="#" title="Twitter" data-tippy-placement="bottom" data-tippy-theme="light">
														<i class="icon-brand-twitter"></i>
													</a>
												</li>
												<li>
													<a href="#" title="Google Plus" data-tippy-placement="bottom" data-tippy-theme="light">
														<i class="icon-brand-google-plus-g"></i>
													</a>
												</li>
												<li>
													<a href="#" title="LinkedIn" data-tippy-placement="bottom" data-tippy-theme="light">
														<i class="icon-brand-linkedin-in"></i>
													</a>
												</li>
											</ul>
											<div class="clearfix"></div>
										</div>
									</div>

									<!-- Language Switcher -->
									<div class="footer-row">
										<div class="footer-row-inner">
											<select class="selectpicker language-switcher" data-selected-text-format="count" data-size="5">
												<option selected>English</option>
												<option>Français</option>
												<option>Español</option>
												<option>Deutsch</option>
											</select>
										</div>
									</div>
								</div>

							</div>
							<!-- Footer Rows Container / End -->
						</div>
					</div>
				</div>
			</div>
			<!-- Footer Top Section / End -->

			<!-- Footer Middle Section -->
			<div class="footer-middle-section">
				<div class="container">
					<div class="row">

						<!-- Links -->
						<div class="col-xl-2 col-lg-2 col-md-3">
							<div class="footer-links">
								<h3>For Candidates</h3>
								<ul>
									<li><a href="#"><span>Browse Jobs</span></a></li>
									<li><a href="#"><span>Add Resume</span></a></li>
									<li><a href="#"><span>Job Alerts</span></a></li>
									<li><a href="#"><span>My Bookmarks</span></a></li>
								</ul>
							</div>
						</div>

						<!-- Links -->
						<div class="col-xl-2 col-lg-2 col-md-3">
							<div class="footer-links">
								<h3>For Employers</h3>
								<ul>
									<li><a href="#"><span>Browse Candidates</span></a></li>
									<li><a href="#"><span>Post a Job</span></a></li>
									<li><a href="#"><span>Post a Task</span></a></li>
									<li><a href="#"><span>Plans & Pricing</span></a></li>
								</ul>
							</div>
						</div>

						<!-- Links -->
						<div class="col-xl-2 col-lg-2 col-md-3">
							<div class="footer-links">
								<h3>Helpful Links</h3>
								<ul>
									<li><a href="#"><span>Contact</span></a></li>
									<li><a href="#"><span>Privacy Policy</span></a></li>
									<li><a href="#"><span>Terms of Use</span></a></li>
								</ul>
							</div>
						</div>

						<!-- Links -->
						<div class="col-xl-2 col-lg-2 col-md-3">
							<div class="footer-links">
								<h3>Account</h3>
								<ul>
									<li><a href="#"><span>Log In</span></a></li>
									<li><a href="#"><span>My Account</span></a></li>
								</ul>
							</div>
						</div>

						<!-- Newsletter -->
						<div class="col-xl-4 col-lg-4 col-md-12">
							<h3><i class="icon-feather-mail"></i> Sign Up For a Newsletter</h3>
							<p>Weekly breaking news, analysis and cutting edge advices on job searching.</p>
							<form action="#" method="get" class="newsletter">
								<input type="text" name="fname" placeholder="Enter your email address">
								<button type="submit"><i class="icon-feather-arrow-right"></i></button>
							</form>
						</div>
					</div>
				</div>
			</div>
			<!-- Footer Middle Section / End -->

			<!-- Footer Copyrights -->
			<div class="footer-bottom-section">
				<div class="container">
					<div class="row">
						<div class="col-xl-12">
							© 2019 <strong>Hireo</strong>. All Rights Reserved.
						</div>
					</div>
				</div>
			</div>
			<!-- Footer Copyrights / End -->

		</div>
		<!-- Footer / End -->

	</div>
	<!-- Wrapper / End -->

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

</body>

</html>
