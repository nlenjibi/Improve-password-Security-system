<?= render('admin/header', ['title' => 'Security Settings']) ?>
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
                <!-- Change password card-->
                <div class="card mb-4">
                    <div class="card-header">Change Password</div>
                    <div class="card-body">
                        <form id="changePasswordForm">
                            <!-- Form Group (current password)-->
                            <div class="mb-3">
                                <label class="small mb-1" for="currentPassword">Current Password</label>
                                <input class="form-control" id="currentPassword" name="current_password" type="password"
                                    placeholder="Enter current password" required>
                                <div class="invalid-feedback" id="currentPasswordError"></div>
                            </div>
                            <!-- Form Group (new password)-->
                            <div class="mb-3">
                                <label class="small mb-1" for="newPassword">New Password</label>
                                <input class="form-control" id="newPassword" name="new_password" type="password"
                                    placeholder="Enter new password" required minlength="8">
                                <div class="form-text">Password must be at least 8 characters long</div>
                                <div class="invalid-feedback" id="newPasswordError"></div>
                            </div>
                            <!-- Form Group (confirm password)-->
                            <div class="mb-3">
                                <label class="small mb-1" for="confirmPassword">Confirm Password</label>
                                <input class="form-control" id="confirmPassword" name="confirm_password" type="password"
                                    placeholder="Confirm new password" required>
                                <div class="invalid-feedback" id="confirmPasswordError"></div>
                            </div>
                            <button class="btn btn-primary" type="submit" id="changePasswordBtn">
                                <i class="fas fa-save me-1"></i>Change Password
                            </button>
                        </form>
                    </div>
                </div>

                <!-- Security preferences card-->
                <div class="card mb-4">
                    <div class="card-header">Security Preferences</div>
                    <div class="card-body">
                        <!-- Account privacy options-->
                        <h5 class="mb-1">Account Privacy</h5>
                        <p class="small text-muted">By setting your account to private, your profile information and
                            posts will not be visible to users outside of your user groups.</p>
                        <form id="privacyForm">
                            <div class="form-check">
                                <input class="form-check-input" id="radioPrivacy1" type="radio" name="privacy_setting"
                                    value="public" checked>
                                <label class="form-check-label" for="radioPrivacy1">Public (posts are available to all
                                    users)</label>
                            </div>
                            <div class="form-check">
                                <input class="form-check-input" id="radioPrivacy2" type="radio" name="privacy_setting"
                                    value="private">
                                <label class="form-check-label" for="radioPrivacy2">Private (posts are available to only
                                    users in your groups)</label>
                            </div>
                        </form>
                        <hr class="my-4">

                        <!-- Data sharing options-->
                        <h5 class="mb-1">Data Sharing</h5>
                        <p class="small text-muted">Sharing usage data can help us to improve our products and better
                            serve our users as they navigate through our application. When you agree to share usage data
                            with us, crash reports and usage analytics will be automatically sent to our development
                            team for investigation.</p>
                        <form id="dataSharingForm">
                            <div class="form-check">
                                <input class="form-check-input" id="radioUsage1" type="radio" name="data_sharing"
                                    value="yes" checked>
                                <label class="form-check-label" for="radioUsage1">Yes, share data and crash reports with
                                    app developers</label>
                            </div>
                            <div class="form-check">
                                <input class="form-check-input" id="radioUsage2" type="radio" name="data_sharing"
                                    value="no">
                                <label class="form-check-label" for="radioUsage2">No, limit my data sharing with app
                                    developers</label>
                            </div>
                        </form>

                        <button class="btn btn-outline-primary mt-3" type="button" id="savePreferencesBtn">
                            <i class="fas fa-save me-1"></i>Save Preferences
                        </button>
                    </div>
                </div>
            </div>

            <div class="col-lg-4">
                <!-- Two factor authentication card-->
                <div class="card mb-4">
                    <div class="card-header">Two-Factor Authentication</div>
                    <div class="card-body">
                        <p>Add another level of security to your account by enabling two-factor authentication. We will
                            send you a text message to verify your login attempts on unrecognized devices and browsers.
                        </p>
                        <form id="twoFactorForm">
                            <div class="form-check">
                                <input class="form-check-input" id="twoFactorOn" type="radio" name="two_factor"
                                    value="on">
                                <label class="form-check-label" for="twoFactorOn">On</label>
                            </div>
                            <div class="form-check">
                                <input class="form-check-input" id="twoFactorOff" type="radio" name="two_factor"
                                    value="off" checked>
                                <label class="form-check-label" for="twoFactorOff">Off</label>
                            </div>
                            <div class="mt-3" id="smsNumberSection" style="display: none;">
                                <label class="small mb-1" for="twoFactorSMS">SMS Number</label>
                                <input class="form-control" id="twoFactorSMS" name="sms_number" type="tel"
                                    placeholder="Enter a phone number">
                                <div class="form-text">Format: +1234567890</div>
                            </div>
                            <button class="btn btn-outline-primary mt-3" type="button" id="saveTwoFactorBtn">
                                <i class="fas fa-save me-1"></i>Save Settings
                            </button>
                        </form>
                    </div>
                </div>

                <!-- Delete account card-->
                <div class="card mb-4 border-danger">
                    <div class="card-header bg-danger text-white">Danger Zone</div>
                    <div class="card-body">
                        <h6 class="text-danger">Delete Account</h6>
                        <p class="small">Deleting your account is a permanent action and cannot be undone. If you are
                            sure you want to delete your account, select the button below.</p>
                        <button class="btn btn-danger" type="button" id="deleteAccountBtn">
                            <i class="fas fa-trash me-1"></i>I understand, delete my account
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</main>

