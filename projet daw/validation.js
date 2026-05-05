
function Validation_login() {
    var email = document.getElementById("email").value;
    var password = document.getElementById("password").value;

    if (email === "" || password === "") {
        alert("Please enter both email and password");
        return false;
    }
    return true;
}

function Validation_infos() {
    var firstname = document.getElementById("firstname").value;
    var lastname = document.getElementById("lastname").value;
    var age = document.getElementById("age").value;
    var wilaya = document.getElementById("wilaya").value;
    var phone = document.getElementById("phone").value;
    var email = document.getElementById("email").value;
    var address = document.getElementById("address").value;
    var password = document.getElementById("password").value;
    var confirm = document.getElementById("confirm").value;
    var gender = document.querySelector('input[name="gender"]:checked');

    if (firstname === "" || lastname === "" || email === "" || address === "" || age === "" || phone === "" || password === "" || confirm === "") {
        alert("All fields are required");
        return false;
    }

    if (age < 17 || age > 100) {
        alert("Age must be between 17 and 100");
        return false;
    }

    if (!/^\d{9,10}$/.test(phone)) {
        alert("Phone number must be 9 or 10 digits");
        return false;
    }

    if (password.length < 8) {
        alert("Password must be at least 8 characters");
        return false;
    }

    if (password !== confirm) {
        alert("Passwords do not match");
        return false;
    }

    if (!gender) {
        alert("Please select a gender");
        return false;
    }

    alert("Registration Successful!\nWilaya: " + wilaya);
    return true;
}


function Validation_order() {
    var color = document.querySelector('input[name="color"]:checked');
    var quantity = document.getElementById("quantity").value;

    if (!color) {
        alert("Please select a color");
        return false;
    }

    alert("Order successful! Quantity: " + quantity);
    return true;
}