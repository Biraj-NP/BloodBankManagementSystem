<!-- index.php -->
<?php
session_start();
include("db.php");

// Get statistics for dashboard
$donor_count = 0;
$request_count = 0;
$pending_requests = 0;

$result = mysqli_query($conn, "SELECT COUNT(*) as count FROM donors");
if($result) {
    $row = mysqli_fetch_assoc($result);
    $donor_count = $row['count'];
}

$result = mysqli_query($conn, "SELECT COUNT(*) as count FROM blood_requests");
if($result) {
    $row = mysqli_fetch_assoc($result);
    $request_count = $row['count'];
}

$result = mysqli_query($conn, "SELECT COUNT(*) as count FROM blood_requests WHERE status='Pending'");
if($result) {
    $row = mysqli_fetch_assoc($result);
    $pending_requests = $row['count'];
}

// Get recent donors
$recent_donors = [];
$result = mysqli_query($conn, "SELECT donor_name, blood_group, phone, created_at FROM donors ORDER BY created_at DESC LIMIT 5");
if($result) {
    while($row = mysqli_fetch_assoc($result)) {
        $recent_donors[] = $row;
    }
}

// Get recent requests
$recent_requests = [];
$result = mysqli_query($conn, "SELECT patient_name, blood_group, units_required, status, request_date FROM blood_requests ORDER BY request_date DESC LIMIT 5");
if($result) {
    while($row = mysqli_fetch_assoc($result)) {
        $recent_requests[] = $row;
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Blood Bank Management System - Save Lives</title>
    <style>
        /* Reset & Base Styles */
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Segoe UI', Arial, sans-serif;
        }

        body {
            background: #f8f9fa;
            color: #333;
        }

        /* Navigation */
        .navbar {
            background: #c62828;
            padding: 15px 5%;
            display: flex;
            justify-content: space-between;
            align-items: center;
            position: sticky;
            top: 0;
            z-index: 1000;
            box-shadow: 0 2px 10px rgba(0,0,0,0.2);
        }

        .navbar .logo {
            color: white;
            font-size: 24px;
            font-weight: bold;
            text-decoration: none;
        }

        .navbar .logo span {
            color: #ffcdd2;
        }

        .nav-links {
            display: flex;
            gap: 20px;
            align-items: center;
        }

        .nav-links a {
            color: white;
            text-decoration: none;
            padding: 8px 15px;
            border-radius: 5px;
            transition: all 0.3s;
            font-weight: 500;
        }

        .nav-links a:hover {
            background: rgba(255,255,255,0.2);
        }

        .nav-links .btn-login {
            background: white;
            color: #c62828;
            padding: 8px 20px;
            border-radius: 25px;
            font-weight: bold;
        }

        .nav-links .btn-login:hover {
            background: #ffcdd2;
            transform: scale(1.05);
        }

        /* Hero Section */
        .hero {
            background: linear-gradient(135deg, #c62828 0%, #d32f2f 100%);
            color: white;
            padding: 80px 5%;
            text-align: center;
        }

        .hero h1 {
            font-size: 48px;
            margin-bottom: 20px;
        }

        .hero p {
            font-size: 20px;
            margin-bottom: 30px;
            opacity: 0.9;
        }

        .hero-buttons {
            display: flex;
            gap: 15px;
            justify-content: center;
            flex-wrap: wrap;
        }

        .btn-primary {
            background: white;
            color: #c62828;
            padding: 15px 35px;
            border-radius: 30px;
            text-decoration: none;
            font-weight: bold;
            transition: all 0.3s;
            display: inline-block;
        }

        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 20px rgba(0,0,0,0.3);
        }

        .btn-secondary {
            background: transparent;
            color: white;
            padding: 15px 35px;
            border-radius: 30px;
            text-decoration: none;
            font-weight: bold;
            border: 2px solid white;
            transition: all 0.3s;
            display: inline-block;
        }

        .btn-secondary:hover {
            background: white;
            color: #c62828;
        }

        /* Stats Section */
        .stats {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 25px;
            padding: 60px 5%;
            background: white;
        }

        .stat-card {
            text-align: center;
            padding: 30px 20px;
            border-radius: 10px;
            background: #f8f9fa;
            transition: all 0.3s;
        }

        .stat-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 5px 20px rgba(0,0,0,0.1);
        }

        .stat-number {
            font-size: 42px;
            font-weight: bold;
            color: #c62828;
        }

        .stat-label {
            color: #666;
            margin-top: 10px;
            font-size: 16px;
        }

        /* Content Sections */
        .section {
            padding: 60px 5%;
        }

        .section-title {
            text-align: center;
            font-size: 32px;
            margin-bottom: 15px;
            color: #333;
        }

        .section-subtitle {
            text-align: center;
            color: #666;
            margin-bottom: 40px;
            font-size: 18px;
        }

        .section-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 30px;
            max-width: 1200px;
            margin: 0 auto;
        }

        .feature-card {
            background: white;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
            transition: all 0.3s;
            text-align: center;
        }

        .feature-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 5px 30px rgba(0,0,0,0.1);
        }

        .feature-icon {
            font-size: 48px;
            margin-bottom: 15px;
        }

        .feature-card h3 {
            color: #c62828;
            margin-bottom: 10px;
        }

        .feature-card p {
            color: #666;
            line-height: 1.6;
        }

        /* Recent Activity */
        .activity-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 30px;
            max-width: 1200px;
            margin: 0 auto;
        }

        @media (max-width: 768px) {
            .activity-grid {
                grid-template-columns: 1fr;
            }
        }

        .activity-card {
            background: white;
            padding: 25px;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
        }

        .activity-card h3 {
            color: #c62828;
            margin-bottom: 15px;
            padding-bottom: 10px;
            border-bottom: 2px solid #f0f0f0;
        }

        .activity-item {
            padding: 12px 0;
            border-bottom: 1px solid #f0f0f0;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .activity-item:last-child {
            border-bottom: none;
        }

        .activity-item .name {
            font-weight: 500;
        }

        .activity-item .blood-group {
            background: #c62828;
            color: white;
            padding: 2px 12px;
            border-radius: 12px;
            font-size: 12px;
            font-weight: bold;
        }

        .activity-item .status-pending {
            background: #ff9800;
            color: white;
            padding: 2px 12px;
            border-radius: 12px;
            font-size: 12px;
        }

        .activity-item .status-completed {
            background: #4caf50;
            color: white;
            padding: 2px 12px;
            border-radius: 12px;
            font-size: 12px;
        }

        .activity-item .date {
            color: #999;
            font-size: 12px;
        }

        .view-all-link {
            display: block;
            text-align: center;
            margin-top: 15px;
            color: #c62828;
            text-decoration: none;
            font-weight: 500;
        }

        .view-all-link:hover {
            text-decoration: underline;
        }

        /* Footer */
        footer {
            background: #1a1a1a;
            color: white;
            padding: 40px 5%;
            margin-top: 40px;
        }

        .footer-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 30px;
            max-width: 1200px;
            margin: 0 auto;
        }

        .footer-grid h4 {
            margin-bottom: 15px;
            color: #c62828;
        }

        .footer-grid ul {
            list-style: none;
        }

        .footer-grid ul li {
            margin-bottom: 8px;
        }

        .footer-grid a {
            color: #aaa;
            text-decoration: none;
            transition: color 0.3s;
        }

        .footer-grid a:hover {
            color: white;
        }

        .footer-bottom {
            text-align: center;
            padding-top: 30px;
            margin-top: 30px;
            border-top: 1px solid #333;
            color: #666;
            font-size: 14px;
        }

        /* Responsive */
        @media (max-width: 768px) {
            .navbar {
                flex-direction: column;
                gap: 15px;
            }

            .nav-links {
                flex-wrap: wrap;
                justify-content: center;
            }

            .hero h1 {
                font-size: 32px;
            }

            .hero p {
                font-size: 16px;
            }
        }
    </style>
