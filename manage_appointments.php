<?php 
include 'db.php';
session_start();

// 🔐 Session check (Optional but recommended if standard for staff pages)
if (!isset($_SESSION['staff'])) {
    header("Location: staff_login.php");
    exit();
}

/* =========================
   CONFIRM APPOINTMENT
========================= */
if (isset($_GET['confirm_id'])) {
    $id = intval($_GET['confirm_id']);

    // Update appointment status
    $conn->query("UPDATE appointments SET status='confirmed', is_verified=1 WHERE id=$id");

    // Get patient details safely
    $res = $conn->query("
        SELECT p.name
        FROM appointments a
        LEFT JOIN patients p ON a.patient_id = p.id
        WHERE a.id = $id
    ");

    if ($res && $res->num_rows > 0) {
        $data = $res->fetch_assoc();
        $name = $data['name'];
        
        $to = isset($data['email']) ? $data['email'] : ''; 

        if (!empty($to)) {
            $subject = "Appointment Confirmed";
            $message = "Dear $name, your appointment has been confirmed.";
            $headers = "From: hospital@localhost";
            mail($to, $subject, $message, $headers);
        }
    }

    header("Location: manage_appointments.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Appointments | City Hospital</title>
    <link rel="stylesheet" href="style.css"> 
</head>
<body>

<div class="app-container">
    
    <div class="sidebar">
        <div class="sidebar-brand">
            CITY HOSPITAL
            <span>Staff Panel</span>
        </div>
        <ul class="sidebar-menu">
            <li><a href="staff_dashboard.php">📊 Dashboard</a></li>
            <li><a href="manage_doctors.php">👨‍⚕️ Doctors</a></li>
            <li><a href="manage_patients.php">👥 Patients</a></li>
            <li><a href="manage_appointments.php" class="active">📅 Appointments</a></li>
            <li><a href="staff_dashboard.php?action=backup">💾 Backup</a></li>
            <li class="logout-item">
                <a class="logout-btn" href="logout.php">🚪 Logout</a>
            </li>
        </ul>
    </div>

    <div class="main-content">
        <h1>Appointment Management</h1>

        <div class="table-container">
            <table>
                <thead>
                    <tr>
                        <th>Patient</th>
                        <th>Doctor</th>
                        <th>Status</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                <?php
                // Main Display Query
                $res = $conn->query("
                    SELECT 
                        a.id,
                        a.status,
                        a.is_verified,
                        p.name AS patient_name,
                        d.name AS doctor_name
                    FROM appointments a
                    LEFT JOIN patients p ON a.patient_id = p.id
                    LEFT JOIN doctors d ON a.doctor_id = d.id
                    ORDER BY a.id DESC
                ");

                if (!$res) {
                    die("<tr><td colspan='4' style='color:var(--danger); text-align:center;'>SQL ERROR: " . htmlspecialchars($conn->error) . "</td></tr>");
                }

                if ($res->num_rows == 0) {
                    echo "<tr><td colspan='4' style='text-align:center; color:#64748b;'>No appointments found.</td></tr>";
                }

                while ($row = $res->fetch_assoc()) {
                    $patient = !empty($row['patient_name']) ? htmlspecialchars($row['patient_name']) : 'N/A';
                    $doctor  = !empty($row['doctor_name']) ? htmlspecialchars($row['doctor_name']) : 'N/A';

                    $confirmed = (strtolower($row['status']) == 'confirmed' || $row['is_verified'] == 1);

                    echo "<tr>
                        <td><strong>$patient</strong></td>
                        <td>Dr. $doctor</td>
                        <td>";
                        
                    if ($confirmed) {
                        echo "<span class='badge badge-success'>Confirmed</span>";
                    } else {
                        echo "<span class='badge badge-pending'>Pending</span>";
                    }
                    
                    echo "</td>
                        <td>";

                    if (!$confirmed) {
                        // Confirm button with style.css styling
                        echo "<a class='btn' style='background: var(--success); color: white;' href='manage_appointments.php?confirm_id={$row['id']}'>Confirm</a>";
                    } else {
                        echo "<span class='btn btn-processed'>✓ Processed</span>";
                    }

                    echo "</td></tr>";
                }
                ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

</body>
</html>