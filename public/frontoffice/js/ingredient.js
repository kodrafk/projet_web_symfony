/* ============================================================
   INGREDIENT PAGE — JavaScript
   ============================================================ */
(function () {
    'use strict';

    // ── Données vides (sera connecté à la BDD plus tard) ──
    var ingredients = [];

    // ── Constantes ──
    var CATEGORY_EMOJIS = {
        legumes: '🥬',
        fruits: '🍎',
        viandes_poissons: '🍖',
        prod_laitiers: '🥛',
        epicerie: '🧂',
        congeles: '🧊',
        boissons: '🥤',
        condiments: '🌶️'
    };

    var CATEGORY_LABELS = {
        legumes: 'Légumes',
        fruits: 'Fruits',
        viandes_poissons: 'Viandes & Poissons',
        prod_laitiers: 'Produits laitiers',
        epicerie: 'Épicerie',
        congeles: 'Congelés',
        boissons: 'Boissons',
        condiments: 'Condiments'
    };

    var ITEMS_PER_PAGE = 10;

    // ── DOM ──
    var modal          = document.getElementById('ingredient-modal');
    var modalTitle     = document.getElementById('modal-title');
    var modalClose     = document.getElementById('modal-close');
    var modalCancel    = document.getElementById('modal-cancel');
    var modalOverlay   = modal.querySelector('.modal-overlay');
    var ingredientForm = document.getElementById('ingredient-form');
    var ingredientsBody = document.getElementById('ingredients-body');
    var emptyState     = document.getElementById('empty-state');
    var searchInput    = document.getElementById('search-input');
    var categoryFilter = document.getElementById('category-filter');
    var sortBy         = document.getElementById('sort-by');
    var addButton      = document.getElementById('open-add-modal');
    var addFirstButton = document.getElementById('add-first-btn');
    var prevPageBtn    = document.getElementById('prev-page');
    var nextPageBtn    = document.getElementById('next-page');

    // ── State ──
    var currentPage = 1;
    var editingId   = null;

    // ── Helpers ──
    function escapeHtml(str) {
        var el = document.createElement('div');
        el.textContent = String(str);
        return el.innerHTML;
    }

    function calculateStatus(expiration) {
        if (!expiration) return 'good';
        var diff = Math.ceil((new Date(expiration) - new Date()) / 86400000);
        if (diff < 0)  return 'danger';
        if (diff <= 3) return 'danger';
        if (diff <= 7) return 'warning';
        return 'good';
    }

    function formatDate(str) {
        if (!str) return '—';
        return new Date(str).toLocaleDateString('fr-FR', {
            day: '2-digit', month: '2-digit', year: 'numeric'
        });
    }

    // ── Modal ──
    function openModal(edit, ingredient) {
        if (edit && ingredient) {
            modalTitle.textContent = "Modifier l'ingrédient";
            editingId = ingredient.id;
            document.getElementById('input-name').value       = ingredient.name;
            document.getElementById('input-category').value   = ingredient.category;
            document.getElementById('input-quantity').value    = ingredient.quantity;
            document.getElementById('input-unit').value        = ingredient.unit;
            document.getElementById('input-expiration').value  = ingredient.expiration || '';
            document.getElementById('input-notes').value       = ingredient.notes || '';
            document.getElementById('input-image').value       = ingredient.image || '';
        } else {
            modalTitle.textContent = 'Ajouter un ingrédient';
            editingId = null;
            ingredientForm.reset();
        }
        modal.setAttribute('aria-hidden', 'false');
        document.body.style.overflow = 'hidden';
    }

    function closeModal() {
        modal.setAttribute('aria-hidden', 'true');
        document.body.style.overflow = '';
        editingId = null;
        ingredientForm.reset();
    }

    // ── Stats ──
    function updateStats() {
        var total      = ingredients.length;
        var expiring   = 0;
        var catSet     = {};
        var expired    = 0;

        ingredients.forEach(function (i) {
            var s = calculateStatus(i.expiration);
            if (s === 'danger' || s === 'warning') expiring++;
            if (i.expiration && new Date(i.expiration) < new Date()) expired++;
            catSet[i.category] = true;
        });

        var catCount = Object.keys(catSet).length;
        var waste    = total ? Math.round(expired / total * 100) : 0;

        document.getElementById('stat-total-count').textContent      = total;
        document.getElementById('stat-expiring-count').textContent   = expiring;
        document.getElementById('stat-categories-count').textContent = catCount;
        document.getElementById('stat-waste-percent').textContent    = waste + '%';
    }

    // ── Render ──
    function displayIngredients() {
        var term     = searchInput.value.toLowerCase();
        var cat      = categoryFilter.value;
        var sortVal  = sortBy.value;

        // filter
        var filtered = ingredients.filter(function (ing) {
            var ok1 = ing.name.toLowerCase().indexOf(term) !== -1;
            var ok2 = !cat || ing.category === cat;
            return ok1 && ok2;
        });

        // sort
        filtered.sort(function (a, b) {
            switch (sortVal) {
                case 'name_asc':        return a.name.localeCompare(b.name);
                case 'name_desc':       return b.name.localeCompare(a.name);
                case 'expiration_asc':  return new Date(a.expiration || '9999-12-31') - new Date(b.expiration || '9999-12-31');
                case 'expiration_desc': return new Date(b.expiration || '9999-12-31') - new Date(a.expiration || '9999-12-31');
                case 'quantity_asc':    return a.quantity - b.quantity;
                case 'quantity_desc':   return b.quantity - a.quantity;
                default: return 0;
            }
        });

        // paginate
        var start     = (currentPage - 1) * ITEMS_PER_PAGE;
        var paginated = filtered.slice(start, start + ITEMS_PER_PAGE);

        // build rows
        ingredientsBody.innerHTML = '';

        if (paginated.length === 0) {
            emptyState.classList.add('show');
        } else {
            emptyState.classList.remove('show');

            paginated.forEach(function (ing) {
                var st       = calculateStatus(ing.expiration);
                var stText   = st === 'good' ? 'Bon' : st === 'warning' ? 'Bientôt' : 'Urgent';
                var stClass  = st === 'good' ? 'status-good' : st === 'warning' ? 'status-warning' : 'status-danger';
                var stIcon   = st === 'good' ? '✓' : st === 'warning' ? '!' : '✕';

                var tr = document.createElement('tr');
                tr.innerHTML =
                    '<td class="col-name">' +
                        '<div style="font-weight:600;color:#1b4332">' + escapeHtml(ing.name) + '</div>' +
                        (ing.notes ? '<div style="font-size:13px;color:#64748b;margin-top:4px">' + escapeHtml(ing.notes) + '</div>' : '') +
                    '</td>' +
                    '<td class="col-category"><div style="display:flex;align-items:center;gap:8px"><span style="font-size:20px">' +
                        (CATEGORY_EMOJIS[ing.category] || '') + '</span><span>' +
                        escapeHtml(CATEGORY_LABELS[ing.category] || ing.category) + '</span></div></td>' +
                    '<td class="col-quantity"><div style="font-weight:600">' + escapeHtml(ing.quantity) + ' ' + escapeHtml(ing.unit) + '</div></td>' +
                    '<td class="col-expiration">' + formatDate(ing.expiration) + '</td>' +
                    '<td class="col-status"><span class="status-badge ' + stClass + '">' + stIcon + ' ' + stText + '</span></td>' +
                    '<td class="col-actions"><div class="action-buttons">' +
                        '<button class="btn-icon btn-edit" data-id="' + ing.id + '" title="Modifier">' +
                            '<svg width="16" height="16" viewBox="0 0 24 24" fill="none"><path d="M11 4H4a2 2 0 00-2 2v14a2 2 0 002 2h14a2 2 0 002-2v-7" stroke="currentColor" stroke-width="1.5"/><path d="M18.5 2.5a2.12 2.12 0 013 3L12 15l-4 1 1-4 9.5-9.5z" stroke="currentColor" stroke-width="1.5"/></svg>' +
                        '</button>' +
                        '<button class="btn-icon btn-delete" data-id="' + ing.id + '" title="Supprimer">' +
                            '<svg width="16" height="16" viewBox="0 0 24 24" fill="none"><path d="M3 6h18M8 6V4a2 2 0 012-2h4a2 2 0 012 2v2m3 0v14a2 2 0 01-2 2H7a2 2 0 01-2-2V6h14zM10 11v6M14 11v6" stroke="currentColor" stroke-width="1.5"/></svg>' +
                        '</button>' +
                    '</div></td>';

                ingredientsBody.appendChild(tr);
            });
        }

        updatePagination(filtered.length);
    }

    // ── Pagination ──
    function updatePagination(totalItems) {
        var totalPages  = Math.ceil(totalItems / ITEMS_PER_PAGE) || 0;
        var pageNumbers = document.getElementById('page-numbers');

        prevPageBtn.disabled = (currentPage <= 1);
        nextPageBtn.disabled = (currentPage >= totalPages);

        var s = totalItems === 0 ? 0 : (currentPage - 1) * ITEMS_PER_PAGE + 1;
        var e = Math.min(currentPage * ITEMS_PER_PAGE, totalItems);

        document.getElementById('page-start').textContent  = s;
        document.getElementById('page-end').textContent    = e;
        document.getElementById('total-items').textContent = totalItems;

        pageNumbers.innerHTML = '';
        for (var i = 1; i <= totalPages; i++) {
            (function (pg) {
                var btn       = document.createElement('button');
                btn.className = 'page-number' + (pg === currentPage ? ' active' : '');
                btn.textContent = pg;
                btn.addEventListener('click', function () {
                    currentPage = pg;
                    displayIngredients();
                });
                pageNumbers.appendChild(btn);
            })(i);
        }
    }

    // ── Save ──
    function saveIngredient() {
        var obj = {
            id:         editingId || Date.now(),
            name:       document.getElementById('input-name').value.trim(),
            category:   document.getElementById('input-category').value,
            quantity:   parseFloat(document.getElementById('input-quantity').value) || 0,
            unit:       document.getElementById('input-unit').value,
            expiration: document.getElementById('input-expiration').value || null,
            notes:      document.getElementById('input-notes').value.trim(),
            image:      document.getElementById('input-image').value.trim()
        };

        if (editingId) {
            for (var i = 0; i < ingredients.length; i++) {
                if (ingredients[i].id === editingId) {
                    ingredients[i] = obj;
                    break;
                }
            }
        } else {
            ingredients.push(obj);
        }

        closeModal();
        updateStats();
        displayIngredients();
    }

    // ── Delete ──
    function deleteIngredient(id) {
        if (!confirm('Êtes-vous sûr de vouloir supprimer cet ingrédient ?')) return;
        ingredients = ingredients.filter(function (i) { return i.id !== id; });
        updateStats();
        displayIngredients();
    }

    // ── Event delegation on table ──
    ingredientsBody.addEventListener('click', function (e) {
        var editBtn   = e.target.closest('.btn-edit');
        var deleteBtn = e.target.closest('.btn-delete');

        if (editBtn) {
            var id = parseInt(editBtn.dataset.id, 10);
            var ing = null;
            for (var i = 0; i < ingredients.length; i++) {
                if (ingredients[i].id === id) { ing = ingredients[i]; break; }
            }
            if (ing) openModal(true, ing);
            return;
        }

        if (deleteBtn) {
            deleteIngredient(parseInt(deleteBtn.dataset.id, 10));
        }
    });

    // ── Events ──
    addButton.addEventListener('click', function ()     { openModal(false); });
    addFirstButton.addEventListener('click', function () { openModal(false); });
    modalClose.addEventListener('click', closeModal);
    modalCancel.addEventListener('click', closeModal);
    modalOverlay.addEventListener('click', closeModal);

    document.addEventListener('keydown', function (e) {
        if (e.key === 'Escape') closeModal();
    });

    ingredientForm.addEventListener('submit', function (e) {
        e.preventDefault();
        saveIngredient();
    });

    searchInput.addEventListener('input', function ()     { currentPage = 1; displayIngredients(); });
    categoryFilter.addEventListener('change', function () { currentPage = 1; displayIngredients(); });
    sortBy.addEventListener('change', function ()         { currentPage = 1; displayIngredients(); });

    prevPageBtn.addEventListener('click', function () {
        if (currentPage > 1) { currentPage--; displayIngredients(); }
    });

    nextPageBtn.addEventListener('click', function () {
        var tp = Math.ceil(ingredients.length / ITEMS_PER_PAGE);
        if (currentPage < tp) { currentPage++; displayIngredients(); }
    });

    // ── Init ──
    updateStats();
    displayIngredients();

})();