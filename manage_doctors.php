<?php 
include 'db.php'; 
session_start(); 

// 🔐 Session check
if (!isset($_SESSION['staff'])) { 
    header("Location: staff_login.php"); 
    exit(); 
}

if (isset($_POST['save_doctor'])) {
    $name = $conn->real_escape_string($_POST['name']);
    $specialization = $conn->real_escape_string($_POST['specialization']);
    $phone = $conn->real_escape_string($_POST['phone']);
    $email = $conn->real_escape_string($_POST['email']);
    $timing = $conn->real_escape_string($_POST['timing']);
    
    if (!empty($_POST['id'])) {
        $id = intval($_POST['id']);
        $sql = "UPDATE doctors SET name='$name', specialization='$specialization', phone='$phone', email='$email', timing='$timing' WHERE id=$id";
    } else {
        $sql = "INSERT INTO doctors (name, specialization, phone, email, timing) VALUES ('$name', '$specialization', '$phone', '$email', '$timing')";
    }
    
    if ($conn->query($sql)) {
        header("Location: manage_doctors.php");
        exit();
    } else {
        die("Database Error: " . $conn->error);
    }
}

if (isset($_GET['delete'])) {
    $id = intval($_GET['delete']);
    $conn->query("DELETE FROM doctors WHERE id=$id");
    header("Location: manage_doctors.php");
    exit();
}

$edit_doc = null;
if (isset($_GET['edit'])) {
    $id = intval($_GET['edit']);
    $result = $conn->query("SELECT * FROM doctors WHERE id=$id");
    if ($result) {
        $edit_doc = $result->fetch_assoc();
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Doctors | City Hospital</title>
    <link rel="stylesheet" href="style.css"> 
    <style>
        /* Sirf Form ke grid block aur simple button ke liye minor adjustments */
        .form-grid { 
            display: grid; 
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); 
            gap: 15px; 
            margin-bottom: 20px; 
        }
        .form-grid input { 
            padding: 12px; 
            border: 1px solid var(--border); 
            border-radius: 6px; 
            width: 100%; 
            font-size: 0.9rem;
            outline: none;
        }
        .form-grid input:focus {
            border-color: var(--primary);
        }
        .form-title {
            font-size: 1.1rem;
            font-weight: 600;
            color: var(--dark);
            margin-bottom: 15px;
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
            <li><a href="manage_doctors.php" class="active">👨‍⚕️ Doctors</a></li>
            <li><a href="manage_patients.php">👥 Patients</a></li>
            <li><a href="manage_appointments.php">📅 Appointments</a></li>
            <li><a href="staff_dashboard.php?action=backup">💾 Backup</a></li>
            <li class="logout-item"><a class="logout-btn" href="logout.php">🚪 Logout</a></li>
        </ul>
    </div>

    <div class="main-content">
        <h1>Doctor Management</h1>
        
        <div class="card" style="margin-bottom: 30px;">
            <div class="form-title"><?php echo $edit_doc ? "✏️ Update Doctor Details" : "➕ Add New Doctor"; ?></div>
            <form method="POST">
                <input type="hidden" name="id" value="<?php echo $edit_doc['id'] ?? ''; ?>">
                <div class="form-grid">
                    <input type="text" name="name" placeholder="Name" value="<?php echo $edit_doc['name'] ?? ''; ?>" required>
                    <input type="text" name="specialization" placeholder="Specialization" value="<?php echo $edit_doc['specialization'] ?? ''; ?>" required>
                    <input type="text" name="phone" placeholder="Phone" value="<?php echo $edit_doc['phone'] ?? ''; ?>">
                    <input type="text" name="email" placeholder="Email" value="<?php echo $edit_doc['email'] ?? ''; ?>">
                    <input type="text" name="timing" placeholder="Timing" value="<?php echo $edit_doc['timing'] ?? ''; ?>" required>
                </div>
                <button type="submit" name="save_doctor" class="btn" style="background: var(--primary); color: white; padding: 10px 24px; font-size:0.9rem;">Save Changes</button>
                <?php if ($edit_doc): ?>
                    <a href="manage_doctors.php" class="btn" style="background: #e2e8f0; color: #475569; padding: 10px 24px; font-size:0.9rem; text-decoration:none; margin-left: 5px;">Cancel</a>
                <?php endif; ?>
            </form>
        </div>

        <div class="table-container">
            <table>
                <thead>
                    <tr>
                        <th>Doctor Name</th>
                        <th>Specialization</th>
                        <th>Timing</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $res = $conn->query("SELECT * FROM doctors ORDER BY id DESC");
                    if ($res->num_rows == 0) {
                        echo "<tr><td colspan='4' style='text-align:center; color:#64748b;'>No doctors found.</td></tr>";
                    }
                    while($row = $res->fetch_assoc()) {
                        echo "<tr>
                            <td><strong>Dr. " . htmlspecialchars($row['name']) . "</strong></td>
                            <td><span class='badge' style='background: #e0e7ff; color: #4338ca;'>" . htmlspecialchars($row['specialization']) . "</span></td>
                            <td>" . htmlspecialchars($row['timing']) . "</td>
                            <td>
                                <a href='manage_doctors.php?edit={$row['id']}' class='btn btn-edit'>Edit</a>
                                <a href='manage_doctors.php?delete={$row['id']}' class='btn btn-delete' onclick='return confirm(\"Are you sure you want to remove this doctor?\")'>Remove</a>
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