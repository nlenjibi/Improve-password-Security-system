<?= render('student/header', ['title' => $title]) ?>
<!-- <link rel="stylesheet" type="text/css" href="<?= ROOT('/assets/css/view_results.css') ?>"> -->
<main class="main-content">
    <div class="container-fluid">
        <div class="container" id="pricing">
            <!-- Page Title -->
            <h2 class="display-6 fw-light text-center mb-2">
                Academic Results
            </h2>
            <!-- Description -->
            <p class="text-muted text-center mb-5">
                View and download your academic performance results.
            </p>

            <!-- Results Cards -->
            <div class="row justify-content-center" style="width: 74vw;">
                <div class="col-12">
                    <div class="card mb-4 rounded-3 shadow-sm">
                        <div class="card-header py-3 text-white d-flex justify-content-between align-items-center">
                            <h4 class="my-0 fw-normal mb-0 text-primary">My Academic Results</h4>
                            <div>
                                <button class="btn btn-info btn-sm me-2" onclick="downloadCurrentResults()"
                                    id="downloadCurrentBtn" disabled>
                                    <i class="bi bi-file-pdf"></i> Download Current Results
                                </button>
                                <button class="btn btn-success btn-sm" onclick="downloadCumulativeResults()"
                                    id="downloadCumulativeBtn">
                                    <i class="bi bi-file-pdf"></i> Download Cumulative Results
                                </button>
                            </div>
                        </div>
                        <div class="card-body">
                            <!-- Filter Section -->
                            <div class="row mb-4">
                                <div class="col-md-4">
                                    <label for="academicYearFilter" class="form-label">Academic Year</label>
                                    <select class="form-select" id="academicYearFilter" onchange="applyFilters()">
                                        <option value="">Select Academic Year</option>
                                    </select>
                                </div>
                                <div class="col-md-4">
                                    <label for="semesterFilter" class="form-label">Semester</label>
                                    <select class="form-select" id="semesterFilter" onchange="applyFilters()">
                                        <option value="">Select Semester</option>
                                        <option value="first">First Semester</option>
                                        <option value="second">Second Semester</option>
                                    </select>
                                </div>
                                <div class="col-md-4">
                                    <div class="mt-4">
                                        <button class="btn btn-primary" onclick="clearFilters()">
                                            <i class="bi bi-arrow-clockwise"></i> Clear Filters
                                        </button>
                                    </div>
                                </div>
                            </div>

                            <!-- Academic Summary Cards -->
                            <div class="row mb-4" id="summaryCards">
                                <div class="col-md-3">
                                    <div class="card text-center bg-light">
                                        <div class="card-body py-2">
                                            <h6 class="card-title mb-1">Courses</h6>
                                            <h4 class="text-primary mb-0" id="totalCourses">0</h4>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="card text-center bg-light">
                                        <div class="card-body py-2">
                                            <h6 class="card-title mb-1">Credit Hours</h6>
                                            <h4 class="text-info mb-0" id="totalCredits">0</h4>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="card text-center bg-light">
                                        <div class="card-body py-2">
                                            <h6 class="card-title mb-1">Semester GPA</h6>
                                            <h4 class="text-success mb-0" id="semesterGPA">0.0</h4>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="card text-center bg-light">
                                        <div class="card-body py-2">
                                            <h6 class="card-title mb-1">CGPA</h6>
                                            <h4 class="text-warning mb-0" id="cumulativeGPA">0.0</h4>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Results Table -->
                            <div class="table-responsive">
                                <table id="resultsTable" class="table table-striped table-bordered responsive"
                                    style="width:100%">
                                    <thead>
                                        <tr>
                                            <th>Course Code</th>
                                            <th>Course Title</th>
                                            <th>Credit Hours</th>
                                            <th>Quiz</th>
                                            <th>Assignment</th>
                                            <th>Mid-Sem</th>
                                            <th>Attendance</th>
                                            <th>CA Score</th>
                                            <th>Exam Score</th>
                                            <th>Total Score</th>
                                            <th>Grade</th>
                                            <th>GPA</th>
                                            <th>Status</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <!-- Dynamic content -->
                                    </tbody>
                                </table>
                            </div>

                            <!-- No Results Message -->
                            <div id="noResultsMessage" class="text-center py-5" style="display: none;">
                                <i class="bi bi-clipboard-x fs-1 text-muted d-block mb-3"></i>
                                <h5 class="text-muted">No Results Available</h5>
                                <p class="text-muted">
                                    No results have been released for the selected academic year and semester.<br>
                                    Please check back later or contact your academic advisor.
                                </p>
                            </div>

                            <!-- Performance Summary -->
                            <div id="performanceSummary" class="mt-4" style="display: none;">
                                <div class="card">
                                    <div class="card-header">
                                        <h6 class="mb-0">Performance Summary</h6>
                                    </div>
                                    <div class="card-body">
                                        <div class="row">
                                            <div class="col-md-6">
                                                <canvas id="gradeDistributionChart" width="400" height="200"></canvas>
                                            </div>
                                            <div class="col-md-6">
                                                <div class="table-responsive">
                                                    <table class="table table-sm">
                                                        <thead>
                                                            <tr>
                                                                <th>Grade</th>
                                                                <th>Count</th>
                                                                <th>Percentage</th>
                                                            </tr>
                                                        </thead>
                                                        <tbody id="gradeBreakdownTable">
                                                            <!-- Dynamic content -->
                                                        </tbody>
                                                    </table>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Course Details Modal -->
                        <div class="modal fade" id="courseDetailsModal" tabindex="-1"
                            aria-labelledby="courseDetailsModalLabel" aria-hidden="true">
                            <div class="modal-dialog modal-lg">
                                <div class="modal-content">
                                    <div class="modal-header">
                                        <h5 class="modal-title" id="courseDetailsModalLabel">Course Performance Details
                                        </h5>
                                        <button type="button" class="btn-close" data-bs-dismiss="modal"
                                            aria-label="Close"></button>
                                    </div>
                                    <div class="modal-body" id="courseDetailsBody">
                                        <!-- Dynamic content -->
                                    </div>
                                    <div class="modal-footer">
                                        <button type="button" class="btn btn-secondary"
                                            data-bs-dismiss="modal">Close</button>
                                    </div>
                                </div>
                            </div>
                        </div>

                    </div>
                </div>
            </div>
        </div>
    </div>
