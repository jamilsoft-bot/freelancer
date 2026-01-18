
<!DOCTYPE html>
<html>

<head>
	<meta charset="UTF-8">
	<title>Jamilsoft - Welcome to freelancer Platform</title>
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<meta name="description" content="" />
	<meta name="keywords" content="" />
	<link rel="stylesheet" type="text/css" href="Apps/freelancer/containers/css/animate.css">
	<link rel="stylesheet" type="text/css" href="Apps/freelancer/containers/css/bootstrap.min.css">
	<link rel="stylesheet" type="text/css" href="Apps/freelancer/containers/css/line-awesome.css">
	<link rel="stylesheet" type="text/css" href="Apps/freelancer/containers/css/line-awesome-font-awesome.min.css">
	<link href="Apps/freelancer/containers/vendor/fontawesome-free/css/all.min.css" rel="stylesheet" type="text/css">
	<link rel="stylesheet" type="text/css" href="Apps/freelancer/containers/css/font-awesome.min.css">
	<link rel="stylesheet" type="text/css" href="Apps/freelancer/containers/lib/slick/slick.css">
	<link rel="stylesheet" type="text/css" href="Apps/freelancer/containers/lib/slick/slick-theme.css">
	<link rel="stylesheet" type="text/css" href="Apps/freelancer/containers/css/style.css">
	<link rel="stylesheet" type="text/css" href="Apps/freelancer/containers/css/responsive.css">
</head>


