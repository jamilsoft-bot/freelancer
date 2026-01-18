<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Freelancer Onboarding Wizard</title>
    <link rel="shortcut icon" href="Apps/freelancer/containers/images/js-icon.png" type="image/x-icon">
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
            <h1>Freelancer Onboarding</h1>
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
            <h2>👋 Welcome! Tell Us About You</h2>
            <form>
                <label for="name">Full Name</label>
                <input type="text" name="fullname" id="name" required>
                <input type="hidden" name="reset_id" value="<?php echo $resetid ?>">

                <label for="category">Main Skill Category</label>
                <select id="category" name="category" required>
                    <option value="">Select Category</option>
                       <option value="Technology and Software">Technology and Software</option>
    <option value="Healthcare and Medical">Healthcare and Medical</option>
    <option value="Finance and Accounting">Finance and Accounting</option>
    <option value="Education and E-Learning">Education and E-Learning</option>
    <option value="Marketing and Advertising">Marketing and Advertising</option>
    <option value="Retail and E-commerce">Retail and E-commerce</option>
    <option value="Manufacturing and Engineering">Manufacturing and Engineering</option>
    <option value="Media and Entertainment">Media and Entertainment (Publishing, Film, Music)</option>
    <option value="Travel and Hospitality">Travel and Hospitality</option>
    <option value="Real Estate and Construction">Real Estate and Construction</option>
    <option value="Nonprofit and Social Services">Nonprofit and Social Services</option>
    <option value="Legal Services">Legal Services</option>
    <option value="Energy and Utilities">Energy and Utilities</option>
    <option value="Agriculture and Food Production">Agriculture and Food Production</option>
    <option value="Consulting and Professional Services">Consulting and Professional Services</option>

                </select>
            </form>
            <button class="btn-primary" onclick="nextStep()">Next: Professional</button>
        </div>

        <div class="wizard-step" id="step-2">
            <h2>🛠️ Professional Details</h2>
            <form>
                <label for="experience">Years of Experience</label>
                <input type="number" name="year_experience" id="experience" min="0" required>
            <input type="hidden" name="reset_id" value="<?php echo $resetid ?>">

                <label for="portfolio">Portfolio URL (Optional)</label>
                <input type="url" name="portfolio" id="portfolio">

                <label for="bio">Short Bio / Headline</label>
                <textarea id="bio" name="bio" rows="3" maxlength="150" required></textarea>
            </form>
            <div class="btn-group">
                <button class="btn-secondary" onclick="prevStep()">Previous</button>
                <button class="btn-primary" onclick="nextStep()">Next: Rates</button>
            </div>
        </div>

        <div class="wizard-step" id="step-3">
            <h2>💰 Rates & Availability</h2>
            <form>
                <label for="rate">Hourly Rate (USD)</label>
                <input type="number" name="price_rate" id="rate" min="5" required>
            <input type="hidden" name="reset_id" value="<?php echo $resetid ?>">

                <label for="availability">Weekly Availability (Hours)</label>
                <input type="number" name="availability" id="availability" min="1" max="60" required>

                <label>Preferred Project Type</label>
                <div class="radio-group">
                    <input type="radio" id="long-term" name="project_type" value="long-term" required>
                    <label for="long-term">Long-Term Contracts</label><br>
                    <input type="radio" id="short-term" name="project_type" value="short-term">
                    <label for="short-term">Short Gigs/Tasks</label>
                </div>
            </form>
            <div class="btn-group">
                <button class="btn-secondary" onclick="prevStep()">Previous</button>
                <button class="btn-primary" onclick="nextStep()">Next: Review</button>
            </div>
        </div>

        <div class="wizard-step" id="step-4">
            <h2>✅ Almost Done! Review & Submit</h2>
            <p>Before you submit, please ensure all your details are correct. You can always edit them later in your profile.</p>

            <div class="review-summary">
                <p><strong>Name:</strong> <span id="review-name"></span></p>
                <p><strong>Category:</strong> <span id="review-category"></span></p>
                <p><strong>Experience:</strong> <span id="review-experience"></span> years</p>
                <p><strong>Rate:</strong> $<span id="review-rate"></span> / hour</p>
            </div>

            <div class="btn-group">
                <button class="btn-secondary" onclick="prevStep()">Previous</button>
                <button class="btn-finish" onclick="finishWizard()">Finish Setup</button>
            </div>
        </div>

    </div>

    <script>
        function apipost(url, data, onProgress, headers = {}) {
            return new Promise((resolve, reject) => {
                const xhr = new XMLHttpRequest();

                xhr.open('POST', url);

                if (!(data instanceof FormData)) {
                    xhr.setRequestHeader('Content-Type', 'application/json');
                }

                for (const key in headers) {
                    if (headers.hasOwnProperty(key)) {
                        xhr.setRequestHeader(key, headers[key]);
                    }
                }

                xhr.upload.onprogress = (event) => {
                    if (event.lengthComputable) {
                        const percentComplete = (event.loaded / event.total) * 100;
                        onProgress(Math.round(percentComplete));
                    }
                };

                xhr.onload = () => {
                    if (xhr.status >= 200 && xhr.status < 300) {
                        try {
                            resolve(JSON.parse(xhr.responseText));
                        } catch (e) {
                            resolve(xhr.responseText);
                        }
                    } else {
                        reject(new Error(`HTTP error! Status: ${xhr.status} - ${xhr.responseText}`));
                    }
                };

                xhr.onerror = () => {
                    reject(new Error('Network request failed.'));
                };

                xhr.ontimeout = () => {
                    reject(new Error('Request timed out.'));
                };

                const body = data instanceof FormData ? data : JSON.stringify(data);
                xhr.send(body);
            });
        }
        let currentStep = 1;
        const totalSteps = 4;

        document.addEventListener('DOMContentLoaded', () => {
            updateWizard();
        });

        /**
         * Updates the display of the wizard (steps, progress bar).
         */
        function updateWizard() {
            // 1. Update Step Visibility
            document.querySelectorAll('.wizard-step').forEach((stepEl, index) => {
                // Show only the current step
                stepEl.classList.toggle('active', index + 1 === currentStep);
            });

            // 2. Update Progress Steps
            document.querySelectorAll('.progress-steps .step').forEach(stepDot => {
                const stepNum = parseInt(stepDot.getAttribute('data-step'));
                stepDot.classList.toggle('active', stepNum === currentStep);
                // Mark previous steps as completed (optional: you could add a 'completed' class here)
            });

            // 3. Update Progress Bar Width
            const progressWidth = ((currentStep - 1) / (totalSteps - 1)) * 100;
            document.getElementById('progress').style.width = `${progressWidth}%`;

            // 4. Populate Review Step Data
            if (currentStep === totalSteps) {
                populateReviewStep();
            }
        }

        /**
         * Handles validation and moves to the next step.
         */
        function nextStep() {
            const currentStepEl = document.getElementById(`step-${currentStep}`);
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
                updateWizard();
            }
        }

        /**
         * Moves to the previous step.
         */
        function prevStep() {
            if (currentStep > 1) {
                currentStep--;
                updateWizard();
            }
        }

        /**
         * Gathers data from the form fields and populates the review step.
         */
        function populateReviewStep() {
            // Get values from all steps
            const name = document.getElementById('name').value;
            const category = document.getElementById('category').value;
            const experience = document.getElementById('experience').value;
            const rate = document.getElementById('rate').value;
            const bio = document.getElementById('bio').value;

            // Display values in the review summary section
            document.getElementById('review-name').textContent = name || 'N/A';
            document.getElementById('review-category').textContent = category.charAt(0).toUpperCase() + category.slice(1) || 'N/A';
            document.getElementById('review-experience').textContent = experience || 'N/A';
            document.getElementById('review-rate').textContent = rate || 'N/A';

            // Optional: Log all collected data to the console for review
            const allData = {
                name: name,
                category: category,
                experience: experience,
                portfolio: document.getElementById('portfolio').value,
                bio: bio,
                rate: rate,
                availability: document.getElementById('availability').value,
                projectType: document.querySelector('input[name="project-type"]:checked')?.value || 'N/A'
            };
            console.log("Collected Freelancer Data:", allData);
        }


        /**
         * Called when the user clicks 'Finish Setup'.
         */
        function finishWizard() {
            // In a real application, you would send the collected data (e.g., the 'allData' object)
            // to your server using an API call (e.g., fetch() or XMLHttpRequest).

            alert("🎉 Onboarding Complete! Your profile has been submitted for review.");

            // You might redirect the user to their dashboard here
            window.location.href = 'freelancer';
        }
    </script>
</body>

</html>