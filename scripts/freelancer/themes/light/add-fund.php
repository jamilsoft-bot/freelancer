<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Deposit Wizard - Secure Funding</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
    <style>
        /* Custom Blue/White Theme */
:root {
    --bs-primary: #007bff; /* Standard Blue */
    --bs-secondary: #6c757d;
    --bs-light: #f8f9fa; /* Off-white background */
    --bs-white: #ffffff; /* Card background */
    --blue-dark: #0056b3;
}

body {
    background-color: var(--bs-light);
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
}

/* Card Styling */
.card {
    border: none;
    box-shadow: 0 0.5rem 1rem rgba(0, 0, 0, 0.1);
}

.card-header {
    background-color: var(--bs-primary) !important;
    color: var(--bs-white) !important;
    border-radius: 0.375rem 0.375rem 0 0 !important;
}

/* Form Control Focus */
.form-control:focus, .form-select:focus {
    border-color: var(--bs-primary);
    box-shadow: 0 0 0 0.25rem rgba(0, 123, 255, 0.25);
}

/* Progress Bar Customization */
.progress {
    height: 10px;
    border-radius: 5px;
}

.progress-bar {
    background-color: var(--bs-primary);
    transition: width 0.6s ease;
}

.progress-container {
    position: relative;
    padding-top: 30px;
}

.progress-labels {
    display: flex;
    justify-content: space-between;
    position: absolute;
    top: 0;
    width: 100%;
}

.step-label {
    font-size: 0.85rem;
    font-weight: bold;
    color: var(--bs-secondary);
    width: 33.33%;
    text-align: center;
    position: relative;
    cursor: default;
}

.step-label.active {
    color: var(--bs-primary);
}

.step-label::before {
    content: '';
    display: block;
    width: 20px;
    height: 20px;
    background: var(--bs-light);
    border: 3px solid var(--bs-secondary);
    border-radius: 50%;
    position: absolute;
    top: -25px;
    left: 50%;
    transform: translateX(-50%);
    z-index: 10;
}

.step-label.active::before {
    background: var(--bs-primary);
    border-color: var(--blue-dark);
}

/* Step 2 Summary Box */
.summary-box {
    background-color: var(--bs-light);
    border: 1px solid rgba(0, 123, 255, 0.15);
}

.list-unstyled li {
    font-size: 1.1rem;
}
    </style>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
</head>
<body>

