<script>
document.addEventListener('DOMContentLoaded', () => {
    // Program-specific content
    const programContent = {
        "Bouncestream": {
            icon: "fa-solid fa-bolt",
            whatsChanging: [
                {
                    icon: "fa-solid fa-play",
                    text: "High-potential returns<br>Bouncestream offers a minimum investment of $100, targeting 10-100% monthly returns by capitalizing on market volatility and rapid price rebounds after dips."
                },
                {
                    icon: "fa-solid fa-gauge-high",
                    text: "Capital protection<br>Bouncestream prioritizes capital safety with an 80% chance of preservation. During drawdowns, trading pauses to allow capital recovery, minimizing investor risk."
                },
                {
                    icon: "fa-solid fa-table",
                    text: "Market-driven strategy<br>Bouncestream leverages advanced algorithms to identify and exploit price rebounds in volatile markets, offering low-risk, high-reward opportunities for consistent portfolio growth."
                },
                {
                    icon: "fa-solid fa-chart-bar",
                    text: "Dynamic market advantage<br>Bouncestream thrives in fluctuating markets, using real-time data analysis to optimize entry and exit points, ensuring robust returns even in unpredictable conditions."
                }
            ],
            whatYouGet: [
                {
                    icon: "fa-solid fa-money-bill",
                    text: "70/30 profit split<br>Keep 70% of profits, with 30% allocated to the Bouncestream server, paid monthly to our designated account for seamless operations."
                },
                {
                    icon: "fa-solid fa-chart-line",
                    text: "Broker-managed trades<br>Partner with our recommended broker to execute Bouncestream’s strategy; a 30-day no-withdrawal policy ensures alignment with the programme’s high-frequency trading approach."
                },
                {
                    icon: "fa-solid fa-eye",
                    text: "Risk transparency<br>Bouncestream offers an 80% chance of capital security with a 20% risk of loss. Full terms disclosure ensures you understand market dynamics before joining."
                },
                {
                    icon: "fa-solid fa-handshake",
                    text: "Expert oversight<br>Bouncestream’s trades are managed by seasoned financial experts, leveraging years of market experience to maximize returns and minimize exposure to adverse market shifts."
                }
            ]
        },
        "Momentum": {
            icon: "fa-solid fa-rocket",
            whatsChanging: [
                {
                    icon: "fa-solid fa-play",
                    text: "Aggressive growth<br>Momentum targets 100-200% monthly returns with a $100 minimum investment, riding powerful market trends to amplify your portfolio’s growth."
                },
                {
                    icon: "fa-solid fa-gauge-high",
                    text: "Capital security<br>Momentum offers a 60% chance of capital preservation, pausing returns during drawdowns to prioritize recovery and sustain long-term growth."
                },
                {
                    icon: "fa-solid fa-table",
                    text: "Trend-focused strategy<br>Momentum uses sophisticated trend analysis to capture high-velocity market movements, ensuring optimal returns during sustained bullish trends."
                },
                {
                    icon: "fa-solid fa-chart-bar",
                    text: "High-momentum opportunities<br>Momentum identifies and exploits strong market trends across asset classes, offering investors exposure to high-growth sectors like tech and forex."
                }
            ],
            whatYouGet: [
                {
                    icon: "fa-solid fa-money-bill",
                    text: "70/30 profit split<br>Retain 70% of profits, with 30% to the Momentum server, paid monthly to support the programme’s high-intensity trading infrastructure."
                },
                {
                    icon: "fa-solid fa-chart-line",
                    text: "Broker integration<br>Register with our recommended broker to align with Momentum’s strategy; a 30-day no-withdrawal rule ensures uninterrupted trend-following trades."
                },
                {
                    icon: "fa-solid fa-eye",
                    text: "Risk disclosure<br>Momentum carries a 60% chance of capital security and a 40% risk of loss due to its aggressive approach. Agree to terms to understand market volatility."
                },
                {
                    icon: "fa-solid fa-handshake",
                    text: "Trend-driven expertise<br>Momentum’s trades are guided by market trend specialists, ensuring precise timing and strategic positioning to capitalize on upward market surges."
                }
            ]
        },
        "Outstream": {
            icon: "fa-solid fa-stream",
            whatsChanging: [
                {
                    icon: "fa-solid fa-play",
                    text: "Consistent growth<br>Outstream delivers 50-100% monthly returns with a $100 minimum investment, focusing on steady market flows for reliable portfolio growth."
                },
                {
                    icon: "fa-solid fa-gauge-high",
                    text: "Capital stability<br>Outstream ensures a 70% chance of capital preservation, with trading pauses during drawdowns to safeguard your investment and promote recovery."
                },
                {
                    icon: "fa-solid fa-table",
                    text: "Flow-based strategy<br>Outstream employs a disciplined approach, targeting stable market movements to deliver consistent, low-volatility returns across diverse market conditions."
                },
                {
                    icon: "fa-solid fa-chart-bar",
                    text: "Balanced market exposure<br>Outstream balances risk and reward by investing in stable assets like bonds and blue-chip stocks, offering steady growth with reduced market sensitivity."
                }
            ],
            whatYouGet: [
                {
                    icon: "fa-solid fa-money-bill",
                    text: "70/30 profit split<br>Keep 70% of profits, with 30% to the Outstream server, paid monthly to maintain the programme’s robust infrastructure."
                },
                {
                    icon: "fa-solid fa-chart-line",
                    text: "Broker-managed trades<br>Join our recommended broker to execute Outstream’s strategy; a 30-day no-withdrawal policy ensures alignment with its steady investment approach."
                },
                {
                    icon: "fa-solid fa-eye",
                    text: "Risk transparency<br>Outstream offers a 70% chance of capital security with a 30% risk of loss. Full terms disclosure prepares you for market fluctuations."
                },
                {
                    icon: "fa-solid fa-handshake",
                    text: "Stable investment framework<br>Outstream’s trades are managed by experts specializing in low-volatility strategies, ensuring consistent returns with minimal risk exposure."
                }
            ]
        },
        "Baseflow": {
            icon: "fa-solid fa-anchor",
            whatsChanging: [
                {
                    icon: "fa-solid fa-play",
                    text: "Stable returns<br>Baseflow targets 100-200% monthly returns with a $100 minimum investment, leveraging consistent market liquidity for dependable growth."
                },
                {
                    icon: "fa-solid fa-gauge-high",
                    text: "Capital protection<br>Baseflow offers a 60% chance of capital security, pausing returns during drawdowns to stabilize your investment and ensure steady progress."
                },
                {
                    icon: "fa-solid fa-table",
                    text: "Liquidity-driven strategy<br>Baseflow focuses on liquid markets, using stable capital flows to generate reliable returns, even in turbulent market environments."
                },
                {
                    icon: "fa-solid fa-chart-bar",
                    text: "Resilient market positioning<br>Baseflow invests in high-liquidity assets like major forex pairs and indices, ensuring robust performance across economic cycles."
                }
            ],
            whatYouGet: [
                {
                    icon: "fa-solid fa-money-bill",
                    text: "70/30 profit split<br>Retain 70% of profits, with 30% to the Baseflow server, paid monthly to support its liquidity-focused trading operations."
                },
                {
                    icon: "fa-solid fa-chart-line",
                    text: "Broker partnership<br>Register with our broker to align with Baseflow’s strategy; a 30-day no-withdrawal rule maintains the programme’s liquidity-driven approach."
                },
                {
                    icon: "fa-solid fa-eye",
                    text: "Risk clarity<br>Baseflow offers a 60% chance of capital preservation with a 40% risk of loss. Agree to terms to understand market dynamics."
                },
                {
                    icon: "fa-solid fa-handshake",
                    text: "Liquidity expertise<br>Baseflow’s trades are overseen by liquidity specialists, ensuring strategic investments in stable markets for consistent, reliable returns."
                }
            ]
        },
        "Marketwave": {
            icon: "fa-solid fa-wave-square",
            whatsChanging: [
                {
                    icon: "fa-solid fa-play",
                    text: "Dynamic returns<br>Marketwave targets 100-150% monthly returns with a $100 minimum investment, capitalizing on market dips and recovery cycles for high-potential growth."
                },
                {
                    icon: "fa-solid fa-gauge-high",
                    text: "Capital safeguards<br>Marketwave offers a 50% chance of capital security, pausing returns during drawdowns to balance opportunity and risk while ensuring recovery."
                },
                {
                    icon: "fa-solid fa-table",
                    text: "Cycle-based strategy<br>Marketwave uses advanced analytics to exploit market fluctuations, turning dips into opportunities for significant portfolio gains."
                },
                {
                    icon: "fa-solid fa-chart-bar",
                    text: "Market recovery focus<br>Marketwave strategically invests during recovery phases, targeting assets like commodities and equities to maximize returns in rebounding markets."
                }
            ],
            whatYouGet: [
                {
                    icon: "fa-solid fa-money-bill",
                    text: "70/30 profit split<br>Keep 70% of profits, with 30% to the Marketwave server, paid monthly to sustain its dynamic trading strategy."
                },
                {
                    icon: "fa-solid fa-chart-line",
                    text: "Broker-managed funds<br>Use our recommended broker to execute Marketwave’s strategy; a 30-day no-withdrawal rule ensures continuity in capturing market cycles."
                },
                {
                    icon: "fa-solid fa-eye",
                    text: "Risk transparency<br>Marketwave carries a 50% chance of capital security and a 50% risk of loss. Understand terms to navigate its dynamic approach."
                },
                {
                    icon: "fa-solid fa-handshake",
                    text: "Cycle-driven expertise<br>Marketwave’s trades are managed by cycle analysis experts, ensuring precise timing to capitalize on market recoveries for optimal returns."
                }
            ]
        },
        "Counterforce": {
            icon: "fa-solid fa-shield-halved",
            whatsChanging: [
                {
                    icon: "fa-solid fa-play",
                    text: "Resilient returns<br>Counterforce targets 100-150% monthly returns with a $100 minimum investment, designed to thrive in volatile or manipulated markets."
                },
                {
                    icon: "fa-solid fa-gauge-high",
                    text: "Capital resilience<br>Counterforce offers a 50% chance of capital preservation, pausing returns during drawdowns to stabilize investments and prioritize security."
                },
                {
                    icon: "fa-solid fa-table",
                    text: "Volatility-proof strategy<br>Counterforce adapts to market manipulations and fluctuations, using defensive strategies to ensure consistent growth potential."
                },
                {
                    icon: "fa-solid fa-chart-bar",
                    text: "Robust market defense<br>Counterforce employs hedging techniques and diversified investments to protect against market downturns, ensuring steady performance."
                }
            ],
            whatYouGet: [
                {
                    icon: "fa-solid fa-money-bill",
                    text: "70/30 profit split<br>Keep 70% of profits, with 30% to the Counterforce server, paid monthly to support its resilient trading framework."
                },
                {
                    icon: "fa-solid fa-chart-line",
                    text: "Broker collaboration<br>Register with our broker to align with Counterforce’s strategy; a 30-day no-withdrawal rule prevents disruptions in its defensive approach."
                },
                {
                    icon: "fa-solid fa-eye",
                    text: "Risk disclosure<br>Counterforce offers a 50% chance of capital security with a 50% risk of loss. Agree to terms to navigate volatile markets."
                },
                {
                    icon: "fa-solid fa-handshake",
                    text: "Defensive expertise<br>Counterforce’s trades are managed by volatility specialists, using advanced risk management to ensure stability and growth in challenging markets."
                }
            ]
        }
    };

    // User programmes with status from PHP
    console.log('User programmes (full details):');
    userProgrammes.forEach((programme, index) => {
        console.log(`Programme ${index + 1}:`, {
            programme: programme.programme,
            leverage: programme.leverage,
            category: programme.category,
            status: programme.status,
            last_status: programme.last_status,
            last_violation: programme.last_violation,
            last_programme_violated: programme.last_programme_violated,
            broker_status: programme.broker_status,
            broker: programme.broker,
            broker_server: programme.broker_server,
            broker_loginid: programme.broker_loginid,
            created_at: programme.created_at,
            initial_balance: programme.initial_balance
        });
    });

    // Broker URLs matching server-side logic
    const brokerUrls = {
        'exness': 'https://www.exness.com',
        'assex': 'https://www.assex.com',
        'deriv': 'https://www.deriv.com',
        'fundednext': 'https://www.fundednext.com'
    };

    // Function to format programme list for footer note
    function formatProgrammeList(programmes) {
        if (!programmes || programmes.length === 0) return 'unknown';
        if (programmes.length === 1) return programmes[0];
        if (programmes.length === 2) return `${programmes[0]} and ${programmes[1]}`;
        return `${programmes.slice(0, -1).join(', ')}, and ${programmes[programmes.length - 1]}`;
    }

    // Function to check for programmes needing broker signup and redirect
    function checkAndRedirectToSignupBroker() {
        const validProgrammes = ['Bouncestream', 'Momentum', 'Outstream', 'Baseflow', 'Marketwave', 'Counterforce'];
        for (const programme of validProgrammes) {
            const programData = userProgrammes.find(p => p.programme === programme);
            const status = programData?.status?.toLowerCase();
            const brokerStatus = programData?.broker_status?.toLowerCase();
            const initialBalance = parseFloat(programData?.initial_balance) || 0;
            // Skip redirection if balance is insufficient (handled by make-deposit button)
            if (status === 'invited' && userRank === 'unique' && initialBalance < 19) continue;
            if (status === 'invited' && userRank !== 'unique' && initialBalance < 100) continue;
            if ((status === 'interested' || status === 'invited') && 
                (!brokerStatus || brokerStatus === 'unverified' || 
                 brokerStatus === 'invalid_credentials' || 
                 brokerStatus === 'invalid_login' || 
                 brokerStatus === 'invalid_password')) {
                console.log(`Redirecting to signupbroker.php for programme: ${programme}`);
                const message = status === 'interested' 
                    ? 'Your interest has been submitted, you will be notified soon' 
                    : 'You have been invited, please link your broker account';
                showAlert(message);
                setTimeout(() => {
                    window.location.href = `signupbroker.php?programme=${encodeURIComponent(programme)}`;
                }, 1000); // Match alert duration
                return true; // Stop after first redirect
            }
        }
        return false; // No redirect needed
    }

    // Function to show container2 and update content
    function showContainer2(programName) {
        if (!programContent[programName]) {
            console.error(`No content defined for program: ${programName}`);
            showAlert('Invalid program selected.');
            return;
        }

        console.log('Showing container2 for program:', programName);

        // Ensure containers exist and toggle visibility
        const container1 = document.querySelector('.container');
        const container2 = document.querySelector('.container2');
        if (container1 && container2) {
            container1.style.display = 'none';
            container2.style.display = 'block';
        } else {
            console.error('Container elements not found:', { container1, container2 });
            showAlert('Error loading program details.');
            return;
        }

        // Update title
        const titleElement = document.querySelector('.container2 .title');
        if (titleElement) {
            titleElement.textContent = programName;
        } else {
            console.error('Title element not found');
        }

        // Update header icon
        const profileIcon = document.querySelector('.container2 .profile-icon i');
        if (profileIcon) {
            profileIcon.className = programContent[programName].icon;
        } else {
            console.error('Profile icon not found');
        }

        // Update button and footer note based on status, broker_status, user_rank, and initial_balance
        const programData = userProgrammes.find(p => p.programme === programName) || {};
        const programStatus = programData.status?.toLowerCase() || 'no interest';
        const brokerStatus = programData.broker_status?.toLowerCase() || null;
        const initialBalance = parseFloat(programData.initial_balance) || 0;
        const broker = programData.broker || 'none';
        const interestedBtn = document.querySelector('.im-interested-btn');
        const programmeInput = document.querySelector('#programme-input');
        const actionInput = document.querySelector('#action-input');
        const footerNote = document.querySelector('.footer-note');
        const disabledMessage = document.querySelector('.disabled-message');
        const programmeDetails = document.querySelector('.programme-details');

        if (interestedBtn && programmeInput && actionInput && footerNote && disabledMessage && programmeDetails) {
            programmeInput.value = programName;
            interestedBtn.style.display = 'block';
            footerNote.style.display = 'block';
            footerNote.innerHTML = '';
            interestedBtn.className = 'im-interested-btn'; // Reset class
            interestedBtn.disabled = false;
            interestedBtn.style.backgroundColor = ''; // Reset style
            disabledMessage.style.display = 'none';
            programmeDetails.style.display = 'block';

            // Determine if balance is insufficient based on user_rank
            const isLowBalance = (userRank === 'unique' && initialBalance < 19);

            if (programStatus === 'no interest') {
                interestedBtn.textContent = `I'm Interested in ${programName}`;
                interestedBtn.classList.add('interested');
                actionInput.value = 'interested';
                footerNote.style.display = 'none';
            } else if (programStatus === 'invited' && 
                       ['verified', 'verified_credentials', 'verified_broker_account'].includes(brokerStatus) && 
                       !isLowBalance) {
                interestedBtn.textContent = 'Currently active';
                interestedBtn.classList.add('currently active');
                actionInput.value = 'currently active';
                footerNote.textContent = `${programName} program is now streaming`;
            } else if (programStatus === 'invited' && 
                       ['verified', 'verified_credentials', 'verified_broker_account'].includes(brokerStatus) && 
                       isLowBalance) {
                interestedBtn.textContent = 'Make Deposit';
                interestedBtn.classList.add('make-deposit');
                actionInput.value = 'make-deposit';
                footerNote.textContent = `Your ${broker.charAt(0).toUpperCase() + broker.slice(1)} for ${programName} is below initial amount to invest, deposit minimum of ${userRank === 'unique' ? '19' : '100'} USD for your programme to be active`;
            } else if (programStatus === 'interested' && (!brokerStatus || brokerStatus === 'unverified')) {
                interestedBtn.textContent = 'Interest Submitted';
                interestedBtn.classList.add('interested');
                actionInput.value = 'interested';
                interestedBtn.disabled = true;
                footerNote.textContent = 'You will be invited before or after 7 days';
            } else if (programStatus === 'interested' && brokerStatus === 'credential_submitted') {
                interestedBtn.textContent = 'Inviting soon';
                interestedBtn.classList.add('inviting-soon');
                actionInput.value = '';
                interestedBtn.disabled = true;
                interestedBtn.style.backgroundColor = '#cccccc'; // Grey out button
                footerNote.textContent = "You will be invited soon if your broker credentials are valid and accurate";
            } else if (programStatus === 'interested' && 
                       ['invalid_credentials', 'invalid_login', 'invalid_password'].includes(brokerStatus)) {
                interestedBtn.textContent = 'Link Broker Account';
                interestedBtn.classList.add('link-broker');
                actionInput.value = 'link-broker';
                footerNote.textContent = `Unfortunately your connected broker for ${programName} programme are invalid, please provide and connect your valid broker account to get invited.`;
            } else if (programStatus === 'invited' && 
                       (!brokerStatus || brokerStatus === 'unverified' || 
                        brokerStatus === 'invalid_credentials' || 
                        brokerStatus === 'invalid_login' || 
                        brokerStatus === 'invalid_password')) {
                interestedBtn.textContent = 'Link Broker Account';
                interestedBtn.classList.add('link-broker');
                actionInput.value = 'link-broker';
                footerNote.textContent = `You have been invited for ${programName} programme, but your credentials are invalid, connect and provide valid credentials to start earning`;
            } else if (programStatus === 'declined') {
                interestedBtn.textContent = 'Re-submit Interest';
                interestedBtn.classList.add('resubmit');
                actionInput.value = 'resubmit';
                footerNote.textContent = 'You were unable to link your broker account in the last 7 days, re-submit interest and make sure you link your broker mt5 login before the next 7 days';
            } else if (programStatus === 'suspended') {
                interestedBtn.textContent = 'Appeal';
                interestedBtn.classList.add('appeal');
                actionInput.value = 'appeal';
                footerNote.textContent = `You have violated rules guiding ${programName} programme terms and conditions`;
            } else if (programStatus === 'disabled') {
                interestedBtn.style.display = 'none';
                programmeDetails.style.display = 'none';
                disabledMessage.style.display = 'block';
                disabledMessage.querySelector('h2').textContent = `Your ${programName} program has been disabled`;
                footerNote.innerHTML = `<a href="disable.php?programme=${encodeURIComponent(programName)}">See what you can do</a>`;
            } else if (programStatus === 'paused') {
                interestedBtn.textContent = `${programName} Paused`;
                interestedBtn.classList.add('paused');
                actionInput.value = ''; // No action for paused
                interestedBtn.disabled = true;
                const violatingProgrammes = formatProgrammeList(disabledOrSuspendedProgrammes);
                footerNote.textContent = `Your ${programName} programme has been paused due to violations from ${violatingProgrammes} programme`;
            } else {
                interestedBtn.textContent = `I'm Interested in ${programName}`;
                interestedBtn.classList.add('interested');
                actionInput.value = 'interested';
                footerNote.style.display = 'none';
            }
        } else {
            console.error('Button, inputs, footer note, or disabled message not found:', { interestedBtn, programmeInput, actionInput, footerNote, disabledMessage, programmeDetails });
            showAlert('Error loading program details.');
        }

        // Update "What's its Offer" section
        const whatsChangingSection = document.querySelector('.container2 .section:nth-child(1)');
        if (whatsChangingSection) {
            const whatsChangingItems = whatsChangingSection.querySelectorAll('.section-item');
            const whatsChangingContent = programContent[programName].whatsChanging;
            whatsChangingItems.forEach((item, index) => {
                const icon = item.querySelector('i');
                const text = item.querySelector('p');
                if (whatsChangingContent[index] && icon && text) {
                    icon.className = whatsChangingContent[index].icon;
                    text.innerHTML = whatsChangingContent[index].text;
                } else {
                    // Hide unused section items
                    item.style.display = whatsChangingContent[index] ? 'flex' : 'none';
                }
            });
        }

        // Update "What's the Deal" section
        const whatYouGetSection = document.querySelector('.container2 .section:nth-child(2)');
        if (whatYouGetSection) {
            const whatYouGetItems = whatYouGetSection.querySelectorAll('.section-item');
            const whatYouGetContent = programContent[programName].whatYouGet;
            whatYouGetItems.forEach((item, index) => {
                const icon = item.querySelector('i');
                const text = item.querySelector('p');
                if (whatYouGetContent[index] && icon && text) {
                    icon.className = whatYouGetContent[index].icon;
                    text.innerHTML = whatYouGetContent[index].text;
                } else {
                    // Hide unused section items
                    item.style.display = whatYouGetContent[index] ? 'flex' : 'none';
                }
            });
        }
    }

    // Event listeners for program buttons
    const programButtons = document.querySelectorAll('.program-btn');
    if (programButtons.length === 0) {
        console.error('No program buttons found');
    } else {
        console.log('Found', programButtons.length, 'program buttons');
        programButtons.forEach(button => {
            button.removeEventListener('click', showContainer2); // Remove any existing listeners to prevent duplicates
            const programName = button.getAttribute('data-program');
            console.log('Attaching event listener for program:', programName);
            button.addEventListener('click', (e) => {
                e.preventDefault();
                e.stopPropagation(); // Prevent event bubbling
                showContainer2(programName);
            });
        });
    }

    // Back button for container1
    const backBtn1 = document.querySelector('.container .back-btn');
    if (backBtn1) {
        backBtn1.addEventListener('click', () => {
            console.log('Back button (container1) clicked');
            window.location.href = 'index.php';
        });
    }

    // Back button for container2
    const backBtn2 = document.querySelector('.container2 .back-btn');
    if (backBtn2) {
        backBtn2.addEventListener('click', () => {
            console.log('Back button (container2) clicked');
            document.querySelector('.container2').style.display = 'none';
            document.querySelector('.container').style.display = 'block';
        });
    }

    // Form submission handler
    const interestForm = document.querySelector('#interest-form');
    if (interestForm) {
        interestForm.addEventListener('submit', (e) => {
            e.preventDefault(); // Prevent default form submission for all actions
            const programmeInput = document.querySelector('#programme-input');
            const actionInput = document.querySelector('#action-input');
            const interestedBtn = document.querySelector('.im-interested-btn');
            
            if (!programmeInput?.value || !actionInput?.value) {
                showAlert('Please select a programme and action before submitting.');
                return;
            }

            console.log('Submitting form with details:', {
                programme: programmeInput.value,
                action: actionInput.value
            });

            if (actionInput.value === 'make-deposit') {
                // Handle "Make Deposit" action by opening the URL in a new window
                const programData = userProgrammes.find(p => p.programme === programmeInput.value) || {};
                const broker = programData.broker?.toLowerCase() || 'none';
                const subaccountId = '<?php echo isset($_SESSION['subaccount_id']) ? $_SESSION['subaccount_id'] : ''; ?>';
                let depositUrl = brokerUrls[broker] || `deposit.php?programme=${encodeURIComponent(programmeInput.value)}${subaccountId ? '&subaccount_id=' + encodeURIComponent(subaccountId) : ''}`;
                
                console.log(`Opening deposit URL in new window: ${depositUrl}`);
                window.open(depositUrl, '_blank');
                showAlert('Opening deposit page in a new window.');
                if (interestedBtn) {
                    interestedBtn.disabled = true; // Prevent double submission
                    setTimeout(() => { interestedBtn.disabled = false; }, 2000); // Re-enable after 2 seconds
                }
            } else {
                // Submit form for other actions
                if (interestedBtn) {
                    interestedBtn.disabled = true; // Prevent double submission
                }
                interestForm.submit();
            }
        });
    }

    // Handle success/error query parameters
    const urlParams = new URLSearchParams(window.location.search);
    if (urlParams.get('success')) {
        const success = urlParams.get('success');
        const action = urlParams.get('action');
        let message = 'Broker credentials submitted';
        switch (success) {
            case 'interest_submitted':
                if (action === 'interested') {
                    message = 'Your interest has been submitted, you will be notified soon';
                } else if (action === 'resubmit') {
                    message = 'Your interest has been re-submitted successfully';
                }
                break;
            case 'link_broker':
                if (action === 'link-broker') {
                    message = 'You have been invited, please link your broker account';
                }
                break;
            case 'appeal':
                //message = 'Redirecting to appeal your suspension';
                break;
            case 'currently active':
                message = 'This programme is active and streaming';
                break;
        }
        showAlert(message);
        // Clear URL parameters
        window.history.replaceState({}, document.title, window.location.pathname);
    } else if (urlParams.get('error')) {
        showAlert(decodeURIComponent(urlParams.get('error')));
        window.history.replaceState({}, document.title, window.location.pathname);
    }

    // Check for programmes needing broker signup on page load
    checkAndRedirectToSignupBroker();
});
</script>