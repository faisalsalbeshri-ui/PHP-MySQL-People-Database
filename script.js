const form = document.getElementById('personForm');
const tableBody = document.getElementById('peopleTableBody');
const message = document.getElementById('message');

function showMessage(text, type = '') {
    message.textContent = text;
    message.className = `message ${type}`.trim();
}

function escapeHtml(value) {
    return String(value)
        .replaceAll('&', '&amp;')
        .replaceAll('<', '&lt;')
        .replaceAll('>', '&gt;')
        .replaceAll('"', '&quot;')
        .replaceAll("'", '&#039;');
}

function personRow(person) {
    return `
        <tr data-id="${person.id}">
            <td>${person.id}</td>
            <td>${escapeHtml(person.name)}</td>
            <td>${person.age}</td>
            <td class="status-cell">${person.status}</td>
            <td><button class="toggle-button" type="button" data-id="${person.id}">Toggle</button></td>
        </tr>
    `;
}

async function loadPeople() {
    try {
        const response = await fetch('api.php?action=list', { cache: 'no-store' });
        const data = await response.json();

        if (!response.ok || !data.success) {
            throw new Error(data.message || 'Unable to load records.');
        }

        tableBody.innerHTML = data.people.length
            ? data.people.map(personRow).join('')
            : '<tr><td colspan="5">No records yet.</td></tr>';
    } catch (error) {
        tableBody.innerHTML = '<tr><td colspan="5">Could not load records.</td></tr>';
        showMessage(error.message, 'error');
    }
}

form.addEventListener('submit', async (event) => {
    event.preventDefault();

    const submitButton = form.querySelector('button[type="submit"]');
    const name = document.getElementById('name').value.trim();
    const age = Number(document.getElementById('age').value);

    submitButton.disabled = true;
    showMessage('Saving...');

    try {
        const response = await fetch('api.php?action=add', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({ name, age })
        });
        const data = await response.json();

        if (!response.ok || !data.success) {
            throw new Error(data.message || 'Unable to add the record.');
        }

        const emptyRow = tableBody.querySelector('td[colspan="5"]');
        if (emptyRow) tableBody.innerHTML = '';
        tableBody.insertAdjacentHTML('afterbegin', personRow(data.person));
        form.reset();
        showMessage(data.message, 'success');
    } catch (error) {
        showMessage(error.message, 'error');
    } finally {
        submitButton.disabled = false;
    }
});

tableBody.addEventListener('click', async (event) => {
    const button = event.target.closest('.toggle-button');
    if (!button) return;

    const id = Number(button.dataset.id);
    button.disabled = true;

    try {
        const response = await fetch('api.php?action=toggle', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({ id })
        });
        const data = await response.json();

        if (!response.ok || !data.success) {
            throw new Error(data.message || 'Unable to update the status.');
        }

        const row = tableBody.querySelector(`tr[data-id="${id}"]`);
        row.querySelector('.status-cell').textContent = data.status;
        showMessage(data.message, 'success');
    } catch (error) {
        showMessage(error.message, 'error');
    } finally {
        button.disabled = false;
    }
});

loadPeople();
