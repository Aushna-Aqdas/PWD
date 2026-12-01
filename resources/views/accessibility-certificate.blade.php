<!DOCTYPE html>
<html lang="en">

<head>
    <title>Accessibility Compliance Certificate</title>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.1/dist/css/bootstrap.min.css">
    <script src="https://cdnjs.cloudflare.com/ajax/libs/html2canvas/1.4.1/html2canvas.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.5.1/jspdf.umd.min.js"></script>
    <link href="https://fonts.googleapis.com/css2?family=Oswald:wght@500;700&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700;900&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Noto+Nastaliq+Urdu:wght@400;700&display=swap" rel="stylesheet">

    <script src="{{ asset('js/jquery.slim.min.js') }}"></script>
    <script src="{{ asset('js/popper.min.js') }}"></script>
    <script src="{{ asset('js/bootstrap.bundle.min.js') }}"></script>

    <style>
        /* ===== SIMPLE PRINT HIDE ===== */
        @media print {
            #buttons {
                display: none !important;
            }
            #certificate .cert-border-frame {
                border: 8px solid #d4af37 !important;
            }
        }

        body {
            margin: 0;
            padding: 20px;
            background: #e9e9e9;
            font-family: 'Playfair Display', 'Palatino Linotype', serif;
        }

        #certificate {
            width: 850px;
            max-width: 850px;
            margin: auto;
            background: #fff;
            position: relative;
            box-shadow: 0 0 20px rgba(0, 0, 0, 0.15);
        }

        .cert-border-frame {
            position: relative;
            padding: 22px 35px 18px 35px;
            border: 8px solid #d4af37;
            background: #ffffff;
            overflow: hidden;
        }

        /* Decorative Inner Border */
        .cert-border-frame::before {
            content: "";
            position: absolute;
            inset: 12px;
            border: 2px solid #d4af37;
            pointer-events: none;
            z-index: 3;
        }

        /* Decorative Corners */
        .corner-decoration {
            position: absolute;
            width: 70px;
            height: 70px;
            z-index: 5;
        }

        .corner-tl { top: 12px; left: 12px; border-top: 4px solid #d4af37; border-left: 4px solid #d4af37; border-radius: 10px 0 0 0; }
        .corner-tr { top: 12px; right: 12px; border-top: 4px solid #d4af37; border-right: 4px solid #d4af37; border-radius: 0 10px 0 0; }
        .corner-bl { bottom: 12px; left: 12px; border-bottom: 4px solid #d4af37; border-left: 4px solid #d4af37; border-radius: 0 0 0 10px; }
        .corner-br { bottom: 12px; right: 12px; border-bottom: 4px solid #d4af37; border-right: 4px solid #d4af37; border-radius: 0 0 10px 0; }

        #buttons {
            text-align: center;
            margin-bottom: 15px;
        }

        #download-pdf-btn {
            border: none;
            padding: 10px 22px;
            color: #fff;
            border-radius: 6px;
            cursor: pointer;
            font-weight: 600;
            font-size: 14px;
            background: #009245;
        }

        .content-layer {
            position: relative;
            z-index: 2;
        }

        /* ===== HEADER ===== */
      .header-row {
    display: flex;
    flex-direction: column;      /* ← Upar neeche layout */
    align-items: center;         /* ← Center align */
    justify-content: center;
    width: 100%;
    margin-bottom: 15px;
}

.header-left {
    flex: 0 0 200px;      /* Fixed width for logo */
    display: flex;
    justify-content: flex-start;
    align-items: center;
}


        .header-center {
            flex: 1;
            text-align: center;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
        }

      .header-right {
    flex: 1;
    text-align: center;
}

        .logo-img {
            width: 75px;
            height: auto;
        }

     .gov-titles {
    text-align: center;
    width: 100%;
}

.gov-title {
    color: #006c35;
    font-size: 32px;
    font-weight: 900;
    letter-spacing: .5px;
    line-height: 1;
    font-family: 'Oswald', sans-serif;
    text-transform: uppercase;
    margin: 0 0 5px 0;
}

.gov-subtitle {
    font-size: 14px;
    font-weight: 500;
    line-height: 1.3;
    color: #111;
    font-family: Arial, Helvetica, sans-serif;
    margin-bottom: 0;
}


        .crpd-text-right {
            color: #006c35;
            font-size: 15px;
            font-weight: 900;
            font-family: 'Oswald', sans-serif;
            line-height: 1;
        }
       .crpd-logo-top {
    text-align: center;
    margin-bottom: 10px;
}

.crpd-logo-img {
    max-height: 90px;
    width: auto;
    display: block;
    margin: 0 auto;              /* ← Center */
}

        /* ===== CERTIFICATE TITLE ===== */
       .cert-main-title {
    display: block;                    /* ← Full width */
    width: fit-content;
    margin: 0 auto;
    padding: 2px 55px;
    background: #006c35;
    color: #f5d742;
    font-size: 20px;
    font-weight: 500;
    text-transform: uppercase;
    border-radius: 10px;
    box-shadow: 0 2px 8px rgba(0, 0, 0, 0.12);
    font-family: Arial, Helvetica, sans-serif;
    text-align: center;
}

       .cert-main-title-wrapper {
    text-align: center;
    margin: 15px 0 5px 0;
}

        /* ===== DESCRIPTION ===== */
        .cert-description {
            font-size: 12.5px;
            font-weight: 700;
            line-height: 1.6;
            text-align: justify;
            color: #222;
            margin: 8px 0 10px 0;
            padding: 0 5px;
            font-family: 'Playfair Display', 'Palatino Linotype', serif;
        }

        .cert-description strong {
            color: #006c35;
        }

        /* ===== FIELDS SECTION ===== */
        .certificate-body {
            position: relative;
            min-height: 270px;
            margin-top: 0px;
            display: flex;
            justify-content: space-between;
        }

        .fields-section {
            width: 98%;
            padding-left: 30px;
        }

        .field-row {
            display: flex;
            align-items: baseline;
            margin-bottom: 8px;
        }

        .field-row .label {
            font-size: 12.5px;
            font-weight: 700;
            color: #1a1a1a;
            flex-shrink: 0;
            font-family: 'Playfair Display', 'Palatino Linotype', serif;
        }

        .field-row .label-name { width: 145px; }
        .field-row .label-owner { width: 150px; }
        .field-row .label-address { width: 55px; }
        .field-row .label-type { width: 140px; }
        .field-row .label-date { width: 120px; }
        .field-row .label-status { width: 160px; }
        .field-row .label-certno { width: 115px; }
        .field-row .label-issue { width: 90px; }
        .field-row .label-valid { width: 70px; }
        .field-row .label-remarks { width: 60px; }

        .field-row .line-space {
            flex: 1;
            border-bottom: 1.5px solid #888;
            height: 14px;
            margin-left: 5px;
        }

        .field-row.remarks-row .line-space {
            max-width: 370px;
            margin-right: auto;
        }

        .field-row.valid-row .line-space {
            max-width: none;
            margin-right: auto;
        }

        /* ===== QR + SIGNATURE===== */
        .qr-signature-area {
            width: 180px;
            text-align: center;
            padding-right: 0px;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: flex-start;
            margin-top: 103px;
            padding: 10px;
            box-sizing: border-box;
        }

        .qr-code-container {
            background: #ffffff;
            padding: 6px;
            border-radius: 8px;
            display: inline-block;
        }

        .director-box {
                margin-top: 20px;
    text-align: center;
    white-space: nowrap;
    margin-right: 40px;  
        }

        .director-box .dir-title {
            font-weight: 650;
            font-size: 12px;
            color: #000000;
            margin-bottom: -2px;
        }

        .director-box .dir-sub {
            font-size: 11px;
            font-weight: 700;
            color: #000000;
            display: inline-block;
        }

        /* ===== CONTACT FOOTER ===== */
             .footer-area {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-top: 15px;
            padding-top: 10px;
            width: 100%;
        }

        .footer-logo-left, .footer-logo-right {
            width: 80px;
            display: flex;
            justify-content: center;
        }

        .footer-logo-left img{
            max-height: 70px;
            width: auto;
            max-width: 100%;
            margin-left: 200px;
        }
.footer-logo-right img {
            max-height: 70px;
            width: auto;
            max-width: 150%;
            margin-right: 200px;

        }
        .contact-footer {
            flex: 1;
            text-align: center;
            color: #006c35;
            font-size: 11px;
            font-weight: 500;
            letter-spacing: -0.5px;
            font-family: Arial, Helvetica, sans-serif;
        }

        .contact-footer .contact-row {
            display: flex;
            justify-content: center;
            align-items: center;
            gap: 20px;
            flex-wrap: wrap;
        }

        .contact-footer .contact-row span {
            display: inline-flex;
            align-items: center;
            gap: 5px;
        }

        .contact-footer i {
            color: #006c35;
            font-size: 12px;
        }

        .contact-footer .footer-address {
            display: block;
            margin-top: 5px;
            font-weight: 500;
            color: #333;
            font-size: 10.5px;
        }
        /* ===== WATERMARK ===== */
.watermark {
    position: absolute;
    top: 50%;
    left: 50%;
    transform: translate(-50%, -50%);
    opacity: 0.08;          
    width: 60%;             
    max-width: 450px;
    z-index: 1;             
    pointer-events: none;
    text-align: center;
}

.watermark img {
    width: 100%;
    height: auto;
    display: block;
}


        /* ===== RESPONSIVE ===== */
        @media (max-width: 768px) {
            #certificate { width: 100%; max-width: 100%; transform: scale(0.75); transform-origin: top center; }
            .cert-border-frame { padding: 15px; }
            .header-row { flex-direction: column; align-items: center; justify-content: center; text-align: center; }
            .header-left, .header-center, .header-right { width: 100%; text-align: center; }
            .header-left { flex: unset; padding-top: 0; margin-bottom: 8px; }
            .header-right { flex: unset; margin-top: 8px; padding-top: 0; }
            .crpd-urdu-wrapper { margin: 8px 0 0 0; }
            .fields-section { width: 100%; padding-left: 5px; }
            .certificate-body { flex-direction: column; }
            .qr-signature-area { width: 100%; margin-top: 15px; padding-right: 0; }
            .field-row .label { font-size: 11px; }
            .field-row .label-name, .field-row .label-owner, .field-row .label-address,
            .field-row .label-type, .field-row .label-date, .field-row .label-status,
            .field-row .label-certno, .field-row .label-issue, .field-row .label-valid,
            .field-row .label-remarks { width: 120px; }
            .gov-title { font-size: 24px; white-space: normal; }
            .gov-subtitle { font-size: 12px; }
            .urdu-text { font-size: 11px; }
            .cert-main-title { font-size: 16px; }
            .cert-description { font-size: 11px; text-align: center; }
            .corner-decoration { width: 30px; height: 30px; }
            .logo-img { max-width: 45px; }
            .cert-border-frame::before { inset: 6px; }
            .contact-footer .contact-row { flex-direction: column; gap: 3px; }
        
         /* Footer Responsive */
            .footer-area {
                flex-direction: column;
                gap: 15px;
            }
            .contact-footer {
                margin-top: 10px;
            }
            .footer-logo-left, .footer-logo-right {
                width: auto;
            }
            .footer-logo-left img, .footer-logo-right img {
                max-height: 50px;
            }
            .contact-footer .contact-row { flex-direction: column; gap: 5px; }
        }

        @media (max-width: 500px) {
            .field-row { flex-wrap: wrap; }
            .field-row .label { width: 100%; margin-bottom: 2px; }
            .field-row .line-space { width: 100%; margin-left: 0; }
            .cert-border-frame { padding: 10px; }
        }
    </style>
</head>

<body>

    <div id="buttons">
        
        <button id="download-pdf-btn"><i class="fas fa-download"></i> Download PDF</button>
    </div>

    <div id="certificate">
        <div class="cert-border-frame">
 {{-- WATERMARK --}}
    <div class="watermark">
        <img src="{{ asset('images/CRPDLOGO.png') }}" alt="Watermark">
    </div>
            <div class="corner-decoration corner-tl"></div>
            <div class="corner-decoration corner-tr"></div>
            <div class="corner-decoration corner-bl"></div>
            <div class="corner-decoration corner-br"></div>

            <div class="content-layer">

  {{-- HEADER --}}
<div class="header-row">

    {{-- CRPD Logo (Top Center) --}}
    <div class="crpd-logo-top">
        <img src="{{ asset('images/CRPDLOGO.png') }}" alt="CRPD Logo" class="crpd-logo-img">
    </div>

    {{-- Government Titles (Below Logo) --}}
    <div class="gov-titles">
        <div class="gov-title">GOVERNMENT OF THE PUNJAB</div>
        <div class="gov-subtitle">
            Council on the Rights of Persons with Disabilities (CRPD)<br>
            Social Welfare &amp; Bait-ul-Maal Department
        </div>
    </div>

</div>


                {{-- TITLE --}}
                <div class="cert-main-title-wrapper">
                    <div class="cert-main-title">CERTIFICATE OF ACCESSIBILITY COMPLIANCE</div>
                </div>
                
                {{-- DESCRIPTION --}}
                <div class="cert-description">
                    This is to certify that the building/establishment listed below has been assessed in accordance with
                    Section 6 and 20 ((2)(m)-(o)) of Punjab Empowerment of Persons with Disabilities Act, 2022</strong>.
                </div>

                {{-- FIELDS + QR/SIGNATURE --}}
                <div class="certificate-body">

                    <div class="fields-section">
                        <div class="field-row"><span class="label label-name">Name of Establishment:</span><span class="line-space"></span></div>
                        <div class="field-row"><span class="label label-owner">Owner / Managing Entity:</span><span class="line-space"></span></div>
                        <div class="field-row"><span class="label label-address">Address:</span><span class="line-space"></span></div>
                        <div class="field-row"><span class="label label-type">Type of Establishment:</span><span class="line-space"></span></div>
                        <div class="field-row"><span class="label label-date">Date of Assessment:</span><span class="line-space"></span></div>
                        <div class="field-row"><span class="label label-status">Compliance Rating / Status:</span><span class="line-space"></span></div>
                        <div class="field-row"><span class="label label-certno">Certificate Number:</span><span class="line-space"></span></div>
                        <div class="field-row"><span class="label label-issue">Date of Issue:</span><span class="line-space"></span></div>
                        <div class="field-row valid-row"><span class="label label-valid">Valid Until:</span><span class="line-space"></span></div>
                        <div class="field-row remarks-row"><span class="label label-remarks">Remarks:</span><span class="line-space"></span></div>
                    </div>

                    {{-- QR + SIGNATURE --}}
                    <div class="qr-signature-area">
                        <div class="qr-code-container">
                            {!! QrCode::size(85)->color(0, 0, 0)->generate('https://crpd.punjab.gov.pk/') !!}
                        </div>
                        <div class="director-box">
                            <div class="dir-title">Director, CRPD</div>
                            <div class="dir-sub">Council on the Rights of Persons with Disabilities</div>
                        </div>
                    </div>

                </div>
  {{-- FOOTER --}}
<div class="footer-area">
    {{-- Left Logo --}}
    <div class="footer-logo-left">
        <img src="{{ asset('images/gov.png') }}" alt="Gov Logo">
    </div>

    {{-- Center Contact Info --}}
    <div class="contact-footer">
        <div class="contact-row">
            <span><i class="fas fa-phone"></i> 042-99201668</span>
            <span><i class="fas fa-envelope"></i> crpdswd@gmail.com</span>
            <span><i class="fas fa-headset"></i> 1312 help line</span>
        </div>
        <span class="footer-address">
            <i class="fas fa-map-marker-alt"></i> Directorate General of Social Welfare &amp; Bait-ul-Maal, 41-Empress Road, Lahore.
        </span>
    </div>

    {{-- Right Logo --}}
    <div class="footer-logo-right">
        <img src="{{ asset('images/swd.png') }}" alt="SWD Logo">
    </div>
</div>

            </div>
        </div>
    </div>

  <script>
    // ===== DOWNLOAD PDF (No White Space & Full Footer) =====
    document.getElementById('download-pdf-btn').addEventListener('click', async function() {
        const btn = this;
        btn.textContent = 'Generating...';
        btn.disabled = true;

        const content = document.getElementById('certificate');

        // 1. Wait for all images to load completely
        const images = content.querySelectorAll('img');
        await Promise.all(Array.from(images).map(img => {
            if (img.complete) return Promise.resolve();
            return new Promise(resolve => {
                img.onload = resolve;
                img.onerror = resolve;
            });
        }));

        // 2. Small delay to ensure rendering
        await new Promise(r => setTimeout(r, 500));

        try {
            // 3. Capture canvas
            const canvas = await html2canvas(content, {
                scale: 3, // High quality
                backgroundColor: '#ffffff',
                useCORS: true,
                allowTaint: true,
                logging: false,
                width: content.offsetWidth,
                height: content.offsetHeight,
                windowWidth: content.offsetWidth,
                windowHeight: content.offsetHeight
            });

            const imgData = canvas.toDataURL('image/png');
            const { jsPDF } = window.jspdf;

            // 4. Calculate exact certificate dimensions (in mm)
            const certificateWidthMM = (content.offsetWidth * 0.264583); // px to mm
            const certificateHeightMM = (content.offsetHeight * 0.264583); // px to mm

            // 5. Create PDF with EXACT certificate size (no cutoff)
            const pdf = new jsPDF({
                orientation: certificateWidthMM > certificateHeightMM ? 'l' : 'p',
                unit: 'mm',
                format: [certificateWidthMM, certificateHeightMM]
            });

            // 6. Add image filling the ENTIRE page
            pdf.addImage(
                imgData,
                'PNG',
                0,  // x = 0
                0,  // y = 0
                certificateWidthMM,   // full width
                certificateHeightMM   // full height
            );

            pdf.save('Accessibility_Compliance_Certificate.pdf');
        } catch (error) {
            console.error("Error generating PDF:", error);
            alert("Failed to generate PDF. Please try again.");
        } finally {
            btn.textContent = 'Download PDF';
            btn.disabled = false;
        }
    });
</script>

    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

</body>
</html>