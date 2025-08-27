<?= render('student/header', ['title' => $title]) ?>
<link rel="stylesheet" type="text/css" href="<?= ROOT('/assets/css/profileNot.css') ?>">

<main class="main-content">
    <div class="container-xl px-4 mt-4">
        <nav class="nav nav-borders">
            <a class="nav-link <?= URL(1) === '' ? 'active' : '' ?> ms-0" href="<?= ROOT('student') ?>">Profile</a>
            <a class="nav-link <?= URL(1) === 'security' ? 'active' : '' ?>"
                href="<?= ROOT('student/security') ?>">Security</a>
            <a class="nav-link <?= URL(1) === 'notification' ? 'active' : '' ?>"
                href="<?= ROOT('student/notification') ?>">Notifications</a>
        </nav>
        <hr class="mt-0 mb-4">

        <div class="row">
            <div class="col-lg-8">
                <!-- Email notifications preferences card-->
                <div class="card card-header-actions mb-4">
                    <div class="card-header d-flex justify-content-between align-items-center">
                        <span>Email Notifications</span>
                        <div class="form-check form-switch">
                            <input class="form-check-input" id="emailNotificationsToggle" type="checkbox">
                            <label class="form-check-label" for="emailNotificationsToggle"></label>
                        </div>
                    </div>
                    <div class="card-body" id="emailNotificationsContent">
                        <form id="emailNotificationsForm">
                            <!-- Form Group (default email)-->
                            <div class="mb-3">
                                <label class="small mb-1" for="inputNotificationEmail">Default notification
                                    email</label>
                                <input class="form-control" id="inputNotificationEmail" name="notification_email"
                                    type="email" readonly>
                                <div class="form-text">This email address cannot be changed here. Update it in your
                                    profile settings.</div>
                            </div>

                            <!-- Form Group (email updates checkboxes)-->
                            <div class="mb-0">
                                <label class="small mb-2">Choose which types of email updates you receive</label>

                                <div class="form-check mb-2">
                                    <input class="form-check-input" id="checkAccountChanges"
                                        name="email_account_changes" type="checkbox" value="1">
                                    <label class="form-check-label" for="checkAccountChanges">
                                        <strong>Account Changes</strong><br>
                                        <small class="text-muted">Password changes, profile updates, security
                                            settings</small>
                                    </label>
                                </div>

                                <div class="form-check mb-2">
                                    <input class="form-check-input" id="checkSystemUpdates" name="email_system_updates"
                                        type="checkbox" value="1">
                                    <label class="form-check-label" for="checkSystemUpdates">
                                        <strong>System Updates</strong><br>
                                        <small class="text-muted">New features, maintenance schedules, system
                                            announcements</small>
                                    </label>
                                </div>

                                <div class="form-check mb-2">
                                    <input class="form-check-input" id="checkStudentUpdates"
                                        name="email_student_updates" type="checkbox" value="1">
                                    <label class="form-check-label" for="checkStudentUpdates">
                                        <strong>Student Updates</strong><br>
                                        <small class="text-muted">New registrations, grade changes, attendance
                                            alerts</small>
                                    </label>
                                </div>

                                <div class="form-check mb-2">
                                    <input class="form-check-input" id="checkAcademicReports"
                                        name="email_academic_reports" type="checkbox" value="1">
                                    <label class="form-check-label" for="checkAcademicReports">
                                        <strong>Academic Reports</strong><br>
                                        <small class="text-muted">Weekly summaries, monthly reports, semester
                                            overviews</small>
                                    </label>
                                </div>

                                <div class="form-check mb-2">
                                    <input class="form-check-input" id="checkPromotional" name="email_promotional"
                                        type="checkbox" value="1">
                                    <label class="form-check-label" for="checkPromotional">
                                        <strong>Marketing & Promotional</strong><br>
                                        <small class="text-muted">Product updates, new features, promotional
                                            offers</small>
                                    </label>
                                </div>

                                <div class="form-check">
                                    <input class="form-check-input" id="checkSecurity" name="email_security"
                                        type="checkbox" value="1" disabled>
                                    <label class="form-check-label" for="checkSecurity">
                                        <strong>Security Alerts</strong> <span
                                            class="badge bg-warning">Required</span><br>
                                        <small class="text-muted">Login attempts, suspicious activity, security
                                            warnings</small>
                                    </label>
                                </div>
                            </div>

                            <button class="btn btn-primary mt-3" type="submit">
                                <i class="fas fa-save me-1"></i>Save Email Preferences
                            </button>
                        </form>
                    </div>
                </div>

                <!-- SMS/Push notifications card-->
                <div class="card card-header-actions mb-4">
                    <div class="card-header d-flex justify-content-between align-items-center">
                        <span>SMS & Push Notifications</span>
                        <div class="form-check form-switch">
                            <input class="form-check-input" id="smsNotificationsToggle" type="checkbox">
                            <label class="form-check-label" for="smsNotificationsToggle"></label>
                        </div>
                    </div>
                    <div class="card-body" id="smsNotificationsContent">
                        <form id="smsNotificationsForm">
                            <!-- Form Group (default SMS number)-->
                            <div class="mb-3">
                                <label class="small mb-1" for="inputNotificationSms">Default SMS number</label>
                                <input class="form-control" id="inputNotificationSms" name="sms_number" type="tel"
                                    placeholder="Enter phone number">
                                <div class="form-text">Format: +1234567890 or 123-456-7890</div>
                            </div>

                            <!-- Form Group (SMS updates checkboxes)-->
                            <div class="mb-0">
                                <label class="small mb-2">Choose which types of SMS notifications you receive</label>

                                <div class="form-check mb-2">
                                    <input class="form-check-input" id="checkSmsUrgent" name="sms_urgent_alerts"
                                        type="checkbox" value="1">
                                    <label class="form-check-label" for="checkSmsUrgent">
                                        <strong>Urgent Alerts</strong><br>
                                        <small class="text-muted">Critical system issues, emergency
                                            notifications</small>
                                    </label>
                                </div>

                                <div class="form-check mb-2">
                                    <input class="form-check-input" id="checkSmsLogin" name="sms_login_alerts"
                                        type="checkbox" value="1">
                                    <label class="form-check-label" for="checkSmsLogin">
                                        <strong>Login Alerts</strong><br>
                                        <small class="text-muted">New device logins, suspicious login attempts</small>
                                    </label>
                                </div>

                                <div class="form-check mb-2">
                                    <input class="form-check-input" id="checkSmsGrades" name="sms_grade_updates"
                                        type="checkbox" value="1">
                                    <label class="form-check-label" for="checkSmsGrades">
                                        <strong>Grade Updates</strong><br>
                                        <small class="text-muted">New grades posted, grade changes</small>
                                    </label>
                                </div>

                                <div class="form-check mb-2">
                                    <input class="form-check-input" id="checkSmsAttendance" name="sms_attendance_alerts"
                                        type="checkbox" value="1">
                                    <label class="form-check-label" for="checkSmsAttendance">
                                        <strong>Attendance Alerts</strong><br>
                                        <small class="text-muted">Low attendance warnings, absence notifications</small>
                                    </label>
                                </div>

                                <div class="form-check">
                                    <input class="form-check-input" id="checkSmsReports" name="sms_daily_reports"
                                        type="checkbox" value="1">
                                    <label class="form-check-label" for="checkSmsReports">
                                        <strong>Daily Reports</strong><br>
                                        <small class="text-muted">End-of-day summaries, important updates</small>
                                    </label>
                                </div>
                            </div>

                            <button class="btn btn-primary mt-3" type="submit">
                                <i class="fas fa-save me-1"></i>Save SMS Preferences
                            </button>
                        </form>
                    </div>
                </div>
            </div>

            <div class="col-lg-4">
                <!-- Notifications preferences card-->
                <div class="card mb-4">
                    <div class="card-header">Notification Preferences</div>
                    <div class="card-body">
                        <form id="notificationPreferencesForm">
                            <div class="mb-3">
                                <label class="small mb-2">General Settings</label>

                                <div class="form-check mb-2">
                                    <input class="form-check-input" id="checkAutoSubscribe" name="auto_subscribe"
                                        type="checkbox" value="1">
                                    <label class="form-check-label" for="checkAutoSubscribe">
                                        Automatically subscribe to system notifications
                                    </label>
                                </div>

                                <div class="form-check mb-2">
                                    <input class="form-check-input" id="checkDigestMode" name="digest_mode"
                                        type="checkbox" value="1">
                                    <label class="form-check-label" for="checkDigestMode">
                                        Receive daily digest instead of individual emails
                                    </label>
                                </div>

                                <div class="form-check mb-3">
                                    <input class="form-check-input" id="checkQuietHours" name="quiet_hours"
                                        type="checkbox" value="1">
                                    <label class="form-check-label" for="checkQuietHours">
                                        Enable quiet hours (10 PM - 8 AM)
                                    </label>
                                </div>
                            </div>

                            <div class="mb-3">
                                <label class="small mb-1" for="notificationFrequency">Notification Frequency</label>
                                <select class="form-control" id="notificationFrequency" name="frequency">
                                    <option value="immediate">Immediate</option>
                                    <option value="hourly">Hourly</option>
                                    <option value="daily">Daily</option>
                                    <option value="weekly">Weekly</option>
                                </select>
                            </div>

                            <button class="btn btn-primary mb-2" type="submit">
                                <i class="fas fa-save me-1"></i>Save Preferences
                            </button>

                            <button class="btn btn-danger-soft text-danger" type="button" id="unsubscribeAllBtn">
                                <i class="fas fa-times-circle me-1"></i>Unsubscribe from all notifications
                            </button>
                        </form>
                    </div>
                </div>

                <!-- Notification Statistics Card -->
                <div class="card">
                    <div class="card-header">Statistics</div>
                    <div class="card-body" id="notificationStats">
                        <div class="row text-center">
                            <div class="col-6">
                                <div class="stat-item">
                                    <h4 class="text-primary mb-0" id="emailsSentCount">-</h4>
                                    <small class="text-muted">Emails Sent (30 days)</small>
                                </div>
                            </div>
                            <div class="col-6">
                                <div class="stat-item">
                                    <h4 class="text-success mb-0" id="smsCount">-</h4>
                                    <small class="text-muted">SMS Sent (30 days)</small>
                                </div>
                            </div>
                        </div>
                        <hr>
                        <div class="row text-center">
                            <div class="col-12">
                                <small class="text-muted">Last notification: <span
                                        id="lastNotificationTime">-</span></small>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</main>

