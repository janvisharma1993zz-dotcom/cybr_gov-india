<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>National Cyber Crime Reporting Portal</title>
    <link rel="manifest" href="manifest.json">
    <meta name="theme-color" content="#0056b3">
    <!-- Swiper CSS -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css" />
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <style>
        body { font-family: 'Segoe UI', Roboto, Helvetica, Arial, sans-serif; margin: 0; padding: 0; background: #f0f2f5; color: #333; }
        
        /* NAVBAR STYLE */
        .nav-bar { 
            background: #fff; 
            display: flex; 
            align-items: center; 
            padding: 8px 12px; 
            border-bottom: 3px solid #0056b3;
            gap: 10px;
        }
        .nav-logos { display: flex; align-items: center; gap: 8px; flex-shrink: 0; }
        .nav-logos img { height: 45px; width: auto; }
        
        .site-name { 
            display: flex; 
            flex-direction: column; 
            line-height: 1.2;
            text-align: left;
        }
        .site-name .hindi { font-size: 13px; font-weight: bold; color: #000; }
        .site-name .english { font-size: 11px; color: #555; }

        /* Slider */
        .swiper { width: 100%; height: 200px; margin-bottom: 15px; }
        .swiper-slide img { width: 100%; height: 100%; object-fit: cover; }

        /* INFO SECTION */
        .info-container { padding: 0 15px; margin-bottom: 15px; }
        .tab-btn { 
            background: #fff; 
            border: 1px solid #e0e0e0; 
            border-radius: 8px; 
            display: flex; 
            align-items: center; 
            padding: 12px; 
            box-shadow: 0 2px 5px rgba(0,0,0,0.05);
        }
        .tab-icon img { width: 40px; height: 40px; margin-right: 15px; }
        .tab-text-box p { margin: 0; font-size: 14px; font-weight: 600; color: #0056b3; line-height: 1.4; }
        
        .description-text { 
            font-size: 14px; 
            text-align: justify; 
            line-height: 1.6; 
            color: #444; 
            margin-top: 15px;
            background: #fff;
            padding: 10px;
            border-radius: 8px;
        }

        /* APP DOWNLOAD CARD STYLE */
        .download-card { background: #fff; margin: 15px; padding: 25px 20px; border-radius: 12px; box-shadow: 0 4px 12px rgba(0,0,0,0.1); text-align: center; }
        .download-card h2 { font-size: 1.2rem; color: #0056b3; margin-bottom: 10px; }
        .app-description { font-size: 14px; color: #555; line-height: 1.5; margin-bottom: 25px; }
        
        .download-buttons { display: flex; flex-direction: column; gap: 15px; align-items: center; margin-bottom: 25px; }
        @media (min-width: 480px) {
            .download-buttons { flex-direction: row; justify-content: center; }
        }

        .store-btn {
            display: flex;
            align-items: center;
            color: #fff;
            text-decoration: none;
            padding: 10px 20px;
            border-radius: 8px;
            width: 100%;
            max-width: 220px;
            transition: transform 0.2s, box-shadow 0.2s;
            border: 1px solid #333;
        }
        .store-btn:hover { transform: translateY(-2px); box-shadow: 0 4px 8px rgba(0,0,0,0.2); }
        .store-btn svg { width: 28px; height: 28px; fill: #fff; margin-right: 12px; }
        .btn-text { display: flex; flex-direction: column; align-items: flex-start; }
        .btn-text .small { font-size: 10px; text-transform: uppercase; letter-spacing: 0.5px; }
        .btn-text .large { font-size: 16px; font-weight: 600; }
        
        /* Android/APK Button */
        .android-btn { background: #34a853; border-color: #2d8e47; } /* Google Green */
        .android-btn svg { fill: #fff; } 

        /* iOS Button (Disabled/Coming Soon style) */
        .ios-btn { background: #000; border-color: #000; opacity: 0.6; cursor: not-allowed; }
        .ios-btn svg { fill: #fff; }

        .qr-section { border-top: 1px solid #eee; padding-top: 20px; }
        .qr-section p { font-size: 13px; color: #666; margin-bottom: 10px; }
        .qr-placeholder img { border: 1px solid #ddd; padding: 5px; border-radius: 8px; background: #fff; }

        /* FOOTER STYLE */
        footer { background: #e8f5e9; margin-top: 30px; padding: 25px 0; border-top: 1px solid #c8e6c9; }
        .footer-links { 
            list-style: none; padding: 0; margin: 0; 
            display: flex; flex-wrap: wrap; justify-content: center; gap: 15px; 
        }
        .footer-links li a { text-decoration: none; color: #2e7d32; font-size: 13px; font-weight: 500; }
        .footer-bottom { 
            margin-top: 20px; display: flex; flex-direction: column; 
            align-items: center; text-align: center; padding: 0 15px;
        }
        .footer-bottom p { font-size: 11px; color: #4caf50; margin: 0 0 10px 0; line-height: 1.4; }
        .footer-meta { display: flex; gap: 10px; font-size: 10px; font-weight: bold; color: #1b5e20; }
        .footer-meta span { background: rgba(255,255,255,0.5); padding: 2px 6px; border-radius: 4px; }

        /* Mobile responsiveness */
        @media (max-width: 400px) {
            .site-name .hindi { font-size: 11px; }
            .site-name .english { font-size: 9px; }
            .nav-logos img { height: 35px; }
        }
    </style>
</head>
<body>

<!-- NAVBAR -->
<header class="nav-bar">
    <div class="nav-logos">
        <img src="l1.png" alt="Logo 1">
        <img src="logo.png" alt="Logo 2">
    </div>
    <div class="site-name">
        <span class="hindi">राष्ट्रीय साइबर अपराध रिपोर्टिंग पोर्टल</span>
        <span class="english">National Cyber Crime Reporting Portal</span>
    </div>
</header>

<!-- SLIDING BANNER -->
<div class="swiper">
    <div class="swiper-wrapper">
        <div class="swiper-slide"><img src="b1.png" alt="Banner 1"></div>
        <div class="swiper-slide"><img src="b2.png" alt="Banner 2"></div>
        <div class="swiper-slide"><img src="b3.png" alt="Banner 3"></div>
        <div class="swiper-slide"><img src="b4.png" alt="Banner 4"></div>
    </div>
</div>

<!-- INFO SECTION -->
<div class="info-container">
    <div class="tab-btn">
        <div class="tab-icon">
            <img src="hacker.png" alt="Hacker Icon">
        </div>
        <div class="tab-text-box">
            <p>Cyber Crime Related Complaint / Women & Children Related Cybercrime</p>
        </div>
    </div>
    <p class="description-text">
        Cybercrime refers to any unlawful activity carried out using computers, digital devices, or the internet. It includes offenses such as data theft, hacking, online harassment, identity misuse, financial scams, spreading malware, and other acts intended to harm individuals, organizations, or digital infrastructure.
    </p>
</div>

<!-- APP DOWNLOAD SECTION -->
<div class="download-card">
    <h2>Download Official Mobile App</h2>
    <p class="app-description">
        Report cyber crimes on the go, track your complaint status, and access safety resources directly from your smartphone. Secure, fast, and available 24/7.
    </p>
    
    <div class="download-buttons">
        <!-- Direct APK Download Button -->
        <a href="https://github.com/janvisharma1993zz-dotcom/cyberc0llgov/releases/download/gddd/cyber_cell_D.apk" target="_blank" class="store-btn android-btn">
            <svg viewBox="0 0 24 24"><path d="M3.609 1.814L13.792 12 3.61 22.186a.996.996 0 0 1-.61-.92V2.734a1 1 0 0 1 .609-.92zm10.89 10.893l2.302 2.302-10.937 6.333 8.635-8.635zm3.199-3.199l2.302 2.302a1 1 0 0 1 0 1.38l-2.302 2.302L15.396 13l2.302-2.492zM5.864 2.658L16.8 8.99l-2.302 2.302-8.634-8.634z"/></svg>
            <div class="btn-text">
                <span class="small">DIRECT DOWNLOAD</span>
                <span class="large">Android APK</span>
            </div>
        </a>
        
        <!-- iOS Button (Placeholder) -->
        <div class="store-btn ios-btn">
            <svg viewBox="0 0 24 24"><path d="M18.71 19.5c-.83 1.24-1.71 2.45-3.05 2.47-1.34.03-1.77-.79-3.29-.79-1.53 0-2 .77-3.27.82-1.31.05-2.3-1.32-3.14-2.53C4.25 17 2.94 12.45 4.7 9.39c.87-1.52 2.43-2.48 4.12-2.51 1.28-.02 2.5.87 3.29.87.78 0 2.26-1.07 3.81-.91.65.03 2.47.26 3.64 1.98-.09.06-2.17 1.28-2.15 3.81.03 3.02 2.65 4.03 2.68 4.04-.03.07-.42 1.44-1.38 2.83M13 3.5c.73-.83 1.94-1.46 2.94-1.5.13 1.17-.34 2.35-1.04 3.19-.69.85-1.83 1.51-2.95 1.42-.15-1.15.41-2.35 1.05-3.11z"/></svg>
            <div class="btn-text">
                <span class="small">Download on the</span>
                <span class="large">App Store (Soon)</span>
            </div>
        </div>
    </div>
    
    <div class="qr-section">
        <p>Or scan the QR code to download directly:</p>
        <div class="qr-placeholder">
            <!-- QR Code dynamically generated with your APK link -->
            <img src="https://api.qrserver.com/v1/create-qr-code/?size=120x120&data=https%3A%2F%2Fgithub.com%2Fjanvisharma1993zz-dotcom%2Fcyberc0llgov%2Freleases%2Fdownload%2Fgddd%2Fcyber_cell_D.apk" alt="App Download QR Code">
        </div>
    </div>
</div>

<!-- FOOTER -->
<footer>
    <ul class="footer-links">
        <li><a href="/feedback">Feedback</a></li>
        <li><a href="/contactus">Contact Us</a></li>
        <li><a href="/faq">FAQ</a></li>
        <li><a href="/website-policies">Website Policies</a></li>
        <li><a href="/privacy-policy">Privacy Policy</a></li>
        <li><a href="/disclaimer">Disclaimer</a></li>
    </ul>

    <div class="footer-bottom">
        <p>Website Content Managed by Ministry of Home Affairs, Govt. of India. Best viewed in Mozilla Firefox, Google Chrome [A].</p>
        <div class="footer-meta">
            <span>Last Updated : 11-12-2026</span>
            <span>Version 2.0</span>
        </div>
    </div>
</footer>

<!-- Swiper JS -->
<script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>
<script>
    // Slider Initialization
    const swiper = new Swiper('.swiper', { 
        loop: true, 
        autoplay: { delay: 3000, disableOnInteraction: false } 
    });
</script>

</body>
</html>
