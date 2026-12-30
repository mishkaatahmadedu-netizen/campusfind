// CampusFind — Simple Vanilla JavaScript Helpers

// 1. Mobile sidebar menu toggle
function toggleSidebar() {
    var menu = document.getElementById("sidebarMenu");
    if (menu) {
        menu.classList.toggle("open");
    }
}

// 2. Delete confirmation before submitting delete forms
function confirmDelete(message) {
    return confirm(message || "Are you sure you want to delete this record?");
}

// 3. Client-side registration validation (password match & required checks)
function validateRegisterForm(form) {
    var password = form.password.value;
    var confirmPass = form.confirm_password.value;

    if (password.length < 6) {
        alert("Password must be at least 6 characters long.");
        return false;
    }

    if (password !== confirmPass) {
        alert("Password and Confirm Password do not match.");
        return false;
    }

    return true;
}

// 4. Image preview before uploading an item photo
function previewItemImage(input) {
    var preview = document.getElementById("imagePreview");
    if (!preview || !input.files || !input.files[0]) {
        return;
    }

    var file = input.files[0];
    var allowedTypes = ["image/jpeg", "image/png", "image/webp"];
    if (allowedTypes.indexOf(file.type) === -1) {
        alert("Please select a valid JPG, JPEG, PNG, or WebP image.");
        input.value = "";
        return;
    }

    if (file.size > 2 * 1024 * 1024) {
        alert("Image file size must be 2 MB or less.");
        input.value = "";
        return;
    }

    var reader = new FileReader();
    reader.onload = function (e) {
        preview.src = e.target.result;
        preview.style.display = "block";
    };
    reader.readAsDataURL(file);
}

// 5. AJAX Live Search (modeled on faculty's XMLHttpRequest pattern in FINAL/Ajax)
function liveSearchItems(reportType) {
    var keyword = document.getElementById("liveKeyword") ? document.getElementById("liveKeyword").value : "";
    var category = document.getElementById("filterCategory") ? document.getElementById("filterCategory").value : "";
    var location = document.getElementById("filterLocation") ? document.getElementById("filterLocation").value : "";
    var itemDate = document.getElementById("filterDate") ? document.getElementById("filterDate").value : "";
    var status = document.getElementById("filterStatus") ? document.getElementById("filterStatus").value : "active";
    var resultsContainer = document.getElementById("itemsGridResult");

    if (!resultsContainer) {
        return;
    }

    var xhr = new XMLHttpRequest();
    xhr.onreadystatechange = function () {
        if (xhr.readyState === 4 && xhr.status === 200) {
            resultsContainer.innerHTML = xhr.responseText;
        }
    };

    xhr.open("POST", "search.php", true);
    xhr.setRequestHeader("Content-type", "application/x-www-form-urlencoded");
    xhr.send(
        "type=" + encodeURIComponent(reportType) +
        "&keyword=" + encodeURIComponent(keyword) +
        "&category=" + encodeURIComponent(category) +
        "&location=" + encodeURIComponent(location) +
        "&item_date=" + encodeURIComponent(itemDate) +
        "&status=" + encodeURIComponent(status)
    );
}
