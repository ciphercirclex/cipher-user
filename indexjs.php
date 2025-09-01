<script>
// Warning Navigation Functionality
const warningNotificationsContainer = document.querySelector('.warning-notification-container');
const programmeContainer = document.querySelector('.programme-container');
const totalReturnsElement = document.getElementById('totalreturns');
const portfolioClaimDiv = document.querySelector('.portfolio-claim-div');
const yourProgrammes = document.querySelector('.yourprogrammes');

function updateWarningDisplay() {
    const warningNotifications = document.querySelectorAll('.warning-notification');
    const navLeftBtn = document.querySelector('.warning-nav-left');
    const navRightBtn = document.querySelector('.warning-nav-right');
    let currentWarningIndex = 0;

    if (warningNotifications.length > 0) {
        warningNotifications.forEach((warning, index) => {
            warning.style.display = index === currentWarningIndex ? 'flex' : 'none';
        });
        if (navLeftBtn && navRightBtn) {
            navLeftBtn.disabled = currentWarningIndex === 0;
            navRightBtn.disabled = currentWarningIndex === warningNotifications.length - 1;

            navRightBtn.onclick = () => {
                if (currentWarningIndex < warningNotifications.length - 1) {
                    currentWarningIndex++;
                    warningNotifications.forEach((warning, index) => {
                        warning.style.display = index === currentWarningIndex ? 'flex' : 'none';
                    });
                    navLeftBtn.disabled = currentWarningIndex === 0;
                    navRightBtn.disabled = currentWarningIndex === warningNotifications.length - 1;
                    console.log('Navigated to next warning:', currentWarningIndex);
                }
            };

            navLeftBtn.onclick = () => {
                if (currentWarningIndex > 0) {
                    currentWarningIndex--;
                    warningNotifications.forEach((warning, index) => {
                        warning.style.display = index === currentWarningIndex ? 'flex' : 'none';
                    });
                    navLeftBtn.disabled = currentWarningIndex === 0;
                    navRightBtn.disabled = currentWarningIndex === warningNotifications.length - 1;
                    console.log('Navigated to previous warning:', currentWarningIndex);
                }
            };
        }
    }
}

// Function to fetch programme data
function fetchProgrammeData() {
    console.log('Fetching programme data...');
    fetch('indexfetch.php', {
        method: 'GET',
        headers: {
            'Content-Type': 'application/json'
        }
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            console.log('Programme data fetched:', data.data);
            updateProgrammeUI(data.data);
        } else {
            console.error('Error fetching programme data:', data.error);
            showAlert('Failed to update programme data: ' + data.error);
        }
    })
    .catch(error => {
        console.error('Fetch error:', error);
        showAlert('Error fetching programme data. Please try again later.');
    });
}

