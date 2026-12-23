
// VRN ENGINEERING - CONTACT INTERACTIONS

document.addEventListener("DOMContentLoaded", () => {

    // INTERACTIVE STAR RATING

    const stars = document.querySelectorAll(".smart-star");

    const ratingValue = document.getElementById("ratingValue");

    const ratingText = document.getElementById("ratingText");

    let selectedRating = 0;

    const messages = [
        "Click the stars to rate",
        "Poor",
        "Fair",
        "Good",
        "Very Good",
        "Excellent"
    ];

    function updateStars(value) {

        stars.forEach((star, index) => {

            star.classList.toggle(
                "active",
                index < value
            );

        });

        if (ratingValue) {
            ratingValue.textContent = `${value} / 5`;
        }

        if (ratingText) {
            ratingText.textContent = messages[value];
        }
    }

    stars.forEach((star, index) => {

        const input = star.querySelector("input");

        input.addEventListener("change", () => {

            selectedRating = Number(input.value);

            updateStars(selectedRating);

        });

        star.addEventListener("mouseenter", () => {

            updateStars(index + 1);

        });

        star.addEventListener("mouseleave", () => {

            updateStars(selectedRating);

        });

    });


    // VOICE GUIDANCE

    const startButton =
        document.getElementById("startNavigation");

    const stopButton =
        document.getElementById("stopNavigation");

    const status =
        document.getElementById("navigationStatus");


    function speak(message) {

        if (!("speechSynthesis" in window)) {

            if (status) {
                status.textContent =
                    "Voice is not supported in this browser.";
            }

            return;
        }

        window.speechSynthesis.cancel();

        const speech =
            new SpeechSynthesisUtterance(message);

        speech.lang = "en-IN";

        speech.rate = 0.9;

        speech.pitch = 1;

        speech.volume = 1;

        window.speechSynthesis.speak(speech);

    }


    if (startButton) {

        startButton.addEventListener("click", () => {

            const message =
                "Opening Google Maps. " +
                "Your destination is VRN Engineering, " +
                "Chinnavedampatti, Coimbatore. " +
                "Follow the directions in Google Maps.";

            if (status) {
                status.textContent =
                    "Opening Google Maps for route guidance.";
            }

            speak(message);

        });

    }


    if (stopButton) {

        stopButton.addEventListener("click", () => {

            if ("speechSynthesis" in window) {
                window.speechSynthesis.cancel();
            }

            if (status) {
                status.textContent =
                    "Website voice guidance stopped.";
            }

        });

    }

});
