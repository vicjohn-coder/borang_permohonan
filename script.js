const form = document.getElementById("application-form");
const recordIdInput = document.getElementById("record_id");
const submitBtn = document.getElementById("submit-btn");
const resetBtn = document.getElementById("reset-btn");
const modeIndicator = document.getElementById("mode-indicator");
const jsErrorBox = document.getElementById("js-error");

const dashboardButtons = document.querySelectorAll("[data-panel]");
const detailsArea = document.getElementById("details-area");
const mysqlPanel = document.getElementById("mysql-panel");
const latestRecord = JSON.parse(mysqlPanel.dataset.latestRecord || "null");

const formFields = {
    name: document.getElementById("name"),
    email: document.getElementById("email"),
    message: document.getElementById("message")
};

const cookieExpiry = new Date(Date.now() + 30 * 24 * 60 * 60 * 1000).toUTCString();

function updateModeUI() {
    const isUpdating = Boolean(recordIdInput.value);
    modeIndicator.classList.toggle("d-none", !isUpdating);
    submitBtn.textContent = isUpdating ? "Kemas Kini" : "Hantar";
}

function saveFormCookies() {
    Object.entries(formFields).forEach(([key, field]) => {
        document.cookie = `form_${key}=${encodeURIComponent(field.value)}; expires=${cookieExpiry}; path=/; SameSite=Lax`;
    });
}

function readFormCookie(key) {
    const prefix = `form_${key}=`;
    const cookie = document.cookie.split("; ").find((item) => item.startsWith(prefix));
    return cookie ? decodeURIComponent(cookie.slice(prefix.length)) : null;
}

Object.values(formFields).forEach((field) => {
    field.addEventListener("input", () => {
        field.classList.remove("is-invalid-custom");
        jsErrorBox.classList.add("d-none");
        saveFormCookies();
    });
});

form.addEventListener("submit", (event) => {
    const nameVal = formFields.name.value.trim();
    const emailVal = formFields.email.value.trim();
    const messageVal = formFields.message.value.trim();
    const emailPattern = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;

    let errorMessage = "";
    if (!nameVal || !emailVal || !messageVal) {
        errorMessage = "Sila lengkapkan semua ruangan (tidak boleh kosong).";
    } else if (!emailPattern.test(emailVal)) {
        errorMessage = "Sila masukkan format emel yang sah.";
        formFields.email.classList.add("is-invalid-custom");
    }

    if (errorMessage) {
        event.preventDefault();
        jsErrorBox.textContent = errorMessage;
        jsErrorBox.classList.remove("d-none");
    }
});

resetBtn.addEventListener("click", () => {
    recordIdInput.value = "";
    Object.values(formFields).forEach((field) => {
        field.value = "";
        field.classList.remove("is-invalid-custom");
    });
    jsErrorBox.classList.add("d-none");
    updateModeUI();
});

dashboardButtons.forEach((button) => {
    button.addEventListener("click", () => {
        detailsArea.hidden = false;

        dashboardButtons.forEach((otherButton) => {
            const isActive = otherButton === button;
            document.getElementById(otherButton.dataset.panel).hidden = !isActive;
            otherButton.setAttribute("aria-expanded", String(isActive));
            otherButton.classList.toggle("btn-primary", isActive);
            otherButton.classList.toggle("btn-outline-primary", !isActive);
        });

        detailsArea.scrollIntoView({ behavior: "smooth", block: "nearest" });

        if (button.dataset.panel === "cookies-panel") {
            let restoredFields = 0;
            Object.entries(formFields).forEach(([key, field]) => {
                const value = readFormCookie(key);
                if (value !== null) {
                    field.value = value;
                    restoredFields++;
                }
            });

            document.getElementById("cookie-status").textContent = restoredFields
                ? "Maklumat borang daripada cookies telah dipulihkan."
                : "Tiada maklumat borang yang disimpan dalam cookies.";
        } else if (button.dataset.panel === "mysql-panel" && latestRecord) {
            recordIdInput.value = latestRecord.id;
            Object.entries(formFields).forEach(([key, field]) => {
                field.value = latestRecord[key];
            });
            updateModeUI();
            document.getElementById("mysql-status").textContent =
                "Rekod MySQL terkini telah dipulihkan. Klik Kemas Kini untuk menyimpan perubahan.";
        }
    });
});

updateModeUI();