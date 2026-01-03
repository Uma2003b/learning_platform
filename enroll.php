<!DOCTYPE html>
<html>
<head>
    <title>Bootcamp Enrollment</title>
    <style>
        body { font-family: Arial; background: #f4f4f4; }
        .box {
            width: 520px;
            margin: 40px auto;
            background: white;
            padding: 22px;
            border-radius: 10px;
        }
        input, select, button, textarea {
            width: 100%;
            padding: 10px;
            margin-top: 10px;
            box-sizing: border-box;
            border: 1px solid #ddd;
            border-radius: 6px;
        }
        label { display:block; margin-top:12px; font-weight:600; }
        .small { font-size: 13px; color: #555; margin-top:4px; }
        .inline-group { display:flex; gap:10px; }
        .inline-group > * { flex:1; }
        .checkbox-group label { display:block; font-weight: normal; margin-top:6px; }
        button {
            background: #16a34a;
            color: white;
            border: none;
            cursor: pointer;
            padding: 12px;
            border-radius: 6px;
            margin-top: 16px;
        }
        .note { font-size:13px; color:#666; margin-top:8px; }
    </style>
</head>
<body>

<div class="box">
    <h2>Enroll in Bootcamp</h2>

    <form action="submit_enrollment.php" method="POST" id="enrollForm">
        <input type="hidden" name="bootcamp_name" value="<?php echo isset($_GET['bootcamp']) ? htmlspecialchars($_GET['bootcamp']) : ''; ?>">

        <label>Personal Info</label>

        <input type="text" name="full_name" placeholder="Full Name" required>
        <input type="email" name="email" placeholder="Email" required>
        <div class="inline-group">
            <input type="text" name="phone" placeholder="Phone Number">
            <input type="text" name="whatsapp" placeholder="WhatsApp Number">
        </div>

        <label>Country</label>
        <select name="country" required>
            <option value="" disabled selected>Select your country</option>
            <option>United States</option>
            <option>United Kingdom</option>
            <option>India</option>
            <option>Canada</option>
            <option>Australia</option>
            <option>Other</option>
        </select>

        <label>Timezone</label>
        <select name="timezone" required>
            <option value="" disabled selected>Select timezone</option>
            <option>UTC−08:00 Pacific Time (US)</option>
            <option>UTC−05:00 Eastern Time (US)</option>
            <option>UTC+00:00 London</option>
            <option>UTC+05:30 India Standard Time</option>
            <option>UTC+08:00 Singapore / China</option>
            <option>Other</option>
        </select>

        <label>Education Level</label>
        <select name="education_level" required>
            <option value="" disabled selected>Select education level</option>
            <option>High School</option>
            <option>Diploma</option>
            <option>Undergraduate</option>
            <option>Postgraduate</option>
            <option>PhD</option>
            <option>Other</option>
        </select>

        <label>Field of Study (Optional)</label>
        <select name="field_of_study">
            <option value="" selected>-- Optional --</option>
            <option>Computer Science</option>
            <option>Engineering</option>
            <option>Science</option>
            <option>Arts</option>
            <option>Commerce</option>
            <option>Non-IT background</option>
            <option>Other</option>
        </select>

        <label>Graduation Status</label>
        <select name="graduation_status" required>
            <option value="" disabled selected>Select graduation status</option>
            <option>Currently Studying</option>
            <option>Completed</option>
            <option>Dropped Out</option>
        </select>

        <label>Current Status</label>
        <select name="current_status" required>
            <option value="" disabled selected>Select</option>
            <option>Student</option>
            <option>Working Professional</option>
            <option>Freelancer</option>
            <option>Job Seeker</option>
            <option>Entrepreneur</option>
        </select>

        <label>SKILL LEVEL (BOOTCAMP-SPECIFIC)</label>
        <div class="checkbox-group">
            <label><input type="checkbox" name="prior_knowledge[]" value="No prior experience"> No prior experience</label>
            <label><input type="checkbox" name="prior_knowledge[]" value="Basic knowledge"> Basic knowledge</label>
            <label><input type="checkbox" name="prior_knowledge[]" value="Intermediate"> Intermediate</label>
            <label><input type="checkbox" name="prior_knowledge[]" value="Advanced"> Advanced</label>
        </div>

        <label>LEARNING PREFERENCES</label>
        <select name="preferred_learning_mode" required>
            <option value="" disabled selected>Preferred learning mode</option>
            <option>Live Instructor-led</option>
            <option>Recorded Videos</option>
            <option>Hybrid</option>
        </select>

        <label>Preferred Batch Time</label>
        <select name="preferred_batch_time" required>
            <option value="" disabled selected>Select preferred batch time</option>
            <option>Morning</option>
            <option>Afternoon</option>
            <option>Evening</option>
            <option>Weekend</option>
        </select>

        <label>Weekly Time Commitment</label>
        <select name="weekly_time_commitment" required>
            <option value="" disabled selected>Select</option>
            <option>5–7 hours</option>
            <option>8–10 hours</option>
            <option>10+ hours</option>
        </select>

        <div class="note">By submitting, we'll contact you via the email you provided. We will get back to you soon.</div>

        <button type="submit">Submit Enrollment</button>
    </form>
</div>

</body>
</html>
