<?php include 'db.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Doctor Schedules | City Hospital</title>
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@300;400;700&display=swap" rel="stylesheet">
    <style>
        :root { --maroon: #880e4f; --gold: #c0a060; --gray: #f8f9fa; }
        body { font-family: 'Roboto', sans-serif; margin: 0; background: var(--gray); }
        
        nav { background: white; padding: 20px 8%; display: flex; justify-content: space-between; align-items: center; border-bottom: 4px solid var(--gold); }
        nav h1 { color: var(--maroon); margin: 0; font-size: 24px; }
        
        .container { padding: 50px 8%; }
        .header-box { text-align: center; margin-bottom: 50px; }
        .header-box h2 { color: var(--maroon); font-size: 36px; }

        /* Schedule Table Styling */
        .schedule-card { background: white; border-radius: 8px; box-shadow: 0 4px 15px rgba(0,0,0,0.05); overflow: hidden; margin-bottom: 30px; }
        table { width: 100%; border-collapse: collapse; }
        th { background: var(--maroon); color: white; padding: 15px; text-align: left; text-transform: uppercase; font-size: 14px; }
        td { padding: 20px 15px; border-bottom: 1px solid #eee; }
        tr:hover { background: #fffcf5; }

        .dept-tag { background: var(--gold); color: white; padding: 4px 10px; border-radius: 4px; font-size: 12px; font-weight: bold; }
        .book-link { color: var(--maroon); text-decoration: none; font-weight: bold; border: 1px solid var(--maroon); padding: 8px 15px; border-radius: 4px; transition: 0.3s; }
        .book-link:hover { background: var(--maroon); color: white; }

        footer { background: #1a1a1a; color: #888; padding: 40px; text-align: center; margin-top: 50px; }
    </style>
</head>
<body>

<nav>
    <h1>CITY HOSPITAL</h1>
    <a href="index.php" style="text-decoration:none; color:var(--maroon); font-weight:bold;">← Back to Home</a>
</nav>

<div class="container">
    <div class="header-box">
        <h2>Consultant Directory & Timings</h2>
        <p>Find the right specialist and check their weekly availability.</p>
    </div>

    <div class="schedule-card">
        <table>
            <thead>
                <tr>
                    <th>Doctor Name</th>
                    <th>Specialty</th>
                    <th>Weekly Schedule</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $sql = "SELECT * FROM doctors ORDER BY specialty ASC";
                $result = $conn->query($sql);
                
                if($result->num_rows > 0) {
                    while($row = $result->fetch_assoc()) {
                        echo "<tr>
                            <td>
                                <div style='display:flex; align-items:center;'>
                                    <span style='font-size:30px; margin-right:15px;'>👨‍⚕️</span>
                                    <b>Dr. {$row['name']}</b>
                                </div>
                            </td>
                            <td><span class='dept-tag'>" . ($row['specialty'] ?? 'General Physician') . "</span></td>
                            <td style='color:#555;'>🕒 " . ($row['timing'] ?? 'Mon-Fri: 09:00 - 17:00') . "</td>
                            <td><a href='public_appointment.php?doc_id={$row['id']}' class='book-link'>Book Now</a></td>
                        </tr>";
                    }
                } else {
                    echo "<tr><td colspan='4' style='text-align:center;'>No doctors found.</td></tr>";
                }
                ?>
            </tbody>
        </table>
    </div>
</div>

<footer>
    &copy; 2025 City Hospital Healthcare Group.
</footer>

</body>
</html>