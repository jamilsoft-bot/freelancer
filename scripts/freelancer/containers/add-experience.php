<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Experience - Freelancer Profile</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    
    <style>
        :root {
            --primary-blue: #0d6efd;
            --light-blue: #e7f1ff;
            --dark-blue: #0a58ca;
        }

        body {
            background-color: #f0f2f5;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
        }

        .experience-card {
            border: none;
            border-radius: 15px;
            box-shadow: 0 10px 30px rgba(13, 110, 253, 0.15);
            overflow: hidden;
            background: white;
            transition: transform 0.3s ease;
        }

        .card-header {
            background-color: white;
            border-bottom: 2px solid var(--light-blue);
            padding: 25px;
        }

        .card-header h4 {
            color: var(--primary-blue);
            font-weight: 700;
            margin: 0;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .form-floating > label {
            color: #6c757d;
        }

        .form-control:focus {
            border-color: var(--primary-blue);
            box-shadow: 0 0 0 0.25rem rgba(13, 110, 253, 0.25);
        }

        /* Custom Toggle Switch */
        .form-check-input:checked {
            background-color: var(--primary-blue);
            border-color: var(--primary-blue);
        }

        /* Submit Button Styling */
        .btn-submit {
            background: linear-gradient(45deg, var(--primary-blue), var(--dark-blue));
            border: none;
            padding: 12px 30px;
            font-weight: 600;
            border-radius: 8px;
            transition: all 0.3s ease;
        }

        .btn-submit:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(13, 110, 253, 0.3);
        }

        /* Disabled Date Input Styling */
        input[type="date"]:disabled {
            background-color: #f8f9fa;
            cursor: not-allowed;
            color: #adb5bd;
        }

        /* Success Message Animation */
        .success-overlay {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(255, 255, 255, 0.95);
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            opacity: 0;
            visibility: hidden;
            transition: all 0.4s ease;
            z-index: 10;
        }

        .success-overlay.active {
            opacity: 1;
            visibility: visible;
        }

        .check-icon {
            font-size: 4rem;
            color: var(--primary-blue);
            margin-bottom: 20px;
            animation: scaleUp 0.5s cubic-bezier(0.175, 0.885, 0.32, 1.275);
        }

        @keyframes scaleUp {
            from { transform: scale(0); }
            to { transform: scale(1); }
        }
    </style>
</head>
<body>