</main>

<!-- Include Chart.js for performance visualization -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>
    (function () {
        const ROOT = '<?= ROOT ?>';
        let allResults = [];
        let filteredResults = [];
        let currentFilters = { academic_year: '', semester: '' };
        let gradeChart = null;

        // Utility: Show toast notification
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
            toast.setAttribute('role', 'alert');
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

        // Create XHR GET request
        function createXHRGET(url, callback) {
            const xhr = new XMLHttpRequest();
            xhr.open('GET', url, true);
            xhr.setRequestHeader('X-Requested-With', 'XMLHttpRequest');
            xhr.setRequestHeader('X-CSRF-TOKEN', '<?= $_SESSION['USER']['csrf_token'] ?? '' ?>');

            xhr.onreadystatechange = function () {
                if (xhr.readyState === 4) {
                    if (xhr.status === 200) {
                        try {
                            const data = JSON.parse(xhr.responseText);
                            callback(null, data);
                        } catch (e) {
                            callback(new Error('Invalid JSON response'), null);
                        }
                    } else {
                        callback(new Error(`HTTP ${xhr.status}: ${xhr.statusText}`), null);
                    }
                }
            };

            xhr.onerror = function () {
                callback(new Error('Network error occurred'), null);
            };

            xhr.send();
        }

        // Fetch student results
        function fetchStudentResults() {
            const url = `${ROOT}/view_results/getStudentResults`;

            createXHRGET(url, function (error, data) {
                if (error) {
                    console.error('Error fetching results:', error);
                    showToast('Error loading results: ' + error.message, 'danger');
                    showNoResults();
                    return;
                }

                if (data && data.success && Array.isArray(data.data)) {
                    allResults = data.data;
                    populateFilters();

                    // Load the most recent semester by default
                    if (allResults.length > 0) {
                        const latestResult = allResults[0]; // Assuming results are ordered by latest first
                        document.getElementById('academicYearFilter').value = latestResult.academic_year;
                        document.getElementById('semesterFilter').value = latestResult.semester;
                        applyFilters();
                    } else {
                        showNoResults();
                    }
                } else {
                    showToast(data?.message || 'Failed to load results', 'danger');
                    showNoResults();
                }
            });
        }

        // Populate filter dropdowns
        function populateFilters() {
            const academicYears = [...new Set(allResults.map(r => r.academic_year))].sort().reverse();
            const academicYearSelect = document.getElementById('academicYearFilter');

            academicYearSelect.innerHTML = '<option value="">Select Academic Year</option>';
            academicYears.forEach(year => {
                academicYearSelect.innerHTML += `<option value="${year}">${year}</option>`;
            });
        }

        // Apply filters
        window.applyFilters = function () {
            const academicYear = document.getElementById('academicYearFilter').value;
            const semester = document.getElementById('semesterFilter').value;

            currentFilters = { academic_year: academicYear, semester: semester };

            if (!academicYear || !semester) {
                showNoResults();
                return;
            }

            filteredResults = allResults.filter(r => {
                return r.academic_year === academicYear && r.semester === semester;
            });

            if (filteredResults.length === 0) {
                showNoResults();
            } else {
                populateResultsTable();
                updateSummaryCards();
                updatePerformanceChart();
                document.getElementById('downloadCurrentBtn').disabled = false;
            }
        };

        // Clear filters
        window.clearFilters = function () {
            document.getElementById('academicYearFilter').value = '';
            document.getElementById('semesterFilter').value = '';
            filteredResults = [];
            currentFilters = { academic_year: '', semester: '' };
            showNoResults();
            document.getElementById('downloadCurrentBtn').disabled = true;
        };

        // Show no results message
        function showNoResults() {
            document.getElementById('resultsTable').style.display = 'none';
            document.getElementById('noResultsMessage').style.display = 'block';
            document.getElementById('performanceSummary').style.display = 'none';

            // Reset summary cards
            document.getElementById('totalCourses').textContent = '0';
            document.getElementById('totalCredits').textContent = '0';
            document.getElementById('semesterGPA').textContent = '0.0';
        }

        // Populate results table
        function populateResultsTable() {
            const tbody = document.querySelector('#resultsTable tbody');
            const $table = $('#resultsTable');

            // Destroy existing DataTable if it exists
            if ($.fn.DataTable.isDataTable('#resultsTable')) {
                $table.DataTable().destroy();
            }

            tbody.innerHTML = filteredResults.map(result => {
                const gradeColor = getGradeColor(result.grade);
                const status = getResultStatus(result);
                const statusColor = getStatusColor(status);

                return `
                <tr class="result-row" style="cursor: pointer;" data-course-id="${result.course_id}">
                    <td><strong>${result.course_code}</strong></td>
                    <td>${result.course_title}</td>
                    <td class="text-center">${result.credit_hours}</td>
                    <td class="text-center">${result.quiz || '-'}</td>
                    <td class="text-center">${result.assignment || '-'}</td>
                    <td class="text-center">${result.midsem || '-'}</td>
                    <td class="text-center">${result.attendance || '-'}</td>
                    <td class="text-center"><span class="badge bg-secondary">${result.CA_score || 0}</span></td>
                    <td class="text-center"><span class="badge bg-primary">${result.exam_score || 'Pending'}</span></td>
                    <td class="text-center"><strong class="text-success">${result.total_score || '-'}</strong></td>
                    <td class="text-center"><span class="badge ${gradeColor}">${result.grade || 'Pending'}</span></td>
                    <td class="text-center"><span class="badge bg-info">${result.gpa || '0.0'}</span></td>
                    <td class="text-center"><span class="badge ${statusColor}">${status}</span></td>
                </tr>
            `;
            }).join('');

            // Show table and hide no results message
            document.getElementById('resultsTable').style.display = 'table';
            document.getElementById('noResultsMessage').style.display = 'none';
            document.getElementById('performanceSummary').style.display = 'block';

            // Initialize DataTable
            $table.DataTable({
                pageLength: 25,
                responsive: true,
                order: [[0, 'asc']], // Sort by course code
                columnDefs: [
                    { targets: [2, 3, 4, 5, 6, 7, 8, 9, 10, 11, 12], className: 'text-center' }
                ]
            });

            // Add click handlers for rows
            handleRowClicks();
        }

        // Handle row clicks for course details
        function handleRowClicks() {
            document.querySelectorAll('.result-row').forEach(row => {
                row.addEventListener('click', function () {
                    const courseId = this.getAttribute('data-course-id');
                    showCourseDetails(courseId);
                });
            });
        }

        // Show course details modal
        function showCourseDetails(courseId) {
            const result = filteredResults.find(r => r.course_id == courseId);

            if (!result) return;

            const modalTitle = document.getElementById('courseDetailsModalLabel');
            const modalBody = document.getElementById('courseDetailsBody');

            modalTitle.textContent = `${result.course_code} - ${result.course_title}`;

            modalBody.innerHTML = `
            <div class="row">
                <div class="col-md-6">
                    <h6>Course Information</h6>
                    <table class="table table-sm">
                        <tr><td><strong>Course Code:</strong></td><td>${result.course_code}</td></tr>
                        <tr><td><strong>Course Title:</strong></td><td>${result.course_title}</td></tr>
                        <tr><td><strong>Credit Hours:</strong></td><td>${result.credit_hours}</td></tr>
                        <tr><td><strong>Lecturer:</strong></td><td>${result.lecturer_name || 'Not Available'}</td></tr>
                        <tr><td><strong>Department:</strong></td><td>${result.department || 'Not Available'}</td></tr>
                    </table>
                </div>
                <div class="col-md-6">
                    <h6>Assessment Breakdown</h6>
                    <table class="table table-sm">
                        <tr><td><strong>Quiz:</strong></td><td>${result.quiz || 'N/A'}</td></tr>
                        <tr><td><strong>Assignment:</strong></td><td>${result.assignment || 'N/A'}</td></tr>
                        <tr><td><strong>Mid-Semester:</strong></td><td>${result.midsem || 'N/A'}</td></tr>
                        <tr><td><strong>Attendance:</strong></td><td>${result.attendance || 'N/A'}</td></tr>
                        <tr><td><strong>CA Score:</strong></td><td><span class="badge bg-secondary">${result.CA_score || 0}</span> / 40</td></tr>
                    </table>
                </div>
            </div>
            
            <div class="mt-3">
                <h6>Final Results</h6>
                <div class="row">
                    <div class="col-md-3">
                        <div class="card text-center">
                            <div class="card-body">
                                <h6>Exam Score</h6>
                                <h4 class="text-primary">${result.exam_score || 'Pending'}</h4>
                                <small>/60</small>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="card text-center">
                            <div class="card-body">
                                <h6>Total Score</h6>
                                <h4 class="text-success">${result.total_score || 'Pending'}</h4>
                                <small>/100</small>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="card text-center">
                            <div class="card-body">
                                <h6>Grade</h6>
                                <h4 class="text-warning">${result.grade || 'Pending'}</h4>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="card text-center">
                            <div class="card-body">
                                <h6>GPA</h6>
                                <h4 class="text-info">${result.gpa || '0.0'}</h4>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        `;

            new bootstrap.Modal(document.getElementById('courseDetailsModal')).show();
        }

        // Update summary cards
        function updateSummaryCards() {
            const totalCourses = filteredResults.length;
            const totalCredits = filteredResults.reduce((sum, r) => sum + parseInt(r.credit_hours || 0), 0);

            // Calculate semester GPA (credit-weighted)
            let totalGradePoints = 0;
            let totalCreditHours = 0;

            filteredResults.forEach(r => {
                if (r.gpa && r.credit_hours) {
                    totalGradePoints += parseFloat(r.gpa) * parseInt(r.credit_hours);
                    totalCreditHours += parseInt(r.credit_hours);
                }
            });

            const semesterGPA = totalCreditHours > 0 ? (totalGradePoints / totalCreditHours).toFixed(2) : '0.0';

            document.getElementById('totalCourses').textContent = totalCourses;
            document.getElementById('totalCredits').textContent = totalCredits;
            document.getElementById('semesterGPA').textContent = semesterGPA;

            // Fetch and update CGPA
            fetchCGPA();
        }

        // Fetch CGPA
        function fetchCGPA() {
            const url = `${ROOT}/view_results/getCGPA`;

            createXHRGET(url, function (error, data) {
                if (!error && data && data.success) {
                    document.getElementById('cumulativeGPA').textContent = data.cgpa || '0.0';
                }
            });
        }

        // Update performance chart
        function updatePerformanceChart() {
            const gradeData = {};
            const grades = ['A',  'B+', 'B',  'C+', 'C',  'D+', 'D', 'F'];

            grades.forEach(grade => gradeData[grade] = 0);
            filteredResults.forEach(r => {
                if (r.grade && gradeData.hasOwnProperty(r.grade)) {
                    gradeData[r.grade]++;
                }
            });

            const ctx = document.getElementById('gradeDistributionChart').getContext('2d');

            if (gradeChart) {
                gradeChart.destroy();
            }

            gradeChart = new Chart(ctx, {
                type: 'doughnut',
                data: {
                    labels: grades,
                    datasets: [{
                        data: Object.values(gradeData),
                        backgroundColor: [
                            '#28a745', '#20c997', '#17a2b8', '#007bff', '#6610f2', '#6f42c1',
                            '#e83e8c', '#dc3545', '#fd7e14', '#ffc107', '#6c757d', '#343a40'
                        ]
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: {
                            position: 'bottom'
                        }
                    }
                }
            });

            // Update grade breakdown table
            updateGradeBreakdownTable(gradeData);
        }

        // Update grade breakdown table
        function updateGradeBreakdownTable(gradeData) {
            const tbody = document.getElementById('gradeBreakdownTable');
            const total = Object.values(gradeData).reduce((sum, count) => sum + count, 0);

            tbody.innerHTML = Object.entries(gradeData)
                .filter(([grade, count]) => count > 0)
                .map(([grade, count]) => {
                    const percentage = total > 0 ? ((count / total) * 100).toFixed(1) : '0.0';
                    return `
                    <tr>
                        <td><span class="badge ${getGradeColor(grade)}">${grade}</span></td>
                        <td>${count}</td>
                        <td>${percentage}%</td>
                    </tr>
                `;
                })
                .join('');
        }

        // Download current results
        window.downloadCurrentResults = function () {
            if (!currentFilters.academic_year || !currentFilters.semester) {
                showToast('Please select academic year and semester first', 'warning');
                return;
            }

            const params = new URLSearchParams(currentFilters);
            window.open(`${ROOT}/view_results/downloadCurrent?${params.toString()}`, '_blank');
            showToast('Downloading current semester results...', 'info');
        };

        // Download cumulative results
        window.downloadCumulativeResults = function () {
            window.open(`${ROOT}/view_results/downloadCumulative`, '_blank');
            showToast('Downloading cumulative results...', 'info');
        };

        // Utility functions
        function getGradeColor(grade) {
            switch (grade) {
                case 'A+':
                case 'A':
                    return 'bg-success';
                case 'A-':
                case 'B+':
                    return 'bg-info';
                case 'B':
                case 'B-':
                    return 'bg-primary';
                case 'C+':
                case 'C':
                    return 'bg-warning';
                case 'C-':
                case 'D+':
                case 'D':
                    return 'bg-secondary';
                case 'F':
                    return 'bg-danger';
                default:
                    return 'bg-light';
            }
        }

        function getResultStatus(result) {
            if (!result.exam_score) return 'Pending';
            if (result.grade === 'F') return 'Failed';
            if (result.grade === 'IC') return 'Incomplete';
            return 'Passed';
        }

        function getStatusColor(status) {
            switch (status) {
                case 'Passed': return 'bg-success';
                case 'Failed': return 'bg-danger';
                case 'Incomplete': return 'bg-warning';
                case 'Pending': return 'bg-secondary';
                default: return 'bg-light';
            }
        }

        // Initialize when DOM is ready
        document.addEventListener('DOMContentLoaded', function () {
            fetchStudentResults();
        });

    })();
</script>

<style>
    /* Custom CSS for results page */
    .result-row:hover {
        background-color: #f8f9fa !important;
        cursor: pointer;
    }

    .card-body canvas {
        max-height: 200px;
    }

    #gradeBreakdownTable tbody tr td:first-child {
        width: 20%;
    }

    .toast {
        z-index: 1060;
    }

    /* Responsive adjustments */
    @media (max-width: 768px) {
        .card-header .btn {
            font-size: 0.8rem;
            padding: 0.25rem 0.5rem;
        }

        .display-6 {
            font-size: 2rem;
        }
    }
</style>

<?= render('student/footer') ?>