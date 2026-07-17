document.addEventListener("click", async (event) => {
    const button = event.target.closest("[data-copy-target]");
    if (!button) return;

    const input = document.getElementById(button.dataset.copyTarget);
    if (!input) return;

    const originalLabel = button.textContent;

    try {
        await navigator.clipboard.writeText(input.value);
        button.textContent = "Copied";
    } catch {
        input.select();
        document.execCommand("copy");
        button.textContent = "Copied";
    }

    window.setTimeout(() => {
        button.textContent = originalLabel;
    }, 1500);
});
