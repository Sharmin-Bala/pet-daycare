
function valid(email) {
    const pattern = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
    return pattern.test(email);
}

let emailExists = false;

function checkEmailExists() {
    let email = document.getElementById("email").value.trim();
    let msg = document.getElementById("emailMsg");

    emailExists = false;
    msg.innerText = "";

    if (email === "") return;

    if (!valid(email)) {
        msg.innerText = "Invalid email address";
        return;
    }

    fetch("../control/check_email.php?email=" + encodeURIComponent(email))
        .then(res => res.json())
        .then(data => {
            if (data.ok && data.exists) {
                emailExists = true;
                msg.innerText = "Email already exists!";
            } else {
                emailExists = false;
                msg.innerText = "";
            }
        });
}


function validateCustomerForm() {

    let name     = document.getElementById("name").value.trim();
    let email    = document.getElementById("email").value.trim();
    let phone    = document.getElementById("phone").value.trim();
    let gender   = document.getElementById("gender").value;
    let pet      = document.getElementById("pet").value.trim();
    let dob      = document.getElementById("dob").value;
    let pass     = document.getElementById("password").value;
    let confirm  = document.getElementById("confirm").value;

    // empty check
    if (
        name==="" || email==="" || phone==="" ||
        gender==="" || pet==="" || dob==="" ||
        pass==="" || confirm===""
    ) {
        alert("All fields are required");
        return false;
    }

    let namePattern = /^[A-Za-z\s]+$/;
    if (!namePattern.test(name)) {
        alert("Name must contain only letters");
        return false;
    }

    if (!valid(email)) {
        alert("Invalid email address");
        return false;
    }

    if (emailExists) {
        alert("This email already exists");
        return false;
    }

    let phonePattern = /^01[0-9]{9}$/;
    if (!phonePattern.test(phone)) {
        alert("Phone must be 11 digits and start with 01");
        return false;
    }


    if (pass.length < 6) {
        alert("Password must be at least 6 characters");
        return false;
    }

    if (pass !== confirm) {
        alert("Password and Confirm Password do not match");
        return false;
    }

    return true;
}

function validateProfileUpdateForm() {
    let phone = document.getElementById("upd_phone").value.trim();
    let dob   = document.getElementById("upd_dob").value;

    if (phone === "" || dob === "") {
        alert("Phone and DOB are required");
        return false;
    }

    let phonePattern = /^01[0-9]{9}$/;
    if (!phonePattern.test(phone)) {
        alert("Phone must be 11 digits and start with 01");
        return false;
    }

    return true;
}





function validateBookingForm() {
    let pet = document.getElementById("pet_name").value.trim();
    let service = document.getElementById("service_type").value.trim();
    let date = document.getElementById("booking_date").value;

    if (pet=="" || service=="" || date=="") {
        alert("All booking fields are required");
        return false;
    }

    return true;
}


function validatePasswordUpdateForm() {
    let newPass = document.getElementById("new_password").value;
    let confirmPass = document.getElementById("confirm_password").value;

    if (newPass.trim()=="" || confirmPass.trim()=="") {
        alert("All fields are required");
        return false;
    }

    if (newPass.length < 6) {
        alert("Password must be at least 6 characters");
        return false;
    }

    if (newPass !== confirmPass) {
        alert("New Password and Confirm Password do not match");
        return false;
    }

    return true;
}
