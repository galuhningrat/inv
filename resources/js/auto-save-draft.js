const STORAGE_PREFIX = "sinadas:draft:v1:";
const PENDING_PREFIX = "sinadas:draft:pending-submit:v1:";
const DEFAULT_TTL_DAYS = 14;
const DEFAULT_DEBOUNCE_MS = 400;
const MAX_PENDING_AGE_MS = 5 * 60 * 1000;

const FORBIDDEN_NAME = /(^|[\[_.-])(password|passwd|product[_-]?key|api[_-]?key|secret|credential|token)([\]_.-]|$)/i;

function safeStorage(storage) {
    try {
        const probe = "__sinadas_draft_probe__";
        storage.setItem(probe, "1");
        storage.removeItem(probe);
        return storage;
    } catch (_) {
        return null;
    }
}

function browserStorage(name) {
    try { return safeStorage(window[name]); } catch (_) { return null; }
}

function encode(value) {
    return encodeURIComponent(String(value ?? "")).replace(/%/g, "_");
}

function parsePath(value) {
    try {
        return new URL(value, window.location.origin).pathname.replace(/\/$/, "") || "/";
    } catch (_) {
        return String(value || "").replace(/\/$/, "") || "/";
    }
}

function isForbidden(element, name) {
    const normalized = String(name || "").toLowerCase();
    if (!normalized || FORBIDDEN_NAME.test(normalized)) return true;
    const type = String(element.type || "").toLowerCase();
    if (["password", "file", "submit", "button", "reset", "image"].includes(type)) return true;
    if (type === "hidden" && !element.hasAttribute("data-autosave-include-hidden")) return true;
    if (element.matches("[data-autosave-exclude], [autocomplete='current-password'], [autocomplete='new-password']")) return true;
    return false;
}

function identityFor(element, index, config) {
    if (typeof config.getFieldIdentity === "function") {
        const custom = config.getFieldIdentity(element, index);
        if (custom) return String(custom);
    }
    return element.dataset.autosaveKey || element.id || `${element.name}::${index}`;
}

function controlsFor(form) {
    return Array.from(form.elements).filter((element) => element && (element.name || element.dataset?.autosaveKey));
}

function serializeForm(form, config) {
    const seen = new Map();
    const fields = [];
    let hasFileInputs = false;

    controlsFor(form).forEach((element) => {
        const name = element.name || element.dataset.autosaveKey;
        const type = String(element.type || "").toLowerCase();
        if (type === "file") {
            hasFileInputs = true;
            return;
        }
        if (isForbidden(element, name)) return;

        const index = seen.get(name) || 0;
        seen.set(name, index + 1);

        let value;
        if (type === "checkbox" || type === "radio") {
            if (!element.checked) return;
            value = element.value;
        } else if (element.tagName === "SELECT" && element.multiple) {
            value = Array.from(element.selectedOptions).map((option) => option.value);
        } else {
            value = element.value;
        }

        fields.push({
            identity: identityFor(element, index, config),
            name,
            type,
            value,
        });
    });

    return { fields, hasFileInputs };
}

function dispatchValueChange(element) {
    element.dispatchEvent(new Event("input", { bubbles: true }));
    element.dispatchEvent(new Event("change", { bubbles: true }));
}

function findOption(element, value) {
    return Array.from(element.options || []).some((option) => option.value === String(value));
}

function waitForOption(element, values, timeoutMs = 5000) {
    const expected = Array.isArray(values) ? values : [values];
    if (expected.every((value) => findOption(element, value))) return Promise.resolve(true);

    return new Promise((resolve) => {
        let settled = false;
        const finish = (result) => {
            if (settled) return;
            settled = true;
            observer.disconnect();
            window.clearTimeout(timeout);
            resolve(result);
        };
        const observer = new MutationObserver(() => {
            if (expected.every((value) => findOption(element, value))) finish(true);
        });
        observer.observe(element, { childList: true, subtree: true });
        const timeout = window.setTimeout(() => finish(false), timeoutMs);
    });
}