<body class="sign-in">
	

	<div class="wrapper">		

		<div class="sign-in-page">
			
			<div class="signin-popup">
				<div class="signin-pop">
					<div class="row">
						<div class="col-lg-6">
							<div class="cmp-info">
								<div class="cm-logo">
									<img src="Apps/freelancer/containers/images/js-logo.png" width="200" alt="">
									<p>Jamilsoft,  is a global freelancing platform and social networking where businesses and independent professionals connect and collaborate remotely</p>
								</div><!--cm-logo end-->	
								<img src="Apps/freelancer/containers/images/cm-main-img.png" alt="">			
							</div><!--cmp-info end-->
						</div>
						<div class="col-lg-6">
							<div class="login-sec">
								
								<ul class="sign-control">
									<li data-tab="tab-1" class="current"><a href="Apps/freelancer/containers/#" title="">Sign in</a></li>				
									<li data-tab="tab-2"><a href="Apps/freelancer/containers/#" title="">Sign up</a></li>				
								</ul>			
								<div class="sign_in_sec current" id="tab-1">
									
									<h3>Sign in</h3>
									<form action="processlogin" method="post">
										<div class="row">
											<div class="col-lg-12 no-pdd">
												<div class="sn-field">
													<input type="email" name="email" placeholder="Username">
													<i class="la la-user"></i>
												</div><!--sn-field end-->
											</div>
											<div class="col-lg-12 no-pdd">
												<div class="sn-field">
													<input type="password" name="password" placeholder="Password">
													<i class="la la-lock"></i>
												</div>
											</div>
											<div class="col-lg-12 no-pdd">
												<div class="checky-sec">
													<div class="fgt-sec">
														<input type="checkbox" name="cc" id="c1">
														<label for="c1">
															<span></span>
														</label>
														<small>Remember me</small>
													</div><!--fgt-sec end-->
													<a href="Apps/freelancer/containers/#" title="">Forgot Password?</a>
												</div>
											</div>
											<div class="col-lg-12 no-pdd">
												<button type="submit" name="loginbtn" value="submit">Sign in</button>
											</div>
										</div>
									</form>
									<div class="login-resources">
										<h4>Login Via Social Account</h4>
										<ul>
											<li><a href="Apps/freelancer/containers/#" title="" class="fb"><i class="fa fa-facebook"></i>Login Via Facebook</a></li>
											<li><a href="Apps/freelancer/containers/#" title="" class="tw"><i class="fa fa-twitter"></i>Login Via Twitter</a></li>
										</ul>
									</div><!--login-resources end-->
								</div><!--sign_in_sec end-->
								<div class="sign_in_sec" id="tab-2">
									<div class="signup-tab">
										<i class="fa fa-long-arrow-left"></i>
										<h2>User Type</h2>
										<ul>
											<li data-tab="tab-3" class="current"><a href="Apps/freelancer/containers/#" title="">User</a></li>
											<li data-tab="tab-4"><a href="Apps/freelancer/containers/#" title="">Company</a></li>
										</ul>
									</div><!--signup-tab end-->	
									<div class="dff-tab current" id="tab-3">
										<form method="post" action="processreg">
											<div class="row">
												<div class="col-lg-12 no-pdd">
													<div class="sn-field">
														<input type="hidden" name="account_type" value="standard">
														<input type="text" name="fullname" placeholder="Full Name">
														<i class="la la-user"></i>
													</div>
												</div>
												<div class="col-lg-12 no-pdd">
													<div class="sn-field">
														<input type="email" name="email" placeholder="email">
														<i class="fa fa-long-arrow-left"></i>
													</div>
												</div>
												<div class="col-lg-12 no-pdd">
													<div class="sn-field">
														<input type="text" name="country" placeholder="Country">
														<i class="la la-globe"></i>
													</div>
												</div>
												<!-- <div class="col-lg-12 no-pdd">
													<div class="sn-field">
														<select>
															<option>Category</option>
															<option>Category 1</option>
															<option>Category 2</option>
															<option>Category 3</option>
															<option>Category 4</option>
														</select>
														<i class="la la-dropbox"></i>
														<span><i class="fa fa-ellipsis-h"></i></span>
													</div>
												</div> -->
												<div class="col-lg-12 no-pdd">
													<div class="sn-field">
														<input type="password" name="password" placeholder="Password">
														<i class="la la-lock"></i>
													</div>
												</div>
												<div class="col-lg-12 no-pdd">
													<!-- <div class="sn-field">
														<input type="password" name="repeat-password" placeholder="Repeat Password">
														<i class="la la-lock"></i>
													</div> -->
												</div>
												<div class="col-lg-12 no-pdd">
													<div class="checky-sec st2">
														<div class="fgt-sec">
															<input type="checkbox" name="cc" id="c2" required>
															<label for="c2">
																<span></span>
															</label>
															<small>Yes, I understand and agree to the Jamilsoft Terms & Conditions.</small>
														</div><!--fgt-sec end-->
													</div>
												</div>
												<div class="col-lg-12 no-pdd">
													<button type="submit" name="regbtn" value="submit">Get Started</button>
												</div>
											</div>
										</form>
									</div><!--dff-tab end-->
									<div class="dff-tab" id="tab-4">
										<form method="post" action="processreg">
											<div class="row">
												<div class="col-lg-12 no-pdd">
													<div class="sn-field">
														<input type="text" name="company_name" placeholder="Company Name">
														<input type="hidden" name="account_type" value="premium">
														<i class="la la-building"></i>
													</div>
												</div>
												<div class="col-lg-12 no-pdd">
													<div class="sn-field">
														<input type="text" name="fullname" placeholder="Full Name">
														<i class="la la-building"></i>
													</div>
												</div>
												<div class="col-lg-12 no-pdd">
													<div class="sn-field">
														<input type="email" name="email" placeholder="Email">
														<i class="la la-building"></i>
													</div>
												</div>
												<div class="col-lg-12 no-pdd">
													<div class="sn-field">
														<input type="text" name="country" placeholder="Country">
														<i class="la la-globe"></i>
													</div>
												</div>
												<div class="col-lg-12 no-pdd">
													<div class="sn-field">
														<input type="password" name="password" placeholder="Password">
														<i class="la la-lock"></i>
													</div>
												</div>
												<div class="col-lg-12 no-pdd">
													<!-- <div class="sn-field">
														<input type="password" name="repeat-password" placeholder="Repeat Password">
														<i class="la la-lock"></i>
													</div> -->
												</div>
												<div class="col-lg-12 no-pdd">
													<div class="checky-sec st2">
														<div class="fgt-sec">
															<input type="checkbox" name="cc" id="c3" required>
															<label for="c3">
																<span></span>
															</label>
															<small>Yes, I understand and agree to the Jamilsoft Terms & Conditions.</small>
														</div><!--fgt-sec end-->
													</div>
												</div>
												<div class="col-lg-12 no-pdd">
													<button type="submit" name="regbtn" value="submit">Get Started</button>
												</div>
											</div>
										</form>
									</div><!--dff-tab end-->
								</div>		
							</div><!--login-sec end-->
						</div>
					</div>		
				</div><!--signin-pop end-->
			</div><!--signin-popup end-->
			<div class="footy-sec">
				<div class="container">
					<ul>
						<li><a href="Apps/freelancer/containers/help-center.html" title="">Help Center</a></li>
						<li><a href="Apps/freelancer/containers/about.html" title="">About</a></li>
						<li><a href="Apps/freelancer/containers/#" title="">Privacy Policy</a></li>
						<li><a href="Apps/freelancer/containers/#" title="">Community Guidelines</a></li>
						<li><a href="Apps/freelancer/containers/#" title="">Cookies Policy</a></li>
						<li><a href="Apps/freelancer/containers/#" title="">Career</a></li>
						<li><a href="Apps/freelancer/containers/forum.html" title="">Forum</a></li>
						<li><a href="Apps/freelancer/containers/#" title="">Language</a></li>
						<li><a href="Apps/freelancer/containers/#" title="">Copyright Policy</a></li>
					</ul>
					<p><img src="Apps/freelancer/containers/images/copy-icon.png" alt="">Copyright 2019</p>
				</div>
			</div><!--footy-sec end-->
		</div><!--sign-in-page end-->


	</div><!--theme-layout end-->



<script type="text/javascript" src="Apps/freelancer/containers/js/jquery.min.js"></script>
<script type="text/javascript" src="Apps/freelancer/containers/js/popper.js"></script>
<script type="text/javascript" src="Apps/freelancer/containers/js/bootstrap.min.js"></script>
<script type="text/javascript" src="Apps/freelancer/containers/lib/slick/slick.min.js"></script>
<script type="text/javascript" src="Apps/freelancer/containers/js/script.js"></script>
</body>

<!-- Mirrored from gambolthemes.net/Jamilsoft-new/sign-in.html by HTTrack Website Copier/3.x [XR&CO'2014], Sat, 29 Nov 2025 07:26:15 GMT -->
</html>