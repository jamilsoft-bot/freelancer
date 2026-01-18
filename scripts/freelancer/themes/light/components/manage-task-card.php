<li>
    <!-- Job Listing -->
    <div class="job-listing width-adjustment">

        <!-- Job Listing Details -->
        <div class="job-listing-details">

            <!-- Details -->
            <div class="job-listing-description">
                <h3 class="job-listing-title"><a href="#"> <?php echo $task['title'] ?> </a> <span class="dashboard-status-button yellow">Expiring</span></h3>

                <!-- Job Listing Footer -->
                <div class="job-listing-footer">
                    <ul>
                        <li><i class="icon-material-outline-access-time"></i> 23 hours left</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>

    <!-- Task Details -->
    <ul class="dashboard-task-info">
        <li><strong>0</strong><span>Bids</span></li>
        <li><strong>$
            <?php
                $avgBid = ($task['minbudget'] + $task['maxbudget']) / 2;
                echo number_format($avgBid, 2);?>
        </strong><span>Avg. Bid</span></li>
        <li><strong>$<?php echo $task['minbudget'] ?> - $ <?php echo $task['maxbudget'] ?> </strong><span>Hourly Rate</span></li>
    </ul>

    <!-- Buttons -->
    <div class="buttons-to-right always-visible">
        <a href="dashboard-manage-bidders.html" class="button ripple-effect"><i class="icon-material-outline-supervisor-account"></i> Manage Bidders <span class="button-info">0</span></a>
        <a href="#" class="button gray ripple-effect ico" title="Edit" data-tippy-placement="top"><i class="icon-feather-edit"></i></a>
        <a href="?action=managetasks&del=<?php echo $task['post_id'] ?>&id=<?php echo $task['post_id'] ?>" class="button gray ripple-effect ico" title="Remove" data-tippy-placement="top"><i class="icon-feather-trash-2"></i></a>
    </div>
</li>