<?php 
session_start();
include 'db.php';

// 🔐 Session check (IMPORTANT)
if (!isset($_SESSION['staff'])) {
    header("Location: staff_login.php");
    exit();
}

/* ==========================================
   💾 DATABASE BACKUP ENGINE (DO NOT REMOVE)
   ========================================== */
if (isset($_GET['action']) && $_GET['action'] == 'backup') {
    // Database se saari tables fetch karne ke liye
    $tables = array();
    $result = $conn->query("SHOW TABLES");
    while ($row = $result->fetch_row()) {
        $tables[] = $row[0];
    }

    $sql_script = "-- City Hospital Database Backup\n";
    $sql_script .= "-- Generated: " . date('Y-m-d H:i:s') . "\n\n";

    foreach ($tables as $table) {
        // Table structure dump build karna
        $query = "SHOW CREATE TABLE `$table`";
        $res = $conn->query($query);
        $row = $res->fetch_row();
        $sql_script .= "\n\n" . $row[1] . ";\n\n";

        // Table records data dump build karna
        $query = "SELECT * FROM `$table`";
        $res = $conn->query($query);
        $column_count = $res->field_count;

        while ($row = $res->fetch_row()) {
            $sql_script .= "INSERT INTO `$table` VALUES(";
            for ($j = 0; $j < $column_count; $j++) {
                if (isset($row[$j])) {
                    $row[$j] = $conn->real_escape_string($row[$j]);
                    $sql_script .= '"' . $row[$j] . '"';
                } else {
                    $sql_script .= 'NULL';
                }
                if ($j < ($column_count - 1)) {
                    $sql_script .= ',';
                }
            }
            $sql_script .= ");\n";
        }
        $sql_script .= "\n";
    }

    // Direct download dynamic .sql format header settings
    if (!empty($sql_script)) {
        $backup_file_name = 'hospital_db_backup_' . date('Y-m-d') . '.sql';
        header('Content-Type: application/octet-stream');
        header("Content-Transfer-Encoding: Binary");
        header("Content-disposition: attachment; filename=\"" . $backup_file_name . "\"");
        echo $sql_script;
        exit;
    }
}

// 📊 Stats
$patient_count = $conn->query("SELECT COUNT(*) as total FROM patients")->fetch_assoc()['total'];
$doctor_count = $conn->query("SELECT COUNT(*) as total FROM doctors")->fetch_assoc()['total'];
$appointment_count = $conn->query("SELECT COUNT(*) as total FROM appointments")->fetch_assoc()['total'];
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Staff Dashboard | City Hospital</title>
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
            <li><a href="staff_dashboard.php" class="active">📊 Dashboard</a></li>
            <li><a href="manage_doctors.php">👨‍⚕️ Doctors</a></li>
            <li><a href="manage_patients.php">👥 Patients</a></li>
            <li><a href="manage_appointments.php">📅 Appointments</a></li>
            <li><a href="staff_dashboard.php?action=backup">💾 Backup</a></li>
            <li class="logout-item">
                <a class="logout-btn" href="logout.php">🚪 Logout</a>
            </li>
        </ul>
    </div>

    <div class="main-content">
        
        <h1>Welcome, <?php echo htmlspecialchars($_SESSION['staff']); ?></h1>

        <div class="dashboard-grid">

            <div class="card">
                <h3>Total Patients</h3>
                <span class="count"><?php echo $patient_count; ?></span>
            </div>

            <div class="card patient-card">
                <h3>Total Doctors</h3>
                <span class="count"><?php echo $doctor_count; ?></span>
            </div>

            <div class="card appointment-card">
                <h3>Total Appointments</h3>
                <span class="count"><?php echo $appointment_count; ?></span>
            </div>

        </div>

    </div>
</div>

</body>
</html>