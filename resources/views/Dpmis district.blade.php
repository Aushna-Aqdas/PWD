<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $district }} - Tehsil Heat Map</title>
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

        .back-button {
            background: #4299e1; color: white; padding: 10px 20px; border: none;
            border-radius: 8px; cursor: pointer; font-size: 1rem; margin-bottom: 15px;
            transition: background 0.3s ease; text-decoration: none; display: inline-block; float: left;
        }
        .back-button:hover { background: #3182ce; }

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
        .stat-sub-text { color: #666; font-size: 0.75rem; margin-top: 5px; font-weight: normal; }

        .stat-total { background-color: #e16782; color: white; }
        .stat-tehsils { background-color: #efe4af; color: #1a202c; }
        .stat-inprocess { background-color: #efe4af; color: #1a202c; }
        .stat-certified { background-color: #588469; color: white; }
        .stat-rate { background-color: #d3d0d8; color: white; }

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

        .legend-info {
            position: absolute; top: 10px; right: 10px;
            background: rgba(255, 255, 255, 0.9); padding: 15px; border-radius: 8px;
            box-shadow: 0 4px 16px rgba(0, 0, 0, 0.1); z-index: 1000; font-size: 0.9rem;
        }
        .legend-item { display: flex; align-items: center; margin-bottom: 8px; }
        .legend-color { width: 15px; height: 15px; border-radius: 50%; margin-right: 8px; }

        .error-message {
            background: #fed7d7; color: #9b2c2c; padding: 10px;
            border-radius: 5px; margin: 10px 0; text-align: center;
        }

        @media (max-width: 768px) {
            .main-content { height: 400px; max-width: 100%; }
            .stats-grid { grid-template-columns: repeat(2, 1fr); }
            .header h1 { font-size: 1.8rem; }
            .legend-info { position: relative; margin-bottom: 15px; max-width: 100%; }
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <a href="{{ url('/dpmis-heatmap') }}" class="back-button">← Back to Districts</a>
            <h1>{{ $district }} - Tehsil Heatmap</h1>
        </div>

        <div class="stats-grid" id="statsGrid">
            <div class="stat-card stat-total">
                <div class="stat-value" id="totalDistrict">{{ number_format($district_total ?? 0) }}</div>
                <div class="stat-label">Total ({{ $district }} District)</div>
            </div>
            <div class="stat-card stat-tehsils">
                <div class="stat-value" id="totalTehsils">-</div>
                <div class="stat-label">Tehsils</div>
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
            <div class="legend-info">
                <div class="legend-item">
                    <div class="legend-color" style="background-color: #e16782; border: 2px solid #e16782;"></div>
                    <span>Total (Outer)</span>
                </div>
                <div class="legend-item">
                    <div class="legend-color" style="background-color:#FFD700;"></div>
                    <span>In Process (Middle)</span>
                </div>
                <div class="legend-item">
                    <div class="legend-color" style="background-color: #588469;"></div>
                    <span>Certified (Inner)</span>
                </div>
            </div>
            <div id="map"></div>
        </div>
    </div>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/leaflet/1.9.4/leaflet.min.js"></script>
    <script>
        class DpmisTehsilHeatMap {
            constructor() {
                this.map = null;
                this.markers = [];
                this.tehsilData = [];
                this.district = '{{ $district }}';
                this.summary = null;
                this.init();
            }

            async init() {
                this.initMap();
                this.showLoadingStats();

                try {
                    await this.loadTehsilData();
                } catch (error) {
                    console.error('Failed to load tehsil data:', error);
                    this.showError();
                }

                this.renderTehsils();
                this.updateStats();
            }

            initMap() {
                this.map = L.map('map').setView([31.1471, 72.7478], 9);

                L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                    attribution: '© OpenStreetMap contributors'
                }).addTo(this.map);

                const punjabBounds = [[28.5, 69.5], [34.5, 75.5]];
                this.map.setMaxBounds(punjabBounds);
                this.map.setMinZoom(8);
                this.map.setMaxZoom(14);
            }

            showLoadingStats() {
                document.getElementById('totalTehsils').textContent = 'Loading...';
                document.getElementById('totalInProcess').textContent = 'Loading...';
                document.getElementById('totalCertified').textContent = 'Loading...';
                document.getElementById('certificationRate').textContent = 'Loading...';
            }

            async loadTehsilData() {
                const response = await fetch(`/dpmis-district/${encodeURIComponent(this.district)}/tehsils`);
                if (!response.ok) throw new Error(`HTTP error! status: ${response.status}`);

                const result = await response.json();
                if (result.success) {
                    this.tehsilData = result.data || [];
                    this.summary = result.summary || {};
                    this.adjustMapView();
                } else {
                    throw new Error('Tehsil API returned success: false');
                }
            }

            adjustMapView() {
                const districtCoords = {
                    "Lahore": [31.5497, 74.3436], "Faisalabad": [31.4167, 73.0833],
                    "Rawalpindi": [33.6007, 73.0679], "Multan": [30.2, 71.45],
                    "Gujranwala": [32.15, 74.1833], "Sialkot": [32.5, 74.5333],
                    "Sargodha": [32.0836, 72.6711], "Bahawalpur": [29.3956, 71.6836],
                    "Jhang": [31.275, 72.3167], "Sheikhupura": [31.7131, 73.9783],
                    "Gujrat": [32.5736, 74.0785], "Kasur": [31.1167, 74.45],
                    "Okara": [30.8, 73.45], "Sahiwal": [30.6667, 73.1],
                    "Narowal": [32.1, 74.8833], "Jhelum": [32.9333, 73.7333],
                    "Attock": [33.7667, 72.3667], "Chakwal": [32.9333, 72.85],
                    "Mianwali": [32.5833, 71.5333], "Khushab": [32.3, 72.35],
                    "Bhakkar": [31.6333, 71.0667], "Chiniot": [31.7167, 72.9833],
                    "Hafizabad": [32.0709, 73.688], "Mandi Bahauddin": [32.5833, 73.5],
                    "Nankana Sahib": [31.45, 73.7167], "Toba Tek Singh": [30.9667, 72.4833],
                    "Pakpattan": [30.35, 73.3833], "Vehari": [30.0333, 72.35],
                    "Khanewal": [30.3, 71.9333], "Lodhran": [29.5167, 71.6333],
                    "Muzaffargarh": [30.0667, 71.2], "Dera Ghazi Khan": [30.05, 70.6333],
                    "Layyah": [30.9667, 70.9333], "Rajanpur": [29.1038, 70.3256],
                    "Bahawalnagar": [29.9983, 73.2536], "Rahim Yar Khan": [28.4202, 70.2952]
                };

                const coords = districtCoords[this.district] || [31.1471, 72.7478];
                this.map.setView(coords, 10);
            }

            getDistrictCenter() {
                return this.adjustMapViewCoordsFallback || [31.1471, 72.7478];
            }

            // Same "share of total" approach used on the district map
            getCircleSizes(total, inProcess, certified, maxVal) {
                const minSize = 14;
                const maxSize = 40;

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

            renderTehsils() {
                if (!this.tehsilData || this.tehsilData.length === 0) return;

                // NOTE: DPMIS tehsils don't have their own lat/lng yet, so — like the
                // district map falls back to a fixed point — tehsil points are spread
                // in a small ring around the district centre just for visual separation.
                // Swap this for real tehsil coordinates whenever you have them.
                const districtCoordsMap = {
                    "Lahore": [31.5497, 74.3436], "Faisalabad": [31.4167, 73.0833],
                    "Rawalpindi": [33.6007, 73.0679], "Multan": [30.2, 71.45],
                    "Gujranwala": [32.15, 74.1833], "Sialkot": [32.5, 74.5333],
                    "Sargodha": [32.0836, 72.6711], "Bahawalpur": [29.3956, 71.6836],
                    "Jhang": [31.275, 72.3167], "Sheikhupura": [31.7131, 73.9783],
                    "Toba Tek Singh": [30.9667, 72.4833], "Sahiwal": [30.6667, 73.1],
                    "Chiniot": [31.7167, 72.9833]
                };
                const center = districtCoordsMap[this.district] || [31.1471, 72.7478];

                const maxVal = Math.max(...this.tehsilData.map(t => parseInt(t.total) || 0));

                this.tehsilData.forEach((tehsil, index) => {
                    const angle = (index * 2 * Math.PI) / Math.max(this.tehsilData.length, 1);
                    const radius = 0.25;
                    const coords = [
                        center[0] + radius * Math.cos(angle),
                        center[1] + radius * Math.sin(angle)
                    ];

                    const getNumericValue = (value) => {
                        const num = parseInt(value) || parseFloat(value) || 0;
                        return isNaN(num) ? 0 : num;
                    };

                    const total = getNumericValue(tehsil.total);
                    const inProcess = getNumericValue(tehsil.in_process);
                    const certified = getNumericValue(tehsil.certified);

                    const sizes = this.getCircleSizes(total, inProcess, certified, maxVal);

                    const popupContent = `
                        <div style="font-family: Arial, sans-serif;">
                            <h4>${tehsil.tehsil}</h4>
                            <p style="color: #e16782;"><strong>Total:</strong> ${total.toLocaleString()}</p>
                            <p style="color: #b7a90a;"><strong>In Process:</strong> ${inProcess.toLocaleString()}</p>
                            <p style="color: #588469;"><strong>Certified:</strong> ${certified.toLocaleString()}</p>
                            <p><strong>Certification Rate:</strong> ${tehsil.distribution_percentage || '0'}%</p>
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
                document.getElementById('totalTehsils').textContent = this.summary?.total_tehsils || 0;
                document.getElementById('totalInProcess').textContent =
                    this.summary?.totalInProcess ? this.summary.totalInProcess.toLocaleString() : '0';
                document.getElementById('totalCertified').textContent =
                    this.summary?.totalCertified ? this.summary.totalCertified.toLocaleString() : '0';
                document.getElementById('certificationRate').textContent =
                    (this.summary?.overall_certification_rate || '0') + '%';
            }

            showError() {
                const errorDiv = document.createElement('div');
                errorDiv.className = 'error-message';
                errorDiv.textContent = 'Unable to load tehsil data from server.';
                document.querySelector('.header').after(errorDiv);
            }
        }

        document.addEventListener('DOMContentLoaded', () => {
            new DpmisTehsilHeatMap();
        });
    </script>
</body>
</html>