<?php
// Output buffering start taake PDF generation mein whitespace ka error na aaye
ob_start();
include 'db.php';

// Agar URL mein ID nahi hai toh redirect kar dein
if (!isset($_GET['id']) || empty($_GET['id'])) {
    die("<h3 style='color:red; text-align:center; margin-top:50px;'>Error: Invalid or Missing Appointment ID.</h3>");
}

$appointment_id = intval($_GET['id']);

// Sahi database layout ke mutabiq relational SQL Query
$sql = "SELECT 
            a.id AS appointment_id,
            p.name AS patient_name, 
            p.phone AS patient_phone,
            p.gender AS patient_gender,
            d.name AS doctor_name, 
            d.specialization AS doctor_specialty,
            a.appointment_date, 
            a.status, 
            a.is_verified 
        FROM appointments a 
        JOIN patients p ON a.patient_id = p.id 
        JOIN doctors d ON a.doctor_id = d.id 
        WHERE a.id = $appointment_id 
        LIMIT 1";

$res = $conn->query($sql);

if (!$res || $res->num_rows == 0) {
    // Agar record na mile toh clean custom error message
    die("<div style='font-family:sans-serif; text-align:center; margin-top:100px;'>
            <h2 style='color:#880e4f;'>City Hospital | Slip System</h2>
            <p style='color:#333; font-size:18px;'>Error: No appointment record found for ID {$appointment_id}</p>
            <a href='index.php#track' style='background:#880e4f; color:white; padding:10px 20px; text-decoration:none; border-radius:5px;'>Back to Portal</a>
         </div>");
}

$data = $res->fetch_assoc();

// Date format ko human-readable banana
$formatted_date = date('d M Y, h:i A', strtotime($data['appointment_date']));
$slip_status = ($data['is_verified'] == 1 || strtolower($data['status']) == 'confirmed') ? 'Confirmed' : 'In-Process';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Appointment Slip - #<?php echo $data['appointment_id']; ?></title>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700&family=Roboto:wght@400;700&display=swap" rel="stylesheet">
    <style>
        :root { --maroon: #880e4f; --gold: #c0a060; --gray: #f8f9fa; }
        body { font-family: 'Roboto', sans-serif; background: #e0e0e0; margin: 0; padding: 50px 0; }
        
        .slip-container { 
            background: white; 
            max-width: 650px; 
            margin: auto; 
            border-radius: 12px; 
            box-shadow: 0 10px 30px rgba(0,0,0,0.15); 
            border-top: 8px solid var(--maroon);
            overflow: hidden;
        }
        
        .slip-header { 
            background: var(--gray); 
            padding: 30px; 
            text-align: center; 
            border-bottom: 3px double var(--gold); 
        }
        .slip-header h1 { margin: 0; color: var(--maroon); font-family: 'Playfair Display', serif; letter-spacing: 2px; }
        .slip-header p { margin: 5px 0 0 0; color: #666; font-size: 14px; }
        
        .slip-body { padding: 40px; }
        .slip-title { text-align: center; color: var(--gold); font-size: 20px; font-weight: bold; text-transform: uppercase; letter-spacing: 1px; margin-bottom: 30px; }
        
        .info-table { width: 100%; border-collapse: collapse; margin-bottom: 30px; }
        .info-table td { padding: 15px 10px; border-bottom: 1px solid #eee; font-size: 16px; }
        .info-table td.label { font-weight: bold; color: #555; width: 35%; }
        .info-table td.value { color: #111; }
        
        .status-badge { 
            background: #e8f5e9; 
            color: #2e7d32; 
            padding: 6px 15px; 
            border-radius: 20px; 
            font-weight: bold; 
            font-size: 14px; 
            display: inline-block;
        }
        .status-badge.pending { background: #fff3e0; color: #ef6c00; }
        
        .slip-footer { background: var(--gray); padding: 20px; text-align: center; font-size: 13px; color: #888; border-top: 1px solid #eee; }
        
        .action-bar { max-width: 650px; margin: 20px auto; text-align: center; }
        .btn { 
            background: var(--maroon); 
            color: white; 
            padding: 12px 30px; 
            text-decoration: none; 
            border-radius: 5px; 
            font-weight: bold; 
            display: inline-block; 
            border: none; 
            cursor: pointer;
            box-shadow: 0 4px 10px rgba(136,14,79,0.2);
        }
        .btn:hover { background: #560027; }
        .btn-secondary { background: #666; margin-left: 10px; box-shadow: none; }
        .btn-secondary:hover { background: #444; }

        @media print {
            body { background: white; padding: 0; }
            .slip-container { box-shadow: none; border-radius: 0; max-width: 100%; }
            .action-bar { display: none; }
        }
    </style>
</head>
<body>

<div class="slip-container">
    <div class="slip-header">
        <h1>CITY HOSPITAL</h1>
        <p>123 Medical Plaza, Health City | Phone: +92 300 1234567</p>
    </div>
    
    <div class="slip-body">
        <div class="slip-title">Official Appointment Slip</div>
        
        <table class="info-table">
            <tr>
                <td class="label">Appointment ID</td>
                <td class="value"><strong>#<?php echo $data['appointment_id']; ?></strong></td>
            </tr>
            <tr>
                <td class="label">Patient Name</td>
                <td class="value"><?php echo htmlspecialchars($data['patient_name']); ?></td>
            </tr>
            <tr>
                <td class="label">Contact Mobile</td>
                <td class="value"><?php echo htmlspecialchars($data['patient_phone']); ?></td>
            </tr>
            <tr>
                <td class="label">Gender</td>
                <td class="value"><?php echo htmlspecialchars($data['patient_gender'] ?? 'Not Specified'); ?></td>
            </tr>
            <tr>
                <td class="label">Assigned Consultant</td>
                <td class="value">Dr. <?php echo htmlspecialchars($data['doctor_name']); ?> (<?php echo htmlspecialchars($data['doctor_specialty']); ?>)</td>
            </tr>
            <tr>
                <td class="label">Schedule Time</td>
                <td class="value" style="color: var(--maroon); font-weight: bold;"><?php echo $formatted_date; ?></td>
            </tr>
            <tr>
                <td class="label">Verification Status</td>
                <td class="value">
                    <span class="status-badge <?php echo ($slip_status == 'Confirmed') ? '' : 'pending'; ?>">
                        <?php echo ($slip_status == 'Confirmed') ? '✅ Confirmed' : '⏳ In-Process'; ?>
                    </span>
                </td>
            </tr>
        </table>
    </div>
    
    <div class="slip-footer">
        <p>Please arrive 15 minutes before your scheduled appointment time.</p>
        <p>&copy; 2026 City Hospital Management System.</p>
    </div>
</div>

<div class="action-bar">
    <button onclick="window.print()" class="btn">🖨️ Print Slip</button>
    <a href="index.php#track" class="btn btn-secondary">← Back to Portal</a>
</div>

</body>
</html>
<?php 
ob_end_flush(); 
?>