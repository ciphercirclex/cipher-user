
<script>
// analyticsjs.php
document.addEventListener('DOMContentLoaded', () => {
    const navButtons = document.getElementById('navButtons');
    const analyticsContent = document.getElementById('analyticsContent');
    let currentFilter = '<?php echo isset($_GET['filter']) ? htmlspecialchars($_GET['filter']) : 'all'; ?>';
    const userRank = '<?php echo isset($_SESSION['user_rank']) ? htmlspecialchars($_SESSION['user_rank']) : 'regular'; ?>';
    const subaccountId = '<?php echo isset($_SESSION['subaccount_id']) ? htmlspecialchars($_SESSION['subaccount_id']) : ''; ?>';
    const currentMonthName = '<?php echo date('F'); ?>'; // e.g., 'July'
    const today = '<?php echo date('d-m-y'); ?>'; // e.g., '14-07-25'

    // Broker URLs for deposit links
    const brokerUrls = {
        'exness': 'https://www.exness.com',
        'assex': 'https://www.assex.com',
        'deriv': 'https://www.deriv.com',
        'fundednext': 'https://www.fundednext.com'
    };

    // Month names mapping for date formatting
    const monthNames = {
        'january': '01', 'february': '02', 'march': '03', 'april': '04',
        'may': '05', 'june': '06', 'july': '07', 'august': '08',
        'september': '09', 'october': '10', 'november': '11', 'december': '12'
    };

    // Function to generate days up to the current date
    function getDaysUpToCurrent() {
        const todayDate = new Date();
        const year = todayDate.getFullYear();
        const month = todayDate.getMonth();
        const currentDay = todayDate.getDate();
        const days = [];
        for (let day = 0; day <= currentDay; day++) {
            const date = new Date(year, month, day);
            const formattedDate = `${String(date.getDate()).padStart(2, '0')}-${String(date.getMonth() + 1).padStart(2, '0')}-${String(date.getFullYear()).slice(2)}`;
            days.push({ formatted: formattedDate, day: day });
        }
        return days;
    }

    // Function to generate all days of the month (0 to 31 for x-axis)
    function getDaysOfMonth() {
        const todayDate = new Date();
        const year = todayDate.getFullYear();
        const month = todayDate.getMonth();
        const days = [];
        for (let day = 0; day <= 31; day++) {
            const date = new Date(year, month, day);
            const formattedDate = `${String(date.getDate()).padStart(2, '0')}-${String(date.getMonth() + 1).padStart(2, '0')}-${String(date.getFullYear()).slice(2)}`;
            days.push({ formatted: formattedDate, day: day });
        }
        return days;
    }

    // Function to process chart data from programme_roichart_analytics
    function getChartData(programme, currentMonth, monthNames) {
        let roiEntries = [];

        // Calculate ROI based on initial_balance and current_balance
        let calculatedRoi = '0';
        if (programme.initial_balance && programme.current_balance && parseFloat(programme.initial_balance) > 0) {
            calculatedRoi = ((parseFloat(programme.current_balance) - parseFloat(programme.initial_balance)) / parseFloat(programme.initial_balance) * 100).toFixed(2);
            console.log(`Calculated ROI for ${programme.programme}: ${calculatedRoi}% (Initial: ${programme.initial_balance}, Current: ${programme.current_balance})`);
        } else {
            console.warn(`Cannot calculate ROI for ${programme.programme}: Initial Balance=${programme.initial_balance}, Current Balance=${programme.current_balance}`);
        }

        // Process programme_roichart_analytics
        let updatedAnalytics = programme.programme_roichart_analytics || '';
        let latestDate = null;
        let latestEntryIndex = -1;
        let entries = [];

        if (updatedAnalytics && updatedAnalytics !== 'none' && updatedAnalytics !== 'n/a') {
            entries = updatedAnalytics.split(/;|,/).map(entry => entry.trim()).filter(entry => entry);

            // Remove duplicates by keeping the latest entry for each date
            const entryMap = new Map();
            entries.forEach((entry, index) => {
                const newFormatMatch = entry.match(/([a-z]+)\s+(\d{1,2})-(\d{4})\s*-\s*roi:\s*([+-]?[\d.]+)/i);
                const oldFormatMatch = entry.match(/date:\s*(\d{2})-(\d{2})-(\d{2}),\s*roi:\s*([+-]?[\d.]+)%/i);
                let dateKey, roi, date;
                if (newFormatMatch) {
                    const month = newFormatMatch[1].toLowerCase();
                    const day = parseInt(newFormatMatch[2], 10);
                    const year = newFormatMatch[3];
                    dateKey = `${month}-${day}-${year}`;
                    roi = parseFloat(newFormatMatch[4]);
                    date = new Date(`${month} ${day}, ${year}`);
                } else if (oldFormatMatch) {
                    const day = parseInt(oldFormatMatch[1], 10);
                    const monthNum = parseInt(oldFormatMatch[2], 10);
                    const year = `20${oldFormatMatch[3]}`;
                    const monthNamesArray = ['january', 'february', 'march', 'april', 'may', 'june', 'july', 'august', 'september', 'october', 'november', 'december'];
                    const month = monthNamesArray[monthNum - 1]?.toLowerCase();
                    dateKey = month ? `${month}-${day}-${year}` : null;
                    roi = parseFloat(oldFormatMatch[4]);
                    date = month ? new Date(`${month} ${day}, ${year}`) : null;
                }
                if (dateKey && date) {
                    if (!entryMap.has(dateKey) || (entryMap.has(dateKey) && index > entryMap.get(dateKey).index)) {
                        entryMap.set(dateKey, { entry, index, roi, date });
                    }
                } else {
                    console.warn(`Skipping invalid analytics entry for ${programme.programme}: '${entry}'`);
                }
            });

            // Filter entries for the current month and find the latest
            entries = Array.from(entryMap.values()).map(item => item.entry);
            const currentMonthEntries = Array.from(entryMap.values()).filter(item => item.date.getMonth() === new Date().getMonth());
            currentMonthEntries.forEach(item => {
                if (!latestDate || item.date > latestDate) {
                    latestDate = item.date;
                    latestEntryIndex = entries.indexOf(item.entry);
                }
            });

            // Update the latest entry with the calculated ROI
            if (latestEntryIndex !== -1 && latestDate) {
                const day = latestDate.getDate();
                const year = latestDate.getFullYear();
                const month = currentMonth.toLowerCase();
                entries[latestEntryIndex] = `${month} ${day}-${year} - roi: ${calculatedRoi}`;
                console.log(`Updated latest entry for ${programme.programme}: ${entries[latestEntryIndex]}`);
                updatedAnalytics = entries.join('; ');
            } else {
                // If no entry for current month, append new entry
                const today = new Date();
                const day = today.getDate();
                const year = today.getFullYear();
                entries.push(`${currentMonth.toLowerCase()} ${day}-${year} - roi: ${calculatedRoi}`);
                updatedAnalytics = entries.join('; ');
                console.log(`Appended new entry for ${programme.programme}: ${currentMonth.toLowerCase()} ${day}-${year} - roi: ${calculatedRoi}`);
            }

            // Persist updated programme_roichart_analytics to backend
            fetch('analytics_programmes.php', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify({
                    programme: programme.programme,
                    programme_roichart_analytics: updatedAnalytics
                })
            })
            .then(response => {
                if (!response.ok) {
                    return response.json().then(err => {
                        throw new Error(`HTTP error! Status: ${response.status}, Message: ${err.error || 'No error message provided'}`);
                    });
                }
                return response.json();
            })
            .then(result => {
                if (result.success) {
                    console.log(`Successfully updated programme_roichart_analytics for ${programme.programme}`);
                } else {
                    console.error(`Failed to update programme_roichart_analytics for ${programme.programme}: ${result.error || 'No error message provided'}`);
                }
            })
            .catch(error => {
                console.error(`Error updating programme_roichart_analytics for ${programme.programme}: ${error.message}`);
            });
        } else {
            // Initialize with calculated ROI for today
            const today = new Date();
            const day = today.getDate();
            const year = today.getFullYear();
            updatedAnalytics = `${currentMonth.toLowerCase()} ${day}-${year} - roi: ${calculatedRoi}`;
            console.log(`Initialized programme_roichart_analytics for ${programme.programme}: ${updatedAnalytics}`);

            // Persist new programme_roichart_analytics
            fetch('analytics_programmes.php', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify({
                    programme: programme.programme,
                    programme_roichart_analytics: updatedAnalytics
                })
            })
            .then(response => {
                if (!response.ok) {
                    return response.json().then(err => {
                        throw new Error(`HTTP error! Status: ${response.status}, Message: ${err.error || 'No error message provided'}`);
                    });
                }
                return response.json();
            })
            .then(result => {
                if (result.success) {
                    console.log(`Successfully initialized programme_roichart_analytics for ${programme.programme}`);
                } else {
                    console.error(`Failed to initialize programme_roichart_analytics for ${programme.programme}: ${result.error || 'No error message provided'}`);
                }
            })
            .catch(error => {
                console.error(`Error initializing programme_roichart_analytics for ${programme.programme}: ${error.message}`);
            });
        }

        // Process entries for chart
        entries.forEach(entry => {
            const newFormatMatch = entry.match(/([a-z]+)\s+(\d{1,2})-(\d{4})\s*-\s*roi:\s*([+-]?[\d.]+)/i);
            if (newFormatMatch) {
                const month = newFormatMatch[1].toLowerCase();
                const day = parseInt(newFormatMatch[2], 10);
                const year = newFormatMatch[3];
                const roi = parseFloat(newFormatMatch[4]);
                if (month === currentMonth.toLowerCase()) {
                    roiEntries.push({
                        date: `${String(day).padStart(2, '0')}-${monthNames[month.toLowerCase()]}-${year.slice(2)}`,
                        day: day,
                        roi: roi
                    });
                    console.log(`chart for ${programme.programme.toLowerCase()}: "${month} ${day}-${year} - roi: ${roi};"`);
                }
            } else {
                const oldFormatMatch = entry.match(/date:\s*(\d{2})-(\d{2})-(\d{2}),\s*roi:\s*([+-]?[\d.]+)%/i);
                if (oldFormatMatch) {
                    const day = parseInt(oldFormatMatch[1], 10);
                    const monthNum = parseInt(oldFormatMatch[2], 10);
                    const year = `20${oldFormatMatch[3]}`;
                    const roi = parseFloat(oldFormatMatch[4]);
                    const monthNamesArray = ['january', 'february', 'march', 'april', 'may', 'june', 'july', 'august', 'september', 'october', 'november', 'december'];
                    const month = monthNamesArray[monthNum - 1];
                    if (month && month.toLowerCase() === currentMonth.toLowerCase()) {
                        roiEntries.push({
                            date: `${String(day).padStart(2, '0')}-${monthNames[month.toLowerCase()]}-${year.slice(2)}`,
                            day: day,
                            roi: roi
                        });
                        console.log(`chart for ${programme.programme.toLowerCase()}: "${month} ${day}-${year} - roi: ${roi};"`);
                    }
                } else {
                    console.warn(`Skipping invalid analytics entry for ${programme.programme}: '${entry}'`);
                }
            }
        });

        // Sort entries by day
        roiEntries.sort((a, b) => a.day - b.day);

        // Generate full month days for x-axis
        const fullMonthDays = getDaysOfMonth();
        const fullMonthLabels = fullMonthDays.map(dayObj => dayObj.day);

        // Initialize data points
        const fullMonthDataPoints = fullMonthDays.map(dayObj => {
            const entry = roiEntries.find(e => e.day === dayObj.day);
            return entry ? entry.roi : null;
        });

        // Fill gaps with last known ROI up to latest day
        let lastRoi = 0;
        if (roiEntries.length > 0) {
            for (let i = 0; i < fullMonthDataPoints.length; i++) {
                if (fullMonthDataPoints[i] !== null) {
                    lastRoi = fullMonthDataPoints[i];
                } else if (i <= roiEntries[roiEntries.length - 1].day) {
                    fullMonthDataPoints[i] = lastRoi;
                }
            }
        }

        // Create x-axis labels: only show 0 and the latest day
        const xLabels = fullMonthLabels.map((day, idx) => {
            if (roiEntries.length === 0) return idx === 0 ? 0 : '';
            if (idx === 0) return 0;
            return '';
        });

        // Determine y-axis range
        const validDataPoints = fullMonthDataPoints.filter(val => val !== null);
        const maxRoi = validDataPoints.length > 0 ? Math.max(...validDataPoints, 100) : 100;
        const minRoi = validDataPoints.length > 0 ? Math.min(...validDataPoints, -100) : -100;
        const range = maxRoi - minRoi;
        const padding = range * 0.1 || 10;

        return {
            roiEntries,
            fullMonthDataPoints,
            fullMonthLabels,
            xLabels,
            latestDay: roiEntries.length > 0 ? roiEntries[roiEntries.length - 1].day : null,
            latestIndex: roiEntries.length > 0 ? fullMonthDays.findIndex(dayObj => dayObj.day === roiEntries[roiEntries.length - 1].day) : null,
            paddedMinRoi: minRoi - padding,
            paddedMaxRoi: maxRoi + padding,
            calculatedRoi: parseFloat(calculatedRoi)
        };
    }

    // Custom Chart.js plugin to display latest ROI with debouncing
    const latestRoiLabelPlugin = {
        id: 'latestRoiLabel',
        afterDraw: (function() {
            let lastDrawn = new Map();
            return function(chart, args, options) {
                const chartId = chart.canvas.id;
                const now = Date.now();
                if (lastDrawn.has(chartId) && now - lastDrawn.get(chartId) < 1000) {
                    return; // Skip if drawn within the last second
                }
                lastDrawn.set(chartId, now);

                const { ctx, data, scales, chartArea } = chart;
                const dataset = data.datasets[0];
                let latestIndex = -1;
                let latestValue = null;
                for (let i = dataset.data.length - 1; i >= 0; i--) {
                    if (dataset.data[i] !== null && !isNaN(dataset.data[i])) {
                        latestIndex = i;
                        latestValue = dataset.data[i];
                        break;
                    }
                }
                if (latestIndex === -1 || latestValue === null) {
                    console.log('No valid latest data point found for ROI label, skipping label drawing.');
                    return;
                }

                const xAxis = scales.x;
                const yAxis = scales.y;
                const xPosition = xAxis.getPixelForValue(latestIndex);
                const yPosition = yAxis.getPixelForValue(latestValue);

                if (yPosition >= chartArea.top && yPosition <= chartArea.bottom) {
                    const text = `${latestValue >= 0 ? '+' : ''}${latestValue.toFixed(1)}%`;
                    ctx.save();
                    ctx.globalCompositeOperation = 'source-over';
                    let fontSize = window.innerWidth <= 400 ? 7 : window.innerWidth <= 600 ? 8 : 10;
                    let xOffsetRight = window.innerWidth <= 400 ? 12 : window.innerWidth <= 600 ? 14 : 18;
                    let yOffsetTop = window.innerWidth <= 400 ? 2 : window.innerWidth <= 600 ? 3 : 4;
                    let xOffsetLeft = window.innerWidth <= 400 ? 10 : window.innerWidth <= 600 ? 5 : 0;
                    ctx.font = `${fontSize}px Arial`;
                    const textMetrics = ctx.measureText(text);
                    const textWidth = textMetrics.width + 8;
                    const textHeight = fontSize + 4;

                    let xTextPosition, yTextPosition, textAlign, textBaseline;
                    const labelRight = xPosition + xOffsetRight + textWidth / 2;
                    if (labelRight > chartArea.right - 5) {
                        textAlign = 'center';
                        textBaseline = 'bottom';
                        xTextPosition = xPosition;
                        yTextPosition = yPosition - yOffsetTop;
                        const labelLeft = xTextPosition - textWidth / 2;
                        if (labelRight > chartArea.right) {
                            xTextPosition -= (labelRight - chartArea.right) + xOffsetLeft;
                        } else if (labelLeft < chartArea.left) {
                            xTextPosition += (chartArea.left - labelLeft);
                        }
                        if (yTextPosition - textHeight < chartArea.top) {
                            yTextPosition = chartArea.top + textHeight;
                        }
                    } else {
                        textAlign = 'left';
                        textBaseline = 'middle';
                        xTextPosition = xPosition + xOffsetRight;
                        yTextPosition = yPosition;
                        if (labelRight > chartArea.right) {
                            xTextPosition -= (labelRight - chartArea.right);
                        }
                    }

                    ctx.fillStyle = 'rgba(0, 0, 0, 0.8)';
                    ctx.fillRect(
                        xTextPosition - (textAlign === 'center' ? textWidth / 2 : 4),
                        yTextPosition - (textAlign === 'center' ? textHeight : textHeight / 2),
                        textWidth,
                        textHeight
                    );
                    ctx.fillStyle = 'white';
                    ctx.textAlign = textAlign;
                    ctx.textBaseline = textBaseline;
                    ctx.fillText(text, xTextPosition, yTextPosition);
                    ctx.restore();
                    console.log(`Drawing ROI label: ${text} at x: ${xTextPosition}, y: ${yTextPosition}, position: ${textAlign === 'center' ? 'top' : 'right'}, index: ${latestIndex}, fontSize: ${fontSize}px`);
                } else {
                    console.log(`ROI label for ${latestValue.toFixed(1)}% not drawn: yPosition=${yPosition} outside chart area`);
                }
            };
        })()
    };

    if (typeof Chart !== 'undefined') {
        Chart.register(latestRoiLabelPlugin);
    } else {
        console.error('Chart.js is not loaded');
    }

    // Function to show alert (ensure this is defined in your codebase)
    function showAlert(message) {
        alert(message); // Replace with your actual alert implementation
    }

    // Function to fetch and render programmes
    function fetchProgrammes(filter) {
        console.log('Fetching programmes with filter:', filter);
        fetch(`analytics_programmes.php?filter=${encodeURIComponent(filter)}`, {
            method: 'GET',
            headers: { 'Content-Type': 'application/json', 'Accept': 'application/json' }
        })
        .then(response => {
            if (!response.ok) throw new Error(`HTTP error! Status: ${response.status}`);
            return response.json();
        })
        .then(data => {
            console.log('Received data:', data);
            if (data.error) throw new Error(data.error);

            document.querySelectorAll('.nav-buttons a').forEach(link => {
                link.classList.remove('active');
                if (link.getAttribute('data-filter') === filter) link.classList.add('active');
            });

            let html = '';
            const verifiedProgrammes = data.programmes.filter(p => p.is_verified);
            const unverifiedProgrammes = data.programmes.filter(p => !p.is_verified);
            console.log('Verified programmes:', verifiedProgrammes);
            console.log('Unverified programmes:', unverifiedProgrammes);

            // Cache chart data to avoid multiple getChartData calls
            const chartDataCache = new Map();
            verifiedProgrammes.forEach(programme => {
                const chartData = getChartData(programme, currentMonthName.toLowerCase(), monthNames);
                chartDataCache.set(programme.programme, chartData);
            });

            if (verifiedProgrammes.length === 0 && unverifiedProgrammes.length === 0) {
                html = '<div class="no-programmes">No active programmes available for this filter.</div>';
            } else {
                verifiedProgrammes.forEach((programme, index) => {
                    const chartData = chartDataCache.get(programme.programme);
                    const { roiEntries, fullMonthDataPoints, fullMonthLabels, xLabels, latestDay, latestIndex, paddedMinRoi, paddedMaxRoi, calculatedRoi } = chartData;

                    // Use calculatedRoi for circles and bars
                    let roi = calculatedRoi;
                    console.log(`Programme: ${programme.programme}, Calculated ROI for analytics: ${roi}`);

                    // Circle size based on screen width
                    let circleSize, viewBox, cxCy, radius, strokeWidth, roiTextFontSize;
                    if (window.innerWidth <= 400) {
                        circleSize = 100; viewBox = "0 0 100 100"; cxCy = 50; radius = 45; strokeWidth = 6; roiTextFontSize = 14;
                    } else if (window.innerWidth <= 600) {
                        circleSize = 120; viewBox = "0 0 120 120"; cxCy = 60; radius = 55; strokeWidth = 8; roiTextFontSize = 16;
                    } else {
                        circleSize = 200; viewBox = "0 0 200 200"; cxCy = 100; radius = 90; strokeWidth = 10; roiTextFontSize = 24;
                    }
                    const circumference = 2 * Math.PI * radius;

                    const thresholds = [
                        { max: 100, color: '#28a745' },
                        { max: 200, color: '#ffc107' },
                        { max: 300, color: '#007bff' },
                        { max: 400, color: '#6f42c1' },
                        { max: 500, color: '#dc3545' }
                    ];

                    let progressCircles = '';
                    let currentRoi = Math.max(roi, 0);
                    let currentStage = Math.floor(currentRoi / 100);
                    let displayRoi = currentRoi <= 0 ? 0 : currentStage >= thresholds.length ? 100 : currentRoi % 100 || 100;

                    if (roi > 0) {
                        for (let i = 0; i <= currentStage && i < thresholds.length; i++) {
                            const segmentRoi = i < currentStage ? 100 : Math.min(currentRoi - (i * 100), 100);
                            const segmentFraction = segmentRoi / 100;
                            const segmentDashoffset = circumference * (1 - segmentFraction);
                            progressCircles += `
                                <circle 
                                    class="progress-circle" 
                                    cx="${cxCy}" 
                                    cy="${cxCy}" 
                                    r="${radius}" 
                                    stroke="${thresholds[i].color}" 
                                    stroke-dasharray="${circumference}" 
                                    stroke-dashoffset="${segmentDashoffset}"
                                ></circle>
                            `;
                            console.log(`Programme: ${programme.programme}, Circle Stage ${i}, Segment ROI: ${segmentRoi}, Dashoffset: ${segmentDashoffset}`);
                        }
                    }

                    console.log(`Programme: ${programme.programme}, Current ROI: ${currentRoi}, Stage: ${currentStage}, Circle Display ROI: ${displayRoi}`);

                    // Generate progress bars
                    const maxBars = 5;
                    let progressBars = '';
                    const barThresholds = [
                        { max: 100, color: '#28a745' },
                        { max: 200, color: '#ffc107' },
                        { max: 300, color: '#007bff' },
                        { max: 400, color: '#6f42c1' },
                        { max: 500, color: '#dc3545' }
                    ];

                    for (let i = 0; i < maxBars; i++) {
                        let barProgress = i < currentStage ? 100 : i === currentStage && currentRoi > 0 ? Math.min(currentRoi - (i * 100), 100) : 0;
                        progressBars += `
                            <div class="progress-bar">
                                <div class="progress-fill" style="width: ${barProgress}%!important; background-color: ${barThresholds[i].color};"></div>
                                <div class="progress-text">${barProgress.toFixed(1)}%</div>
                            </div>
                        `;
                        console.log(`Programme: ${programme.programme}, Bar Stage ${i}, Bar Progress: ${barProgress}%`);
                    }

                    // Render programme group
                    const canvasId = `pnlChart${index}`;
                    html += `
                        <div class="programme-group">
                            <div class="programme-chart">
                                <div class="programme-title">
                                    <span class="programme-icon">${programme.icon}</span>
                                    <span>${programme.programme}</span>
                                </div>
                                <canvas id="${canvasId}"></canvas>
                            </div>
                            <div class="programme-name">${programme.programme}</div>
                            <div class="metrics-container">
                                <div class="roi-circle-container">
                                    <div class="roi-circle">
                                        <svg viewBox="${viewBox}">
                                            <circle class="background-circle" cx="${cxCy}" cy="${cxCy}" r="${radius}" stroke-width="${strokeWidth}"></circle>
                                            ${progressCircles}
                                        </svg>
                                        <div class="roi-text" style="font-size: ${roiTextFontSize}px">${displayRoi.toFixed(1)}%</div>
                                    </div>
                                </div>
                                <div class="progress-bar-container">
                                    ${progressBars}
                                </div>
                            </div>
                        </div>
                    `;
                });

                unverifiedProgrammes.forEach(programme => {
                    const depositUrl = programme.broker && brokerUrls[programme.broker.toLowerCase()]
                        ? brokerUrls[programme.broker.toLowerCase()]
                        : `deposit.php?programme=${encodeURIComponent(programme.programme)}${subaccountId ? '&subaccount_id=' + encodeURIComponent(subaccountId) : ''}`;
                    let message = programme.deposit_required
                        ? `Your ${programme.broker ? programme.broker.charAt(0).toUpperCase() + programme.broker.slice(1) : 'account'} for ${programme.programme} is below the minimum balance required (${userRank === 'unique' ? '19' : '100'} USD). <a href="${depositUrl}" class="make-deposit" target="_blank">Make a deposit</a> to view analytics.`
                        : `Your ${programme.programme} programme is not verified. Please link a valid broker account in <a href="signupbroker.php?programme=${encodeURIComponent(programme.programme)}">Broker Settings</a> to view analytics.`;
                    html += `<div class="verification-message">${message}</div>`;
                });
            }
            analyticsContent.innerHTML = html;

            // Render Chart.js
            verifiedProgrammes.forEach((programme, index) => {
                const canvasId = `pnlChart${index}`;
                const ctx = document.getElementById(canvasId)?.getContext('2d');
                if (!ctx) {
                    console.error(`Canvas context not found for ${canvasId}`);
                    return;
                }

                const chartData = chartDataCache.get(programme.programme);
                const { roiEntries, fullMonthDataPoints, fullMonthLabels, xLabels, latestDay, latestIndex, paddedMinRoi, paddedMaxRoi } = chartData;

                console.log(`Chart for ${programme.programme}, Entries:`, roiEntries);
                console.log(`Chart for ${programme.programme}, Full Month Labels:`, fullMonthLabels);
                console.log(`Chart for ${programme.programme}, Full Month ROIs:`, fullMonthDataPoints);

                new Chart(ctx, {
                    type: 'line',
                    data: {
                        labels: fullMonthLabels,
                        datasets: [{
                            label: `${programme.programme} Profit & Loss (%)`,
                            data: fullMonthDataPoints,
                            borderColor: '#28a745',
                            borderWidth: 1,
                            backgroundColor: 'rgba(0, 0, 0, 0)',
                            fill: false,
                            tension: 0,
                            pointRadius: fullMonthLabels.map((_, idx) => idx === latestIndex ? 4 : 0),
                            pointHoverRadius: 4
                        }]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        animation: false,
                        scales: {
                            y: {
                                suggestedMin: paddedMinRoi,
                                suggestedMax: paddedMaxRoi,
                                title: { display: true, text: 'Profit & Loss (%)', font: { size: 12 } },
                                ticks: {
                                    stepSize: 10,
                                    callback: value => Math.abs(value) + '%',
                                    font: { size: 10 }
                                },
                                grid: { display: true, color: 'rgba(0, 0, 0, 0.1)' }
                            },
                            x: {
                                title: { display: true, text: 'Day of Month', font: { size: 12 } },
                                ticks: {
                                    callback: (value, index) => xLabels[index],
                                    font: { size: 10 },
                                    maxTicksLimit: fullMonthLabels.length,
                                    autoSkip: false
                                },
                                grid: { display: true, color: 'rgba(0, 0, 0, 0.1)' }
                            }
                        },
                        plugins: {
                            legend: { display: true, labels: { font: { size: 12 } } },
                            title: {
                                display: true,
                                text: roiEntries.length > 0 
                                    ? `Profit & Loss for ${programme.programme} (${currentMonthName}, Up to Day ${latestDay})`
                                    : `Profit & Loss for ${programme.programme} (${currentMonthName}, No Data Available)`,
                                font: { size: 14 }
                            },
                            tooltip: {
                                callbacks: {
                                    label: context => {
                                        const value = context.parsed.y;
                                        if (value === null) return '';
                                        return `${programme.programme} ROI: ${value >= 0 ? '+' : ''}${value.toFixed(1)}%`;
                                    }
                                }
                            },
                            latestRoiLabel: {}
                        }
                    }
                });
            });

            document.querySelectorAll('.make-deposit').forEach(link => {
                link.addEventListener('click', (e) => {
                    e.preventDefault();
                    const href = link.getAttribute('href');
                    console.log(`Opening deposit URL in new window: ${href}`);
                    window.open(href, '_blank');
                    showAlert('Opening deposit page in a new window.');
                });
            });

            console.log('Fetch completed successfully');
        })
        .catch(error => {
            console.error('Error fetching programmes:', error);
            analyticsContent.innerHTML = '<div class="no-programmes">Error loading programmes: ' + error.message + '. Please try again.</div>';
        });
    }

    // Handle filter button clicks
    document.querySelectorAll('.nav-buttons a').forEach(button => {
        button.addEventListener('click', (e) => {
            e.preventDefault();
            const filter = button.getAttribute('data-filter');
            console.log('Filter clicked:', filter);
            const scrollLeft = navButtons.scrollLeft;
            const buttonRect = button.getBoundingClientRect();
            const containerRect = navButtons.getBoundingClientRect();
            const buttonOffset = buttonRect.left - containerRect.left + scrollLeft;

            // Update current filter and fetch programmes
            currentFilter = filter;
            fetchProgrammes(filter);

            setTimeout(() => {
                navButtons.scrollLeft = scrollLeft;
                const newButton = document.querySelector(`.nav-buttons a[data-filter="${filter}"]`);
                const newButtonRect = newButton.getBoundingClientRect();
                const newContainerRect = navButtons.getBoundingClientRect();
                if (newButtonRect.left < newContainerRect.left || newButtonRect.right > newContainerRect.right) {
                    navButtons.scrollLeft = buttonOffset - (newContainerRect.width - newButtonRect.width) / 2;
                }
            }, 0);
        });
    });

    // Initial load
    console.log('Initial load with filter:', currentFilter);
    fetchProgrammes(currentFilter);

    // Set up periodic fetching every 3 seconds
    setInterval(() => {
        console.log('Periodic fetch with filter:', currentFilter);
        fetchProgrammes(currentFilter);
    }, 3000);

    // Handle window resize
    let resizeTimeout;
    window.addEventListener('resize', () => {
        clearTimeout(resizeTimeout);
        resizeTimeout = setTimeout(() => {
            const canvasElements = document.querySelectorAll('canvas[id^="pnlChart"]');
            if (canvasElements.length > 0) {
                console.log('Window resized, re-fetching with filter:', currentFilter);
                fetchProgrammes(currentFilter);
            }
        }, 200);
    });
});
</script>