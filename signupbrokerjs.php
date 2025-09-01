<script>
// signupbrokerjs.php
// Redirect to claiminvite.php
function claimInvitePage() {
    window.location.href = 'claiminvite.php';
}

// Set programme title from PHP
const programmeTitle = '<?php echo addslashes($programme); ?>';
if (programmeTitle) {
    document.getElementById('programmetitle').textContent = programmeTitle;
} else {
    document.getElementById('programmetitle').textContent = 'the selected';
}

// Redirect to Exness referral link
function exnessReferalLink() {
    window.open('https://one.exnesstrack.org/a/wik5uchj4j', '_blank');
}

// Toggle between broker referral and sign-in pages
function brokerReferralPage() {
    const brokerReferalPage = document.getElementById('brokerreferalpage');
    const signInBroker = document.getElementById('signinbrokerpage');
    if (brokerReferalPage && signInBroker) {
        brokerReferalPage.style.display = brokerReferalPage.style.display === 'none' ? 'block' : 'none';
        signInBroker.style.display = signInBroker.style.display === 'none' ? 'block' : 'none';
    } else {
        console.error('Broker pages not found');
    }
}

// Update server suggestions based on selected broker
function updateServerOptions() {
    const brokerSelect = document.getElementById('broker-select');
    const serverInput = document.getElementById('server-input');
    const serverSuggestions = document.getElementById('server-suggestions');

    // Clear previous input value and suggestions
    serverInput.value = '';
    serverSuggestions.innerHTML = '';
    serverSuggestions.style.display = 'none';

    const servers = {
        exness: [
            'Exness-MT5Real',
            'Exness-MT5Real2',
            'Exness-MT5Real3',
            'Exness-MT5Real4',
            'Exness-MT5Real5',
            'Exness-MT5Real6',
            'Exness-MT5Real7',
            'Exness-MT5Real8',
            'Exness-MT5Real9',
            'Exness-MT5Real10',
            'Exness-MT5Real11',
            'Exness-MT5Real12',
            'Exness-MT5Real15'
        ],
        assexmarkets: [
            'AssexMarkets-MT5Live',
            'AssexMarkets-MT5Live2',
            'AssexMarkets-MT5Live3',
            'AssexMarkets-MT5Live4'
        ],
        deriv: [
            'Deriv-Server',
            'Deriv-Server-02',
            'Deriv-Server-03',
            'DerivSVG-Server',
            'DerivSVG-Server-02',
            'DerivSVG-Server-03',
            'DerivFX-Server',
            'DerivFX-Server-02',
            'DerivFX-Server-03'
        ],
        fundednext: [
            'FundedNext-Server',
            'FundedNext-Server 2',
            'FundedNext-Server 3',
            'FundedNext-Server 4',
            'FundedNext-Live'
        ]
    };

    const selectedBroker = brokerSelect.value;
    if (selectedBroker && servers[selectedBroker]) {
        // Store the full list of servers for filtering
        serverInput.dataset.servers = JSON.stringify(servers[selectedBroker]);
        // Initially show all suggestions
        updateSuggestions(servers[selectedBroker]);
    }
}

// Update suggestions based on input value
function updateSuggestions(serverList) {
    const serverInput = document.getElementById('server-input');
    const serverSuggestions = document.getElementById('server-suggestions');
    const inputValue = serverInput.value.toLowerCase().trim();

    serverSuggestions.innerHTML = '';
    const filteredServers = inputValue.length === 0 ? serverList : serverList.filter(server => server.toLowerCase().includes(inputValue));
    filteredServers.forEach(server => {
        const suggestionItem = document.createElement('div');
        suggestionItem.classList.add('suggestion-item');
        suggestionItem.textContent = server;
        suggestionItem.addEventListener('click', () => {
            serverInput.value = server; // Set the input value to the clicked suggestion
            serverSuggestions.innerHTML = ''; // Clear suggestions
            serverSuggestions.style.display = 'none'; // Hide dropdown
        });
        serverSuggestions.appendChild(suggestionItem);
    });
    serverSuggestions.style.display = filteredServers.length > 0 ? 'block' : 'none';
}

// Handle server input events
document.addEventListener('DOMContentLoaded', () => {
    const serverInput = document.getElementById('server-input');
    const serverSuggestions = document.getElementById('server-suggestions');
    const brokerSelect = document.getElementById('broker-select');

    if (serverInput && serverSuggestions && brokerSelect) {
        // Show suggestions on input focus
        serverInput.addEventListener('focus', () => {
            const servers = serverInput.dataset.servers ? JSON.parse(serverInput.dataset.servers) : [];
            if (servers.length > 0) {
                updateSuggestions(servers);
            }
        });

        // Filter suggestions on input
        serverInput.addEventListener('input', () => {
            const servers = serverInput.dataset.servers ? JSON.parse(serverInput.dataset.servers) : [];
            updateSuggestions(servers);
        });

        // Hide suggestions when clicking outside
        document.addEventListener('click', (e) => {
            if (!serverInput.contains(e.target) && !serverSuggestions.contains(e.target)) {
                serverSuggestions.style.display = 'none';
            }
        });
    } else {
        console.error('Required elements not found');
    }
});

