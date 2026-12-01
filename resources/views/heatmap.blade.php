<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Heat Map</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/leaflet/1.9.4/leaflet.min.css" />
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #8495e4 0%, #8495e4 0%);
            min-height: 100vh;
        }

        .container {
            max-width: 1400px;
            margin: 0 auto;
            padding: 20px;
        }

        .header {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
            border-radius: 15px;
            padding: 25px;
            margin-bottom: 20px;
            box-shadow: 0 8px 32px rgba(31, 38, 135, 0.37);
            text-align: center;
        }

        .header h1 {
            color: #2d3748;
            font-size: 2.2rem;
            font-weight: 700;
            margin-bottom: 8px;
        }

        .header p {
            color: #4a5568;
            font-size: 1.1rem;
        }

        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 15px;
            margin-bottom: 20px;
        }

        .stat-card {
            background: rgba(255, 255, 255, 0.9);
            backdrop-filter: blur(10px);
            border-radius: 12px;
            padding: 20px;
            text-align: center;
            box-shadow: 0 4px 16px rgba(0, 0, 0, 0.1);
            transition: transform 0.3s ease;
        }

        .stat-card:hover {
            transform: translateY(-2px);
        }

        .stat-value {
            font-size: 2rem;
            font-weight: bold;
            color: #2d3748;
            margin-bottom: 5px;
        }

        .stat-verified .stat-value {
            font-size: 1.4rem;
        }

        .stat-distributed .stat-value {
            font-size: 1.4rem;
        }

        .stat-label {
            color: #000000;
            font-size: 0.9rem;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .stat-pwds {
            background-color: #e16782; /* Red */
            color: white;
        }

        .stat-verified {
            background-color: #6fce92; /* Green */
            color: white;
        }

        .stat-accounts {
            background-color: #6f99dc; /* Blue */
            color: white;
        }

        .stat-distributed {
            background-color: #588469; /* Dark Green */
            color: white;
        }

        .stat-rate {
            background-color: #d3d0d8; /* Purple */
            color: white;
        }

        .main-content {
            background: white;
            border-radius: 15px;
            overflow: hidden;
            box-shadow: 0 8px 32px rgba(31, 38, 135, 0.37);
            height: 600px;
            max-width: 1200px;
            margin: 0 auto;
            cursor: pointer;
            position: relative;
        }

        .main-content::before {
            content: "Click to open full screen map";
            position: absolute;
            top: 10px;
            right: 15px;
            background: rgba(0, 0, 0, 0.7);
            color: white;
            padding: 5px 10px;
            border-radius: 5px;
            font-size: 0.8rem;
            z-index: 1000;
            opacity: 0;
            transition: opacity 0.3s ease;
        }

        .main-content:hover::before {
            opacity: 1;
        }

        #map {
            height: 100%;
            width: 100%;
        }

        .loading {
            display: flex;
            justify-content: center;
            align-items: center;
            height: 200px;
            color: #4a5568;
        }

        .error-message {
            background: #fed7d7;
            color: #9b2c2c;
            padding: 10px;
            border-radius: 5px;
            margin: 10px 0;
            text-align: center;
        }

        /* Custom CSS for polygon styling */
        .district-polygon {
            stroke: white !important;
            stroke-width: 2.4 !important;
            fill: transparent !important;
            fill-opacity: 0 !important;
        }

        @media (max-width: 768px) {
            .main-content {
                height: 400px;
                max-width: 100%;
            }
            
            .stats-grid {
                grid-template-columns: repeat(2, 1fr);
            }
            
            .header h1 {
                font-size: 1.8rem;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>Himmat Card</h1>
        </div>

        <div class="stats-grid" id="statsGrid">
            <div class="stat-card stat-pwds">                 
                <div class="stat-value" id="totalPwds">{{ number_format($total_no ?? 0) }}</div>                 
                <div class="stat-label">Total PWDs (Fit To Work No)</div>             
            </div>
            <div class="stat-card stat-verified">
                <div class="stat-value" id="totalVerified">-</div>
                <div class="stat-label">Verified</div>
                <div style="font-size: 0.75rem; margin-top: 5px; opacity: 0.9;">
                    Open Accounts: <span id="totalAccounts">-</span>
                </div>
            </div>
            <div class="stat-card stat-distributed">
                <div class="stat-value" id="totalDistributed">-</div>
                <div class="stat-label">Cash TOPUP</div>
            </div>
            <div class="stat-card stat-rate">
                <div class="stat-value" id="distributionRate">-</div>
                <div class="stat-label">Distribution Rate</div>
            </div>
        </div>

        <div class="main-content">
            <div id="map"></div>
        </div>
    </div>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/leaflet/1.9.4/leaflet.min.js"></script>
    <script>
        class PunjabHeatMap {
            constructor() {
                this.map = null;
                this.markers = [];
                this.districtData = [];
                this.summary = null;
                this.init();
            }

            async init() {
                this.initMap();
                
                // Show loading state
                this.showLoadingStats();
                
                try {
                    await this.loadData();
                    this.renderDistricts();
                    this.updateStats();
                } catch (error) {
                    console.error('Initialization failed:', error);
                    this.showErrorStats();
                }
            }

            initMap() {
                // Center specifically on Punjab, Pakistan with proper bounds
                this.map = L.map('map').setView([31.1471, 72.7478], 8);
                
                L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                    attribution: '© OpenStreetMap contributors'
                }).addTo(this.map);

                // Set max bounds to keep focus on Punjab
                const punjabBounds = [
                    [28.5, 69.5], // Southwest corner
                    [34.5, 75.5]  // Northeast corner
                ];
                this.map.setMaxBounds(punjabBounds);
                this.map.setMinZoom(7);
                this.map.setMaxZoom(12);
            }

            showLoadingStats() {
                // Don't show loading for PWDs card (it's server-rendered)
                document.getElementById('totalVerified').textContent = '-';
                document.getElementById('totalAccounts').textContent = '-';
                document.getElementById('totalDistributed').textContent = '-';
                document.getElementById('distributionRate').textContent = '-';
            }

            showErrorStats() {
                // Keep cards showing "-" when API fails (don't overwrite the PWDs card)
                document.getElementById('totalVerified').textContent = '-';
                document.getElementById('totalAccounts').textContent = '-';
                document.getElementById('totalDistributed').textContent = '-';
                document.getElementById('distributionRate').textContent = '-';
                
                // Load sample data for demonstration
                this.loadSampleData();
            }

            async loadData() {
                try {
                    const response = await fetch('/heatmap/data');
                    
                    if (!response.ok) {
                        throw new Error(`HTTP error! status: ${response.status}`);
                    }
                    
                    const result = await response.json();
                    
                    if (result.success) {
                        this.districtData = result.data || [];
                        this.summary = result.summary || {};
                        console.log('Data loaded successfully:', result);
                    } else {
                        throw new Error('API returned success: false');
                    }
                } catch (error) {
                    console.error('Error loading data:', error);
                    throw error;
                }
            }

            loadSampleData() {
                // Sample data for demonstration when API fails
                this.districtData = [
                    { district: "Lahore", total_pwds: 20000, verified_count: 15000, cr: 12000, pending_count: 3000, distribution_percentage: "80.0" },
                    { district: "Faisalabad", total_pwds: 12000, verified_count: 8500, cr: 6800, pending_count: 1700, distribution_percentage: "80.0" },
                    { district: "Rawalpindi", total_pwds: 10000, verified_count: 7200, cr: 5400, pending_count: 1800, distribution_percentage: "75.0" },
                    { district: "Multan", total_pwds: 9500, verified_count: 6800, cr: 5100, pending_count: 1700, distribution_percentage: "75.0" },
                    { district: "Gujranwala", total_pwds: 8000, verified_count: 5500, cr: 3850, pending_count: 1650, distribution_percentage: "70.0" }
                ];
                
                this.summary = {
                    total_districts: 36,
                    total_pwds: 250000,
                    totalVerified: 65000,
                    totalAccounts: 58500,
                    totalDistributed: 45200,
                    overall_distribution_rate: "69.5"
                };
                
                this.renderDistricts();
                this.updateStats();
            }

            // Updated function to match your getCircleSizes format
            getCircleSizes(total, verified, delivered, maxVal, isTehsil = false) {
                const baseSize = isTehsil ? 20 : 24;
                const minSize = isTehsil ? 14 : 16;
                const maxSize = isTehsil ? 40 : 48;

                let outerSize = 0;
                if (total > 0 && maxVal > 0) {
                    outerSize = minSize + (total / maxVal) * (maxSize - minSize);
                }

                let middleSize = 0;
                if (verified > 0 && total > 0) {
                    middleSize = outerSize * (verified / total);
                }

                let innerSize = 0;
                if (delivered > 0 && verified > 0) {
                    innerSize = middleSize * (delivered / verified);
                }

                return { outerSize, middleSize, innerSize };
            }

            // Updated function to match your getStyle format
            getStyle(feature, layerType) {
                return {
                    fillColor: '#ffffff',
                    fillOpacity: 0,
                    weight: layerType === 'tehsil' ? 1.5 : 2.4,
                    opacity: 1,
                    color: layerType === 'tehsil' ? '#2ca2a7' : 'white',
                    className: layerType === 'tehsil' ? 'tehsil-polygon' : 'district-polygon'
                };
            }

            renderDistricts() {
                // Punjab districts coordinates
                const districtCoords = {
                    "Attock": [33.7667, 72.3667],
                    "Bahawalnagar": [29.9983, 73.2536],
                    "Bahawalpur": [29.3956, 71.6836],
                    "Bhakkar": [31.6333, 71.0667],
                    "Chakwal": [32.9333, 72.85],
                    "Chiniot": [31.7167, 72.9833],
                    "Dera Ghazi Khan": [30.05, 70.6333],
                    "Faisalabad": [31.4167, 73.0833],
                    "Gujranwala": [32.15, 74.1833],
                    "Gujrat": [32.5736, 74.0785],
                    "Hafizabad": [32.0709, 73.688],
                    "Jhang": [31.275, 72.3167],
                    "Jhelum": [32.9333, 73.7333],
                    "Kasur": [31.1167, 74.45],
                    "Khanewal": [30.3, 71.9333],
                    "Khushab": [32.3, 72.35],
                    "Lahore": [31.5497, 74.3436],
                    "Layyah": [30.9667, 70.9333],
                    "Lodhran": [29.5167, 71.6333],
                    "Mandi Bahauddin": [32.5833, 73.5],
                    "Mianwali": [32.5833, 71.5333],
                    "Multan": [30.2, 71.45],
                    "Muzaffargarh": [30.0667, 71.2],
                    "Narowal": [32.1, 74.8833],
                    "Nankana Sahib": [31.45, 73.7167],
                    "Okara": [30.8, 73.45],
                    "Pakpattan": [30.35, 73.3833],
                    "Rahim Yar Khan": [28.4202, 70.2952],
                    "Rajanpur": [29.1038, 70.3256],
                    "Rawalpindi": [33.6007, 73.0679],
                    "Sahiwal": [30.6667, 73.1],
                    "Sargodha": [32.0836, 72.6711],
                    "Sheikhupura": [31.7131, 73.9783],
                    "Sialkot": [32.5, 74.5333],
                    "Toba Tek Singh": [30.9667, 72.4833],
                    "Vehari": [30.0333, 72.35]
                };

                console.log('Rendering districts:', this.districtData);

                // Find max value for proper sizing
                const maxVal = Math.max(...this.districtData.map(d => parseInt(d.total_pwds) || 0));

                this.districtData.forEach((district, index) => {
                    const coords = districtCoords[district.district] || [31.1471, 72.7478];
                    
                    console.log(`Processing district: ${district.district}`, {
                        total_pwds: district.total_pwds,
                        verified_count: district.verified_count,
                        cr: district.cr
                    });

                    // Helper function to safely get numeric value
                    const getNumericValue = (value) => {
                        if (value === null || value === undefined) return 0;
                        const num = parseInt(value) || parseFloat(value) || 0;
                        return isNaN(num) ? 0 : num;
                    };
                    
                    // Get numeric values for all fields
                    const totalPwds = getNumericValue(district.total_pwds);
                    const verifiedCount = getNumericValue(district.verified_count);
                    const crCount = getNumericValue(district.cr);
                    
                    // Use your getCircleSizes function format for DISTRICTS (not tehsils)
                    const sizes = this.getCircleSizes(totalPwds, verifiedCount, crCount, maxVal, false);
                    
                    // All circles at same coordinates (stacked)
                    const circleCoords = coords;
                    
                    // Create popup content
                    const popupContent = `
                        <div style="cursor: pointer; font-family: Arial, sans-serif;" onclick="window.openDistrictPage && window.openDistrictPage('${district.district}')">
                            <h4>${district.district}</h4>
                            <p style="color: #e16782;"><strong>Total PWDs (Fit To Work No):</strong> ${totalPwds > 0 ? totalPwds.toLocaleString() : 'N/A'}</p>
                            <p style="color: #FFD700;"><strong>Verified:</strong> ${verifiedCount > 0 ? verifiedCount.toLocaleString() : '0'}</p>
                            <p style="color: #588469;"><strong>Cash TOPUP:</strong> ${crCount > 0 ? crCount.toLocaleString() : '0'}</p>
                            <p><strong>Distribution Rate:</strong> ${district.distribution_percentage || 0}%</p>
                            <p style="color: blue; text-decoration: underline; margin-top: 10px;">Click to view Tehsils →</p>
                        </div>
                    `;
                    
                    // Outer circle (Total PWDs) - Red
                    if (sizes.outerSize > 0) {
                        const outerMarker = L.circleMarker(circleCoords, {
                            radius: sizes.outerSize,
                            fillColor: '#e16782',
                            color: '#ffffff',
                            weight: 2,
                            opacity: 1,
                            fillOpacity: 0.8
                        }).addTo(this.map);

                        outerMarker.bindPopup(popupContent);
                        this.markers.push(outerMarker);
                        console.log(`Created outer circle for ${district.district} with radius ${sizes.outerSize}`);
                    }

                    // Middle circle (Verified) - Yellow
                    if (sizes.middleSize > 0) {
                        const middleMarker = L.circleMarker(circleCoords, {
                            radius: sizes.middleSize,
                            fillColor: '#FFD700',
                            color: '#ffffff',
                            weight: 1,
                            opacity: 1,
                            fillOpacity: 0.9
                        }).addTo(this.map);

                        middleMarker.bindPopup(popupContent);
                        this.markers.push(middleMarker);
                        console.log(`Created middle circle for ${district.district} with radius ${sizes.middleSize}`);
                    }

                    // Inner circle (Cash TOPUP) - Dark Green
                    if (sizes.innerSize > 0) {
                        const innerMarker = L.circleMarker(circleCoords, {
                            radius: sizes.innerSize,
                            fillColor: '#588469',
                            color: '#ffffff',
                            weight: 1,
                            opacity: 1,
                            fillOpacity: 1
                        }).addTo(this.map);

                        innerMarker.bindPopup(popupContent);
                        this.markers.push(innerMarker);
                        console.log(`Created inner circle for ${district.district} with radius ${sizes.innerSize}`);
                    }
                });
            }

            updateStats() {
                if (!this.summary) {
                    console.log('No summary data available');
                    return;
                }

                console.log('Updating stats with:', this.summary);

                // Update the verified card
                const totalVerifiedElement = document.getElementById('totalVerified');
                if (totalVerifiedElement) {
                    totalVerifiedElement.textContent = this.summary.totalVerified ? this.summary.totalVerified.toLocaleString() : '-';
                }

                // Update open accounts (from controller: Open_account becomes totalAccounts in summary)
                const totalAccountsElement = document.getElementById('totalAccounts');
                if (totalAccountsElement) {
                    totalAccountsElement.textContent = this.summary.totalAccounts ? this.summary.totalAccounts.toLocaleString() : '-';
                }

                // Update distributed (using totalDistributed from summary, which corresponds to cr in controller)
                const totalDistributedElement = document.getElementById('totalDistributed');
                if (totalDistributedElement) {
                    totalDistributedElement.textContent = this.summary.totalDistributed ? this.summary.totalDistributed.toLocaleString() : '-';
                }

                // Update distribution rate
                const distributionRateElement = document.getElementById('distributionRate');
                if (distributionRateElement) {
                    distributionRateElement.textContent = this.summary.overall_distribution_rate ? this.summary.overall_distribution_rate + '%' : '-';
                }
            }
        }

        // Global function for district page navigation
        window.openDistrictPage = function(districtName) {
            if (typeof window !== 'undefined') {
                window.open(`/district/${encodeURIComponent(districtName)}`, '_blank');
            }
        };
        
        function setupFullScreenMap() {
            const mapContainer = document.querySelector('.main-content');
            if (!mapContainer) return;
            mapContainer.addEventListener('click', () => {
                if (typeof window !== 'undefined') {
                    window.location.href = '/fullmap';
                }
            });
        }

        // Initialize the heat map when page loads
        document.addEventListener('DOMContentLoaded', () => {
            new PunjabHeatMap();
            setupFullScreenMap();
        });

    </script>
</body>
</html>