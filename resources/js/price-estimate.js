// Satu pintu untuk meminta perkiraan harga. Rumusnya hanya ada di server.
export const ESTIMATE_FAILED = 'Perkiraan belum bisa dihitung. Form tetap bisa dikirim.';

export async function fetchEstimate(url, lines, signal) {
    const query = new URLSearchParams();

    lines.forEach((line, index) => {
        query.set(`lines[${index}][product_id]`, line.product_id);
        query.set(`lines[${index}][quantity]`, line.quantity);
    });

    const response = await fetch(`${url}?${query}`, { signal, headers: { Accept: 'application/json' } });
    const data = await response.json();

    return response.ok
        ? { ok: true, total: data.formatted, lines: data.lines }
        : { ok: false, message: Object.values(data.errors ?? {})[0]?.[0] ?? ESTIMATE_FAILED };
}
