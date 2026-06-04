// =========================
// REGISTER FORM VALIDATION
// =========================

function validateRegisterForm()
{
    const password = document.getElementById("password").value;
    const confirmPassword = document.getElementById("confirm_password").value;

    if(password.length < 6)
    {
        alert("Password must be at least 6 characters long.");
        return false;
    }

    if(password !== confirmPassword)
    {
        alert("Passwords do not match.");
        return false;
    }

    return true;
}


// =========================
// CHECKOUT FORM VALIDATION
// =========================

function validateCheckoutForm()
{
    const fullName = document.getElementById("checkout_name").value.trim();
    const email = document.getElementById("checkout_email").value.trim();
    const phone = document.getElementById("checkout_phone").value.trim();
    const address = document.getElementById("checkout_address").value.trim();
    const city = document.getElementById("checkout_city").value.trim();

    if(fullName === "")
    {
        alert("Please enter your full name.");
        return false;
    }

    if(email === "")
    {
        alert("Please enter your email address.");
        return false;
    }

    if(!email.includes("@") || !email.includes("."))
    {
        alert("Please enter a valid email address.");
        return false;
    }

    if(phone === "")
    {
        alert("Please enter your phone number.");
        return false;
    }

    if(address === "")
    {
        alert("Please enter your delivery address.");
        return false;
    }

    if(city === "")
    {
        alert("Please enter your city.");
        return false;
    }

    return true;
}

// =========================
// SHOW / HIDE PASSWORD
// =========================

function togglePassword(inputId, icon)
{
    const passwordInput = document.getElementById(inputId);

    if(passwordInput.type === "password")
    {
        passwordInput.type = "text";
        icon.classList.add("active");
    }
    else
    {
        passwordInput.type = "password";
        icon.classList.remove("active");
    }
}