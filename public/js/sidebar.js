function openNav() {
    document.getElementById("mySidebar").style.width = "200px";
}

function closeNav() {
    document.getElementById("mySidebar").style.width = "0";
}

/*
 * Catalog page: "Solar Panel System Company" filter.
 * Builds the list of companies from the catalog itself, so it always shows the companies
 * that are really in the database (no hard-coded names), and makes the button open and close it.
 * Runs only on pages that have the company filter (.company and .com2).
 */
(function () {
    var STORAGE_KEY = 'spdssCompanies';

    // Every company name in the catalog table, including rows on other DataTables pages.
    function companiesInTable() {
        var names = [];

        if (window.jQuery && jQuery.fn.dataTable && jQuery.fn.dataTable.isDataTable('#catalogTable')) {
            // DataTables only keeps the current page in the HTML, so ask it for the whole column.
            names = jQuery('#catalogTable').DataTable().column(2).data().toArray();
        } else {
            var table = document.getElementById('catalogTable');
            if (table && table.tBodies[0]) {
                Array.prototype.forEach.call(table.tBodies[0].rows, function (row) {
                    if (row.cells[2]) { names.push(row.cells[2].textContent); }
                });
            }
        }

        // DataTables gives each cell as HTML (for example "&amp;" for "&"); turn it back into plain text.
        // DOMParser builds a separate, inert document, so nothing in the text can run.
        var parser = new DOMParser();
        return names.map(function (n) {
                        return parser.parseFromString(String(n), 'text/html').body.textContent.trim();
                    })
                    .filter(function (n) { return n !== ''; });
    }

    // On a filtered page the table only shows one company, so also remember the full list
    // from the last time the whole catalog was shown (this browser tab only).
    function rememberedCompanies() {
        try { return JSON.parse(sessionStorage.getItem(STORAGE_KEY)) || []; } catch (e) { return []; }
    }

    function remember(list) {
        try { sessionStorage.setItem(STORAGE_KEY, JSON.stringify(list)); } catch (e) { /* storage blocked: skip */ }
    }

    function buildCompanyFilter() {
        var button = document.querySelector('.company');
        var list = document.querySelector('.com2');
        if (!button || !list) { return; }

        var onFullCatalog = !/\/catalog\/filter\//.test(window.location.pathname);
        var current = companiesInTable();
        var all = onFullCatalog ? current : rememberedCompanies().concat(current);

        // unique names, A to Z
        var unique = all.filter(function (name, i) { return all.indexOf(name) === i; })
                        .sort(function (a, b) { return a.localeCompare(b); });
        remember(unique);

        // same address the old hard-coded links used: /catalog/filter/company/{name}
        var path = window.location.pathname;
        var base = /\/catalog(\/.*)?$/.test(path)
            ? path.replace(/\/catalog(\/.*)?$/, '/catalog/filter/company/')
            : '/catalog/filter/company/';

        list.innerHTML = '';
        if (unique.length === 0) {
            list.textContent = 'No companies in the catalog yet.';
        }
        unique.forEach(function (name) {
            var link = document.createElement('a');
            link.href = base + encodeURIComponent(name);
            link.textContent = name;            // textContent: names are shown as plain text, never as HTML
            list.appendChild(link);
        });

        // open and close the list when the button is clicked
        button.addEventListener('click', function () {
            list.classList.toggle('hide');
        });
    }

    // "load" runs after the page's own scripts, so DataTables is ready by then
    window.addEventListener('load', buildCompanyFilter);
})();