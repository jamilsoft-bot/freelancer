<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Client Onboarding Wizard</title>
    <style>
        :root {
            --primary-blue: #007bff;
            /* Bright Blue for the theme */
            --light-blue: #e9f5ff;
            /* Very light blue for background/accents */
            --white: #ffffff;
            --gray-text: #495057;
            --border-color: #ced4da;
            --success-green: #28a745;
        }

        body {
            font-family: Arial, sans-serif;
            background-color: var(--light-blue);
            /* Light blue background */
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            margin: 0;
        }

        .wizard-container {
            background-color: var(--white);
            border-radius: 12px;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.1);
            width: 100%;
            max-width: 550px;
            padding: 30px;
            box-sizing: border-box;
        }

        /* --- Header & Progress Bar --- */
        .wizard-header {
            text-align: center;
            margin-bottom: 30px;
        }

        .wizard-header h1 {
            color: var(--primary-blue);
            font-size: 1.8em;
            margin-bottom: 10px;
        }

        .progress-bar {
            height: 8px;
            background-color: #e9ecef;
            border-radius: 4px;
            margin-bottom: 20px;
        }

        .progress {
            height: 100%;
            width: 0%;
            background-color: var(--primary-blue);
            border-radius: 4px;
            transition: width 0.4s ease;
        }

        .progress-steps {
            display: flex;
            justify-content: space-between;
            margin: 0 10px;
        }

        .step {
            width: 30px;
            height: 30px;
            background-color: #f8f9fa;
            border: 2px solid var(--border-color);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: var(--gray-text);
            font-weight: bold;
            font-size: 0.9em;
            transition: all 0.3s;
        }

        .step.active {
            background-color: var(--primary-blue);
            border-color: var(--primary-blue);
            color: var(--white);
            transform: scale(1.1);
        }

        /* --- Form & Inputs --- */
        .wizard-step {
            display: none;
            /* Hidden by default */
        }

        .wizard-step.active {
            display: block;
        }

        .wizard-step h2 {
            color: var(--primary-blue);
            border-bottom: 1px solid var(--light-blue);
            padding-bottom: 10px;
            margin-top: 0;
            margin-bottom: 20px;
        }

        label {
            display: block;
            margin-bottom: 5px;
            font-weight: bold;
            color: var(--gray-text);
            margin-top: 15px;
        }

        input[type="text"],
        input[type="number"],
        input[type="url"],
        select,
        textarea {
            width: 100%;
            padding: 12px;
            margin-bottom: 10px;
            border: 1px solid var(--border-color);
            border-radius: 6px;
            box-sizing: border-box;
            transition: border-color 0.3s;
        }

        input:focus,
        select:focus,
        textarea:focus {
            border-color: var(--primary-blue);
            outline: none;
            box-shadow: 0 0 5px rgba(0, 123, 255, 0.2);
        }

        textarea {
            resize: vertical;
        }

        .radio-group label {
            font-weight: normal;
            display: inline;
            margin-left: 5px;
        }

        /* --- Buttons --- */
        .btn-group {
            display: flex;
            justify-content: space-between;
            margin-top: 25px;
        }

        .btn-primary,
        .btn-secondary,
        .btn-finish {
            padding: 12px 20px;
            border: none;
            border-radius: 6px;
            cursor: pointer;
            font-weight: bold;
            transition: background-color 0.2s, transform 0.1s;
        }

        .btn-primary {
            background-color: var(--primary-blue);
            color: var(--white);
        }

        .btn-primary:hover {
            background-color: #0056b3;
        }

        .btn-secondary {
            background-color: var(--white);
            color: var(--primary-blue);
            border: 1px solid var(--primary-blue);
        }

        .btn-secondary:hover {
            background-color: var(--light-blue);
        }

        .btn-finish {
            background-color: var(--success-green);
            color: var(--white);
        }

        .btn-finish:hover {
            background-color: #1e7e34;
        }

        .review-summary {
            background-color: var(--light-blue);
            padding: 15px;
            border-radius: 8px;
            border-left: 5px solid var(--primary-blue);
        }

        .review-summary p {
            margin: 8px 0;
        }
    </style>
</head>
<body>

