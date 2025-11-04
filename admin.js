// Admin Dashboard JavaScript
document.addEventListener('DOMContentLoaded', function () {
    // Check authentication
    const user = checkAuth();
    if (!user || user.type !== 'admin') {
        window.location.href = '../admin_login.php';
        return;
    }

    // Load initial data
    loadDashboardData();
    setupEventListeners();

    // Set up auto-refresh for real-time data
    setInterval(loadDashboardData, 30000); // Refresh every 30 seconds
});

function loadDashboardData() {
    // Load various dashboard components
    loadRecentActivity();
    loadPendingActions();
    loadSystemHealth();
    updateAnalytics();
}

function setupEventListeners() {
    // Analytics filter
    const analyticsFilter = document.getElementById('analyticsFilter');
    if (analyticsFilter) {
        analyticsFilter.addEventListener('change', updateAnalytics);
    }

    // Bulk action handlers
    setupBulkActions();

    // Modal handlers
    setupModalHandlers();
}

function loadRecentActivity() {
    // Simulate loading recent activity from API
    // In a real implementation, this would fetch from the server
    console.log('Loading recent activity...');
}

function loadPendingActions() {
    // Simulate loading pending actions from API
    console.log('Loading pending actions...');
}

function loadSystemHealth() {
    // Simulate loading system health metrics from API
    console.log('Loading system health...');
}

function updateAnalytics() {
    const timeframe = document.getElementById('analyticsFilter')?.value || 'month';
    // Update analytics based on selected timeframe
    console.log(`Updating analytics for timeframe: ${timeframe}`);
}

// NGO Management Functions
function approveNGO(ngoId) {
    if (confirm('Are you sure you want to approve this NGO?')) {
        // Show approval modal for additional comments
        showApprovalModal(ngoId);
    }
}

function rejectNGO(ngoId) {
    const reason = prompt('Please provide a reason for rejection:');
    if (reason && reason.trim()) {
        // Simulate API call to reject NGO
        fetch('../php/admin/reject_ngo.php', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
            },
            body: JSON.stringify({
                ngoId: ngoId,
                reason: reason.trim()
            })
        })
            .then(response => response.json())
            .then(result => {
                if (result.success) {
                    showMessage('NGO application rejected', 'success');
                    location.reload(); // Refresh the page
                } else {
                    showMessage(result.message || 'Failed to reject NGO', 'error');
                }
            })
            .catch(error => {
                console.error('Error:', error);
                showMessage('An error occurred. Please try again.', 'error');
            });
    }
}

function showApprovalModal(ngoId) {
    const modal = document.getElementById('approvalModal');
    if (modal) {
        modal.style.display = 'block';
        modal.dataset.ngoId = ngoId;
    }
}

function confirmApproval() {
    const modal = document.getElementById('approvalModal');
    const ngoId = modal.dataset.ngoId;
    const comments = document.getElementById('approvalComments').value;

    // Simulate API call to approve NGO
    fetch('../php/admin/approve_ngo.php', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
        },
        body: JSON.stringify({
            ngoId: ngoId,
            comments: comments
        })
    })
        .then(response => response.json())
        .then(result => {
            if (result.success) {
                showMessage('NGO approved successfully!', 'success');
                hideModal('approvalModal');
                location.reload(); // Refresh the page
            } else {
                showMessage(result.message || 'Failed to approve NGO', 'error');
            }
        })
        .catch(error => {
            console.error('Error:', error);
            showMessage('An error occurred. Please try again.', 'error');
        });
}

function viewNGODetails(ngoId) {
    // Load and display NGO details in modal
    showMessage(`Loading details for NGO #${ngoId}`, 'info');
}

function requestMoreInfo(ngoId) {
    const info = prompt('What additional information do you need?');
    if (info && info.trim()) {
        showMessage('Information request sent to NGO', 'success');
    }
}

// User Management Functions
function viewDonor(donorId) {
    showMessage(`View donor #${donorId} details`, 'info');
}

function editDonor(donorId) {
    showMessage(`Edit donor #${donorId}`, 'info');
}

function blockDonor(donorId) {
    if (confirm('Are you sure you want to block this donor?')) {
        showMessage(`Donor #${donorId} blocked`, 'success');
    }
}

function viewNGO(ngoId) {
    showMessage(`View NGO #${ngoId} details`, 'info');
}

function editNGO(ngoId) {
    showMessage(`Edit NGO #${ngoId}`, 'info');
}

function blockNGO(ngoId) {
    if (confirm('Are you sure you want to block this NGO?')) {
        showMessage(`NGO #${ngoId} blocked`, 'success');
    }
}

// Donation Management Functions
function viewDonation(donationId) {
    showMessage(`View donation #${donationId} details`, 'info');
}

function trackDonation(donationId) {
    showMessage(`Track donation #${donationId}`, 'info');
}

function promoteToNGOs(donationId) {
    if (confirm('Promote this donation to more NGOs?')) {
        showMessage(`Donation #${donationId} promoted to NGOs`, 'success');
    }
}

function viewFeedback(donationId) {
    showMessage(`View feedback for donation #${donationId}`, 'info');
}

function reviewReport(donationId) {
    showMessage(`Review safety report for donation #${donationId}`, 'info');
}

