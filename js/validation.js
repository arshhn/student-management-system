// ------------------------------------------------------------
// validation.js - client-side validation using JavaScript
// ------------------------------------------------------------

// read the trimmed value of an input box
function val(id) {
    return document.getElementById(id).value.trim();
}

// remove old error messages and red borders
function clearErrors() {
    document.querySelectorAll(".field-error").forEach(function (el) { el.remove(); });
    document.querySelectorAll(".invalid").forEach(function (el) { el.classList.remove("invalid"); });
}

// show an error message under the wrong box and stop the form
function fail(id, message) {
    var box = document.getElementById(id);
    box.classList.add("invalid");
    var msg = document.createElement("div");
    msg.className = "field-error";
    msg.textContent = message;
    box.insertAdjacentElement("afterend", msg);
    box.focus();
    return false;
}

var emailPattern = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;

// Login form
function validateLogin() {
    clearErrors();
    if (val("username") === "") return fail("username", "Please enter your username.");
    if (val("password") === "") return fail("password", "Please enter your password.");
    return true;
}

// Sign up form
function validateRegister() {
    clearErrors();
    if (val("full_name") === "")            return fail("full_name", "Please enter your full name.");
    if (val("username").length < 4)         return fail("username", "Username must be at least 4 characters.");
    if (!emailPattern.test(val("email")))   return fail("email", "Please enter a valid email ID.");
    if (val("password").length < 6)         return fail("password", "Password must be at least 6 characters.");
    if (val("password") !== val("confirm")) return fail("confirm", "Passwords do not match.");
    return true;
}

// Add / Edit student form
function validateStudent() {
    clearErrors();
    if (val("register_no") === "")
        return fail("register_no", "Please enter the register number.");
    if (!/^[A-Za-z0-9]+$/.test(val("register_no")))
        return fail("register_no", "Register number may contain only letters and digits.");
    if (!/^[A-Za-z .]+$/.test(val("student_name")))
        return fail("student_name", "Student name may contain only letters and spaces.");
    if (val("course") === "")
        return fail("course", "Please select a course.");
    if (val("semester") === "")
        return fail("semester", "Please select a semester.");
    if (!emailPattern.test(val("email")))
        return fail("email", "Please enter a valid email ID.");
    if (!/^[6-9][0-9]{9}$/.test(val("contact_no")))
        return fail("contact_no", "Please enter a valid 10-digit mobile number.");
    return true;
}
