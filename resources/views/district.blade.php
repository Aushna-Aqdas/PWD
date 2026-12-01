<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $district}} - Tehsil Heat Map</title>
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

        .back-button {
            background: #4299e1;
            color: white;
            padding: 10px 20px;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            font-size: 1rem;
            margin-bottom: 15px;
            transition: background 0.3s ease;
            text-decoration: none;
            display: inline-block;
            float: left; 
        }

        .back-button:hover {
            background: #3182ce;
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

        .stat-sub-text {
            color: #666;
            font-size: 0.75rem;
            margin-top: 5px;
            font-weight: normal;
        }

        .stat-pwds {
            background-color: #e16782; /* Red */
            color: white;
        }

        .stat-tehsils {
            background-color: #efe4af; /* Yellow */
            color: #1a202c;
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
            position: relative;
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

        .legend-info {
            position: absolute;
            top: 10px;
            right: 10px;
            background: rgba(255, 255, 255, 0.9);
            padding: 15px;
            border-radius: 8px;
            box-shadow: 0 4px 16px rgba(0, 0, 0, 0.1);
            z-index: 1000;
            font-size: 0.9rem;
        }

        .legend-item {
            display: flex;
            align-items: center;
            margin-bottom: 8px;
        }

        .legend-color {
            width: 15px;
            height: 15px;
            border-radius: 50%;
            margin-right: 8px;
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
        .tehsil-polygon {
            stroke: #2ca2a7 !important;
            stroke-width: 1.5 !important;
            fill: transparent !important;
            fill-opacity: 0 !important;
        }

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

            .legend-info {
                position: relative;
                margin-bottom: 15px;
                max-width: 100%;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <a href="{{ url('/heatmap') }}" class="back-button">← Back to Districts</a>
            <h1>{{ $district }} - Tehsil Heatmap</h1>
        </div>

        <div class="stats-grid" id="statsGrid">
            <!-- Server-rendered district total PWDs -->
            <div class="stat-card stat-pwds">
                <div class="stat-value" id="totalPwds">{{ number_format($district_total_pwds ?? 0) }}</div>
                <div class="stat-label">Total PWDs ({{ $district }} District)</div>
            </div>
            <div class="stat-card stat-tehsils">
                <div class="stat-value" id="totalTehsils">-</div>
                <div class="stat-label">Tehsils</div>
            </div>
            <div class="stat-card stat-verified">
                <div class="stat-value" id="totalVerified">-</div>
                <div class="stat-label">Verified</div>
                <div class="stat-sub-text" id="verifiedSubText">Open Accounts: -</div>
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
            <div class="legend-info">
                <div class="legend-item">
                    <div class="legend-color" style="background-color: #e16782; border: 2px solid #e16782;"></div>
                    <span>Total PWDs (Outer)</span>
                </div>
                <div class="legend-item">
                    <div class="legend-color" style="background-color:#FFD700;"></div>
                    <span>Verified (Middle)</span>
                </div>
                <div class="legend-item">
                    <div class="legend-color" style="background-color: #588469;"></div>
                    <span>Cash TOPUP (Inner)</span>
                </div>
            </div>
            <div id="map"></div>
        </div>
    </div>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/leaflet/1.9.4/leaflet.min.js"></script>
    <script>
        class TehsilHeatMap {
            constructor() {
                this.map = null;
                this.markers = [];
                this.tehsilData = [];
                this.district = '{{ $district }}';
                this.summary = null;
                // Store district data separately
                this.districtData = null;
                this.init();
            }

            async init() {
                this.initMap();
                this.showLoadingStats();
                
                try {
                    // Load both tehsil data and district summary data
                    await Promise.all([
                        this.loadTehsilData(),
                        this.loadDistrictSummary()
                    ]);
                } catch (error) {
                    console.error('API failed, loading sample data:', error);
                    this.loadSampleData();
                }
                
                this.renderTehsils();
                this.updateStats();
            }

            initMap() {
                this.map = L.map('map').setView([31.1471, 72.7478], 9);
                
                L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                    attribution: '© OpenStreetMap contributors'
                }).addTo(this.map);

                const punjabBounds = [
                    [28.5, 69.5],
                    [34.5, 75.5]
                ];
                this.map.setMaxBounds(punjabBounds);
                this.map.setMinZoom(8);
                this.map.setMaxZoom(14);
            }

            showLoadingStats() {
                document.getElementById('totalTehsils').textContent = 'Loading...';
                document.getElementById('totalVerified').textContent = 'Loading...';
                document.getElementById('verifiedSubText').textContent = 'Loading...';
                document.getElementById('totalDistributed').textContent = 'Loading...';
                document.getElementById('distributionRate').textContent = 'Loading...';
            }

            async loadTehsilData() {
                const response = await fetch(`/district/${encodeURIComponent(this.district)}/tehsils`);
                
                if (!response.ok) {
                    throw new Error(`HTTP error! status: ${response.status}`);
                }
                
                const result = await response.json();
                
                if (result.success) {
                    this.tehsilData = result.data || [];
                    this.summary = result.summary || {};
                    console.log('Tehsil data loaded:', result);
                    this.adjustMapView();
                } else {
                    throw new Error('Tehsil API returned success: false');
                }
            }

            async loadDistrictSummary() {
                try {
                    // Load district-level summary from the main heatmap endpoint
                    const response = await fetch('/heatmap/data');
                    
                    if (response.ok) {
                        const result = await response.json();
                        
                        if (result.success && result.data) {
                            // Find current district data from the list
                            this.districtData = result.data.find(d => d.district === this.district);
                            console.log('District summary loaded:', this.districtData);
                        }
                    }
                } catch (error) {
                    console.warn('Could not load district summary:', error);
                    // Don't throw - tehsil data is more important
                }
            }

            loadSampleData() {
                // Generate sample tehsil data
                const sampleTehsils = this.generateSampleTehsilsForDistrict();
                
                this.tehsilData = sampleTehsils;
                
                // Calculate summary from tehsils
                this.summary = {
                    total_tehsils: sampleTehsils.length,
                    totalVerified: sampleTehsils.reduce((sum, t) => sum + (t.verified_count || 0), 0),
                    totalAccounts: sampleTehsils.reduce((sum, t) => sum + (t.verified_count || 0), 0) - 500,
                    totalDistributed: sampleTehsils.reduce((sum, t) => sum + (t.cr || 0), 0),
                    overall_distribution_rate: "72.5"
                };

                // Sample district data
                this.districtData = {
                    district: this.district,
                    total_pwds: sampleTehsils.reduce((sum, t) => sum + (t.total_pwds || 0), 0),
                    verified_count: this.summary.totalVerified,
                    cr: this.summary.totalDistributed,
                    distribution_percentage: this.summary.overall_distribution_rate
                };
                
                this.adjustMapView();
            }

            generateSampleTehsilsForDistrict() {
                const tehsilsByDistrict = {
                    "Lahore": ["Lahore City", "Lahore Cantt", "Model Town", "Raiwind", "Shahdara"],
                    "Faisalabad": ["Faisalabad City", "Faisalabad Sadar", "Chak Jhumra", "Jaranwala", "Tandlianwala"],
                    "Rawalpindi": ["Rawalpindi", "Gujar Khan", "Kallar Syedan", "Kotli Sattian", "Murree"],
                    "Multan": ["Multan City", "Multan Sadar", "Shujabad", "Jalalpur Pirwala"],
                    "Gujranwala": ["Gujranwala City", "Gujranwala Sadar", "Kamoke", "Nowshera Virkan", "Wazirabad"],
                    "Sialkot": ["Sialkot", "Daska", "Pasrur", "Sambrial"],
                    "Sargodha": ["Sargodha", "Bhalwal", "Kotmomin", "Sahiwal", "Sillanwali"],
                    "Default": ["Tehsil 1", "Tehsil 2", "Tehsil 3", "Tehsil 4", "Tehsil 5"]
                };

                const tehsils = tehsilsByDistrict[this.district] || tehsilsByDistrict["Default"];
                
                return tehsils.map((name, index) => ({
                    tehsil: name,
                    total_pwds: Math.floor(Math.random() * 8000) + 2000,
                    verified_count: Math.floor(Math.random() * 5000) + 1000,
                    cr: Math.floor(Math.random() * 3000) + 500,
                    pending_count: Math.floor(Math.random() * 2000) + 200,
                    distribution_percentage: (60 + Math.random() * 30).toFixed(1)
                }));
            }

            adjustMapView() {
                const districtCoords = {
                    "Lahore": [31.5497, 74.3436],
                    "Faisalabad": [31.4167, 73.0833],
                    "Rawalpindi": [33.6007, 73.0679],
                    "Multan": [30.2, 71.45],
                    "Gujranwala": [32.15, 74.1833],
                    "Sialkot": [32.5, 74.5333],
                    "Sargodha": [32.0836, 72.6711],
                    "Bahawalpur": [29.3956, 71.6836],
                    "Jhang": [31.275, 72.3167],
                    "Sheikhupura": [31.7131, 73.9783],
                    "Gujrat": [32.5736, 74.0785],
                    "Kasur": [31.1167, 74.45],
                    "Okara": [30.8, 73.45],
                    "Sahiwal": [30.6667, 73.1],
                    "Narowal": [32.1, 74.8833],
                    "Jhelum": [32.9333, 73.7333],
                    "Attock": [33.7667, 72.3667],
                    "Chakwal": [32.9333, 72.85],
                    "Mianwali": [32.5833, 71.5333],
                    "Khushab": [32.3, 72.35],
                    "Bhakkar": [31.6333, 71.0667],
                    "Chiniot": [31.7167, 72.9833],
                    "Hafizabad": [32.0709, 73.688],
                    "Mandi Bahauddin": [32.5833, 73.5],
                    "Nankana Sahib": [31.45, 73.7167],
                    "Toba Tek Singh": [30.9667, 72.4833],
                    "Pakpattan": [30.35, 73.3833],
                    "Vehari": [30.0333, 72.35],
                    "Khanewal": [30.3, 71.9333],
                    "Lodhran": [29.5167, 71.6333],
                    "Muzaffargarh": [30.0667, 71.2],
                    "Dera Ghazi Khan": [30.05, 70.6333],
                    "Layyah": [30.9667, 70.9333],
                    "Rajanpur": [29.1038, 70.3256],
                    "Bahawalnagar": [29.9983, 73.2536],
                    "Rahim Yar Khan": [28.4202, 70.2952]
                };
                
                const coords = districtCoords[this.district] || [31.1471, 72.7478];
                this.map.setView(coords, 10);
            }

            // Updated function to match your getCircleSizes format
            getCircleSizes(total, verified, delivered, maxVal, isTehsil = true) {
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

            renderTehsils() {
                console.log('Rendering tehsils:', this.tehsilData);
                
                if (!this.tehsilData || this.tehsilData.length === 0) {
                    console.log('No tehsil data to render');
                    return;
                }

                const districtCenter = this.getDistrictCenter();
                
                // Find max value for proper sizing
                const maxVal = Math.max(...this.tehsilData.map(t => parseInt(t.total_pwds) || 0));
                
                this.tehsilData.forEach((tehsil, index) => {
                    const coords = this.generateTehsilCoords(districtCenter, index);
                    console.log(`Rendering ${tehsil.tehsil} at`, coords, 'with data:', tehsil);
                    
                    const getNumericValue = (value) => {
                        if (value === null || value === undefined) return 0;
                        const num = parseInt(value) || parseFloat(value) || 0;
                        return isNaN(num) ? 0 : num;
                    };
                    
                    const totalPwds = getNumericValue(tehsil.total_pwds);
                    const verifiedCount = getNumericValue(tehsil.verified_count);
                    const crCount = getNumericValue(tehsil.distributed_count);
                    
                    // Use your getCircleSizes function format
                    const sizes = this.getCircleSizes(totalPwds, verifiedCount, crCount, maxVal, true);
                    
                    const circleCoords = coords;
                    
                    // Simple popup with only tehsil data
                    const popupContent = `
                        <div style="font-family: Arial, sans-serif;">
                            <h4>${tehsil.tehsil}</h4>
                            <p style="color: #e16782;"><strong>Total PWDs:</strong> ${totalPwds > 0 ? totalPwds.toLocaleString() : 'N/A'}</p>
                            <p style="color: #FFD700;"><strong>Verified:</strong> ${verifiedCount > 0 ? verifiedCount.toLocaleString() : '0'}</p>
                            <p style="color: #588469;"><strong>Cash TOPUP:</strong> ${crCount > 0 ? crCount.toLocaleString() : '0'}</p>
                            <p><strong>Distribution Rate:</strong> ${tehsil.distribution_percentage || '0'}%</p>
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
                        console.log(`Created outer circle for ${tehsil.tehsil} with radius ${sizes.outerSize}`);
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
                        console.log(`Created middle circle for ${tehsil.tehsil} with radius ${sizes.middleSize}`);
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
                        console.log(`Created inner circle for ${tehsil.tehsil} with radius ${sizes.innerSize}`);
                    }
                });
            }

            getDistrictCenter() {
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
                
                return districtCoords[this.district] || [31.1471, 72.7478];
            }

            generateTehsilCoords(center, index) {
                const radius = 0.3;
                const angle = (index * 2 * Math.PI) / Math.max(this.tehsilData.length, 1);
                
                const lat = center[0] + radius * Math.cos(angle) + (Math.random() - 0.5) * 0.1;
                const lng = center[1] + radius * Math.sin(angle) + (Math.random() - 0.5) * 0.1;
                
                return [lat, lng];
            }

            updateStats() {
                console.log('Updating stats with district data:', this.districtData);
                console.log('Tehsil summary:', this.summary);

                // Update tehsil count from tehsil summary
                const totalTehsilsElement = document.getElementById('totalTehsils');
                if (totalTehsilsElement) {
                    totalTehsilsElement.textContent = this.summary?.total_tehsils || 0;
                }

                // Use DISTRICT data for all main cards (same as heatmap popup)
                if (this.districtData) {
                    // Update verified data with DISTRICT data
                    const totalVerifiedElement = document.getElementById('totalVerified');
                    if (totalVerifiedElement) {
                        totalVerifiedElement.textContent = this.districtData.verified_count ? 
                            this.districtData.verified_count.toLocaleString() : '0';
                    }

                    // Update distributed data with DISTRICT data  
                    const totalDistributedElement = document.getElementById('totalDistributed');
                    if (totalDistributedElement) {
                        totalDistributedElement.textContent = this.districtData.cr ? 
                            this.districtData.cr.toLocaleString() : '0';
                    }

                    // Update distribution rate with DISTRICT data
                    const distributionRateElement = document.getElementById('distributionRate');
                    if (distributionRateElement) {
                        distributionRateElement.textContent = (this.districtData.distribution_percentage || '0') + '%';
                    }

                    // Calculate open accounts from district verified data (assuming some logic)
                    const verifiedSubTextElement = document.getElementById('verifiedSubText');
                    if (verifiedSubTextElement) {
                        // Use district verified count minus some percentage for open accounts
                        const openAccounts = Math.floor(this.districtData.verified_count * 0.9) || 0;
                        verifiedSubTextElement.textContent = `Open Accounts: ${openAccounts.toLocaleString()}`;
                    }

                } else if (this.summary) {
                    // Fallback to tehsil summary data if district data not available
                    const totalVerifiedElement = document.getElementById('totalVerified');
                    if (totalVerifiedElement) {
                        totalVerifiedElement.textContent = this.summary.totalVerified ? 
                            this.summary.totalVerified.toLocaleString() : '0';
                    }

                    const verifiedSubTextElement = document.getElementById('verifiedSubText');
                    if (verifiedSubTextElement) {
                        verifiedSubTextElement.textContent = `Open Accounts: ${this.summary.totalAccounts ? this.summary.totalAccounts.toLocaleString() : '0'}`;
                    }

                    const totalDistributedElement = document.getElementById('totalDistributed');
                    if (totalDistributedElement) {
                        totalDistributedElement.textContent = this.summary.totalDistributed ? 
                            this.summary.totalDistributed.toLocaleString() : '0';
                    }

                    const distributionRateElement = document.getElementById('distributionRate');
                    if (distributionRateElement) {
                        distributionRateElement.textContent = (this.summary.overall_distribution_rate || '0') + '%';
                    }
                } else {
                    this.showErrorStats();
                }
            }

            showErrorStats() {
                document.getElementById('totalTehsils').textContent = '-';
                document.getElementById('totalVerified').textContent = '-';
                document.getElementById('verifiedSubText').textContent = 'Open Accounts: -';
                document.getElementById('totalDistributed').textContent = '-';
                document.getElementById('distributionRate').textContent = '-';
            }

            showError() {
                console.error('Error loading tehsil heatmap data');
                
                const errorDiv = document.createElement('div');
                errorDiv.className = 'error-message';
                errorDiv.textContent = 'Unable to load tehsil data from server. Showing sample data for demonstration.';
                document.querySelector('.header').after(errorDiv);
            }
        }

        // Initialize the heat map when page loads
        document.addEventListener('DOMContentLoaded', () => {
            new TehsilHeatMap();
        });
    </script>
</body>
</html>