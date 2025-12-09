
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
    const otpBtn = document.getElementById("expert-otp");
    const otpField = document.getElementById("otp");
    const signupForm = document.getElementById("signup-form");

    

    // إرسال OTP
    otpBtn.addEventListener("click", function () {
        const email = document.getElementById("email").value;
        if (!email) {
            alert("Please enter your email before requesting OTP.");
            return;
        }

        fetch("send_OTP.php", {
            method: "POST",
            headers: {
                "Content-Type": "application/x-www-form-urlencoded"
            },
            body: "email=" + encodeURIComponent(email)
        })
        .then(response => response.text())
        .then(result => {
            alert(result);
            if (result.includes("✅")) {
                otpField.style.display = "block";
            }
        })
        .catch(error => {
            alert("❌ Error sending OTP: " + error);
        });
    });

    // التحقق من OTP ثم إرسال النموذج
    signupForm.addEventListener("submit", function (e) {
        e.preventDefault(); // منع الإرسال العادي

        const otp = otpField.value;
        if (!otp) {
            alert("Please enter the OTP before signing up.");
            return;
        }

        fetch("verify_OTP.php", {
            method: "POST",
            headers: {
                "Content-Type": "application/x-www-form-urlencoded"
            },
            body: "otp=" + encodeURIComponent(otp)
        })
        .then(response => response.text())
        .then(result => {
            alert(result);
            if (result.includes("✅")) {
                // إرسال النموذج بعد نجاح التحقق
                fetch("expert_register.php", {
                    method: "POST",
                    body: new FormData(signupForm)
                })
                .then(response => response.text())
                .then(result => {
                    alert(result);
                    if (result.includes("✅")) {
                        // إعادة التوجيه أو إعادة تعيين النموذج بعد النجاح
                        signupForm.reset();
                        otpField.style.display = "none";
                    }
                })
                .catch(error => {
                    alert("❌ Error during registration: " + error);
                });
            }
        })
        .catch(error => {
            alert("❌ OTP verification failed: " + error);
        });
    });
});

// Toggle between sign-up and login forms (you can duplicate this if needed for expert)
function toggleForms() {
    const signupForm = document.getElementById("signup-form");
    const loginForm = document.getElementById("login-form");
    const toggleLink = document.getElementById("toggle-link");

    if (signupForm.style.display === "none") {
        signupForm.style.display = "block";
        loginForm.style.display = "none";
        toggleLink.textContent = "Already have an account? Log In";
    } else {
        signupForm.style.display = "none";
        loginForm.style.display = "block";
        toggleLink.textContent = "Don't have an account? Sign Up";
    }
}

// Show or hide "other specialization" field
function checkSpecialization() {
    const specialization = document.getElementById("specialization").value;
    const otherField = document.getElementById("other_specialization");
    if (specialization.toLowerCase() === "other") {
        otherField.style.display = "block";
    } else {
        otherField.style.display = "none";
    }
}

// Send OTP
document.getElementById("send-otp").addEventListener("click", function () {
    const email = document.getElementById("email").value;

    if (!email) {
        alert("❌ Please enter your email.");
        return;
    }

    const xhr = new XMLHttpRequest();
    xhr.open("POST", "send_OTP.php", true);
    xhr.setRequestHeader("Content-Type", "application/x-www-form-urlencoded");
    xhr.onreadystatechange = function () {
        if (xhr.readyState === 4 && xhr.status === 200) {
            alert(xhr.responseText);
            document.getElementById("otp").style.display = "block";
        }
    };
    xhr.send("email=" + encodeURIComponent(email));
});

// Verify OTP and register expert
document.querySelector("#signup-form").addEventListener("submit", function (e) {
    e.preventDefault(); // Prevent normal form submission

    const otp = document.getElementById("otp").value;
    const email = document.getElementById("email").value;

    if (!otp) {
        alert("❌ Please enter the OTP before submitting the form.");
        return;
    }

    // Verify OTP first
    const verifyXhr = new XMLHttpRequest();
    verifyXhr.open("POST", "verify_OTP.php", true);
    verifyXhr.setRequestHeader("Content-Type", "application/x-www-form-urlencoded");
    verifyXhr.onreadystatechange = function () {
        if (verifyXhr.readyState === 4 && verifyXhr.status === 200) {
            alert(verifyXhr.responseText);
            if (verifyXhr.responseText.includes("successfully")) {

                // If OTP verified, send all form data to expert_register.php
                const formData = new FormData(document.getElementById("signup-form"));
                const registerXhr = new XMLHttpRequest();
                registerXhr.open("POST", "expert_register.php", true);
                registerXhr.onreadystatechange = function () {
                    if (registerXhr.readyState === 4 && registerXhr.status === 200) {
                        alert(registerXhr.responseText);
                        // You can redirect or clear form here
                    }
                };
                registerXhr.send(new URLSearchParams(formData).toString());
            }
        }
    };
    verifyXhr.send("otp=" + encodeURIComponent(otp));
});
// حدث عندما يتم إرسال نموذج تسجيل الدخول عبر AJAX
document.getElementById('login-form').addEventListener('submit', function (e) {
    e.preventDefault(); // منع الإرسال الافتراضي للنموذج

    var email = document.getElementById('login-email').value;
    var password = document.getElementById('login-password').value;

    if (email === "" || password === "") {
        alert("❌ Please enter your email and password.");
        return;
    }

    var xhr = new XMLHttpRequest();
    xhr.open("POST", "expert_login.php", true);
    xhr.setRequestHeader("Content-Type", "application/x-www-form-urlencoded");

    xhr.onload = function () {
        if (xhr.status === 200) {
            var response = xhr.responseText;

            if (response.includes("✅ تم تسجيل الدخول بنجاح!")) {
                alert("✅ تم تسجيل الدخول بنجاح!");
                window.location.href = "expert_profile.php";
            } else {
                alert(response);
            }
        } else {
            alert("❌ حدث خطأ في الاتصال بالخادم.");
        }
    };

    // إرسال البيانات باستخدام URLSearchParams
    var params = new URLSearchParams();
    params.append("login-email", email);
    params.append("login-password", password);
    xhr.send(params.toString());
});
//-----------------------------------------expert profile inteaction------------------------------------------------------
// فتح الـ sidebar
function openSidebar() {
    document.getElementById("sidebar").style.left = "0";
}

// إغلاق الـ sidebar
function closeSidebar() {
    document.getElementById("sidebar").style.left = "-300px";
}

// تفعيل/إلغاء التعديل على المعلومات
function toggleEdit() {
    const fields = document.querySelectorAll("#expert-info-form input, #expert-info-form textarea");
    const saveBtn = document.getElementById("save-btn");
    const editBtn = document.getElementById("edit-btn");

    fields.forEach(field => {
        field.disabled = !field.disabled;
    });

    // تبديل الأزرار
    if (saveBtn.style.display === "none") {
        saveBtn.style.display = "inline-block";
        editBtn.style.display = "none";
    } else {
        saveBtn.style.display = "none";
        editBtn.style.display = "inline-block";
    }
}

// التعامل مع حفظ البيانات (مثال: إرسال البيانات عبر AJAX أو PHP)
document.getElementById("expert-info-form").addEventListener("submit", function (e) {
    e.preventDefault(); // منع الإرسال العادي

    const formData = new FormData(this);
    // هنا يمكنك إرسال البيانات باستخدام AJAX إلى ملف PHP لحفظ التعديلات

    alert("تم حفظ البيانات بنجاح!");
    closeSidebar(); // إغلاق الـ sidebar بعد الحفظ
});
