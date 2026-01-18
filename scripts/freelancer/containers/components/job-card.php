<?php $createdAt = $job['created_at'] ?? null; ?>
<div class="post-bar">
											<div class="post_topbar">
												<div class="usy-dt">
													<img src="scripts/freelancer/containers/images/resources/us-pic.png" alt="">
													<div class="usy-name">
														<h3>Client</h3>
														<span><img src="scripts/freelancer/containers/images/clock.png" alt=""><?php echo $createdAt ? get_default_date($createdAt) : 'Recently'; ?></span>
													</div>
												</div>
												<div class="ed-opts">
													<a href="#" title="" class="ed-opts-open"><i class="la la-ellipsis-v"></i></a>
													<ul class="ed-options">
													<li><a href="?action=applyjob&id=<?php echo $job['post_id']; ?>" title="">View Job</a></li>
													</ul>
												</div>
											</div>
											<div class="epi-sec">
												<ul class="descp">
													<li><img src="scripts/freelancer/containers/images/icon8.png" alt=""><span>Client</span></li>
													<li><img src="scripts/freelancer/containers/images/icon9.png" alt=""><span><?php echo htmlspecialchars($job['location']); ?></span></li>
												</ul>
												<ul class="bk-links">
													<li><a href="#" title=""><i class="la la-bookmark"></i></a></li>
													<li><a href="#" title=""><i class="la la-envelope"></i></a></li>
												</ul>
											</div>
											<div class="job_descp">
												<h3><?php echo htmlspecialchars($job['title']); ?></h3>
												<ul class="job-dt">
													<li><a href="#" title=""><?php echo htmlspecialchars($job['jobtype']); ?></a></li>
													<li><span>$<?php echo htmlspecialchars($job['minbudget']); ?> - $<?php echo htmlspecialchars($job['maxbudget']); ?></span></li>
												</ul>
												<p><?php echo nl2br(htmlspecialchars($job['description'])); ?> <a href="?action=applyjob&id=<?php echo $job['post_id']; ?>" title="">view more</a></p>
												<ul class="skill-tags">
													<?php if (!empty($job['keywords'])) { ?>
														<?php foreach (explode(',', $job['keywords']) as $keyword) { ?>
															<li><a href="#" title=""><?php echo htmlspecialchars(trim($keyword)); ?></a></li>
														<?php } ?>
													<?php } ?>
												</ul>
											</div>
											<div class="job-status-bar">
												<ul class="like-com">
													<li>
														<a href="?action=applyjob&id=<?php echo $job['post_id']; ?>"><i class="fas fa-paper-plane"></i> Apply</a>
													</li> 
													<li><a href="?action=applyjob&id=<?php echo $job['post_id']; ?>" class="com"><i class="fas fa-comment-alt"></i> View</a></li>
												</ul>
												<a href="?action=applyjob&id=<?php echo $job['post_id']; ?>"><i class="fas fa-eye"></i>View Details</a>
											</div>
										</div>
