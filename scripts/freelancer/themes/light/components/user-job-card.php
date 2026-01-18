<li>
    <!-- Job Listing -->
    <div class="job-listing">

        <!-- Job Listing Details -->
        <div class="job-listing-details">

            <!-- Logo -->
            <!-- 											<a href="#" class="job-listing-company-logo">
												<img src="images/company-logo-05.png" alt="">
											</a> -->

            <!-- Details -->
            <div class="job-listing-description">
                <?php $jobStatus = $job['status'] ?? 'open'; ?>
                <h3 class="job-listing-title">
                    <a href="fdashboard?action=jobproposals&job_id=<?php echo $job['post_id']; ?>"><?php echo htmlspecialchars($job['title']); ?></a>
                    <span class="dashboard-status-button <?php echo $jobStatus === 'open' ? 'green' : 'red'; ?>">
                        <?php echo ucfirst($jobStatus); ?>
                    </span>
                </h3>

                <!-- Job Listing Footer -->
                <div class="job-listing-footer">
                    <ul>
                        <?php $createdAt = $job['created_at'] ?? $job['date'] ?? null; ?>
                        <li><i class="icon-material-outline-date-range"></i> Posted on <?php echo $createdAt ? get_default_date($createdAt) : 'N/A'; ?></li>
                        <li><i class="icon-material-outline-date-range"></i> Expiring on 
                        <?php 
                        if ($createdAt) {
                            $strdate = get_default_date($createdAt);
                            $dat = DateTime::createFromFormat("M d, Y", $strdate);
                            if ($dat) {
                                $dat->modify("+5 days");
                                echo $dat->format("M d, Y");
                            } else {
                                echo 'N/A';
                            }
                        } else {
                            echo 'N/A';
                        }
                        
                        ?> </li>
                    </ul>
                </div>
            </div>
        </div>
    </div>

    <!-- Buttons -->
    <div class="buttons-to-right always-visible">
        <a href="fdashboard?action=jobproposals&job_id=<?php echo $job['post_id']; ?>" class="button ripple-effect"><i class="icon-material-outline-supervisor-account"></i> View Proposals</a>
        <a href="fapi?action=togglejobstatus&job_id=<?php echo $job['post_id']; ?>" class="button gray ripple-effect ico" title="Toggle Status" data-tippy-placement="top"><i class="icon-feather-refresh-ccw"></i></a>
        <a href="?action=managejobs&del=<?php echo $job['post_id'] ?>&id=<?php echo $job['post_id'] ?>" class="button gray ripple-effect ico" title="Remove" data-tippy-placement="top"><i class="icon-feather-trash-2"></i></a>
    </div>
</li>
