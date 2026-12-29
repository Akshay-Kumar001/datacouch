const faqButtons = document.querySelectorAll(".faq button");

function setFAQ(button, open) {
    const panel = document.getElementById(
        button.getAttribute("aria-controls")
    );

    button.setAttribute("aria-expanded", String(open));
    panel.setAttribute("aria-hidden", String(!open));
    panel.classList.toggle("is-collapsed", !open);
}

faqButtons.forEach((button) => {

    setFAQ(button, false);

    button.addEventListener("click", () => {

        const isOpen = button.getAttribute("aria-expanded") === "true";

        // Close all FAQs
        faqButtons.forEach(btn => setFAQ(btn, false));

        // Open the selected FAQ if it was closed
        if (!isOpen) {
            setFAQ(button, true);
        }

    });

});