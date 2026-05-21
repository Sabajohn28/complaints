/* =====================================================
   LOAD SAVED THEME
===================================================== */

document.addEventListener("DOMContentLoaded", () => {

    const savedTheme =
        localStorage.getItem("theme");

    const darkModeText =
        document.getElementById("darkModeText");

    if (savedTheme === "dark") {

        document.body.classList.add("dark-mode");

        if (darkModeText) {

            darkModeText.innerText = "Light Mode";
        }
    }
});

/* =====================================================
   TOGGLE DARK MODE
===================================================== */

function toggleDarkMode() {

    document.body.classList.toggle("dark-mode");

    const isDark =
        document.body.classList.contains("dark-mode");

    const darkModeText =
        document.getElementById("darkModeText");

    if (isDark) {

        localStorage.setItem("theme", "dark");

        if (darkModeText) {

            darkModeText.innerText = "Light Mode";
        }

    } else {

        localStorage.setItem("theme", "light");

        if (darkModeText) {

            darkModeText.innerText = "Dark Mode";
        }
    }
}

/* =====================================================
   UNIVERSAL SIDEBAR TOGGLE
===================================================== */

document.addEventListener("DOMContentLoaded", function () {

    const hamburgerBtn =
        document.getElementById("hamburgerBtn");

    const overlay =
        document.getElementById("sidebarOverlay");

    /* STUDENT SIDEBAR */
    const studentSidebar =
        document.getElementById("sidebar");

    /* ADMIN SIDEBAR */
    const adminSidebar =
        document.getElementById("adminSidebar");

    /* DETECT WHICH SIDEBAR EXISTS */
    const sidebar =
        studentSidebar || adminSidebar;

    if (!hamburgerBtn || !sidebar || !overlay) {

        console.error("Sidebar elements missing");

        return;
    }

    console.log("Sidebar initialized ✔");

    /* OPEN / CLOSE */

    hamburgerBtn.addEventListener("click", function () {

        sidebar.classList.toggle("active");

        overlay.classList.toggle("active");
    });

    /* CLOSE WHEN OVERLAY CLICKED */

    overlay.addEventListener("click", function () {

        sidebar.classList.remove("active");

        overlay.classList.remove("active");
    });

});