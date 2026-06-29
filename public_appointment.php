<?php
include 'db.php';
$message = "";

if (isset($_POST['book_now'])) {

    $p_name   = $conn->real_escape_string($_POST['p_name']);
    $p_age    = $conn->real_escape_string($_POST['p_age']);
    $p_gender = $conn->real_escape_string($_POST['p_gender']);
    $p_phone  = $conn->real_escape_string($_POST['p_phone']);
    $p_email  = $conn->real_escape_string($_POST['p_email']);
    $d_id     = intval($_POST['doctor_id']);
    $date     = str_replace("T", " ", $_POST['app_date']) . ":00";
    $reason   = $conn->real_escape_string($_POST['reason']);

    $token = bin2hex(random_bytes(16));

    // ================= PATIENT INSERT =================
    $sql_p = "INSERT INTO patients 
    (name, age, gender, phone, medical_condition)
    VALUES 
    ('$p_name', '$p_age', '$p_gender', '$p_phone', '$reason')";

    if (!$conn->query($sql_p)) {
        die("PATIENT ERROR: " . $conn->error);
    }

    $patient_id = $conn->insert_id;

    // ================= DOCTOR GET =================
    $doc_res = $conn->query("SELECT name FROM doctors WHERE id=$d_id");
    $doc_row = $doc_res->fetch_assoc();
    $doc_name = $doc_row['name'];

    // ================= APPOINTMENT INSERT =================
    $sql_a = "INSERT INTO appointments 
    (patient_id, doctor_id, appointment_date, status, token, is_verified)
    VALUES 
    ('$patient_id', '$d_id', '$date', 'pending', '$token', 0)";

    if (!$conn->query($sql_a)) {
        die("APPOINTMENT ERROR: " . $conn->error);
    }

    $verify_link = "http://localhost/hospital_system/verify.php?token=$token";

    $message = "
    <div class='success-alert'>
        <h3>✅ Appointment Booked Successfully</h3>
        <p>Doctor: <b>Dr. $doc_name</b></p>
        <a href='$verify_link' class='verify-btn'>Verify Appointment</a>
    </div>";
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Book Appointment</title>
    <style>
        :root {
            --maroon: #800020;
            --light-bg: #f8f9fa;
            --border-color: #cccccc;
            --text-color: #333333;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: var(--light-bg);
            margin: 0;
            padding: 40px 20px;
            display: flex;
            justify-content: center;
            align-items: center;
            flex-direction: column;
        }

        .form-container {
            background: #ffffff;
            padding: 30px;
            border-radius: 8px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
            width: 100%;
            max-width: 500px;
            box-sizing: border-box;
        }

        h2 {
            color: var(--maroon);
            margin-top: 0;
            margin-bottom: 25px;
            font-size: 24px;
            text-align: center;
            border-bottom: 2px solid var(--maroon);
            padding-bottom: 10px;
        }

        .form-group {
            margin-bottom: 18px;
        }

        .form-group label {
            display: block;
            margin-bottom: 6px;
            font-weight: 6px;
            color: #555;
            font-size: 14px;
        }

        input[type="text"],
        input[type="number"],
        input[type="email"],
        input[type="datetime-local"],
        select,
        textarea {
            width: 100%;
            padding: 10px 12px;
            border: 1px solid var(--border-color);
            border-radius: 4px;
            font-size: 15px;
            color: var(--text-color);
            box-sizing: border-box;
            transition: border-color 0.2s;
        }

        input:focus, select:focus, textarea:focus {
            border-color: var(--maroon);
            outline: none;
            box-shadow: 0 0 4px rgba(128, 0, 32, 0.2);
        }

        textarea {
            height: 100px;
            resize: vertical;
        }

        button[type="submit"] {
            width: 100%;
            padding: 12px;
            background-color: var(--maroon);
            color: white;
            border: none;
            border-radius: 4px;
            font-size: 16px;
            font-weight: bold;
            cursor: pointer;
            transition: background-color 0.2s;
            margin-top: 10px;
        }

        button[type="submit"]:hover {
            background-color: #600018;
        }

        /* Success Message Styling */
        .success-alert {
            background: #d4edda;
            color: #155724;
            padding: 20px;
            border-radius: 8px;
            border-left: 5px solid #28a745;
            margin-bottom: 20px;
            width: 100%;
            max-width: 500px;
            box-sizing: border-box;
        }

        .success-alert h3 {
            margin-top: 0;
            margin-bottom: 10px;
        }

        .verify-btn {
            display: inline-block;
            margin-top: 10px;
            padding: 8px 16px;
            background-color: #28a745;
            color: white;
            text-decoration: none;
            border-radius: 4px;
            font-weight: bold;
            font-size: 14px;
        }

        .verify-btn:hover {
            background-color: #218838;
        }
    </style>
</head>
<body>

    <?php echo $message; ?>

    <div class="form-container">
        <h2>Book Appointment</h2>

        <form method="POST">
            <div class="form-group">
                <input type="text" name="p_name" placeholder="Full Name" required>
            </div>

            <div class="form-group">
                <input type="number" name="p_age" placeholder="Age" required>
            </div>

            <div class="form-group">
                <select name="p_gender" required>
                    <option value="" disabled selected>Select Gender</option>
                    <option value="Male">Male</option>
                    <option value="Female">Female</option>
                </select>
            </div>

            <div class="form-group">
                <input type="text" name="p_phone" placeholder="Phone Number" required>
            </div>

            <div class="form-group">
                <input type="email" name="p_email" placeholder="Email Address" required>
            </div>

            <div class="form-group">
                <label for="doctor_id">Select Doctor</label>
                <select name="doctor_id" id="doctor_id" required>
                    <?php
                    $docs = $conn->query("SELECT id, name FROM doctors");
                    while($d = $docs->fetch_assoc()){
                        echo "<option value='{$d['id']}'>Dr. {$d['name']}</option>";
                    }
                    ?>
                </select>
            </div>

            <div class="form-group">
                <label for="app_date">Appointment Date & Time</label>
                <input type="datetime-local" name="app_date" id="app_date" required>
            </div>

            <div class="form-group">
                <textarea name="reason" placeholder="Reason for Appointment / Medical Condition" required></textarea>
            </div>

            <button type="submit" name="book_now">Confirm Appointment</button>
        </form>
    </div>

</body>
</html>