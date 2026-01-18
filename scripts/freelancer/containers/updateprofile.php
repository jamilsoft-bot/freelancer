<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Account Settings - Update Profile</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
    <style>
        /* Custom Blue/White Theme */
:root {
    --bs-primary: #007bff; /* A nice, standard blue for the theme */
    --bs-light: #f8f9fa; /* Light background */
    --bs-white: #ffffff; /* Card/Body background */
}

body {
    background-color: var(--bs-light); /* Off-white background */
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
}

/* Card Styling */
.card {
    border: none;
    transition: transform 0.3s ease, box-shadow 0.3s ease;
}

.card:hover {
    transform: translateY(-2px);
    box-shadow: 0 0.5rem 1rem rgba(0, 0, 0, 0.15) !important;
}

/* Header Styling */
.card-header {
    background-color: var(--bs-primary) !important;
    color: var(--bs-white) !important;
    border-radius: 0.375rem 0.375rem 0 0 !important;
    border-bottom: 5px solid #0056b3; /* Darker blue line for emphasis */
}

/* Form Control Focus/Validation */
.form-control:focus, .form-select:focus {
    border-color: var(--bs-primary);
    box-shadow: 0 0 0 0.25rem rgba(0, 123, 255, 0.25);
}

/* Primary Button Styling */
.btn-primary {
    background-color: var(--bs-primary);
    border-color: var(--bs-primary);
    transition: background-color 0.2s ease;
}

.btn-primary:hover {
    background-color: #0056b3; /* Darker blue on hover */
    border-color: #0056b3;
}

/* Text Highlights */
.text-primary {
    color: var(--bs-primary) !important;
}

/* HR Line */
hr {
    border-top: 1px solid rgba(0, 123, 255, 0.1);
}
    </style>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
</head>
<body>