<div class="container">
    <div class="row justify-content-center">
        <div class="col-lg-8 col-md-10">
            <div class="card experience-card position-relative">
                
                <div class="success-overlay" id="successOverlay">
                    <i class="fas fa-check-circle check-icon"></i>
                    <h3 class="text-primary fw-bold">Experience Added!</h3>
                    <p class="text-muted">Your profile has been updated successfully.</p>
                    <button class="btn btn-outline-primary mt-3" onclick="resetForm()">Add Another</button>
                </div>

                <div class="card-header">
                    <h4><i class="fas fa-briefcase"></i> Add Experience</h4>
                </div>
                
                <div class="card-body p-4">
                    <form id="experienceForm" novalidate>
                        
                        <div class="row g-3 mb-3">
                            <div class="col-md-6">
                                <div class="form-floating">
                                    <input type="text" class="form-control" id="title" name="title" placeholder="Job Title" required>
                                    <label for="title">Job Title</label>
                                    <div class="invalid-feedback">Please enter a job title.</div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-floating">
                                    <input type="text" class="form-control" id="company_name" name="company_name" placeholder="Company Name" required>
                                    <label for="company_name">Company Name</label>
                                    <div class="invalid-feedback">Please enter the company name.</div>
                                </div>
                            </div>
                        </div>

                        <div class="mb-3">
                            <div class="form-floating">
                                <input type="text" class="form-control" id="location" name="location" placeholder="City, Country" required>
                                <label for="location">Location</label>
                            </div>
                        </div>

                        <div class="row g-3 mb-3 align-items-center">
                            <div class="col-md-5">
                                <div class="form-floating">
                                    <input type="date" class="form-control" id="start_date" name="start_date" required>
                                    <label for="start_date">Start Date</label>
                                </div>
                            </div>
                            <div class="col-md-5">
                                <div class="form-floating">
                                    <input type="date" class="form-control" id="end_date" name="end_date" required>
                                    <label for="end_date">End Date</label>
                                </div>
                            </div>
                            <div class="col-md-2 text-center">
                                <div class="form-check form-switch d-inline-block text-start">
                                    <input class="form-check-input" type="checkbox" id="is_current" name="is_current" value="1">
                                    <label class="form-check-label small fw-bold text-muted" for="is_current">I currently work here</label>
                                </div>
                            </div>
                        </div>

                        <div class="mb-4">
                            <div class="form-floating">
                                <textarea class="form-control" id="description" name="description" placeholder="Describe your role" style="height: 120px" required></textarea>
                                <label for="description">Description</label>
                                <div class="form-text text-muted">Highlight your key achievements and responsibilities.</div>
                            </div>
                        </div>

                        <div class="d-grid">
                            <button type="submit" class="btn btn-primary btn-submit text-white" id="submitBtn">
                                <span class="normal-state"><i class="fas fa-save me-2"></i>Save Experience</span>
                                <span class="loading-state d-none">
                                    <span class="spinner-border spinner-border-sm me-2" role="status" aria-hidden="true"></span>
                                    Saving...
                                </span>
                            </button>
                        </div>

                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const form = document.getElementById('experienceForm');
        const isCurrentCheckbox = document.getElementById('is_current');
        const endDateInput = document.getElementById('end_date');
        const submitBtn = document.getElementById('submitBtn');
        const successOverlay = document.getElementById('successOverlay');

        // 1. Interactivity: Toggle End Date based on "Is Current"
        isCurrentCheckbox.addEventListener('change', function() {
            if (this.checked) {
                endDateInput.value = ''; // Clear the date
                endDateInput.disabled = true; // Disable the input
                endDateInput.removeAttribute('required'); // Remove validation requirement
            } else {
                endDateInput.disabled = false;
                endDateInput.setAttribute('required', '');
            }
        });

        // 2. Form Submission with AJAX Simulation
        form.addEventListener('submit', function(e) {
            e.preventDefault();

            // Bootstrap Validation Check
            if (!form.checkValidity()) {
                e.stopPropagation();
                form.classList.add('was-validated');
                return;
            }

            // UI: Show Loading State
            const normalState = submitBtn.querySelector('.normal-state');
            const loadingState = submitBtn.querySelector('.loading-state');
            
            submitBtn.disabled = true;
            normalState.classList.add('d-none');
            loadingState.classList.remove('d-none');

            // Collect Data
            const formData = new FormData(form);
            const dataObj = Object.fromEntries(formData.entries());
            
            // Handle the checkbox (if unchecked, it won't appear in formData)
            dataObj.is_current = isCurrentCheckbox.checked;

fetch("fapi?action=updatejobapi", {
                        method: "post",
                        body: formData
                    })
                    .then(response => response.text()) // or .text()
                    .then(data => {
                        // console.log('Success:', data);
                        // alert("Form sent successfully!");
                    })
                    .catch(error => {
                        console.error('Error:', error);
                        alert("Something went wrong.");
                    });
            // 3. Simulate AJAX Request (using setTimeout)
            setTimeout(() => {
                // Determine Success (Mocking a 200 OK response)
                handleSuccess();
                
                // Reset Button
                submitBtn.disabled = false;
                normalState.classList.remove('d-none');
                loadingState.classList.add('d-none');
            }, 1500); // 1.5 second delay to simulate server
        });

        function handleSuccess() {
            // Show the success overlay
            successOverlay.classList.add('active');
        }
    });

    // Helper to reset form for new entry
    function resetForm() {
        const form = document.getElementById('experienceForm');
        const successOverlay = document.getElementById('successOverlay');
        const endDateInput = document.getElementById('end_date');
        
        form.reset();
        form.classList.remove('was-validated');
        endDateInput.disabled = false; // Reset disabled state
        successOverlay.classList.remove('active');
    }
</script>

</body>
</html>