<?php $__env->startSection('title', 'Dashboard'); ?>

<?php $__env->startPush('styles'); ?>
<style>
    .dashboard-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 15px;
        margin-bottom: 30px;
    }

    .dashboard-header h1 {
        font-size: 26px;
        font-weight: 800;
        margin: 0;
    }

    .dashboard-subtitle {
        color: #78716c;
        font-size: 13px;
        margin-top: 7px;
    }

    .welcome-banner {
        background: linear-gradient(120deg, #b7791f, #d9a85b);
        color: white;
        border-radius: 18px;
        padding: 30px;
        margin-bottom: 25px;
    }

    .welcome-banner h2 {
        font-size: 23px;
        margin: 0 0 10px;
    }

    .welcome-banner p {
        font-size: 13px;
        margin: 0;
        opacity: .95;
    }

    .dashboard-stats {
        display: grid;
        grid-template-columns: repeat(4, minmax(0, 1fr));
        gap: 18px;
    }

    .dashboard-stat {
        background: white;
        border: 1px solid #eee;
        padding: 23px;
        border-radius: 15px;
        min-width: 0;
    }

    .dashboard-stat-icon {
        font-size: 24px;
        margin-bottom: 15px;
    }

    .dashboard-stat-label {
        color: #78716c;
        font-size: 12px;
    }

    .dashboard-stat-value {
        font-size: 27px;
        font-weight: 800;
        margin-top: 12px;
        overflow-wrap: anywhere;
    }

    .dashboard-grid {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 20px;
        margin-top: 25px;
    }

    .dashboard-panel {
        background: white;
        border: 1px solid #eee;
        padding: 23px;
        border-radius: 15px;
        min-width: 0;
    }

    .dashboard-panel h3 {
        font-size: 16px;
        margin: 0 0 18px;
    }

    .dashboard-table-wrap {
        width: 100%;
        overflow-x: auto;
    }

    .dashboard-table {
        width: 100%;
        border-collapse: collapse;
        font-size: 13px;
    }

    .dashboard-table th,
    .dashboard-table td {
        padding: 12px 10px;
        border-bottom: 1px solid #f0eeeb;
        text-align: left;
        white-space: nowrap;
    }

    .dashboard-table th {
        color: #78716c;
        font-weight: 600;
        background: #faf9f7;
    }

    .dashboard-badge {
        display: inline-block;
        padding: 5px 9px;
        border-radius: 20px;
        background: #f5e2c5;
        color: #8a5a16;
        font-size: 11px;
        font-weight: 700;
    }

    .dashboard-empty {
        color: #a8a29e;
        text-align: center;
        padding: 25px 10px;
        font-size: 13px;
    }

    .dashboard-link {
        color: #a66b18;
        text-decoration: none;
        font-size: 12px;
        font-weight: 700;
    }

    .dashboard-link:hover {
        text-decoration: underline;
    }

    @media(max-width: 1000px) {
        .dashboard-stats {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }
    }

    @media(max-width: 650px) {
        .dashboard-header {
            align-items: flex-start;
        }

        .dashboard-header h1 {
            font-size: 21px;
        }

        .welcome-banner {
            padding: 22px;
        }

        .welcome-banner h2 {
            font-size: 19px;
        }

        .dashboard-stats {
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 10px;
        }

        .dashboard-stat {
            padding: 16px;
        }

        .dashboard-stat-value {
            font-size: 23px;
        }

        .dashboard-grid {
            grid-template-columns: 1fr;
            gap: 15px;
        }

        .dashboard-panel {
            padding: 17px;
        }
    }

    @media(max-width: 360px) {
        .dashboard-stats {
            grid-template-columns: 1fr;
        }
    }
</style>
<?php $__env->stopPush(); ?>

<?php $__env->startSection('content'); ?>

<div class="dashboard-header">
    <div>
        <h1>Dashboard</h1>
        <p class="dashboard-subtitle">
            ផ្ទាំងគ្រប់គ្រងកម្មវិធីអាពាហ៍ពិពាហ៍
        </p>
    </div>
</div>

<section class="welcome-banner">
    <h2>Welcome to Wedding Admin 💍</h2>
    <p>Manage your wedding guests, events and photo gallery in one place.</p>
</section>

<section class="dashboard-stats">

    <div class="dashboard-stat">
        <div class="dashboard-stat-icon">♙</div>
        <div class="dashboard-stat-label">Total RSVP Records</div>
        <div class="dashboard-stat-value"><?php echo e(number_format($totalGuestRecords)); ?></div>
    </div>

    <div class="dashboard-stat">
        <div class="dashboard-stat-icon">♧</div>
        <div class="dashboard-stat-label">Total People</div>
        <div class="dashboard-stat-value"><?php echo e(number_format($totalGuests)); ?></div>
    </div>

    <div class="dashboard-stat">
        <div class="dashboard-stat-icon">✓</div>
        <div class="dashboard-stat-label">Confirmed People</div>
        <div class="dashboard-stat-value"><?php echo e(number_format($confirmedGuests)); ?></div>
    </div>

    <div class="dashboard-stat">
        <div class="dashboard-stat-icon">◷</div>
        <div class="dashboard-stat-label">Pending RSVP Records</div>
        <div class="dashboard-stat-value"><?php echo e(number_format($pendingGuestRecords)); ?></div>
    </div>

    <div class="dashboard-stat">
        <div class="dashboard-stat-icon">✕</div>
        <div class="dashboard-stat-label">Declined RSVP Records</div>
        <div class="dashboard-stat-value"><?php echo e(number_format($declinedGuestRecords)); ?></div>
    </div>

    <div class="dashboard-stat">
        <div class="dashboard-stat-icon">✓</div>
        <div class="dashboard-stat-label">Checked-in People</div>
        <div class="dashboard-stat-value"><?php echo e(number_format($checkedInGuests)); ?></div>
    </div>

    <div class="dashboard-stat">
        <div class="dashboard-stat-icon">▧</div>
        <div class="dashboard-stat-label">Total Photos</div>
        <div class="dashboard-stat-value"><?php echo e(number_format($totalPhotos)); ?></div>
    </div>

    <div class="dashboard-stat">
        <div class="dashboard-stat-icon">◷</div>
        <div class="dashboard-stat-label">Pending Photos</div>
        <div class="dashboard-stat-value"><?php echo e(number_format($pendingPhotos)); ?></div>
    </div>

</section>


<!-- WEDDING ANALYTICS -->
<section class="dashboard-grid">

    
    <div class="dashboard-panel">
        <h3>RSVP Trend</h3>
        <p style="color:#8a8175; font-size:13px; margin:5px 0 20px;">
            RSVP submissions during the last 7 days
        </p>

        <?php
            $maxRsvpCount = max(1, (int) $rsvpTrend->max('count'));
        ?>

        <div style="display:flex; flex-direction:column; gap:15px;">
            <?php $__currentLoopData = $rsvpTrend; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $point): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <?php
                    $barWidth = $point['count'] > 0
                        ? max(3, ($point['count'] / $maxRsvpCount) * 100)
                        : 0;
                ?>

                <div>
                    <div style="display:flex; justify-content:space-between; gap:12px; margin-bottom:6px; font-size:13px;">
                        <span style="color:#62594e;"><?php echo e($point['label']); ?></span>
                        <strong style="color:#8a5a16;"><?php echo e(number_format($point['count'])); ?></strong>
                    </div>

                    <div style="height:9px; background:#f3eee6; border-radius:20px; overflow:hidden;">
                        <div style="height:100%; width:<?php echo e($barWidth); ?>%; background:linear-gradient(90deg,#d9a85b,#b7791f); border-radius:20px;"></div>
                    </div>
                </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </div>

        <p style="font-size:12px; color:#9a9186; margin-top:18px;">
            Count represents RSVP records, not individual guests.
        </p>
    </div>

    
    <div class="dashboard-panel">
        <h3>Guest Distribution</h3>
        <p style="color:#8a8175; font-size:13px; margin:5px 0 20px;">
            Confirmed people by wedding side
        </p>

        <?php if(($groomConfirmedPeople + $brideConfirmedPeople) > 0): ?>

            <div style="display:flex; height:14px; width:100%; overflow:hidden; border-radius:20px; background:#f3eee6; margin-bottom:22px;">
                <div style="width:<?php echo e($groomDistributionRate); ?>%; background:#b7791f;"></div>
                <div style="width:<?php echo e($brideDistributionRate); ?>%; background:#d9a85b;"></div>
            </div>

            <div style="display:flex; flex-direction:column; gap:20px;">

                <div>
                    <div style="display:flex; justify-content:space-between; gap:12px; align-items:center; margin-bottom:8px;">
                        <div style="display:flex; align-items:center; gap:9px;">
                            <span style="width:11px; height:11px; border-radius:50%; background:#b7791f;"></span>
                            <strong style="color:#62594e;">Groom's Side</strong>
                        </div>
                        <strong style="color:#8a5a16;">
                            <?php echo e(number_format($groomConfirmedPeople)); ?>

                            <span style="font-size:12px; font-weight:400;">(<?php echo e($groomDistributionRate); ?>%)</span>
                        </strong>
                    </div>
                    <div style="height:9px; background:#f3eee6; border-radius:20px; overflow:hidden;">
                        <div style="height:100%; width:<?php echo e($groomDistributionRate); ?>%; background:#b7791f; border-radius:20px;"></div>
                    </div>
                </div>

                <div>
                    <div style="display:flex; justify-content:space-between; gap:12px; align-items:center; margin-bottom:8px;">
                        <div style="display:flex; align-items:center; gap:9px;">
                            <span style="width:11px; height:11px; border-radius:50%; background:#d9a85b;"></span>
                            <strong style="color:#62594e;">Bride's Side</strong>
                        </div>
                        <strong style="color:#8a5a16;">
                            <?php echo e(number_format($brideConfirmedPeople)); ?>

                            <span style="font-size:12px; font-weight:400;">(<?php echo e($brideDistributionRate); ?>%)</span>
                        </strong>
                    </div>
                    <div style="height:9px; background:#f3eee6; border-radius:20px; overflow:hidden;">
                        <div style="height:100%; width:<?php echo e($brideDistributionRate); ?>%; background:#d9a85b; border-radius:20px;"></div>
                    </div>
                </div>

            </div>

        <?php else: ?>
            <div class="dashboard-empty">
                No confirmed guests yet.
            </div>
        <?php endif; ?>

        <p style="font-size:12px; color:#9a9186; margin-top:22px;">
            Based on confirmed guest count.
        </p>
    </div>

