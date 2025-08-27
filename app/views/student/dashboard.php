

<?= render('student/header', ['title' => $title]) ?>
<link rel="stylesheet" type="text/css" href="<?= ROOT('/assets/css/profile.css') ?>">

<!-- Profile Picture Upload Modal -->
<div class="modal fade" id="uploadProfilePictureModal" tabindex="-1" aria-labelledby="uploadProfilePictureModalLabel"
    aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <form id="uploadProfilePictureForm" enctype="multipart/form-data">
                <div class="modal-header">
                    <h5 class="modal-title" id="uploadProfilePictureModalLabel">Upload Profile Picture</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3 text-center">
                        <img id="previewProfileImage" src="http://bootdey.com/img/Content/avatar/avatar1.png"
                            class="img-account-profile rounded-circle mb-2"
                            style="width: 120px; height: 120px; object-fit: cover;" alt="Preview">
                    </div>
                    <div class="mb-3">
                        <label for="profilePictureInput" class="form-label">Choose JPG or PNG image (max 5MB)</label>
                        <input class="form-control" type="file" id="profilePictureInput" name="profile_picture"
                            accept="image/png, image/jpeg" required>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary" id="saveProfilePictureBtn">
                        <i class="fas fa-upload me-1"></i>Upload
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>


<main class="main-content" style="width: 75vw;">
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
            <div class="col-xl-4">
                <div class="card mb-4 mb-xl-0">
                    <div class="card-header">Profile Picture</div>
                    <div class="card-body text-center" id="profilePictureSection">
                        <img class="img-account-profile rounded-circle mb-2" id="profileImage"
                            src="http://bootdey.com/img/Content/avatar/avatar1.png" alt="">
                        <div class="small font-italic text-muted mb-4">JPG or PNG no larger than 5 MB</div>
                        <button class="btn btn-primary" type="button" id="editProfileBtn">
                            <i class="fas fa-edit me-1"></i>Edit Profile
                        </button>
                    </div>
                </div>
            </div>
            <div class="col-xl-8">
                <div class="card mb-4">
                    <div class="card-header">Account Details</div>
                    <div class="card-body">
                        <form id="profileDisplayForm">
                            <div class="mb-3">
                                <label class="small mb-1" for="inputUsername">Username</label>
                                <input class="form-control" id="inputUsername" type="text" readonly>
                            </div>
                            <div class="row gx-3 mb-3">
                                <div class="col-12">
                                    <label class="small mb-1" for="inputFirstName">Full name</label>
                                    <input class="form-control" id="inputFirstName" type="text" readonly>
                                </div>
                            </div>
                            <div class="row gx-3 mb-3">
                                <div class="col-12">
                                    <label class="small mb-1" for="inputAddress">Address</label>
                                    <input class="form-control" id="inputAddress" type="text" readonly>
                                </div>
                            </div>
                            <div class="mb-3">
                                <label class="small mb-1" for="inputEmailAddress">Email address</label>
                                <input class="form-control" id="inputEmailAddress" type="email" readonly>
                            </div>
                            <div class="row gx-3 mb-3">
                                <div class="col-md-6">
                                    <label class="small mb-1" for="inputPhone">Phone number</label>
                                    <input class="form-control" id="inputPhone" type="tel" readonly>
                                </div>
                                <div class="col-md-6">
                                    <label class="small mb-1" for="inputBirthday">Birthday</label>
                                    <input class="form-control" id="inputBirthday" type="text" readonly>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</main>

