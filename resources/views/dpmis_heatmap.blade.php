<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>DPMIS Heat Map</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/leaflet/1.9.4/leaflet.min.css" />
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #8495e4 0%, #8495e4 0%);
            min-height: 100vh;
        }

        .container { max-width: 1400px; margin: 0 auto; padding: 20px; }

        .header {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
            border-radius: 15px;
            padding: 25px;
            margin-bottom: 20px;
            box-shadow: 0 8px 32px rgba(31, 38, 135, 0.37);
            text-align: center;
        }

        .header h1 { color: #2d3748; font-size: 2.2rem; font-weight: 700; margin-bottom: 8px; }
        .header p { color: #4a5568; font-size: 1.1rem; }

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
        .stat-card:hover { transform: translateY(-2px); }

        .stat-value { font-size: 2rem; font-weight: bold; color: #2d3748; margin-bottom: 5px; }
        .stat-inprocess .stat-value { font-size: 1.4rem; }
        .stat-certified .stat-value { font-size: 1.4rem; }

        .stat-label { color: #000000; font-size: 0.9rem; text-transform: uppercase; letter-spacing: 0.5px; }

        .stat-total { background-color: #e16782; color: white; }        /* Red */
        .stat-inprocess { background-color: #efe4af; color: #1a202c; }   /* Yellow */
        .stat-certified { background-color: #588469; color: white; }     /* Dark Green */
        .stat-rate { background-color: #d3d0d8; color: white; }          /* Purple */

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

        #map { height: 100%; width: 100%; }

        .loading { display: flex; justify-content: center; align-items: center; height: 200px; color: #4a5568; }

        .error-message {
            background: #fed7d7; color: #9b2c2c; padding: 10px;
            border-radius: 5px; margin: 10px 0; text-align: center;
        }

        @media (max-width: 768px) {
            .main-content { height: 400px; max-width: 100%; }
            .stats-grid { grid-template-columns: repeat(2, 1fr); }
            .header h1 { font-size: 1.8rem; }
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>DPMIS Heat Map</h1>
        </div>

        <div class="stats-grid" id="statsGrid">
            <div class="stat-card stat-total">
                <div class="stat-value" id="totalOverall">-</div>
                <div class="stat-label">Total Cases</div>
            </div>
            <div class="stat-card stat-inprocess">
                <div class="stat-value" id="totalInProcess">-</div>
                <div class="stat-label">In Process</div>
            </div>
            <div class="stat-card stat-certified">
                <div class="stat-value" id="totalCertified">-</div>
                <div class="stat-label">Certified</div>
            </div>
            <div class="stat-card stat-rate">
                <div class="stat-value" id="certificationRate">-</div>
                <div class="stat-label">Certification Rate</div>
            </div>
        </div>

        <div class="main-content">
            <div id="map"></div>
        </div>
    </div>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/leaflet/1.9.4/leaflet.min.js"></script>
    <script>
        class DpmisHeatMap {
            constructor() {
                this.map = null;
                this.markers = [];
                this.districtData = [];
                this.summary = null;
                this.init();
            }

            async init() {
                this.initMap();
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
                this.map = L.map('map').setView([31.1471, 72.7478], 8);

                L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                    attribution: '© OpenStreetMap contributors'
                }).addTo(this.map);

                const punjabBounds = [[28.5, 69.5], [34.5, 75.5]];
                this.map.setMaxBounds(punjabBounds);
                this.map.setMinZoom(7);
                this.map.setMaxZoom(12);
            }

            showLoadingStats() {
                document.getElementById('totalOverall').textContent = '-';
                document.getElementById('totalInProcess').textContent = '-';
                document.getElementById('totalCertified').textContent = '-';
                document.getElementById('certificationRate').textContent = '-';
            }

            showErrorStats() {
                document.getElementById('totalOverall').textContent = '-';
                document.getElementById('totalInProcess').textContent = '-';
                document.getElementById('totalCertified').textContent = '-';
                document.getElementById('certificationRate').textContent = '-';
            }

            async loadData() {
                const response = await fetch('/dpmis-heatmap/data');
                if (!response.ok) throw new Error(`HTTP error! status: ${response.status}`);

                const result = await response.json();
                if (result.success) {
                    this.districtData = result.data || [];
                    this.summary = result.summary || {};
                } else {
                    throw new Error('API returned success: false');
                }
            }

            // total = red (outer). in_process and certified are complementary slices
            // of total (NOT nested subsets), so each is sized as its own share of
            // total rather than chained off each other.
            getCircleSizes(total, inProcess, certified, maxVal) {
                const minSize = 16;
                const maxSize = 48;

                let outerSize = 0;
                if (total > 0 && maxVal > 0) {
                    outerSize = minSize + (total / maxVal) * (maxSize - minSize);
                }

                let middleSize = 0;
                if (inProcess > 0 && total > 0) {
                    middleSize = outerSize * (inProcess / total);
                }

                let innerSize = 0;
                if (certified > 0 && total > 0) {
                    innerSize = outerSize * (certified / total);
                }

                return { outerSize, middleSize, innerSize };
            }

            renderDistricts() {
                const districtCoords = {
                    "Attock": [33.7667, 72.3667], "Bahawalnagar": [29.9983, 73.2536],
                    "Bahawalpur": [29.3956, 71.6836], "Bhakkar": [31.6333, 71.0667],
                    "Chakwal": [32.9333, 72.85], "Chiniot": [31.7167, 72.9833],
                    "Dera Ghazi Khan": [30.05, 70.6333], "Faisalabad": [31.4167, 73.0833],
                    "Gujranwala": [32.15, 74.1833], "Gujrat": [32.5736, 74.0785],
                    "Hafizabad": [32.0709, 73.688], "Jhang": [31.275, 72.3167],
                    "Jhelum": [32.9333, 73.7333], "Kasur": [31.1167, 74.45],
                    "Khanewal": [30.3, 71.9333], "Khushab": [32.3, 72.35],
                    "Lahore": [31.5497, 74.3436], "Layyah": [30.9667, 70.9333],
                    "Lodhran": [29.5167, 71.6333], "Mandi Bahauddin": [32.5833, 73.5],
                    "Mianwali": [32.5833, 71.5333], "Multan": [30.2, 71.45],
                    "Muzaffargarh": [30.0667, 71.2], "Narowal": [32.1, 74.8833],
                    "Nankana Sahib": [31.45, 73.7167], "Okara": [30.8, 73.45],
                    "Pakpattan": [30.35, 73.3833], "Rahim Yar Khan": [28.4202, 70.2952],
                    "Rajanpur": [29.1038, 70.3256], "Rawalpindi": [33.6007, 73.0679],
                    "Sahiwal": [30.6667, 73.1], "Sargodha": [32.0836, 72.6711],
                    "Sheikhupura": [31.7131, 73.9783], "Sialkot": [32.5, 74.5333],
                    "Toba Tek Singh": [30.9667, 72.4833], "Vehari": [30.0333, 72.35]
                };

                const maxVal = Math.max(...this.districtData.map(d => parseInt(d.total) || 0));

                this.districtData.forEach((district) => {
                    const coords = districtCoords[district.district] || [31.1471, 72.7478];

                    const getNumericValue = (value) => {
                        const num = parseInt(value) || parseFloat(value) || 0;
                        return isNaN(num) ? 0 : num;
                    };

                    const total = getNumericValue(district.total);
                    const inProcess = getNumericValue(district.in_process);
                    const certified = getNumericValue(district.certified);

                    const sizes = this.getCircleSizes(total, inProcess, certified, maxVal);

                    const popupContent = `
                        <div style="cursor: pointer; font-family: Arial, sans-serif;" onclick="window.openDistrictPage && window.openDistrictPage('${district.district}')">
                            <h4>${district.district}</h4>
                            <p style="color: #e16782;"><strong>Total:</strong> ${total.toLocaleString()}</p>
                            <p style="color: #b7a90a;"><strong>In Process:</strong> ${inProcess.toLocaleString()}</p>
                            <p style="color: #588469;"><strong>Certified:</strong> ${certified.toLocaleString()}</p>
                            <p><strong>Certification Rate:</strong> ${district.distribution_percentage || 0}%</p>
                            <p style="color: blue; text-decoration: underline; margin-top: 10px;">Click to view Tehsils →</p>
                        </div>
                    `;

                    if (sizes.outerSize > 0) {
                        const outerMarker = L.circleMarker(coords, {
                            radius: sizes.outerSize, fillColor: '#e16782', color: '#ffffff',
                            weight: 2, opacity: 1, fillOpacity: 0.8
                        }).addTo(this.map);
                        outerMarker.bindPopup(popupContent);
                        this.markers.push(outerMarker);
                    }

                    if (sizes.middleSize > 0) {
                        const middleMarker = L.circleMarker(coords, {
                            radius: sizes.middleSize, fillColor: '#FFD700', color: '#ffffff',
                            weight: 1, opacity: 1, fillOpacity: 0.9
                        }).addTo(this.map);
                        middleMarker.bindPopup(popupContent);
                        this.markers.push(middleMarker);
                    }

                    if (sizes.innerSize > 0) {
                        const innerMarker = L.circleMarker(coords, {
                            radius: sizes.innerSize, fillColor: '#588469', color: '#ffffff',
                            weight: 1, opacity: 1, fillOpacity: 1
                        }).addTo(this.map);
                        innerMarker.bindPopup(popupContent);
                        this.markers.push(innerMarker);
                    }
                });
            }

            updateStats() {
                if (!this.summary) return;

                document.getElementById('totalOverall').textContent =
                    this.summary.totalOverall ? this.summary.totalOverall.toLocaleString() : '-';
                document.getElementById('totalInProcess').textContent =
                    this.summary.totalInProcess ? this.summary.totalInProcess.toLocaleString() : '-';
                document.getElementById('totalCertified').textContent =
                    this.summary.totalCertified ? this.summary.totalCertified.toLocaleString() : '-';
                document.getElementById('certificationRate').textContent =
                    this.summary.overall_certification_rate ? this.summary.overall_certification_rate + '%' : '-';
            }
        }

        window.openDistrictPage = function(districtName) {
            window.open(`/dpmis-district/${encodeURIComponent(districtName)}`, '_blank');
        };

        document.addEventListener('DOMContentLoaded', () => {
            new DpmisHeatMap();
        });
    </script>
</body>
</html>