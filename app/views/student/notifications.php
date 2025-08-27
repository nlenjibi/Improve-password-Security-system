<?= render('student/header', ['title' => $title]) ?>
<link rel="stylesheet" type="text/css" href="<?= ROOT('/assets/css/notifications.css') ?>">
<main class="main-content">
    <div class="container-fluid">
        <div class="container" id="pricing">
            <!-- Page Title -->
            <h2 class="display-6 fw-light text-center mb-2">
                <i class="bi bi-bell me-2"></i>Notifications
            </h2>
            <!-- Description -->
            <p class="text-muted text-center mb-5">
                Stay updated with your academic progress, result releases, and important announcements.
            </p>

            <!-- Notification Controls -->
            <div class="row justify-content-center" style="width: 75vw;">
                <div class="col-12">
                    <div class="card mb-4 rounded-3 shadow-sm">
                        <div class="card-header py-3 text-white d-flex justify-content-between align-items-center">
                            <h4 class="my-0 fw-normal mb-0 text-primary">
                                <i class="bi bi-inbox me-2"></i>My Notifications
                            </h4>
                            <div class="d-flex flex-wrap gap-2">
                                <button class="btn btn-outline-secondary btn-sm" onclick="markAllAsRead()"
                                    id="markAllBtn">
                                    <i class="bi bi-check2-all"></i> Mark All as Read
                                </button>
                                <button class="btn btn-outline-danger btn-sm" onclick="clearAllNotifications()">
                                    <i class="bi bi-trash"></i> Clear All
                                </button>
                                <div class="btn-group" role="group">
                                    <button type="button" class="btn btn-outline-primary btn-sm dropdown-toggle"
                                        data-bs-toggle="dropdown" id="filterDropdownBtn">
                                        <i class="bi bi-funnel"></i> <span id="currentFilterText">All
                                            Notifications</span>
                                    </button>
                                    <ul class="dropdown-menu" id="filterDropdown">
                                        <li><a class="dropdown-item filter-option active" href="#" data-filter="all">
                                                <i class="bi bi-list"></i> All Notifications
                                            </a></li>
                                        <li><a class="dropdown-item filter-option" href="#" data-filter="unread">
                                                <i class="bi bi-circle"></i> Unread Only
                                            </a></li>
                                        <li><a class="dropdown-item filter-option" href="#" data-filter="read">
                                                <i class="bi bi-check-circle"></i> Read Only
                                            </a></li>
                                        <li>
                                            <hr class="dropdown-divider">
                                        </li>
                                        <li><a class="dropdown-item filter-option" href="#"
                                                data-filter="result_release">
                                                <i class="bi bi-file-earmark-text"></i> Result Releases
                                            </a></li>
                                        <li><a class="dropdown-item filter-option" href="#" data-filter="announcement">
                                                <i class="bi bi-megaphone"></i> Announcements
                                            </a></li>
                                        <li><a class="dropdown-item filter-option" href="#" data-filter="reminder">
                                                <i class="bi bi-clock"></i> Reminders
                                            </a></li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                        <div class="card-body p-0">
                            <!-- Notification Stats -->
                            <div class="d-flex justify-content-around p-3 bg-light border-bottom">
                                <div class="text-center">
                                    <h5 class="mb-1 text-primary" id="totalNotifications">0</h5>
                                    <small class="text-muted">Total</small>
                                </div>
                                <div class="text-center">
                                    <h5 class="mb-1 text-danger" id="unreadNotifications">0</h5>
                                    <small class="text-muted">Unread</small>
                                </div>
                                <div class="text-center">
                                    <h5 class="mb-1 text-success" id="readNotifications">0</h5>
                                    <small class="text-muted">Read</small>
                                </div>
                                <div class="text-center">
                                    <h5 class="mb-1 text-info" id="resultNotifications">0</h5>
                                    <small class="text-muted">Result Releases</small>
                                </div>
                            </div>

                            <!-- Notifications List -->
                            <div id="notificationsList" class="notifications-container">
                                <!-- Loading spinner -->
                                <div id="loadingSpinner" class="text-center p-5">
                                    <div class="spinner-border text-primary" role="status">
                                        <span class="visually-hidden">Loading...</span>
                                    </div>
                                    <p class="mt-2 text-muted">Loading notifications...</p>
                                </div>
                            </div>

                            <!-- No Notifications Message -->
                            <div id="noNotificationsMessage" class="text-center p-5" style="display: none;">
                                <i class="bi bi-bell-slash fs-1 text-muted d-block mb-3"></i>
                                <h5 class="text-muted">No Notifications Found</h5>
                                <p class="text-muted" id="noNotificationsText">
                                    You don't have any notifications at the moment.<br>
                                    New notifications will appear here when available.
                                </p>
                            </div>

                            <!-- Pagination -->
                            <div id="paginationContainer" class="d-flex justify-content-center p-3 border-top"
                                style="display: none;">
                                <nav>
                                    <ul class="pagination mb-0" id="paginationList">
                                        <!-- Dynamic pagination -->
                                    </ul>
                                </nav>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Notification Detail Modal -->
    <div class="modal fade" id="notificationModal" tabindex="-1" aria-labelledby="notificationModalLabel"
        aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="notificationModalLabel">Notification Details</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body" id="notificationModalBody">
                    <!-- Dynamic content -->
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                    <button type="button" class="btn btn-primary" onclick="markAsRead()" id="markReadBtn"
                        style="display: none;">
                        <i class="bi bi-check2"></i> Mark as Read
                    </button>
                    <button type="button" class="btn btn-info" onclick="visitActionUrl()" id="actionBtn"
                        style="display: none;">
                        <i class="bi bi-arrow-right-circle"></i> View Details
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- Bulk Action Confirmation Modal -->
    <div class="modal fade" id="confirmModal" tabindex="-1" aria-labelledby="confirmModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="confirmModalLabel">Confirm Action</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body" id="confirmModalBody">
                    <!-- Dynamic content -->
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="button" class="btn btn-danger" onclick="executeConfirmedAction()"
                        id="confirmActionBtn">
                        Confirm
                    </button>
                </div>
            </div>
        </div>
    </div>
