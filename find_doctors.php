<?php
include 'db.php';
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Our Specialists | City Hospital</title>
    <link rel="stylesheet" href="style.css">
    <style>
        :root { --ak-blue: #004a99; }
        body { background: #f8fafc; font-family: 'Segoe UI', sans-serif; }
        
        .doctor-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 25px;
            margin-top: 40px;
        }

        .doctor-card {
            background: white;
            border-radius: 12px;
            padding: 25px;
            text-align: center;
            box-shadow: 0 4px 15px rgba(0,0,0,0.05);
            border-top: 5px solid var(--ak-blue);
            transition: transform 0.3s;
        }

        .doctor-card:hover { transform: translateY(-5px); }

        .doc-icon {
            font-size: 3rem;
            background: #f0f7ff;
            width: 80px;
            height: 80px;
            line-height: 80px;
            border-radius: 50%;
            margin: 0 auto 15px;
            display: block;
        }

        .specialization {
            color: var(--ak-blue);
            font-weight: bold;
            text-transform: uppercase;
            font-size: 0.8rem;
            letter-spacing: 1px;
        }

        .book-btn {
            display: inline-block;
            margin-top: 15px;
            background: var(--ak-blue);
            color: white;
            padding: 10px 20px;
            border-radius: 5px;
            text-decoration: none;
            font-weight: bold;
        }
    </style>
</head>
<body>

<nav style="background: white; border-bottom: 4px solid var(--ak-blue); padding: 15px 10%; display: flex; align-items: center;">
    <div style="font-size: 1.5rem; font-weight: bold; color: var(--ak-blue);">🏥 CITY HOSPITAL</div>
    <div style="margin-left: auto;">
        <a href="index.php" style="text-decoration: none; color: #334155; font-weight: 600;">Home</a>
    </div>
</nav>

<div class="container" style="padding: 50px 10%;">
    <h1 style="color: var(--ak-blue); text-align: center;">Our Expert Specialists</h1>
    <p style="text-align: center; color: #64748b;">Meet our team of world-class medical professionals</p>

    <div class="doctor-grid">
        <?php
        $result = $conn->query("SELECT * FROM doctors");
        if ($result->num_rows > 0) {
            while($row = $result->fetch_assoc()) {
                echo "
                <div class='doctor-card'>
                    <span class='doc-icon'>👨‍⚕️</span>
                    <span class='specialization'>{$row['specialization']}</span>
                    <h3 style='margin: 10px 0;'>Dr. {$row['name']}</h3>
                    <p style='color: #64748b; font-size: 0.9rem;'>Available for consultations</p>
                    <a href='public_appointment.php?doc_id={$row['id']}' class='book-btn'>Book Appointment</a>
                </div>";
            }
        } else {
            echo "<p style='text-align:center; grid-column: 1/-1;'>No doctors found at the moment.</p>";
        }
        ?>
    </div>
</div>

</body>
</html>