function setControlValue(element, entry, onlyIfEmpty = false) {
    if (isForbidden(element, entry.name)) return false;
    const type = String(element.type || "").toLowerCase();
    if (onlyIfEmpty) {
        if (type === "radio" && element.form && Array.from(element.form.elements).some((candidate) => candidate.type === "radio" && candidate.name === element.name && candidate.checked)) return false;
        if (type === "checkbox" && element.checked) return false;
        if (element.tagName === "SELECT" && element.multiple && element.selectedOptions.length > 0) return false;
        if (type !== "radio" && type !== "checkbox" && !(element.tagName === "SELECT" && element.multiple) && String(element.value || "").trim() !== "") return false;
    }
    if (type === "radio" || type === "checkbox") {
        element.checked = String(element.value) === String(entry.value);
    } else if (element.tagName === "SELECT" && element.multiple) {
        const values = new Set(Array.isArray(entry.value) ? entry.value.map(String) : []);
        Array.from(element.options).forEach((option) => { option.selected = values.has(option.value); });
    } else {
        if (element.tagName === "SELECT" && !findOption(element, entry.value)) return false;
        element.value = entry.value ?? "";
    }
    dispatchValueChange(element);
    return true;
}

function restoreFields(form, draft, config) {
    const dependencies = Array.isArray(config.dependencies) ? config.dependencies : [];

    const restore = async () => {
        const restoreOnlyEmpty = config.restoreEmptyOnly === true && document.body?.dataset.sinadasDraftFailure === "1";
        const preparation = typeof config.prepareRestore === "function"
            ? await config.prepareRestore(draft.form_data, form, { restoreOnlyEmpty })
            : null;
        const skipNames = new Set(preparation?.skipNames || []);

        // Repeater rows and controls generated from the selected category must exist before
        // identities are mapped back to their DOM elements.
        const lookup = new Map();
        const occurrences = new Map();
        controlsFor(form).forEach((element) => {
            const index = occurrences.get(element.name) || 0;
            occurrences.set(element.name, index + 1);
            lookup.set(identityFor(element, index, config), element);
        });
        const restoreEntry = (entry) => {
            const element = lookup.get(entry.identity);
            return element ? setControlValue(element, entry, restoreOnlyEmpty) : false;
        };
        const resolvePairs = (dependency) => {
            if (typeof dependency.pairs === "function") return dependency.pairs(form) || [];
            const parents = Array.from(form.querySelectorAll(dependency.parent || ""));
            const children = Array.from(form.querySelectorAll(dependency.child || ""));
            return parents.map((parent, index) => [parent, children[index]]).filter((pair) => pair[0] && pair[1]);
        };
        const dependentChildren = new Set(dependencies.flatMap((dependency) => resolvePairs(dependency).map((pair) => pair[1])));

        for (const entry of draft.form_data?.fields || []) {
            const element = lookup.get(entry.identity);
            if (element && !dependentChildren.has(element) && !skipNames.has(entry.name)) restoreEntry(entry);
        }

        for (const dependency of dependencies) {
            for (const [parent, child] of resolvePairs(dependency)) {
                const childEntry = (draft.form_data?.fields || []).find((entry) => lookup.get(entry.identity) === child);
                if (!parent || !child || !childEntry) continue;

                const parentEntry = (draft.form_data?.fields || []).find((entry) => lookup.get(entry.identity) === parent);
                if (parentEntry) {
                    setControlValue(parent, parentEntry, restoreOnlyEmpty);
                    if (typeof dependency.waitForOptions === "function") {
                        await dependency.waitForOptions({ parent, child, value: childEntry.value, form });
                    } else {
                        await waitForOption(child, childEntry.value, dependency.timeoutMs || 5000);
                    }
                }
                restoreEntry(childEntry);
            }
        }

        if (typeof config.afterRestore === "function") await config.afterRestore(form, draft.form_data);
    };

    return restore();
}

