const DEFAULT_PER_PAGE = 20;

let authToken = localStorage.getItem('authToken');
let currentPage = 1;
let currentPerPage = DEFAULT_PER_PAGE;

async function handleLogin(e) {
    e.preventDefault();

    const username = document.getElementById('username').value;
    const password = document.getElementById('password').value;
    const messageDiv = document.getElementById('loginMessage');
    const tokenDiv = document.getElementById('tokenDisplay');

    setMessage(messageDiv, 'loading', 'Login in corso...');

    try {
        const data = await apiLogin(username, password);

        if (data.success && data.token) {
            authToken = data.token;
            localStorage.setItem('authToken', authToken);

            setMessage(messageDiv, 'success', 'Login effettuato con successo!');
            tokenDiv.textContent = `Token: ${authToken}`;
            tokenDiv.classList.remove('hidden');

            setTimeout(() => {
                showBreweriesSection();
            }, 1000);
        } else {
            setMessage(messageDiv, 'error', data.message || 'Errore durante il login');
            tokenDiv.classList.add('hidden');
        }
    } catch (error) {
        setMessage(messageDiv, 'error', `Errore di connessione: ${error.message}`);
        tokenDiv.classList.add('hidden');
    }
}

async function logout() {
    if (!authToken) return;

    try {
        await apiLogout();
    } catch (error) {
        console.error('Logout error:', error);
    }

    authToken = null;
    localStorage.removeItem('authToken');
    document.getElementById('loginSection').style.display = 'block';
    document.getElementById('breweriesSection').style.display = 'none';
    document.getElementById('tokenDisplay').classList.add('hidden');
}

async function apiLogin(username, password) {
    const response = await fetch('/api/login', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'Accept': 'application/json',
        },
        body: JSON.stringify({ username, password }),
    });
    return response.json();
}

async function apiLogout() {
    await fetch('/api/logout', {
        method: 'POST',
        headers: {
            'Authorization': `Bearer ${authToken}`,
            'Accept': 'application/json',
        },
    });
}

async function fetchBreweries(page = 1) {
    const response = await fetch(`/api/breweries?page=${page}&per_page=${currentPerPage}`, {
        method: 'GET',
        headers: {
            'Authorization': `Bearer ${authToken}`,
            'Accept': 'application/json',
        },
    });
    return response.json();
}

function setMessage(container, type, text) {
    container.innerHTML = `<div class="${type}">${text}</div>`;
}

function showBreweriesSection() {
    document.getElementById('loginSection').style.display = 'none';
    document.getElementById('breweriesSection').style.display = 'block';
}

function buildPaginationHTML(page, from, to, total, isLastPage, perPage) {
    const safePerPage = perPage ?? DEFAULT_PER_PAGE;
    const totalText = total !== null ? total : '…';
    const prevDisabled = page <= 1;
    const nextDisabled = isLastPage;
    const lastPage = total !== null ? Math.ceil(total / safePerPage) : null;

    let pages = [];
    if (lastPage !== null && lastPage <= 10) {
        for (let i = 1; i <= lastPage; i++) pages.push(i);
    } else {
        pages.push(1);
        const start = Math.max(2, page - 2);
        const end = lastPage !== null ? Math.min(page + 2, lastPage) : page + 2;
        if (start > 2) pages.push('…');
        for (let i = start; i <= end; i++) if (i !== 1) pages.push(i);
        if (lastPage !== null && end < lastPage - 1) pages.push('…');
        if (lastPage !== null && lastPage > 1 && end < lastPage) pages.push(lastPage);
    }

    const prevClick = prevDisabled ? '' : ` data-page="${page - 1}"`;
    const nextClick = nextDisabled ? '' : ` data-page="${page + 1}"`;
    const linkClass = 'relative inline-flex items-center px-4 py-2 text-sm font-semibold text-gray-900 border border-gray-300 bg-white hover:bg-gray-50 focus:z-20 focus:outline-offset-0 cursor-pointer pagination-page';
    const currentClass = 'relative z-10 inline-flex items-center bg-indigo-600 px-4 py-2 text-sm font-semibold text-white border border-indigo-600 focus:z-20 focus:outline-2 focus:outline-offset-2 focus:outline-indigo-600 cursor-pointer pagination-page';
    const arrowClass = 'relative inline-flex items-center px-2 py-2 text-gray-400 border border-gray-300 bg-white hover:bg-gray-50 focus:z-20 focus:outline-offset-0 cursor-pointer pagination-nav';
    const ellipsisClass = 'relative inline-flex items-center px-4 py-2 text-sm font-semibold text-gray-700 border border-gray-300 bg-white focus:outline-offset-0';

    const pageLinks = pages.map((p) => {
        if (p === '…') return `<span class="${ellipsisClass}">…</span>`;
        const isCurrent = p === page;
        return `<button type="button" data-page="${p}" class="${isCurrent ? currentClass : linkClass}">${p}</button>`;
    }).join('');

    return `
<div class="flex items-center justify-between border-t border-gray-200 bg-white px-4 py-3 sm:px-6">
  <div class="flex flex-1 justify-between sm:hidden">
    <button type="button" ${prevDisabled ? 'disabled' : ''}${prevClick} class="relative inline-flex items-center rounded-md border border-gray-300 bg-white px-4 py-2 text-sm font-medium text-gray-700 hover:bg-gray-50 disabled:opacity-50 disabled:cursor-not-allowed pagination-nav">Precedente</button>
    <button type="button" ${nextDisabled ? 'disabled' : ''}${nextClick} class="relative ml-3 inline-flex items-center rounded-md border border-gray-300 bg-white px-4 py-2 text-sm font-medium text-gray-700 hover:bg-gray-50 disabled:opacity-50 disabled:cursor-not-allowed pagination-nav">Successiva</button>
  </div>
  <div class="hidden sm:flex sm:flex-1 sm:items-center sm:justify-between">
    <div>
      <p class="text-sm text-gray-700">
        Risultati da <span class="font-medium">${from}</span> a <span class="font-medium">${to}</span> di <span class="font-medium">${totalText}</span>
      </p>
    </div>
    <div>
      <nav aria-label="Paginazione" class="isolate inline-flex -space-x-px rounded-md shadow-sm">
        <button type="button" ${prevDisabled ? 'disabled' : ''}${prevClick} class="relative inline-flex items-center rounded-l-md ${arrowClass} disabled:opacity-50 disabled:cursor-not-allowed">
          <span class="sr-only">Precedente</span>
          <svg class="w-5 h-5" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true"><path fill-rule="evenodd" d="M11.78 5.22a.75.75 0 0 1 0 1.06L8.06 10l3.72 3.72a.75.75 0 1 1-1.06 1.06l-4.25-4.25a.75.75 0 0 1 0-1.06l4.25-4.25a.75.75 0 0 1 1.06 0Z" clip-rule="evenodd" /></svg>
        </button>
        ${pageLinks}
        <button type="button" ${nextDisabled ? 'disabled' : ''}${nextClick} class="relative inline-flex items-center rounded-r-md ${arrowClass} disabled:opacity-50 disabled:cursor-not-allowed">
          <span class="sr-only">Successiva</span>
          <svg class="w-5 h-5" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true"><path fill-rule="evenodd" d="M8.22 5.22a.75.75 0 0 1 1.06 0l4.25 4.25a.75.75 0 0 1 0 1.06l-4.25 4.25a.75.75 0 0 1-1.06-1.06L11.94 10 8.22 6.28a.75.75 0 0 1 0-1.06Z" clip-rule="evenodd" /></svg>
        </button>
      </nav>
    </div>
  </div>
</div>`;
}

