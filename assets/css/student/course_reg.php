<?= render('student/header', ['title' => $title]) ?>
<main class="main-content" style="width: 78vw;">
    <div class="container-fluid">
        <div class="container">
            <h2 class="display-6 fw-light text-center mb-4">Course Registration</h2>
            
            <!-- Student Profile & Filters Section -->
            <div class="row mb-4">
                <div class="col-12">
                    <div class="card shadow-sm">
                        <div class="card-header bg-primary text-white">
                            <h5 class="mb-0"><i class="bi bi-person-circle"></i> Student Profile & Filters</h5>
                        </div>
                        <div class="card-body">
                            <div class="row align-items-center">
                                <!-- Student Profile Info -->
                                <div class="col-md-6">
                                    <div class="d-flex align-items-center">
                                        <div class="me-3">
                                            <img src="<?= ROOT ?>/assets/images/default-avatar.png" 
                                                 alt="Profile" class="rounded-circle" width="80" height="80"
                                                 id="studentProfilePic">
                                        </div>
                                        <div>
                                            <h6 class="mb-1" id="studentName">Loading...</h6>
                                            <p class="mb-1"><strong>Student ID:</strong> <span id="studentId">-</span></p>
                                            <p class="mb-1"><strong>Level:</strong> <span id="studentLevel">-</span></p>
                                            <p class="mb-0"><strong>Department:</strong> <span id="studentDepartment">-</span></p>
                                        </div>
                                    </div>
                                </div>
                                
                                <!-- Filters -->
                                <div class="col-md-6">
                                    <div class="row">
                                        <div class="col-md-6">
                                            <label for="academicYearFilter" class="form-label">Academic Year</label>
                                            <select class="form-select" id="academicYearFilter">
                                                <option value="">Select Year</option>
                                                <option value="2024-2025">2024-2025</option>
                                                <option value="2023-2024">2023-2024</option>
                                            </select>
                                        </div>
                                        <div class="col-md-6">
                                            <label for="semesterFilter" class="form-label">Semester</label>
                                            <select class="form-select" id="semesterFilter">
                                                <option value="">Select Semester</option>
                                                <option value="First">First</option>
                                                <option value="Second">Second</option>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="mt-3">
                                        <button class="btn btn-primary btn-sm" onclick="applyFilters()">
                                            <i class="bi bi-funnel"></i> Apply Filters
                                        </button>
                                        <button class="btn btn-outline-secondary btn-sm" onclick="clearFilters()">
                                            <i class="bi bi-x-circle"></i> Clear
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Registered Courses Section -->
            <div class="row">
                <div class="col-12">
                    <div class="card shadow-sm">
                        <div class="card-header d-flex justify-content-between align-items-center">
                            <h5 class="mb-0 text-primary">
                                <i class="bi bi-journal-bookmark"></i> Registered Courses
                                <span class="badge bg-secondary ms-2" id="totalCredits">0 Credits</span>
                            </h5>
                            <div>
                                <button class="btn btn-success btn-sm me-2" onclick="openRegistrationModal()">
                                    <i class="bi bi-plus-lg"></i> Register New Courses
                                </button>
                                <button class="btn btn-info btn-sm" onclick="exportRegistration('pdf')" type="button">
                                    <i class="bi bi-download"></i> Download View
                                </button>
                            </div>
                        </div>
                        <div class="card-body">
                            <div class="table-responsive">
                                <table id="registeredCoursesTable" class="table table-striped table-hover">
                                    <thead class="table-dark">
                                        <tr>
                                            <th>Course Code</th>
                                            <th>Course Title</th>
                                            <th>Credit Hours</th>
                                            <th>Lecturer</th>
                                            <th>Type</th>
                                            <th>Status</th>
                                            <th>Actions</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr>
                                            <td colspan="7" class="text-center text-muted py-4">
                                                <i class="bi bi-journal-x fs-1 d-block mb-2"></i>
                                                No courses registered. Apply filters and click "Register New Courses" to get started.
                                            </td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Course Registration Modal -->
    <div class="modal fade" id="courseRegistrationModal" tabindex="-1" aria-labelledby="courseRegistrationModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-xl">
            <div class="modal-content">
                <form id="courseRegistrationForm">
                    <div class="modal-header">
                        <h5 class="modal-title" id="courseRegistrationModalLabel">
                            <i class="bi bi-plus-circle"></i> Register New Courses
                        </h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <!-- Credit Limit Alert -->
                        <div class="alert alert-info mb-3">
                            <i class="bi bi-info-circle"></i>
                            <strong>Credit Limit:</strong> Maximum 24 credits per semester.
                            <span class="float-end">
                                <strong>Current Selection:</strong> 
                                <span id="selectedCredits" class="badge bg-primary">0</span> credits
                            </span>
                        </div>

                        <!-- Loading State -->
                        <div id="coursesLoading" class="text-center py-4">
                            <div class="spinner-border text-primary" role="status">
                                <span class="visually-hidden">Loading courses...</span>
                            </div>
                            <p class="mt-2">Loading available courses...</p>
                        </div>

                        <!-- Available Courses Table -->
                        <div id="coursesContainer" style="display: none;">
                            <div class="table-responsive">
                                <table id="availableCoursesTable" class="table table-sm table-striped">
                                    <thead class="table-primary">
                                        <tr>
                                            <th width="10%">Select</th>
                                            <th>Course Code</th>
                                            <th>Course Title</th>
                                            <th>Credit Hours</th>
                                            <th>Lecturer</th>
                                            <th>Type</th>
                                            <th>Prerequisites</th>
                                        </tr>
                                    </thead>
                                    <tbody id="availableCoursesBody">
                                        <!-- Dynamic content -->
                                    </tbody>
                                </table>
                            </div>
                        </div>

                        <!-- No Courses Message -->
                        <div id="noCoursesMessage" class="text-center py-4" style="display: none;">
                            <i class="bi bi-exclamation-circle fs-1 text-warning d-block mb-2"></i>
                            <h6>No Available Courses</h6>
                            <p class="text-muted">No courses available for your current level and department in the selected semester.</p>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <div class="me-auto">
                            <small class="text-muted">
                                Selected: <span id="selectedCount">0</span> courses | 
                                Credits: <span id="modalSelectedCredits">0</span>/24
                            </small>
                        </div>
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                            <i class="bi bi-x-lg"></i> Cancel
                        </button>
                        <button type="submit" class="btn btn-primary" id="submitRegistration">
                            <i class="bi bi-check-lg"></i> Submit Registration
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Drop Course Confirmation Modal -->
    <div class="modal fade" id="dropCourseModal" tabindex="-1" aria-labelledby="dropCourseModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="dropCourseModalLabel">
                        <i class="bi bi-exclamation-triangle text-warning"></i> Drop Course
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="alert alert-warning">
                        <strong>Are you sure you want to drop this course?</strong>
                        <br><small>This action cannot be undone and may affect your academic progress.</small>
                    </div>
                    <div id="dropCourseInfo"></div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                        <i class="bi bi-x-lg"></i> Cancel
                    </button>
                    <button type="button" class="btn btn-danger" id="confirmDropCourse">
                        <i class="bi bi-trash"></i> Drop Course
                    </button>
                </div>
            </div>
        </div>
    </div>
