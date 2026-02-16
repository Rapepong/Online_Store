<?php
// --- เริ่ม Session ---
// ต้องอยู่บนสุดเสมอก่อนมี output ใดๆ
session_start();

// --- ตรวจสอบสถานะการล็อกอิน ---
// เช็คว่ามี session 'user_id' อยู่หรือไม่ (ตัวแปรนี้จะถูกตั้งค่าในหน้า login.php ตอนล็อกอินสำเร็จ)
$is_logged_in = isset($_SESSION['user_id']);

// --- ดึงข้อมูลผู้ใช้ (ถ้าล็อกอินอยู่) ---
// ดึง username จาก session (ตัวแปรนี้ควรถูกตั้งค่าในหน้า login.php)
// ใช้ Null Coalescing Operator (??) เผื่อกรณีไม่มี $_SESSION['username']
$username = $is_logged_in ? ($_SESSION['username'] ?? 'User') : null;

// ********************************
// กำหนด class สำหรับ body tag ตามสถานะ login
$bodyClass = ''; // ค่าเริ่มต้นคือไม่มีคลาสพิเศษ
if ($is_logged_in) {
    $bodyClass = 'logged-in'; // ถ้า login อยู่ ให้เพิ่มคลาสนี้
}
// ********************************

?>
<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Home - <?php echo $is_logged_in ? "Welcome, " . htmlspecialchars($username) : "IDHANY"; ?></title>
    <link rel="stylesheet" href="style_home.css">
    <!-- You might want to link a font here, e.g., Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&display=swap" rel="stylesheet">
