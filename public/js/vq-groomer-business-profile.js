(function () {
    const SERVICE_KEY_LEGACY = {
        "Full Groom (bath, dry, haircut)": "full_groom",
        "Face Trim Only": "face_trim",
        "Nail Trim": "nail_trim",
        "Ear Cleaning": "ear_cleaning",
        "Tail Trim Only": "tail_trim_only",
        "Bath & Brush": "bath_brush",
        "Luxury Spa": "luxury_spa",
    };

    const ADDON_KEY_LEGACY = {
        "Flea & Tick Treatment": "flea_tick",
        "Fast-Dry Service (express grooming)": "fast_dry",
    };

    function slugify(name) {
        const base = String(name)
            .toLowerCase()
            .trim()
            .replace(/[^a-z0-9]+/g, "_")
            .replace(/^_+|_+$/g, "");

        if (base !== "") {
            return base;
        }

        let hash = 0;
        for (let i = 0; i < name.length; i++) {
            hash = (hash << 5) - hash + name.charCodeAt(i);
            hash |= 0;
        }

        return "item_" + Math.abs(hash).toString(16).slice(0, 8);
    }

    function serviceKey(name) {
        return SERVICE_KEY_LEGACY[name] ?? slugify(name);
    }

    function addonKey(name) {
        return ADDON_KEY_LEGACY[name] ?? slugify(name);
    }

    function toggleInArray(list, value) {
        const idx = list.indexOf(value);
        if (idx >= 0) {
            list.splice(idx, 1);
        } else {
            list.push(value);
        }
    }

    function parseSpecialtyOtherTags(raw) {
        if (Array.isArray(raw)) {
            return raw
                .map((item) => String(item ?? "").trim())
                .filter(
                    (item, index, list) =>
                        item !== "" && list.indexOf(item) === index,
                );
        }

        if (typeof raw !== "string" || raw.trim() === "") {
            return [];
        }

        return raw
            .split(",")
            .map((item) => item.trim())
            .filter(
                (item, index, list) =>
                    item !== "" && list.indexOf(item) === index,
            );
    }

    function syncPricingMap(selectedNames, existingMap, keyFn) {
        const next = {};
        selectedNames.forEach((name) => {
            if (typeof name !== "string" || name.trim() === "") {
                return;
            }
            const trimmed = name.trim();
            const key = keyFn(trimmed);
            const row = existingMap[key] ?? {};
            next[key] = {
                name: trimmed,
                price: String(row.price ?? "").trim(),
                duration: String(row.duration ?? "").trim(),
                description: String(row.description ?? "").trim(),
            };
        });

        return next;
    }

    const DURATION_OPTIONS = [
        "15 Minutes",
        "20 Minutes",
        "30 Minutes",
        "45 Minutes",
        "60 Minutes",
        "90 Minutes",
    ];

    document.addEventListener("alpine:init", registerGroomerBusinessProfile);
    if (window.Alpine && typeof window.Alpine.data === "function") {
        registerGroomerBusinessProfile();
    }

    function registerGroomerBusinessProfile() {
        Alpine.data("groomerBusinessProfile", (seed = {}) => ({
            experience: seed.experience ?? "",
            petSpecialties: Array.isArray(seed.petSpecialties)
                ? [...seed.petSpecialties]
                : [],
            specialtyOtherInput: "",
            specialtyOtherTags: parseSpecialtyOtherTags(seed.specialtyOther),
            petSizes: Array.isArray(seed.petSizes) ? [...seed.petSizes] : [],
            serviceInput: "",
            customServices: Array.isArray(seed.customServices)
                ? [...seed.customServices]
                : [],
            selectedServices: Array.isArray(seed.selectedServices)
                ? [...seed.selectedServices]
                : [],
            servicesPricing:
                seed.servicesPricing && typeof seed.servicesPricing === "object"
                    ? JSON.parse(JSON.stringify(seed.servicesPricing))
                    : {},
            addonInput: "",
            customAddons: Array.isArray(seed.customAddons)
                ? [...seed.customAddons]
                : [],
            selectedAddons: Array.isArray(seed.selectedAddons)
                ? [...seed.selectedAddons]
                : [],
            addonPricing:
                seed.addonPricing && typeof seed.addonPricing === "object"
                    ? JSON.parse(JSON.stringify(seed.addonPricing))
                    : {},
            serviceCatalog: Array.isArray(seed.serviceCatalog)
                ? seed.serviceCatalog
                : [],
            addonCatalog: Array.isArray(seed.addonCatalog)
                ? seed.addonCatalog
                : [],
            ruleCatalog: Array.isArray(seed.ruleCatalog)
                ? seed.ruleCatalog
                : [],
            customRules: Array.isArray(seed.customRules)
                ? [...seed.customRules]
                : [],
            selectedRules: Array.isArray(seed.selectedRules)
                ? [...seed.selectedRules]
                : [],
            ruleInput: "",
            ruleAddPending: false,
            ruleModes:
                seed.ruleModes && typeof seed.ruleModes === "object"
                    ? JSON.parse(JSON.stringify(seed.ruleModes))
                    : {},
            serviceDefaultDescriptions: seed.serviceDefaultDescriptions ?? {},
            serviceAddPending: false,
            addonAddPending: false,
            submitting: false,
            serviceDescriptionsCommitted: {},
            serviceDescriptionsEditing: {},
            addonDescriptionsCommitted: {},
            addonDescriptionsEditing: {},
            addonsAddedViaInput: {},
            expandedService: null,
            expandedAddon: null,
            durationOptions: DURATION_OPTIONS,
            bpScrolls: {
                services: {
                    overflow: false,
                    showFade: false,
                    thumbStyle: {
                        height: "37px",
                        transform: "translateY(0px)",
                    },
                },
                addons: {
                    overflow: false,
                    showFade: false,
                    thumbStyle: {
                        height: "37px",
                        transform: "translateY(0px)",
                    },
                },
                rules: {
                    overflow: false,
                    showFade: false,
                    thumbStyle: {
                        height: "37px",
                        transform: "translateY(0px)",
                    },
                },
            },
            _bpScrollDrag: null,
            _bpScrollTimers: [],

            init() {
                this.normalizeSelectedAddons();
                this.syncServicesPricing();
                this.syncAddonPricing();
                this.hydrateAddonsAddedViaInput();
                this.hydrateDescriptionCommittedState();
                this.hydrateRuleModes();
                this.$nextTick(() => {
                    this.refreshBpScrolls();
                    window.setTimeout(() => this.refreshBpScrolls(), 100);
                    window.setTimeout(() => this.refreshBpScrolls(), 350);
                });
                this.$watch("expandedService", () =>
                    this.queueBpScrollRefresh("services"),
                );
                this.$watch("expandedAddon", () =>
                    this.queueBpScrollRefresh("addons"),
                );
                this.$watch("selectedServices.length", () =>
                    this.queueBpScrollRefresh("services"),
                );
                this.$watch("selectedAddons.length", () =>
                    this.queueBpScrollRefresh("addons"),
                );
                this.$watch("selectedRules.length", () =>
                    this.queueBpScrollRefresh("rules"),
                );
                this.$watch("customServices.length", () =>
                    this.queueBpScrollRefresh("services"),
                );
                this.$watch("customAddons.length", () =>
                    this.queueBpScrollRefresh("addons"),
                );
                this.$watch("customRules.length", () =>
                    this.queueBpScrollRefresh("rules"),
                );
                window.addEventListener("resize", () =>
                    this.refreshBpScrolls(),
                );
                window.addEventListener("mousemove", (e) =>
                    this.onBpScrollDrag(e),
                );
                window.addEventListener("mouseup", () =>
                    this.endBpScrollDrag(),
                );
            },

            bpScrollRef(key) {
                return (
                    {
                        services: "servicesScroll",
                        addons: "addonsScroll",
                        rules: "rulesScroll",
                    }[key] || null
                );
            },

            refreshBpScrolls() {
                ["services", "addons", "rules"].forEach((key) =>
                    this.updateBpScroll(key),
                );
            },

            queueBpScrollRefresh(key) {
                this.updateBpScroll(key);
                this._bpScrollTimers.forEach((id) => window.clearTimeout(id));
                this._bpScrollTimers = [60, 200, 320, 450, 650].map((ms) =>
                    window.setTimeout(() => this.updateBpScroll(key), ms),
                );
            },

            updateBpScroll(key) {
                const ref = this.bpScrollRef(key);
                const el = ref ? this.$refs[ref] : null;
                if (!el || !this.bpScrolls[key]) {
                    return;
                }

                const overflow = el.scrollHeight > el.clientHeight + 1;
                const maxScroll = Math.max(
                    el.scrollHeight - el.clientHeight,
                    1,
                );
                const ratio = el.clientHeight / Math.max(el.scrollHeight, 1);
                const thumbH = Math.max(
                    37,
                    Math.min(
                        el.clientHeight,
                        Math.round(el.clientHeight * ratio),
                    ),
                );
                const maxTop = Math.max(el.clientHeight - thumbH, 0);
                const top = Math.round((el.scrollTop / maxScroll) * maxTop);
                const atEnd =
                    el.scrollTop + el.clientHeight >= el.scrollHeight - 2;

                this.bpScrolls[key] = {
                    overflow,
                    showFade: overflow && !atEnd,
                    thumbStyle: {
                        height: `${thumbH}px`,
                        transform: `translateY(${top}px)`,
                    },
                };
            },

            startBpScrollDrag(event, key) {
                const ref = this.bpScrollRef(key);
                const el = ref ? this.$refs[ref] : null;
                if (!el) {
                    return;
                }
                this._bpScrollDrag = {
                    key,
                    startY: event.clientY,
                    startTop: el.scrollTop,
                };
            },

            onBpScrollDrag(event) {
                if (!this._bpScrollDrag) {
                    return;
                }
                const { key, startY, startTop } = this._bpScrollDrag;
                const ref = this.bpScrollRef(key);
                const el = ref ? this.$refs[ref] : null;
                if (!el) {
                    return;
                }
                const maxScroll = Math.max(
                    el.scrollHeight - el.clientHeight,
                    1,
                );
                const ratio = el.clientHeight / Math.max(el.scrollHeight, 1);
                const thumbH = Math.max(
                    37,
                    Math.min(
                        el.clientHeight,
                        Math.round(el.clientHeight * ratio),
                    ),
                );
                const maxTop = Math.max(el.clientHeight - thumbH, 1);
                const delta = event.clientY - startY;
                el.scrollTop = Math.max(
                    0,
                    Math.min(
                        maxScroll,
                        startTop + (delta * maxScroll) / maxTop,
                    ),
                );
                this.updateBpScroll(key);
            },

            endBpScrollDrag() {
                this._bpScrollDrag = null;
            },

            hydrateRuleModes() {
                const next = { ...this.ruleModes };
                [...this.selectedRules, ...this.customRules].forEach((name) => {
                    if (!next[name]) {
                        next[name] = "can";
                    }
                });
                this.ruleModes = next;
            },

            visibleServices() {
                const seen = new Set();
                const list = [];
                [...this.serviceCatalog, ...this.customServices].forEach(
                    (name) => {
                        if (
                            typeof name !== "string" ||
                            name.trim() === "" ||
                            seen.has(name)
                        ) {
                            return;
                        }
                        seen.add(name);
                        list.push(name);
                    },
                );
                this.selectedServices.forEach((name) => {
                    if (
                        typeof name === "string" &&
                        name.trim() !== "" &&
                        !seen.has(name)
                    ) {
                        seen.add(name);
                        list.push(name);
                    }
                });
                return list;
            },

            visibleAddons() {
                const seen = new Set();
                const list = [];
                [...this.addonCatalog, ...this.customAddons].forEach((name) => {
                    if (
                        typeof name !== "string" ||
                        name.trim() === "" ||
                        seen.has(name)
                    ) {
                        return;
                    }
                    seen.add(name);
                    list.push(name);
                });
                this.selectedAddons.forEach((name) => {
                    if (
                        typeof name === "string" &&
                        name.trim() !== "" &&
                        !seen.has(name)
                    ) {
                        seen.add(name);
                        list.push(name);
                    }
                });
                return list;
            },

            visibleRules() {
                // Figma Rules list only shows items the user has added
                // via the input (+), each with a can/can't toggle.
                const seen = new Set();
                const list = [];
                this.selectedRules.forEach((name) => {
                    if (
                        typeof name !== "string" ||
                        name.trim() === "" ||
                        seen.has(name)
                    ) {
                        return;
                    }
                    seen.add(name);
                    list.push(name);
                });
                return list;
            },

            formatCollapsedPrice(price) {
                const raw = String(price ?? "").trim();
                if (raw === "" || raw === ".") {
                    return "-";
                }
                const num = Number(raw);
                if (!Number.isFinite(num) || num < 0) {
                    return "£" + raw;
                }
                // Figma collapsed rows use whole pounds when .00 (e.g. £25, £5)
                if (Math.abs(num - Math.round(num)) < 0.001) {
                    return "£" + String(Math.round(num));
                }
                return "£" + (Math.round(num * 100) / 100).toFixed(2);
            },

            servicePriceLabel(name) {
                if (!this.isServiceSelected(name)) {
                    return "-";
                }
                const price = String(
                    this.servicesPricing[serviceKey(name)]?.price ?? "",
                ).trim();
                if (price === "") {
                    return "-";
                }
                return this.formatCollapsedPrice(price);
            },

            addonPriceLabel(name) {
                if (!this.isAddonSelected(name)) {
                    return "-";
                }
                const price = String(
                    this.addonPricing[addonKey(name)]?.price ?? "",
                ).trim();
                if (price === "") {
                    return "-";
                }
                return this.formatCollapsedPrice(price);
            },

            offerMetaLine(name, type = "service") {
                const map =
                    type === "service"
                        ? this.servicesPricing
                        : this.addonPricing;
                const key =
                    type === "service" ? serviceKey(name) : addonKey(name);
                const row = map[key] ?? {};
                const duration = String(row.duration ?? "").trim();
                const description = String(row.description ?? "").trim();
                // Figma only shows meta when a description exists
                // (duration alone does not render a subtitle line).
                if (description === "") {
                    return "";
                }
                if (duration !== "") {
                    return (
                        duration.replace(" Minutes", " mins") +
                        " · " +
                        description
                    );
                }
                return description;
            },

            normalizeSelectedAddons() {
                const catalog = new Set(this.addonCatalog);
                const custom = new Set(this.customAddons);
                const keyToLabel = {};

                this.addonCatalog.forEach((label) => {
                    keyToLabel[addonKey(label)] = label;
                });
                this.customAddons.forEach((label) => {
                    keyToLabel[addonKey(label)] = label;
                });

                const normalized = [];
                const seen = new Set();

                this.selectedAddons.forEach((item) => {
                    if (typeof item !== "string" || item.trim() === "") {
                        return;
                    }

                    let name = item.trim();
                    if (catalog.has(name) || custom.has(name)) {
                        // already a display label
                    } else if (keyToLabel[name]) {
                        name = keyToLabel[name];
                    } else if (
                        this.addonPricing[name] &&
                        typeof this.addonPricing[name].name === "string" &&
                        this.addonPricing[name].name.trim() !== ""
                    ) {
                        name = this.addonPricing[name].name.trim();
                    } else if (/^[a-z0-9_]+$/.test(name)) {
                        return;
                    }

                    if (!seen.has(name)) {
                        seen.add(name);
                        normalized.push(name);
                    }
                });

                this.selectedAddons = normalized;
            },

            hydrateAddonsAddedViaInput() {
                this.addonsAddedViaInput = {};
                this.customAddons.forEach((name) => {
                    this.addonsAddedViaInput[addonKey(name)] = true;
                });
            },

            hydrateDescriptionCommittedState() {
                this.serviceDescriptionsCommitted = {};
                this.selectedServices.forEach((name) => {
                    const key = serviceKey(name);
                    const desc = String(
                        this.servicesPricing[key]?.description ?? "",
                    ).trim();
                    if (desc !== "") {
                        this.serviceDescriptionsCommitted[key] = true;
                    }
                });
                this.addonDescriptionsCommitted = {};
                this.selectedAddons.forEach((name) => {
                    const key = addonKey(name);
                    const desc = String(
                        this.addonPricing[key]?.description ?? "",
                    ).trim();
                    if (desc !== "") {
                        this.addonDescriptionsCommitted[key] = true;
                    }
                });
            },

            serviceKey,
            addonKey,

            togglePetSpecialty(value) {
                toggleInArray(this.petSpecialties, value);
            },

            addSpecialtyOtherTags() {
                const raw = String(this.specialtyOtherInput ?? "").trim();
                if (raw === "") {
                    return;
                }

                const next = [...this.specialtyOtherTags];
                raw.split(",").forEach((part) => {
                    const tag = part.trim();
                    if (tag === "" || next.includes(tag)) {
                        return;
                    }
                    next.push(tag);
                });

                this.specialtyOtherTags = next;
                this.specialtyOtherInput = "";

                if (!this.petSpecialties.includes("other")) {
                    this.petSpecialties.push("other");
                }
            },

            removeSpecialtyOtherTag(index) {
                if (index < 0 || index >= this.specialtyOtherTags.length) {
                    return;
                }
                this.specialtyOtherTags.splice(index, 1);
            },

            togglePetSize(value) {
                toggleInArray(this.petSizes, value);
            },

            isServiceSelected(name) {
                return this.selectedServices.includes(name);
            },

            isAddonSelected(name) {
                return this.selectedAddons.includes(name);
            },

            toggleService(name) {
                const wasSelected = this.isServiceSelected(name);
                toggleInArray(this.selectedServices, name);
                this.syncServicesPricing();
                if (!wasSelected) {
                    this.expandedService = name;
                    this.expandedAddon = null;
                } else if (this.expandedService === name) {
                    this.expandedService = null;
                }
            },

            expandService(name) {
                if (!this.isServiceSelected(name)) {
                    this.selectedServices.push(name);
                    this.syncServicesPricing();
                }
                this.expandedService =
                    this.expandedService === name ? null : name;
                this.expandedAddon = null;
            },

            toggleAddon(name) {
                const wasSelected = this.isAddonSelected(name);
                toggleInArray(this.selectedAddons, name);
                this.syncAddonPricing();
                if (!wasSelected) {
                    this.expandedAddon = name;
                    this.expandedService = null;
                } else if (this.expandedAddon === name) {
                    this.expandedAddon = null;
                }
            },

            expandAddon(name) {
                if (!this.isAddonSelected(name)) {
                    this.selectedAddons.push(name);
                    this.syncAddonPricing();
                }
                this.expandedAddon = this.expandedAddon === name ? null : name;
                this.expandedService = null;
            },

            toggleRule(name) {
                const idx = this.selectedRules.indexOf(name);
                if (idx >= 0) {
                    this.selectedRules = this.selectedRules.filter(
                        (item) => item !== name,
                    );
                    const next = { ...this.ruleModes };
                    delete next[name];
                    this.ruleModes = next;
                    this.queueBpScrollRefresh("rules");
                    return;
                }
                this.selectedRules = [...this.selectedRules, name];
                this.ruleModes = { ...this.ruleModes, [name]: "can" };
                this.queueBpScrollRefresh("rules");
            },

            setRuleMode(name, mode) {
                if (!this.selectedRules.includes(name)) {
                    this.selectedRules = [...this.selectedRules, name];
                }
                this.ruleModes = {
                    ...this.ruleModes,
                    [name]: mode === "cant" ? "cant" : "can",
                };
                this.queueBpScrollRefresh("rules");
            },

            ruleMode(name) {
                return this.ruleModes[name] === "cant" ? "cant" : "can";
            },

            removeCustomService(name) {
                this.customServices = this.customServices.filter(
                    (item) => item !== name,
                );
                this.selectedServices = this.selectedServices.filter(
                    (item) => item !== name,
                );
                this.syncServicesPricing();
            },

            removeCustomAddon(name) {
                this.customAddons = this.customAddons.filter(
                    (item) => item !== name,
                );
                this.selectedAddons = this.selectedAddons.filter(
                    (item) => item !== name,
                );
                this.syncAddonPricing();
            },

            removeCustomRule(name) {
                this.customRules = this.customRules.filter(
                    (item) => item !== name,
                );
                this.selectedRules = this.selectedRules.filter(
                    (item) => item !== name,
                );
                const next = { ...this.ruleModes };
                delete next[name];
                this.ruleModes = next;
            },

            removeRule(name) {
                this.removeCustomRule(name);
                this.selectedRules = this.selectedRules.filter(
                    (item) => item !== name,
                );
            },

            syncServicesPricing() {
                this.servicesPricing = syncPricingMap(
                    this.selectedServices,
                    this.servicesPricing,
                    serviceKey,
                );
            },

            syncAddonPricing() {
                this.addonPricing = syncPricingMap(
                    this.selectedAddons,
                    this.addonPricing,
                    addonKey,
                );
            },

            addCustomService() {
                if (this.serviceAddPending) {
                    return;
                }
                const name = this.serviceInput.trim();
                if (name === "") {
                    return;
                }

                this.serviceAddPending = true;
                window.requestAnimationFrame(() => {
                    try {
                        if (this.serviceCatalog.includes(name)) {
                            if (!this.selectedServices.includes(name)) {
                                this.selectedServices.push(name);
                            }
                        } else {
                            if (!this.customServices.includes(name)) {
                                this.customServices.push(name);
                            }
                            if (!this.selectedServices.includes(name)) {
                                this.selectedServices.push(name);
                            }
                        }
                        this.serviceInput = "";
                        this.syncServicesPricing();
                        this.expandedService = name;
                        this.expandedAddon = null;
                    } finally {
                        this.serviceAddPending = false;
                    }
                });
            },

            addCustomAddon() {
                if (this.addonAddPending) {
                    return;
                }
                const name = this.addonInput.trim();
                if (name === "") {
                    return;
                }

                this.addonAddPending = true;
                window.requestAnimationFrame(() => {
                    try {
                        if (this.addonCatalog.includes(name)) {
                            if (!this.selectedAddons.includes(name)) {
                                this.selectedAddons.push(name);
                            }
                        } else {
                            if (!this.customAddons.includes(name)) {
                                this.customAddons.push(name);
                            }
                            if (!this.selectedAddons.includes(name)) {
                                this.selectedAddons.push(name);
                            }
                        }
                        this.addonsAddedViaInput[addonKey(name)] = true;
                        this.addonInput = "";
                        this.syncAddonPricing();
                        this.expandedAddon = name;
                        this.expandedService = null;
                    } finally {
                        this.addonAddPending = false;
                    }
                });
            },

            addCustomRule() {
                if (this.ruleAddPending) {
                    return;
                }
                const name = this.ruleInput.trim();
                if (name === "") {
                    return;
                }

                this.ruleAddPending = true;
                window.requestAnimationFrame(() => {
                    try {
                        if (this.ruleCatalog.includes(name)) {
                            if (!this.selectedRules.includes(name)) {
                                this.selectedRules.push(name);
                            }
                        } else {
                            if (!this.customRules.includes(name)) {
                                this.customRules.push(name);
                            }
                            if (!this.selectedRules.includes(name)) {
                                this.selectedRules.push(name);
                            }
                        }
                        this.ruleModes = {
                            ...this.ruleModes,
                            [name]: this.ruleModes[name] ?? "can",
                        };
                        this.ruleInput = "";
                    } finally {
                        this.ruleAddPending = false;
                    }
                });
            },

            priceMap(type = "service") {
                return type === "service"
                    ? this.servicesPricing
                    : this.addonPricing;
            },

            setPriceInput(key, value, type = "service") {
                const map = this.priceMap(type);
                const row = map[key];
                if (!row) {
                    return;
                }
                let next = String(value ?? "").replace(/[^\d.]/g, "");
                const firstDot = next.indexOf(".");
                if (firstDot !== -1) {
                    next =
                        next.slice(0, firstDot + 1) +
                        next
                            .slice(firstDot + 1)
                            .replace(/\./g, "")
                            .slice(0, 2);
                }
                row.price = next;
            },

            normalizePriceInput(key, type = "service") {
                const map = this.priceMap(type);
                const row = map[key];
                if (!row) {
                    return;
                }
                const raw = String(row.price ?? "").trim();
                if (raw === "" || raw === ".") {
                    row.price = "";
                    return;
                }
                const num = Number(raw);
                if (!Number.isFinite(num) || num < 0) {
                    row.price = "";
                    return;
                }
                row.price = (Math.round(num * 100) / 100).toFixed(2);
            },

            stepPrice(key, delta, type = "service") {
                const map = this.priceMap(type);
                const row = map[key];
                if (!row) {
                    return;
                }
                const current = Number(row.price);
                const safe = Number.isFinite(current) ? current : 0;
                const next = Math.max(
                    0,
                    Math.round((safe + delta) * 100) / 100,
                );
                row.price = next.toFixed(2);
            },

            serviceDefaultDescription(name) {
                return this.serviceDefaultDescriptions[name] ?? "";
            },

            serviceDescriptionText(name) {
                const key = serviceKey(name);
                const custom = String(
                    this.servicesPricing[key]?.description ?? "",
                ).trim();

                if (Boolean(this.serviceDescriptionsCommitted[key])) {
                    return custom;
                }

                const defaultDesc = this.serviceDefaultDescription(name);
                if (defaultDesc !== "" && custom === "") {
                    return defaultDesc;
                }

                return custom;
            },

            showServiceDescriptionText(name) {
                const key = serviceKey(name);
                if (this.serviceDescriptionsEditing[key]) {
                    return false;
                }

                if (Boolean(this.serviceDescriptionsCommitted[key])) {
                    return true;
                }

                const custom = String(
                    this.servicesPricing[key]?.description ?? "",
                ).trim();
                const defaultDesc = this.serviceDefaultDescription(name);

                return defaultDesc !== "" && custom === "";
            },

            editServiceDescription(name) {
                const key = serviceKey(name);
                if (!this.servicesPricing[key]) {
                    return;
                }

                const custom = String(
                    this.servicesPricing[key].description ?? "",
                ).trim();
                if (
                    custom === "" &&
                    !Boolean(this.serviceDescriptionsCommitted[key])
                ) {
                    const defaultDesc = this.serviceDefaultDescription(name);
                    if (defaultDesc !== "") {
                        this.servicesPricing[key].description = defaultDesc;
                    }
                }

                this.serviceDescriptionsEditing[key] = true;
            },

            commitServiceDescription(name) {
                const key = serviceKey(name);
                if (this.servicesPricing[key]) {
                    this.servicesPricing[key].description = String(
                        this.servicesPricing[key].description ?? "",
                    ).trim();
                }
                this.serviceDescriptionsCommitted[key] = true;
                this.serviceDescriptionsEditing[key] = false;
            },

            addonDescriptionText(name) {
                const key = addonKey(name);

                return String(this.addonPricing[key]?.description ?? "").trim();
            },

            showAddonDescriptionText(name) {
                const key = addonKey(name);
                if (this.addonDescriptionsEditing[key]) {
                    return false;
                }

                return Boolean(this.addonDescriptionsCommitted[key]);
            },

            showAddonDescriptionEditor(name) {
                return !this.showAddonDescriptionText(name);
            },

            editAddonDescription(name) {
                const key = addonKey(name);
                this.addonDescriptionsEditing[key] = true;
            },

            commitAddonDescription(name) {
                const key = addonKey(name);
                if (this.addonPricing[key]) {
                    this.addonPricing[key].description = String(
                        this.addonPricing[key].description ?? "",
                    ).trim();
                }
                this.addonDescriptionsCommitted[key] = true;
                this.addonDescriptionsEditing[key] = false;
            },

            get canContinue() {
                return true;
            },

            payload() {
                return {
                    experience: this.experience,
                    petSpecialties: this.petSpecialties,
                    specialtyOther: this.specialtyOtherTags.join(", "),
                    petSizes: this.petSizes,
                    customServices: this.customServices,
                    selectedServices: this.selectedServices,
                    customAddons: this.customAddons,
                    selectedAddons: this.selectedAddons,
                    customRules: this.customRules,
                    selectedRules: this.selectedRules,
                    ruleModes: this.ruleModes,
                    servicesPricing: this.servicesPricing,
                    addonPricing: this.addonPricing,
                };
            },

            resolveWire() {
                const root =
                    (this.$el && this.$el.closest("[wire\\:id]")) ||
                    document.querySelector(
                        ".business-verification-page [wire\\:id]",
                    ) ||
                    document.querySelector("[wire\\:id]");
                const id = root && root.getAttribute("wire:id");
                if (
                    id &&
                    typeof Livewire !== "undefined" &&
                    typeof Livewire.find === "function"
                ) {
                    const found = Livewire.find(id);
                    if (found) {
                        return found;
                    }
                }

                return this.$wire || null;
            },

            async submitForm() {
                if (!this.canContinue || this.submitting) {
                    return;
                }

                const wire = this.resolveWire();
                const callFn =
                    wire &&
                    (typeof wire.submitGroomerBusinessProfile === "function"
                        ? wire.submitGroomerBusinessProfile.bind(wire)
                        : typeof wire.call === "function"
                          ? (payload) =>
                                wire.call(
                                    "submitGroomerBusinessProfile",
                                    payload,
                                )
                          : typeof wire.$call === "function"
                            ? (payload) =>
                                  wire.$call(
                                      "submitGroomerBusinessProfile",
                                      payload,
                                  )
                            : null);

                if (!callFn) {
                    console.error(
                        "[business-verification] Unable to call submitGroomerBusinessProfile — Livewire component not found.",
                    );
                    return;
                }

                this.submitting = true;
                try {
                    await callFn(this.payload());
                } finally {
                    this.submitting = false;
                }
            },
        }));
    }
})();
