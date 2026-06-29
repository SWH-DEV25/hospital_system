<?php
include 'db.php';

$search_result = null;

if (isset($_POST['track_status'])) {
    $phone = $conn->real_escape_string($_POST['mobile_number']);

    // We join appointments with patients using the phone number
    // We use the EXACT column names from your database
    $sql = "SELECT a.patient_name, a.doctor_name, a.app_date, a.status 
            FROM appointments a 
            JOIN patients p ON a.patient_id = p.id 
            WHERE p.phone = '$phone' 
            ORDER BY a.id DESC LIMIT 1";

    $result = $conn->query($sql);
    if ($result && $result->num_rows > 0) {
        $search_result = $result->fetch_assoc();
    } else {
        $error = "No record found for this mobile number.";
    }
}
?>

<div class="portal-card">
    <form method="POST">
        <input type="text" name="mobile_number" placeholder="Enter Mobile Number" required>
        <button type="submit" name="track_status">TRACK STATUS</button>
    </form>

    <?php if ($search_result): ?>
        <div class="result-box">
            <p><strong>Patient:</strong> <?php echo $search_result['patient_name']; ?></p>
            <p><strong>Doctor:</strong> Dr. <?php echo $search_result['doctor_name']; ?></p>
            <p><strong>Date:</strong> <?php echo date('d M Y, h:i A', strtotime($search_result['app_date'])); ?></p>
            <p><strong>Status:</strong> 
                <?php 
                $status = $search_result['status'];
                if ($status == 'Confirmed') echo "✅ Confirmed";
                elseif ($status == 'Cancelled') echo "❌ Cancelled";
                else echo "⏳ Processing";
                ?>
            </p>
        </div>
    <?php elseif (isset($error)): ?>
        <p style="color:red; margin-top:10px;"><?php echo $error; ?></p>
    <?php endif; ?>
</div>