</main>

<script>
    (function () {
        const ROOT = '<?= ROOT ?>';
        let allNotifications = [];
        let filteredNotifications = [];
        let currentFilter = 'all';
        let currentPage = 1;
        let itemsPerPage = 10;
        let selectedNotificationId = null;
        let actionUrl = null;
        let pendingAction = null;

        // Filter text mapping
        const filterTextMap = {
            'all': 'All Notifications',
            'unread': 'Unread Only',
            'read': 'Read Only',
            'result_release': 'Result Releases',
            'announcement': 'Announcements',
            'reminder': 'Reminders',
            'warning': 'Warnings',
            'info': 'Information'
        };

        // Initialize notification system
        function initNotificationSystem() {
            // Setup filter event listeners
            setupFilterListeners();

            // Fetch initial notifications
            fetchNotifications();

            // Setup auto-refresh
            setInterval(fetchNotifications, 120000); // Every 2 minutes
        }

        // Setup filter event listeners
        function setupFilterListeners() {
            const filterOptions = document.querySelectorAll('.filter-option');

            filterOptions.forEach(option => {
                option.addEventListener('click', function (e) {
                    e.preventDefault();
                    e.stopPropagation();

                    const filter = this.getAttribute('data-filter');
                    if (filter) {
                        applyFilter(filter);
                        updateFilterUI(filter, this);
                    }
                });
            });
        }

        // Update filter UI
        function updateFilterUI(filter, clickedElement) {
            // Update active state
            document.querySelectorAll('.filter-option').forEach(option => {
                option.classList.remove('active');
            });
            clickedElement.classList.add('active');

            // Update dropdown button text
            const filterText = filterTextMap[filter] || 'All Notifications';
            document.getElementById('currentFilterText').textContent = filterText;

            // Close dropdown
            const dropdown = bootstrap.Dropdown.getInstance(document.getElementById('filterDropdownBtn'));
            if (dropdown) {
                dropdown.hide();
            }
        }

        // Apply filter to notifications
        function applyFilter(filter) {
            currentFilter = filter;
            currentPage = 1; // Reset to first page

            console.log('Applying filter:', filter); // Debug log

            // Filter notifications based on selected filter
            switch (filter) {
                case 'unread':
                    filteredNotifications = allNotifications.filter(n => !n.is_read);
                    break;
                case 'read':
                    filteredNotifications = allNotifications.filter(n => n.is_read);
                    break;
                case 'result_release':
                    filteredNotifications = allNotifications.filter(n => n.type === 'result_release');
                    break;
                case 'announcement':
                    filteredNotifications = allNotifications.filter(n => n.type === 'announcement');
                    break;
                case 'reminder':
                    filteredNotifications = allNotifications.filter(n => n.type === 'reminder');
                    break;
                case 'warning':
                    filteredNotifications = allNotifications.filter(n => n.type === 'warning');
                    break;
                case 'info':
                    filteredNotifications = allNotifications.filter(n => n.type === 'info');
                    break;
                case 'all':
                default:
                    filteredNotifications = [...allNotifications];
                    break;
            }

            console.log('Filtered notifications count:', filteredNotifications.length); // Debug log

            // Update display
            if (filteredNotifications.length === 0) {
                showNoNotifications(filter);
            } else {
                hideNoNotifications();
                renderNotifications();
                renderPagination();
            }
        }

        // Show toast notification
        function showToast(message, type = 'success') {
            let toastContainer = document.getElementById('toast-container');
            if (!toastContainer) {
                toastContainer = document.createElement('div');
                toastContainer.id = 'toast-container';
                toastContainer.style.cssText = 'position: fixed; top: 20px; right: 20px; z-index: 1080;';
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

            // Auto-remove after 4 seconds
            setTimeout(() => {
                toast.classList.remove('show');
                toast.addEventListener('transitionend', () => {
                    if (toast.parentElement) {
                        toast.remove();
                    }
                });
            }, 4000);
        }

        // Create XHR request with error handling
        function createXHR(method, url, callback, data = null) {
            const xhr = new XMLHttpRequest();
            xhr.open(method, url, true);
            xhr.setRequestHeader('X-Requested-With', 'XMLHttpRequest');
            xhr.setRequestHeader('X-CSRF-TOKEN', '<?= $_SESSION['USER']['csrf_token'] ?? '' ?>');

            if (method === 'POST' && data) {
                xhr.setRequestHeader('Content-Type', 'application/json');
            }

            xhr.onreadystatechange = function () {
                if (xhr.readyState === 4) {
                    if (xhr.status === 200) {
                        try {
                            const response = JSON.parse(xhr.responseText);
                            callback(null, response);
                        } catch (e) {
                            console.error('JSON parse error:', e);
                            callback(new Error('Invalid JSON response'), null);
                        }
                    } else {
                        console.error('HTTP error:', xhr.status, xhr.statusText);
                        callback(new Error(`HTTP ${xhr.status}: ${xhr.statusText}`), null);
                    }
                }
            };

            xhr.onerror = function () {
                console.error('Network error occurred');
                callback(new Error('Network error occurred'), null);
            };

            xhr.send(data ? JSON.stringify(data) : null);
        }

        // Fetch notifications from server
        function fetchNotifications() {
            const url = `${ROOT}/stu_notifications/getStudentNotifications`;

            createXHR('GET', url, function (error, data) {
                document.getElementById('loadingSpinner').style.display = 'none';

                if (error) {
                    console.error('Error fetching notifications:', error);
                    showToast('Error loading notifications: ' + error.message, 'danger');
                    showNoNotifications('all');
                    return;
                }

                if (data && data.success && Array.isArray(data.data)) {
                    console.log('Fetched notifications:', data.data.length); // Debug log
                    allNotifications = data.data;
                    updateStats();
                    applyFilter(currentFilter); // Apply current filter
                } else {
                    console.error('Invalid response:', data);
                    showToast(data?.message || 'Failed to load notifications', 'danger');
                    showNoNotifications('all');
                }
            });
        }

        // Update notification statistics
        function updateStats() {
            const total = allNotifications.length;
            const unread = allNotifications.filter(n => !n.is_read).length;
            const read = total - unread;
            const results = allNotifications.filter(n => n.type === 'result_release').length;

            document.getElementById('totalNotifications').textContent = total;
            document.getElementById('unreadNotifications').textContent = unread;
            document.getElementById('readNotifications').textContent = read;
            document.getElementById('resultNotifications').textContent = results;

            // Update mark all button state
            const markAllBtn = document.getElementById('markAllBtn');
            if (markAllBtn) {
                markAllBtn.disabled = unread === 0;
            }
        }

        // Render notifications list
        function renderNotifications() {
            const container = document.getElementById('notificationsList');
            const startIndex = (currentPage - 1) * itemsPerPage;
            const endIndex = startIndex + itemsPerPage;
            const pageNotifications = filteredNotifications.slice(startIndex, endIndex);

            if (pageNotifications.length === 0) {
                showNoNotifications(currentFilter);
                return;
            }

            container.innerHTML = pageNotifications.map(notification => {
                const isUnread = !notification.is_read;
                const iconClass = getNotificationIcon(notification.type);
                const badgeClass = getNotificationBadge(notification.type);
                const timeAgo = formatTimeAgo(notification.created_at);

                return `
                <div class="notification-item ${isUnread ? 'unread' : 'read'}" 
                     onclick="showNotificationDetails(${notification.id})"
                     data-notification-id="${notification.id}">
                    <div class="d-flex align-items-start p-3 border-bottom position-relative">
                        ${isUnread ? '<div class="unread-indicator"></div>' : ''}
                        <div class="notification-icon me-3">
                            <i class="${iconClass} fs-4 ${isUnread ? 'text-primary' : 'text-muted'}"></i>
                        </div>
                        <div class="flex-grow-1">
                            <div class="d-flex justify-content-between align-items-start mb-1">
                                <h6 class="mb-1 ${isUnread ? 'fw-bold' : ''}">${escapeHtml(notification.title)}</h6>
                                <div class="d-flex align-items-center">
                                    <span class="badge ${badgeClass} me-2">${formatNotificationType(notification.type)}</span>
                                    <small class="text-muted">${timeAgo}</small>
                                </div>
                            </div>
                            <p class="mb-1 text-muted">${escapeHtml(truncateText(notification.message, 120))}</p>
                            ${notification.action_url ? `
                                <div class="mt-2">
                                    <button class="btn btn-sm btn-outline-primary" onclick="handleNotificationAction(event, '${escapeHtml(notification.action_url)}')">
                                        <i class="bi bi-arrow-right-circle"></i> View Details
                                    </button>
                                </div>
                            ` : ''}
                        </div>
                        <div class="notification-actions ms-2">
                            <div class="dropdown">
                                <button class="btn btn-sm btn-outline-secondary dropdown-toggle" type="button" 
                                        data-bs-toggle="dropdown" onclick="event.stopPropagation()">
                                    <i class="bi bi-three-dots"></i>
                                </button>
                                <ul class="dropdown-menu">
                                    ${isUnread ? `
                                        <li><a class="dropdown-item" href="#" onclick="markSingleAsRead(event, ${notification.id})">
                                            <i class="bi bi-check2"></i> Mark as Read
                                        </a></li>
                                    ` : `
                                        <li><a class="dropdown-item" href="#" onclick="markSingleAsUnread(event, ${notification.id})">
                                            <i class="bi bi-circle"></i> Mark as Unread
                                        </a></li>
                                    `}
                                    <li><hr class="dropdown-divider"></li>
                                    <li><a class="dropdown-item text-danger" href="#" onclick="deleteNotification(event, ${notification.id})">
                                        <i class="bi bi-trash"></i> Delete
                                    </a></li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>
            `;
            }).join('');
        }

        // Show no notifications message with filter-specific text
        function showNoNotifications(filter) {
            const container = document.getElementById('notificationsList');
            const noNotificationsEl = document.getElementById('noNotificationsMessage');
            const noNotificationsText = document.getElementById('noNotificationsText');

            container.innerHTML = '';

            let message = '';
            switch (filter) {
                case 'unread':
                    message = 'You have no unread notifications.<br>All your notifications have been read.';
                    break;
                case 'read':
                    message = 'You have no read notifications.<br>Mark notifications as read to see them here.';
                    break;
                case 'result_release':
                    message = 'No result release notifications found.<br>New academic results will appear here when available.';
                    break;
                case 'announcement':
                    message = 'No announcement notifications found.<br>Important announcements will appear here.';
                    break;
                case 'reminder':
                    message = 'No reminder notifications found.<br>Important reminders will appear here.';
                    break;
                default:
                    message = 'You don\'t have any notifications at the moment.<br>New notifications will appear here when available.';
                    break;
            }

            noNotificationsText.innerHTML = message;
            noNotificationsEl.style.display = 'block';
            document.getElementById('paginationContainer').style.display = 'none';
        }

        function hideNoNotifications() {
            document.getElementById('noNotificationsMessage').style.display = 'none';
        }

        // Render pagination
        function renderPagination() {
            const totalPages = Math.ceil(filteredNotifications.length / itemsPerPage);
            const paginationContainer = document.getElementById('paginationContainer');
            const paginationList = document.getElementById('paginationList');

            if (totalPages <= 1) {
                paginationContainer.style.display = 'none';
                return;
            }

            paginationContainer.style.display = 'flex';

            let paginationHTML = '';

            // Previous button
            paginationHTML += `
            <li class="page-item ${currentPage === 1 ? 'disabled' : ''}">
                <a class="page-link" href="#" onclick="changePage(${currentPage - 1}); return false;">
                    <i class="bi bi-chevron-left"></i>
                </a>
            </li>
        `;

            // Page numbers with smart ellipsis
            for (let i = 1; i <= totalPages; i++) {
                if (i === 1 || i === totalPages || (i >= currentPage - 2 && i <= currentPage + 2)) {
                    paginationHTML += `
                    <li class="page-item ${i === currentPage ? 'active' : ''}">
                        <a class="page-link" href="#" onclick="changePage(${i}); return false;">${i}</a>
                    </li>
                `;
                } else if (i === currentPage - 3 || i === currentPage + 3) {
                    paginationHTML += `<li class="page-item disabled"><span class="page-link">...</span></li>`;
                }
            }

            // Next button
            paginationHTML += `
            <li class="page-item ${currentPage === totalPages ? 'disabled' : ''}">
                <a class="page-link" href="#" onclick="changePage(${currentPage + 1}); return false;">
                    <i class="bi bi-chevron-right"></i>
                </a>
            </li>
        `;

            paginationList.innerHTML = paginationHTML;
        }

        // Change page function
        window.changePage = function (page) {
            const totalPages = Math.ceil(filteredNotifications.length / itemsPerPage);
            if (page < 1 || page > totalPages) return;

            currentPage = page;
            renderNotifications();
            renderPagination();

            // Scroll to top of notifications
            document.getElementById('notificationsList').scrollIntoView({ behavior: 'smooth' });
        };

        // Show notification details modal
        window.showNotificationDetails = function (notificationId) {
            const notification = allNotifications.find(n => n.id == notificationId);
            if (!notification) {
                console.error('Notification not found:', notificationId);
                return;
            }

            selectedNotificationId = notificationId;
            actionUrl = notification.action_url;

            const modalTitle = document.getElementById('notificationModalLabel');
            const modalBody = document.getElementById('notificationModalBody');
            const markReadBtn = document.getElementById('markReadBtn');
            const actionBtn = document.getElementById('actionBtn');

            modalTitle.innerHTML = `
            <i class="${getNotificationIcon(notification.type)} me-2"></i>
            ${escapeHtml(notification.title)}
        `;

            modalBody.innerHTML = `
            <div class="notification-details">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <span class="badge ${getNotificationBadge(notification.type)} fs-6">
                        ${formatNotificationType(notification.type)}
                    </span>
                    <small class="text-muted">${formatDateTime(notification.created_at)}</small>
                </div>
                
                <div class="notification-content">
                    <div class="bg-light p-3 rounded mb-3">
                        <p class="mb-0">${escapeHtml(notification.message)}</p>
                    </div>
                    
                    ${notification.type === 'result_release' ? `
                        <div class="alert alert-info">
                            <i class="bi bi-info-circle me-2"></i>
                            <strong>Action Required:</strong> New academic results are available for your review.
                        </div>
                    ` : ''}
                </div>
            </div>
        `;

            // Show/hide action buttons
            if (!notification.is_read) {
                markReadBtn.style.display = 'inline-block';
            } else {
                markReadBtn.style.display = 'none';
            }

            if (notification.action_url) {
                actionBtn.style.display = 'inline-block';
            } else {
                actionBtn.style.display = 'none';
            }

            new bootstrap.Modal(document.getElementById('notificationModal')).show();

            // Auto-mark as read after viewing for 3 seconds
            if (!notification.is_read) {
                setTimeout(() => {
                    markNotificationAsRead(notificationId, false);
                }, 3000);
            }
        };

        // Mark notification as read
        function markNotificationAsRead(notificationId, showToastMsg = true) {
            const url = `${ROOT}/stu_notifications/markAsRead`;
            const data = { notification_id: notificationId };

            createXHR('POST', url, function (error, response) {
                if (error) {
                    console.error('Error marking notification as read:', error);
                    if (showToastMsg) showToast('Error updating notification', 'danger');
                    return;
                }

                if (response && response.success) {
                    // Update local data
                    const notification = allNotifications.find(n => n.id == notificationId);
                    if (notification) {
                        notification.is_read = true;
                    }

                    updateStats();
                    applyFilter(currentFilter); // Re-apply current filter

                    if (showToastMsg) showToast('Notification marked as read', 'success');
                } else {
                    if (showToastMsg) showToast(response?.message || 'Failed to update notification', 'danger');
                }
            }, data);
        }

        // Mark notification as unread
        function markNotificationAsUnread(notificationId) {
            const url = `${ROOT}/stu_notifications/markAsUnread`;
            const data = { notification_id: notificationId };

            createXHR('POST', url, function (error, response) {
                if (error) {
                    console.error('Error marking notification as unread:', error);
                    showToast('Error updating notification', 'danger');
                    return;
                }

                if (response && response.success) {
                    // Update local data
                    const notification = allNotifications.find(n => n.id == notificationId);
                    if (notification) {
                        notification.is_read = false;
                    }

                    updateStats();
                    applyFilter(currentFilter); // Re-apply current filter
                    showToast('Notification marked as unread', 'success');
                } else {
                    showToast(response?.message || 'Failed to update notification', 'danger');
                }
            }, data);
        }

        // Global functions for onclick handlers
        window.markSingleAsRead = function (event, notificationId) {
            event.stopPropagation();
            markNotificationAsRead(notificationId);
        };

        window.markSingleAsUnread = function (event, notificationId) {
            event.stopPropagation();
            markNotificationAsUnread(notificationId);
        };

        window.markAllAsRead = function () {
            showConfirmModal(
                'Mark All as Read',
                'Are you sure you want to mark all notifications as read?',
                'markAllAsRead'
            );
        };

        window.markAsRead = function () {
            if (selectedNotificationId) {
                markNotificationAsRead(selectedNotificationId);
                bootstrap.Modal.getInstance(document.getElementById('notificationModal')).hide();
            }
        };

        window.visitActionUrl = function () {
            if (actionUrl) {
                window.open(actionUrl, '_blank');
                bootstrap.Modal.getInstance(document.getElementById('notificationModal')).hide();
            }
        };

        window.handleNotificationAction = function (event, url) {
            event.stopPropagation();
            window.open(url, '_blank');
        };

        window.deleteNotification = function (event, notificationId) {
            event.stopPropagation();

            showConfirmModal(
                'Delete Notification',
                'Are you sure you want to delete this notification? This action cannot be undone.',
                'deleteNotification',
                notificationId
            );
        };

        window.clearAllNotifications = function () {
            showConfirmModal(
                'Clear All Notifications',
                'Are you sure you want to clear all notifications? This action cannot be undone.',
                'clearAllNotifications'
            );
        };

        window.executeConfirmedAction = function () {
            if (!pendingAction) return;

            bootstrap.Modal.getInstance(document.getElementById('confirmModal')).hide();

            switch (pendingAction.action) {
                case 'markAllAsRead':
                    executeMarkAllAsRead();
                    break;
                case 'deleteNotification':
                    executeDeleteNotification(pendingAction.param);
                    break;
                case 'clearAllNotifications':
                    executeClearAllNotifications();
                    break;
            }

            pendingAction = null;
        };

        // Execute functions
        function executeMarkAllAsRead() {
            const url = `${ROOT}/stu_notifications/markAllAsRead`;

            createXHR('POST', url, function (error, response) {
                if (error) {
                    console.error('Error marking all notifications as read:', error);
                    showToast('Error updating notifications', 'danger');
                    return;
                }

                if (response && response.success) {
                    // Update local data
                    allNotifications.forEach(n => n.is_read = true);

                    updateStats();
                    applyFilter(currentFilter);
                    showToast('All notifications marked as read', 'success');
                } else {
                    showToast(response?.message || 'Failed to update notifications', 'danger');
                }
            }, {});
        }

        function executeDeleteNotification(notificationId) {
            const url = `${ROOT}/stu_notifications/delete`;
            const data = { notification_id: notificationId };

            createXHR('POST', url, function (error, response) {
                if (error) {
                    console.error('Error deleting notification:', error);
                    showToast('Error deleting notification', 'danger');
                    return;
                }

                if (response && response.success) {
                    // Remove from local data
                    allNotifications = allNotifications.filter(n => n.id != notificationId);

                    updateStats();
                    applyFilter(currentFilter);
                    showToast('Notification deleted', 'success');
                } else {
                    showToast(response?.message || 'Failed to delete notification', 'danger');
                }
            }, data);
        }

        function executeClearAllNotifications() {
            const url = `${ROOT}/stu_notifications/clearAll`;

            createXHR('POST', url, function (error, response) {
                if (error) {
                    console.error('Error clearing notifications:', error);
                    showToast('Error clearing notifications', 'danger');
                    return;
                }

                if (response && response.success) {
                    allNotifications = [];
                    updateStats();
                    showNoNotifications('all');
                    showToast('All notifications cleared', 'success');
                } else {
                    showToast(response?.message || 'Failed to clear notifications', 'danger');
                }
            }, {});
        }

        // Show confirmation modal
        function showConfirmModal(title, message, action, param = null) {
            document.getElementById('confirmModalLabel').textContent = title;
            document.getElementById('confirmModalBody').innerHTML = `<p>${message}</p>`;

            pendingAction = { action, param };

            new bootstrap.Modal(document.getElementById('confirmModal')).show();
        }

        // Utility functions
        function getNotificationIcon(type) {
            switch (type) {
                case 'result_release': return 'bi bi-file-earmark-text-fill';
                case 'announcement': return 'bi bi-megaphone-fill';
                case 'reminder': return 'bi bi-clock-fill';
                case 'warning': return 'bi bi-exclamation-triangle-fill';
                case 'info': return 'bi bi-info-circle-fill';
                default: return 'bi bi-bell-fill';
            }
        }

        function getNotificationBadge(type) {
            switch (type) {
                case 'result_release': return 'bg-success';
                case 'announcement': return 'bg-primary';
                case 'reminder': return 'bg-warning';
                case 'warning': return 'bg-danger';
                case 'info': return 'bg-info';
                default: return 'bg-secondary';
            }
        }

        function formatNotificationType(type) {
            switch (type) {
                case 'result_release': return 'Result Release';
                case 'announcement': return 'Announcement';
                case 'reminder': return 'Reminder';
                case 'warning': return 'Warning';
                case 'info': return 'Information';
                default: return 'Notification';
            }
        }

        function truncateText(text, maxLength) {
            if (!text || text.length <= maxLength) return text;
            return text.substring(0, maxLength) + '...';
        }

        function escapeHtml(text) {
            const div = document.createElement('div');
            div.textContent = text;
            return div.innerHTML;
        }

        function formatTimeAgo(dateString) {
            const date = new Date(dateString);
            const now = new Date();
            const diff = now - date;

            const minutes = Math.floor(diff / 60000);
            const hours = Math.floor(diff / 3600000);
            const days = Math.floor(diff / 86400000);

            if (minutes < 1) return 'Just now';
            if (minutes < 60) return `${minutes}m ago`;
            if (hours < 24) return `${hours}h ago`;
            if (days < 7) return `${days}d ago`;

            return date.toLocaleDateString();
        }

        function formatDateTime(dateString) {
            const date = new Date(dateString);
            return date.toLocaleString();
        }

        // Initialize when DOM is ready
        document.addEventListener('DOMContentLoaded', function () {
            console.log('Initializing notification system...'); // Debug log
            initNotificationSystem();
        });

    })();
</script>

<?= render('student/footer') ?>