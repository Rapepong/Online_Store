<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contact Us - SWU Example</title>
    <link rel="stylesheet" href="about.css">
    <!-- ใส่ Font ที่ต้องการ เช่น Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Lato:wght@400;700&display=swap" rel="stylesheet">

    <!-- ===== Leaflet CSS (REQUIRED) ===== -->
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css"
     integrity="sha256-p4NxAoJBhIIN+hmNHrzRCf9tD/miZyoHS5obTRR9BMY="
     crossorigin=""/>
    <!-- =================================== -->

    <!-- Add some basic styling for the map container if not already in about.css -->
    <style>
        #map {
            height: 450px; /* --- YOU MUST DEFINE A HEIGHT FOR THE MAP CONTAINER --- */
            width: 100%;
            margin-top: 20px; /* Add some space above the map */
            border: 1px solid #ccc; /* Optional: add a border */
        }
    </style>

</head>
<body id="top">

    <!-- ===== ส่วน Contact Us และ Map ===== -->
    <div class="contact-container">
        <a href="Home.php"><button class="top-right-button">Back to Home</button></a>
        <h2>Contact Us</h2>

        <div class="contact-info">
            <div class="contact-item">
                <span class="icon">📧</span>
                <div class="text-content">
                    <span class="label">Email</span>
                    <span class="value">IDHANY@gmail.com</span>
                </div>
            </div>

            <div class="contact-item">
                <span class="icon">📞</span>
                <div class="text-content">
                    <span class="label">Tel.</span>
                    <span class="value">+66-123-4567</span>
                </div>
            </div>

            <div class="contact-item">
                <span class="icon">📍</span>
                <div class="text-content">
                    <span class="label">Location</span>
                    <span class="value">Srinakharinwirot University (Prasarnmit), Bangkok, Thailand</span>
                </div>
            </div>
        </div>

        <!-- ส่วนแสดงแผนที่ Leaflet -->
        <!-- *** The map will be rendered inside this div *** -->
        <div id="map"></div>

    </div> <!-- ปิด contact-container -->
    <!-- ================================ -->


    <!-- ===== Footer ใหม่ ตามรูปภาพ ===== -->
    <footer class="site-footer">
        <div class="footer-container">
            <div class="footer-content">
                <!-- Column 1: Logo and About Text -->
                <div class="footer-column footer-about">
                    <img src="./images/IDHANY.png" alt="Pineapple Logo" class="footer-logo">
                    <p>Lorem ipsum is simply dummy text of the printing and typesetting industry. Lorem Ipsum has been the industry's standard dummy text ever since the 1500s, when an unknown printer took a galley of type and scrambled it to make a type specimen book.</p>
                </div>

                <!-- Column 2: Company Links -->
                <div class="footer-column footer-links">
                    <h4>COMPANY</h4>
                    <ul>
                        <li><a href="Home.php">Home</a></li>
                        <li><a href="index.php">Product</a></li>
                        <li><a href="#top">About us</a></li>
                    </ul>
                </div>

                <!-- Column 3: Contact Info -->
                <div class="footer-column footer-contact">
                    <h4>CONTACT</h4>
                    <p>+66-123-4567</p>
                    <p><a href="mailto:IDHANY@gmail.com">IDHANY@gmail.com</a></p> <!-- Fixed mailto link -->
                </div>
            </div>

            <hr class="footer-separator">

            <div class="footer-copyright">
                <p>Copyright © <?php echo date("Y"); ?> IDHANY Group - All Right Reserved.</p>
            </div>
        </div>
    </footer>
    <!-- ================================ -->


    <!-- ===== Leaflet JavaScript (REQUIRED) ===== -->
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"
     integrity="sha256-20nQCchB9co0qIjJZRGuk2/Z9VM+kNiyxNV1lvTlZBo="
     crossorigin=""></script>
    <!-- ======================================= -->

    <!-- ===== Leaflet Map Initialization Script ===== -->
    <script>
        // 1. Define coordinates for SWU Prasarnmit
        const swuCoords = [13.7458, 100.5643]; // Leaflet uses [latitude, longitude] order
        const zoomLevel = 15; // Set initial zoom level

        // 2. Initialize the map in the 'map' div
        //    Set the initial view to the coordinates and zoom level
        const map = L.map('map').setView(swuCoords, zoomLevel);

        // 3. Add a Tile Layer
        //    This provides the actual map imagery. OpenStreetMap is a popular free option.
        //    Always include attribution as required by the tile provider.
        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
            maxZoom: 19, // Optional: Set a maximum zoom level
            attribution: '© <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a> contributors'
        }).addTo(map);

        // 4. Add a Marker to the map at the specified coordinates
        const marker = L.marker(swuCoords).addTo(map);

        // 5. (Optional) Add a Popup to the marker
        //    This content appears when the marker is clicked.
        marker.bindPopup(`
            <div>
                <strong>Srinakharinwirot University (Prasarnmit Campus)</strong><br>
                มหาวิทยาลัยศรีนครินทรวิโรฒ (ประสานมิตร)<br>
                แขวงคลองเตยเหนือ เขตวัฒนา กรุงเทพฯ
            </div>
        `).openPopup(); // Optional: Makes the popup open initially when the map loads

    </script>
    <!-- ========================================== -->

</body>
</html>