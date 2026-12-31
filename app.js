// cards appear one after another; admin numbers count up
if (!matchMedia('(prefers-reduced-motion: reduce)').matches) {
  document.querySelectorAll('.item, .hero').forEach((el, i) => {
    el.style.animationDelay = el.classList.contains('hero') ? '' : Math.min(i * 80, 600) + 'ms';
    if (!el.classList.contains('hero')) el.classList.add('rise');
    el.addEventListener('animationend', e => { if (e.animationName === 'rise') el.classList.remove('rise'); });
  });
  document.querySelectorAll('.stats strong').forEach(el => {
    const end = +el.textContent; let n = 0;
    const timer = setInterval(() => { el.textContent = Math.min(n, end); if (n >= end) clearInterval(timer); n += Math.ceil(end / 30) || 1; }, 30);
  });
}

// skill suggestions: names starting with what was typed
const COMMON = ['Accounting','Arabic','Baking','C Programming','Cooking','Dancing','Digital Marketing','Drawing','English','Excel','Graphic Design','Guitar','HTML & CSS','Japanese','Java','JavaScript','Korean','Mathematics','Music','PHP','Painting','Photography','Photoshop','Piano','Public Speaking','Python','Sinhala','Tamil','UI Design','Video Editing','Web Development'];
document.querySelectorAll('input.form-control[name=skill]').forEach(input => {
  const all = [...new Set([...COMMON, ...JSON.parse(input.dataset.skills || '[]')])].sort();
  const box = document.createElement('div');
  box.className = 'suggest';
  input.after(box);
  input.autocomplete = 'off';
  input.addEventListener('input', () => {
    const typed = input.value.trim().toLowerCase();
    box.replaceChildren(...all.filter(s => typed && s.toLowerCase().startsWith(typed) && s.toLowerCase() !== typed).slice(0, 8).map(s => {
      const b = document.createElement('button');
      b.type = 'button'; b.textContent = s;
      b.onmousedown = e => { e.preventDefault(); input.value = s; box.replaceChildren(); };
      return b;
    }));
  });
  input.addEventListener('blur', () => box.replaceChildren());
});
