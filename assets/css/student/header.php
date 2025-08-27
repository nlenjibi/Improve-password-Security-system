<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $title ?></title>
    <link rel="shortcut icon" href="<?= ROOT("assets/images/icon.ico") ?>" type="image/x-icon">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.0/css/bootstrap.min.css">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css" rel="stylesheet">


    <!-- Use Bootstrap 5 CDN (current version) -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>

    <!-- DataTables for Bootstrap 5 -->
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.7/css/dataTables.bootstrap5.min.css">
    <script src="https://cdn.datatables.net/1.13.7/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.7/js/dataTables.bootstrap5.min.js"></script>


    <link rel="stylesheet" type="text/css" href="<?= ROOT ?>/assets/css/admin-styles.css">
    <style>
        .notification-wrapper {
            position: relative;
            display: inline-block;
        }

        #notification-count {
            position: absolute;
            top: -1px;
            right: -1px;
            background: red;
            color: white;
            font-size: 10px;
            padding: 2px 6px;
            border-radius: 50%;
            display: none;
        }
    </style>

</head>

<body>

    <nav class="navbar navbar-expand-lg navbar-dark bg-dark mb-4 position-fixed w-100"
        style="z-index: 1050; top: 0; left: 0;">
        <div class="container-fluid">
            <a class="navbar-brand" href="<?= ROOT('staff') ?>">
                <i class="fas fa-graduation-cap me-1"></i> MIS Student Portal
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNavbar"
                aria-controls="mainNavbar" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="mainNavbar">
                <ul class="navbar-nav ms-auto mb-2 mb-lg-0 align-items-center">
                    <li class="nav-item ">
                        <a href="<?=ROOT('stu_notifications')?>" class="notification-wrapper nav-link <?= URL(0) === 'stu_notifications' ? 'active' : '' ?>">
                            <i class="fas fa-bell me-1 "></i>
                            <span id="notification-count" style="display:none;">0</span>
                        </a>
                    </li>
                    <!-- <li class="nav-item">
                    <a class="nav-link" href="<?= ROOT('staffprofile') ?>"><i class="fas fa-user me-1"></i> Profile</a>
                </li> -->
                    <li class="nav-item">
                        <a class="nav-link" href="<?= ROOT('logout') ?>"><i class="fas fa-sign-out-alt me-1"></i>
                            Logout</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>
    <!-- Add padding to body to prevent content being hidden under the fixed navbar -->
    <style>
        body {
            padding-top: 66px;
        }

        @media (max-width: 991.98px) {
            body {
                padding-top: 66px;
            }
        }
    </style>
    <div class="d-flex">
        <nav class="sidebar d-flex flex-column flex-shrink-0 position-fixed">
            <button class="toggle-btn" onclick="toggleSidebar()">
                <i class="fas fa-chevron-left"></i>
            </button>

            <div class="profile-section mt-1 mb-2 p-2">
                <div class="d-flex align-items-center">
                    <!-- <img src="<?= get_image($_SESSION['USER']['profile']) ?>" style="height:60px" class="rounded-circle" alt="Profile"> -->
                    <div class="ms-3 profile-info">
                        <h5 class="text-white mb-0 text-center "><?= ucfirst($_SESSION['USER']['username']) ?></h5>
                        <small class="text-white">Student</small>
                    </div>
                </div>
            </div>

            <div class="nav flex-column gap-1 px-1">
                <a href="<?= ROOT('student') ?>"
                    class="sidebar-link <?= URL(0) === 'student' ? 'active' : '' ?> text-decoration-none py-2 px-2 d-flex align-items-center">
                    <i class="fas fa-tachometer-alt me-2"></i>
                    <span class="hide-on-collapse small">Dashboard</span>
                </a>
                <a href="<?= ROOT('view_results') ?>"
                    class="sidebar-link <?= URL(0) === 'view_results' ? 'active' : '' ?> text-decoration-none py-2 px-2 d-flex align-items-center">
                    <i class="fas fa-chart-bar me-2"></i>
                    <span class="hide-on-collapse small">View Results</span>
                </a>
                <a href="<?= ROOT('course_reg') ?>"
                    class="sidebar-link <?= URL(0) === 'course_reg' ? 'active' : '' ?> text-decoration-none py-2 px-2 d-flex align-items-center">
                    <i class="fas fa-clipboard-list me-2"></i>
                    <span class="hide-on-collapse small">Registration</span>
                </a>
                <a href="<?= ROOT('stu_reports') ?>"
                    class="sidebar-link <?= URL(0) === 'stu_reports' ? 'active' : '' ?> text-decoration-none py-2 px-2 d-flex align-items-center">
                    <i class="fas fa-calendar-check me-2"></i>
                    <span class="hide-on-collapse small">View Reports</span>
                </a>
                <!-- <a href="<?= ROOT('stu_assessment') ?>" class="sidebar-link <?= URL(0) === 'stu_assessment' ? 'active' : '' ?> text-decoration-none py-2 px-2 d-flex align-items-center">
                <i class="fas fa-tasks me-2"></i>
                <span class="hide-on-collapse small">View Assessments</span>
            </a> -->

            </div>

            <!-- <div style="height: 100px;"></div> -->






        </nav>

      <script>
$(document).ready(function () {
    const bellIconWrapper = $('a[href="<?= ROOT('stu_notifications') ?>"]');

    // Make sure the notification badge exists
    if (bellIconWrapper.length && !bellIconWrapper.find('#notification-count').length) {
        bellIconWrapper.append('<span id="notification-count">0</span>');
    }

    function fetchUnreadNotifications() {
        $.ajax({
            url: "<?= ROOT('stu_notifications/unread_notifications_count') ?>",
            method: "GET",
            headers: {
                'X-Requested-With': 'XMLHttpRequest',
                'X-CSRF-TOKEN': '<?= $_SESSION['USER']['csrf_token'] ?? '' ?>'
            },
            success: function (data) {
                if (data.unread_count > 0) {
                    $('#notification-count').text(data.unread_count).show();
                } else {
                    $('#notification-count').hide();
                }
            }
        });
    }

    fetchUnreadNotifications();
    setInterval(fetchUnreadNotifications, 30000); // Refresh every 30s
});
</script>