<div class="wizard-container">
    <div class="wizard-header">
        <h1>Client Onboarding Setup</h1>
        <div class="progress-bar">
            <div class="progress" id="progress"></div>
        </div>
        <div class="progress-steps" id="progress-steps">
            <div class="step active" data-step="1">1</div>
            <div class="step" data-step="2">2</div>
            <div class="step" data-step="3">3</div>
            <div class="step" data-step="4">4</div>
        </div>
    </div>

    <div class="wizard-step active" id="step-1">
        <h2>🏢 Company & Contact Info</h2>
        <form id="client-form-step-1">
            <label for="contactName">Your Full Name</label>
            <input type="text" id="contactName" name="fullname" required>
            <input type="hidden" name="reset_id" value="<?php echo $resetid ?>">

            <label for="companyName">Company Name</label>
            <input type="text" id="companyName" name="company_name" required>

            <label for="industry">Industry</label>
            <input type="text" id="industry" name="industry" required>
        </form>
        <button class="btn-primary" onclick="nextClientStep()">Next: Project Needs</button>
    </div>

    <div class="wizard-step" id="step-2">
        <h2>💡 Define Your Needs</h2>
        <form id="client-form-step-2">
            <input type="hidden" name="reset_id" value="<?php echo $resetid ?>">

            <label for="projectType">What type of freelancer do you need?</label>
            <select id="projectType" name="project_type" required>
                <option value="">Select a Service</option>
                <option value="design">Graphic/Web Design</option>
                <option value="development">Software Development</option>
                <option value="writing">Content Writing</option>
                <option value="marketing">SEO/Marketing</option>
            </select>

            <label for="commitment">Expected Commitment Level</label>
            <div class="radio-group">
                <input type="radio" id="fullTime" name="commitment" value="full-time" required>
                <label for="fullTime">Full-Time (40 hrs/wk)</label><br>
                <input type="radio" id="partTime" name="commitment" value="part-time">
                <label for="partTime">Part-Time (10-30 hrs/wk)</label><br>
                <input type="radio" id="fixed" name="commitment" value="fixed">
                <label for="fixed">Fixed-Price Project</label>
            </div>
        </form>
        <div class="btn-group">
            <button class="btn-secondary" onclick="prevClientStep()">Previous</button>
            <button class="btn-primary" onclick="nextClientStep()">Next: Budget</button>
        </div>
    </div>

    <div class="wizard-step" id="step-3">
        <h2>💰 Budget & Timeline</h2>
        <form id="client-form-step-3">
            <label for="budget">Total Estimated Budget (USD)</label>
            <input type="number" name="budget" id="budget" min="100" required>
            <input type="hidden" name="reset_id" value="<?php echo $resetid ?>">

            <label for="startDate">Target Start Date</label>
            <input type="date" name="start_date" id="startDate" required>

            <label for="description">Short Project Description</label>
            <textarea id="description" name="description" rows="3" maxlength="300" required></textarea>
        </form>
        <div class="btn-group">
            <button class="btn-secondary" onclick="prevClientStep()">Previous</button>
            <button class="btn-primary" onclick="nextClientStep()">Next: Review</button>
        </div>
    </div>

    <div class="wizard-step" id="step-4">
        <h2>✅ Review Your Setup</h2>
        <p>This information will help us match you with the best talent on the platform.</p>

        <div class="review-summary">
            <p><strong>Company:</strong> <span id="review-companyName"></span></p>
            <p><strong>Industry:</strong> <span id="review-industry"></span></p>
            <p><strong>Service Needed:</strong> <span id="review-projectType"></span></p>
            <p><strong>Budget:</strong> $<span id="review-budget"></span></p>
        </div>

        <div class="btn-group">
            <button class="btn-secondary" onclick="prevClientStep()">Previous</button>
            <button class="btn-finish" onclick="finishClientWizard()">Create Account</button>
        </div>
    </div>

</div>

<script>
    let currentStep = 1;
const totalSteps = 4;

document.addEventListener('DOMContentLoaded', () => {
    updateClientWizard();
});

/**
 * Updates the display of the client wizard (steps, progress bar).
 */
function updateClientWizard() {
    // 1. Update Step Visibility
    document.querySelectorAll('.wizard-step').forEach((stepEl, index) => {
        stepEl.classList.toggle('active', index + 1 === currentStep);
    });

    // 2. Update Progress Steps
    document.querySelectorAll('.progress-steps .step').forEach(stepDot => {
        const stepNum = parseInt(stepDot.getAttribute('data-step'));
        stepDot.classList.toggle('active', stepNum === currentStep);
    });

    // 3. Update Progress Bar Width
    const progressWidth = ((currentStep - 1) / (totalSteps - 1)) * 100;
    document.getElementById('progress').style.width = `${progressWidth}%`;

    // 4. Populate Review Step Data
    if (currentStep === totalSteps) {
        populateClientReviewStep();
    }
}

/**
 * Handles validation and moves to the next step.
 */
function nextClientStep() {
    const currentStepEl = document.getElementById(`step-${currentStep}`);
    // Select the form element specific to the current step
    const form = currentStepEl.querySelector('form'); 

    // Basic Form Validation: Only proceed if the current form is valid
    if (form && !form.checkValidity()) {
        form.reportValidity(); // Show native browser validation messages
        return;
    }

    if (currentStep < totalSteps) {
        var fm = new FormData(form);
                const dO = Object.fromEntries(fm);
                fetch("fapi?action=updatedataapi", {
                        method: "post",
                        body: fm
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
        currentStep++;
        updateClientWizard();
    }
}

/**
 * Moves to the previous step.
 */
function prevClientStep() {
    if (currentStep > 1) {
        currentStep--;
        updateClientWizard();
    }
}

/**
 * Gathers client data and populates the review step.
 */
function populateClientReviewStep() {
    // Collect data from all steps
    const companyName = document.getElementById('companyName').value;
    const industry = document.getElementById('industry').value;
    const projectType = document.getElementById('projectType').value;
    const budget = document.getElementById('budget').value;
    
    // Display values in the review summary section
    document.getElementById('review-companyName').textContent = companyName || 'N/A';
    document.getElementById('review-industry').textContent = industry || 'N/A';
    document.getElementById('review-projectType').textContent = projectType || 'N/A';
    document.getElementById('review-budget').textContent = budget ? Intl.NumberFormat().format(budget) : 'N/A';

    // Log all collected data to the console for review
    const allClientData = {
        contactName: document.getElementById('contactName').value,
        companyName: companyName,
        industry: industry,
        projectType: projectType,
        commitment: document.querySelector('input[name="commitment"]:checked')?.value || 'N/A',
        budget: budget,
        startDate: document.getElementById('startDate').value,
        description: document.getElementById('description').value
    };
    console.log("Collected Client Data:", allClientData);
}


/**
 * Called when the user clicks 'Create Account'.
 */
function finishClientWizard() {
    // In a real application, you would send the collected data to your server.
    
    alert("🚀 Client Account Created! You can now post your first job.");

    // Redirect the client to the job posting page or dashboard
    window.location.href = 'freelancer'; 
}
</script>
</body>
</html>