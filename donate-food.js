// Donate Food Form JavaScript

let currentStep = 1;
const totalSteps = 3;

document.addEventListener('DOMContentLoaded', function () {
    setupFormValidation();
    setupImagePreview();
    updateProgressBar();
    autoFillContactInfo();
});

function nextStep() {
    if (validateCurrentStep()) {
        if (currentStep < totalSteps) {
            hideStep(currentStep);
            currentStep++;
            showStep(currentStep);
            updateProgressBar();

            if (currentStep === totalSteps) {
                populateReview();
            }
        }
    }
}

function prevStep() {
    if (currentStep > 1) {
        hideStep(currentStep);
        currentStep--;
        showStep(currentStep);
        updateProgressBar();
    }
}

function showStep(step) {
    document.getElementById(`step${step}`).classList.add('active');
}

function hideStep(step) {
    document.getElementById(`step${step}`).classList.remove('active');
}

function updateProgressBar() {
    document.querySelectorAll('.progress-step').forEach((step, index) => {
        step.classList.toggle('active', index + 1 <= currentStep);
    });
}

function validateCurrentStep() {
    const currentStepElement = document.getElementById(`step${currentStep}`);
    const requiredFields = currentStepElement.querySelectorAll('input[required], select[required], textarea[required]');
    let isValid = true;

    requiredFields.forEach(field => {
        if (!field.value.trim()) {
            field.style.borderColor = '#dc3545';
            isValid = false;
        } else {
            field.style.borderColor = '#e9ecef';
        }
    });

    if (!isValid) {
        alert('Please fill in all required fields');
        return false;
    }

    if (currentStep === 1) return validateStep1();
    if (currentStep === 2) return validateStep2();

    return true;
}

function validateStep1() {
    const expiryDate = new Date(document.getElementById('expiryDate').value);
    const today = new Date();
    today.setHours(0, 0, 0, 0);

    if (expiryDate < today) {
        alert('Expiry date cannot be in the past');
        return false;
    }

    const quantity = parseInt(document.getElementById('quantity').value);
    if (quantity < 1) {
        alert('Quantity must be at least 1');
        return false;
    }

    return true;
}

function validateStep2() {
    const pickupDate = new Date(document.getElementById('pickupDate').value);
    const today = new Date();
    today.setHours(0, 0, 0, 0);

    if (pickupDate < today) {
        alert('Pickup date cannot be in the past');
        return false;
    }

    const phone = document.getElementById('contactPhone').value;
    const phoneRegex = /^[0-9]{10}$/;
    if (!phoneRegex.test(phone)) {
        alert('Please enter a valid 10-digit phone number');
        return false;
    }

    return true;
}

function populateReview() {
    document.getElementById('reviewFoodType').textContent = document.getElementById('foodType').selectedOptions[0].text;
    document.getElementById('reviewDescription').textContent = document.getElementById('description').value;
    document.getElementById('reviewQuantity').textContent = document.getElementById('quantity').value + ' servings/kg';
    document.getElementById('reviewExpiryDate').textContent = document.getElementById('expiryDate').value;

    document.getElementById('reviewPickupAddress').textContent = document.getElementById('pickupAddress').value;
    const pickupDate = document.getElementById('pickupDate').value;
    const pickupTime = document.getElementById('pickupTime').value;
    document.getElementById('reviewPickupDateTime').textContent = `${pickupDate} at ${pickupTime}`;
    document.getElementById('reviewContact').textContent = `${document.getElementById('contactPerson').value} - ${document.getElementById('contactPhone').value}`;
}

function setupFormValidation() {
    const form = document.getElementById('donationForm');

    form.addEventListener('submit', function (e) {
        e.preventDefault();

        if (!document.getElementById('confirmDonation').checked) {
            alert('Please confirm that the information is accurate');
            return;
        }

        submitDonation();
    });

    const today = new Date().toISOString().split('T')[0];
    document.getElementById('expiryDate').setAttribute('min', today);
    document.getElementById('pickupDate').setAttribute('min', today);
}

function setupImagePreview() {
    const imageInput = document.getElementById('foodImage');

    imageInput.addEventListener('change', function () {
        const file = this.files[0];
        if (file) {
            const reader = new FileReader();
            reader.onload = function (e) {
                let preview = document.getElementById('imagePreview');
                if (!preview) {
                    preview = document.createElement('div');
                    preview.id = 'imagePreview';
                    preview.className = 'image-preview';
                    imageInput.parentNode.appendChild(preview);
                }

                preview.innerHTML = `
                    <img src="${e.target.result}" alt="Food preview" style="max-width: 200px; max-height: 200px; border-radius: 8px;">
                    <button type="button" onclick="removeImage()" class="btn btn-sm btn-danger" style="margin-top: 10px;">Remove Image</button>
                `;
            };
            reader.readAsDataURL(file);
        }
    });
}

function removeImage() {
    document.getElementById('foodImage').value = '';
    const preview = document.getElementById('imagePreview');
    if (preview) preview.remove();
}

function submitDonation() {
    const form = document.getElementById('donationForm');
    const formData = new FormData(form);

    const submitButton = form.querySelector('button[type="submit"]');
    setLoadingState(submitButton, true);

    fetch('', {
        method: 'POST',
        body: formData
    })
        .then(response => response.text())
        .then(html => {
            document.open();
            document.write(html);
            document.close();
        })
        .catch(error => {
            console.error('Error:', error);
            alert('An error occurred. Please try again.');
        })
        .finally(() => {
            setLoadingState(submitButton, false);
        });
}

function setLoadingState(button, isLoading) {
    if (isLoading) {
        button.disabled = true;
        button.textContent = 'Submitting...';
    } else {
        button.disabled = false;
        button.textContent = 'Submit Donation';
    }
}

// Optional: auto-fill user info
function autoFillContactInfo() {
    const user = JSON.parse(localStorage.getItem('user'));
    if (user) {
        document.getElementById('contactPerson').value = `${user.firstName} ${user.lastName}`;
        document.getElementById('contactPhone').value = user.phone;
        document.getElementById('pickupAddress').value = user.address;
    }
}