<!-- Delete Account Confirmation Modal -->
<div class="modal fade" id="deleteAccountModal" tabindex="-1" aria-labelledby="deleteAccountModalLabel"
    aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header bg-danger text-white">
                <h5 class="modal-title" id="deleteAccountModalLabel">
                    <i class="fas fa-exclamation-triangle me-2"></i>Delete Account
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"
                    aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div class="alert alert-danger">
                    <strong>Warning:</strong> This action cannot be undone!
                </div>
                <p>Are you absolutely sure you want to delete your account? This will:</p>
                <ul>
                    <li>Permanently delete your profile and all associated data</li>
                    <li>Remove access to all system features</li>
                    <li>Delete all your activity logs and history</li>
                </ul>
                <p>To confirm deletion, please type <strong>DELETE</strong> in the box below:</p>
                <input type="text" class="form-control" id="deleteConfirmation" placeholder="Type DELETE to confirm">
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                <button type="button" class="btn btn-danger" id="confirmDeleteBtn" disabled>
                    <i class="fas fa-trash me-1"></i>Delete Account
                </button>
            </div>
        </div>
    </div>
</div>

<?= render('admin/footer') ?>

<script type="text/javascript">
    const ROOT = '<?= ROOT ?>';
    const id = <?= json_encode($_SESSION['USER']['id'] ?? '') ?>;
    let currentSecurityData = {};

    // Fetch current security settings
    function fetchSecuritySettings() {
        fetch(`${ROOT}/student/fetchSecurity/${id}`, {
            method: 'GET',
            headers: {
                'X-Requested-With': 'XMLHttpRequest',
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': '<?= $_SESSION['USER']['csrf_token'] ?? '' ?>'
            }
        })
            .then(response => response.json())
            .then(data => {
                // Expecting: { success: true, data: [ { ... } ] }
                if (data && data.success && Array.isArray(data.data) && data.data.length > 0) {
                    currentSecurityData = data.data[0];
                    populateSecuritySettings(data.data[0]);
                }
            })
            .catch(error => {
                console.error('Error fetching security settings:', error);
            });
    }

    function populateSecuritySettings(data) {
        // Set privacy settings
        if (data.privacy_setting) {
            const privacyRadio = document.querySelector(`input[name="privacy_setting"][value="${data.privacy_setting}"]`);
            if (privacyRadio) privacyRadio.checked = true;
        }

        // Set data sharing settings
        if (data.data_sharing) {
            const dataSharingRadio = document.querySelector(`input[name="data_sharing"][value="${data.data_sharing}"]`);
            if (dataSharingRadio) dataSharingRadio.checked = true;
        }

        // Set two-factor settings
        if (typeof data.two_factor_enabled !== 'undefined') {
            document.getElementById('twoFactorOn').checked = !!data.two_factor_enabled;
            document.getElementById('twoFactorOff').checked = !data.two_factor_enabled;

            if (data.two_factor_enabled) {
                document.getElementById('smsNumberSection').style.display = 'block';
                if (data.sms_number) {
                    document.getElementById('twoFactorSMS').value = data.sms_number;
                }
            } else {
                document.getElementById('smsNumberSection').style.display = 'none';
                document.getElementById('twoFactorSMS').value = '';
            }
        }
    }

    // Handle password change
    function handlePasswordChange(event) {
        event.preventDefault();

        const formData = new FormData(event.target);
        const passwordData = Object.fromEntries(formData.entries());

        // Validate passwords match
        if (passwordData.new_password !== passwordData.confirm_password) {
            showFieldError('confirmPassword', 'Passwords do not match');
            return;
        }

        // Clear previous errors
        clearFieldErrors();

        const saveBtn = document.getElementById('changePasswordBtn');
        const originalText = saveBtn.innerHTML;
        saveBtn.innerHTML = '<i class="fas fa-spinner fa-spin me-1"></i>Changing Password...';
        saveBtn.disabled = true;

        fetch(`${ROOT}/student/changePassword/${id}`, {
            method: 'PATCH',
            headers: {
                'X-Requested-With': 'XMLHttpRequest',
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': '<?= $_SESSION['USER']['csrf_token'] ?? '' ?>'
            },
            body: JSON.stringify(passwordData)
        })
            .then(response => response.json())
            .then(data => {
                if (data && data.success) {
                    showNotification('Password changed successfully!', 'success');
                    event.target.reset(); // Clear form
                } else {
                    showNotification(data.message || 'Failed to Update Password', 'error');
                }
            })
            .catch(error => {
                console.error('Error changing password:', error);
                showNotification('Error changing password: ' + error.message, 'error');
            })
            .finally(() => {
                saveBtn.innerHTML = originalText;
                saveBtn.disabled = false;
            });
    }

    // Handle security preferences save
    function handleSavePreferences() {
        const privacySetting = document.querySelector('input[name="privacy_setting"]:checked')?.value;
        const dataSharing = document.querySelector('input[name="data_sharing"]:checked')?.value;

        const preferencesData = {
            privacy_setting: privacySetting,
            data_sharing: dataSharing
        };

        const saveBtn = document.getElementById('savePreferencesBtn');
        const originalText = saveBtn.innerHTML;
        saveBtn.innerHTML = '<i class="fas fa-spinner fa-spin me-1"></i>Saving...';
        saveBtn.disabled = true;

        fetch(`${ROOT}/student/save_preferences/${id}`, {
            method: 'PATCH',
            headers: {
                'X-Requested-With': 'XMLHttpRequest',
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': '<?= $_SESSION['USER']['csrf_token'] ?? '' ?>'
            },
            body: JSON.stringify(preferencesData)
        })
            .then(response => response.json())
            .then(data => {
                if (data && data.success) {
                    showNotification('Preferences saved successfully!', 'success');
                    currentSecurityData = { ...currentSecurityData, ...preferencesData };
                } else {
                    throw new Error(data.message || 'Failed to save preferences');
                }
            })
            .catch(error => {
                console.error('Error saving preferences:', error);
                showNotification('Error saving preferences: ' + error.message, 'error');
            })
            .finally(() => {
                saveBtn.innerHTML = originalText;
                saveBtn.disabled = false;
            });
    }

    // Handle two-factor authentication save
    function handleSaveTwoFactor() {
        const twoFactorEnabled = document.getElementById('twoFactorOn').checked ? 1 : 0;
        const smsNumber = document.getElementById('twoFactorSMS').value;

        if (twoFactorEnabled && !smsNumber) {
            showNotification('Please enter a phone number for SMS verification', 'error');
            return;
        }

        const twoFactorData = {
            two_factor_enabled: twoFactorEnabled,
            sms_number: twoFactorEnabled ? smsNumber : 0
        };

        const saveBtn = document.getElementById('saveTwoFactorBtn');
        const originalText = saveBtn.innerHTML;
        saveBtn.innerHTML = '<i class="fas fa-spinner fa-spin me-1"></i>Saving...';
        saveBtn.disabled = true;

        fetch(`${ROOT}/student/twoFactor/${id}`, {
            method: 'PATCH',
            headers: {
                'X-Requested-With': 'XMLHttpRequest',
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': '<?= $_SESSION['USER']['csrf_token'] ?? '' ?>'
            },
            body: JSON.stringify(twoFactorData)
        })
            .then(response => response.json())
            .then(data => {
                if (data && data.success) {
                    showNotification('Two-factor authentication settings saved successfully!', 'success');
                    currentSecurityData = { ...currentSecurityData, ...twoFactorData };
                } else {
                    throw new Error(data.message || 'Failed to save two-factor settings');
                }
            })
            .catch(error => {
                console.error('Error saving two-factor settings:', error);
                showNotification('Error saving two-factor settings: ' + error.message, 'error');
            })
            .finally(() => {
                saveBtn.innerHTML = originalText;
                saveBtn.disabled = false;
            });
    }

    // Handle account deletion
    function handleDeleteAccount() {
        const confirmation = document.getElementById('deleteConfirmation').value;

        if (confirmation !== 'DELETE') {
            showNotification('Please type DELETE to confirm account deletion', 'error');
            return;
        }

        const confirmBtn = document.getElementById('confirmDeleteBtn');
        const originalText = confirmBtn.innerHTML;
        confirmBtn.innerHTML = '<i class="fas fa-spinner fa-spin me-1"></i>Deleting...';
        confirmBtn.disabled = true;

        fetch(`${ROOT}/student/delete-account/${id}`, {
            method: 'DELETE',
            headers: {
                'X-Requested-With': 'XMLHttpRequest',
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': '<?= $_SESSION['USER']['csrf_token'] ?? '' ?>'
            }
        })
            .then(response => response.json())
            .then(data => {
                if (data && data.success) {
                    showNotification('Account deleted successfully. Redirecting...', 'success');
                    setTimeout(() => {
                        window.location.href = ROOT + '/logout';
                    }, 2000);
                } else {
                    throw new Error(data.message || 'Failed to delete account');
                }
            })
            .catch(error => {
                console.error('Error deleting account:', error);
                showNotification('Error deleting account: ' + error.message, 'error');
                confirmBtn.innerHTML = originalText;
                confirmBtn.disabled = false;
            });
    }

    // Helper functions
    function showFieldError(fieldName, message) {
        const field = document.getElementById(fieldName) || document.querySelector(`[name="${fieldName}"]`);
        if (field) {
            field.classList.add('is-invalid');
            const errorElement = document.getElementById(fieldName + 'Error');
            if (errorElement) {
                errorElement.textContent = message;
            }
        }
    }

    function clearFieldErrors() {
        document.querySelectorAll('.is-invalid').forEach(field => {
            field.classList.remove('is-invalid');
        });
        document.querySelectorAll('.invalid-feedback').forEach(error => {
            error.textContent = '';
        });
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

    // Event listeners
    document.addEventListener('DOMContentLoaded', function () {
        // Fetch initial security settings
        fetchSecuritySettings();

        // Password change form
        document.getElementById('changePasswordForm').addEventListener('submit', handlePasswordChange);

        // Security preferences
        document.getElementById('savePreferencesBtn').addEventListener('click', handleSavePreferences);

        // Two-factor authentication
        document.getElementById('saveTwoFactorBtn').addEventListener('click', handleSaveTwoFactor);

        // Show/hide SMS number field based on two-factor setting
        document.querySelectorAll('input[name="two_factor"]').forEach(radio => {
            radio.addEventListener('change', function () {
                const smsSection = document.getElementById('smsNumberSection');
                if (this.value === 'on') {
                    smsSection.style.display = 'block';
                } else {
                    smsSection.style.display = 'none';
                }
            });
        });

        // Delete account button
        document.getElementById('deleteAccountBtn').addEventListener('click', function () {
            const modal = new bootstrap.Modal(document.getElementById('deleteAccountModal'));
            modal.show();
        });

        // Delete confirmation input
        document.getElementById('deleteConfirmation').addEventListener('input', function () {
            const confirmBtn = document.getElementById('confirmDeleteBtn');
            confirmBtn.disabled = this.value !== 'DELETE';
        });

        // Confirm delete button
        document.getElementById('confirmDeleteBtn').addEventListener('click', handleDeleteAccount);

        // Password validation
        document.getElementById('confirmPassword').addEventListener('input', function () {
            const newPassword = document.getElementById('newPassword').value;
            if (this.value && this.value !== newPassword) {
                this.classList.add('is-invalid');
                document.getElementById('confirmPasswordError').textContent = 'Passwords do not match';
            } else {
                this.classList.remove('is-invalid');
                document.getElementById('confirmPasswordError').textContent = '';
            }
        });
    });
</script>