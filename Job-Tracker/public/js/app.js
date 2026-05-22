const successToast = document.getElementById("successToast");

if (successToast) {

    setTimeout(() => {

        successToast.style.opacity = "0";
        successToast.style.transform = "translateX(20px)";

        setTimeout(() => {
            successToast.remove();
        }, 300);

    }, 2500);

}

document.addEventListener("DOMContentLoaded", function () {

    const deleteButtons = document.querySelectorAll(".delete-btn");
    const confirmBtn = document.getElementById("confirmDeleteBtn");
    const modalElement = document.getElementById("deleteModal");

    if (!modalElement) return;

    const modal = new bootstrap.Modal(modalElement);

    let selectedId = null;

    deleteButtons.forEach(btn => {
        btn.addEventListener("click", function () {
            selectedId = this.getAttribute("data-id");
            modal.show();
        });
    });

    confirmBtn.addEventListener("click", function () {
        if (selectedId) {
            window.location.href = `index.php?action=delete&id=${selectedId}`;
        }
    });



});


// Enable Bootstrap popovers
document.addEventListener("DOMContentLoaded", function () {
    const popoverTriggerList = document.querySelectorAll('[data-bs-toggle="popover"]');
    popoverTriggerList.forEach(el => {
        new bootstrap.Popover(el);
    });
});

document.addEventListener("DOMContentLoaded", function () {

    const select = document.getElementById("statusSelect");

    if (select) {
        function updateColor() {
            select.classList.remove("border-primary", "border-warning", "border-danger", "border-success");

            switch (select.value) {
                case "Applied":
                    select.classList.add("border-primary");
                    break;
                case "Interview":
                    select.classList.add("border-warning");
                    break;
                case "Rejected":
                    select.classList.add("border-danger");
                    break;
                case "Offer":
                    select.classList.add("border-success");
                    break;
            }
        }

        updateColor();
        select.addEventListener("change", updateColor);
    }
});
document.addEventListener("DOMContentLoaded", function () {

    const toggle = document.getElementById("themeToggle");
    const icon = document.getElementById("themeIcon");

    // Load saved theme
    if (localStorage.getItem("theme") === "dark") {
        document.body.classList.add("dark-mode");

        icon.classList.remove("fa-moon");
        icon.classList.add("fa-sun");
    }

    toggle.addEventListener("click", () => {

        document.body.classList.toggle("dark-mode");

        if (document.body.classList.contains("dark-mode")) {

            localStorage.setItem("theme", "dark");

            icon.classList.remove("fa-moon");
            icon.classList.add("fa-sun");

        } else {

            localStorage.setItem("theme", "light");

            icon.classList.remove("fa-sun");
            icon.classList.add("fa-moon");
        }

    });

});