function readDraft(storage, key, config) {
    try {
        const raw = storage.getItem(key);
        if (!raw) return null;
        const draft = JSON.parse(raw);
        const expiresAt = Number(draft.expires_at || 0);
        if (!expiresAt || expiresAt <= Date.now()) {
            storage.removeItem(key);
            return null;
        }
        if (draft.user_id !== String(config.userId) || draft.form_type !== String(config.formType)) return null;
        return draft;
    } catch (_) {
        return null;
    }
}

function draftStorageKey(config) {
    return `${STORAGE_PREFIX}user:${encode(config.userId)}:${encode(config.formType)}:${encode(config.documentId || "new")}:schema:${encode(config.schemaVersion || 1)}`;
}

function pendingStorageKey(userId, draftKey) {
    return `${PENDING_PREFIX}user:${encode(userId)}:${encode(draftKey)}`;
}

const DRAFT_ICONS = {
    found: '<svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"></path><polyline points="14 2 14 8 20 8"></polyline></svg>',
    restored: '<svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"></polyline></svg>',
    saved: '<svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"></polyline></svg>',
    idle: '<svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.1" stroke-linecap="round" stroke-linejoin="round"><path d="M19 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11l5 5v11a2 2 0 0 1-2 2z"></path><polyline points="17 21 17 13 7 13 7 21"></polyline><polyline points="7 3 7 8 15 8"></polyline></svg>',
};

const DRAFT_ICONS = {
    found: '<svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"></path><polyline points="14 2 14 8 20 8"></polyline></svg>',
    restored: '<svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"></polyline></svg>',
    saved: '<svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"></polyline></svg>',
    idle: '<svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.1" stroke-linecap="round" stroke-linejoin="round"><path d="M19 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11l5 5v11a2 2 0 0 1-2 2z"></path><polyline points="17 21 17 13 7 13 7 21"></polyline><polyline points="7 3 7 8 15 8"></polyline></svg>',
};

const DRAFT_ICONS = {
    found: '<svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"></path><polyline points="14 2 14 8 20 8"></polyline></svg>',
    restored: '<svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"></polyline></svg>',
    saved: '<svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"></polyline></svg>',
    idle: '<svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.1" stroke-linecap="round" stroke-linejoin="round"><path d="M19 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11l5 5v11a2 2 0 0 1-2 2z"></path><polyline points="17 21 17 13 7 13 7 21"></polyline><polyline points="7 3 7 8 15 8"></polyline></svg>',
};