<div class="container my-5">
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="card shadow-lg border-0 rounded-3">
                <div class="card-header bg-primary text-white p-4">
                    <h2 class="mb-0"><i class="fas fa-wallet me-2"></i> Secure Deposit Wizard</h2>
                    <p class="mb-0">Fund your account in three simple steps.</p>
                </div>
                <div class="card-body p-4 p-md-5">

                    <div class="progress-container mb-5">
                        <div class="progress" role="progressbar" aria-label="Deposit Progress" aria-valuenow="33" aria-valuemin="0" aria-valuemax="100">
                            <div class="progress-bar" id="progressBar" style="width: 33%"></div>
                        </div>
                        <div class="progress-labels">
                            <span class="step-label active" data-step="1"><i class="fas fa-hand-holding-usd"></i> Amount</span>
                            <span class="step-label" data-step="2"><i class="fas fa-check-circle"></i> Review</span>
                            <span class="step-label" data-step="3"><i class="fas fa-clipboard-check"></i> Complete</span>
                        </div>
                    </div>

                    <form id="depositWizardForm">
                        <div id="step-1" class="wizard-step">
                            <h4 class="mb-4 text-primary">Step 1: Method & Amount</h4>
                            
                            <div class="mb-3">
                                <label for="depositMethod" class="form-label">Select Deposit Method</label>
                                <select class="form-select form-select-lg" id="depositMethod" required>
                                    <option value="" disabled selected>Choose a method...</option>
                                    <option value="credit_card"><i class="fas fa-credit-card"></i> Credit/Debit Card</option>
                                    <option value="bank_transfer"><i class="fas fa-university"></i> Bank Transfer</option>
                                    <option value="paypal"><i class="fab fa-paypal"></i> PayPal</option>
                                </select>
                                <div class="form-text">Note: Minimum deposit is $10.</div>
                            </div>

                            <div class="mb-5">
                                <label for="depositAmount" class="form-label">Deposit Amount (USD)</label>
                                <div class="input-group input-group-lg">
                                    <span class="input-group-text">$</span>
                                    <input type="number" class="form-control" id="depositAmount" min="10" step="0.01" placeholder="e.g., 500.00" required>
                                </div>
                                <div class="invalid-feedback">
                                    Please enter a valid amount (minimum $10).
                                </div>
                            </div>

                            <div class="d-grid">
                                <button type="button" class="btn btn-primary btn-lg" onclick="nextStep()">
                                    Continue to Review <i class="fas fa-arrow-right ms-2"></i>
                                </button>
                            </div>
                        </div>

                        <div id="step-2" class="wizard-step d-none">
                            <h4 class="mb-4 text-primary">Step 2: Confirm Details</h4>

                            <div class="summary-box p-4 rounded-3 mb-4">
                                <h5 class="mb-3 text-primary">Transaction Summary</h5>
                                <ul class="list-unstyled">
                                    <li class="d-flex justify-content-between py-2 border-bottom">
                                        <span>Deposit Method:</span>
                                        <strong id="summaryMethod"></strong>
                                    </li>
                                    <li class="d-flex justify-content-between py-2 border-bottom">
                                        <span>Deposit Amount:</span>
                                        <strong id="summaryAmount"></strong>
                                    </li>
                                    <li class="d-flex justify-content-between py-2 border-bottom">
                                        <span>Processing Fee (1.5%):</span>
                                        <strong id="summaryFee" class="text-danger"></strong>
                                    </li>
                                    <li class="d-flex justify-content-between py-2 fw-bold fs-5">
                                        <span>Total Credited:</span>
                                        <strong id="summaryTotalCredited" class="text-success"></strong>
                                    </li>
                                </ul>
                            </div>

                            <div class="form-check mb-5">
                                <input class="form-check-input" type="checkbox" value="" id="confirmTerms" required>
                                <label class="form-check-label" for="confirmTerms">
                                    I confirm these details and agree to the <a href="#" class="text-primary fw-bold">Terms & Conditions</a>.
                                </label>
                                <div class="invalid-feedback">You must confirm the details.</div>
                            </div>

                            <div class="d-flex justify-content-between">
                                <button type="button" class="btn btn-outline-secondary" onclick="prevStep()">
                                    <i class="fas fa-arrow-left me-2"></i> Back
                                </button>
                                <button type="submit" class="btn btn-success btn-lg" id="confirmDepositBtn">
                                    <i class="fas fa-lock me-2"></i> Confirm & Process Deposit
                                </button>
                            </div>
                        </div>

                        <div id="step-3" class="wizard-step d-none text-center">
                            <h4 class="mb-5 text-primary">Step 3: Transaction Status</h4>

                            <div id="processing" class="mb-5">
                                <div class="spinner-border text-primary mb-3" role="status" style="width: 3rem; height: 3rem;">
                                    <span class="visually-hidden">Loading...</span>
                                </div>
                                <p class="lead text-secondary">Processing your secure transaction...</p>
                                <p class="small text-muted">Do not close this window.</p>
                            </div>

                            <div id="confirmation" class="d-none">
                                <i class="fas fa-check-circle text-success mb-3" style="font-size: 4rem;"></i>
                                <h3 class="text-success mb-3">Deposit Successful!</h3>
                                <p class="lead">Your account has been credited with <strong id="creditedAmountFinal"></strong>.</p>
                                <p>Transaction ID: <span id="transactionId" class="fw-bold text-primary"></span></p>
                                <div class="mt-4">
                                    <a href="/" class="btn btn-outline-primary">Go to Dashboard</a>
                                </div>
                            </div>

                            <div id="failure" class="d-none">
                                <i class="fas fa-times-circle text-danger mb-3" style="font-size: 4rem;"></i>
                                <h3 class="text-danger mb-3">Transaction Failed</h3>
                                <p class="lead">There was an issue processing your payment.</p>
                                <p>Error: <span id="errorMessage" class="fw-bold text-danger">Payment gateway declined the transaction.</span></p>
                                <div class="mt-4">
                                    <button type="button" class="btn btn-danger" onclick="prevStep()">Try Again</button>
                                </div>
                            </div>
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
    let currentStep = 1;
const totalSteps = 3;
const FEE_RATE = 0.015; // 1.5% fee

// Function to update the UI based on the current step
function updateWizardUI() {
    // 1. Hide all steps
    document.querySelectorAll('.wizard-step').forEach(step => {
        step.classList.add('d-none');
    });

    // 2. Show current step
    document.getElementById(`step-${currentStep}`).classList.remove('d-none');

    // 3. Update progress bar
    const progressWidth = (currentStep - 1) / (totalSteps - 1) * 100;
    document.getElementById('progressBar').style.width = `${progressWidth}%`;

    // 4. Update step labels
    document.querySelectorAll('.step-label').forEach(label => {
        const stepNum = parseInt(label.getAttribute('data-step'));
        if (stepNum <= currentStep) {
            label.classList.add('active');
        } else {
            label.classList.remove('active');
        }
    });

    // Reset validation styles
    document.getElementById('depositWizardForm').classList.remove('was-validated');
}

