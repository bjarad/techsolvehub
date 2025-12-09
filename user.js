
/*function toggleForms() {
    const signupForm = document.getElementById("signup-form");
    const loginForm = document.getElementById("login-form");
    const toggleText = document.getElementById("toggle-link");

    if (signupForm.style.display === "none") {
        signupForm.style.display = "block";
        loginForm.style.display = "none";
        toggleLink.innerText = "Already have an account? Log In";
    } else {
        signupForm.style.display = "none";
        loginForm.style.display = "block";
        toggleLink.innerText = "Don't have an account? Sign Up";
    }
}*/
function toggleForms() {
    const signupForm = document.getElementById("signup-form");
    const loginForm = document.getElementById("login-form");
    const toggleText = document.getElementById("toggle-link");

    if (signupForm.style.display === "none") {
      signupForm.style.display = "block";
      loginForm.style.display = "none";
      toggleText.innerText = "Already Have an account? Log In";
    } else {
      signupForm.style.display = "none";
      loginForm.style.display = "block";
      toggleText.innerText = "Don't have an account? Sign Up";
    }
  }
document.addEventListener("DOMContentLoaded", function () {
    const otpBtn = document.getElementById("send-otp");
    const otpField = document.getElementById("otp");
    const signupForm = document.getElementById("signup-form");
    const loginForm = document.getElementById("login-form");
    const toggleText = document.getElementById("toggle-link");

    // Toggle between Sign-up and Login Forms
    

    // إرسال OTP
    otpBtn.addEventListener("click", function () {
        const email = document.getElementById("email").value;

        if (!email) {
            alert("❌ Please enter your email before requesting OTP.");
            return;
        }

        sendOTP(email, function (response) {
            alert(response);
            if (response.includes("✅")) {
                otpField.style.display = "block";
            }
        });
    });

    // التحقق من OTP ثم إرسال النموذج
    signupForm.addEventListener("submit", function (e) {
        e.preventDefault(); // منع الإرسال العادي

        const otp = otpField.value;
        if (!otp) {
            alert("❌ Please enter the OTP before signing up.");
            return;
        }

        verifyOTP(otp, function (verificationResponse) {
            alert(verificationResponse);
            if (verificationResponse.includes("✅")) {
                // إرسال النموذج بعد نجاح التحقق
                submitForm(signupForm);
            }
        });
    });

    // إرسال البيانات عبر نموذج تسجيل الدخول
    loginForm.addEventListener("submit", function (e) {
        e.preventDefault(); // منع الإرسال العادي للنموذج

        const email = document.getElementById("login-email").value;
        const password = document.getElementById("login-password").value;

        if (!email || !password) {
            alert("❌ Please enter your email and password.");
            return;
        }

        loginUser(email, password);
    });

    // دالة إرسال OTP
    function sendOTP(email, callback) {
        const xhr = new XMLHttpRequest();
        xhr.open("POST", "send_user_OTP.php", true);
        xhr.setRequestHeader("Content-Type", "application/x-www-form-urlencoded");
        xhr.onreadystatechange = function () {
            if (xhr.readyState === 4 && xhr.status === 200) {
                callback(xhr.responseText);
            }
        };
        xhr.send("email=" + encodeURIComponent(email));
    }

    // دالة التحقق من OTP
    function verifyOTP(otp, callback) {
        const xhr = new XMLHttpRequest();
        xhr.open("POST", "verify_user_OTP.php", true);
        xhr.setRequestHeader("Content-Type", "application/x-www-form-urlencoded");
        xhr.onreadystatechange = function () {
            if (xhr.readyState === 4 && xhr.status === 200) {
                callback(xhr.responseText);
            }
        };
        xhr.send("otp=" + encodeURIComponent(otp));
    }

    // دالة إرسال النموذج بعد التحقق
    function submitForm(form) {
        const formData = new FormData(form);
        const xhr = new XMLHttpRequest();
        xhr.open("POST", "user_register.php", true);
        xhr.onreadystatechange = function () {
            if (xhr.readyState === 4 && xhr.status === 200) {
                alert(xhr.responseText);
                if (xhr.responseText.includes("✅")) {
                    form.reset();
                    otpField.style.display = "none";
                }
            }
        };
        xhr.send(formData);
    }

    // دالة تسجيل الدخول للمستخدم
    function loginUser(email, password) {
        const xhr = new XMLHttpRequest();
        xhr.open("POST", "user_login.php", true);
        xhr.setRequestHeader("Content-Type", "application/x-www-form-urlencoded");

        xhr.onload = function () {
            if (xhr.status === 200) {
                const response = xhr.responseText;
                if (response.includes("✅ Successfully logged in!")) {
                    alert("✅ Successfully logged in!");
                    window.location.href = "user_profile.php";
                } else {
                    alert(response);
                }
            } else {
                alert("❌ Error connecting to the server.");
            }
        };

        const params = new URLSearchParams();
        params.append("login-email", email);
        params.append("login-password", password);
        xhr.send(params.toString());
    }

   
    
});