<div class="container my-5">
    <div class="row justify-content-center">
        <div class="col-lg-10">
            <div class="card shadow-lg border-0 rounded-3">
                <div class="card-header bg-primary text-white p-4">
                    <h2 class="mb-0"><i class="fas fa-cog me-2"></i> Account Settings</h2>
                    <p class="mb-0">Update your profile information and preferences.</p>
                </div>
                <div class="card-body p-4 p-md-5">
                    <form id="accountSettingsForm">

                        <div id="alertMessage" class="alert d-none" role="alert"></div>

                        <h4 class="mb-4 text-primary border-bottom pb-2">User Credentials & Basics</h4>
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label for="email" class="form-label">Email Address</label>
                                <input type="email" class="form-control" id="email" value="user@example.com" readonly>
                                <div class="form-text">Email cannot be changed here.</div>
                            </div>
                            <div class="col-md-6">
                                <label for="account_type" class="form-label">Account Type</label>
                                <select class="form-select" id="account_type" required>
                                    <option value="">Select Type</option>
                                    <option value="freelancer" selected>Freelancer</option>
                                    <option value="client">Client</option>
                                </select>
                            </div>
                            <div class="col-md-6">
                                <label for="fullname" class="form-label">Full Name</label>
                                <input type="text" class="form-control" id="fullname" value="Jane Doe" required>
                            </div>
                            <div class="col-md-6">
                                <label for="country" class="form-label">Country</label>
                                <select class="form-select" id="country" required>
                                    <option value="">Select Country</option>
                                    <option value="Afghanistan">Afghanistan</option>
    <option value="Albania">Albania</option>
    <option value="Algeria">Algeria</option>
    <option value="Andorra">Andorra</option>
    <option value="Angola">Angola</option>
    <option value="Antigua and Barbuda">Antigua and Barbuda</option>
    <option value="Argentina">Argentina</option>
    <option value="Armenia">Armenia</option>
    <option value="Australia">Australia</option>
    <option value="Austria">Austria</option>
    <option value="Azerbaijan">Azerbaijan</option>
    <option value="Bahamas">Bahamas</option>
    <option value="Bahrain">Bahrain</option>
    <option value="Bangladesh">Bangladesh</option>
    <option value="Barbados">Barbados</option>
    <option value="Belarus">Belarus</option>
    <option value="Belgium">Belgium</option>
    <option value="Belize">Belize</option>
    <option value="Benin">Benin</option>
    <option value="Bhutan">Bhutan</option>
    <option value="Bolivia (Plurinational State of)">Bolivia (Plurinational State of)</option>
    <option value="Bosnia and Herzegovina">Bosnia and Herzegovina</option>
    <option value="Botswana">Botswana</option>
    <option value="Brazil">Brazil</option>
    <option value="Brunei Darussalam">Brunei Darussalam</option>
    <option value="Bulgaria">Bulgaria</option>
    <option value="Burkina Faso">Burkina Faso</option>
    <option value="Burundi">Burundi</option>
    <option value="Cabo Verde">Cabo Verde</option>
    <option value="Cambodia">Cambodia</option>
    <option value="Cameroon">Cameroon</option>
    <option value="Canada">Canada</option>
    <option value="Central African Republic">Central African Republic</option>
    <option value="Chad">Chad</option>
    <option value="Chile">Chile</option>
    <option value="China">China</option>
    <option value="Colombia">Colombia</option>
    <option value="Comoros">Comoros</option>
    <option value="Congo">Congo</option>
    <option value="Congo, Democratic Republic of the">Congo, Democratic Republic of the</option>
    <option value="Costa Rica">Costa Rica</option>
    <option value="Côte d'Ivoire">Côte d'Ivoire</option>
    <option value="Croatia">Croatia</option>
    <option value="Cuba">Cuba</option>
    <option value="Cyprus">Cyprus</option>
    <option value="Czechia">Czechia</option>
    <option value="Denmark">Denmark</option>
    <option value="Djibouti">Djibouti</option>
    <option value="Dominica">Dominica</option>
    <option value="Dominican Republic">Dominican Republic</option>
    <option value="Ecuador">Ecuador</option>
    <option value="Egypt">Egypt</option>
    <option value="El Salvador">El Salvador</option>
    <option value="Equatorial Guinea">Equatorial Guinea</option>
    <option value="Eritrea">Eritrea</option>
    <option value="Estonia">Estonia</option>
    <option value="Eswatini">Eswatini</option>
    <option value="Ethiopia">Ethiopia</option>
    <option value="Fiji">Fiji</option>
    <option value="Finland">Finland</option>
    <option value="France">France</option>
    <option value="Gabon">Gabon</option>
    <option value="Gambia">Gambia</option>
    <option value="Georgia">Georgia</option>
    <option value="Germany">Germany</option>
    <option value="Ghana">Ghana</option>
    <option value="Greece">Greece</option>
    <option value="Grenada">Grenada</option>
    <option value="Guatemala">Guatemala</option>
    <option value="Guinea">Guinea</option>
    <option value="Guinea-Bissau">Guinea-Bissau</option>
    <option value="Guyana">Guyana</option>
    <option value="Haiti">Haiti</option>
    <option value="Honduras">Honduras</option>
    <option value="Hungary">Hungary</option>
    <option value="Iceland">Iceland</option>
    <option value="India">India</option>
    <option value="Indonesia">Indonesia</option>
    <option value="Iran (Islamic Republic of)">Iran (Islamic Republic of)</option>
    <option value="Iraq">Iraq</option>
    <option value="Ireland">Ireland</option>
    <option value="Israel">Israel</option>
    <option value="Italy">Italy</option>
    <option value="Jamaica">Jamaica</option>
    <option value="Japan">Japan</option>
    <option value="Jordan">Jordan</option>
    <option value="Kazakhstan">Kazakhstan</option>
    <option value="Kenya">Kenya</option>
    <option value="Kiribati">Kiribati</option>
    <option value="Korea (Democratic People's Republic of)">Korea (Democratic People's Republic of)</option>
    <option value="Korea, Republic of">Korea, Republic of</option>
    <option value="Kuwait">Kuwait</option>
    <option value="Kyrgyzstan">Kyrgyzstan</option>
    <option value="Lao People's Democratic Republic">Lao People's Democratic Republic</option>
    <option value="Latvia">Latvia</option>
    <option value="Lebanon">Lebanon</option>
    <option value="Lesotho">Lesotho</option>
    <option value="Liberia">Liberia</option>
    <option value="Libya">Libya</option>
    <option value="Liechtenstein">Liechtenstein</option>
    <option value="Lithuania">Lithuania</option>
    <option value="Luxembourg">Luxembourg</option>
    <option value="Madagascar">Madagascar</option>
    <option value="Malawi">Malawi</option>
    <option value="Malaysia">Malaysia</option>
    <option value="Maldives">Maldives</option>
    <option value="Mali">Mali</option>
    <option value="Malta">Malta</option>
    <option value="Marshall Islands">Marshall Islands</option>
    <option value="Mauritania">Mauritania</option>
    <option value="Mauritius">Mauritius</option>
    <option value="Mexico">Mexico</option>
    <option value="Micronesia (Federated States of)">Micronesia (Federated States of)</option>
    <option value="Moldova, Republic of">Moldova, Republic of</option>
    <option value="Monaco">Monaco</option>
    <option value="Mongolia">Mongolia</option>
    <option value="Montenegro">Montenegro</option>
    <option value="Morocco">Morocco</option>
    <option value="Mozambique">Mozambique</option>
    <option value="Myanmar">Myanmar</option>
    <option value="Namibia">Namibia</option>
    <option value="Nauru">Nauru</option>
    <option value="Nepal">Nepal</option>
    <option value="Netherlands">Netherlands</option>
    <option value="New Zealand">New Zealand</option>
    <option value="Nicaragua">Nicaragua</option>
    <option value="Niger">Niger</option>
    <option value="Nigeria">Nigeria</option>
    <option value="North Macedonia">North Macedonia</option>
    <option value="Norway">Norway</option>
    <option value="Oman">Oman</option>
    <option value="Pakistan">Pakistan</option>
    <option value="Palau">Palau</option>
    <option value="Panama">Panama</option>
    <option value="Papua New Guinea">Papua New Guinea</option>
    <option value="Paraguay">Paraguay</option>
    <option value="Peru">Peru</option>
    <option value="Philippines">Philippines</option>
    <option value="Poland">Poland</option>
    <option value="Portugal">Portugal</option>
    <option value="Qatar">Qatar</option>
    <option value="Romania">Romania</option>
    <option value="Russian Federation">Russian Federation</option>
    <option value="Rwanda">Rwanda</option>
    <option value="Saint Kitts and Nevis">Saint Kitts and Nevis</option>
    <option value="Saint Lucia">Saint Lucia</option>
    <option value="Saint Vincent and the Grenadines">Saint Vincent and the Grenadines</option>
    <option value="Samoa">Samoa</option>
    <option value="San Marino">San Marino</option>
    <option value="Sao Tome and Principe">Sao Tome and Principe</option>
    <option value="Saudi Arabia">Saudi Arabia</option>
    <option value="Senegal">Senegal</option>
    <option value="Serbia">Serbia</option>
    <option value="Seychelles">Seychelles</option>
    <option value="Sierra Leone">Sierra Leone</option>
    <option value="Singapore">Singapore</option>
    <option value="Slovakia">Slovakia</option>
    <option value="Slovenia">Slovenia</option>
    <option value="Solomon Islands">Solomon Islands</option>
    <option value="Somalia">Somalia</option>
    <option value="South Africa">South Africa</option>
    <option value="South Sudan">South Sudan</option>
    <option value="Spain">Spain</option>
    <option value="Sri Lanka">Sri Lanka</option>
    <option value="Sudan">Sudan</option>
    <option value="Suriname">Suriname</option>
    <option value="Sweden">Sweden</option>
    <option value="Switzerland">Switzerland</option>
    <option value="Syrian Arab Republic">Syrian Arab Republic</option>
    <option value="Tajikistan">Tajikistan</option>
    <option value="Tanzania, United Republic of">Tanzania, United Republic of</option>
    <option value="Thailand">Thailand</option>
    <option value="Timor-Leste">Timor-Leste</option>
    <option value="Togo">Togo</option>
    <option value="Tonga">Tonga</option>
    <option value="Trinidad and Tobago">Trinidad and Tobago</option>
    <option value="Tunisia">Tunisia</option>
    <option value="Turkey">Turkey</option>
    <option value="Turkmenistan">Turkmenistan</option>
    <option value="Tuvalu">Tuvalu</option>
    <option value="Uganda">Uganda</option>
    <option value="Ukraine">Ukraine</option>
    <option value="United Arab Emirates">United Arab Emirates</option>
    <option value="United Kingdom of Great Britain and Northern Ireland">United Kingdom of Great Britain and Northern Ireland</option>
    <option value="United States of America">United States of America</option>
    <option value="Uruguay">Uruguay</option>
    <option value="Uzbekistan">Uzbekistan</option>
    <option value="Vanuatu">Vanuatu</option>
    <option value="Venezuela (Bolivarian Republic of)">Venezuela (Bolivarian Republic of)</option>
    <option value="Viet Nam">Viet Nam</option>
    <option value="Yemen">Yemen</option>
    <option value="Zambia">Zambia</option>
    <option value="Zimbabwe">Zimbabwe</option>
                                </select>
                            </div>
                            <div class="col-12">
                                <label for="company_name" class="form-label">Company Name (Optional)</label>
                                <input type="text" class="form-control" id="company_name" value="Innovate Solutions Inc.">
                            </div>
                             <div class="col-md-6">
                                <label for="reset_id" class="form-label">Reset ID</label>
                                <input type="text" class="form-control" id="reset_id" value="RST12345" readonly>
                                <div class="form-text">Use this ID for password recovery.</div>
                            </div>
                        </div>

                        <hr class="my-4">

                        <h4 class="mb-4 text-primary border-bottom pb-2">Professional Profile</h4>
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label for="category" class="form-label">Primary Category</label>
                                <select class="form-select" id="category" required>
                                    <option value="">Select Category</option>
                                    <option value="web_dev" selected>Web Development</option>
                                    <option value="graphic_design">Graphic Design</option>
                                    <option value="writing">Content Writing</option>
                                </select>
                            </div>
                            <div class="col-md-6">
                                <label for="year_experience" class="form-label">Years of Experience</label>
                                <input type="number" class="form-control" id="year_experience" min="0" max="50" value="5" required>
                            </div>
                            <div class="col-12">
                                <label for="bio" class="form-label">Short Bio</label>
                                <textarea class="form-control" id="bio" rows="3" required>Experienced full-stack developer specializing in modern JavaScript frameworks and scalable backend solutions.</textarea>
                                <div class="form-text">Max 500 characters.</div>
                            </div>
                            <div class="col-12">
                                <label for="portfolio" class="form-label">Portfolio Link/Description</label>
                                <textarea class="form-control" id="portfolio" rows="4">My portfolio can be viewed at https://jane-doe-portfolio.com. Key projects include a real-time chat application and an e-commerce platform built with React.</textarea>
                            </div>
                        </div>

                        <hr class="my-4">

                        <h4 class="mb-4 text-primary border-bottom pb-2">Rate & Availability</h4>
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label for="price_rate" class="form-label">Hourly Price Rate (USD)</label>
                                <div class="input-group">
                                    <span class="input-group-text">$</span>
                                    <input type="number" class="form-control" id="price_rate" step="0.01" value="75.00" required>
                                    <span class="input-group-text">/hr</span>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <label for="availability" class="form-label">Current Availability</label>
                                <select class="form-select" id="availability" required>
                                    <option value="full_time" selected>Full-Time (40+ hrs/week)</option>
                                    <option value="part_time">Part-Time (10-20 hrs/week)</option>
                                    <option value="limited">Limited (1-5 hrs/week)</option>
                                </select>
                            </div>
                        </div>

                        <hr class="my-4">

                        <h4 class="mb-4 text-primary border-bottom pb-2">Project Preferences</h4>
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label for="project_type" class="form-label">Preferred Project Type</label>
                                <input type="text" class="form-control" id="project_type" value="Fixed-Price Contracts" required>
                            </div>
                            <div class="col-md-6">
                                <label for="industry" class="form-label">Preferred Industry</label>
                                <input type="text" class="form-control" id="industry" value="Fintech, E-commerce" required>
                            </div>
                            <div class="col-md-6">
                                <label for="commitment" class="form-label">Commitment Length</label>
                                <input type="text" class="form-control" id="commitment" value="6 months+" required>
                            </div>
                            <div class="col-md-6">
                                <label for="budget" class="form-label">Minimum Project Budget (USD)</label>
                                <div class="input-group">
                                    <span class="input-group-text">$</span>
                                    <input type="number" class="form-control" id="budget" value="5000" required>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <label for="start_date" class="form-label">Earliest Start Date</label>
                                <input type="date" class="form-control" id="start_date" value="2025-12-15" required>
                            </div>
                            <div class="col-12">
                                <label for="description" class="form-label">Additional Project Notes/Description</label>
                                <textarea class="form-control" id="description" rows="3">I prefer projects with well-defined scopes and clear communication expectations.</textarea>
                            </div>
                        </div>

                        <div class="d-grid mt-5">
                            <button type="submit" class="btn btn-primary btn-lg" id="submitBtn">
                                <span class="spinner-border spinner-border-sm me-2 d-none" role="status" aria-hidden="true" id="loadingSpinner"></span>
                                Save Changes
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script src="script.js"></script>
<script>
    document.addEventListener('DOMContentLoaded', function() {
    const form = document.getElementById('accountSettingsForm');
    const submitBtn = document.getElementById('submitBtn');
    const loadingSpinner = document.getElementById('loadingSpinner');
    const alertMessage = document.getElementById('alertMessage');

    form.addEventListener('submit', function(event) {
        event.preventDefault(); // Stop the default form submission

        // Clear previous messages
        alertMessage.classList.add('d-none');
        alertMessage.textContent = '';
        alertMessage.classList.remove('alert-success', 'alert-danger');

        // Check form validity (Bootstrap validation)
        if (!form.checkValidity()) {
            event.stopPropagation();
            form.classList.add('was-validated');
            return;
        }

        // 1. Show Loading State
        submitBtn.disabled = true;
        submitBtn.textContent = '';
        loadingSpinner.classList.remove('d-none');
        submitBtn.appendChild(document.createTextNode('Saving...'));


        // 2. Gather Form Data
        const formData = new FormData(form);
        const data = {};
        formData.forEach((value, key) => {
            data[key] = value;
        });

        // Add the fields not captured by FormData directly (e.g., readonly fields)
        data.email = document.getElementById('email').value;
        data.reset_id = document.getElementById('reset_id').value;


        // 3. AJAX Simulation (Replace this with your actual fetch or XMLHttpRequest)
        console.log('Sending data to server:', data);

        // Simulate a network request delay
        setTimeout(() => {
            // Simulate a successful response from the server
            const isSuccess = Math.random() > 0.1; // 90% chance of success

            // 4. Handle Response
            loadingSpinner.classList.add('d-none');
            submitBtn.textContent = 'Save Changes';
            submitBtn.disabled = false;


            if (isSuccess) {
                alertMessage.textContent = '✅ Profile updated successfully! Changes are now live.';
                alertMessage.classList.add('alert-success');
            } else {
                alertMessage.textContent = '❌ Error updating profile. Please check your network and try again.';
                alertMessage.classList.add('alert-danger');
            }

            // Show the alert message
            alertMessage.classList.remove('d-none');
            // Scroll to the top to show the alert
            window.scrollTo({ top: 0, behavior: 'smooth' });

        }, 2000); // 2-second delay
    });

    // Optional: Add basic client-side validation for form fields on input
    form.querySelectorAll('.form-control, .form-select').forEach(field => {
        field.addEventListener('input', function() {
            if (field.checkValidity()) {
                field.classList.remove('is-invalid');
                field.classList.add('is-valid');
            } else {
                field.classList.remove('is-valid');
                field.classList.add('is-invalid');
            }
        });
    });
});
</script>
</body>
</html>