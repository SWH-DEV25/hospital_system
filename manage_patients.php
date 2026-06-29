<?php 
include 'db.php'; 
session_start(); 

// 🔐 Session check (Consistent with other dashboard files)
if (!isset($_SESSION['staff'])) { 
    header("Location: staff_login.php"); 
    exit(); 
}

// Handle Delete Action
if (isset($_GET['delete_id'])) {
    $id = intval($_GET['delete_id']);
    $conn->query("DELETE FROM patients WHERE id = $id");
    header("Location: manage_patients.php");
    exit();
}

// Handle Update Action (Processing the Edit Form)
if (isset($_POST['update_patient'])) {
    $id = intval($_POST['patient_id']);
    $name = $conn->real_escape_string($_POST['name']);
    $phone = $conn->real_escape_string($_POST['phone']);
    
    $conn->query("UPDATE patients SET name='$name', phone='$phone' WHERE id=$id");
    header("Location: manage_patients.php?msg=Updated");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Patients | City Hospital</title>
    <link rel="stylesheet" href="style.css"> 
    <style>
        /* Specific tweaks for inline Edit Patient Form styling */
        .inline-edit-form {
            background: #fff;
            padding: 24px;
            border-radius: 12px;
            margin-bottom: 25px;
            border-left: 4px solid var(--warning);
            box-shadow: var(--shadow);
        }
        .form-flex {
            display: flex;
            gap: 15px;
            flex-wrap: wrap;
            align-items: center;
            margin-top: 15px;
        }
        .form-flex input {
            padding: 10px 14px;
            border: 1px solid var(--border);
            border-radius: 6px;
            outline: none;
            font-size: 0.9rem;
            min-width: 220px;
        }
        .form-flex input:focus {
            border-color: var(--primary);
        }
    </style>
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
            <li><a href="manage_patients.php" class="active">👥 Patients</a></li>
            <li><a href="manage_appointments.php">📅 Appointments</a></li>
            <li><a href="staff_dashboard.php?action=backup">💾 Backup</a></li>
            <li class="logout-item"><a class="logout-btn" href="logout.php">🚪 Logout</a></li>
        </ul>
    </div>

    <div class="main-content">
        <h1>Patient Records</h1>

        <?php if(isset($_GET['edit_id'])): 
            $edit_id = intval($_GET['edit_id']);
            $res = $conn->query("SELECT * FROM patients WHERE id=$edit_id");
            if($res && $res->num_rows > 0):
                $p = $res->fetch_assoc();
        ?>
            <div class="inline-edit-form">
                <h3 style="font-size: 1.1rem; font-weight: 600; color: var(--dark);">✏️ Edit Patient: <?php echo htmlspecialchars($p['name']); ?></h3>
                <form method="POST" class="form-flex">
                    <input type="hidden" name="patient_id" value="<?php echo $p['id']; ?>">
                    <input type="text" name="name" value="<?php echo htmlspecialchars($p['name']); ?>" required placeholder="Patient Name">
                    <input type="text" name="phone" value="<?php echo htmlspecialchars($p['phone']); ?>" required placeholder="Phone Number">
                    <button type="submit" name="update_patient" class="btn" style="background: var(--success); color: white; padding: 10px 20px;">Save Changes</button>
                    <a href="manage_patients.php" class="btn btn-processed" style="padding: 10px 20px; text-decoration: none;">Cancel</a>
                </form>
            </div>
        <?php 
            endif;
        endif; 
        ?>

        <div class="table-container">
            <table>
                <thead>
                    <tr>
                        <th>Patient Name</th>
                        <th>Phone Number</th>
                        <th>Joined Date</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $result = $conn->query("SELECT * FROM patients ORDER BY id DESC");
                    
                    if ($result->num_rows == 0) {
                        echo "<tr><td colspan='4' style='text-align:center; color:#64748b;'>No patient records found.</td></tr>";
                    }

                    while ($row = $result->fetch_assoc()) {
                        // Safe formatting for date fallback
                        $joined_date = isset($row['created_at']) ? date('d M Y', strtotime($row['created_at'])) : 'N/A';
                        
                        echo "<tr>
                            <td><strong>" . htmlspecialchars($row['name']) . "</strong></td>
                            <td>" . htmlspecialchars($row['phone']) . "</td>
                            <td><span class='badge' style='background: #f1f5f9; color: #475569;'>" . $joined_date . "</span></td>
                            <td>
                                <a href='manage_patients.php?edit_id={$row['id']}' class='btn btn-edit'>Edit</a>
                                <a href='manage_patients.php?delete_id={$row['id']}' class='btn btn-delete' onclick='return confirm(\"Are you sure you want to completely remove this patient record?\")'>Remove</a>
                            </td>
                        </tr>";
                    }
                    ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

</body>
</html>