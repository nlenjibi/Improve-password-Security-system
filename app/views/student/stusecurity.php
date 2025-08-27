<?= render('student/header', ['title' => 'Security Settings']) ?>
<link rel="stylesheet" type="text/css" href="<?= ROOT('/assets/css/profileNot.css') ?>">

<main class="main-content">
    <div class="container-xl px-4 mt-4">
        <nav class="nav nav-borders">
            <a class="nav-link <?= URL(1) === '' ? 'active' : '' ?> ms-0" href="<?= ROOT('mis') ?>">Profile</a>
            <a class="nav-link <?= URL(1) === 'security' ? 'active' : '' ?>"
                href="<?= ROOT('mis/security') ?>">Security</a>
            <!-- <a class="nav-link <?= URL(1) === 'notification' ? 'active' : '' ?>"
                href="<?= ROOT('mis/notification') ?>">Notifications</a> -->
        </nav>
        <hr class="mt-0 mb-4">

        <div class="row">
            <div class="col-12">
                <!-- Change password card-->
                <div class="card mb-4">
                    <div class="card-header">Change Password</div>
                    <div class="card-body "style="width:60vw">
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
    const id = <?= json_encode($_SESSION['USER']['user_id'] ?? '') ?>;
    let currentSecurityData = {};

  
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

        fetch(`${ROOT}/security/changePassword/${id}`, {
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
    

        // Password change form
        document.getElementById('changePasswordForm').addEventListener('submit', handlePasswordChange);

        // Security preferences
      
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