// Function to update the UI with fetched data
function updateProgrammeUI(data) {
    // Update total returns
    totalReturnsElement.textContent = Number(data.total_returns).toFixed(2);

    // Update programme list
    const programmeHtml = data.programmes.length === 0 
        ? '<div class="yourprogrammes"><p>No Active programmes</p></div>'
        : '<div class="yourprogrammes"><p>Your programmes</p></div>';

    let programmesHtml = '';
    if (!data.has_suspended && data.programmes.length > 0) {
        data.programmes.forEach(prog => {
            const isLowBalance = (prog.initial_balance < 100 && '<?php echo $_SESSION['user_rank']; ?>' === 'regular') || 
                                 (prog.initial_balance < 19 && '<?php echo $_SESSION['user_rank']; ?>' === 'unique');
            const isNoneCategory = !prog.category || prog.category.toLowerCase() === 'none';

            programmesHtml += `
                <div class="programme-div">
                    <div class="program-name-icon">
                        <p class="program-name">
                            <span class="program-icon">${prog.icon}</span>
                            <span class="program-name">${prog.name}</span>
                        </p>
                        <p class="program-icon" style="display: ${isNoneCategory || isLowBalance ? 'none' : 'block'}">
                            <button onclick="location.href='dashboardprogramme_analyticsview.php?programme=${encodeURIComponent(prog.name)}${prog.subaccount_id ? '&subaccount_id=' + encodeURIComponent(prog.subaccount_id) : ''}'">
                                <i class="fa-solid fa-arrow-right"></i>
                            </button>
                        </p>
                    </div>
                    <div class="programme-stat">
                        ${isNoneCategory ? `
                            <div class="programme-total-pnl">
                                <button class="setup-btn" data-programme="${prog.name}" data-subaccount-id="${prog.subaccount_id || ''}" 
                                        onclick="location.href='setup.php?programme=${encodeURIComponent(prog.name)}${prog.subaccount_id ? '&subaccount_id=' + encodeURIComponent(prog.subaccount_id) : ''}'">
                                    Setup
                                </button>
                            </div>
                        ` : isLowBalance ? `
                            <div class="programme-total-pnl">
                                <button class="setup-btn" data-programme="${prog.name}" data-subaccount-id="${prog.subaccount_id || ''}" 
                                        onclick="location.href='deposit.php?programme=${encodeURIComponent(prog.name)}${prog.subaccount_id ? '&subaccount_id=' + encodeURIComponent(prog.subaccount_id) : ''}'">
                                    Make Deposit
                                </button>
                            </div>
                        ` : `
                            <div class="programme-total-pnl">
                                <div>
                                    <p class="pnl"><span>$</span><span>${Number(prog.pnl).toFixed(2)}</span></p>
                                    <p>Total PnL</p>
                                </div>
                            </div>
                            <div class="programme-total-pnl roi">
                                <div>
                                    <p class="pnl"><span>${Number(prog.roi).toFixed(2)}</span><span>%</span></p>
                                    <p>ROI</p>
                                </div>
                            </div>
                        `}
                    </div>
                </div>
            `;
        });
    }
    programmeContainer.innerHTML = programmeHtml + programmesHtml;

    // Update claim programme section
    const claimProgrammeHtml = data.programmes.length === 0 ? `
        <div class="claim-programme-div">
            <div class="claim-program-icon-text">
                <div class="claim-programicon-div"><p>📊</p></div>
                <div class="claim-programtext-div">
                    <p class="claim-programtext-join">Join our exclusive programme today and secure your future returns!</p>
                    <p class="claim-programtext-claim">Claim your invite</p>
                </div>
            </div>
            <div class="claim-programarrow-div">
                <p><button onclick="location.href='claiminvite.php'"><i class="fa-solid fa-chevron-right"></i></button></p>
            </div>
        </div>
    ` : '';
    
    // Update warnings
    let warningsHtml = '';
    if (data.warnings.length > 0) {
        warningsHtml = data.warnings.map((warning, index) => {
            const warningClass = warning.message.includes('disabled') ? 'disabled' :
                               warning.message.includes('suspended') ? 'suspended' :
                               warning.message.includes('paused') ? 'paused' : 'other';
            return `
                <div class="warning-notification" data-index="${index}" style="display: ${index === 0 ? 'flex' : 'none'}">
                    <div class="warning-icon">
                        <p class="warning-warning ${warningClass}"><i class="${warning.icon}"></i></p>
                    </div>
                    <div class="warning-content">
                        <h2>${warning.message}</h2>
                        <p>${warning.sub_message}</p>
                    </div>
                    ${warning.button_text ? `
                        <button class="warning-view-btn" onclick="location.href='${warning.button_url}'">${warning.button_text}</button>
                    ` : ''}
                </div>
            `;
        }).join('');
        if (data.warnings.length > 1) {
            warningsHtml += `
                <div class="warning-navigation">
                    <button class="warning-nav-btn warning-nav-left" disabled><i class="fa-solid fa-chevron-left"></i></button>
                    <button class="warning-nav-btn warning-nav-right"><i class="fa-solid fa-chevron-right"></i></button>
                </div>
            `;
        }
    }
    
    // Update portfolio-claim-div
    portfolioClaimDiv.innerHTML = `
        <div class="portfolio-div">
            <div class="portfoliotracker-div"><p>Portfolio Tracker</p></div>
            <div class="totalreturn-div">
                <div>
                    <p class="totalreturnsbalance"><span>$</span><span id="totalreturns">${Number(data.total_returns).toFixed(2)}</span></p>
                    <p class="totalreturns-text">Total Returns</p>
                </div>
            </div>
        </div>
        ${claimProgrammeHtml}
        ${warningsHtml ? `<div class="warning-notification-container">${warningsHtml}</div>` : ''}
    `;

    // Reinitialize warning navigation
    updateWarningDisplay();
}

// Show alert function (assuming it exists or can be defined)
function showAlert(message) {
    alert(message); // Replace with a more sophisticated alert system if needed
}

// Initial fetch and periodic updates
document.addEventListener('DOMContentLoaded', () => {
    // Initial fetch
    fetchProgrammeData();

    // Periodic fetch every 5 seconds
    setInterval(fetchProgrammeData, 5000);

    // Success alert
    const urlParams = new URLSearchParams(window.location.search);
    if (urlParams.get('success')) {
        console.log('Showing success alert:', urlParams.get('success'));
        showAlert(urlParams.get('success'));
        window.history.replaceState({}, document.title, window.location.pathname);
    }

    // Log setup button parameters
    const setupButtons = document.querySelectorAll('.setup-btn');
    setupButtons.forEach(button => {
        const programme = button.getAttribute('data-programme');
        const subaccountId = button.getAttribute('data-subaccount-id');
        console.log(`Setup Button Programme Parameter: ${programme}, Subaccount ID: ${subaccountId || 'null'}`);
    });
});
</script>