// ------------------------------
// Welcome Message (Home Page)
// ------------------------------
window.onload = function () {

    let welcome = document.querySelector(".hero h1");

    if (welcome) {

        let userName = prompt("Enter your name:");

        if (userName && userName.trim() !== "") {

            welcome.textContent =
                "Welcome, " + userName + "!";

        }

    }

};


// ------------------------------
// Form Validation
// ------------------------------
function validateForm() {

    let fullname = document.getElementById("fullname").value.trim();
    let email = document.getElementById("email").value.trim();
    let movie = document.getElementById("movie").value;
    let showdate = document.getElementById("showdate").value;
    let tickets = document.getElementById("tickets").value;

    let error = document.getElementById("errorMessage");

    if (
        fullname === "" ||
        email === "" ||
        movie === "" ||
        showdate === "" ||
        tickets === ""
    ) {

        error.innerHTML =
            "Please complete all required fields.";

        error.style.color = "red";

        return false;

    }

    alert("Booking confirmed!");

    return true;

}


// ------------------------------
// Dynamic Feature 1
// Show / Hide Information
// ------------------------------
function toggleInfo() {

    let info = document.getElementById("extraInfo");

    if (info.style.display === "none") {

        info.style.display = "block";

    } else {

        info.style.display = "none";

    }

}


// ------------------------------
// Dynamic Feature 2
// Change Heading Colour
// ------------------------------
function changeHeadingColour() {

    let heading = document.querySelector(".page-title");

    if (heading) {

        heading.style.color = "#ffcc00";

    }

}