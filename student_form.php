<?php
// ------------------------------------------------------------
// student_form.php - the student form shared by Add and Edit pages
// expects $s (student values) and $button (button text)
// ------------------------------------------------------------
$courses = ["BCA", "BCom", "BBA", "BSc", "BA"];
?>
<form method="post" class="form" onsubmit="return validateStudent()">
    <div class="grid">
        <div>
            <label for="register_no">Register Number</label>
            <input type="text" id="register_no" name="register_no" maxlength="20"
                   placeholder="e.g. 20231BCA0169" value="<?php echo e($s['register_no']); ?>">
        </div>
        <div>
            <label for="student_name">Student Name</label>
            <input type="text" id="student_name" name="student_name"
                   placeholder="Full name" value="<?php echo e($s['student_name']); ?>">
        </div>
        <div>
            <label for="course">Course</label>
            <select id="course" name="course">
                <option value="">-- Select course --</option>
                <?php foreach ($courses as $c): ?>
                    <option <?php if ($s['course'] == $c) echo "selected"; ?>><?php echo $c; ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <div>
            <label for="semester">Semester</label>
            <select id="semester" name="semester">
                <option value="">-- Select semester --</option>
                <?php for ($i = 1; $i <= 6; $i++): ?>
                    <option <?php if ($s['semester'] == $i) echo "selected"; ?>><?php echo $i; ?></option>
                <?php endfor; ?>
            </select>
        </div>
        <div>
            <label for="email">Email ID</label>
            <input type="text" id="email" name="email"
                   placeholder="name@example.com" value="<?php echo e($s['email']); ?>">
        </div>
        <div>
            <label for="contact_no">Contact Number</label>
            <input type="text" id="contact_no" name="contact_no" maxlength="10"
                   placeholder="10-digit mobile number" value="<?php echo e($s['contact_no']); ?>">
        </div>
    </div>
    <button type="submit" class="btn"><?php echo $button; ?></button>
    <a href="dashboard.php" class="btn grey">Cancel</a>
</form>