<script type="text/javascript">
    const ROOT = '<?= ROOT ?>';
    const id = <?= json_encode($_SESSION['USER']['user_id'] ?? '') ?>;
    let currentProfileData = {};

    function fetchProfileAndPopulate() {
        showLoadingState();
        fetch(`${ROOT}/mis/fetch/${id}`, {
            method: 'GET',
            headers: {
                'X-Requested-With': 'XMLHttpRequest',
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': '<?= $_SESSION['USER']['csrf_token'] ?? '' ?>'
            }
        })
            .then(r => r.ok ? r.json() : Promise.reject(r.statusText))
            .then(data => {
                if (data?.success ) {
                    currentProfileData = data.data[0];
                    console.log(data.data[0].email);
                    // Support both staff/admin and student data structures
                    const user = data.data[0] || data.data.student || {};
                    const admin = data.data.admin || {};
                    const profileData = {
                        id: user.id,
                        email: user.email,
                        username: user.student_id,
                        role: user.role,
                        status: user.is_active === 1 ? 'active' : 'inactive',
                        profile_picture: user.profile || user.profile_picture || '',
                        last_login: user.last_login,
                        full_name: admin.full_name || user.full_name || '',
                        address: admin.address || user.address || '',
                        phone: admin.phone || user.phone || '',
                        birthday: admin.dob || user.birthday || '',
                        department: admin.department || user.department || '',
                        gender: admin.gender || user.gender || ''
                    };
                    populateProfileForm(profileData);
                    hideLoadingState();
                } else throw new Error(data.message || 'Failed to fetch profile data');
            })
            .catch(error => {
                showErrorState(error);
            });
    }

    function populateProfileForm(profileData) {
        currentProfileData.merged = profileData;
        const fields = {
            'inputUsername': profileData.username || '',
            'inputFirstName': profileData.full_name || '',
            'inputAddress': profileData.address || '',
            'inputEmailAddress': profileData.email || '',
            'inputPhone': profileData.phone || '',
            'inputBirthday': formatDate(profileData.birthday) || ''
        };
        for (const id in fields) {
            const el = document.getElementById(id);
            if (el) {
                el.value = fields[id];
                el.classList.add('form-control-readonly');
            }
        }
        updateProfilePicture(profileData.profile_picture);
        updateProfileDisplay(profileData);
        const editBtn = document.getElementById('editProfileBtn');
        if (editBtn) {
            editBtn.disabled = false;
            editBtn.innerHTML = '<i class="fas fa-edit me-1"></i>Edit Profile';
        }
    }

    function updateProfilePicture(profilePicture) {
        const img = document.getElementById('profileImage');
        if (!img) return;
        if (profilePicture && typeof profilePicture === 'string' && profilePicture.trim() !== '') {
            let imagePath = profilePicture;
            if (!profilePicture.startsWith('http') && !profilePicture.startsWith('/')) {
                imagePath = `${ROOT}/${profilePicture}`;
            }
            img.src = imagePath;
            img.onerror = function () {
                this.src = 'http://bootdey.com/img/Content/avatar/avatar1.png';
            };
        } else {
            img.src = 'http://bootdey.com/img/Content/avatar/avatar1.png';
        }
    }

    function updateProfileDisplay(profileData) {
        const cardBody = document.querySelector('#profileDisplayForm').parentNode;
        cardBody.querySelectorAll('.alert, .badge-container').forEach(e => e.remove());
        if (profileData.last_login) {
            const lastLoginDiv = document.createElement('div');
            lastLoginDiv.className = 'alert alert-info mt-3';
            lastLoginDiv.innerHTML = `<small><i class="fas fa-clock me-1"></i>Last login: ${formatDateTime(profileData.last_login)}</small>`;
            cardBody.appendChild(lastLoginDiv);
        }
        const badgeContainer = document.createElement('div');
        badgeContainer.className = 'badge-container mt-3 d-flex gap-2';
        if (profileData.role) {
            badgeContainer.innerHTML += `<span class="badge bg-primary"><i class="fas fa-user-shield me-1"></i>${profileData.role.charAt(0).toUpperCase() + profileData.role.slice(1)}</span>`;
        }
        if (profileData.status) {
            const statusClass = profileData.status === 'active' ? 'bg-success' : 'bg-warning';
            badgeContainer.innerHTML += `<span class="badge ${statusClass}"><i class="fas fa-circle me-1"></i>${profileData.status.charAt(0).toUpperCase() + profileData.status.slice(1)}</span>`;
        }
        cardBody.appendChild(badgeContainer);
    }

    function showEditModal() {
        // Set the preview image in the modal to the current profile image
        const currentImg = document.getElementById('profileImage');
        const previewImg = document.getElementById('previewProfileImage');
        if (currentImg && previewImg) {
            previewImg.src = currentImg.src;
        }
        // Reset file input
        const fileInput = document.getElementById('profilePictureInput');
        if (fileInput) {
            fileInput.value = '';
        }
        const modal = new bootstrap.Modal(document.getElementById('uploadProfilePictureModal'));
        modal.show();
    }

    function showNotification(message, type = 'info') {
        const toastContainer = document.getElementById('toastContainer') || createToastContainer();
        const toast = document.createElement('div');
        toast.className = `toast align-items-center text-bg-${type === 'error' ? 'danger' : type} border-0 show`;
        toast.setAttribute('role', 'alert');
        toast.innerHTML = `<div class="d-flex"><div class="toast-body">${message}</div><button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast"></button></div>`;
        toastContainer.appendChild(toast);
        setTimeout(() => { toast.remove(); }, 5000);
    }

    function createToastContainer() {
        const container = document.createElement('div');
        container.id = 'toastContainer';
        container.className = 'toast-container position-fixed top-0 end-0 p-3';
        container.style.zIndex = '1055';
        document.body.appendChild(container);
        return container;
    }

    function showLoadingState() {
        const profileSection = document.getElementById('profilePictureSection');
        if (profileSection) {
            profileSection.innerHTML = `<div class="d-flex justify-content-center align-items-center" style="height: 200px;">
            <div class="spinner-border text-primary" role="status"><span class="visually-hidden">Loading...</span></div>
            <span class="ms-2">Loading profile...</span>
        </div>`;
        }
        document.querySelectorAll('#profileDisplayForm input').forEach(f => {
            f.disabled = true;
            f.placeholder = 'Loading...';
        });
    }

    function hideLoadingState() {
        document.querySelectorAll('#profileDisplayForm input').forEach(f => f.disabled = false);

        const profileSection = document.getElementById('profilePictureSection');
        if (profileSection) {
            // Only restore if it was showing loading state
            if (profileSection.querySelector('.spinner-border')) {
                profileSection.innerHTML = `<img class="img-account-profile rounded-circle mb-2" id="profileImage"
                src="http://bootdey.com/img/Content/avatar/avatar1.png" alt="">
                <div class="small font-italic text-muted mb-4">JPG or PNG no larger than 5 MB</div>
                <button class="btn btn-primary" type="button" id="editProfileBtn">
                    <i class="fas fa-edit me-1"></i>Edit Profile
                </button>`;

                // Re-attach event listener
                document.getElementById('editProfileBtn').addEventListener('click', showEditModal);
            }

            // Always update the profile picture to current data
            if (currentProfileData.merged && currentProfileData.merged.profile_picture) {
                setTimeout(() => {
                    updateProfilePicture(currentProfileData.merged.profile_picture);
                }, 100); // Small delay to ensure DOM is ready
            }
        }
    }

    function showErrorState(errorMessage) {
        const profileSection = document.getElementById('profilePictureSection');
        // if (profileSection) {
        //     profileSection.innerHTML = `<div class="alert alert-danger text-center">
        //     <i class="fas fa-exclamation-triangle"></i>
        //     <p class="mb-0">Error loading profile: ${errorMessage}</p>
        //     <button class="btn btn-outline-danger btn-sm mt-2" onclick="fetchProfileAndPopulate()">
        //         <i class="fas fa-redo"></i> Retry
        //     </button>
        // </div>`;
        // }
    }

    function formatDate(dateString) {
        if (!dateString) return '';
        const date = new Date(dateString);
        if (isNaN(date.getTime())) return dateString;
        return date.toLocaleDateString('en-US', { month: '2-digit', day: '2-digit', year: 'numeric' });
    }
    function formatDateTime(dateTimeString) {
        if (!dateTimeString) return '';
        const date = new Date(dateTimeString);
        if (isNaN(date.getTime())) return dateTimeString;
        return date.toLocaleString('en-US', { month: 'short', day: 'numeric', year: 'numeric', hour: '2-digit', minute: '2-digit', hour12: true });
    }
    // Handle profile picture preview and upload
    document.addEventListener('DOMContentLoaded', function () {
        const fileInput = document.getElementById('profilePictureInput');
        const previewImg = document.getElementById('previewProfileImage');
        const uploadForm = document.getElementById('uploadProfilePictureForm');
        const saveBtn = document.getElementById('saveProfilePictureBtn');

        if (fileInput && previewImg) {
            fileInput.addEventListener('change', function (e) {
                const file = e.target.files[0];
                if (file) {
                    if (!['image/jpeg', 'image/png'].includes(file.type)) {
                        showNotification('Only JPG or PNG images are allowed.', 'error');
                        fileInput.value = '';
                        // Show the current profile image as preview
                        const currentImg = document.getElementById('profileImage');
                        if (currentImg && currentImg.src) {
                            previewImg.src = currentImg.src;
                        } else {
                            previewImg.src = 'assets/profiles/default.jpg';
                        }
                        return;
                    }
                    if (file.size > 5 * 1024 * 1024) {
                        showNotification('Image size must not exceed 5MB.', 'error');
                        fileInput.value = '';
                        // Show the current profile image as preview
                        const currentImg = document.getElementById('profileImage');
                        if (currentImg && currentImg.src) {
                            previewImg.src = currentImg.src;
                        } else {
                            previewImg.src = 'assets/profiles/default.jpg';
                        }
                        return;
                    }
                    const reader = new FileReader();
                    reader.onload = function (ev) {
                        previewImg.src = ev.target.result;
                    };
                    reader.readAsDataURL(file);
                } else {
                    // Show the current profile image as preview
                    const currentImg = document.getElementById('profileImage');
                    if (currentImg && currentImg.src) {
                        previewImg.src = currentImg.src;
                    } else {
                        previewImg.src = 'assets/profiles/default.jpg';
                    }
                }
            });
        }

        if (uploadForm) {
            uploadForm.addEventListener('submit', function (e) {
                e.preventDefault();
                if (!fileInput.files.length) {
                    showNotification('Please select an image to upload.', 'error');
                    return;
                }
                saveBtn.disabled = true;
                saveBtn.innerHTML = '<span class="spinner-border spinner-border-sm me-1"></span>Uploading...';

                const formData = new FormData();
                const file = fileInput.files[0];
               // console.log(file.type);
                if (file) {
                    formData.append('profile', file);
                }
                //console.log(formData);
                formData.append('id', id);

                // Add a check to ensure the file is actually selected and valid before submitting
                if (!file || !file.type || !file.size) {
                    showNotification('Failed to read the selected file. Please try again.', 'error');
                    saveBtn.disabled = false;
                    saveBtn.innerHTML = '<i class="fas fa-upload me-1"></i>Upload';
                    return;
                }

                fetch(`${ROOT}/student/upload_picture`, {
                    method: 'POST',
                    headers: {
                        'X-Requested-With': 'XMLHttpRequest',
                        'X-CSRF-TOKEN': '<?= $_SESSION['USER']['csrf_token'] ?? '' ?>'
                        // Do NOT set 'Content-Type' header here; let the browser set it automatically for FormData
                    },
                    body: formData
                })
                    .then(r => r.ok ? r.json() : Promise.reject('Upload failed'))
                    .then(data => {
                        if (data?.success && data.profile_picture) {
                            showNotification('Profile picture updated successfully.', 'success');
                            updateProfilePicture(data.profile_picture);
                            if (currentProfileData.merged) {
                                currentProfileData.merged.profile_picture = data.profile_picture;
                            }
                            // Close the modal after successful upload
                            var modalEl = document.getElementById('uploadProfilePictureModal');
                            if (modalEl) {
                                var modalInstance = bootstrap.Modal.getInstance(modalEl) || new bootstrap.Modal(modalEl);
                                modalInstance.hide();
                            }
                        } else {
                            throw new Error(data.message || 'Failed to upload image');
                        }
                    })
                    .catch(err => {
                        showNotification('Error: ' + (err.message || err), 'error');
                    })
                    .finally(() => {
                        saveBtn.disabled = false;
                        saveBtn.innerHTML = '<i class="fas fa-upload me-1"></i>Upload';
                    });
            });
        }
    });
    document.addEventListener('DOMContentLoaded', function () {
        fetchProfileAndPopulate();
        document.addEventListener('click', function (e) {
            if (e.target && e.target.id === 'editProfileBtn') showEditModal();
        });

        var modalEl = document.getElementById('uploadProfilePictureModal');
        if (modalEl) {
            modalEl.addEventListener('hidden.bs.modal', function () {
                // Reset preview image and file input when modal disappears
                document.getElementById('previewProfileImage').src = 'http://bootdey.com/img/Content/avatar/avatar1.png';
                document.getElementById('profilePictureInput').value = '';
                // Remove page dimming and restore scrollbar
                document.body.classList.remove('modal-open');
                document.body.style.removeProperty('padding-right');
                var backdrop = document.querySelector('.modal-backdrop');
                if (backdrop) backdrop.parentNode.removeChild(backdrop);
                document.body.style.overflow = ''; // Restore scrollbar
            });
        }
    });
</script>

<?= render('student/footer') ?>