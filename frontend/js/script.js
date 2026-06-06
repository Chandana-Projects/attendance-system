window.onload = function () {

    var role = document.getElementById("role");
    var subject = document.getElementById("subject");

    role.onchange = function () {

        if (role.value === "teacher") {
            subject.style.display = "block";
        } else {
            subject.style.display = "none";
        }

    };

};