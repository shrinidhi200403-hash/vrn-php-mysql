
document.addEventListener("DOMContentLoaded", function () {

    "use strict";

    /* =========================================
       VRN ENGINEERING
       INTERACTIVE ROYAL BLUE WEBSITE
    ========================================= */


    /* ================= MOBILE NAVIGATION ================= */

    const menuToggle = document.querySelector(".menu-toggle");

    const navigation = document.querySelector(".navigation");

    function closeMenu() {

        if (!menuToggle || !navigation) return;

        navigation.classList.remove("open");

        menuToggle.setAttribute("aria-expanded", "false");

        menuToggle.textContent = "☰";

    }

    if (menuToggle && navigation) {

        menuToggle.addEventListener("click", function () {

            const isOpen = navigation.classList.toggle("open");

            menuToggle.setAttribute(
                "aria-expanded",
                String(isOpen)
            );

            menuToggle.textContent = isOpen ? "✕" : "☰";

        });

        navigation.querySelectorAll("a").forEach(function (link) {

            link.addEventListener("click", closeMenu);

        });

        document.addEventListener("click", function (event) {

            if (
                !navigation.contains(event.target) &&
                !menuToggle.contains(event.target)
            ) {

                closeMenu();

            }

        });

        document.addEventListener("keydown", function (event) {

            if (event.key === "Escape") {

                closeMenu();

            }

        });

        window.addEventListener("resize", function () {

            if (window.innerWidth > 900) {

                closeMenu();

            }

        });

    }


    /* ================= HERO ELEMENTS ================= */

    const heroSection = document.querySelector(".royal-blue-hero");

    const heroVisual = document.getElementById("heroVisual");

    const heroFrame = document.getElementById("heroFrame");

    const reducedMotion = window.matchMedia(
        "(prefers-reduced-motion: reduce)"
    );

    const finePointer = window.matchMedia(
        "(hover: hover) and (pointer: fine)"
    );

    function allowMotion() {

        return !reducedMotion.matches && finePointer.matches;

    }


    /* ================= INTERACTIVE BLUE BACKGROUND ================= */

    if (heroSection) {

        const glowOne = heroSection.querySelector(".glow-one");

        const glowTwo = heroSection.querySelector(".glow-two");

        const diagonalOne = heroSection.querySelector(".diagonal-one");

        const diagonalTwo = heroSection.querySelector(".diagonal-two");

        let backgroundFrame = null;

        heroSection.addEventListener("pointermove", function (event) {

            if (!allowMotion()) return;

            const rect = heroSection.getBoundingClientRect();

            const x = event.clientX - rect.left;

            const y = event.clientY - rect.top;

            const xPercent = (x / rect.width) * 100;

            const yPercent = (y / rect.height) * 100;

            const moveX = (x / rect.width - 0.5) * 60;

            const moveY = (y / rect.height - 0.5) * 45;

            if (backgroundFrame !== null) {

                cancelAnimationFrame(backgroundFrame);

            }

            backgroundFrame = requestAnimationFrame(function () {

                /* MOUSE FOLLOW LIGHT */

                heroSection.style.setProperty(
                    "--mouse-x",
                    xPercent + "%"
                );

                heroSection.style.setProperty(
                    "--mouse-y",
                    yPercent + "%"
                );


                /* BLUE LIGHT MOVEMENT */

                if (glowOne) {

                    glowOne.style.animation = "none";

                    glowOne.style.transform =
                        `translate(${moveX}px, ${moveY}px)`;

                }

                if (glowTwo) {

                    glowTwo.style.transform =
                        `translate(${-moveX}px, ${-moveY}px)`;

                }


                /* DIAGONAL BACKGROUND MOVEMENT */

                if (diagonalOne) {

                    diagonalOne.style.transform =
                        `translateX(${moveX * 0.3}px) skewX(-30deg)`;

                }

                if (diagonalTwo) {

                    diagonalTwo.style.transform =
                        `translateX(${-moveX * 0.2}px) skewX(-30deg)`;

                }

                backgroundFrame = null;

            });

        });


        /* RESET BACKGROUND */

        function resetBackground() {

            if (backgroundFrame !== null) {

                cancelAnimationFrame(backgroundFrame);

                backgroundFrame = null;

            }

            heroSection.style.setProperty("--mouse-x", "75%");

            heroSection.style.setProperty("--mouse-y", "40%");

            if (glowOne) {

                glowOne.style.animation = "";

                glowOne.style.transform = "";

            }

            if (glowTwo) {

                glowTwo.style.transform = "";

            }

            if (diagonalOne) {

                diagonalOne.style.transform = "";

            }

            if (diagonalTwo) {

                diagonalTwo.style.transform = "";

            }

        }

        heroSection.addEventListener(
            "pointerleave",
            resetBackground
        );

        reducedMotion.addEventListener(
            "change",
            resetBackground
        );

    }


    /* ================= SINGLE IMAGE 3D EFFECT ================= */

    if (heroVisual && heroFrame) {

        let imageFrame = null;

        heroVisual.addEventListener("pointermove", function (event) {

            if (!allowMotion()) return;

            const rect = heroVisual.getBoundingClientRect();

            const mouseX = event.clientX - rect.left;

            const mouseY = event.clientY - rect.top;

            const centerX = rect.width / 2;

            const centerY = rect.height / 2;

            const rotateY =
                ((mouseX - centerX) / centerX) * 5;

            const rotateX =
                ((centerY - mouseY) / centerY) * 4;

            if (imageFrame !== null) {

                cancelAnimationFrame(imageFrame);

            }

            imageFrame = requestAnimationFrame(function () {

                heroFrame.style.setProperty(
                    "--rotate-x",
                    rotateX + "deg"
                );

                heroFrame.style.setProperty(
                    "--rotate-y",
                    rotateY + "deg"
                );

                imageFrame = null;

            });

        });


        /* RESET IMAGE POSITION */

        function resetImage() {

            if (imageFrame !== null) {

                cancelAnimationFrame(imageFrame);

                imageFrame = null;

            }

            heroFrame.style.setProperty(
                "--rotate-x",
                "0deg"
            );

            heroFrame.style.setProperty(
                "--rotate-y",
                "0deg"
            );

        }

        heroVisual.addEventListener(
            "pointerleave",
            resetImage
        );

        reducedMotion.addEventListener(
            "change",
            resetImage
        );

        window.addEventListener(
            "blur",
            resetImage
        );

    }


    /* ================= BUTTON INTERACTION ================= */

    const exploreButton = document.querySelector(
        ".interactive-hero .explore-button"
    );

    if (exploreButton) {

        exploreButton.addEventListener("pointerdown", function () {

            if (!allowMotion()) return;

            exploreButton.style.transform = "scale(0.97)";

        });

        function resetButton() {

            exploreButton.style.transform = "";

        }

        exploreButton.addEventListener(
            "pointerup",
            resetButton
        );

        exploreButton.addEventListener(
            "pointerleave",
            resetButton
        );

        exploreButton.addEventListener(
            "pointercancel",
            resetButton
        );

    }


    /* ================= WEBSITE INITIALIZATION ================= */

    console.log(
        "VRN Engineering - Interactive Blue Theme Loaded Successfully"
    );

});