async function loadBreweries(page = 1) {
    if (!authToken) {
        alert('Devi effettuare il login prima');
        return;
    }

    currentPage = page;
    const messageDiv = document.getElementById('breweriesMessage');
    const listDiv = document.getElementById('breweriesList');
    const paginationDiv = document.getElementById('pagination');

    setMessage(messageDiv, 'loading', 'Caricamento breweries...');
    listDiv.innerHTML = '';
    paginationDiv.innerHTML = '';

    try {
        const data = await fetchBreweries(page);

        if (data.success && data.data) {
            messageDiv.innerHTML = '';

            if (data.meta && typeof data.meta.per_page === 'number' && data.meta.per_page > 0) {
                currentPerPage = data.meta.per_page;
            }

            const perPage = currentPerPage;
            const from = (page - 1) * perPage + 1;
            const to = (page - 1) * perPage + data.data.length;
            const isLastPage = data.data.length < perPage;
            const total = isLastPage ? to : null;

            if (data.data.length === 0) {
                listDiv.innerHTML = '<div class="error">Nessuna brewery trovata</div>';
            } else {
                listDiv.innerHTML = data.data.map((brewery) => `
                    <div class="brewery-card">
                        <div class="brewery-name">${brewery.name || 'N/A'}</div>
                        <div class="brewery-info"><strong>Type:</strong> ${brewery.brewery_type || 'N/A'}</div>
                        <div class="brewery-info"><strong>City:</strong> ${brewery.city || 'N/A'}</div>
                        <div class="brewery-info"><strong>State:</strong> ${brewery.state || 'N/A'}</div>
                        <div class="brewery-info"><strong>Country:</strong> ${brewery.country || 'N/A'}</div>
                        ${brewery.website_url ? `<div class="brewery-info"><a href="${brewery.website_url}" target="_blank" rel="noopener noreferrer" class="text-indigo-600 hover:text-indigo-500 hover:underline font-medium">Website</a></div>` : ''}
                    </div>
                `).join('');
            }

            paginationDiv.innerHTML = buildPaginationHTML(page, from, to, total, isLastPage, perPage);
        } else {
            setMessage(messageDiv, 'error', data.message || 'Errore nel caricamento delle breweries');
        }
    } catch (error) {
        setMessage(messageDiv, 'error', `Errore di connessione: ${error.message}`);
    }
}

function onPaginationClick(e) {
    const target = e.target.closest('[data-page]');
    if (!target || target.disabled) return;
    const page = parseInt(target.dataset.page, 10);
    if (!Number.isNaN(page)) loadBreweries(page);
}

function init() {
    if (authToken) {
        document.getElementById('loginSection').style.display = 'none';
        document.getElementById('breweriesSection').style.display = 'block';
    }

    document.getElementById('loginForm').addEventListener('submit', handleLogin);
    document.getElementById('btnLoadBreweries').addEventListener('click', () => loadBreweries(1));
    document.getElementById('btnLogout').addEventListener('click', logout);
    document.getElementById('pagination').addEventListener('click', onPaginationClick);
}

if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', init);
} else {
    init();
}
