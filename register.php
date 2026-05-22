<?php
include 'db.php';

session_start();

$errors = [];

if (isset($_POST['register'])) {
    $full_name   = trim($_POST['full_name']);
    $father_name = trim($_POST['father_name']);
    $dob         = $_POST['dob'];
    $gender      = $_POST['gender'];
    $mobile      = trim($_POST['mobile']);
    $email       = trim($_POST['email']);
    $aadhaar     = trim($_POST['aadhaar']);
    $nationality = $_POST['nationality'];
    $category    = $_POST['category'];
    $address     = trim($_POST['address']);
    $state       = $_POST['state'];
    $pincode     = trim($_POST['pincode']);
    $education   = $_POST['education'];
    $percentage  = $_POST['percentage'];
    $password    = $_POST['password'];

    /* SERVER-SIDE BACKEND DATA VALIDATIONS */
    if (!preg_match("/^[a-zA-Z ]{3,26}$/", $full_name)) {
        $errors[] = "Full Name must be between 3 and 26 alphabetic characters.";
    }

    if (!preg_match("/^[a-zA-Z ]{3,26}$/", $father_name)) {
        $errors[] = "Father's Name must be between 3 and 26 alphabetic characters.";
    }

    /* AGE RECRUITMENT THRESHOLD VALIDATION */
    if (!empty($dob)) {
        $birthDate = new DateTime($dob);
        $today     = new DateTime();
        $age       = $today->diff($birthDate)->y;
        if ($age < 17 || $age > 21) {
            $errors[] = " Candidates age  must be between 17.5 and 21 years of age.";
        }
    } else {
        $errors[] = "Pleas Enter Date of Birth ";
    }

    if (!preg_match("/^[0-9]{10}$/", $mobile)) {
        $errors[] = "Enter proper mobile number.";
    }

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = "Invalid Email address.";
    }

    if (!preg_match("/^[0-9]{12}$/", $aadhaar)) {
        $errors[] = " Invalid   Adhar Number.";
    }

    if (strlen($address) < 7) {
        $errors[] = "Permanent Address field filled with  of 7 characters minimum.";
    }

    if (!preg_match("/^[0-9]{6}$/", $pincode)) {
        $errors[] = "  Invalid PIN Code .";
    }

    if ($percentage < 0 || $percentage > 100 || $percentage === '') {
        $errors[] = "Academic aggregate tracking parameters out of bounds: Value must be 0-100%.";
    }

    if (!preg_match("/^(?=.*[!@#$%^&*]).{6,}$/", $password)) {
        $errors[] = " Passwords must contain at least 6 characters and 1 special symbol.";
    }

    /* SECURE IMMUTABLE IDENTITY FILE ASSET HANDLING */
    $newphoto = "";
    if (isset($_FILES['photo']) && $_FILES['photo']['error'] == 0) {
        $photo_name = $_FILES['photo']['name'];
        $photo_tmp  = $_FILES['photo']['tmp_name'];
        $allowed    = ['jpg', 'jpeg', 'png'];
        $ext        = strtolower(pathinfo($photo_name, PATHINFO_EXTENSION));

        if (!in_array($ext, $allowed)) {
            $errors[] = "Only extensions matching JPG, JPEG, and PNG are permitted.";
        } else {
            $newphoto = time() . '_' . bin2hex(random_bytes(4)) . '.' . $ext;
        }
    } else {
        $errors[] = "Mandatory biometric attachment profile error: Passport size photograph asset is missing.";
    }

    /* PREPARED ANTI-INJECTION RESOURCE CHECKS */
    if (empty($errors)) {
        $stmt_check = $conn->prepare("SELECT id FROM users WHERE email = ? OR aadhaar = ? LIMIT 1");
        $stmt_check->bind_param("ss", $email, $aadhaar);
        $stmt_check->execute();
        $res_check = $stmt_check->get_result();

        if ($res_check->num_rows > 0) {
            $errors[] = "Identity configuration match discovered: Email or ID reference numbers are already processed within this registry database system.";
        }
        $stmt_check->close();
    }

    /* EXECUTE SECURE PREPARED TRANSACTION */
    if (empty($errors)) {
        if (move_uploaded_file($photo_tmp, "uploads/" . $newphoto)) {
            $hashpassword = password_hash($password, PASSWORD_DEFAULT);
            
            $stmt_insert = $conn->prepare("INSERT INTO users (full_name, father_name, dob, gender, mobile, email, aadhaar, nationality, category, address, state, pincode, education, photo, percentage, password) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
            
            $stmt_insert->bind_param(
                "ssssssssssssssss", 
                $full_name, $father_name, $dob, $gender, $mobile, 
                $email, $aadhaar, $nationality, $category, $address, 
                $state, $pincode, $education, $newphoto, $percentage, $hashpassword
            );

            if ($stmt_insert->execute()) {
                $stmt_insert->close();
                header("Location: login.php?registration=success");
                exit();
            } else {
                $errors[] = "Database system transactional failure encountered. Contact technical services support operations.";
            }
        } else {
            $errors[] = "Fail-safe system alert: Biometric photograph pipeline upload directory verification failure.";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Candidate Registration Panel</title>
    <style>
        :root {
            --primary-slate: #0f172a;
            --primary-military: #23301a;
            --accent-green: #16a34a;
            --accent-gold: #cd9e43;
            --text-dark: #1e293b;
            --text-muted: #64748b;
            --bg-base: #f8fafc;
            --border-color: #e2e8f0;
            --error-red: #ef4444;
        }

        * { box-sizing: border-box; transition: all 0.2s ease; }

        body {
            margin: 0;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: var(--bg-base);
            color: var(--text-dark);
            padding: 30px 20px;
        }

        .top-nav-context {
            max-width: 1200px;
            margin: 0 auto 20px auto;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .btn-link-back {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            color: var(--text-muted);
            text-decoration: none;
            font-size: 14px;
            font-weight: 600;
        }

        .btn-link-back:hover { color: var(--primary-slate); }

        .main-container {
            max-width: 1200px;
            margin: 0 auto;
            display: grid;
            grid-template-columns: 2.5fr 1fr;
            gap: 30px;
        }

        .registration-card {
            background: #ffffff;
            padding: 40px;
            border-radius: 12px;
            box-shadow: 0 4px 20px rgba(0,0,0,0.03);
            border: 1px solid var(--border-color);
            border-top: 4px solid var(--primary-military);
        }

        h2 { 
            margin: 0 0 8px 0; 
            color: var(--primary-military); 
            text-transform: uppercase; 
            font-size: 24px;
            letter-spacing: 0.5px; 
        }

        .sub-subtitle {
            color: var(--text-muted);
            font-size: 14px;
            margin: 0 0 30px 0;
        }

        .form-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 20px;
        }

        .full-row { grid-column: span 2; }

        .form-group {
            display: flex;
            flex-direction: column;
            gap: 6px;
        }

        label {
            font-size: 11px;
            font-weight: 700;
            color: var(--text-muted);
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        input, select, textarea {
            width: 100%;
            padding: 12px 16px;
            border: 1px solid var(--border-color);
            border-radius: 6px;
            font-size: 14px;
            background-color: #ffffff;
            color: var(--text-dark);
        }

        input:focus, select:focus, textarea:focus {
            outline: none;
            border-color: var(--primary-military);
            box-shadow: 0 0 0 3px rgba(35, 48, 26, 0.08);
        }

        input[readonly] {
            background-color: #f1f5f9;
            color: var(--text-muted);
            cursor: not-allowed;
        }

        .action-container {
            margin-top: 35px;
            border-top: 1px solid var(--border-color);
            padding-top: 25px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 20px;
        }

        button {
            background: var(--primary-military);
            color: white;
            padding: 14px 35px;
            border: none;
            border-radius: 6px;
            font-size: 14px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            cursor: pointer;
            box-shadow: 0 4px 12px rgba(35, 48, 26, 0.15);
        }

        button:hover { background: #182212; transform: translateY(-1px); }

        .login-routing-text {
            font-size: 14px;
            color: var(--text-muted);
        }

        .login-routing-text a {
            color: var(--accent-green);
            text-decoration: none;
            font-weight: 700;
        }

        .login-routing-text a:hover { text-decoration: underline; }

        /* Validation Tracking Monitor Sidebar */
        .dashboard {
            background: var(--primary-slate);
            color: white;
            padding: 25px;
            border-radius: 12px;
            height: fit-content;
            position: sticky;
            top: 30px;
            box-shadow: 0 4px 20px rgba(15, 23, 42, 0.1);
        }

        .dashboard h3 { 
            margin: 0 0 20px 0; 
            font-size: 16px; 
            text-transform: uppercase; 
            letter-spacing: 0.5px;
            border-bottom: 1px solid rgba(255,255,255,0.1); 
            padding-bottom: 12px; 
            color: var(--accent-gold);
        }

        .status-metric {
            font-size: 13px;
            margin: 12px 0;
            padding: 10px 14px;
            border-radius: 6px;
            background: rgba(255,255,255,0.03);
            display: flex;
            align-items: center;
            gap: 10px;
            font-weight: 500;
        }

        .status-metric.valid { border-left: 3px solid var(--accent-green); color: #e2e8f0; }
        .status-metric.invalid { border-left: 3px solid var(--error-red); color: #94a3b8; }

        .alert-error-container {
            grid-column: span 2;
            background-color: #fef2f2;
            border: 1px solid #fca5a5;
            border-radius: 6px;
            padding: 15px 20px;
            margin-bottom: 25px;
        }

        .alert-error-container ul { margin: 0; padding-left: 20px; color: var(--error-red); font-size: 14px; }

        @media (max-width: 992px) {
            .main-container { grid-template-columns: 1fr; }
            .dashboard { position: static; }
        }

        @media (max-width: 600px) {
            .form-grid { grid-template-columns: 1fr; }
            .full-row { grid-column: span 1; }
            .action-container { flex-direction: column; text-align: center; }
            button { width: 100%; }
        }
    </style>
</head>
<body>

<div class="top-nav-context">
    <a href="index.php" class="btn-link-back">
        <svg width="16" height="16" fill="currentColor" viewBox="0 0 24 24"><path d="M20 11H7.83l5.59-5.59L12 4l-8 8 8 8 1.41-1.41L7.83 13H20v-2z"/></svg>
        Return to Home Page
    </a>
</div>

<div class="main-container">
    <div class="registration-card">
        <h2>Candidate Registration Form</h2>
        <p class="sub-subtitle">Please Enter the details As per Goverment Distrubeted  Document all details will B be verified while DV and this Details will auto used for further applications and (DV) Document verification <p class="sub-subtitle">
</p>
        
        <form method="POST" enctype="multipart/form-data">
            <div class="form-grid">
                
                <!-- Display Error Diagnostics if array is loaded -->
                <?php if(!empty($errors)): ?>
                    <div class="alert-error-container">
                        <ul>
                            <?php foreach($errors as $error): ?>
                                <li><?php echo htmlspecialchars($error); ?></li>
                            <?php endforeach; ?>
                        </ul>
                    </div>
                <?php endif; ?>

                <div class="form-group">
                    <label>Full Candidate Name</label>
                    <input type="text" name="full_name" placeholder="As per Identification Card" required autocomplete="off">
                </div>
                <div class="form-group">
                    <label>Father's Full Name</label>
                    <input type="text" name="father_name" placeholder="As documented" required autocomplete="off">
                </div>
                <div class="form-group">
                    <label>Date of Birth Must be between 17.5 to 21 Then only the registeration will happen</label>
                    <input type="date" name="dob" required>
                </div>
                <div class="form-group">
                    <label>Gender </label>
                    <select name="gender" required>
                        <option value="">Select Gender </option>
                        <option value="Male">Male</option>
                        <option value="Female">Female</option>
                    </select>
                </div>
                <div class="form-group">
                    <label>Active Mobile Number</label>
                    <input type="text" name="mobile" placeholder="Mobile Number" required autocomplete="off">
                </div>
                <div class="form-group">
                    <label>Active Email</label>
                    <input type="email" name="email" placeholder="Email " required autocomplete="off">
                </div>
                <div class="form-group">
                    <label>Adhar number</label>
                    <input type="text" name="aadhaar" placeholder="Adhar number" required autocomplete="off">
                </div>
                <div class="form-group">
                    <label>Declared Nationality</label>
                    <input type="text" name="nationality" value="India" readonly>
                </div>
                <div class="form-group">
                    <label>Caste</label>
                    <select name="category" required>
                        <option value="">Select Category Caste</option>
                        <option value="General">General</option>
                        <option value="OBC">OBC (Other Backward Classes)</option>
                        <option value="SC">SC (Scheduled Caste)</option>
                        <option value="ST">ST (Scheduled Tribe)</option>
                        <option value="EWS">EWS (Economically Weaker Section)</option>
                    </select>
                </div>
                <div class="form-group">
                    <label>Domicile State </label>
                    <select name="state" required>
                        <option value="">Select Domicile Origin</option>
                        <option value="Karnataka">Karnataka</option>
                        <option value="Tamil Nadu">Tamil Nadu</option>
                        <option value="Kerala">Kerala</option>
                        <option value="Maharashtra">Maharashtra</option>
                        <option value="Delhi">Delhi</option>
                        <option value="Andhra Pradesh">Andhra Pradesh</option>
                        <option value="Telangana">Telangana</option>
                        <option value="Goa">Goa</option>
                        <option value="Punjab">Punjab</option>
                        <option value="Rajasthan">Rajasthan</option>
                    </select>
                </div>
                <div class="form-group full-row">
                    <label>Permanent Residential Address</label>
                    <textarea name="address" placeholder="complete tracking address information details" rows="3" required></textarea>
                </div>
                <div class="form-group">
                    <label>Postal PIN Code</label>
                    <input type="text" name="pincode" placeholder="6 Digit Verification Code" required autocomplete="off">
                </div>
                <div class="form-group">
                    <label>Highest Qualification Level</label>
                    <select name="education" required>
                        <option value="10th">Matriculation Examination (10th)</option>
                        <option value="12th">Senior Secondary Examination (12th)</option>
                        <option value="Diploma">Technical Diploma Track</option>
                        <option value="Graduate Degree">Undergraduate Commission Degree</option>
                    </select>
                </div>
                <div class="form-group">
                    <label>Aggregate Score (%) IN THE SELECTED EDUCATION</label>
                    <input type="number"  name="percentage" placeholder="Percentage boundary scale 0" required autocomplete="off">
                </div>
                <div class="form-group">
                    <label>SET Profile Password</label>
                    <input type="password" id="password" name="password" placeholder="Min 6 characters with 1 special symbol" required>
                </div>
                <div class="form-group full-row" style="margin-top: 10px;">
                    <label>Upload Verification Photograph </label>
                    <input type="file" name="photo" accept="image/jpeg, image/png" required style="border: 1px dashed var(--border-color); padding: 10px;">
                </div>
            </div>

            <div class="action-container">
                <div class="login-routing-text">
                    Already Registered? <a href="login.php">Candidate Login Portal</a>
                </div>
                <button type="submit" name="register">Verify and Commit Registration</button>
            </div>
        </form>
    </div>

    <!-- Live Client Side Validation Realtime Evaluation Interface Component -->
   <!--- <aside class="dashboard">
        <h3>Live Validation Engine</h3>
        <div id="v_name" class="status-metric invalid">⚠️ Full Name Mapping</div>
        <div id="v_father" class="status-metric invalid">⚠️ Father Identity Track</div>
        <div id="v_mobile" class="status-metric invalid">⚠️ Mobile Asset Protocol</div>
        <div id="v_email" class="status-metric invalid">⚠️ Communications Target</div>
        <div id="v_aadhaar" class="status-metric invalid">⚠️ Verification ID Track</div>
        <div id="v_address" class="status-metric invalid">⚠️ Description Index Length</div>
        <div id="v_pincode" class="status-metric invalid">⚠️ Postal PIN Code Index</div>
        <div id="v_percentage" class="status-metric invalid">⚠️ Academic Score Metric</div>
        <div id="v_password" class="status-metric invalid">⚠️ Password Policy Index</div>
    </aside>--->
</div>

<script>
const validations = {
    name: false, father: false, mobile: false, email: false, 
    aadhaar: false, address: false, pincode: false, 
    percentage: false, password: false
};

function processElementMetric(id, status, trueMessage, falseMessage) {
    const target = document.getElementById(id);
    if(status) {
        target.innerHTML = `<span>✓</span> ${trueMessage}`;
        target.className = "status-metric valid";
    } else {
        target.innerHTML = `<span>×</span> ${falseMessage}`;
        target.className = "status-metric invalid";
    }
}

function updateDashboard(){
    processElementMetric("v_name", validations.name, "Full Name Pattern Verified", "Name Criteria: 3-26 letters");
    processElementMetric("v_father", validations.father, "Father Name Track Verified", "Father Name Criteria: 3-26 letters");
    processElementMetric("v_mobile", validations.mobile, "Cellular Routing Format Okay", "Mobile Entry must equal 10 digits");
    processElementMetric("v_email", validations.email, "Network Email Structure Okay", "Awaiting proper structural email layout");
    processElementMetric("v_aadhaar", validations.aadhaar, "Identity String Compliant", "ID must match a 12 digit structure");
    processElementMetric("v_address", validations.address, "Descriptive Range Confirmed", "Address data bounds min 26 characters");
    processElementMetric("v_pincode", validations.pincode, "PIN Index Tokenized", "Postal code length must match 6 digits");
    processElementMetric("v_percentage", validations.percentage, "Aggregate Boundary Cleared", "Aggregate entry constraint: 0 - 100");
    processElementMetric("v_password", validations.password, "Passphrase Encryption Compliant", "Requires 6+ characters & 1 special symbol");
}

document.querySelector('[name="full_name"]').addEventListener("input", function(){
    validations.name = /^[a-zA-Z ]{3,26}$/.test(this.value);
    updateDashboard();
});

document.querySelector('[name="father_name"]').addEventListener("input", function(){
    validations.father = /^[a-zA-Z ]{3,26}$/.test(this.value);
    updateDashboard();
});

document.querySelector('[name="mobile"]').addEventListener("input", function(){
    validations.mobile = /^[0-9]{10}$/.test(this.value);
    updateDashboard();
});

document.querySelector('[name="email"]').addEventListener("input", function(){
    validations.email = /^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(this.value);
    updateDashboard();
});

document.querySelector('[name="aadhaar"]').addEventListener("input", function(){
    validations.aadhaar = /^[0-9]{12}$/.test(this.value);
    updateDashboard();
});

document.querySelector('[name="address"]').addEventListener("input", function(){
    validations.address = this.value.trim().length >= 26;
    updateDashboard();
});

document.querySelector('[name="pincode"]').addEventListener("input", function(){
    validations.pincode = /^[0-9]{6}$/.test(this.value);
    updateDashboard();
});

document.querySelector('[name="percentage"]').addEventListener("input", function(){
    let val = parseFloat(this.value);
    validations.percentage = !isNaN(val) && val >= 0 && val <= 100;
    updateDashboard();
});

document.getElementById("password").addEventListener("input", function(){
    let regex = /^(?=.*[!@#$%^&*]).{6,}$/;
    validations.password = regex.test(this.value);
    updateDashboard();
});
</script>

</body>
</html>