function createWidget(form) {
    if (!document.getElementById("sinadas-autosave-styles")) {
        const styles = document.createElement("style");
        styles.id = "sinadas-autosave-styles";
        styles.textContent = `
            .autosave-draft-status{display:flex;align-items:center;justify-content:space-between;flex-wrap:wrap;gap:.45rem .75rem;margin:0 0 .85rem;padding:.45rem .75rem;border:1px solid;border-left-width:3px;border-radius:.5rem;font-size:.78rem;line-height:1.35;transition:background-color .18s ease,border-color .18s ease,color .18s ease}
            .autosave-draft-status[data-state="found"]{background:#fffbeb;border-color:#f59e0b;color:#92400e}
            .autosave-draft-status[data-state="restored"]{background:#ecfdf5;border-color:#10b981;color:#065f46}
            .autosave-draft-status[data-state="idle"],.autosave-draft-status[data-state="saved"]{background:#f8fafc;border-color:#cbd5e1;color:#475569}
            body.dark-mode .autosave-draft-status[data-state="found"]{background:rgba(245,158,11,.14);border-color:#d97706;color:#fcd34d}
            body.dark-mode .autosave-draft-status[data-state="restored"]{background:rgba(16,185,129,.14);border-color:#059669;color:#6ee7b7}
            body.dark-mode .autosave-draft-status[data-state="idle"],body.dark-mode .autosave-draft-status[data-state="saved"]{background:#0f172a;border-color:#334155;color:#94a3b8}
            .autosave-draft-status__main{display:flex;align-items:center;gap:.5rem;min-width:0;flex:1 1 220px}
            .autosave-draft-status__icon{display:grid;place-items:center;flex:0 0 1.45rem;width:1.45rem;height:1.45rem;border-radius:6px;background:rgba(255,255,255,.75)}
            body.dark-mode .autosave-draft-status__icon{background:rgba(255,255,255,.08)}
            .autosave-draft-status__message{font-weight:600;min-width:0;overflow-wrap:break-word}
            .autosave-draft-status__actions{display:inline-flex;align-items:center;gap:.4rem;flex-shrink:0}
            .autosave-draft-status__actions:empty{display:none}
            .autosave-draft-button{min-height:1.85rem;padding:.25rem .65rem;border:1px solid transparent;border-radius:.38rem;font:inherit;font-size:.75rem;font-weight:700;line-height:1.1;cursor:pointer;white-space:nowrap;transition:filter .15s ease}
            .autosave-draft-button:hover{filter:brightness(.95)}
            .autosave-draft-button--restore{background:#2563eb;color:#fff}
            .autosave-draft-button--delete{background:#fee2e2;color:#b91c1c;border-color:#fecaca}
            .autosave-draft-button--conflict{background:#fff;color:#1e40af;border-color:#93c5fd}
            @media(max-width:520px){.autosave-draft-status{padding:.42rem .6rem;font-size:.75rem}.autosave-draft-status__actions{width:100%;justify-content:flex-end}}
        `;
        document.head.appendChild(styles);
    }
    const widget = document.createElement("section");
    widget.className = "autosave-draft-status";
    widget.setAttribute("aria-live", "polite");
    widget.setAttribute("aria-atomic", "true");
    widget.dataset.state = "idle";
    widget.innerHTML = `<div class="autosave-draft-status__main"><span class="autosave-draft-status__icon" data-draft-icon aria-hidden="true">${DRAFT_ICONS.idle}</span><div class="autosave-draft-status__message" data-draft-message role="status">Perubahan disimpan otomatis di perangkat ini.</div></div><div class="autosave-draft-status__actions" data-draft-actions></div>`;
    form.parentNode.insertBefore(widget, form);
    return widget;
}

function button(label, handler, variant = "conflict") {
    const element = document.createElement("button");
    element.type = "button";
    element.className = `autosave-draft-button autosave-draft-button--${variant}`;
    element.textContent = label;
    element.addEventListener("click", handler);
    return element;
}

function setState(widget, state, text) {
    widget.dataset.state = state;
    const icon = widget.querySelector("[data-draft-icon]");
    if (icon) {
        icon.innerHTML = DRAFT_ICONS[state] || DRAFT_ICONS.idle;
    }
    const message = widget.querySelector("[data-draft-message]");
    if (message) message.textContent = text;
}

function clearActions(widget) {
    const actions = widget.querySelector("[data-draft-actions]");
    if (actions) actions.replaceChildren();
    return actions;
}

function cleanupPendingSubmissions() {
    const storage = browserStorage("sessionStorage");
    if (!storage || !document.body) return;

    const userId = document.body.dataset.sinadasUserId;
    if (!userId) return;
    const userPrefix = `${PENDING_PREFIX}user:${encode(userId)}:`;
    const success = document.body.dataset.sinadasDraftSuccess === "1";
    const failure = document.body.dataset.sinadasDraftFailure === "1";

    for (let index = storage.length - 1; index >= 0; index -= 1) {
        const markerKey = storage.key(index);
        if (!markerKey || !markerKey.startsWith(userPrefix)) continue;
        let marker;
        try { marker = JSON.parse(storage.getItem(markerKey) || "null"); } catch (_) { marker = null; }
        if (!marker) {
            storage.removeItem(markerKey);
            continue;
        }
        const age = Date.now() - Number(marker.submitted_at || 0);
        if (age > MAX_PENDING_AGE_MS || age < 0) {
            storage.removeItem(markerKey);
            continue;
        }
        if (failure) {
            storage.removeItem(markerKey);
            continue;
        }
        if (success && parsePath(window.location.pathname) === parsePath(marker.success_path)) {
            const localStorage = browserStorage("localStorage");
            if (localStorage && marker.draft_key) localStorage.removeItem(marker.draft_key);
            storage.removeItem(markerKey);
        }
    }
}