</section>

<!-- WEDDING EVENT ANALYTICS -->
<section class="dashboard-grid">

    
    <div class="dashboard-panel">
        <h3>RSVP Confirmation Rate</h3>
        <p style="color:#8a8175; font-size:13px; margin:5px 0 20px;">
            Percentage of RSVP records that are confirmed
        </p>

        <div style="font-size:34px; font-weight:700; color:#b7791f;">
            <?php echo e(number_format($rsvpConfirmationRate, 1)); ?>%
        </div>

        <div style="height:11px; background:#f3eee6; border-radius:20px; overflow:hidden; margin-top:14px;">
            <div style="height:100%; width:<?php echo e(min(100, $rsvpConfirmationRate)); ?>%; background:linear-gradient(90deg,#d9a85b,#b7791f); border-radius:20px;"></div>
        </div>

        <p style="font-size:12px; color:#9a9186; margin-top:14px;">
            Confirmed RSVP records compared with all RSVP records.
        </p>
    </div>

    
    <div class="dashboard-panel">
        <h3>Guest Attendance Rate</h3>
        <p style="color:#8a8175; font-size:13px; margin:5px 0 20px;">
            Confirmed guests who have checked in
        </p>

        <div style="font-size:34px; font-weight:700; color:#b7791f;">
            <?php echo e(number_format($attendanceRate, 1)); ?>%
        </div>

        <div style="height:11px; background:#f3eee6; border-radius:20px; overflow:hidden; margin-top:14px;">
            <div style="height:100%; width:<?php echo e(min(100, $attendanceRate)); ?>%; background:linear-gradient(90deg,#d9a85b,#b7791f); border-radius:20px;"></div>
        </div>

        <div style="display:flex; justify-content:space-between; gap:12px; margin-top:14px; font-size:13px;">
            <span style="color:#62594e;">Checked In</span>
            <strong><?php echo e(number_format($checkedInGuests)); ?></strong>
        </div>
        <div style="display:flex; justify-content:space-between; gap:12px; margin-top:7px; font-size:13px;">
            <span style="color:#62594e;">Confirmed Guests</span>
            <strong><?php echo e(number_format($confirmedGuests)); ?></strong>
        </div>
    </div>

    
    <div class="dashboard-panel">
        <h3>Photo Upload Activity</h3>
        <p style="color:#8a8175; font-size:13px; margin:5px 0 20px;">
            Photos uploaded during the last 7 days
        </p>

        <?php
            $maxPhotoCount = max(1, (int) $photoUploadTrend->max('count'));
        ?>

        <div style="display:flex; flex-direction:column; gap:15px;">
            <?php $__currentLoopData = $photoUploadTrend; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $point): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <?php
                    $photoBarWidth = $point['count'] > 0
                        ? max(3, ($point['count'] / $maxPhotoCount) * 100)
                        : 0;
                ?>

                <div>
                    <div style="display:flex; justify-content:space-between; gap:12px; margin-bottom:6px; font-size:13px;">
                        <span style="color:#62594e;"><?php echo e($point['label']); ?></span>
                        <strong style="color:#8a5a16;"><?php echo e(number_format($point['count'])); ?></strong>
                    </div>

                    <div style="height:9px; background:#f3eee6; border-radius:20px; overflow:hidden;">
                        <div style="height:100%; width:<?php echo e($photoBarWidth); ?>%; background:linear-gradient(90deg,#d9a85b,#b7791f); border-radius:20px;"></div>
                    </div>
                </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </div>
    </div>

    
    <div class="dashboard-panel">
        <h3>Expected vs Checked-in Guests</h3>
        <p style="color:#8a8175; font-size:13px; margin:5px 0 20px;">
            Confirmed guests compared with guests checked in
        </p>

        <div style="display:flex; justify-content:space-between; gap:12px; margin-bottom:9px;">
            <span style="color:#62594e; font-size:13px;">Expected Guests</span>
            <strong style="color:#8a5a16;"><?php echo e(number_format($expectedGuests)); ?></strong>
        </div>

        <div style="height:13px; background:#f3eee6; border-radius:20px; overflow:hidden; margin-bottom:22px;">
            <div style="height:100%; width:100%; background:#eadcc5; border-radius:20px;"></div>
        </div>

        <div style="display:flex; justify-content:space-between; gap:12px; margin-bottom:9px;">
            <span style="color:#62594e; font-size:13px;">Checked-in Guests</span>
            <strong style="color:#8a5a16;"><?php echo e(number_format($checkedInGuests)); ?></strong>
        </div>

        <div style="height:13px; background:#f3eee6; border-radius:20px; overflow:hidden;">
            <div style="height:100%; width:<?php echo e(min(100, $expectedGuests > 0 ? ($checkedInGuests / $expectedGuests) * 100 : 0)); ?>%; background:linear-gradient(90deg,#d9a85b,#b7791f); border-radius:20px;"></div>
        </div>

        <div style="display:flex; justify-content:space-between; gap:12px; margin-top:18px; padding-top:13px; border-top:1px solid #f0ebe4; font-size:13px;">
            <span style="color:#62594e;">Remaining Guests</span>
            <strong style="color:#b7791f;"><?php echo e(number_format($remainingGuests)); ?></strong>
        </div>
    </div>

