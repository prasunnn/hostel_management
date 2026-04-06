// Auto hide flash messages
setTimeout(function () {
    document.querySelectorAll('.auto-hide').forEach(function (msg) {
        msg.style.transition = "opacity 0.6s ease";
        msg.style.opacity = "0";
        setTimeout(() => msg.remove(), 600);
    });
}, 3000);


// ================= REGISTER AJAX =================
const regForm = document.getElementById("registerForm");

if (regForm) {
    regForm.addEventListener("submit", function(e){
        e.preventDefault();

        const name = regForm.name.value.trim();
        const email = regForm.email.value.trim();
        const phone = regForm.phone.value.trim();
        const msgBox = document.getElementById("regMsg");

        msgBox.style.display = "none";
        msgBox.innerHTML = "";
        msgBox.className = "message error";
        // EMPTY CHECK
        if (!name || !email || !phone) {
            msgBox.innerHTML = "All fields are required";
            return;
        }

        // EMAIL VALIDATION
        const emailPattern = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
        if (!emailPattern.test(email)) {
            msgBox.innerHTML = "Enter a valid email address";
            return;
        }

        // PHONE VALIDATION
        if (!/^[0-9]{10}$/.test(phone)) {
            msgBox.innerHTML = "Phone number must be 10 digits";
            return;
        }

        // SEND TO SERVER
        fetch("ajax_register.php", {
            method: "POST",
            headers: {"Content-Type": "application/x-www-form-urlencoded"},
            body: `name=${encodeURIComponent(name)}&email=${encodeURIComponent(email)}&phone=${encodeURIComponent(phone)}`
        })
        .then(res => res.text())
        .then(data => {
            if (data.trim() === "success") {
                window.location.href = "../browse_rooms.php";
            } else {
                msgBox.innerHTML = data;
            }
        })
        .catch(() => {
            msgBox.innerHTML = "Server error. Try again.";
        });
    });
}



// ================= LOGIN AJAX =================
const loginForm = document.getElementById("loginForm");

if (loginForm) {
    loginForm.addEventListener("submit", function(e){
        e.preventDefault();

        const email = loginForm.email.value.trim();
        const password = loginForm.password.value.trim();
        const msgBox = document.getElementById("loginMsg");

        // Hide box initially
        msgBox.style.display = "none";
        msgBox.innerHTML = "";

        // Front-end validation
        if (!email || !password) {
            msgBox.style.display = "block";
            msgBox.innerHTML = "All fields are required";
            return;
        }

        const emailPattern = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
        if (!emailPattern.test(email)) {
            msgBox.style.display = "block";
            msgBox.innerHTML = "Enter a valid email address";
            return;
        }

        // AJAX login
        fetch("ajax_login.php", {
            method: "POST",
            headers: {"Content-Type": "application/x-www-form-urlencoded"},
            body: `email=${encodeURIComponent(email)}&password=${encodeURIComponent(password)}`
        })
        .then(res => res.text())
        .then(data => {
            if (data.trim() === "success") {
                window.location.href = "dashboard.php";
            } else {
                msgBox.style.display = "block";
                msgBox.innerHTML = data;
            }
        })
        .catch(() => {
            msgBox.style.display = "block";
            msgBox.innerHTML = "Server error. Try again.";
        });
    });
}

// ================= ADMIN LOGIN AJAX =================
const adminForm = document.getElementById("adminLoginForm");

if (adminForm) {
    adminForm.addEventListener("submit", function(e){
        e.preventDefault();

        const username = adminForm.username.value.trim();
        const password = adminForm.password.value.trim();
        const msgBox = document.getElementById("adminMsg");

        // hide message initially
        msgBox.style.display = "none";
        msgBox.innerHTML = "";

        // front-end validation
        if (!username || !password) {
            msgBox.style.display = "block";
            msgBox.innerHTML = "All fields are required";
            return;
        }

        fetch("ajax_admin_login.php", {
            method: "POST",
            headers: {"Content-Type": "application/x-www-form-urlencoded"},
            body: `username=${encodeURIComponent(username)}&password=${encodeURIComponent(password)}`
        })
        .then(res => res.text())
        .then(data => {
            if (data.trim() === "success") {
                window.location.href = "dashboard.php";
            } else {
                msgBox.style.display = "block";
                msgBox.innerHTML = data;
            }
        })
        .catch(() => {
            msgBox.style.display = "block";
            msgBox.innerHTML = "Server error. Try again.";
        });
    });
}
