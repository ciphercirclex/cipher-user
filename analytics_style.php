
<style>
    body, .main-container, .container, .analytics-container {
        background: #fff;
    }
        body::-webkit-scrollbar {
        display: none;
    }
    body{
    overflow-y: auto;
    }
    body::-webkit-scrollbar {
    width: 0px;
    background: transparent; 
    }
    body::-webkit-scrollbar-thumb {
    background: transparent;
    }
    body {
    -webkit-touch-callout: none; /* prevent zoom on double-tap */
    }
    html {
    -webkit-text-size-adjust: none;
    }
    input[type=number]::-webkit-inner-spin-button,
    input[type-number]::-webkit-outer-spin-button{
    -webkit-appearance: none;
    margin: 0;
    }
    input, select, textarea {
    font-size: 16px; /* or any fixed size */
    -webkit-text-size-adjust: none;
    -moz-text-size-adjust: none;
    -ms-text-size-adjust: none;
    text-size-adjust: none;
    }
    textarea {
    appearance: none;
    -webkit-appearance: none;
    -moz-appearance: none;
    resize: none;
    }
    textarea{
        overflow-y: auto;
    }
    textarea::-webkit-scrollbar {
        width: 0px;
        background: transparent; 
    }
    textarea::-webkit-scrollbar-thumb {
        background: transparent;
    }
    textarea:focus{
        border: none;
    }
    .analytics-container {
        padding: 20px;
        margin-top: 60px; /* Offset for fixed header */
    }
    .header {
        font-weight: 700;
        font-size: 24px;
        text-align: center;
        margin-bottom: 20px;
    }
    .programme-group {
        display: flex;
        flex-direction: column;
        align-items: center;
        margin-bottom: 40px;
        width: 100%;
        max-width: 800px; /* Increased to accommodate side-by-side layout */
        margin-left: auto;
        margin-right: auto;
    }
    .programme-chart {
        width: 100%;
        margin-bottom: 20px;
    }
    .programme-chart canvas {
        height: 400px !important; /* Long height for default view */
        background-color: rgba(255, 255, 255, 0.1); /* Transparent background */
    }
    .programme-title {
        display: flex;
        align-items: center;
        font-size: 20px;
        font-weight: bold;
        margin-bottom: 10px;
    }
    .programme-icon {
        margin-right: 10px;
    }
    .no-programmes, .verification-message {
        text-align: center;
        font-size: 16px;
        color: #666;
        margin-top: 20px;
    }
    .verification-message a {
        color: #0051ff;
        text-decoration: none;
    }
    .verification-message a:hover {
        text-decoration: underline;
    }
    .verification-message a.make-deposit {
        display: inline-block;
        padding: 8px 16px;
        border-radius: 5px;
        font-size: 14px;
        color: white;
        background: #ffc107; /* Yellow background for "Make Deposit" */
        text-decoration: none;
    }
    .verification-message a.make-deposit:hover {
        background: #e0a800; /* Darker yellow on hover */
    }
    .nav-buttons {
        display: flex;
        overflow-x: auto;
        padding: 10px 0;
        margin-bottom: 20px;
        -ms-overflow-style: none; /* IE and Edge */
        scrollbar-width: none; /* Firefox */
    }
    .nav-buttons::-webkit-scrollbar {
        display: none; /* Chrome, Safari, Opera */
    }
    .nav-buttons a {
        display: inline-block;
        padding: 8px 16px;
        margin-right: 10px;
        text-decoration: none;
        color: #1c1e21;
        font-size: 14px;
        white-space: nowrap;
        border-radius: 4px;
        transition: background-color 0.2s;
    }
    .nav-buttons a:hover {
        color: #0051ff;
        background-color: #f0f2f5;
    }
    .nav-buttons a.active {
        font-weight: bold;
        color: #0051ff;
        background-color: #e6efff;
    }
    .metrics-container {
        display: flex;
        flex-direction: row;
        justify-content: space-between;
        gap: 20px;
        width: 100%;
        max-width: 600px; /* Limit width of metrics section */
    }
    .roi-circle-container {
        display: flex;
        flex-direction: column;
        align-items: center;
        flex: 1; /* Takes ~20% of space */
        max-width: 250px;
    }
    .roi-circle {
        position: relative;
        width: 200px;
        height: 200px;
        overflow: visible; /* Ensure SVG is not clipped */
    }
    .roi-circle svg {
        width: 100%;
        height: 100%;
        viewBox: "0 0 200 200"; /* Fixed viewBox for consistent scaling */
    }
    .roi-circle .background-circle {
        fill: none;
        stroke: #d3d3d3;
        stroke-width: 10;
        cx: 100;
        cy: 100;
        r: 90;
    }
    .roi-circle .progress-circle {
        fill: none;
        stroke-width: 10;
        stroke-linecap: round;
        transform: rotate(-90deg);
        transform-origin: 50% 50%;
        cx: 100;
        cy: 100;
        r: 90;
    }
    .roi-circle .roi-text {
        position: absolute;
        top: 50%;
        left: 50%;
        transform: translate(-50%, -50%);
        font-size: 24px;
        font-weight: bold;
        color: #1c1e21;
        text-align: center;
        line-height: 1;
    }
    .programme-name {
        font-size: 16px;
        font-weight: bold;
        color: #1c1e21;
        text-align: center;
        margin-bottom: 10px;
    }
    .progress-bar-container {
        display: flex;
        flex-direction: column;
        align-items: flex-start; /* Align bars to the left for edge-to-edge */
        flex: 4; /* Takes ~80% of space */
        width: 100%;
        max-width: none; /* Allow full expansion */
    }
    .progress-bar {
        position: relative;
        width: 100%;
        height: 50px;
        background-color: rgba(211, 211, 211, 0.3); /* Semi-transparent background */
        border-radius: 5px;
        overflow: hidden;
        margin-bottom: 10px;
    }
    .progress-fill {
        height: 100%;
        transition: width 0.3s ease-in-out;
    }
    .progress-text {
        position: absolute;
        top: 50%;
        right: 10px;
        transform: translateY(-50%);
        font-size: 14px;
        font-weight: bold;
        color: #1c1e21;
    }
    /* Media query for screens up to 600px */
    @media screen and (max-width: 600px) {
        .analytics-container {
            padding: 10px;
            margin-top: 50px;
        }
        .header {
            font-size: 20px;
            margin-bottom: 15px;
        }
        .programme-group {
            max-width: 100%;
            margin-bottom: 30px;
        }
        .programme-chart {
            width: 100%;
            margin-bottom: 15px;
        }
        .programme-chart canvas {
            height: 450px !important;
        }
        .programme-title {
            font-size: 16px;
            margin-bottom: 8px;
        }
        .programme-icon {
            margin-right: 8px;
            font-size: 14px;
        }
        .no-programmes, .verification-message {
            font-size: 14px;
            margin-top: 15px;
        }
        .nav-buttons {
            padding: 8px 0;
            margin-bottom: 15px;
        }
        .nav-buttons a {
            padding: 6px 12px;
            margin-right: 8px;
            font-size: 12px;
        }
        .metrics-container {
            flex-direction: row; /* Keep row direction */
            justify-content: space-between;
            gap: 15px;
            max-width: 100%; /* Full width for edge-to-edge */
        }
        .roi-circle-container {
            flex: 1;
            max-width: 150px;
        }
        .roi-circle {
            width: 120px;
            height: 120px;
        }
        .roi-circle svg {
            viewBox: "0 0 120 120";
        }
        .roi-circle .background-circle,
        .roi-circle .progress-circle {
            cx: 60;
            cy: 60;
            r: 55;
            stroke-width: 8;
        }
        .roi-circle .roi-text {
            font-size: 16px;
        }
        .programme-name {
            font-size: 12px;
            margin-bottom: 8px;
        }
        .progress-bar-container {
            flex: 4;
            width: 100%;
            max-width: none; /* Allow full expansion */
        }
        .progress-bar {
            height: 40px;
        }
        .progress-text {
            font-size: 12px;
            right: 8px;
        }
    }
    /* Media query for screens up to 400px */
    @media screen and (max-width: 400px) {
        .programme-group {
            max-width: 100%;
            margin-bottom: 20px;
        }
        .metrics-container {
            flex-direction: row; /* Keep row direction */
            justify-content: space-between;
            gap: 10px;
            max-width: 100%; /* Full width for edge-to-edge */
        }
        .roi-circle-container {
            flex: 1;
            max-width: 120px;
        }
        .roi-circle {
            width: 100px;
            height: 100px;
        }
        .roi-circle svg {
            viewBox: "0 0 100 100";
        }
        .roi-circle .background-circle,
        .roi-circle .progress-circle {
            cx: 50;
            cy: 50;
            r: 45;
            stroke-width: 6;
        }
        .roi-circle .roi-text {
            font-size: 14px;
        }
        .programme-name {
            font-size: 10px;
            margin-bottom: 6px;
        }
        .progress-bar-container {
            flex: 4;
            width: 100%;
            max-width: none; /* Allow full expansion */
        }
        .progress-bar {
            height: 30px;
        }
        .progress-text {
            font-size: 10px;
            right: 6px;
        }
    }
/* Styling for ROI circle text */
.roi-circle .roi-text {
    position: absolute;
    top: 50%;
    left: 50%;
    transform: translate(-50%, -50%);
    font-family: Arial, sans-serif;
    font-weight: bold;
    color: black;
}

/* Ensure chart canvas is properly sized */
.programme-chart canvas {
    max-width: 100%;
    height: 300px; /* Adjust as needed to ensure labels are not clipped */
}

/* Optional: Fallback styling for chart labels */
.chart-roi-label {
    font-family: Arial, sans-serif;
    color: black;
}
</style>