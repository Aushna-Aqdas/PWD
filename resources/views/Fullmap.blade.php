<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Heat Map</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/leaflet/1.9.4/leaflet.min.css" />
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: Arial, sans-serif; }
        #fullScreenMap { height: 100vh; width: 100vw; }
        .map-title {
            position: absolute;
            top: 20px;
            left: 50%;
            transform: translateX(-50%);
            background: rgba(255, 255, 255, 0.9);
            padding: 10px 20px;
            border-radius: 8px;
            z-index: 1000;
            font-weight: bold;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }

        /* Custom CSS for polygon styling */
        .district-polygon {
            stroke: white !important;
            stroke-width: 2.4 !important;
            fill: transparent !important;
            fill-opacity: 0 !important;
        }
    </style>
</head>
<body>
    <div id="map" style="height: 100vh; width: 100vw;"></div>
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
                
                try {
                    await this.loadData();
                    this.renderDistricts();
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

            showErrorStats() {
                // Load sample data for demonstration when API fails
                this.loadSampleData();
            }

            loadSampleData() {
                // Sample data matching controller structure
                this.districtData = [
                    { district: "Lahore", total_pwds: 20000, verified_count: 15000, cr: 12000, pending_count: 3000, distribution_percentage: "80.0", Open_account: 14500 },
                    { district: "Faisalabad", total_pwds: 12000, verified_count: 8500, cr: 6800, pending_count: 1700, distribution_percentage: "80.0", Open_account: 8200 },
                    { district: "Rawalpindi", total_pwds: 10000, verified_count: 7200, cr: 5400, pending_count: 1800, distribution_percentage: "75.0", Open_account: 7000 },
                    { district: "Multan", total_pwds: 9500, verified_count: 6800, cr: 5100, pending_count: 1700, distribution_percentage: "75.0", Open_account: 6600 },
                    { district: "Gujranwala", total_pwds: 8000, verified_count: 5500, cr: 3850, pending_count: 1650, distribution_percentage: "70.0", Open_account: 5300 }
                ];
                
                this.summary = {
                    total_districts: 36,
                    totalVerified: 65000,
                    totalAccounts: 58500,
                    totalDistributed: 45200,
                    overall_distribution_rate: "69.5"
                };
                
                this.renderDistricts();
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
                    
                    // Create popup content - matching controller data structure
                    const popupContent = `
                        <div onclick="window.open('/district/${encodeURIComponent(district.district)}', '_blank')" 
                            style="cursor: pointer; font-family: Arial, sans-serif;">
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
                // This is a full-screen map without stats cards, so this function is minimal
                if (!this.summary) {
                    console.log('No summary data available');
                    return;
                }

                console.log('Full-screen map loaded with summary:', this.summary);
            }

            showError() {
                console.error('Error loading heatmap data');
            }
        }

        // Initialize the heat map when page loads
        document.addEventListener('DOMContentLoaded', () => {
            new PunjabHeatMap();
        });
    </script>
</body>
</html>