</section>

<section class="dashboard-grid">

    <div class="dashboard-panel">
        <h3>Guest Overview</h3>

        <div class="dashboard-table-wrap">
            <table class="dashboard-table">
                <thead>
                    <tr>
                        <th>Status</th>
                        <th>Guests</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td>Confirmed</td>
                        <td><?php echo e(number_format($confirmedGuests)); ?></td>
                    </tr>
                    <tr>
                        <td>Pending</td>
                        <td><?php echo e(number_format($pendingGuests)); ?></td>
                    </tr>
                    <tr>
                        <td>Declined</td>
                        <td><?php echo e(number_format($declinedGuests)); ?></td>
                    </tr>
                    <tr>
                        <td>Checked In</td>
                        <td><?php echo e(number_format($checkedInGuests)); ?></td>
                    </tr>
                </tbody>
            </table>
        </div>

        <p style="margin-top:15px;">
            <a class="dashboard-link" href="<?php echo e(route('admin.guests.index')); ?>">
                View All Guests →
            </a>
        </p>
    </div>

    <div class="dashboard-panel">
        <h3>Guest Side Overview</h3>

        <div class="dashboard-table-wrap">
            <table class="dashboard-table">
                <thead>
                    <tr>
                        <th>Guest Side</th>
                        <th>RSVP Records</th>
                        <th>Confirmed People</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td>Groom's Side</td>
                        <td><?php echo e(number_format($groomGuestRecords)); ?></td>
                        <td><?php echo e(number_format($groomConfirmedPeople)); ?></td>
                    </tr>
                    <tr>
                        <td>Bride's Side</td>
                        <td><?php echo e(number_format($brideGuestRecords)); ?></td>
                        <td><?php echo e(number_format($brideConfirmedPeople)); ?></td>
                    </tr>
                </tbody>
            </table>
        </div>

        <p style="margin-top:15px;">
            <a class="dashboard-link" href="<?php echo e(route('admin.guests.index')); ?>">
                Manage Guest List →
            </a>
        </p>
    </div>

    <div class="dashboard-panel">
        <h3>Check-in Progress</h3>

        <div style="display:flex; justify-content:space-between; align-items:center; gap:12px; margin:18px 0 10px;">
            <strong style="font-size:28px; color:#b7791f;">
                <?php echo e(number_format($checkInRate, 1)); ?>%
            </strong>
            <span style="color:#777; font-size:13px;">Attendance Progress</span>
        </div>

        <div
            role="progressbar"
            aria-label="Guest check-in progress"
            aria-valuenow="<?php echo e($checkInRate); ?>"
            aria-valuemin="0"
            aria-valuemax="100"
            style="width:100%; height:12px; background:#f0e8dc; border-radius:20px; overflow:hidden;"
        >
            <div style="height:100%; width:<?php echo e(min(100, max(0, $checkInRate))); ?>%; background:#b7791f; border-radius:20px; transition:width .3s ease;"></div>
        </div>

        <div style="display:flex; justify-content:space-between; gap:12px; margin-top:16px;">
            <div>
                <div style="font-size:12px; color:#777;">Checked In</div>
                <strong><?php echo e(number_format($checkedInGuests)); ?></strong>
            </div>

            <div style="text-align:right;">
                <div style="font-size:12px; color:#777;">Not Yet Arrived</div>
                <strong><?php echo e(number_format(max(0, $confirmedGuests - $checkedInGuests))); ?></strong>
            </div>
        </div>

        <p style="margin-top:15px;">
            <a class="dashboard-link" href="<?php echo e(route('admin.guests.index')); ?>">
                Manage Check-in →
            </a>
        </p>
    </div>

    <div class="dashboard-panel">
        <h3>Photo Gallery Overview</h3>

        <div class="dashboard-table-wrap">
            <table class="dashboard-table">
                <tbody>
                    <tr>
                        <td>Total Photos</td>
                        <td><?php echo e(number_format($totalPhotos)); ?></td>
                    </tr>
                    <tr>
                        <td>Pending Approval</td>
                        <td><?php echo e(number_format($pendingPhotos)); ?></td>
                    </tr>
                    <tr>
                        <td>Approved</td>
                        <td><?php echo e(number_format($approvedPhotos)); ?></td>
                    </tr>
                </tbody>
            </table>
        </div>

        <p style="margin-top:15px;">
            <a class="dashboard-link" href="<?php echo e(route('admin.photos.index')); ?>">
                Manage Photos →
            </a>
        </p>
    </div>

    <div class="dashboard-panel">
        <h3>Recent Guests</h3>

        <?php if($recentGuests->isNotEmpty()): ?>
            <div class="dashboard-table-wrap">
                <table class="dashboard-table">
                    <thead>
                        <tr>
                            <th>Name</th>
                            <th>Guests</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $__currentLoopData = $recentGuests; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $guest): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <tr>
                                <td><?php echo e($guest->full_name); ?></td>
                                <td><?php echo e($guest->guest_count); ?></td>
                                <td>
                                    <span class="dashboard-badge">
                                        <?php echo e(ucfirst($guest->rsvp_status)); ?>

                                    </span>
                                </td>
                            </tr>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </tbody>
                </table>
            </div>
        <?php else: ?>
            <div class="dashboard-empty">
                No guests registered yet.
            </div>
        <?php endif; ?>

        <a class="dashboard-link" href="<?php echo e(route('admin.guests.index')); ?>">
            View Guest Management →
        </a>
    </div>

    <div class="dashboard-panel">
        <h3>Upcoming Wedding Events</h3>

        <?php if($upcomingEvents->isNotEmpty()): ?>
            <div class="dashboard-table-wrap">
                <table class="dashboard-table">
                    <thead>
                        <tr>
                            <th>Event</th>
                            <th>Date</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $__currentLoopData = $upcomingEvents; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $event): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <tr>
                                <td>
                                    <?php echo e($event->title_en ?: $event->title_km); ?>

                                </td>
                                <td>
                                    <?php echo e($event->starts_at->format('d M Y, H:i')); ?>

                                </td>
                            </tr>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </tbody>
                </table>
            </div>
        <?php else: ?>
            <div class="dashboard-empty">
                No upcoming published events.
            </div>
        <?php endif; ?>

        <a class="dashboard-link" href="<?php echo e(route('admin.events.index')); ?>">
            Manage Wedding Events →
        </a>
    </div>

</section>

<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.admin', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /Users/Pech/Documents/Pech/wedding-mini-app/resources/views/admin/dashboard.blade.php ENDPATH**/ ?>