<!-- Unsubscribe Confirmation Modal -->
<div class="modal fade" id="unsubscribeModal" tabindex="-1" aria-labelledby="unsubscribeModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header bg-warning">
                <h5 class="modal-title" id="unsubscribeModalLabel">
                    <i class="fas fa-exclamation-triangle me-2"></i>Unsubscribe from All Notifications
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div class="alert alert-warning">
                    <strong>Warning:</strong> This will disable all email and SMS notifications.
                </div>
                <p>Are you sure you want to unsubscribe from all notifications? This includes:</p>
                <ul>
                    <li>Email notifications</li>
                    <li>SMS alerts</li>
                    <li>System notifications (except critical security alerts)</li>
                </ul>
                <p><strong>Note:</strong> Security alerts will still be sent for your account safety.</p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                <button type="button" class="btn btn-danger" id="confirmUnsubscribeBtn">
                    <i class="fas fa-times-circle me-1"></i>Unsubscribe All
                </button>
            </div>
        </div>
    </div>
</div>

<?= render('student/footer') ?>

<script type="text/javascript">
    const ROOT = '<?= ROOT ?>';
    const userId = <?= json_encode($_SESSION['USER']['id'] ?? '') ?>;
    const userEmail = '<?= $_SESSION['USER']['email'] ?? '' ?>';
    let currentNotificationSettings = {};

    // Fetch current notification settings
    function fetchNotificationSettings() {
        showLoadingState();

        fetch(`${ROOT}/student/notificationSettings/${userId}`, {
            method: 'GET',
            headers: {
                'X-Requested-With': 'XMLHttpRequest',
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': '<?= $_SESSION['USER']['csrf_token'] ?? '' ?>'
            }
        })
            .then(response => response.json())
            .then(data => {
                if (data && data.success && data.data) {
                    currentNotificationSettings = data.data;
                    populateNotificationSettings(data.data);
                    fetchNotificationStats();
                } else {
                    throw new Error(data.message || 'Failed to fetch notification settings');
                }
            })
            .catch(error => {
                console.error('Error fetching notification settings:', error);
                showNotification('Error loading notification settings: ' + error.message, 'error');
            })
            .finally(() => {
                hideLoadingState();
            });
    }

    function populateNotificationSettings(settings) {
        // Always enable notification toggles and fields, regardless of settings
        const isEmpty = !settings || Object.keys(settings).length === 0;

        // Set default email
        document.getElementById('inputNotificationEmail').value = userEmail;

        // Email notifications toggle - make it functional
        const emailToggle = document.getElementById('emailNotificationsToggle');
        emailToggle.checked = isEmpty ? true : (settings.email_notifications_enabled !== false);
        emailToggle.disabled = false; // Enable the toggle
        toggleEmailNotifications(emailToggle.checked);

        // SMS notifications toggle - make it functional
        const smsToggle = document.getElementById('smsNotificationsToggle');
        smsToggle.checked = isEmpty ? false : !!settings.sms_notifications_enabled;
        smsToggle.disabled = false; // Enable the toggle
        toggleSmsNotifications(smsToggle.checked);

        // Email preferences
        document.getElementById('checkAccountChanges').checked = isEmpty ? true : !!settings.email_account_changes;
        document.getElementById('checkSystemUpdates').checked = isEmpty ? true : !!settings.email_system_updates;
        document.getElementById('checkStudentUpdates').checked = isEmpty ? true : !!settings.email_student_updates;
        document.getElementById('checkAcademicReports').checked = isEmpty ? false : !!settings.email_academic_reports;
        document.getElementById('checkPromotional').checked = isEmpty ? false : !!settings.email_promotional;
        document.getElementById('checkSecurity').checked = true; // Always enabled

        // SMS preferences
        document.getElementById('inputNotificationSms').value = isEmpty ? '' : (settings.sms_number || '');
        document.getElementById('checkSmsUrgent').checked = isEmpty ? true : !!settings.sms_urgent_alerts;
        document.getElementById('checkSmsLogin').checked = isEmpty ? true : !!settings.sms_login_alerts;
        document.getElementById('checkSmsGrades').checked = isEmpty ? false : !!settings.sms_grade_updates;
        document.getElementById('checkSmsAttendance').checked = isEmpty ? true : !!settings.sms_attendance_alerts;
        document.getElementById('checkSmsReports').checked = isEmpty ? false : !!settings.sms_daily_reports;

        // General preferences - ENABLE THESE PROPERLY
        document.getElementById('checkAutoSubscribe').checked = isEmpty ? true : !!settings.auto_subscribe;
        document.getElementById('checkDigestMode').checked = isEmpty ? false : !!settings.digest_mode;
        document.getElementById('checkQuietHours').checked = isEmpty ? true : !!settings.quiet_hours;
        document.getElementById('notificationFrequency').value = isEmpty ? 'immediate' : (settings.frequency || 'immediate');

        // Enable preferences form
        enablePreferencesForm(true);
    }

    function fetchNotificationStats() {
        fetch(`${ROOT}/student/notificationStats/${userId}`, {
            method: 'GET',
            headers: {
                'X-Requested-With': 'XMLHttpRequest',
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': '<?= $_SESSION['USER']['csrf_token'] ?? '' ?>'

            }
        })
            .then(response => response.json())
            .then(data => {
                if (data && data.success && data.data) {
                    updateNotificationStats(data.data);
                }
            })
            .catch(error => {
                console.error('Error fetching notification stats:', error);
            });
    }

    function updateNotificationStats(stats) {
        document.getElementById('emailsSentCount').textContent = stats.emails_sent_30_days || 0;
        document.getElementById('smsCount').textContent = stats.sms_sent_30_days || 0;
        document.getElementById('lastNotificationTime').textContent =
            stats.last_notification ? formatDateTime(stats.last_notification) : 'Never';
    }

    function toggleEmailNotifications(enabled) {
        const content = document.getElementById('emailNotificationsContent');
        const inputs = content.querySelectorAll('input:not(#checkSecurity)');

        inputs.forEach(input => {
            input.disabled = !enabled;
        });

        content.style.opacity = enabled ? '1' : '0.6';
    }

    function toggleSmsNotifications(enabled) {
        const content = document.getElementById('smsNotificationsContent');
        const inputs = content.querySelectorAll('input');

        inputs.forEach(input => {
            input.disabled = !enabled;
        });

        content.style.opacity = enabled ? '1' : '0.6';
    }

    function enablePreferencesForm(enabled) {
        const preferencesForm = document.getElementById('notificationPreferencesForm');
        const inputs = preferencesForm.querySelectorAll('input, select, button');

        inputs.forEach(input => {
            // Don't disable the submit button or unsubscribe button
            if (input.type !== 'submit' && input.id !== 'unsubscribeAllBtn') {
                input.disabled = !enabled;
            }
        });

        preferencesForm.style.opacity = enabled ? '1' : '0.6';
    }

    function handleEmailNotificationsSubmit(event) {
        event.preventDefault();

        const formData = new FormData(event.target);
        const emailData = {
            email_notifications_enabled: document.getElementById('emailNotificationsToggle').checked ? 1 : 0,
            email_account_changes: formData.has('email_account_changes') ? 1 : 0,
            email_system_updates: formData.has('email_system_updates') ? 1 : 0,
            email_student_updates: formData.has('email_student_updates') ? 1 : 0,
            email_academic_reports: formData.has('email_academic_reports') ? 1 : 0,
            email_promotional: formData.has('email_promotional') ? 1 : 0,
            email_security: true // Always enabled
        };

        saveNotificationSettings('email', emailData);
    }

    function handleSmsNotificationsSubmit(event) {
        event.preventDefault();

        const formData = new FormData(event.target);
        const smsData = {
            sms_notifications_enabled: document.getElementById('smsNotificationsToggle').checked ? 1 : 0,
            sms_number: formData.get('sms_number') || 0,
            sms_urgent_alerts: formData.has('sms_urgent_alerts') ? 1 : 0,
            sms_login_alerts: formData.has('sms_login_alerts') ? 1 : 0,
            sms_grade_updates: formData.has('sms_grade_updates') ? 1 : 0,
            sms_attendance_alerts: formData.has('sms_attendance_alerts') ? 1 : 0,
            sms_daily_reports: formData.has('sms_daily_reports') ? 1 : 0
        };

        // Validate SMS number if SMS is enabled
        if (smsData.sms_notifications_enabled && !smsData.sms_number) {
            showNotification('Please enter a valid SMS number', 'error');
            return;
        }

        saveNotificationSettings('sms', smsData);
    }

    function handleNotificationPreferencesSubmit(event) {
        event.preventDefault();

        const formData = new FormData(event.target);
        const preferencesData = {
            auto_subscribe: formData.has('auto_subscribe') ? 1 : 0,
            digest_mode: formData.has('digest_mode') ? 1 : 0,
            quiet_hours: formData.has('quiet_hours') ? 1 : 0,
            frequency: formData.get('frequency') || 'immediate'
        };

        console.log('Saving preferences:', preferencesData); // Debug log
        saveNotificationSettings('preferences', preferencesData);
    }

    function saveNotificationSettings(type, data) {
        const submitBtn = event.target.querySelector('button[type="submit"]');
        const originalText = submitBtn.innerHTML;
        submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin me-1"></i>Saving...';
        submitBtn.disabled = true;

        fetch(`${ROOT}/student/saveNotificationSettings/${userId}`, {
            method: 'POST',
            headers: {
                'X-Requested-With': 'XMLHttpRequest',
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': '<?= $_SESSION['USER']['csrf_token'] ?? '' ?>'
            },
            body: JSON.stringify({ data: data })
        })
            .then(response => response.json())
            .then(responseData => {
                if (responseData && responseData.success) {
                    showNotification('Notification settings saved successfully!', 'success');
                    currentNotificationSettings = { ...currentNotificationSettings, ...data };
                } else {
                    showNotification(responseData.message || 'Failed to save notification settings', 'error');
                }
            })
            .catch(error => {
                console.error('Error saving notification settings:', error);
                showNotification('Error saving settings: ' + error.message, 'error');
            })
            .finally(() => {
                submitBtn.innerHTML = originalText;
                submitBtn.disabled = false;
            });
    }

    function handleUnsubscribeAll() {
        const confirmBtn = document.getElementById('confirmUnsubscribeBtn');
        const originalText = confirmBtn.innerHTML;
        confirmBtn.innerHTML = '<i class="fas fa-spinner fa-spin me-1"></i>Unsubscribing...';
        confirmBtn.disabled = true;

        fetch(`${ROOT}/student/unsubscribeAll/${userId}`, {
            method: 'PATCH',
            headers: {
                'X-Requested-With': 'XMLHttpRequest',
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': '<?= $_SESSION['USER']['csrf_token'] ?? '' ?>'
            }
        })
            .then(response => response.json())
            .then(data => {
                if (data && data.success) {
                    showNotification('Successfully unsubscribed from all notifications', 'success');

                    // Close modal
                    const modal = bootstrap.Modal.getInstance(document.getElementById('unsubscribeModal'));
                    modal.hide();

                    // Refresh settings
                    fetchNotificationSettings();
                } else {
                    throw new Error(data.message || 'Failed to unsubscribe');
                }
            })
            .catch(error => {
                console.error('Error unsubscribing:', error);
                showNotification('Error unsubscribing: ' + error.message, 'error');
            })
            .finally(() => {
                confirmBtn.innerHTML = originalText;
                confirmBtn.disabled = false;
            });
    }

    function showLoadingState() {
        document.querySelectorAll('.card-body').forEach(body => {
            body.style.opacity = '0.6';
        });

        document.querySelectorAll('button[type="submit"], input, select').forEach(element => {
            element.disabled = true;
        });
    }

    function hideLoadingState() {
        document.querySelectorAll('.card-body').forEach(body => {
            body.style.opacity = '1';
        });

        // Re-enable all form elements
        document.querySelectorAll('button[type="submit"], input:not(#checkSecurity), select').forEach(element => {
            element.disabled = false;
        });

        // Re-apply toggle states
        toggleEmailNotifications(document.getElementById('emailNotificationsToggle').checked);
        toggleSmsNotifications(document.getElementById('smsNotificationsToggle').checked);
        enablePreferencesForm(true); // Enable preferences form
    }

    function showNotification(message, type = 'info') {
        const toastContainer = document.getElementById('toastContainer') || createToastContainer();
        const toast = document.createElement('div');
        toast.className = `toast align-items-center text-bg-${type === 'error' ? 'danger' : type} border-0 show`;
        toast.setAttribute('role', 'alert');
        toast.innerHTML = `
            <div class="d-flex">
                <div class="toast-body">${message}</div>
                <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast"></button>
            </div>
        `;
        toastContainer.appendChild(toast);
        setTimeout(() => toast.remove(), 5000);
    }

    function createToastContainer() {
        const container = document.createElement('div');
        container.id = 'toastContainer';
        container.className = 'toast-container position-fixed top-0 end-0 p-3';
        container.style.zIndex = '1055';
        document.body.appendChild(container);
        return container;
    }

    function formatDateTime(dateTimeString) {
        if (!dateTimeString) return '';
        const date = new Date(dateTimeString);
        if (isNaN(date.getTime())) return dateTimeString;
        return date.toLocaleString('en-US', {
            month: 'short',
            day: 'numeric',
            year: 'numeric',
            hour: '2-digit',
            minute: '2-digit',
            hour12: true
        });
    }
    // Add this debug function before the DOMContentLoaded event listener

    function debugNotificationSettings() {
        console.log('Current settings:', currentNotificationSettings);
        console.log('Auto Subscribe checked:', document.getElementById('checkAutoSubscribe').checked);
        console.log('Digest Mode checked:', document.getElementById('checkDigestMode').checked);
        console.log('Quiet Hours checked:', document.getElementById('checkQuietHours').checked);
        console.log('Frequency value:', document.getElementById('notificationFrequency').value);
    }


    // Event listeners
    document.addEventListener('DOMContentLoaded', function () {
        // Fetch initial settings
        fetchNotificationSettings();
        fetchNotificationSettings();

        // Add debug button (remove in production)
        setTimeout(() => {
            debugNotificationSettings();
        }, 2000);


        // Form submissions
        document.getElementById('emailNotificationsForm').addEventListener('submit', handleEmailNotificationsSubmit);
        document.getElementById('smsNotificationsForm').addEventListener('submit', handleSmsNotificationsSubmit);
        document.getElementById('notificationPreferencesForm').addEventListener('submit', handleNotificationPreferencesSubmit);

        // Toggle switches
        document.getElementById('emailNotificationsToggle').addEventListener('change', function () {
            toggleEmailNotifications(this.checked);
        });

        document.getElementById('smsNotificationsToggle').addEventListener('change', function () {
            toggleSmsNotifications(this.checked);
        });

        // Unsubscribe all
        document.getElementById('unsubscribeAllBtn').addEventListener('click', function () {
            const modal = new bootstrap.Modal(document.getElementById('unsubscribeModal'));
            modal.show();
        });

        document.getElementById('confirmUnsubscribeBtn').addEventListener('click', handleUnsubscribeAll);

        // SMS number formatting
        document.getElementById('inputNotificationSms').addEventListener('input', function () {
            let value = this.value.replace(/\D/g, '');
            if (value.length >= 10) {
                value = value.substring(0, 10);
                this.value = value.replace(/(\d{3})(\d{3})(\d{4})/, '$1-$2-$3');
            }
        });
    });
</script>