// Function to calculate fees and update Step 2 summary
function updateSummary() {
    const amountInput = document.getElementById('depositAmount');
    const methodSelect = document.getElementById('depositMethod');

    const depositAmount = parseFloat(amountInput.value);
    const methodText = methodSelect.options[methodSelect.selectedIndex].text;

    if (isNaN(depositAmount) || depositAmount < 10) return;

    const fee = depositAmount * FEE_RATE;
    const totalCredited = depositAmount - fee;

    document.getElementById('summaryMethod').textContent = methodText;
    document.getElementById('summaryAmount').textContent = `$${depositAmount.toFixed(2)}`;
    document.getElementById('summaryFee').textContent = `$${fee.toFixed(2)}`;
    document.getElementById('summaryTotalCredited').textContent = `$${totalCredited.toFixed(2)}`;
}

// Function to move to the next step
window.nextStep = function() {
    const form = document.getElementById('depositWizardForm');

    // Check validation only for Step 1 fields
    if (currentStep === 1) {
        const amount = document.getElementById('depositAmount');
        const method = document.getElementById('depositMethod');
        
        if (amount.checkValidity() && method.checkValidity()) {
            form.classList.remove('was-validated');
            updateSummary();
            currentStep = 2;
            updateWizardUI();
        } else {
            form.classList.add('was-validated');
        }
    }
};

// Function to move to the previous step
window.prevStep = function() {
    if (currentStep > 1 && currentStep < totalSteps) {
        currentStep--;
        updateWizardUI();
    } else if (currentStep === totalSteps) {
        // If coming back from failure in Step 3, go to Step 2
        currentStep = 2;
        // Hide Step 3 results
        document.getElementById('processing').classList.remove('d-none');
        document.getElementById('confirmation').classList.add('d-none');
        document.getElementById('failure').classList.add('d-none');
        updateWizardUI();
    }
};

// Function to simulate AJAX submission
function submitDeposit(event) {
    event.preventDefault(); // Stop form submission for Step 2

    const form = document.getElementById('depositWizardForm');
    const confirmTerms = document.getElementById('confirmTerms');

    // Check validation for Step 2
    if (!confirmTerms.checked) {
        form.classList.add('was-validated');
        return;
    }
    form.classList.remove('was-validated');

    // Move to Step 3 (Processing)
    currentStep = 3;
    updateWizardUI();

    // Hide confirmation/failure until result is known
    document.getElementById('confirmation').classList.add('d-none');
    document.getElementById('failure').classList.add('d-none');
    document.getElementById('processing').classList.remove('d-none');

    // Gather data for AJAX call (Simulation)
    const depositAmount = parseFloat(document.getElementById('depositAmount').value);
    const fee = depositAmount * FEE_RATE;
    const totalCredited = depositAmount - fee;
    const depositMethod = document.getElementById('depositMethod').value;
    
    const depositData = {
        amount: depositAmount.toFixed(2),
        method: depositMethod,
        total_credit: totalCredited.toFixed(2)
        // In a real app, you would include user_id, token, etc.
    };

    console.log('AJAX Simulation: Sending Deposit Request...', depositData);

    // Simulate Network Delay (2-3 seconds)
    setTimeout(() => {
        // --- START AJAX SUCCESS/FAILURE HANDLER (Real code would fetch() here) ---
        const isSuccessful = Math.random() > 0.2; // 80% chance of success
        
        document.getElementById('processing').classList.add('d-none');

        if (isSuccessful) {
            // SUCCESS
            const transactionId = 'TX' + Math.floor(Math.random() * 1000000);
            
            document.getElementById('creditedAmountFinal').textContent = `$${totalCredited.toFixed(2)}`;
            document.getElementById('transactionId').textContent = transactionId;
            document.getElementById('confirmation').classList.remove('d-none');
            
            console.log('AJAX Success: Transaction complete.');

        } else {
            // FAILURE
            document.getElementById('failure').classList.remove('d-none');
            // Update error message based on simulated backend response
            document.getElementById('errorMessage').textContent = 'Error code 400: Insufficient funds or card validation failed.';

            console.error('AJAX Failure: Transaction failed.');
        }

        // --- END AJAX SUCCESS/FAILURE HANDLER ---
        
    }, 2500); 
}

// Event Listeners
document.addEventListener('DOMContentLoaded', function() {
    updateWizardUI();
    document.getElementById('depositWizardForm').addEventListener('submit', submitDeposit);
});
</script>
</body>
</html>