function init(form, options = {}) {
    if (!form || form.dataset.autosaveInitialized === "1") return null;
    const config = {
        ...options,
        userId: options.userId ?? document.body?.dataset.sinadasUserId,
        formType: options.formType ?? form.dataset.autosaveForm,
        documentId: options.documentId ?? form.dataset.autosaveDocumentId ?? "new",
        schemaVersion: options.schemaVersion ?? form.dataset.autosaveSchemaVersion ?? 1,
    };
    if (!config.userId || !config.formType) return null;

    form.dataset.autosaveInitialized = "1";
    const localStorage = browserStorage("localStorage");
    const sessionStorage = browserStorage("sessionStorage");
    const widget = createWidget(form);
    if (!localStorage) {
        setState(widget, "idle", "Penyimpanan draf tidak tersedia di browser ini.");
        return { destroy() { widget.remove(); } };
    }

    const key = draftStorageKey(config);
    const pendingKey = sessionStorage ? pendingStorageKey(config.userId, key) : null;
    const ttlDays = Number(config.ttlDays || DEFAULT_TTL_DAYS);
    const debounceMs = Number(config.debounceMs || DEFAULT_DEBOUNCE_MS);
    const validationState = document.body?.dataset.sinadasDraftFailure === "1";
    let timer = null;
    let dirty = false;
    let restoring = false;
    let conflict = false;
    let newestDraft = readDraft(localStorage, key, config);

    const save = () => {
        if (!dirty || restoring || conflict) return;
        const now = Date.now();
        const payload = serializeForm(form, config);
        const record = {
            version: 1,
            schema_version: config.schemaVersion,
            user_id: String(config.userId),
            form_type: String(config.formType),
            document_id: String(config.documentId || "new"),
            updated_at: now,
            expires_at: now + ttlDays * 24 * 60 * 60 * 1000,
            form_data: {
                ...payload,
                extra: typeof config.captureStructure === "function" ? config.captureStructure(form) : undefined,
            },
        };
        try {
            localStorage.setItem(key, JSON.stringify(record));
            newestDraft = record;
            dirty = false;
            setState(widget, "saved", `Draf tersimpan di perangkat ini · ${new Date(now).toLocaleTimeString("id-ID", { hour: "2-digit", minute: "2-digit" })}.`);
        } catch (_) {
            setState(widget, "idle", "Draf belum dapat disimpan. Ruang penyimpanan browser mungkin penuh.");
        }
    };

    const queueSave = () => {
        if (restoring) return;
        dirty = true;
        if (timer) window.clearTimeout(timer);
        timer = window.setTimeout(save, debounceMs);
        setState(widget, "idle", "Menyimpan draf…");
    };

    const showDraftActions = (draft, message = "Draf tersimpan ditemukan.") => {
        if (!draft) return;
        setState(widget, "found", message);
        const actions = clearActions(widget);
        if (!actions) return;
        const restoreLabel = validationState && config.allowRestoreOnValidation
            ? "Pulihkan dari draf tersimpan"
            : "Pulihkan draf";
        actions.appendChild(button(restoreLabel, async () => {
            restoring = true;
            try {
                await restoreFields(form, draft, config);
                dirty = false;
                setState(widget, "restored", draft.form_data?.hasFileInputs
                    ? "Draf dipulihkan. Pilih ulang lampiran karena browser tidak menyimpan berkas."
                    : "Draf dipulihkan.");
                const restoredActions = clearActions(widget);
                if (restoredActions) restoredActions.appendChild(button("Hapus draf", deleteDraft, "delete"));
            } catch (_) {
                setState(widget, "found", "Draf tidak dapat dipulihkan seluruhnya. Periksa pilihan dropdown dan ulangi bila perlu.");
            } finally {
                restoring = false;
            }
        }, "restore"));
        const deleteDraft = () => {
            if (!window.confirm("Hapus draf tersimpan di perangkat ini?")) return;
            localStorage.removeItem(key);
            newestDraft = null;
            clearActions(widget);
            setState(widget, "idle", "Draf dihapus.");
        };
        actions.appendChild(button("Hapus draf", deleteDraft, "delete"));
    };

    if (validationState) {
        if (newestDraft && config.allowRestoreOnValidation) {
            showDraftActions(newestDraft, "Validasi server dikembalikan. Nilai lama tetap dipertahankan; pulihkan draf untuk mengisi field yang masih kosong.");
        } else {
            setState(widget, "idle", "Validasi server dikembalikan. Nilai formulir ini dipertahankan; draf tersimpan tidak diubah. Buat perubahan baru untuk melanjutkan penyimpanan otomatis.");
        }
    } else if (newestDraft) {
        showDraftActions(newestDraft, `Draf tersimpan ditemukan · ${new Date(newestDraft.updated_at).toLocaleString("id-ID")}. Pulihkan atau hapus draf.`);
    } else {
        setState(widget, "idle", "Perubahan disimpan otomatis di perangkat ini.");
    }

    form.addEventListener("input", queueSave);
    form.addEventListener("change", queueSave);
    form.addEventListener("submit", () => {
        if (timer) window.clearTimeout(timer);
        save();
        if (!sessionStorage || !pendingKey || !config.successPath) return;
        try {
            sessionStorage.setItem(pendingKey, JSON.stringify({
                draft_key: key,
                user_id: String(config.userId),
                form_type: String(config.formType),
                document_id: String(config.documentId || "new"),
                success_path: parsePath(config.successPath),
                submitted_at: Date.now(),
            }));
        } catch (_) { /* Keep the local draft if sessionStorage is unavailable. */ }
    });

    window.addEventListener("pagehide", save);
    window.addEventListener("storage", (event) => {
        if (event.key !== key) return;
        if (!event.newValue) {
            if (!dirty) setState(widget, "idle", "Draf dihapus dari tab lain.");
            return;
        }
        let changedDraft;
        try { changedDraft = JSON.parse(event.newValue); } catch (_) { return; }
        if (dirty) {
            conflict = true;
            setState(widget, "found", "Draf berubah di tab lain. Simpanan otomatis dijeda agar perubahan tab ini tidak menimpa draf tersebut.");
            const actions = clearActions(widget);
            if (actions) actions.appendChild(button("Gunakan perubahan tab ini", () => {
                conflict = false;
                dirty = true;
                save();
            }, "conflict"));
        } else {
            newestDraft = changedDraft;
            showDraftActions(changedDraft, "Draf diperbarui di tab lain. Pulihkan untuk memuat perubahan itu.");
        }
    });

    return {
        key,
        save,
        destroy() {
            if (timer) window.clearTimeout(timer);
            form.removeEventListener("input", queueSave);
            form.removeEventListener("change", queueSave);
            widget.remove();
            form.dataset.autosaveInitialized = "0";
        },
    };
}

window.SinadasAutoSaveDraft = {
    init,
    cleanupPendingSubmissions,
    keyFor: draftStorageKey,
};

document.addEventListener("DOMContentLoaded", cleanupPendingSubmissions);
document.addEventListener("DOMContentLoaded", () => {
    document.querySelectorAll("form[data-autosave-form]").forEach((form) => {
        let options = {};
        try { options = JSON.parse(form.dataset.autosaveOptions || "{}"); } catch (_) { /* use defaults */ }
        init(form, options);
    });
});
