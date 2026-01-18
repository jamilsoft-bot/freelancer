<?php
$displayName = isset($navUser['fullname']) ? $navUser['fullname'] : 'User';
$displayRole = isset($navUser['account_type']) ? ucfirst($navUser['account_type']) : 'Member';
?>
<div class="user-status">

								<!-- User Name / Avatar -->
								<div class="user-details">
									<div class="user-avatar status-online"><img src="assets/images/usersmall.png" alt=""></div>
									<div class="user-name">
										<?php echo htmlspecialchars($displayName); ?> <span><?php echo htmlspecialchars($displayRole); ?></span>
									</div>
								</div>

								<!-- User Status Switcher -->
								<div class="status-switch" id="snackbar-user-status">
									<label class="user-online current-status">Online</label>
									<label class="user-invisible">Invisible</label>
									<!-- Status Indicator -->
									<span class="status-indicator" aria-hidden="true"></span>
								</div>
							</div>

							<ul class="user-menu-small-nav">
								<li><a href="fdashboard"><i class="icon-material-outline-dashboard"></i> Dashboard</a></li>
								<li><a href="fupdateprofile"><i class="icon-material-outline-settings"></i> Settings</a></li>
								<li><a href="logout"><i class="icon-material-outline-power-settings-new"></i> Logout</a></li>
							</ul>
