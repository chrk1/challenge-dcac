
const API_URL = 'http://localhost:5001';

async function checkApi() {
    const status = document.getElementById('status');

    status.textContent = 'Consultando API...';

    try {
        const response = await fetch(`${API_URL}/api/health`);

        const data = await response.json();

        if (!response.ok) {
            throw new Error(data.error || 'API error');
        }

        status.textContent =
            `API: ${data.status} | MySQL: ${data.database}`;

    } catch (error) {
        status.textContent = `Error: ${error.message}`;
    }
}

document
    .getElementById('check-api')
    .addEventListener('click', checkApi);

checkApi();