</head>
<body>
    <!-- Navigation -->
    <nav class="navbar">
        <a href="index.php" class="logo">🩸 Blood<span>Bank</span></a>
        <div class="nav-links">
            <a href="index.php">Home</a>
            <a href="#about">About</a>
            <a href="#features">Features</a>
            <a href="#contact">Contact</a>
            <?php if(isset($_SESSION['user_id'])): ?>
                <a href="dashboard.php">Dashboard</a>
                <a href="logout.php" class="btn-login">Logout</a>
            <?php else: ?>
                <a href="login.php" class="btn-login">Login</a>
                <a href="register.php" style="background:rgba(255,255,255,0.1);">Register</a>
            <?php endif; ?>
        </div>
    </nav>

    <!-- Hero Section -->
    <section class="hero">
        <h1>Donate Blood, Save Lives</h1>
        <p>Every drop counts. Join us in our mission to ensure no one dies due to blood shortage.</p>
        <div class="hero-buttons">
            <?php if(isset($_SESSION['user_id'])): ?>
                <a href="donor.php" class="btn-primary">➕ Add Donor</a>
                <a href="request.php" class="btn-secondary">🩸 Request Blood</a>
            <?php else: ?>
                <a href="register.php" class="btn-primary">Get Started</a>
                <a href="login.php" class="btn-secondary">Login</a>
            <?php endif; ?>
        </div>
    </section>

    <!-- Statistics -->
    <section class="stats">
        <div class="stat-card">
            <div class="stat-number"><?php echo $donor_count; ?></div>
            <div class="stat-label">Total Donors</div>
        </div>
        <div class="stat-card">
            <div class="stat-number"><?php echo $request_count; ?></div>
            <div class="stat-label">Blood Requests</div>
        </div>
        <div class="stat-card">
            <div class="stat-number"><?php echo $pending_requests; ?></div>
            <div class="stat-label">Pending Requests</div>
        </div>
        <div class="stat-card">
            <div class="stat-number"><?php echo $donor_count > 0 ? round(($request_count / $donor_count) * 100, 1) : 0; ?>%</div>
            <div class="stat-label">Request Fulfillment Rate</div>
        </div>
    </section>

    <!-- Features -->
    <section id="features" class="section">
        <h2 class="section-title">Why Choose Our Blood Bank?</h2>
        <p class="section-subtitle">We make blood donation and request management simple and efficient</p>
        
        <div class="section-grid">
            <div class="feature-card">
                <div class="feature-icon">🩸</div>
                <h3>Easy Donor Registration</h3>
                <p>Register as a blood donor quickly and help save lives in your community.</p>
            </div>
            <div class="feature-card">
                <div class="feature-icon">🏥</div>
                <h3>Blood Request Management</h3>
                <p>Submit blood requests and track their status in real-time.</p>
            </div>
            <div class="feature-card">
                <div class="feature-icon">📊</div>
                <h3>Real-Time Statistics</h3>
                <p>Monitor blood availability and donor statistics at a glance.</p>
            </div>
            <div class="feature-card">
                <div class="feature-icon">🔒</div>
                <h3>Secure & Private</h3>
                <p>Your data is protected with industry-standard security measures.</p>
            </div>
            <div class="feature-card">
                <div class="feature-icon">📱</div>
                <h3>Mobile Friendly</h3>
                <p>Access the system from any device - desktop, tablet, or mobile.</p>
            </div>
            <div class="feature-card">
                <div class="feature-icon">⚡</div>
                <h3>Fast & Efficient</h3>
                <p>Streamlined processes ensure quick response to blood requests.</p>
            </div>
        </div>
    </section>

    <!-- Recent Activity -->
    <section id="activity" class="section" style="background: #f8f9fa;">
        <h2 class="section-title">Recent Activity</h2>
        <p class="section-subtitle">Latest donors and blood requests in our system</p>
        
        <div class="activity-grid">
            <!-- Recent Donors -->
            <div class="activity-card">
                <h3>👨‍⚕️ Recent Donors</h3>
                <?php if(count($recent_donors) > 0): ?>
                    <?php foreach($recent_donors as $donor): ?>
                        <div class="activity-item">
                            <span class="name"><?php echo htmlspecialchars($donor['donor_name']); ?></span>
                            <span class="blood-group"><?php echo htmlspecialchars($donor['blood_group']); ?></span>
                            <span class="date"><?php echo date('M d', strtotime($donor['created_at'])); ?></span>
                        </div>
                    <?php endforeach; ?>
                    <a href="view_donors.php" class="view-all-link">View All Donors →</a>
                <?php else: ?>
                    <p style="color:#999; text-align:center; padding:20px;">No donors registered yet.</p>
                <?php endif; ?>
            </div>

            <!-- Recent Requests -->
            <div class="activity-card">
                <h3>🩸 Recent Blood Requests</h3>
                <?php if(count($recent_requests) > 0): ?>
                    <?php foreach($recent_requests as $request): ?>
                        <div class="activity-item">
                            <span class="name"><?php echo htmlspecialchars($request['patient_name']); ?></span>
                            <span class="blood-group"><?php echo htmlspecialchars($request['blood_group']); ?></span>
                            <span class="<?php echo $request['status'] == 'Pending' ? 'status-pending' : 'status-completed'; ?>">
                                <?php echo htmlspecialchars($request['status']); ?>
                            </span>
                        </div>
                    <?php endforeach; ?>
                    <a href="view_requests.php" class="view-all-link">View All Requests →</a>
                <?php else: ?>
                    <p style="color:#999; text-align:center; padding:20px;">No blood requests yet.</p>
                <?php endif; ?>
            </div>
        </div>
    </section>

    <!-- Call to Action -->
    <section id="about" class="section" style="background: linear-gradient(135deg, #c62828 0%, #d32f2f 100%); color: white; text-align: center;">
        <h2 style="font-size: 32px; margin-bottom: 15px;">Ready to Make a Difference?</h2>
        <p style="font-size: 18px; margin-bottom: 30px; opacity: 0.9;">
            Join thousands of donors who are saving lives every day.
        </p>
        <?php if(!isset($_SESSION['user_id'])): ?>
            <a href="register.php" class="btn-primary" style="background: white; color: #c62828;">Register Now</a>
        <?php else: ?>
            <a href="donor.php" class="btn-primary" style="background: white; color: #c62828;">Add a Donor</a>
        <?php endif; ?>
    </section>

    <!-- Footer -->
    <footer id="contact">
        <div class="footer-grid">
            <div>
                <h4>🩸 BloodBank</h4>
                <p style="color: #aaa; line-height: 1.6;">Saving lives through efficient blood donation and request management.</p>
            </div>
            <div>
                <h4>Quick Links</h4>
                <ul>
                    <li><a href="index.php">Home</a></li>
                    <?php if(isset($_SESSION['user_id'])): ?>
                        <li><a href="dashboard.php">Dashboard</a></li>
                        <li><a href="donor.php">Add Donor</a></li>
                        <li><a href="request.php">Blood Request</a></li>
                    <?php else: ?>
                        <li><a href="login.php">Login</a></li>
                        <li><a href="register.php">Register</a></li>
                    <?php endif; ?>
                </ul>
            </div>
            <div>
                <h4>Resources</h4>
                <ul>
                    <li><a href="#">Why Donate Blood</a></li>
                    <li><a href="#">Eligibility Criteria</a></li>
                    <li><a href="#">Blood Safety</a></li>
                    <li><a href="#">FAQs</a></li>
                </ul>
            </div>
            <div>
                <h4>Contact</h4>
                <ul>
                    <li><a href="mailto:info@bloodbank.com">📧 info@bloodbank.com</a></li>
                    <li><a href="tel:+1234567890">📞 +1 (234) 567-890</a></li>
                    <li><a href="#">📍 123 Blood Drive, City</a></li>
                </ul>
            </div>
        </div>
        <div class="footer-bottom">
            <p>&copy; <?php echo date('Y'); ?> Blood Bank Management System. All rights reserved. | Made with ❤️</p>
        </div>
    </footer>
</body>
</html>