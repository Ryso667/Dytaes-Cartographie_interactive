// Recherche temps réel et filtrage de marqueurs par mots-clés
// Compatible avec index (displayCoordinatesArray) et admin (displayCoordinatesOnMap)

(function() {
    // État sélectionné
    const selected = {
        structure: new Set(),
        localite: new Set(),
    };

    // Détecter le renderer disponible
    function getRenderer() {
        if (typeof displayCoordinatesOnMap === 'function') {
            return displayCoordinatesOnMap; // admin.php
        }
        if (typeof displayCoordinatesArray === 'function') {
            return displayCoordinatesArray; // index.html via markers.js
        }
        return null;
    }

    function normalizeText(value) {
        if (value === null || value === undefined) return '';
        try {
            return String(value).toLowerCase();
        } catch (e) {
            return '';
        }
    }

    function featureMatchesKeywords(coord, tokens) {
        if (!coord) return false;
        const props = coord.properties || {};
        const haystackParts = [];
        Object.keys(props).forEach(k => { haystackParts.push(normalizeText(props[k])); });
        haystackParts.push(normalizeText(coord.latitude));
        haystackParts.push(normalizeText(coord.longitude));
        const haystack = haystackParts.join(' ');
        return tokens.some(t => haystack.includes(t));
    }

    function matchesSelectedFilters(coord) {
        const props = coord.properties || {};
        // Structure
        if (selected.structure.size > 0) {
            const v = normalizeText(props.type_structure || props['Type de structure']);
            if (!Array.from(selected.structure).some(s => v.includes(normalizeText(s)))) return false;
        }
        // Localité (peut contenir plusieurs valeurs séparées)
        if (selected.localite.size > 0) {
            const v = normalizeText(props.localites_intervention || props["Localités d'intervention"]);
            if (!Array.from(selected.localite).some(s => v.includes(normalizeText(s)))) return false;
        }
        return true;
    }

    function filterData(allData, query) {
        if (!Array.isArray(allData)) return [];
        const q = normalizeText(query).trim();
        const tokens = q === '' ? [] : q.split(/\s+/).filter(Boolean);
        return allData.filter(c => {
            const kwOk = tokens.length === 0 || featureMatchesKeywords(c, tokens);
            if (!kwOk) return false;
            return matchesSelectedFilters(c);
        });
    }

    function setNoResultsVisible(visible) {
        const el = document.getElementById('no-results-message');
        if (!el) return;
        if (visible) el.classList.remove('hidden'); else el.classList.add('hidden');
    }

    function applyFilter(query) {
        const renderer = getRenderer();
        if (!renderer) return;
        const all = Array.isArray(window.allFeatures) ? window.allFeatures : [];
        const filtered = filterData(all, query);
        renderer(filtered);
        setNoResultsVisible(filtered.length === 0);
    }

    function wireSearch() {
        const input = document.getElementById('search-bar');
        const btn = document.getElementById('search-btn');
        if (!input) return;
        input.addEventListener('input', function() { applyFilter(input.value); });
        if (btn) btn.addEventListener('click', function() { applyFilter(input.value); });
        window.applyKeywordFilter = applyFilter;
        window.clearKeywordFilter = function() { input.value = ''; applyFilter(''); };
    }

    // Crée un chip stylé pour une valeur de filtre
    function createFilterChip(type, value) {
        const label = document.createElement('label');
        // État non sélectionné (palette bleue par défaut)
        label.className = 'inline-flex items-center gap-2 rounded-full border px-3 py-1 text-sm cursor-pointer transition-colors bg-white border-gray-300 text-gray-700 hover:bg-gray-50 hover:border-blue-400';

        const input = document.createElement('input');
        input.type = 'checkbox';
        input.className = 'hidden';
        input.dataset.type = type;
        input.dataset.value = value;

        const dot = document.createElement('span');
        dot.className = 'w-2 h-2 rounded-full bg-gray-300';

        const text = document.createElement('span');
        text.textContent = value;

        function setSelectedStyles(checked) {
            if (checked) {
                // État sélectionné (palette bleue)
                label.className = 'inline-flex items-center gap-2 rounded-full border px-3 py-1 text-sm cursor-pointer transition-colors text-white shadow bg-blue-600 border-blue-600';
                dot.className = 'w-2 h-2 rounded-full bg-white/90';
            } else {
                label.className = 'inline-flex items-center gap-2 rounded-full border px-3 py-1 text-sm cursor-pointer transition-colors bg-white border-gray-300 text-gray-700 hover:bg-gray-50 hover:border-blue-400';
                dot.className = 'w-2 h-2 rounded-full bg-gray-300';
            }
        }

        input.addEventListener('change', function() {
            const set = selected[type];
            if (this.checked) set.add(value); else set.delete(value);
            setSelectedStyles(this.checked);
            const qEl = document.getElementById('search-bar');
            applyFilter(qEl ? qEl.value : '');
        });

        label.appendChild(input);
        label.appendChild(dot);
        label.appendChild(text);
        return { label, input, setSelectedStyles };
    }

    // Rendu des filtres dynamiques
    function renderDynamicFilters(filters) {
        const container = document.getElementById('dynamic-filters');
        if (!container) return;
        container.innerHTML = '';

        const groups = { structure: [], localite: [] };
        (filters || []).forEach(f => { if (f.type === 'structure') groups.structure.push(f); else if (f.type === 'localite') groups.localite.push(f); });

        function renderGroup(title, emoji, type, list) {
            if (list.length === 0) return;
            const group = document.createElement('div');
            group.className = 'w-full bg-white border border-gray-200 rounded-xl p-3 shadow-sm';

            const header = document.createElement('div');
            header.className = 'flex items-center gap-2 text-gray-700 font-semibold mb-2';
            header.innerHTML = `<span>${emoji}</span><span>${title}</span>`;
            group.appendChild(header);

            const wrap = document.createElement('div');
            wrap.className = 'flex flex-wrap gap-2';
            list.forEach(f => {
                (f.valeurs || []).forEach(val => {
                    const chip = createFilterChip(type, val);
                    wrap.appendChild(chip.label);
                });
            });
            group.appendChild(wrap);
            container.appendChild(group);
        }

        renderGroup('Filtrer par type de structure', '🏛️', 'structure', groups.structure);
        renderGroup("Filtrer par localités d'intervention", '📍', 'localite', groups.localite);
    }

    function fetchAndRenderFilters() {
        fetch('get_filters.php')
            .then(r => r.json())
            .then(filters => { if (Array.isArray(filters)) renderDynamicFilters(filters); })
            .catch(() => {});
    }

    // Synchroniser sur mise à jour admin
    window.addEventListener('storage', function(e) {
        if (e.key === 'filtersVersion') {
            fetchAndRenderFilters();
            const qEl = document.getElementById('search-bar');
            applyFilter(qEl ? qEl.value : '');
        }
    });

    document.addEventListener('DOMContentLoaded', function() {
        wireSearch();
        fetchAndRenderFilters();
        const input = document.getElementById('search-bar');
        if (input) applyFilter(input.value);
    });
})();