document.addEventListener("DOMContentLoaded", function() {

    const form = document.getElementById("registrationForm");

    form.addEventListener("submit", function(event) {

        const fields = [
            "full_name",
            "employee_id",
            "email",
            "department",
            "phone",
            "sport"
        ];

        for (const field of fields) {

            const input = document.getElementById(field);

            if (!input || input.value.trim() === "") {

                event.preventDefault();

                alert("Please fill in all required fields.");

                return;
            }
        }

        const email = document.getElementById("email");

        if (!email.checkValidity()) {

            event.preventDefault();

            alert("Please enter a valid email address.");

            return;
        }

    });

});