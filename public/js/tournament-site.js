const tournamentGrid = document.querySelector('#tournament-grid');
const resultsMessage = document.querySelector('#results-message');
const resultsCount = document.querySelector('#results-count');
const searchInput = document.querySelector('#tournament-search');
const gameFilter = document.querySelector('#game-filter');
const retryButton = document.querySelector('#retry-button');
const tournamentStat = document.querySelector('#tournament-stat');
const gameStat = document.querySelector('#game-stat');

let tournaments = [];
let currentTotal = 0;

function makeElement(tag, className, text) {
    const element = document.createElement(tag);

    if (className) {
        element.className = className;
    }

    if (text !== undefined) {
        element.textContent = text;
    }

    return element;
}

function formatDate(value) {
    if (!value) {
        return 'Date to be announced';
    }

    const date = new Date(`${value}T00:00:00`);

    if (Number.isNaN(date.getTime())) {
        return 'Date to be announced';
    }

    return new Intl.DateTimeFormat(undefined, {
        month: 'short',
        day: 'numeric',
        year: 'numeric',
    }).format(date);
}

function formatPrize(value) {
    const amount = Number(value);

    if (!Number.isFinite(amount)) {
        return 'Prize TBA';
    }

    return new Intl.NumberFormat(undefined, {
        style: 'currency',
        currency: 'USD',
        maximumFractionDigits: 0,
    }).format(amount);
}

function createDetail(label, value) {
    const detail = makeElement('div', 'event-detail');
    detail.append(
        makeElement('span', 'event-detail-label', label),
        makeElement('span', 'event-detail-value', value),
    );

    return detail;
}

function createTournamentCard(tournament) {
    const card = makeElement('article', 'event-card');
    const top = makeElement('div', 'event-card-top');
    const gameTag = makeElement('span', 'game-tag', tournament.game?.name ?? 'Esports');
    const formatTag = makeElement('span', 'format-tag', tournament.is_online ? 'Online' : 'LAN event');
    const title = makeElement('h3', '', tournament.title ?? 'Untitled tournament');
    const description = makeElement(
        'p',
        'event-description',
        tournament.description ?? 'Tournament details coming soon.',
    );
    const details = makeElement('div', 'event-details');
    const bottom = makeElement('div', 'event-card-bottom');
    const organizer = makeElement('span', 'event-organizer', `Hosted by ${tournament.organizer ?? 'Community'}`);
    const regions = makeElement('div', 'event-regions');

    top.append(gameTag, formatTag);
    details.append(
        createDetail('Prize pool', formatPrize(tournament.prize_pool)),
        createDetail('Starts', formatDate(tournament.starts_at)),
        createDetail('Teams', `${tournament.max_teams ?? '—'} max`),
        createDetail('Register by', formatDate(tournament.registration_deadline)),
    );

    for (const region of (tournament.regions ?? []).slice(0, 2)) {
        regions.append(makeElement('span', 'region-tag', region.name));
    }

    if ((tournament.regions ?? []).length > 2) {
        regions.append(makeElement('span', 'region-tag', `+${tournament.regions.length - 2}`));
    }

    bottom.append(organizer, regions);
    card.append(top, title, description, details, bottom);

    return card;
}

function renderTournaments() {
    const query = searchInput.value.trim().toLocaleLowerCase();
    const visibleTournaments = tournaments.filter((tournament) => {
        const searchableText = [
            tournament.title,
            tournament.description,
            tournament.organizer,
            tournament.game?.name,
            ...(tournament.regions ?? []).map((region) => region.name),
        ].filter(Boolean).join(' ').toLocaleLowerCase();

        return searchableText.includes(query);
    });

    tournamentGrid.replaceChildren(...visibleTournaments.map(createTournamentCard));
    resultsCount.textContent = query
        ? `${visibleTournaments.length} of ${currentTotal} events`
        : `${currentTotal} ${currentTotal === 1 ? 'event' : 'events'}`;

    if (visibleTournaments.length === 0) {
        resultsMessage.textContent = tournaments.length === 0
            ? 'No tournaments are listed for this game yet. Try another game.'
            : 'No events match that search. Try another title or region.';
        resultsMessage.dataset.state = 'empty';
        resultsMessage.hidden = false;
        return;
    }

    resultsMessage.hidden = true;
}

async function getJson(url) {
    const response = await fetch(url, {
        headers: { Accept: 'application/json' },
    });

    if (!response.ok) {
        throw new Error(`Request failed with status ${response.status}`);
    }

    return response.json();
}

async function loadTournaments() {
    const params = new URLSearchParams({ per_page: '50' });

    if (gameFilter.value) {
        params.set('game', gameFilter.value);
    }

    resultsMessage.textContent = 'Finding tournaments...';
    resultsMessage.dataset.state = 'loading';
    resultsMessage.hidden = false;
    retryButton.hidden = true;
    tournamentGrid.replaceChildren();

    try {
        const payload = await getJson(`/api/tournaments?${params.toString()}`);
        tournaments = payload.data ?? [];
        currentTotal = payload.meta?.total ?? tournaments.length;
        renderTournaments();
    } catch {
        tournaments = [];
        currentTotal = 0;
        resultsCount.textContent = '';
        resultsMessage.textContent = 'We could not load tournaments. Check your connection and try again.';
        resultsMessage.dataset.state = 'error';
        resultsMessage.hidden = false;
        retryButton.hidden = false;
    }
}

async function startTournamentSite() {
    try {
        const payload = await getJson('/api/games');
        const games = payload.data ?? [];

        gameStat.textContent = String(games.length);
        tournamentStat.textContent = String(
            games.reduce((total, game) => total + Number(game.tournaments_count ?? 0), 0),
        );

        const allGamesOption = makeElement('option', '', 'All games');
        allGamesOption.value = '';
        gameFilter.replaceChildren(allGamesOption);

        for (const game of games) {
            const option = makeElement('option', '', game.name);
            option.value = game.slug;
            gameFilter.append(option);
        }

        await loadTournaments();
    } catch {
        resultsMessage.textContent = 'We could not connect to the tournament service. Please try again.';
        resultsMessage.dataset.state = 'error';
        resultsMessage.hidden = false;
        retryButton.hidden = false;
    }
}

searchInput.addEventListener('input', renderTournaments);
gameFilter.addEventListener('change', loadTournaments);
retryButton.addEventListener('click', startTournamentSite);

startTournamentSite();
