function validateForm() {
    let name = document.getElementById("name").value.trim();
    let email = document.getElementById("email").value.trim();
    let address = document.getElementById("address").value.trim();
    let loginid = document.getElementById("loginid").value.trim();
    let password = document.getElementById("password").value.trim();
    let agreed = document.getElementById("agreed").checked;

    let genderSelected = document.querySelector('input[name="gender"]:checked');

    if (name === "") {
        alert("Name is required!");
        return false;
    }

    if (!genderSelected) {
        alert("Select gender!");
        return false;
    }

    if (email === "") {
        alert("Email is required!");
        return false;
    }

    if (address === "") {
        alert("Address is required!");
        return false;
    }

    if (loginid === "") {
        alert("Login ID required!");
        return false;
    }

    if (password.length <6) {
        alert("Password must be at least 6 characters!");
        return false;
    }

    if (!agreed) {
        alert("You must agree!");
        return false;
    }
    return true; // allow submit
}
