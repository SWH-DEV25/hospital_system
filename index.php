<?php include 'db.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>City Hospital | Global Excellence in Healthcare</title>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700&family=Roboto:wght@300;400;700&display=swap" rel="stylesheet">
    <style>
        :root { --maroon: #880e4f; --dark-maroon: #560027; --gold: #c0a060; --gray: #f8f9fa; --white: #ffffff; }
        
        body { font-family: 'Roboto', sans-serif; margin: 0; background: var(--white); color: #333; scroll-behavior: smooth; }
        h1, h2, h3 { font-family: 'Playfair Display', serif; }

        /* Professional Navigation */
        nav { background: white; padding: 25px 8%; display: flex; justify-content: space-between; align-items: center; border-bottom: 5px solid var(--gold); position: sticky; top: 0; z-index: 1000; box-shadow: 0 10px 30px rgba(0,0,0,0.1); }
        nav h1 { color: var(--maroon); margin: 0; font-size: 30px; letter-spacing: 2px; }
        nav .menu { display: flex; align-items: center; }
        nav .menu a { text-decoration: none; color: #444; margin-left: 30px; font-weight: 600; font-size: 14px; text-transform: uppercase; transition: 0.3s; }
        nav .menu a:hover { color: var(--maroon); }
        .staff-btn { background: var(--maroon); color: white !important; padding: 10px 22px; border-radius: 5px; box-shadow: 0 4px 15px rgba(136,14,79,0.3); }

        /* Giant Hero Section */
        .hero { height: 650px; background: linear-gradient(rgba(44,0,20,0.6), rgba(44,0,20,0.6)), url('https://images.unsplash.com/photo-1519494026892-80bbd2d6fd0d?auto=format&fit=crop&w=1600&q=80') center/cover; display: flex; align-items: center; justify-content: center; color: white; text-align: center; }
        .hero-content h2 { font-size: 65px; margin-bottom: 20px; text-shadow: 2px 2px 10px rgba(0,0,0,0.5); }
        .hero-content p { font-size: 22px; color: var(--gold); font-weight: 300; margin-bottom: 30px; }

        /* Find Doctors Grid */
        .doctors-section { padding: 100px 8%; background: var(--white); text-align: center; }
        .doctors-section h2 { font-size: 45px; color: var(--maroon); margin-bottom: 50px; }
        .doctor-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 30px; }
        .doctor-card { background: var(--gray); padding: 30px; border-radius: 15px; transition: 0.3s; border: 1px solid #eee; }
        .doctor-card:hover { transform: scale(1.05); box-shadow: 0 10px 30px rgba(0,0,0,0.1); }
        .doctor-card h3 { color: var(--maroon); margin-bottom: 5px; }
        .doctor-card p { color: var(--gold); font-weight: bold; margin-bottom: 15px; }

        .about-section { padding: 120px 8%; display: flex; align-items: center; gap: 80px; background: #fff; }
        .about-image { flex: 1; position: relative; }
        .about-image img { width: 100%; border-radius: 15px; box-shadow: 30px 30px 0px var(--gold); }
        .about-text { flex: 1.2; }
        .about-text h4 { color: var(--gold); letter-spacing: 4px; font-weight: 700; margin-bottom: 15px; }
        .about-text h2 { color: var(--maroon); font-size: 48px; line-height: 1.2; margin-bottom: 25px; }
        .about-text p { font-size: 18px; line-height: 1.9; color: #666; margin-bottom: 20px; }

        .services { padding: 100px 8%; background: var(--gray); text-align: center; }
        .services h2 { font-size: 45px; color: var(--maroon); margin-bottom: 50px; }
        .service-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(280px, 1fr)); gap: 30px; }
        .service-card { background: white; padding: 40px; border-radius: 10px; transition: 0.4s; border-bottom: 5px solid transparent; }
        .service-card:hover { transform: translateY(-10px); border-bottom: 5px solid var(--maroon); box-shadow: 0 15px 40px rgba(0,0,0,0.1); }
        .service-card h3 { font-size: 24px; margin-bottom: 15px; }

        .achievements { background: var(--dark-maroon); color: white; padding: 100px 8%; display: flex; justify-content: space-around; flex-wrap: wrap; text-align: center; }
        .stat-box { padding: 20px; min-width: 200px; }
        .stat-box h2 { font-size: 60px; color: var(--gold); margin: 0; }
        .stat-box p { font-size: 16px; text-transform: uppercase; letter-spacing: 2px; color: #ddd; margin-top: 15px; }

        /* Portal Section & Improved Result Layout */
        .portal-section { padding: 120px 8%; text-align: center; background: #fff; }
        .tracking-box { background: var(--gray); padding: 60px; border-radius: 15px; max-width: 850px; margin: auto; border: 1px solid #eee; }
        .tracking-box input { padding: 20px; width: 60%; border: 2px solid #ddd; border-radius: 5px; font-size: 18px; outline: none; transition: 0.3s; }
        .tracking-box button { padding: 20px 40px; background: var(--maroon); color: white; border: none; border-radius: 5px; cursor: pointer; font-weight: 700; font-size: 16px; margin-left: 10px; text-transform: uppercase; }
        .tracking-box button:hover { background: var(--dark-maroon); }
        
        .result-container { margin-top: 40px; text-align: left; }
        .result-card { background: white; padding: 25px; border-radius: 8px; box-shadow: 0 5px 15px rgba(0,0,0,0.05); border-top: 5px solid var(--gold); margin-bottom: 20px; }
        .result-card h3 { margin-top: 0; color: var(--maroon); }
        .dl-btn { background: var(--maroon); color: white; padding: 12px 25px; text-decoration: none; border-radius: 5px; font-weight: bold; display: inline-block; margin-top: 15px; transition: 0.2s; }
        .dl-btn:hover { background: var(--dark-maroon); }
    </style>
</head>
<body>

<nav>
    <h1>CITY HOSPITAL</h1>
    <div class="menu">
        <a href="index.php">Home</a>
        <a href="#about">About Our Legacy</a>
        <a href="#doctors">Find Doctors</a>
        <a href="#services">Our Services</a>
        <a href="public_appointment.php">Book Appointment</a>
        <a href="#track">Patient Portal</a>
        <a href="staff_login.php" class="staff-btn">Staff Login</a>
    </div>
</nav>

<header class="hero">
    <div class="hero-content">
        <h2>Healing Hands, Caring Hearts.</h2>
        <p>Providing World-Class Healthcare Infrastructure Since 1998</p>
        <a href="public_appointment.php" style="background: var(--gold); color:white; padding: 15px 40px; text-decoration:none; border-radius:50px; font-weight:bold; font-size:18px;">Get an Appointment</a>
    </div>
</header>

<section id="doctors" class="doctors-section">
    <h2>Our Expert Specialists</h2>
    <div class="doctor-grid">
        <?php
        $doc_res = $conn->query("SELECT * FROM doctors ORDER BY name ASC");
        if ($doc_res && $doc_res->num_rows > 0) {
            while ($doc = $doc_res->fetch_assoc()) {
                echo "<div class='doctor-card'>
                        <h3>Dr. {$doc['name']}</h3>
                        <p>{$doc['specialization']}</p>
                        <a href='public_appointment.php?doctor=" . urlencode($doc['name']) . "' style='color:var(--maroon); font-weight:bold; text-decoration:none;'>Book Now &rarr;</a>
                      </div>";
            }
        } else {
            echo "<p>No doctors found.</p>";
        }
        ?>
    </div>
</section>

<section id="about" class="about-section">
    <div class="about-image">
        <img src="https://images.unsplash.com/photo-1516549655169-df83a0774514?auto=format&fit=crop&w=800&q=80" alt="Hospital Legacy">
    </div>
    <div class="about-text">
        <h4>OVER TWO DECADES OF EXCELLENCE</h4>
        <h2>A Tradition of Trust and Medical Innovation</h2>
        <p>Founded in 1998, City Hospital started with a single mission: to provide the highest quality medical care to every citizen, regardless of their background.</p>
        <p>Our facility houses 12 specialized departments, ranging from advanced Cardiology to Neonatal Intensive Care.</p>
    </div>
</section>

<section id="services" class="services">
    <h2>Specialized Healthcare Services</h2>
    <div class="service-grid">
        <div class="service-card"><h3>Cardiology</h3><p>Advanced heart care including non-invasive diagnostics and bypass surgery.</p></div>
        <div class="service-card"><h3>Neurology</h3><p>Specialized treatment for brain, spinal cord, and nervous system disorders.</p></div>
        <div class="service-card"><h3>Pediatrics</h3><p>Dedicated child care wing with 24/7 pediatric emergency support.</p></div>
        <div class="service-card"><h3>Orthopedics</h3><p>Expert joint replacements and sports medicine with rehab facilities.</p></div>
    </div>
</section>

<section class="achievements">
    <div class="stat-box"><h2>98.7%</h2><p>Patient Recovery Rate</p></div>
    <div class="stat-box"><h2>250+</h2><p>International Doctors</p></div>
    <div class="stat-box"><h2>15+</h2><p>Global Awards</p></div>
    <div class="stat-box"><h2>24/7</h2><p>Emergency Trauma Care</p></div>
</section>

<section id="track" class="portal-section">
    <h2 style="color: var(--maroon); font-size: 45px; margin-bottom: 20px;">Patient Support Portal</h2>
    <div class="tracking-box">
        <form method="POST" action="index.php#track">
            <input type="text" name="track_phone" placeholder="Enter Mobile (e.g. 03xxxxxxxxx)" required>
            <button type="submit" name="check_status">TRACK NOW</button>
        </form>

        <?php
        if (isset($_POST['check_status'])) {
            $phone = $conn->real_escape_string(trim($_POST['track_phone']));
            
            // FINAL JOIN QUERY: Tables aur Columns ke names ko database ke mutabiq sahi kiya gaya hai
            $sql = "SELECT 
                        a.id, 
                        p.name AS patient_name, 
                        d.name AS doctor_name, 
                        a.appointment_date, 
                        a.status, 
                        a.is_verified 
                    FROM appointments a 
                    JOIN patients p ON a.patient_id = p.id 
                    JOIN doctors d ON a.doctor_id = d.id 
                    WHERE p.phone = '$phone' 
                    ORDER BY a.id DESC";
            
            $res = $conn->query($sql);
            
            if ($res && $res->num_rows > 0) {
                echo "<div class='result-container'>";
                while ($row = $res->fetch_assoc()) {
                    $is_confirmed = ($row['is_verified'] == 1 || strtolower($row['status']) == 'confirmed');
                    $f_date = date('d M Y, h:i A', strtotime($row['appointment_date']));
                    
                    echo "<div class='result-card'>
                            <h3>Record for: " . htmlspecialchars($row['patient_name']) . "</h3>
                            <p><strong>Consultant:</strong> Dr. " . htmlspecialchars($row['doctor_name']) . "</p>
                            <p><strong>Schedule:</strong> {$f_date}</p>
                            <p><strong>Status:</strong> " . ($is_confirmed ? "<span style='color:green; font-weight:bold;'>✅ Appointment Confirmed</span>" : "<span style='color:orange; font-weight:bold;'>⏳ In-Process</span>") . "</p>";
                    
                    if ($is_confirmed) {
                        echo "<a href='generate_slip.php?id={$row['id']}' class='dl-btn'>📥 DOWNLOAD YOUR SLIP</a>";
                    }
                    echo "</div>";
                }
                echo "</div>";
            } else { 
                echo "<p style='color:red; font-weight:bold; margin-top:30px;'>No records found for this number.</p>"; 
            }
        }
        ?>
    </div>
</section>

<footer>
    <div class="footer-logo">CITY HOSPITAL</div>
    <p>123 Medical Plaza, Health City | Phone: +92 300 1234567</p>
    <p style="margin-top: 40px; border-top: 1px solid #333; padding-top: 20px; font-size: 14px; color: #666;">
        &copy; 2026 City Hospital Management System. A Legacy of Care Since 1998.
    </p>
</footer>

</body>
</html>