</main>

<script>
(function() {
    const ROOT = '<?= ROOT ?>';
    let studentData = {};
    let registeredCourses = [];
    let availableCourses = [];
    let selectedCourses = [];
    let droppingCourseId = null;

    // Initialize page
    function init() {
        loadStudentProfile();
        setupEventListeners();
    }

    // Load student profile data
    function loadStudentProfile() {
        fetch(`${ROOT}/course_reg/profile`, {
            method: 'GET',
            headers: {
                'X-Requested-With': 'XMLHttpRequest',
                'X-CSRF-TOKEN': '<?= $_SESSION['USER']['csrf_token'] ?? '' ?>'
            }
        })
        .then(r => r.json())
        .then(data => {
            if (data.success) {
                studentData = data.data;
                populateStudentProfile();
                // Set default filters based on student data
                document.getElementById('academicYearFilter').value = studentData.academic_year || '';
                // Auto-apply filters if we have student data
                if (studentData.academic_year) {
                    applyFilters();
                }
            } else {
                showToast('Failed to load student profile', 'danger');
            }
        })
        .catch(error => {
            console.error('Error loading student profile:', error);
            showToast('Error loading student profile', 'danger');
        });
    }

    // Populate student profile section
    function populateStudentProfile() {
        document.getElementById('studentName').textContent = studentData.full_name || '-';
        document.getElementById('studentId').textContent = studentData.student_id || '-';
        document.getElementById('studentLevel').textContent = studentData.level || '-';
        document.getElementById('studentDepartment').textContent = studentData.department || '-';
        
        // Set profile picture if available
        if (studentData.profile) {
            document.getElementById('studentProfilePic').src = `${ROOT}/${studentData.profile}`;
        }
    }

    // Setup event listeners
    function setupEventListeners() {
        // Modal form submission
        document.getElementById('courseRegistrationForm').addEventListener('submit', handleRegistrationSubmit);
        
        // Drop course confirmation
        document.getElementById('confirmDropCourse').addEventListener('click', handleDropCourse);
        
        // Course selection change events will be added dynamically
    }

    // Apply filters and load registered courses
    window.applyFilters = function() {
        const academicYear = document.getElementById('academicYearFilter').value;
        const semester = document.getElementById('semesterFilter').value;
        
        if (!academicYear || !semester) {
            showToast('Please select both Academic Year and Semester', 'warning');
            return;
        }
        
        loadRegisteredCourses(academicYear, semester);
    };

    // Clear filters
    window.clearFilters = function() {
        document.getElementById('academicYearFilter').value = '';
        document.getElementById('semesterFilter').value = '';
        clearRegisteredCoursesTable();
    };

    // Load registered courses
    function loadRegisteredCourses(academicYear, semester) {
        const params = new URLSearchParams({
            academic_year: academicYear,
            semester: semester
        });
        
        fetch(`${ROOT}/course_reg/registeredCourses?${params}`, {
            method: 'GET',
            headers: {
                'X-Requested-With': 'XMLHttpRequest',
                'X-CSRF-TOKEN': '<?= $_SESSION['USER']['csrf_token'] ?? '' ?>'
            }
        })
        .then(r => r.json())
        .then(data => {
            if (data.success) {
                registeredCourses = data.data || [];
                populateRegisteredCoursesTable();
                updateTotalCredits();
            } else {
                showToast(data.message || 'Failed to load registered courses', 'danger');
                clearRegisteredCoursesTable();
            }
        })
        .catch(error => {
            console.error('Error loading registered courses:', error);
            showToast('Error loading registered courses', 'danger');
            clearRegisteredCoursesTable();
        });
    }

    // Populate registered courses table
    function populateRegisteredCoursesTable() {
        const tbody = document.querySelector('#registeredCoursesTable tbody');
        
        if (registeredCourses.length === 0) {
            tbody.innerHTML = `
                <tr>
                    <td colspan="7" class="text-center text-muted py-4">
                        <i class="bi bi-journal-x fs-1 d-block mb-2"></i>
                        No courses registered for the selected period.
                    </td>
                </tr>
            `;
            return;
        }
        
        tbody.innerHTML = registeredCourses.map(course => `
            <tr>
                <td><strong>${course.course_code}</strong></td>
                <td>${course.course_title}</td>
                <td>
                    <span class="badge bg-secondary">${course.credit_hours} hrs</span>
                </td>
                <td>${course.lecturer_name || 'TBA'}</td>
                <td>
                    <span class="badge ${course.type === 'core' ? 'bg-primary' : 'bg-info'}">${course.type}</span>
                </td>
                <td>
                    <span class="badge ${getStatusBadgeClass(course.status)}">${course.status || 'Registered'}</span>
                </td>
                <td>
                    <div class="btn-group btn-group-sm">
                        <button class="btn btn-outline-info" onclick="viewCourseDetails(${course.id})" title="View Details">
                            <i class="bi bi-eye"></i>
                        </button>
                        <button class="btn btn-outline-danger" onclick="dropCourse(${course.id}, '${course.course_code}')" title="Drop Course">
                            <i class="bi bi-trash"></i>
                        </button>
                    </div>
                </td>
            </tr>
        `).join('');
    }

    // Clear registered courses table
    function clearRegisteredCoursesTable() {
        const tbody = document.querySelector('#registeredCoursesTable tbody');
        tbody.innerHTML = `
            <tr>
                <td colspan="7" class="text-center text-muted py-4">
                    <i class="bi bi-funnel fs-1 d-block mb-2"></i>
                    Apply filters to view registered courses.
                </td>
            </tr>
        `;
        document.getElementById('totalCredits').textContent = '0 Credits';
    }

    // Update total credits display
    function updateTotalCredits() {
        const totalCredits = registeredCourses.reduce((sum, course) => sum + (parseInt(course.credit_hours) || 0), 0);
        document.getElementById('totalCredits').textContent = `${totalCredits} Credits`;
    }

    // Open course registration modal
    window.openRegistrationModal = function() {
        const academicYear = document.getElementById('academicYearFilter').value;
        const semester = document.getElementById('semesterFilter').value;
        
        if (!academicYear || !semester) {
            showToast('Please select Academic Year and Semester first', 'warning');
            return;
        }
        
        selectedCourses = [];
        updateSelectedCredits();
        
        // Show modal and load available courses
        const modal = new bootstrap.Modal(document.getElementById('courseRegistrationModal'));
        modal.show();
        
        loadAvailableCourses(academicYear, semester);
    };

    // Load available courses for registration
    function loadAvailableCourses(academicYear, semester) {
        document.getElementById('coursesLoading').style.display = 'block';
        document.getElementById('coursesContainer').style.display = 'none';
        document.getElementById('noCoursesMessage').style.display = 'none';
        
        const params = new URLSearchParams({
            academic_year: academicYear,
            semester: semester,
            level: studentData.level,
            department: studentData.department
        });
        
        fetch(`${ROOT}/course_reg/availableCourses?${params}`, {
            method: 'GET',
            headers: {
                'X-Requested-With': 'XMLHttpRequest',
                'X-CSRF-TOKEN': '<?= $_SESSION['USER']['csrf_token'] ?? '' ?>'
            }
        })
        .then(r => r.json())
        .then(data => {
            document.getElementById('coursesLoading').style.display = 'none';
            
            if (data.success && data.data && data.data.length > 0) {
                availableCourses = data.data;
                populateAvailableCoursesTable();
                document.getElementById('coursesContainer').style.display = 'block';
            } else {
                document.getElementById('noCoursesMessage').style.display = 'block';
            }
        })
        .catch(error => {
            console.error('Error loading available courses:', error);
            document.getElementById('coursesLoading').style.display = 'none';
            document.getElementById('noCoursesMessage').style.display = 'block';
            showToast('Error loading available courses', 'danger');
        });
    }

    // Populate available courses table
    function populateAvailableCoursesTable() {
        const tbody = document.getElementById('availableCoursesBody');
        
        tbody.innerHTML = availableCourses.map(course => `
            <tr>
                <td>
                    <div class="form-check">
                        <input class="form-check-input course-checkbox" type="checkbox" 
                               value="${course.id}" data-credits="${course.credit_hours}"
                               id="course_${course.id}" onchange="handleCourseSelection(this)">
                        <label class="form-check-label" for="course_${course.id}"></label>
                    </div>
                </td>
                <td><strong>${course.course_code}</strong></td>
                <td>${course.course_title}</td>
                <td>
                    <span class="badge bg-secondary">${course.credit_hours} hrs</span>
                </td>
                <td>${course.lecturer_name || 'TBA'}</td>
                <td>
                    <span class="badge ${course.type === 'core' ? 'bg-primary' : 'bg-info'}">${course.type}</span>
                </td>
                <td>
                    <small class="text-muted">${course.prerequisites || 'None'}</small>
                </td>
            </tr>
        `).join('');
    }

    // Handle course selection
    window.handleCourseSelection = function(checkbox) {
        const courseId = parseInt(checkbox.value);
        const credits = parseInt(checkbox.dataset.credits);
        
        if (checkbox.checked) {
            // Check credit limit
            const currentCredits = selectedCourses.reduce((sum, c) => sum + c.credits, 0);
            if (currentCredits + credits > 24) {
                checkbox.checked = false;
                showToast('Cannot exceed 24 credits per semester', 'warning');
                return;
            }
            
            selectedCourses.push({ id: courseId, credits: credits });
        } else {
            selectedCourses = selectedCourses.filter(c => c.id !== courseId);
        }
        
        updateSelectedCredits();
    };

    // Update selected credits display
    function updateSelectedCredits() {
        const totalCredits = selectedCourses.reduce((sum, c) => sum + c.credits, 0);
        const count = selectedCourses.length;
        
        document.getElementById('selectedCredits').textContent = totalCredits;
        document.getElementById('selectedCount').textContent = count;
        document.getElementById('modalSelectedCredits').textContent = totalCredits;
        
        // Update submit button state
        const submitBtn = document.getElementById('submitRegistration');
        submitBtn.disabled = count === 0;
    }

    // Handle registration form submission
    function handleRegistrationSubmit(e) {
        e.preventDefault();
        
        if (selectedCourses.length === 0) {
            showToast('Please select at least one course', 'warning');
            return;
        }
        
        const academicYear = document.getElementById('academicYearFilter').value;
        const semester = document.getElementById('semesterFilter').value;
        
        const submitBtn = document.getElementById('submitRegistration');
        const originalText = submitBtn.innerHTML;
        submitBtn.innerHTML = '<i class="bi bi-hourglass-split"></i> Registering...';
        submitBtn.disabled = true;
        
        const payload = {
            courses: selectedCourses.map(c => c.id),
            academic_year: academicYear,
            semester: semester
        };
        
        fetch(`${ROOT}/course_reg/registerCourses`, {
            method: 'POST',
            headers: {
                'X-Requested-With': 'XMLHttpRequest',
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': '<?= $_SESSION['USER']['csrf_token'] ?? '' ?>'
            },
            body: JSON.stringify(payload)
        })
        .then(r => r.json())
        .then(data => {
            if (data.success) {
                showToast(data.message || 'Courses registered successfully', 'success');
                bootstrap.Modal.getInstance(document.getElementById('courseRegistrationModal')).hide();
                // Reload registered courses
                loadRegisteredCourses(academicYear, semester);
            } else {
                showToast(data.message || 'Failed to register courses', 'danger');
            }
        })
        .catch(error => {
            console.error('Error registering courses:', error);
            showToast('Error registering courses', 'danger');
        })
        .finally(() => {
            submitBtn.innerHTML = originalText;
            submitBtn.disabled = false;
        });
    }

    // Drop course
    window.dropCourse = function(courseId, courseCode) {
        droppingCourseId = courseId;
        
        // Find course details
        const course = registeredCourses.find(c => c.id === courseId);
        if (course) {
            document.getElementById('dropCourseInfo').innerHTML = `
                <div class="card">
                    <div class="card-body">
                        <h6 class="card-title">${course.course_code} - ${course.course_title}</h6>
                        <p class="card-text">
                            <strong>Credit Hours:</strong> ${course.credit_hours}<br>
                            <strong>Lecturer:</strong> ${course.lecturer_name}<br>
                            <strong>Type:</strong> ${course.type}
                        </p>
                    </div>
                </div>
            `;
        }
        
        const modal = new bootstrap.Modal(document.getElementById('dropCourseModal'));
        modal.show();
    };

    // Handle drop course confirmation
    function handleDropCourse() {
        if (!droppingCourseId) return;
        
        const confirmBtn = document.getElementById('confirmDropCourse');
        const originalText = confirmBtn.innerHTML;
        confirmBtn.innerHTML = '<i class="bi bi-hourglass-split"></i> Dropping...';
        confirmBtn.disabled = true;

        fetch(`${ROOT}/course_reg/dropCourse/${droppingCourseId}`, {
            method: 'DELETE',
            headers: {
                'X-Requested-With': 'XMLHttpRequest',
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': '<?= $_SESSION['USER']['csrf_token'] ?? '' ?>'
            }
        })
        .then(r => r.json())
        .then(data => {
            if (data.success) {
                showToast(data.message || 'Course dropped successfully', 'success');
                bootstrap.Modal.getInstance(document.getElementById('dropCourseModal')).hide();
                
                // Reload registered courses
                const academicYear = document.getElementById('academicYearFilter').value;
                const semester = document.getElementById('semesterFilter').value;
                loadRegisteredCourses(academicYear, semester);
            } else {
                showToast(data.message || 'Failed to drop course', 'danger');
            }
        })
        .catch(error => {
            console.error('Error dropping course:', error);
            showToast('Error dropping course', 'danger');
        })
        .finally(() => {
            confirmBtn.innerHTML = originalText;
            confirmBtn.disabled = false;
        });
    }

    // Export registration data
    window.exportRegistration = function(format) {
        const academicYear = document.getElementById('academicYearFilter').value;
        const semester = document.getElementById('semesterFilter').value;

        if (!academicYear || !semester) {
            showToast('Please apply filters first', 'warning');
            return;
        }

        const params = new URLSearchParams({
            academic_year: academicYear,
            semester: semester,
            format: format
        });

        fetch(`${ROOT}/course_reg/exportRegistration?${params}`, {
            method: 'GET',
            headers: {
                'X-Requested-With': 'XMLHttpRequest',
                'X-CSRF-TOKEN': '<?= $_SESSION['USER']['csrf_token'] ?? '' ?>'
            }
        })
        .then(response => {
            if (!response.ok) throw new Error('Export failed');
            return response.blob();
        })
        .then(blob => {
            const url = window.URL.createObjectURL(blob);
            const a = document.createElement('a');
            a.href = url;
            a.download = `registration_${academicYear}_${semester}.${format === 'pdf' ? 'pdf' : 'xlsx'}`;
            document.body.appendChild(a);
            a.click();
            a.remove();
            window.URL.revokeObjectURL(url);
            showToast(`Exported registration as ${format.toUpperCase()}`, 'success');
        })
        .catch(() => {
            showToast('Failed to export registration', 'danger');
        });
    };

    // View course details
    window.viewCourseDetails = function(courseId) {
        const course = registeredCourses.find(c => c.id === courseId);
        if (!course) return;
        
        // Create and show course details modal
        let modal = document.getElementById('courseDetailsModal');
        if (!modal) {
            modal = document.createElement('div');
            modal.className = 'modal fade';
            modal.id = 'courseDetailsModal';
            modal.innerHTML = `
                <div class="modal-dialog">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title">Course Details</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                        </div>
                        <div class="modal-body" id="courseDetailsBody"></div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                        </div>
                    </div>
                </div>
            `;
            document.body.appendChild(modal);
        }
        
        document.getElementById('courseDetailsBody').innerHTML = `
            <div class="mb-2"><strong>Course Code:</strong> ${course.course_code}</div>
            <div class="mb-2"><strong>Title:</strong> ${course.course_title}</div>
            <div class="mb-2"><strong>Credit Hours:</strong> ${course.credit_hours}</div>
            <div class="mb-2"><strong>Lecturer:</strong> ${course.lecturer_name || 'TBA'}</div>
            <div class="mb-2"><strong>Type:</strong> ${course.type}</div>
            <div class="mb-2"><strong>Department:</strong> ${course.department}</div>
            <div class="mb-2"><strong>Status:</strong> ${course.status || 'Registered'}</div>
            <div class="mb-2"><strong>Academic Year:</strong> ${course.academic_year}</div>
            <div class="mb-2"><strong>Semester:</strong> ${course.semester}</div>
        `;
        
        new bootstrap.Modal(modal).show();
    };

    // Utility functions
    function getStatusBadgeClass(status) {
        switch (status?.toLowerCase()) {
            case 'registered': return 'bg-primary';
            case 'in_progress': return 'bg-info';
            case 'completed': return 'bg-success';
            case 'dropped': return 'bg-danger';
            case 'failed': return 'bg-warning';
            default: return 'bg-secondary';
        }
    }

    function showToast(message, type = 'success') {
        let toastContainer = document.getElementById('toast-container');
        if (!toastContainer) {
            toastContainer = document.createElement('div');
            toastContainer.id = 'toast-container';
            toastContainer.style.position = 'fixed';
            toastContainer.style.top = '20px';
            toastContainer.style.right = '20px';
            toastContainer.style.zIndex = 1080;
            document.body.appendChild(toastContainer);
        }
        
        const toast = document.createElement('div');
        toast.className = `toast align-items-center text-bg-${type} border-0 show`;
        toast.innerHTML = `
            <div class="d-flex">
                <div class="toast-body">${message}</div>
                <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast"></button>
            </div>
        `;
        
        toastContainer.appendChild(toast);
        setTimeout(() => {
            toast.classList.remove('show');
            toast.addEventListener('transitionend', () => toast.remove());
        }, 4000);
    }

    // Initialize when DOM is ready
    document.addEventListener('DOMContentLoaded', init);
})();
</script>

<?= render('student/footer') ?>