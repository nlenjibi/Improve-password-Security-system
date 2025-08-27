<?= render('student/header', ['title' => $title]) ?>
<link rel="stylesheet" type="text/css" href="<?= ROOT('/assets/css/stu_reports.css') ?>">
<main class="main-content">
    <div class="container-fluid">
        <div class="container" id="pricing">
            <!-- Page Title -->
            <h2 class="display-6 fw-light text-center mb-2">
                My Academic Reports
            </h2>
            <!-- Description -->
            <p class="text-muted text-center mb-5">
                View comprehensive reports of your academic performance and progress tracking.
            </p>

            <!-- Report Cards -->
            <div class="row justify-content-center" style="width: 75vw;">
                <div class="col-12">
                    <div class="card mb-4 rounded-3 shadow-sm">
                        <div class="card-header py-3 text-white d-flex justify-content-between align-items-center">
                            <h4 class="my-0 fw-normal mb-0 text-primary">Performance Analytics Dashboard</h4>
                            <div>
                                <button class="btn btn-info btn-sm me-2" onclick="generatePerformanceReport()">
                                    <i class="bi bi-file-pdf"></i> Generate PDF Report
                                </button>
                                <button class="btn btn-success btn-sm" onclick="exportPerformanceData()">
                                    <i class="bi bi-file-excel"></i> Export to Excel
                                </button>
                            </div>
                        </div>
                        <div class="card-body">
                            <!-- Filter Section -->
                            <div class="row mb-4">
                                <div class="col-md-4">
                                    <label for="academicYearFilter" class="form-label">Academic Year</label>
                                    <select class="form-select" id="academicYearFilter" onchange="applyFilters()">
                                        <option value="">All Academic Years</option>
                                    </select>
                                </div>
                                <div class="col-md-4">
                                    <label for="semesterFilter" class="form-label">Semester</label>
                                    <select class="form-select" id="semesterFilter" onchange="applyFilters()">
                                        <option value="">All Semesters</option>
                                        <option value="first">First Semester</option>
                                        <option value="second">Second Semester</option>
                                    </select>
                                </div>
                                <div class="col-md-4">
                                    <label for="reportType" class="form-label">Report Type</label>
                                    <select class="form-select" id="reportType" onchange="handleReportTypeChange()">
                                        <option value="overview">Academic Overview</option>
                                        <option value="detailed">Detailed Performance</option>
                                        <option value="trends">Performance Trends</option>
                                        <option value="comparison">Semester Comparison</option>
                                    </select>
                                </div>
                            </div>

                            <!-- Academic Summary Cards -->
                            <div class="row mb-4">
                                <div class="col-md-2">
                                    <div class="card text-center bg-light">
                                        <div class="card-body py-2">
                                            <h6 class="card-title mb-1">Total Courses</h6>
                                            <h4 class="text-primary mb-0" id="totalCourses">0</h4>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-2">
                                    <div class="card text-center bg-light">
                                        <div class="card-body py-2">
                                            <h6 class="card-title mb-1">Total Credits</h6>
                                            <h4 class="text-info mb-0" id="totalCredits">0</h4>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-2">
                                    <div class="card text-center bg-light">
                                        <div class="card-body py-2">
                                            <h6 class="card-title mb-1">Current CGPA</h6>
                                            <h4 class="text-success mb-0" id="currentCGPA">0.0</h4>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-2">
                                    <div class="card text-center bg-light">
                                        <div class="card-body py-2">
                                            <h6 class="card-title mb-1">Classification</h6>
                                            <h6 class="text-warning mb-0" id="classification">N/A</h6>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-2">
                                    <div class="card text-center bg-light">
                                        <div class="card-body py-2">
                                            <h6 class="card-title mb-1">Courses Passed</h6>
                                            <h4 class="text-success mb-0" id="coursesPassed">0</h4>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-2">
                                    <div class="card text-center bg-light">
                                        <div class="card-body py-2">
                                            <h6 class="card-title mb-1">Distinctions</h6>
                                            <h4 class="text-warning mb-0" id="distinctions">0</h4>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Charts Section -->
                            <div class="row mb-4">
                                <div class="col-md-6">
                                    <div class="card">
                                        <div class="card-header">
                                            <h6 class="mb-0">Grade Distribution</h6>
                                        </div>
                                        <div class="card-body">
                                            <canvas id="gradeDistributionChart" height="300"></canvas>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="card">
                                        <div class="card-header">
                                            <h6 class="mb-0">GPA Progression</h6>
                                        </div>
                                        <div class="card-body">
                                            <canvas id="gpaProgressionChart" height="300"></canvas>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Performance Table -->
                            <div class="card">
                                <div class="card-header">
                                    <h6 class="mb-0">Academic Performance Details</h6>
                                </div>
                                <div class="card-body">
                                    <div class="table-responsive">
                                        <table id="performanceTable"
                                            class="table table-striped table-bordered responsive" style="width:100%">
                                            <thead>
                                                <tr>
                                                    <th>Course Code</th>
                                                    <th>Course Title</th>
                                                    <th>Credit Hours</th>
                                                    <th>CA Score</th>
                                                    <th>Exam Score</th>
                                                    <th>Total Score</th>
                                                    <th>Grade</th>
                                                    <th>GPA</th>
                                                    <th>Semester</th>
                                                    <th>Academic Year</th>
                                                    <th>Status</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <!-- Dynamic content -->
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>

                            <!-- No Data Message -->
                            <div id="noDataMessage" class="text-center py-5" style="display: none;">
                                <i class="bi bi-clipboard-data fs-1 text-muted d-block mb-3"></i>
                                <h5 class="text-muted">No Academic Data Available</h5>
                                <p class="text-muted">
                                    No academic performance data is available for the selected filters.<br>
                                    Please check back after your results have been released.
                                </p>
                            </div>
                        </div>

                        <!-- Semester Performance Modal -->
                        <div class="modal fade" id="semesterDetailsModal" tabindex="-1"
                            aria-labelledby="semesterDetailsModalLabel" aria-hidden="true">
                            <div class="modal-dialog modal-xl">
                                <div class="modal-content">
                                    <div class="modal-header">
                                        <h5 class="modal-title" id="semesterDetailsModalLabel">Semester Performance
                                            Analysis</h5>
                                        <button type="button" class="btn-close" data-bs-dismiss="modal"
                                            aria-label="Close"></button>
                                    </div>
                                    <div class="modal-body" id="semesterDetailsBody">
                                        <!-- Dynamic content -->
                                    </div>
                                    <div class="modal-footer">
                                        <button type="button" class="btn btn-secondary"
                                            data-bs-dismiss="modal">Close</button>
                                        <button type="button" class="btn btn-primary"
                                            onclick="downloadSemesterReport()">
                                            <i class="bi bi-file-pdf"></i> Download Semester Report
                                        </button>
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