// Show popup to confirm credentials
function showPopup() {
    const broker = document.getElementById('broker-select').value;
    const server = document.getElementById('server-input').value.trim();
    const login = document.getElementById('login-input').value;
    const password = document.getElementById('password-input').value;

    if (!broker || !server || !login || !password) {
        showAlert('Please fill in all fields.');
        return;
    }

    // Sanitize inputs for display to prevent XSS
    const sanitizedBroker = broker.replace(/[<>&;]/g, '');
    const sanitizedServer = server.replace(/[<>&;]/g, '');
    const sanitizedLogin = login.replace(/[<>&;]/g, '');

    document.getElementById('popup-credentials').innerHTML = `
        <strong>Broker:</strong> ${sanitizedBroker}<br>
        <strong>Server:</strong> ${sanitizedServer}<br>
        <strong>Login:</strong> ${sanitizedLogin}<br>
        <strong>Password:</strong> [Hidden for security]
    `;

    const popupOverlay = document.getElementById('popup-overlay');
    const popupContent = document.getElementById('popup-content');
    popupOverlay.style.display = 'flex';
    setTimeout(() => {
        popupContent.classList.remove('hide');
        popupContent.classList.add('show');
    }, 10);
}

// Close popup with zoom-out effect
function closePopup() {
    const popupContent = document.getElementById('popup-content');
    popupContent.classList.remove('show');
    popupContent.classList.add('hide');
    setTimeout(() => {
        document.getElementById('popup-overlay').style.display = 'none';
    }, 300);
}

// Submit credentials via AJAX
function submitCredentials() {
    const broker = document.getElementById('broker-select').value;
    const server = document.getElementById('server-input').value.trim();
    const login = document.getElementById('login-input').value;
    const password = document.getElementById('password-input').value;
    const programme = '<?php echo addslashes($programme); ?>';
    const subaccount_id = '<?php echo isset($_SESSION['subaccount_id']) ? addslashes($_SESSION['subaccount_id']) : ''; ?>';
    const broker_account_type = '<?php echo isset($_SESSION['subaccount_id']) ? 'subaccount' : 'main_account'; ?>';

    const validProgrammes = ['Bouncestream', 'Momentum', 'Baseflow', 'Marketwave', 'Counterforce', 'Outstream'];
    if (!broker || !server || !login || !password || !programme || !validProgrammes.includes(programme)) {
        console.error('Validation failed:', { broker, server, login, password, programme });
        showAlert('Please fill in all fields and ensure a valid programme is selected.');
        return;
    }

    const submitButton = document.getElementById('submit-credentials-btn');
    const confirmButton = document.getElementById('confirm-submit-btn');
    submitButton.disabled = true;
    confirmButton.disabled = true;

    const formData = new FormData();
    formData.append('action', 'submit_credentials');
    formData.append('broker', broker);
    formData.append('server', server);
    formData.append('login', login);
    formData.append('password', password);
    formData.append('programme', programme);
    formData.append('subaccount_id', subaccount_id);
    formData.append('broker_account_type', broker_account_type);

    // Log FormData contents for debugging
    console.log('Submitting credentials for programme:', programme);
    console.log('FormData contents:');
    for (const [key, value] of formData.entries()) {
        console.log(`${key}: ${value}`);
    }

    fetch('signupbroker.php', {
        method: 'POST',
        body: formData
    })
    .then(response => {
        console.log('Response status:', response.status);
        console.log('Response headers:', [...response.headers.entries()]);
        return response.text().then(text => {
            console.log('Raw server response:', text);
            if (!response.ok) {
                throw new Error(`HTTP error! Status: ${response.status}, Response: ${text.substring(0, 200)}...`);
            }
            try {
                return JSON.parse(text);
            } catch (e) {
                throw new Error(`Failed to parse JSON: ${e.message}, Response: ${text.substring(0, 200)}...`);
            }
        });
    })
    .then(data => {
        console.log('Parsed server response:', data);
        showAlert(data.message);
        if (data.success) {
            setTimeout(() => {
                window.location.href = 'claiminvite.php?success=credentials_submitted';
            }, 3000);
        } else {
            submitButton.disabled = false;
            confirmButton.disabled = false;
        }
    })
    .catch(error => {
        console.error('Error submitting credentials:', error);
        showAlert('An error occurred while submitting credentials: ' + error.message);
        submitButton.disabled = false;
        confirmButton.disabled = false;
    });
}

// Handle success/error query parameters
const urlParams = new URLSearchParams(window.location.search);
if (urlParams.get('success') === 'interest_submitted') {
    const action = urlParams.get('action');
    if (action === 'interested') {
        showAlert('You have submitted interest, connect your broker account.');
    }
    window.history.replaceState({}, document.title, window.location.pathname + `?programme=${encodeURIComponent(programmeTitle)}`);
} else if (urlParams.get('error')) {
    showAlert(decodeURIComponent(urlParams.get('error')));
    window.history.replaceState({}, document.title, window.location.pathname + `?programme=${encodeURIComponent(programmeTitle)}`);
}
</script>