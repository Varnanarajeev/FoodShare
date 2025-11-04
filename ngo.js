// NGO Dashboard JavaScript
document.addEventListener('DOMContentLoaded', function() {
    // Check authentication
    const user = checkAuth();
    if (!user || user.type !== 'ngo') {
        window.location.href = '../ngo_login.php';
        return;
    }
    
    // Update greeting
    document.getElementById('orgGreeting').textContent = `Welcome, ${user.orgName || 'NGO'}!`;
    
    // Load initial data
    loadAvailableDonations();
    loadPendingPickups();
    loadImpactData();
    
    // Set up auto-refresh
    setInterval(loadAvailableDonations, 60000); // Refresh every minute
});

function loadAvailableDonations() {
    // Simulate loading available donations from API
    // In a real implementation, this would fetch from the server
    updateDonationCounts();
}

function loadPendingPickups() {
    // Simulate loading pending pickups from API
    updatePickupCounts();
}

function loadImpactData() {
    // Simulate loading impact data from API
    updateImpactStats();
}

function updateDonationCounts() {
    // Update the stats cards with current data
    // This would be populated from actual API data
}

function updatePickupCounts() {
    // Update pending pickup counts
    // This would be populated from actual API data
}

function updateImpactStats() {
    // Update impact statistics
    // This would be populated from actual API data
}

function acceptDonation(donationId) {
    if (confirm('Are you sure you want to accept this donation?')) {
        // Simulate API call to accept donation
        fetch('../php/accept_donation.php', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
            },
            body: JSON.stringify({ donationId: donationId })
        })
        .then(response => response.json())
        .then(result => {
            if (result.success) {
                showMessage('Donation accepted successfully!', 'success');
                loadAvailableDonations(); // Refresh the list
                loadPendingPickups(); // Update pending pickups
            } else {
                showMessage(result.message || 'Failed to accept donation', 'error');
            }
        })
        .catch(error => {
            console.error('Error:', error);
            showMessage('An error occurred. Please try again.', 'error');
        });
    }
}

function viewDonationDetails(donationId) {
    // Implement view donation details modal
    showMessage(`View details for donation #${donationId}`, 'info');
}

function contactDonor(donationId) {
    // Implement contact donor functionality
    showMessage(`Contact donor for donation #${donationId}`, 'info');
}

function markAsCollected(donationId) {
    if (confirm('Confirm that you have collected this donation?')) {
        // Simulate API call to mark as collected
        fetch('../php/mark_collected.php', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
            },
            body: JSON.stringify({ donationId: donationId })
        })
        .then(response => response.json())
        .then(result => {
            if (result.success) {
                showMessage('Donation marked as collected!', 'success');
                loadPendingPickups(); // Refresh pending pickups
                loadImpactData(); // Update impact stats
            } else {
                showMessage(result.message || 'Failed to mark as collected', 'error');
            }
        })
        .catch(error => {
            console.error('Error:', error);
            showMessage('An error occurred. Please try again.', 'error');
        });
    }
}

function reportIssue(donationId) {
    const reason = prompt('Please describe the issue with this donation:');
    if (reason && reason.trim()) {
        // Simulate API call to report issue
        fetch('../php/report_issue.php', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
            },
            body: JSON.stringify({ 
                donationId: donationId,
                reason: reason.trim()
            })
        })
        .then(response => response.json())
        .then(result => {
            if (result.success) {
                showMessage('Issue reported successfully. Admin will review.', 'success');
            } else {
                showMessage(result.message || 'Failed to report issue', 'error');
            }
        })
        .catch(error => {
            console.error('Error:', error);
            showMessage('An error occurred. Please try again.', 'error');
        });
    }
}

function getDirections(address) {
    // Open Google Maps with directions
    const encodedAddress = encodeURIComponent(address);
    const mapsUrl = `https://www.google.com/maps/dir/?api=1&destination=${encodedAddress}`;
    window.open(mapsUrl, '_blank');
}

