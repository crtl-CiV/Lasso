// ========================================
// NAME PREVIEW
// ========================================

const nameInput = document.getElementById("name");
const namePreview = document.getElementById("namePreview");

nameInput.addEventListener("input", function () {

    namePreview.textContent =
        this.value || "Your Name";

});


// ========================================
// ADDRESS PREVIEW
// ========================================

const addressInput =
    document.getElementById("address");

const addressPreview =
    document.getElementById("addressPreview");

addressInput.addEventListener("input", function () {

    addressPreview.textContent =
        this.value || "Your Address";

});


// ========================================
// STUDENT NUMBER PREVIEW
// ========================================

const studentNumberInput =
    document.getElementById("student_number");

const studentNumberPreview =
    document.getElementById("studentNumberPreview");

studentNumberInput.addEventListener("input", function () {

    studentNumberPreview.textContent =
        this.value || "Student Number";

});


// ========================================
// PROFILE PICTURE PREVIEW
// ========================================

const profileInput =
    document.getElementById("profile_picture");

profileInput.addEventListener("change", function () {

    const file = this.files[0];

    if (!file) {
        return;
    }

    // Make sure the selected file is an image
    if (!file.type.startsWith("image/")) {

        alert("Please select an image file.");

        this.value = "";

        return;
    }

    const imageURL =
        URL.createObjectURL(file);

    const oldPreview =
        document.getElementById("profilePreview");


    // If preview is already an <img>
    if (oldPreview.tagName === "IMG") {

        oldPreview.src = imageURL;

    }

    // If preview is the default profile <div>
    else {

        const newImage =
            document.createElement("img");

        newImage.src = imageURL;

        newImage.className =
            "profile-picture";

        newImage.id =
            "profilePreview";

        newImage.alt =
            "Profile Picture";

        oldPreview.replaceWith(newImage);
    }

});


// ========================================
// COVER PHOTO PREVIEW
// ========================================

const coverInput =
    document.getElementById("cover_photo");

const coverPreview =
    document.getElementById("coverPreview");

coverInput.addEventListener("change", function () {

    const file = this.files[0];

    if (!file) {
        return;
    }

    // Make sure the selected file is an image
    if (!file.type.startsWith("image/")) {

        alert("Please select an image file.");

        this.value = "";

        return;
    }

    const imageURL =
        URL.createObjectURL(file);

    coverPreview.style.backgroundImage =
        `url("${imageURL}")`;

});
