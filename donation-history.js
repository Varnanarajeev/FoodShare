// Donation History JavaScript
document.addEventListener('DOMContentLoaded', function () {
    setupFilters();
    setupPagination();
    setupExport();
    loadDonationHistory();
});

function setupFilters() {
    const statusFilter = document.getElementById('statusFilter');
    const dateFilter = document.getElementById('dateFilter');
    const searchFilter = document.getElementById('searchFilter');

    statusFilter.addEventListener('change', filterDonations);
    dateFilter.addEventListener('change', filterDonations);
    searchFilter.addEventListener('input', debounce(filterDonations, 300));
}

function filterDonations() {
    const status = document.getElementById('statusFilter').value;
    const dateRange = document.getElementById('dateFilter').value;
    const searchTerm = document.getElementById('searchFilter').value.toLowerCase();

    const rows = document.querySelectorAll('.donations-table tbody tr');

    rows.forEach(row => {
        const statusBadge = row.querySelector('.status-badge');
        const dateCell = row.cells[0];
        const descriptionCell = row.cells[2];

        let showRow = true;

        // Filter by status
        if (status !== 'all') {
            const rowStatus = statusBadge.classList.contains(`status-${status}`);
            if (!rowStatus) showRow = false;
        }

        // Filter by date range
        if (dateRange !== 'all' && showRow) {
            const rowDate = new Date(dateCell.textContent);
            const now = new Date();
            let cutoffDate;

            switch (dateRange) {
                case 'week':
                    cutoffDate = new Date(now.getTime() - 7 * 24 * 60 * 60 * 1000);
                    break;
                case 'month':
                    cutoffDate = new Date(now.getTime() - 30 * 24 * 60 * 60 * 1000);
                    break;
                case 'quarter':
                    cutoffDate = new Date(now.getTime() - 90 * 24 * 60 * 60 * 1000);
                    break;
                case 'year':
                    cutoffDate = new Date(now.getTime() - 365 * 24 * 60 * 60 * 1000);
                    break;
            }

            if (rowDate < cutoffDate) showRow = false;
        }

        // Filter by search term
        if (searchTerm && showRow) {
            const searchableText = (
                row.cells[1].textContent + ' ' +
                descriptionCell.textContent + ' ' +
                (row.cells[5].textContent || '')
            ).toLowerCase();

            if (!searchableText.includes(searchTerm)) showRow = false;
        }

        row.style.display = showRow ? '' : 'none';
    });

    updateFilteredStats();
}

function updateFilteredStats() {
    const visibleRows = document.querySelectorAll('.donations-table tbody tr:not([style*="display: none"])');
    const stats = {
        total: visibleRows.length,
        collected: 0,
        pending: 0,
        totalPeopleFed: 0
    };

    visibleRows.forEach(row => {
        const statusBadge = row.querySelector('.status-badge');
        if (statusBadge.classList.contains('status-collected')) {
            stats.collected++;
        } else if (statusBadge.classList.contains('status-pending')) {
            stats.pending++;
        }

        // Extract people fed from description (simplified)
        const description = row.cells[2].textContent;
        const match = description.match(/(\d+)\s*people/);
        if (match) {
            stats.totalPeopleFed += parseInt(match[1]);
        }
    });

    // Update stats display
    const statCards = document.querySelectorAll('.history-stats .stat-card h3');
    statCards[0].textContent = stats.total;
    statCards[1].textContent = stats.collected;
    statCards[2].textContent = stats.pending;
    statCards[3].textContent = stats.totalPeopleFed;
}

function setupPagination() {
    const prevBtn = document.querySelector('.pagination-btn:first-child');
    const nextBtn = document.querySelector('.pagination-btn:last-child');

    prevBtn.addEventListener('click', () => changePage(-1));
    nextBtn.addEventListener('click', () => changePage(1));
}

function changePage(direction) {
    // Implement pagination logic
    showMessage('Pagination functionality will be implemented with backend integration', 'info');
}

function setupExport() {
    const exportButtons = document.querySelectorAll('.export-buttons .btn');

    exportButtons.forEach(button => {
        button.addEventListener('click', function () {
            const format = this.textContent.includes('CSV') ? 'csv' : 'pdf';
            exportDonationHistory(format);
        });
    });
}

function exportDonationHistory(format) {
    const visibleRows = document.querySelectorAll('.donations-table tbody tr:not([style*="display: none"])');

    if (visibleRows.length === 0) {
        showMessage('No data to export', 'error');
        return;
    }

    if (format === 'csv') {
        exportToCSV(visibleRows);
    } else {
        exportToPDF(visibleRows);
    }
}

function exportToCSV(rows) {
    const headers = ['Date', 'Food Type', 'Description', 'Quantity', 'Status', 'NGO'];
    const csvContent = [headers.join(',')];

    rows.forEach(row => {
        const rowData = [
            row.cells[0].textContent.trim(),
            row.cells[1].textContent.trim(),
            `"${row.cells[2].textContent.trim()}"`,
            row.cells[3].textContent.trim(),
            row.querySelector('.status-badge').textContent.trim(),
            row.cells[5].textContent.trim() || 'N/A'
        ];
        csvContent.push(rowData.join(','));
    });

    const blob = new Blob([csvContent.join('\n')], { type: 'text/csv' });
    const url = window.URL.createObjectURL(blob);
    const a = document.createElement('a');
    a.href = url;
    a.download = `donation-history-${new Date().toISOString().split('T')[0]}.csv`;
    a.click();
    window.URL.revokeObjectURL(url);

    showMessage('CSV file downloaded successfully', 'success');
}

function exportToPDF(rows) {
    // For a real implementation, you would use a library like jsPDF
    showMessage('PDF export functionality will be implemented with a PDF library', 'info');
}

function loadDonationHistory() {
    // This would typically load data from the server
    // For now, we'll just update the stats based on the existing table data
    updateFilteredStats();
}

function viewDonationDetails(donationId) {
    // Implement view donation details
    showMessage(`View details for donation #${donationId}`, 'info');
}

function editDonation(donationId) {
    // Implement edit donation
    showMessage(`Edit donation #${donationId}`, 'info');
}

function cancelDonation(donationId) {
    if (confirm('Are you sure you want to cancel this donation?')) {
        // Implement cancel donation
        showMessage(`Donation #${donationId} cancelled`, 'success');
    }
}

function contactNGO(donationId) {
    // Implement contact NGO
    showMessage(`Contact NGO for donation #${donationId}`, 'info');
}

function provideFeedback(donationId) {
    // Implement feedback system
    showMessage(`Provide feedback for donation #${donationId}`, 'info');
}

// Utility function for debouncing search input
function debounce(func, wait) {
    let timeout;
    return function executedFunction(...args) {
        const later = () => {
            clearTimeout(timeout);
            func(...args);
        };
        clearTimeout(timeout);
        timeout = setTimeout(later, wait);
    };
}