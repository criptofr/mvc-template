/* Helper functions */

export async function fetchData(url, params, method = 'POST') {
    const response = await fetch(url, {
        method: method,
        headers: {
            'Content-Type': 'application/x-www-form-urlencoded',
        },
        body: params
    });

    return await response.json();
}

export function formatDate(dateString) {
    const options = { weekday: 'short', year: 'numeric', month: 'short', day: 'numeric' };
    return new Date(dateString).toLocaleDateString(undefined, options);
}

export function uCaseFirst(word) {
    return word.charAt(0).toUpperCase() + word.slice(1).toLowerCase();
}