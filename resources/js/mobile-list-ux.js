const LIST_PATHS = [
    "/assets-inv", "/qrcodes", "/borrowings", "/maintenances",
    "/requests", "/users", "/activity-logs",
];

function activeFilterCount(container, searchInput) {
    return [...container.querySelectorAll("select[name], input[name]")].filter((control) => {
        if (control === searchInput || ["hidden", "submit", "button", "checkbox", "radio"].includes(control.type)) return false;
        if (["per_page", "sort", "direction", "module", "view", "_token"].includes(control.name)) return false;
        return String(control.value ?? "").trim() !== "";
    }).length;
}

function filterKey(control) {
    if (control.name) return control.name;
    if (control.id === "filterUnit") return "unit_id";
    if (control.id === "filterStatus") return "status";
    if (control.id === "filterType") return "type";
    const change = control.getAttribute("onchange") || "";
    if (change.includes("unit_id")) return "unit_id";
    if (change.includes("per_page")) return "per_page";
    return "";
}

function setupListFilter(container) {
    if (container.dataset.mobileFiltersReady) return;
    const search = [...container.querySelectorAll("input[type='text'], input[type='search']")]
        .find((input) => /cari|search/i.test(`${input.placeholder} ${input.name} ${input.id}`));
    const controls = [...container.querySelectorAll("select, input[type='date'], input[type='number']")]
        .filter((control) => !control.closest("table, .modal, nav"));
    if (!controls.length && !search) return;

    const sourceForm = controls.map((control) => control.closest("form[method='GET']")).find(Boolean)
        || (search?.closest("form[method='GET']") ?? null);
    if (sourceForm && !sourceForm.id) sourceForm.id = `sinadas-filter-form-${Math.random().toString(36).slice(2, 9)}`;

    controls.forEach((control) => {
        const key = filterKey(control);
        if (key && !control.name) control.name = key;
    });
    if (search && sourceForm) search.setAttribute("form", sourceForm.id);

    const toolbar = document.createElement("section");
    toolbar.className = "sinadas-list-toolbar";
    toolbar.setAttribute("aria-label", "Pencarian dan filter daftar");

    const searchSlot = document.createElement("div");
    searchSlot.className = "sinadas-list-search-slot";
    if (search) {
        const oldWrapper = search.closest(".search-wrapper, .search-box, .search-input-group");
        searchSlot.append(search);
        if (oldWrapper && !oldWrapper.querySelector("input, select, button")) {
            oldWrapper.style.display = "none";
        }
        search.classList.add("sinadas-list-search");
        search.setAttribute("aria-label", search.getAttribute("aria-label") || search.placeholder || "Cari data");
    } else {
        searchSlot.innerHTML = '<span class="sinadas-list-search-label">Daftar data</span>';
    }

    const toggle = document.createElement("button");
    toggle.type = "button";
    toggle.className = "sinadas-filter-toggle";
    toggle.setAttribute("aria-expanded", "false");
    toggle.setAttribute("aria-haspopup", "dialog");
    toggle.innerHTML = '<span aria-hidden="true">&#9776;</span><span>Filter</span><span class="sinadas-filter-count" hidden></span>';

    const panel = document.createElement("div");
    panel.className = "sinadas-filter-panel";
    panel.setAttribute("role", "dialog");
    panel.setAttribute("aria-modal", String(window.innerWidth <= 768));
    const headingId = `sinadas-filter-title-${Math.random().toString(36).slice(2, 8)}`;
    panel.setAttribute("aria-labelledby", headingId);
    panel.hidden = true;
    panel.innerHTML = `<div class="sinadas-filter-panel-heading"><strong id="${headingId}">Filter daftar</strong><button type="button" class="sinadas-filter-close" aria-label="Tutup filter">&times;</button></div>`;

    const fields = document.createElement("div");
    fields.className = "sinadas-filter-fields";
    const actions = document.createElement("div");
    actions.className = "sinadas-filter-actions";

    const apply = document.createElement("button");
    apply.type = "button";
    apply.className = "btn btn-primary";
    apply.textContent = "Terapkan";

    const reset = document.createElement("button");
    reset.type = "button";
    reset.className = "btn btn-secondary";
    reset.textContent = "Reset";
    actions.append(reset, apply);

    if (sourceForm && controls.length) {
        fields.append(sourceForm);
        sourceForm.classList.add("sinadas-filter-form");
        sourceForm.querySelectorAll("button[type='submit'], input[type='submit']").forEach((button) => button.remove());
    } else {
        controls.forEach((control) => fields.append(control));
    }

    controls.forEach((control) => {
        control.removeAttribute("onchange");
        if (control.tagName === "SELECT") {
            control.addEventListener("change", () => {
                if (window.innerWidth >= 769) {
                    submitFilters(container, sourceForm, controls, search);
                }
            });
        }
    });

    if (!controls.length) toggle.hidden = true;
    panel.append(fields, actions);
    if (controls.length && window.innerWidth >= 769) panel.hidden = false;

    toolbar.append(searchSlot, toggle, panel);
    container.prepend(toolbar);
    container.dataset.mobileFiltersReady = "true";

    const count = panel.querySelector(".sinadas-filter-count");
    const refreshCount = () => {
        const total = activeFilterCount(panel, search);
        if (count) {
            count.textContent = String(total);
            count.hidden = total === 0;
        }
        toggle.setAttribute("aria-label", total ? `Filter, ${total} aktif` : "Filter");
    };

    const close = (restoreFocus = false) => {
        panel.hidden = true;
        toggle.setAttribute("aria-expanded", "false");
        document.body.classList.remove("sinadas-filter-open");
        if (restoreFocus) toggle.focus();
    };

    const open = () => {
        panel.hidden = false;
        toggle.setAttribute("aria-expanded", "true");
        document.body.classList.add("sinadas-filter-open");
        panel.querySelector("select, input:not([type='hidden']), .sinadas-filter-close")?.focus({ preventScroll: true });
    };

    toggle.addEventListener("click", () => (panel.hidden ? open() : close()));
    toolbar.addEventListener("click", (event) => {
        if (event.target === toolbar && !panel.hidden && window.innerWidth <= 768) close(true);
    });
    panel.querySelector(".sinadas-filter-close")?.addEventListener("click", () => close(true));
    panel.addEventListener("change", refreshCount);

    reset.addEventListener("click", () => {
        panel.querySelectorAll("select[name], input[name]").forEach((control) => {
            if (["hidden", "checkbox", "radio"].includes(control.type) || ["module", "view", "_token", "per_page"].includes(control.name)) return;
            control.value = "";
        });
        if (search) search.value = "";
        refreshCount();
        submitFilters(container, sourceForm, controls, search);
    });

    apply.addEventListener("click", () => submitFilters(container, sourceForm, controls, search));
    search?.addEventListener("input", refreshCount);
    search?.addEventListener("keydown", (event) => {
        if (event.key === "Enter" && !sourceForm) {
            event.preventDefault();
            submitFilters(container, sourceForm, controls, search);
        }
    });

    document.addEventListener("keydown", (event) => {
        if (panel.hidden || window.innerWidth > 768) return;
        if (event.key === "Escape") close(true);
    });

    refreshCount();
    window.addEventListener("resize", () => {
        const isMobile = window.innerWidth <= 768;
        panel.setAttribute("aria-modal", String(isMobile));
        if (!isMobile) {
            document.body.classList.remove("sinadas-filter-open");
            if (controls.length) panel.hidden = false;
        } else {
            panel.hidden = true;
            toggle.setAttribute("aria-expanded", "false");
        }
    });
}

function submitFilters(container, form, controls, search) {
    if (form) {
        if (search && search.form !== form) search.setAttribute("form", form.id);
        form.requestSubmit();
        return;
    }
    if (typeof window.applyFilters === "function" && container.querySelector("#filterUnit, #filterStatus, #filterType")) {
        window.applyFilters();
        return;
    }
    const params = new URLSearchParams(window.location.search);
    controls.forEach((control) => {
        const key = filterKey(control);
        if (!key || (["per_page"].includes(key) && !control.value)) return;
        if (control.value) params.set(key, control.value);
        else params.delete(key);
    });
    if (search?.name) {
        if (search.value) params.set(search.name, search.value);
        else params.delete(search.name);
    }
    window.location.assign(`${window.location.pathname}${params.size ? `?${params}` : ""}`);
}

document.addEventListener("DOMContentLoaded", () => {
    if (!LIST_PATHS.includes(window.location.pathname)) return;
    document.querySelectorAll(".data-table-container").forEach(setupListFilter);
});