</head>
<body class="<?php echo $bodyClass; ?>"> <!-- กำหนด class พิเศษ for change background while login and not login -->
    <header>
        <div class="container header-container">
            <div class="logo">
                <a href="Home.php"><img src="./images/IDHANY.png" alt="Store Logo" height="40"></a>
            </div>
            <nav>
                <ul>
                    <li><a href="Home.php" class="active">HOME</a></li>
                    <li><a href="index.php">PRODUCT</a></li>
                    <li><a href="about.php">ABOUT</a></li>
                </ul>
            </nav>

            <?php if ($is_logged_in): ?>
                <div class="header-user-actions">
                    <div class="welcome-user">
                        Hello,&nbsp;<span class="username"><?php echo htmlspecialchars($username); ?></span>&nbsp;!
                    </div>
                    <a href="logout.php" class="btn btn-logout">Logout</a>
                </div>
            <?php else: ?>
                <div class="header-auth-buttons">
                    <a href="login.php" class="btn btn-secondary">Login</a>
                    <a href="register.php" class="btn btn-primary">Register</a>
                </div>
            <?php endif; ?>

        </div>
    </header>

    <main id="sec1">
        <section class="hero">
            <div class="hero-content container">
                <?php if ($is_logged_in): ?>
                    <h1>Welcome , <span class="highlight-box"><?php echo htmlspecialchars($username); ?></span>!</h1>
                    <p>Enjoy your member benefits and explore our latest pineapple products! Test Test!! Test Test!! Test Test!!</p>
                     <a href="#sec2" class="btn btn-secondarytwo">Explore Now</a>
                <?php else: ?>
                    <h1>Experience the Taste of <span class="highlight-box">Technology</span></h1>
                    <p>Discover the joy of farm life with our delicious pineapples, engaging workshops, and unique products. Join us for a taste of nature!</p>
                    <a href="#sec2" class="btn btn-secondarytwo">Discover Now</a>
                <?php endif; ?>
            </div>
        </section>

        <section class="features">
            <div class="logos">
                <div class="logos-slide">
                  <img src="./logos/1.png" />
                  <img src="./logos/2.png" />
                  <img src="./logos/3.png" />
                  <img src="./logos/4.png" />
                  <img src="./logos/5.png" />
                  <img src="./logos/6.png" />
                  <img src="./logos/7.png" />
                  <img src="./logos/8.png" />
                </div>
              </div>
              <?php /* ย้าย script ไปท้าย body จะดีกว่า แต่ตามโค้ดเดิมไว้ก่อน */ ?>
              <script>
                var copy = document.querySelector(".logos-slide").cloneNode(true);
                document.querySelector(".logos").appendChild(copy);
              </script>
        </section>

        <?php // --- ส่วน About อาจจะเหมือนเดิม หรือจะเพิ่มเงื่อนไขก็ได้ --- ?>
        <section class="about animate-on-scroll">
            <div class="container about-container">
                <div class="about-text" id="sec2">
                    <p class="welcome-text">Welcome to IDHANY Shop</p>
                    <h2>Technology & Quality <span class="highlight-text">Products,</span> Grown with Quality</h2>
                    <a href="#sec1" class="btn btn-secondarytwo">About Us</a>
                </div>
                <div class="about-description">
                    <p>IDHANY  Your Easy Stop for IT Gear. Find the computer components you need, from user friendly keyboards and vibrant monitors to powerful CPUs and gaming ready GPUs. We offer quality IT equipment online, making it simple to upgrade or build your perfect setup.</p>
                </div>
            </div>
        </section>

        <?php // --- ส่วน Stats อาจจะเหมือนเดิม --- ?>
        <section class="stats-section animate-on-scroll">
            <div class="container stats-container">
                <div class="stats-image">
                    <img src="./images/shopping.jpg" alt="shopping image">
                </div>
                <div class="stat-box">
                    <div class="stat-icon">
                        <img src="./images/IDHANYTHING.png" alt="Icon" width="100">
                    </div>
                    <div class="stat-content">
                        <span class="stat-number">8 brands</span>
                        <p class="stat-text">Varieties of brands</p>
                    </div>
                </div>
                <div class="stat-box">
                    <div class="stat-icon">
                        <img src="./images/IDHANYTHING.png" alt="Icon" width="100">
                    </div>
                    <div class="stat-content">
                        <span class="stat-number">27 products</span>
                        <p class="stat-text">Quality of 27 products</p>
                    </div>
                </div>
            </div>
        </section>

    </main>

    <footer>
        <div class="container animate-on-scroll" style="text-align: center; padding: 20px; border-top: 1px solid #eee; margin-top: 40px;">
            <p>© <?php echo date("Y"); ?> IT Store. All rights reserved.</p>
        </div>
    </footer>

    <?php /* --- ย้าย Script มาไว้ท้าย Body เพื่อ Performance ที่ดีกว่า --- */ ?>

    <script>
        // --- Script สำหรับ Logos Slide ---
        var logosSlide = document.querySelector(".logos-slide");
        if (logosSlide) {
            var copy = logosSlide.cloneNode(true);
            var logosContainer = document.querySelector(".logos");
            if (logosContainer) {
                logosContainer.appendChild(copy);
            } else {
                console.error("Element with class 'logos' not found.");
            }
        }

        // --- Script สำหรับ Animate on Scroll ---
        document.addEventListener('DOMContentLoaded', () => { // รอให้ DOM โหลดเสร็จก่อน
            const animatedElements = document.querySelectorAll('.animate-on-scroll');

            if ('IntersectionObserver' in window) {
                const observerOptions = {
                    root: null, // สังเกตการณ์เทียบกับ viewport
                    rootMargin: '0px',
                    threshold: 0.1 // กำหนดว่า element ต้องแสดงใน viewport อย่างน้อย 10% ถึงจะ trigger (ปรับค่าได้ 0.0 - 1.0)
                };

                const observerCallback = (entries, observer) => {
                    entries.forEach(entry => {
                        // ถ้า element เข้ามาใน viewport
                        if (entry.isIntersecting) {
                            entry.target.classList.add('is-visible'); // เพิ่ม class is-visible
                            observer.unobserve(entry.target); // หยุดสังเกตการณ์ element นี้ (animate แค่ครั้งเดียว)
                        }
                        // หากต้องการให้ fade out ตอนเลื่อนออก ให้ลบ unobserve แล้วเพิ่ม else: คือ มันจะ fade เข้า ตอนเลื่อนมาดูทุกรอบ
                        // else {
                        //   entry.target.classList.remove('is-visible');
                        // }
                    });
                };

                const observer = new IntersectionObserver(observerCallback, observerOptions);

                // เริ่มสังเกตการณ์ทุก element ที่มี class 'animate-on-scroll'
                animatedElements.forEach(element => {
                    observer.observe(element);
                });

            } else {
                // ถ้า Browser ไม่รองรับ Intersection Observer (เก่ามากๆ)
                // ทำให้ element แสดงผลไปเลย
                console.warn("Intersection Observer not supported. Animations disabled.");
                animatedElements.forEach(element => {
                    element.classList.add('is-visible'); // ทำให้มองเห็นเลย ไม่ต้องรอ scroll
                });
            }
        });
    </script>

</body>
</html>