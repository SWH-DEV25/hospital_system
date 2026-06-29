<?php
include 'db.php';

$msg = "";
$type = "";

// 1. Check if the token is present in the URL
if (isset($_GET['token'])) {
    $token = $conn->real_escape_string($_GET['token']);

    // 2. Sahi Query: JOIN ke zariye patients table se naam nikala hai
    $query = "SELECT a.id, p.name AS patient_name 
              FROM appointments a 
              JOIN patients p ON a.patient_id = p.id 
              WHERE a.token = '$token' LIMIT 1";
              
    $result = $conn->query($query);

    if ($result && $result->num_rows > 0) {
        $row = $result->fetch_assoc();
        $id = $row['id'];
        $patient_name = $row['patient_name'];
        
        // 3. Update both 'is_verified' and 'status' columns
        $update = "UPDATE appointments SET is_verified = 1, status = 'Confirmed' WHERE id = $id";
        
        if ($conn->query($update)) {
            $msg = "✅ Success! Appointment for <strong>$patient_name</strong> has been verified and confirmed.";
            $type = "success";
        } else {
            $msg = "❌ Database Error: " . $conn->error;
            $type = "error";
        }
    } else {
        $msg = "❌ Invalid or Expired Token. Please check your link or contact the hospital.";
        $type = "error";
    }
} else {
    $msg = "🚫 No verification token was provided.";
    $type = "error";
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Verification Status | City Hospital</title>
    <style>
        body { 
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; 
            background-color: #f4f7f6; 
            display: flex; 
            justify-content: center; 
            align-items: center; 
            height: 100vh; 
            margin: 0; 
        }
        .container { 
            background: white; 
            padding: 40px; 
            border-radius: 12px; 
            box-shadow: 0 10px 25px rgba(0,0,0,0.1); 
            text-align: center; 
            max-width: 450px; 
            width: 90%; 
        }
        h2 { margin-bottom: 20px; font-size: 22px; line-height: 1.4; }
        .success { color: #2d6a4f; }
        .error { color: #c0392b; }
        .btn { 
            display: inline-block; 
            margin-top: 25px; 
            padding: 12px 25px; 
            background-color: #880e4f; 
            color: white; 
            text-decoration: none; 
            border-radius: 6px; 
            font-weight: bold; 
            transition: background 0.3s;
        }
        .btn:hover { background-color: #560027; }
    </style>
</head>
<body>

<div class="container">
    <h2 class="<?php echo $type; ?>">
        <?php echo $msg; ?>
    </h2>
    <p>You can now check your status in the Patient Portal.</p>
    <a href="index.php#track" class="btn">Go to Patient Portal</a>
</div>

</body>
</html>