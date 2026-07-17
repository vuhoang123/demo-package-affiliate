document.addEventListener("DOMContentLoaded", () => {
    const body = document.body;
    const sidebar = document.querySelector("[data-sidebar]");
    const sidebarOverlay = document.querySelector("[data-sidebar-overlay]");
    const sidebarToggle = document.querySelector("[data-sidebar-toggle]");
    const mobileBreakpoint = window.matchMedia("(max-width: 1023px)");
    let toastTimer;

    const showToast = (message, isError = false) => {
        const toast = document.querySelector("[data-toast]");
        if (!toast) return;

        window.clearTimeout(toastTimer);
        toast.textContent = message;
        toast.classList.toggle("is-error", isError);
        toast.hidden = false;
        toastTimer = window.setTimeout(() => {
            toast.hidden = true;
        }, 2500);
    };

    const setSidebarOpen = (open) => {
        if (!sidebar) return;

        if (mobileBreakpoint.matches) {
            sidebar.classList.remove("is-collapsed");
            sidebar.classList.toggle("is-open", open);
            sidebarOverlay?.classList.toggle("is-visible", open);
            body.classList.toggle("is-sidebar-open", open);
        } else {
            sidebar.classList.remove("is-open");
            sidebarOverlay?.classList.remove("is-visible");
            body.classList.remove("is-sidebar-open");
            sidebar.classList.toggle("is-collapsed", !open);
        }

        sidebarToggle?.setAttribute("aria-expanded", String(open));
    };

    sidebarToggle?.addEventListener("click", () => {
        const isOpen = mobileBreakpoint.matches
            ? sidebar?.classList.contains("is-open")
            : !sidebar?.classList.contains("is-collapsed");
        setSidebarOpen(!isOpen);
    });
    document.querySelector("[data-sidebar-close]")?.addEventListener("click", () => setSidebarOpen(false));
    sidebarOverlay?.addEventListener("click", () => setSidebarOpen(false));
    mobileBreakpoint.addEventListener("change", () => setSidebarOpen(!mobileBreakpoint.matches));
    sidebarToggle?.setAttribute("aria-expanded", String(!mobileBreakpoint.matches));

    const closeDropdowns = (except = null) => {
        document.querySelectorAll("[data-dropdown]").forEach((dropdown) => {
            if (dropdown === except) return;
            dropdown.querySelector("[data-dropdown-panel]")?.setAttribute("hidden", "");
            dropdown.querySelector("[data-dropdown-trigger]")?.setAttribute("aria-expanded", "false");
        });
    };

    document.querySelectorAll("[data-dropdown]").forEach((dropdown) => {
        const trigger = dropdown.querySelector("[data-dropdown-trigger]");
        const panel = dropdown.querySelector("[data-dropdown-panel]");
        trigger?.addEventListener("click", (event) => {
            event.stopPropagation();
            const willOpen = panel?.hidden ?? false;
            closeDropdowns(dropdown);
            if (panel) panel.hidden = !willOpen;
            trigger.setAttribute("aria-expanded", String(willOpen));
        });
        panel?.addEventListener("click", (event) => event.stopPropagation());
    });
    document.addEventListener("click", () => closeDropdowns());

    const openModal = (modal) => {
        if (!modal) return;
        modal.hidden = false;
        body.classList.add("is-modal-open");
        window.setTimeout(() => modal.querySelector("input")?.focus(), 0);
    };

    const closeModal = (modal) => {
        if (!modal) return;
        modal.hidden = true;
        body.classList.remove("is-modal-open");
    };

    document.querySelectorAll("[data-modal-open]").forEach((button) => {
        button.addEventListener("click", () => openModal(document.getElementById(button.dataset.modalOpen)));
    });
    document.querySelectorAll("[data-modal-close]").forEach((button) => {
        button.addEventListener("click", () => closeModal(button.closest("[data-modal]")));
    });
    document.querySelectorAll('[data-modal][data-open-on-error="true"]').forEach(openModal);

    document.querySelectorAll("[data-password-toggle]").forEach((button) => {
        button.addEventListener("click", () => {
            const input = button.closest(".af-password-input")?.querySelector("input");
            if (!input) return;
            const visible = input.type === "password";
            input.type = visible ? "text" : "password";
            button.classList.toggle("is-visible", visible);
            button.setAttribute("aria-label", visible ? "Hide password" : "Show password");
        });
    });

    document.querySelectorAll("[data-copy-target]").forEach((button) => {
        button.addEventListener("click", async () => {
            const source = document.getElementById(button.dataset.copyTarget);
            const value = source?.value ?? source?.textContent?.trim();
            if (!value) return;

            try {
                await navigator.clipboard.writeText(value);
            } catch {
                const textarea = document.createElement("textarea");
                textarea.value = value;
                textarea.style.position = "fixed";
                textarea.style.opacity = "0";
                document.body.appendChild(textarea);
                textarea.select();
                document.execCommand("copy");
                textarea.remove();
            }

            showToast("Affiliate link copied.");
        });
    });

    document.querySelectorAll("[data-download-qr]").forEach((button) => {
        button.addEventListener("click", () => {
            const container = document.getElementById(button.dataset.downloadQr);
            const svg = container?.querySelector("svg");
            if (!container || !svg) return;

            const source = new XMLSerializer().serializeToString(svg);
            const blob = new Blob([source], { type: "image/svg+xml;charset=utf-8" });
            const url = URL.createObjectURL(blob);
            const link = document.createElement("a");
            link.href = url;
            link.download = container.dataset.fileName || "affiliate-qr.svg";
            link.click();
            URL.revokeObjectURL(url);
        });
    });

    document.querySelector("[data-password-form]")?.addEventListener("submit", async (event) => {
        event.preventDefault();
        const form = event.currentTarget;
        const error = form.querySelector("[data-form-error]");
        const submit = form.querySelector('[type="submit"]');
        const data = new FormData(form);
        const password = String(data.get("password") || "");
        const confirmation = String(data.get("password_confirmation") || "");

        const setError = (message) => {
            if (!error) return;
            error.textContent = message;
            error.hidden = !message;
        };

        if (password.length < 6) {
            setError("The new password must be at least 6 characters.");
            return;
        }
        if (password !== confirmation) {
            setError("The password confirmation does not match.");
            return;
        }

        setError("");
        if (submit) submit.disabled = true;

        try {
            const response = await fetch(form.action, {
                method: "POST",
                body: data,
                headers: {
                    Accept: "application/json",
                    "X-CSRF-TOKEN": document.querySelector('meta[name="csrf-token"]')?.content || "",
                },
            });
            const payload = await response.json().catch(() => ({}));

            if (!response.ok) {
                const firstError = Object.values(payload.errors || {}).flat()[0];
                throw new Error(firstError || payload.message || "Unable to change password.");
            }

            form.reset();
            closeModal(form.closest("[data-modal]"));
            showToast(payload.message || "Password changed successfully.");
        } catch (requestError) {
            setError(requestError.message || "Unable to change password.");
        } finally {
            if (submit) submit.disabled = false;
        }
    });

    const orderFilter = document.querySelector("[data-order-filter]");
    if (orderFilter) {
        let searchTimer;
        orderFilter.querySelector("[data-order-search]")?.addEventListener("input", () => {
            window.clearTimeout(searchTimer);
            searchTimer = window.setTimeout(() => orderFilter.requestSubmit(), 450);
        });
        document.querySelectorAll("[data-auto-submit]").forEach((field) => {
            field.addEventListener("change", () => orderFilter.requestSubmit());
        });
    }

    document.addEventListener("keydown", (event) => {
        if (event.key !== "Escape") return;
        closeDropdowns();
        document.querySelectorAll("[data-modal]:not([hidden])").forEach(closeModal);
        if (mobileBreakpoint.matches) setSidebarOpen(false);
    });
});
