<?php
include 'db.php';

if (isset($_GET['check_status'])) {
    $phone = $conn->real_escape_string($_GET['track_phone']);
    
    $sql = "SELECT a.id, p.name as p_name, d.name as d_name, a.appointment_date, a.is_verified 
            FROM appointments a
            JOIN patients p ON a.patient_id = p.id
            JOIN doctors d ON a.doctor_id = d.id
            WHERE p.phone = '$phone' 
            ORDER BY a.id DESC LIMIT 1";

    $result = $conn->query($sql);

    if ($result->num_rows > 0) {
        $row = $result->fetch_assoc();
        $is_v = $row['is_verified'];
        
        echo "<div style='padding: 20px; border-radius: 10px; background: " . ($is_v ? "#dcfce7" : "#fef3c7") . "; text-align: left;'>";
        echo "<p><strong>Patient:</strong> {$row['p_name']}</p>";
        echo "<p><strong>Doctor:</strong> Dr. {$row['d_name']}</p>";
        echo "<p><strong>Date:</strong> " . date('d M Y - h:i A', strtotime($row['appointment_date'])) . "</p>";
        echo "<p><strong>Status:</strong> " . ($is_v ? "<span style='color:green;'>✅ Verified</span>" : "<span style='color:orange;'>⏳ Waiting for Verification</span>") . "</p>";
        
        if ($is_v == 1) {
            echo "<a href='generate_slip.php?id={$row['id']}' 
                     style='display: inline-block; margin-top: 10px; padding: 10px 20px; background: #16a34a; color: white; text-decoration: none; border-radius: 5px; font-weight: bold;'>
                     📥 Download My Slip (PDF)
                  </a>";
        } else {
            echo "<p style='font-size: 13px; color: #666;'>Please check your email to verify this appointment first.</p>";
        }
        echo "</div>";
    } else {
        echo "<p style='color: red;'>❌ No appointment found for this phone number.</p>";
    }
}
?>