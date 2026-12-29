// Pita kain di landing page: keluar dari lipatan, melewati tiap langkah, lalu menyatu dengan bagian harga.
const story = document.querySelector('.cerita');
const path = document.querySelector('#pita-kain path');
const hero = story.querySelector('.pembuka');
const fold = story.querySelector('.lipatan-besar');
const title = story.querySelector('.cara > h2');
const list = story.querySelector('.langkah');
const steps = [...list.children];
const reducedMotion = matchMedia('(prefers-reduced-motion: reduce)');
const SAMPLES = 240;

let heights = [];
let total = 0;
let shown = null;
let frame = 0;

const middle = (a, b) => (a + b) / 2;

function corners() {
    const box = story.getBoundingClientRect();
    const place = (element) => {
        const rect = element.getBoundingClientRect();

        return { left: rect.left - box.left, right: rect.right - box.left, top: rect.top - box.top, bottom: rect.bottom - box.top };
    };
    const small = matchMedia('(max-width: 47.99rem)').matches;
    const cloth = place(fold);
    const area = place(list);
    const thickness = (cloth.bottom - cloth.top) * 0.075;
    const startX = cloth.left + (cloth.right - cloth.left) * 0.46;
    const startY = middle(cloth.top, cloth.bottom);
    const left = area.left + thickness / 2;
    const right = area.right - thickness / 2;
    const points = [[box.width + 60, startY], [startX, startY]];

    if (small) {
        const turn = middle(place(hero).bottom, place(title).top);
        points.push([startX, turn], [left, turn], [left, box.height + 40]);
    } else {
        const rows = steps.map(place);
        const turn = middle(place(title).bottom, rows[0].top);
        points.push([startX, turn], [right, turn]);

        rows.slice(0, -1).forEach((row, index) => {
            const gap = middle(row.bottom, rows[index + 1].top);
            points.push(index % 2 ? [left, gap] : [right, gap], index % 2 ? [right, gap] : [left, gap]);
        });

        const last = rows.at(-1).bottom;
        const end = last + (box.height - last) * 0.45;
        const lane = rows.length % 2 ? right : left;
        points.push([lane, end], [box.width / 2, end], [box.width / 2, box.height + 60]);
    }

    return { points, thickness, radius: small ? 28 : 72 };
}

function outline(points, radius) {
    let line = `M${points[0]}`;

    for (let index = 1; index < points.length - 1; index++) {
        const [before, corner, after] = points.slice(index - 1, index + 2);
        const lengthIn = Math.hypot(corner[0] - before[0], corner[1] - before[1]);
        const lengthOut = Math.hypot(after[0] - corner[0], after[1] - corner[1]);

        if (lengthIn && lengthOut) {
            const bend = Math.min(radius, lengthIn / 2, lengthOut / 2);
            const toward = (point, length) => corner.map((value, axis) => value + ((point[axis] - value) * bend) / length);
            line += `L${toward(before, lengthIn)}Q${corner} ${toward(after, lengthOut)}`;
        }
    }

    return `${line}L${points.at(-1)}`;
}

function draw() {
    const { points, thickness, radius } = corners();
    path.setAttribute('d', outline(points, radius));
    path.style.strokeWidth = thickness;
    total = path.getTotalLength();
    heights = Array.from({ length: SAMPLES + 1 }, (_, index) => path.getPointAtLength((total * index) / SAMPLES).y);
    path.style.strokeDasharray = `${total} ${total + 200}`;
    shown ??= points[0][0] - points[1][0] - radius;
    paint();
    story.classList.add('tergambar');
    follow();
}

function paint() {
    path.style.strokeDashoffset = total - Math.min(shown, total);
}

function target() {
    if (reducedMotion.matches) {
        return total;
    }

    const tip = Math.max(hero.offsetHeight * 0.98, innerHeight * 0.72 - story.getBoundingClientRect().top);
    const index = heights.findIndex((height) => height > tip);

    return index < 0 ? total : (total * index) / SAMPLES;
}

function step() {
    const goal = target();
    shown = reducedMotion.matches || Math.abs(goal - shown) < 1 ? goal : shown + (goal - shown) * 0.09;
    paint();
    frame = shown === goal ? 0 : requestAnimationFrame(step);
}

function follow() {
    frame ||= requestAnimationFrame(step);
}

new ResizeObserver(draw).observe(story);
addEventListener('scroll', follow, { passive: true });

const bar = document.querySelector('.bilah');
const visible = new Set();
const observer = new IntersectionObserver((entries) => {
    entries.forEach(({ target: element, isIntersecting }) => (isIntersecting ? visible.add(element) : visible.delete(element)));
    bar.classList.toggle('sembunyi', visible.size > 0);
});

document.querySelectorAll('[data-tanpa-bilah]').forEach((element) => observer.observe(element));
