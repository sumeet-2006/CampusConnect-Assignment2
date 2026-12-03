<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>CampusConnect | Student Registration</title>
    <link rel="stylesheet" href="style.css">
    <script src="https://code.jquery.com/jquery-3.7.1.min.js" defer></script>
    <script src="script.js" defer></script>
</head>
<body>
<main class="container application">
    <aside class="sidebar">
      <div class="brand"><span class="brand-icon">C</span> CampusConnect</div>
      <div class="intro"><span class="eyebrow">STUDENT PORTAL / 01</span><h1>Start your next chapter<span>.</span></h1><p>Complete your student profile in a few simple steps.</p></div>
      <nav aria-label="Form sections" class="steps"><a href="#personal"><b>01</b><span>Personal information<small>Tell us about yourself</small></span></a><a href="#contact"><b>02</b><span>Contact details<small>How to reach you</small></span></a><a href="#academic"><b>03</b><span>Academic details<small>Your course and semester</small></span></a></nav>
      <div class="side-note">WEB TECHNOLOGY LAB<br><strong>Programming Assignment 02</strong></div>
    </aside>
    <div class="form-panel"><header><span class="eyebrow">APPLICATION / STUDENT PROFILE</span><h2>Student registration</h2><p>All fields are required. Use sample details for this demonstration.</p><div class="progress-line"><span id="progressLabel" aria-live="polite">0 of 9 fields completed</span><span>PROFILE</span></div><progress id="progress" max="9" value="0">0 of 9</progress></header>
    <form action="process.php" method="POST" id="regForm">
        <div class="section-title" id="personal">Personal information</div>
        <div class="grid">
            <div><label for="name">Student Name</label><input type="text" name="name" id="name" placeholder="Enter full name" maxlength="100" required></div>
            <div><label for="usn">USN</label><input type="text" name="usn" id="usn" placeholder="Enter USN" maxlength="20" required></div>
            <div><label for="dob">Date of Birth</label><input type="date" name="dob" id="dob" max="<?php echo date('Y-m-d'); ?>" required></div>
            <fieldset><legend>Gender</legend><div class="gender"><label><input type="radio" name="gender" value="Male" required> Male</label><label><input type="radio" name="gender" value="Female"> Female</label></div></fieldset>
        </div>
        <div class="section-title" id="contact">Contact details</div>
        <div class="grid">
            <div><label for="email">Email</label><input type="email" name="email" id="email" placeholder="student@example.com" maxlength="150" required></div>
            <div><label for="mobile">Mobile Number</label><input type="tel" name="mobile" id="mobile" placeholder="10-digit mobile number" pattern="[0-9]{10}" maxlength="10" inputmode="numeric" required></div>
            <div class="full"><label for="address">Address</label><textarea name="address" id="address" rows="3" placeholder="Enter address" maxlength="500" required></textarea></div>
        </div>
        <div class="section-title" id="academic">Academic details</div>
        <div class="grid">
            <div><label for="course">Course</label><select name="course" id="course" required><option value="">Select Course</option><option>CSE</option><option>AIML</option><option>ECE</option><option>ISE</option></select></div>
            <div><label for="semester">Semester</label><select name="semester" id="semester" required><option value="">Select Semester</option><option value="1st">1st Semester</option><option value="2nd">2nd Semester</option><option value="3rd">3rd Semester</option><option value="4th">4th Semester</option><option value="5th">5th Semester</option><option value="6th">6th Semester</option><option value="7th">7th Semester</option><option value="8th">8th Semester</option></select></div>
        </div>
        <p id="formMessage" class="error" role="alert" hidden></p>
        <div class="buttons"><button type="submit">Submit application &rarr;</button><button type="reset" class="secondary">Reset</button></div>
        <p class="note">Academic demonstration only. Use sample information; details are displayed, not saved to a database.</p>
    </form>
    <footer>Web Technology · Programming Assignment 2</footer></div>
</main>
</body>
</html>
