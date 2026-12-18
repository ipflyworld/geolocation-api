(() => {
  const clocks = [];
  for (const el of document.querySelectorAll('[data-ipfly-clock]')) {
    const zone = el.dataset.ipflyClock;
    const fixed = /^([+-])(\d\d):(\d\d)$/.exec(zone);
    const offset = fixed ? (fixed[1] === '-' ? -1 : 1) * (60 * Number(fixed[2]) + Number(fixed[3])) : 0;
    let format;
    try {
      format = new Intl.DateTimeFormat('en-GB',{hour:'2-digit',minute:'2-digit',second:'2-digit',hourCycle:'h23',
        timeZone:fixed ? 'UTC' : zone === 'visitor' ? undefined : zone});
    } catch { continue; }
    const hands = [];
    if (el.dataset.analog === '1') {
      const face = document.createElement('span');
      face.setAttribute('aria-hidden','true');
      face.style.cssText = 'position:relative;width:6em;height:6em;border:2px solid;border-radius:50%;background:repeating-conic-gradient(currentColor 0 1deg,transparent 1deg 30deg);background-clip:padding-box';
      face.style.backgroundImage = 'radial-gradient(circle closest-side,#19232c 91%,transparent 92%),repeating-conic-gradient(#fff 0 2deg,#19232c 2deg 30deg)';
      for (const length of [26,37,42]) {
        const hand = document.createElement('i');
        hand.style.cssText = 'position:absolute;left:50%;bottom:50%;width:2px;transform-origin:bottom center;height:'+length+'%;background:'+(length===42?'#53efb8':'#fff');
        face.append(hand);
        hands.push(hand);
      }
      el.prepend(face);
    }
    clocks.push(() => {
      const text = format.format(Date.now()+offset*60000);
      el.querySelector('time').textContent = text;
      const [h,m,s] = text.split(':').map(Number);
      const angles = [h*30+m/2,m*6+s/10,s*6];
      hands.forEach((hand,i) => hand.style.transform = 'rotate('+angles[i]+'deg)');
    });
  }
  if (!clocks.length) return;
  const tick = () => { if (!document.hidden) clocks.forEach(update => update()); };
  tick();
  setInterval(tick,1000);
})();
