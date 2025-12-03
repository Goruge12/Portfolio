// Set the footer year
const yearSpan = document.getElementById("year");
if (yearSpan) {
  const today = new Date();
  yearSpan.textContent = today.getFullYear();
}

// Dark mode button
const toggleBtn = document.getElementById("themeToggle");
if (toggleBtn) {
  toggleBtn.addEventListener("click", function () {
    document.body.classList.toggle("dark");

    if (document.body.classList.contains("dark")) {
      toggleBtn.textContent = "Light Mode";
    } else {
      toggleBtn.textContent = "Dark Mode";
    }
  });
}

// Simple contact form validation
const form = document.getElementById("contactForm");
if (form) {
  form.addEventListener("submit", function (event) {
    let ok = true;

    const name = document.getElementById("name");
    const email = document.getElementById("email");
    const message = document.getElementById("message");

    const nameErr = document.querySelector(".error-name");
    const emailErr = document.querySelector(".error-email");
    const msgErr = document.querySelector(".error-message");

    // Clear errors
    nameErr.textContent = "";
    emailErr.textContent = "";
    msgErr.textContent = "";

    // Name must NOT contain numbers
    if (/\d/.test(name.value)) {
      nameErr.textContent = "Name cannot have numbers.";
      ok = false;
    }

    // Simple email check
    if (email.value.indexOf("@") === -1 || email.value.indexOf(".") === -1) {
      emailErr.textContent = "Enter a valid email.";
      ok = false;
    }

    // Message cannot be empty
    if (message.value.trim() === "") {
      msgErr.textContent = "Message cannot be empty.";
      ok = false;
    }

    if (!ok) {
      event.preventDefault();
    }
  });
}