function updateProfile() {
    const form = document.getElementById('profileForm');
    if (!form) return;
    
    const formData = new FormData(form);
    const data = Object.fromEntries(formData);
    
    // Validate form
    if (!validateForm(form)) {
        showMessage('Please fill in all required fields', 'error');
        return;
    }
    
    const submitButton = form.querySelector('button[type="submit"]');
    setLoadingState(submitButton, true);
    
    // Simulate API call
    setTimeout(() => {
        fetch('../php/update_ngo_profile.php', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
            },
            body: JSON.stringify(data)
        })
        .then(response => response.json())
        .then(result => {
            if (result.success) {
                showMessage('Profile updated successfully!', 'success');
                
                // Update local storage
                const user = getFromLocalStorage('user');
                const updatedUser = { ...user, ...data };
                saveToLocalStorage('user', updatedUser);
                
                // Update greeting
                document.getElementById('orgGreeting').textContent = `Welcome, ${data.orgName}!`;
            } else {
                showMessage(result.message || 'Failed to update profile', 'error');
            }
        })
        .catch(error => {
            console.error('Error:', error);
            showMessage('An error occurred. Please try again.', 'error');
        })
        .finally(() => {
            setLoadingState(submitButton, false);
        });
    }, 1000);
}

function changePassword() {
    const form = document.getElementById('passwordForm');
    if (!form) return;
    
    const formData = new FormData(form);
    const data = Object.fromEntries(formData);
    
    // Validate passwords
    if (data.newPassword !== data.confirmNewPassword) {
        showMessage('New passwords do not match', 'error');
        return;
    }
    
    if (!validatePassword(data.newPassword)) {
        showMessage('Password must be at least 8 characters long and contain uppercase, lowercase, and numbers', 'error');
        return;
    }
    
    const submitButton = form.querySelector('button[type="submit"]');
    setLoadingState(submitButton, true);
    
    // Simulate API call
    setTimeout(() => {
        fetch('../php/change_password.php', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
            },
            body: JSON.stringify(data)
        })
        .then(response => response.json())
        .then(result => {
            if (result.success) {
                showMessage('Password changed successfully!', 'success');
                form.reset();
            } else {
                showMessage(result.message || 'Failed to change password', 'error');
            }
        })
        .catch(error => {
            console.error('Error:', error);
            showMessage('An error occurred. Please try again.', 'error');
        })
        .finally(() => {
            setLoadingState(submitButton, false);
        });
    }, 1000);
}

// Set up form handlers when DOM is loaded
document.addEventListener('DOMContentLoaded', function() {
    // Profile form
    const profileForm = document.getElementById('profileForm');
    if (profileForm) {
        profileForm.addEventListener('submit', function(e) {
            e.preventDefault();
            updateProfile();
        });
    }
    
    // Password form
    const passwordForm = document.getElementById('passwordForm');
    if (passwordForm) {
        passwordForm.addEventListener('submit', function(e) {
            e.preventDefault();
            changePassword();
        });
    }
    
    // Notification form
    const notificationForm = document.getElementById('notificationForm');
    if (notificationForm) {
        notificationForm.addEventListener('submit', function(e) {
            e.preventDefault();
            updateNotificationSettings();
        });
    }
    
    // Preferences form
    const preferencesForm = document.getElementById('preferencesForm');
    if (preferencesForm) {
        preferencesForm.addEventListener('submit', function(e) {
            e.preventDefault();
            updatePreferences();
        });
    }
});

function updateNotificationSettings() {
    const form = document.getElementById('notificationForm');
    const formData = new FormData(form);
    const data = Object.fromEntries(formData);
    
    // Convert checkbox values to boolean
    Object.keys(data).forEach(key => {
        data[key] = data[key] === 'on';
    });
    
    showMessage('Notification settings updated successfully!', 'success');
}

function updatePreferences() {
    const form = document.getElementById('preferencesForm');
    const formData = new FormData(form);
    const data = Object.fromEntries(formData);
    
    // Handle checkbox array for food types
    const foodTypes = [];
    form.querySelectorAll('input[name="foodTypes[]"]:checked').forEach(checkbox => {
        foodTypes.push(checkbox.value);
    });
    data.foodTypes = foodTypes;
    
    showMessage('Preferences updated successfully!', 'success');
}