// Bulk Actions
function setupBulkActions() {
    // Donor bulk actions
    const selectAllDonors = document.getElementById('selectAllDonors');
    if (selectAllDonors) {
        selectAllDonors.addEventListener('change', function () {
            const checkboxes = document.querySelectorAll('.donor-checkbox');
            checkboxes.forEach(checkbox => {
                checkbox.checked = this.checked;
            });
            updateSelectedCount('donor');
        });
    }

    // NGO bulk actions
    const selectAllNGOs = document.getElementById('selectAllNGOs');
    if (selectAllNGOs) {
        selectAllNGOs.addEventListener('change', function () {
            const checkboxes = document.querySelectorAll('.ngo-checkbox');
            checkboxes.forEach(checkbox => {
                checkbox.checked = this.checked;
            });
            updateSelectedCount('ngo');
        });
    }

    // Donation bulk actions
    const selectAllDonations = document.getElementById('selectAllDonations');
    if (selectAllDonations) {
        selectAllDonations.addEventListener('change', function () {
            const checkboxes = document.querySelectorAll('.donation-checkbox');
            checkboxes.forEach(checkbox => {
                checkbox.checked = this.checked;
            });
            updateSelectedCount('donation');
        });
    }

    // Individual checkbox handlers
    document.addEventListener('change', function (e) {
        if (e.target.matches('.donor-checkbox')) {
            updateSelectedCount('donor');
        } else if (e.target.matches('.ngo-checkbox')) {
            updateSelectedCount('ngo');
        } else if (e.target.matches('.donation-checkbox')) {
            updateSelectedCount('donation');
        }
    });
}

function updateSelectedCount(type) {
    const checkboxes = document.querySelectorAll(`.${type}-checkbox:checked`);
    const countElement = document.getElementById(`selected${type.charAt(0).toUpperCase() + type.slice(1)}Count`);
    if (countElement) {
        countElement.textContent = `${checkboxes.length} selected`;
    }
}

function executeBulkAction() {
    const action = document.getElementById('bulkAction').value;
    const selectedDonors = document.querySelectorAll('.donor-checkbox:checked');

    if (!action) {
        showMessage('Please select an action', 'error');
        return;
    }

    if (selectedDonors.length === 0) {
        showMessage('Please select at least one donor', 'error');
        return;
    }

    if (confirm(`Are you sure you want to ${action} ${selectedDonors.length} donor(s)?`)) {
        showMessage(`Bulk action "${action}" executed on ${selectedDonors.length} donor(s)`, 'success');
    }
}

function executeBulkActionNGO() {
    const action = document.getElementById('bulkActionNGO').value;
    const selectedNGOs = document.querySelectorAll('.ngo-checkbox:checked');

    if (!action) {
        showMessage('Please select an action', 'error');
        return;
    }

    if (selectedNGOs.length === 0) {
        showMessage('Please select at least one NGO', 'error');
        return;
    }

    if (confirm(`Are you sure you want to ${action} ${selectedNGOs.length} NGO(s)?`)) {
        showMessage(`Bulk action "${action}" executed on ${selectedNGOs.length} NGO(s)`, 'success');
    }
}

function executeBulkActionDonations() {
    const action = document.getElementById('bulkActionDonations').value;
    const selectedDonations = document.querySelectorAll('.donation-checkbox:checked');

    if (!action) {
        showMessage('Please select an action', 'error');
        return;
    }

    if (selectedDonations.length === 0) {
        showMessage('Please select at least one donation', 'error');
        return;
    }

    if (confirm(`Are you sure you want to ${action} ${selectedDonations.length} donation(s)?`)) {
        showMessage(`Bulk action "${action}" executed on ${selectedDonations.length} donation(s)`, 'success');
    }
}

// Modal Management
function setupModalHandlers() {
    // Close modals when clicking outside
    window.addEventListener('click', function (e) {
        if (e.target.classList.contains('modal')) {
            e.target.style.display = 'none';
        }
    });

    // Close modals with close button
    document.addEventListener('click', function (e) {
        if (e.target.classList.contains('modal-close')) {
            const modal = e.target.closest('.modal');
            if (modal) {
                modal.style.display = 'none';
            }
        }
    });
}

// System Health Monitoring
function checkSystemHealth() {
    // Simulate system health check
    const healthMetrics = {
        database: Math.random() > 0.1 ? 'healthy' : 'warning',
        email: Math.random() > 0.05 ? 'healthy' : 'error',
        storage: Math.random() > 0.2 ? 'healthy' : 'warning',
        api: Math.random() > 0.1 ? 'healthy' : 'warning'
    };

    // Update health indicators
    Object.keys(healthMetrics).forEach(metric => {
        const element = document.querySelector(`[data-metric="${metric}"]`);
        if (element) {
            element.className = `health-metric ${healthMetrics[metric]}`;
        }
    });
}

// Analytics and Reporting
function generateReport(type) {
    showMessage(`Generating ${type} report...`, 'info');

    // Simulate report generation
    setTimeout(() => {
        showMessage(`${type} report generated successfully`, 'success');
    }, 2000);
}

function exportData(format) {
    showMessage(`Exporting data in ${format} format...`, 'info');

    // Simulate data export
    setTimeout(() => {
        showMessage(`Data exported successfully as ${format}`, 'success');
    }, 1500);
}

// Real-time Updates
function enableRealTimeUpdates() {
    // Simulate real-time updates using WebSocket or Server-Sent Events
    setInterval(() => {
        // Update counters, notifications, etc.
        updateRealTimeStats();
    }, 10000); // Update every 10 seconds
}

function updateRealTimeStats() {
    // Simulate updating real-time statistics
    const statCards = document.querySelectorAll('.stat-card h3');
    statCards.forEach(stat => {
        const currentValue = parseInt(stat.textContent);
        const change = Math.floor(Math.random() * 3) - 1; // -1, 0, or 1
        if (change !== 0) {
            stat.textContent = Math.max(0, currentValue + change);
        }
    });
}

// Initialize real-time updates
document.addEventListener('DOMContentLoaded', function () {
    enableRealTimeUpdates();

    // Check system health periodically
    setInterval(checkSystemHealth, 60000); // Check every minute
});