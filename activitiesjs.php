<?php
// activitiesjs.php
?>
<script>
    let activityInterval = null;
    let currentMonth = new Date().getMonth();
    let currentYear = new Date().getFullYear();
    let selectedDate = null;

    function startActivityPolling() {
        if (activityInterval) {
            clearInterval(activityInterval);
        }
        activityInterval = setInterval(fetchActivities, 5000);
        fetchActivities();
    }

    function toggleCalendar(event) {
        event.stopPropagation();
        const calendarPopup = document.getElementById('calendarPopup');
        calendarPopup.style.display = calendarPopup.style.display === 'none' ? 'block' : 'none';
        if (calendarPopup.style.display === 'block') {
            renderCalendar();
        }
    }

    function renderCalendar() {
        const monthYear = document.getElementById('calendarMonthYear');
        const calendarGrid = document.getElementById('calendarGrid');
        const monthNames = ['January', 'February', 'March', 'April', 'May', 'June', 'July', 'August', 'September', 'October', 'November', 'December'];
        
        monthYear.textContent = `${monthNames[currentMonth]} ${currentYear}`;
        calendarGrid.innerHTML = '';

        const firstDay = new Date(currentYear, currentMonth, 1).getDay();
        const daysInMonth = new Date(currentYear, currentMonth + 1, 0).getDate();

        const daysOfWeek = ['S', 'M', 'T', 'W', 'T', 'F', 'S'];
        daysOfWeek.forEach(day => {
            const dayHeader = document.createElement('div');
            dayHeader.className = 'calendar-day';
            dayHeader.textContent = day;
            calendarGrid.appendChild(dayHeader);
        });

        for (let i = 0; i < firstDay; i++) {
            const emptyDay = document.createElement('div');
            emptyDay.className = 'calendar-day';
            calendarGrid.appendChild(emptyDay);
        }

        for (let i = 1; i <= daysInMonth; i++) {
            const day = document.createElement('div');
            day.className = 'calendar-day';
            day.textContent = i;
            day.onclick = (e) => {
                e.stopPropagation();
                selectDate(i);
            };
            calendarGrid.appendChild(day);
        }
    }

    function changeMonth(offset) {
        currentMonth += offset;
        if (currentMonth < 0) {
            currentMonth = 11;
            currentYear--;
        } else if (currentMonth > 11) {
            currentMonth = 0;
            currentYear++;
        }
        renderCalendar();
        filterByDate();
    }

    function selectDate(day) {
        selectedDate = new Date(currentYear, currentMonth, day).toISOString().split('T')[0];
        const days = document.querySelectorAll('.calendar-day');
        days.forEach(d => d.classList.remove('selected'));
        event.target.classList.add('selected');
        filterByDate();
    }

    function filterByDate() {
        const activityDivs = document.querySelectorAll('.activity-div');
        const monthGroups = document.querySelectorAll('.month-group');
        const monthActivities = document.querySelectorAll('.month-activities');
        const noPrevious = document.querySelector('.no-previous-activities');

        activityDivs.forEach(div => {
            const activityDate = div.getAttribute('data-date');
            div.style.display = selectedDate && activityDate !== selectedDate ? 'none' : 'flex';
        });

        monthGroups.forEach((group, index) => {
            const activitiesContainer = monthActivities[index];
            const nextSiblings = activitiesContainer ? activitiesContainer.querySelectorAll('.activity-div') : [];
            const hasVisibleActivity = Array.from(nextSiblings).some(sib => sib.style.display !== 'none');
            group.style.display = hasVisibleActivity ? 'block' : 'none';
            if (activitiesContainer) {
                activitiesContainer.style.display = hasVisibleActivity ? 'block' : 'none';
            }
        });

        if (noPrevious) {
            const anyVisible = Array.from(monthGroups).some(group => group.style.display !== 'none');
            noPrevious.style.display = anyVisible ? 'block' : 'none';
        }

        if (!Array.from(activityDivs).some(div => div.style.display !== 'none')) {
            document.getElementById('activityContentArea').innerHTML = `
                <div class="no-activities">
                    <p>No recent activity</p>
                </div>
            `;
        }
    }

    function searchTransactions() {
        const searchInput = document.getElementById('searchInput').value.toLowerCase();
        const activityDivs = document.querySelectorAll('.activity-div');
        const monthGroups = document.querySelectorAll('.month-group');
        const monthActivities = document.querySelectorAll('.month-activities');
        const noPrevious = document.querySelector('.no-previous-activities');

        activityDivs.forEach(div => {
            const textContent = div.textContent.toLowerCase();
            const activityDate = div.getAttribute('data-date');
            const matchesSearch = textContent.includes(searchInput) || searchInput === '';
            const matchesDate = !selectedDate || activityDate === selectedDate;
            div.style.display = matchesSearch && matchesDate ? 'flex' : 'none';
        });

        monthGroups.forEach((group, index) => {
            const activitiesContainer = monthActivities[index];
            const nextSiblings = activitiesContainer ? activitiesContainer.querySelectorAll('.activity-div') : [];
            const hasVisibleActivity = Array.from(nextSiblings).some(sib => sib.style.display !== 'none');
            group.style.display = hasVisibleActivity ? 'block' : 'none';
            if (activitiesContainer) {
                activitiesContainer.style.display = hasVisibleActivity ? 'block' : 'none';
            }
        });

        if (noPrevious) {
            const anyVisible = Array.from(monthGroups).some(group => group.style.display !== 'none');
            noPrevious.style.display = anyVisible ? 'block' : 'none';
        }

        if (!Array.from(activityDivs).some(div => div.style.display !== 'none')) {
            document.getElementById('activityContentArea').innerHTML = `
                <div class="no-activities">
                    <p>No recent activity</p>
                </div>
            `;
        }
    }

    function fetchActivities() {
        const xhr = new XMLHttpRequest();
        xhr.open('POST', './activities_fetch.php', true);
        xhr.setRequestHeader('Content-Type', 'application/x-www-form-urlencoded');

        const userId = <?php echo json_encode($_SESSION['user_id'] ?? ''); ?>;
        const subaccountId = <?php echo json_encode(isset($_SESSION['subaccount_id']) ? $_SESSION['subaccount_id'] : 'null'); ?>;
        const data = 'user_id=' + encodeURIComponent(userId) +
                     '&subaccount_id=' + encodeURIComponent(subaccountId === 'null' ? '' : subaccountId);
        
        xhr.onload = function() {
            if (xhr.status === 200) {
                try {
                    const jsonMatch = xhr.responseText.match(/{.*}/s);
                    if (jsonMatch) {
                        const response = JSON.parse(jsonMatch[0]);
                        if (response.success) {
                            updateActivities(response.activities);
                        } else {
                            document.getElementById('activityContentArea').innerHTML = `
                                <div class="alert alert-danger">${response.error}</div>
                            `;
                        }
                    } else {
                        document.getElementById('activityContentArea').innerHTML = `
                            <div class="alert alert-danger">Invalid server response.</div>
                        `;
                    }
                } catch (e) {
                    document.getElementById('activityContentArea').innerHTML = `
                        <div class="alert alert-danger">Error parsing server response: ${e.message}</div>
                    `;
                }
            } else {
                document.getElementById('activityContentArea').innerHTML = `
                    <div class="alert alert-danger">Request failed with status: ${xhr.status}</div>
                `;
            }
        };

        xhr.onerror = function() {
            document.getElementById('activityContentArea').innerHTML = `
                <div class="alert alert-danger">Network error occurred.</div>
            `;
        };

        xhr.send(data);
    }

    function updateActivities(activities) {
        const contentArea = document.getElementById('activityContentArea');
        const emojiMap = {
            'deposit': '📥',
            'withdrawal': '📤',
            'transfer': '🔄',
            'charges': '💳',
            'subscription': '📅',
            'refund': '🔙',
            'payment': '💵'
        };
        if (activities.length === 0) {
            contentArea.innerHTML = `
                <div class="no-activities">
                    <p>No recent activity</p>
                </div>
            `;
        } else {
            const groupedActivities = {};
            activities.forEach(activity => {
                const date = new Date(activity.date);
                const month = date.toLocaleString('default', { month: 'long' });
                if (!groupedActivities[month]) {
                    groupedActivities[month] = [];
                }
                groupedActivities[month].push(activity);
            });

            const months = Object.keys(groupedActivities);
            const earliestMonth = months.length > 0 ? 
                months.reduce((a, b) => new Date(`1 ${a} 2025`) < new Date(`1 ${b} 2025`) ? a : b) : null;

            let html = '';
            for (const month in groupedActivities) {
                if (month !== 'January') {
                    html += `<div class="month-group">${month}</div>`;
                    html += `<div class="month-activities">`;
                    groupedActivities[month].forEach(activity => {
                        const activityType = (activity.transaction_type || '').toLowerCase();
                        const holderName = activity.transaction_holder_name && activity.transaction_holder_name !== 'N/A' ? activity.transaction_holder_name : 'Unknown Holder';
                        const transactionType = activity.transaction_type || 'None';
                        const transactionStatus = activity.transaction_status || 'None';
                        const transactionId = activity.transaction_id || 'None';
                        const transactionAmount = activity.transaction_amount || '0';
                        const transactionAuthority = activity.transaction_authority || 'None';
                        const authorityClass = transactionAuthority.toLowerCase() === 'unauthorised' ? 'unauthorised' : 
                                            (transactionAuthority.toLowerCase() === 'authorised' ? 'authorised' : '');
                        const authorityIcon = transactionAuthority.toLowerCase() === 'authorised' ? '<i class="bi bi-check-circle-fill"></i>' : 
                                            (transactionAuthority.toLowerCase() === 'unauthorised' ? '<i class="fa-solid fa-circle-exclamation"></i>' : '');
                        const authorityText = transactionAuthority.toLowerCase() === 'authorised' ? 'Transaction authority: authorised' : 
                                            (transactionAuthority.toLowerCase() === 'unauthorised' ? 'Transaction authority: unauthorised' : 'Transaction authority: None');
                        const activityDate = new Date(activity.date).toISOString().split('T')[0];
                        html += `
                            <div class="activity-div" data-date="${activityDate}">
                                <div class="activity-icon">
                                    ${emojiMap[activityType] || '💰'}
                                </div>
                                <div class="activity-content">
                                    <div class="activity-holder">
                                        ${holderName}
                                    </div>
                                    <div class="activity-details">
                                        <div class="activity-left">
                                            <span class="activity-date">${activity.date}</span>
                                            <span class="activity-time">${activity.time}</span>
                                            <span class="activity-transaction-id">Transaction ID: ${transactionId}</span>
                                            <span class="activity-type-status">
                                                ${transactionType.charAt(0).toUpperCase() + transactionType.slice(1)} ${transactionStatus.charAt(0).toUpperCase() + transactionStatus.slice(1)}
                                            </span>
                                            <div class="activity-authority ${authorityClass}">
                                                ${authorityText} <span class="icon">${authorityIcon}</span>
                                            </div>
                                        </div>
                                        <div class="activity-right">
                                            <span class="activity-amount">
                                                ${transactionAmount}
                                            </span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        `;
                    });
                    html += `</div>`;
                    if (month === earliestMonth && month !== 'January') {
                        html += `
                            <div class="no-previous-activities">
                                <p>No previous activities</p>
                            </div>
                        `;
                    }
                }
            }
            contentArea.innerHTML = html;
            searchTransactions();
            filterByDate();
        }
    }

    function hideCalendar() {
        const calendarPopup = document.getElementById('calendarPopup');
        calendarPopup.style.display = 'none';
    }

    document.addEventListener('click', (event) => {
        const calendarPopup = document.getElementById('calendarPopup');
        const calendarBox = document.getElementById('calendarBox');
        if (!calendarPopup.contains(event.target) && !calendarBox.contains(event.target)) {
            hideCalendar();
        }
    });

    document.addEventListener('DOMContentLoaded', () => {
        startActivityPolling();
        document.getElementById('calendarPopup').style.display = 'none';
        document.getElementById('calendarBox').addEventListener('click', toggleCalendar);

        let lastTouchY = 0;
        let lastTouchX = 0;

        document.addEventListener('scroll', hideCalendar, { passive: true });

        document.addEventListener('touchstart', (e) => {
            lastTouchY = e.touches[0].clientY;
            lastTouchX = e.touches[0].clientX;
        }, { passive: true });
        document.addEventListener('touchmove', (e) => {
            const currentTouchY = e.touches[0].clientY;
            const currentTouchX = e.touches[0].clientX;
            if (Math.abs(currentTouchY - lastTouchY) > 5 || Math.abs(currentTouchX - lastTouchX) > 5) {
                hideCalendar();
            }
        }, { passive: true });
    });
</script>