<!-- Include Chart.js for data visualization -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>
    (function () {
        const ROOT = '<?= ROOT ?>';
        let allPerformanceData = [];
        let filteredData = [];
        let currentFilters = { academic_year: '', semester: '', report_type: 'overview' };
        let gradeChart = null;
        let gpaChart = null;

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

        // Fetch student performance data
        function fetchStudentPerformanceData() {
            const url = `${ROOT}/stu_reports/getPerformanceData`;

            createXHRGET(url, function (error, data) {
                if (error) {
                    console.error('Error fetching performance data:', error);
                    showToast('Error loading performance data: ' + error.message, 'danger');
                    showNoData();
                    return;
                }

                if (data && data.success && Array.isArray(data.data)) {
                    allPerformanceData = data.data;
                    filteredData = [...allPerformanceData];

                    populateFilters();
                    updateSummaryCards();
                    updateCharts();
                    populateTable();
                    fetchAcademicSummary();
                } else {
                    showToast(data?.message || 'Failed to load performance data', 'danger');
                    showNoData();
                }
            });
        }

        // Fetch academic summary (CGPA, classification, etc.)
        function fetchAcademicSummary() {
            const url = `${ROOT}/stu_reports/getAcademicSummary`;

            createXHRGET(url, function (error, data) {
                if (!error && data && data.success) {
                    document.getElementById('currentCGPA').textContent = data.cgpa || '0.0';
                    document.getElementById('classification').textContent = data.classification || 'N/A';
                }
            });
        }

        // Populate filter dropdowns
        function populateFilters() {
            const academicYears = [...new Set(allPerformanceData.map(d => d.academic_year))].sort().reverse();
            const academicYearSelect = document.getElementById('academicYearFilter');

            academicYearSelect.innerHTML = '<option value="">All Academic Years</option>';
            academicYears.forEach(year => {
                academicYearSelect.innerHTML += `<option value="${year}">${year}</option>`;
            });
        }

        // Handle report type change
        window.handleReportTypeChange = function () {
            currentFilters.report_type = document.getElementById('reportType').value;
            applyFilters();
        };

        // Apply filters
        window.applyFilters = function () {
            const academicYear = document.getElementById('academicYearFilter').value;
            const semester = document.getElementById('semesterFilter').value;
            const reportType = document.getElementById('reportType').value;

            currentFilters = { academic_year: academicYear, semester: semester, report_type: reportType };

            filteredData = allPerformanceData.filter(d => {
                return (!academicYear || d.academic_year === academicYear) &&
                    (!semester || d.semester === semester);
            });

            if (filteredData.length === 0) {
                showNoData();
            } else {
                hideNoData();
                updateSummaryCards();
                updateCharts();
                populateTable();
            }
        };

        // Show no data message
        function showNoData() {
            document.getElementById('performanceTable').style.display = 'none';
            document.getElementById('noDataMessage').style.display = 'block';

            // Reset summary cards for filtered view
            if (currentFilters.academic_year || currentFilters.semester) {
                resetSummaryCards();
            }
        }

        // Hide no data message
        function hideNoData() {
            document.getElementById('performanceTable').style.display = 'table';
            document.getElementById('noDataMessage').style.display = 'none';
        }

        // Reset summary cards
        function resetSummaryCards() {
            document.getElementById('totalCourses').textContent = '0';
            document.getElementById('totalCredits').textContent = '0';
            document.getElementById('coursesPassed').textContent = '0';
            document.getElementById('distinctions').textContent = '0';
        }

        // Update summary cards
        function updateSummaryCards() {
            const totalCourses = filteredData.length;
            const totalCredits = filteredData.reduce((sum, d) => sum + parseInt(d.credit_hours || 0), 0);
            const coursesPassed = filteredData.filter(d => d.grade !== 'F').length;
            const distinctions = filteredData.filter(d => ['A+', 'A', 'A-'].includes(d.grade)).length;

            document.getElementById('totalCourses').textContent = totalCourses;
            document.getElementById('totalCredits').textContent = totalCredits;
            document.getElementById('coursesPassed').textContent = coursesPassed;
            document.getElementById('distinctions').textContent = distinctions;
        }

        // Update charts
        function updateCharts() {
            updateGradeDistributionChart();
            updateGPAProgressionChart();
        }

        // Grade distribution chart
        function updateGradeDistributionChart() {
            const gradeData = {};
            const grades = ['A', 'B+', 'B', 'C+', 'C',  'D+', 'D', 'F'];

            grades.forEach(grade => gradeData[grade] = 0);
            filteredData.forEach(d => {
                if (gradeData.hasOwnProperty(d.grade)) {
                    gradeData[d.grade]++;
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
        }

        // GPA progression chart
        function updateGPAProgressionChart() {
            // Group data by semester for GPA progression
            const semesterData = {};

            filteredData.forEach(d => {
                const key = `${d.academic_year}-${d.semester}`;
                if (!semesterData[key]) {
                    semesterData[key] = { total: 0, count: 0, credits: 0 };
                }
                semesterData[key].total += parseFloat(d.gpa) * parseInt(d.credit_hours);
                semesterData[key].credits += parseInt(d.credit_hours);
                semesterData[key].count++;
            });

            const labels = Object.keys(semesterData).sort();
            const gpas = labels.map(label => {
                const data = semesterData[label];
                return data.credits > 0 ? (data.total / data.credits).toFixed(2) : 0;
            });

            const ctx = document.getElementById('gpaProgressionChart').getContext('2d');

            if (gpaChart) {
                gpaChart.destroy();
            }

            gpaChart = new Chart(ctx, {
                type: 'line',
                data: {
                    labels: labels.map(label => label.replace('-', ' ')),
                    datasets: [{
                        label: 'Semester GPA',
                        data: gpas,
                        borderColor: '#007bff',
                        backgroundColor: 'rgba(0, 123, 255, 0.1)',
                        tension: 0.4,
                        pointBackgroundColor: '#007bff',
                        pointBorderColor: '#ffffff',
                        pointBorderWidth: 2
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    scales: {
                        y: {
                            beginAtZero: true,
                            max: 4.0,
                            title: {
                                display: true,
                                text: 'GPA'
                            }
                        },
                        x: {
                            title: {
                                display: true,
                                text: 'Academic Period'
                            }
                        }
                    },
                    plugins: {
                        legend: {
                            display: true,
                            position: 'top'
                        }
                    }
                }
            });
        }

        // Populate performance table
        function populateTable() {
            const tbody = document.querySelector('#performanceTable tbody');
            const $table = $('#performanceTable');

            if ($.fn.DataTable.isDataTable('#performanceTable')) {
                $table.DataTable().destroy();
            }

            tbody.innerHTML = filteredData.map(item => {
                const gradeColor = getGradeColor(item.grade);
                const status = getResultStatus(item);
                const statusColor = getStatusColor(status);

                return `
                <tr class="performance-row" style="cursor: pointer;" data-course-id="${item.course_id}" data-semester="${item.academic_year}-${item.semester}">
                    <td><strong>${item.course_code}</strong></td>
                    <td>${item.course_title}</td>
                    <td class="text-center">${item.credit_hours}</td>
                    <td class="text-center"><span class="badge bg-secondary">${item.CA_score || 0}</span></td>
                    <td class="text-center"><span class="badge bg-primary">${item.exam_score || 'Pending'}</span></td>
                    <td class="text-center"><strong class="text-success">${item.total_score || '-'}</strong></td>
                    <td class="text-center"><span class="badge ${gradeColor}">${item.grade || 'Pending'}</span></td>
                    <td class="text-center"><span class="badge bg-info">${item.gpa || '0.0'}</span></td>
                    <td class="text-center"><span class="badge bg-warning">${item.semester || ''}</span></td>
                    <td class="text-center">${item.academic_year || ''}</td>
                    <td class="text-center"><span class="badge ${statusColor}">${status}</span></td>
                </tr>
            `;
            }).join('');

            // Initialize DataTable
            $table.DataTable({
                pageLength: 25,
                responsive: true,
                order: [[8, 'desc'], [9, 'desc'], [0, 'asc']], // Sort by semester, year, course code
                columnDefs: [
                    { targets: [2, 3, 4, 5, 6, 7, 8, 9, 10], className: 'text-center' }
                ]
            });

            // Add click handlers for rows
            handleRowClicks();
        }

        // Handle row clicks
        function handleRowClicks() {
            document.querySelectorAll('.performance-row').forEach(row => {
                row.addEventListener('click', function () {
                    const courseId = this.getAttribute('data-course-id');
                    showCourseDetails(courseId);
                });
            });
        }

        // Show course details modal
        function showCourseDetails(courseId) {
            const course = filteredData.find(d => d.course_id == courseId);

            if (!course) return;

            const modalTitle = document.getElementById('courseDetailsModalLabel');
            const modalBody = document.getElementById('courseDetailsBody');

            modalTitle.textContent = `${course.course_code} - ${course.course_title}`;

            modalBody.innerHTML = `
            <div class="row">
                <div class="col-md-6">
                    <h6>Course Information</h6>
                    <table class="table table-sm">
                        <tr><td><strong>Course Code:</strong></td><td>${course.course_code}</td></tr>
                        <tr><td><strong>Course Title:</strong></td><td>${course.course_title}</td></tr>
                        <tr><td><strong>Credit Hours:</strong></td><td>${course.credit_hours}</td></tr>
                        <tr><td><strong>Semester:</strong></td><td>${course.semester} ${course.academic_year}</td></tr>
                        <tr><td><strong>Lecturer:</strong></td><td>${course.lecturer_name || 'Not Available'}</td></tr>
                    </table>
                </div>
                <div class="col-md-6">
                    <h6>Assessment Breakdown</h6>
                    <table class="table table-sm">
                        <tr><td><strong>Quiz:</strong></td><td>${course.quiz || 'N/A'}</td></tr>
                        <tr><td><strong>Assignment:</strong></td><td>${course.assignment || 'N/A'}</td></tr>
                        <tr><td><strong>Mid-Semester:</strong></td><td>${course.midsem || 'N/A'}</td></tr>
                        <tr><td><strong>Attendance:</strong></td><td>${course.attendance || 'N/A'}</td></tr>
                        <tr><td><strong>CA Score:</strong></td><td><span class="badge bg-secondary">${course.CA_score || 0}</span> / 40</td></tr>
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
                                <h4 class="text-primary">${course.exam_score || 'Pending'}</h4>
                                <small>/60</small>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="card text-center">
                            <div class="card-body">
                                <h6>Total Score</h6>
                                <h4 class="text-success">${course.total_score || 'Pending'}</h4>
                                <small>/100</small>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="card text-center">
                            <div class="card-body">
                                <h6>Grade</h6>
                                <h4 class="text-warning">${course.grade || 'Pending'}</h4>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="card text-center">
                            <div class="card-body">
                                <h6>GPA</h6>
                                <h4 class="text-info">${course.gpa || '0.0'}</h4>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        `;

            new bootstrap.Modal(document.getElementById('courseDetailsModal')).show();
        }

        // Export functions
        window.generatePerformanceReport = function () {
            const params = new URLSearchParams(currentFilters);
            window.open(`${ROOT}/stu_reports/generateReport?${params.toString()}`, '_blank');
            showToast('Generating performance report...', 'info');
        };

        window.exportPerformanceData = function () {
            const params = new URLSearchParams(currentFilters);
            window.open(`${ROOT}/stu_reports/exportData?${params.toString()}`, '_blank');
            showToast('Exporting performance data...', 'info');
        };

        window.downloadSemesterReport = function () {
            // Implementation for semester-specific report
            showToast('Generating semester report...', 'info');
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
            fetchStudentPerformanceData();
        });

    })();
</script>


<?= render('student/footer') ?>