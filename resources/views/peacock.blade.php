<!doctype html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Welcome to Campus - Cleaning</title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Instrument+Serif:ital@0;1&family=Manrope:wght@400;500;600;700&family=JetBrains+Mono:wght@400;500&display=swap" rel="stylesheet">
<style>
  :root{
    --bg:#E2E8E1;
    --ink:#10201F;
    --ivory:#F7F5EE;
    --gold:#B8862A;
    --gold-2:#E8C76A;
    --cobalt:#1F55A8;
    --emerald:#0E7A5F;
    --teal:#0D9488;
    --serif:"Instrument Serif", Georgia, "Times New Roman", serif;
    --sans:"Manrope", system-ui, -apple-system, "Segoe UI", sans-serif;
    --mono:"JetBrains Mono", ui-monospace, SFMono-Regular, Consolas, monospace;
    --ease:cubic-bezier(.2,.7,.1,1);
    --ease-expo:cubic-bezier(.16,1,.3,1);
    --px:50%;
    --py:48%;
  }

  *{box-sizing:border-box;margin:0;padding:0}
  html,body{width:100%;height:100%;overflow:hidden;background:var(--bg);color:var(--ivory);font-family:var(--sans);-webkit-font-smoothing:antialiased}

  .stage{
    position:relative;
    width:100vw;
    height:100svh;
    overflow:hidden;
    isolation:isolate;
    background:var(--bg);
    cursor:pointer;
  }

  /* Pure full-bleed peacock video */
  #bird{
    position:absolute;
    inset:0;
    width:100%;
    height:100%;
    object-fit:cover;
    z-index:0;
    transform:scale(1.005);
    will-change:transform,filter,opacity;
    transition:transform 1.15s var(--ease-expo), filter 1.15s var(--ease-expo), opacity .9s var(--ease);
  }

  .stage.is-revealed #bird{
    transform:scale(1.03);
  }

  .stage.is-transitioning #bird{
    transform:scale(1.16);
    filter:brightness(1.14) saturate(1.22) blur(4px);
    opacity:.22;
  }

  /* Subtle vignette scrim so headline reads crisply when the fan opens */
  .scrim{
    position:absolute;
    inset:0;
    z-index:1;
    pointer-events:none;
    opacity:0;
    background:
      radial-gradient(62% 48% at 50% 62%, rgba(8,22,20,.64) 0%, rgba(8,22,20,.28) 58%, transparent 100%),
      linear-gradient(180deg, transparent 48%, rgba(8,22,20,.72) 100%);
    transition:opacity 1.1s var(--ease);
  }

  .stage.is-revealed .scrim{
    opacity:1;
  }

  /* Particle canvas sits over the video & under/around the bloom */
  #fx{
    position:absolute;
    inset:0;
    width:100%;
    height:100%;
    z-index:2;
    pointer-events:none;
  }

  /* Feather-reveal typography: Welcome to Campus - Cleaning */
  .welcome-wrap{
    position:absolute;
    left:50%;
    bottom:clamp(42px, 8.5vh, 84px);
    transform:translateX(-50%);
    z-index:3;
    width:min(920px, calc(100vw - 32px));
    text-align:center;
    pointer-events:none;
  }

  .welcome-kicker{
    display:inline-flex;
    align-items:center;
    justify-content:center;
    gap:12px;
    font-family:var(--mono);
    font-size:clamp(11px, 1.1vw, 13px);
    letter-spacing:.28em;
    text-transform:uppercase;
    color:var(--gold-2);
    opacity:0;
    transform:translateY(22px) scale(.97);
    filter:blur(8px);
    transition:opacity .95s var(--ease), transform 1.05s var(--ease-expo), filter .95s var(--ease);
  }

  .welcome-kicker::before,
  .welcome-kicker::after{
    content:"";
    width:clamp(18px, 3vw, 36px);
    height:1px;
    background:linear-gradient(90deg, transparent, var(--gold-2), transparent);
    opacity:.85;
  }

  .welcome-title{
    margin-top:10px;
    font-family:var(--serif);
    font-weight:400;
    font-size:clamp(40px, 6.4vw, 88px);
    line-height:.96;
    letter-spacing:.04em;
    color:var(--ivory);
    text-shadow:0 8px 34px rgba(5,14,13,.65), 0 2px 10px rgba(5,14,13,.45);
    opacity:0;
    transform:translateY(28px) scale(.96);
    filter:blur(10px);
    transition:
      opacity 1.05s var(--ease) .14s,
      transform 1.15s var(--ease-expo) .14s,
      filter 1.05s var(--ease) .14s,
      letter-spacing 1.35s var(--ease-expo) .14s;
  }

  .welcome-title em{
    font-style:italic;
    background:linear-gradient(120deg, #FFFFFF 0%, var(--gold-2) 52%, #7CE7D5 100%);
    -webkit-background-clip:text;
    background-clip:text;
    color:transparent;
    filter:drop-shadow(0 6px 24px rgba(13,148,136,.35));
  }

  .welcome-bar{
    width:0;
    height:2px;
    margin:16px auto 0;
    border-radius:999px;
    background:linear-gradient(90deg, transparent, var(--gold-2), #5EEAD4, transparent);
    opacity:0;
    transition:width 1.15s var(--ease-expo) .32s, opacity .8s var(--ease) .32s;
  }

  .stage.is-revealed .welcome-kicker{
    opacity:1;
    transform:translateY(0) scale(1);
    filter:blur(0);
  }

  .stage.is-revealed .welcome-title{
    opacity:1;
    transform:translateY(0) scale(1);
    filter:blur(0);
    letter-spacing:-.015em;
  }

  .stage.is-revealed .welcome-bar{
    width:min(280px, 56vw);
    opacity:.95;
  }

  .stage.is-transitioning .welcome-wrap{
    transition:transform .95s var(--ease-expo), opacity .75s var(--ease), filter .85s var(--ease);
    transform:translateX(-50%) translateY(-14px) scale(1.07);
    opacity:0;
    filter:blur(8px);
  }

  /* Expanding luminous motion + iris veil into Campus - Cleaning */
  .veil{
    position:fixed;
    inset:0;
    z-index:20;
    pointer-events:none;
    opacity:0;
    background:
      radial-gradient(circle at var(--px) var(--py),
        rgba(244,251,249,1) 0%,
        rgba(218,245,239,.98) 26%,
        rgba(13,148,136,.92) 56%,
        rgba(15,29,28,.96) 100%);
    clip-path:circle(0% at var(--px) var(--py));
    transition:
      clip-path 1.05s var(--ease-expo),
      opacity .55s var(--ease);
  }

  .veil.is-active{
    opacity:1;
    clip-path:circle(155% at var(--px) var(--py));
  }

  /* Fallback play button only when browser blocks muted autoplay */
  .tap-play{
    position:fixed;
    left:50%;
    top:50%;
    transform:translate(-50%,-50%);
    z-index:15;
    display:none;
    align-items:center;
    gap:10px;
    padding:12px 20px;
    border-radius:999px;
    border:1px solid rgba(16,32,31,.16);
    background:rgba(247,245,238,.86);
    backdrop-filter:blur(12px);
    -webkit-backdrop-filter:blur(12px);
    color:var(--ink);
    font-family:var(--mono);
    font-size:11px;
    letter-spacing:.14em;
    text-transform:uppercase;
    cursor:pointer;
    box-shadow:0 16px 36px -14px rgba(10,20,20,.35);
  }

  .tap-play.is-visible{display:inline-flex}
  .tap-play svg{width:14px;height:14px;fill:currentColor}

  @media (max-width: 720px){
    .welcome-wrap{bottom:clamp(34px, 7vh, 56px)}
    .welcome-title{font-size:clamp(34px, 9.6vw, 52px)}
  }

  @media (prefers-reduced-motion: reduce){
    #bird,.scrim,.welcome-kicker,.welcome-title,.welcome-bar,.veil{transition:none !important}
  }
</style>
</head>
<body>
  <main class="stage" id="stage" aria-label="Welcome to Campus - Cleaning">
    <video id="bird" src="https://thinkingods.com/demos/peacock-hero/hero.mp4" muted autoplay playsinline preload="auto" crossorigin="anonymous"></video>
    <div class="scrim" aria-hidden="true"></div>
    <canvas id="fx" aria-hidden="true"></canvas>

    <div class="welcome-wrap" aria-live="polite">
      <p class="welcome-kicker">Welcome to</p>
      <h1 class="welcome-title"><em>Campus</em> - Cleaning</h1>
      <div class="welcome-bar" aria-hidden="true"></div>
    </div>

    <div class="veil" id="veil" aria-hidden="true"></div>

    <button class="tap-play" id="playBtn" type="button" aria-label="Play peacock intro">
      <svg viewBox="0 0 16 16" aria-hidden="true"><path d="M4.2 3.1a.6.6 0 0 1 .9-.52l8.1 4.9a.6.6 0 0 1 0 1.04l-8.1 4.9a.6.6 0 0 1-.9-.52V3.1Z"/></svg>
      <span>Play intro</span>
    </button>
  </main>

<script>
(() => {
  const stage = document.getElementById('stage');
  const video = document.getElementById('bird');
  const canvas = document.getElementById('fx');
  const ctx = canvas.getContext('2d');
  const veil = document.getElementById('veil');
  const playBtn = document.getElementById('playBtn');
  const HOME_URL = @json(route('home'));
  const reduceMotion = matchMedia('(prefers-reduced-motion: reduce)').matches;

  // Timing knobs: change REVEAL_AT if your clip opens its feathers at a different second
  const REVEAL_AT = 6.0;
  const REDIRECT_AFTER_REVEAL_MS = 2300;
  const FALLBACK_DEADLINE_MS = 12000;

  let revealed = false;
  let transitioning = false;
  let autoTimer = null;
  let sampledBg = false;
  let w = 0, h = 0, dpr = 1;
  let particles = [];
  let rafId = null;

  const PALETTE = [
    '#E8C76A', // luminous gold
    '#B8862A', // bronze gold
    '#0E7A5F', // peacock emerald
    '#14B8A6', // bright teal
    '#1F55A8', // peacock cobalt
    '#F7F5EE'  // soft ivory highlight
  ];

  function resizeCanvas() {
    dpr = Math.min(window.devicePixelRatio || 1, 2);
    w = canvas.clientWidth || window.innerWidth;
    h = canvas.clientHeight || window.innerHeight;
    canvas.width = Math.round(w * dpr);
    canvas.height = Math.round(h * dpr);
    ctx.setTransform(dpr, 0, 0, dpr, 0, 0);
  }

  function spawnParticle(mode, originX, originY) {
    const cx = originX ?? w * 0.5;
    const cy = originY ?? h * 0.46;
    const angle = Math.random() * Math.PI * 2;
    const spread = mode === 'burst' ? (Math.random() * 6.5 + 1.8) : (Math.random() * 1.4 + 0.35);
    const radius = mode === 'burst'
      ? (Math.random() * 5.2 + 1.6)
      : (Math.random() * 2.6 + 0.9);

    return {
      x: mode === 'ambient' ? (cx + (Math.random() - 0.5) * w * 0.62) : (cx + (Math.random() - 0.5) * 44),
      y: mode === 'ambient' ? (cy + (Math.random() - 0.5) * h * 0.46) : (cy + (Math.random() - 0.5) * 34),
      vx: Math.cos(angle) * spread,
      vy: Math.sin(angle) * spread - (mode === 'burst' ? 1.4 : 0.45),
      size: radius,
      alpha: 0,
      maxAlpha: mode === 'burst' ? (Math.random() * 0.45 + 0.55) : (Math.random() * 0.45 + 0.25),
      life: 0,
      ttl: mode === 'burst' ? (48 + Math.random() * 44) : (90 + Math.random() * 90),
      color: PALETTE[(Math.random() * PALETTE.length) | 0],
      swirl: (Math.random() - 0.5) * 0.08,
      mode
    };
  }

  function stepParticles() {
    ctx.clearRect(0, 0, w, h);

    // Keep gentle feather dust floating once feathers open
    if (revealed && !transitioning && particles.length < 48 && Math.random() < 0.45) {
      particles.push(spawnParticle('ambient'));
    }

    for (let i = particles.length - 1; i >= 0; i--) {
      const p = particles[i];
      p.life++;

      if (p.mode === 'burst') {
        const speedUp = 1.028;
        const cos = Math.cos(p.swirl);
        const sin = Math.sin(p.swirl);
        const nvx = p.vx * cos - p.vy * sin;
        const nvy = p.vx * sin + p.vy * cos;
        p.vx = nvx * speedUp;
        p.vy = nvy * speedUp - 0.04;
      } else {
        p.vx += Math.sin(p.life * 0.05 + i) * 0.015;
        p.vy -= 0.008;
      }

      p.x += p.vx;
      p.y += p.vy;

      const t = p.life / p.ttl;
      const envelope = t < 0.2 ? (t / 0.2) : Math.max(0, 1 - (t - 0.2) / 0.8);
      const a = p.maxAlpha * envelope;

      ctx.save();
      ctx.globalAlpha = a;
      ctx.fillStyle = p.color;
      ctx.shadowBlur = p.mode === 'burst' ? 16 : 8;
      ctx.shadowColor = p.color;
      ctx.beginPath();
      ctx.arc(p.x, p.y, p.size, 0, Math.PI * 2);
      ctx.fill();

      if (p.mode === 'burst') {
        ctx.strokeStyle = p.color;
        ctx.lineWidth = Math.max(0.8, p.size * 0.42);
        ctx.beginPath();
        ctx.moveTo(p.x, p.y);
        ctx.lineTo(p.x - p.vx * 2.8, p.y - p.vy * 2.8);
        ctx.stroke();
      }
      ctx.restore();

      if (p.life >= p.ttl || p.x < -80 || p.x > w + 80 || p.y < -80 || p.y > h + 80) {
        particles.splice(i, 1);
      }
    }

    if (particles.length > 0 || revealed || transitioning) {
      rafId = requestAnimationFrame(stepParticles);
    } else {
      rafId = null;
    }
  }

  function ensureParticleLoop() {
    if (!rafId && !reduceMotion) {
      rafId = requestAnimationFrame(stepParticles);
    }
  }

  function sampleStageBg() {
    if (sampledBg || !video.videoWidth || !video.videoHeight) return;
    try {
      const c = document.createElement('canvas');
      c.width = 1;
      c.height = 1;
      const g = c.getContext('2d');
      g.drawImage(
        video,
        Math.floor(video.videoWidth * 0.94),
        Math.floor(video.videoHeight * 0.12),
        Math.max(1, Math.floor(video.videoWidth * 0.04)),
        Math.max(1, Math.floor(video.videoHeight * 0.04)),
        0, 0, 1, 1
      );
      const [r, gr, b, a] = g.getImageData(0, 0, 1, 1).data;
      if (a > 10) {
        document.documentElement.style.setProperty('--bg', `rgb(${r}, ${gr}, ${b})`);
        sampledBg = true;
      }
    } catch (_) {
      // Fallback CSS --bg remains active if CORS/file:// blocks readback
    }
  }

  function startTransition(clientX, clientY) {
    if (transitioning) return;
    transitioning = true;
    clearTimeout(autoTimer);

    const px = typeof clientX === 'number' ? clientX : w * 0.5;
    const py = typeof clientY === 'number' ? clientY : h * 0.46;

    document.documentElement.style.setProperty('--px', `${Math.round(px)}px`);
    document.documentElement.style.setProperty('--py', `${Math.round(py)}px`);

    if (!reduceMotion) {
      for (let i = 0; i < 165; i++) {
        particles.push(spawnParticle('burst', px, py));
      }
      ensureParticleLoop();
    }

    stage.classList.add('is-transitioning');
    requestAnimationFrame(() => veil.classList.add('is-active'));

    setTimeout(() => {
      window.location.assign(HOME_URL);
    }, reduceMotion ? 80 : 980);
  }

  function revealWelcome() {
    if (revealed) return;
    revealed = true;
    stage.classList.add('is-revealed');

    if (!reduceMotion) {
      for (let i = 0; i < 38; i++) {
        particles.push(spawnParticle('ambient'));
      }
      ensureParticleLoop();
    }

    autoTimer = setTimeout(() => {
      startTransition(w * 0.5, h * 0.46);
    }, reduceMotion ? 900 : REDIRECT_AFTER_REVEAL_MS);
  }

  function tryPlay() {
    video.muted = true;
    const p = video.play();
    if (p && typeof p.catch === 'function') {
      p.catch(() => {
        playBtn.classList.add('is-visible');
      });
    }
  }

  resizeCanvas();
  window.addEventListener('resize', resizeCanvas);

  playBtn.addEventListener('click', (e) => {
    e.stopPropagation();
    playBtn.classList.remove('is-visible');
    tryPlay();
  });

  stage.addEventListener('click', (e) => {
    if (e.target.closest('#playBtn')) return;
    revealWelcome();
    startTransition(e.clientX, e.clientY);
  });

  video.addEventListener('loadeddata', sampleStageBg);
  video.addEventListener('timeupdate', () => {
    if (!revealed && video.currentTime >= REVEAL_AT) {
      revealWelcome();
    }
  });
  video.addEventListener('ended', () => {
    revealWelcome();
  });
  video.addEventListener('error', () => {
    revealWelcome();
  });

  if (reduceMotion) {
    const jumpLast = () => {
      if (isFinite(video.duration) && video.duration > 0) {
        try { video.currentTime = Math.max(0, video.duration - 0.05); } catch (_) {}
      }
      sampleStageBg();
      revealWelcome();
    };
    if (video.readyState >= 1) jumpLast();
    else video.addEventListener('loadedmetadata', jumpLast, { once: true });
  } else {
    if (video.readyState >= 2) {
      sampleStageBg();
    }
    tryPlay();
  }

  setTimeout(() => {
    if (!revealed) {
      revealWelcome();
    }
  }, FALLBACK_DEADLINE_MS);
})();
</script>
</body>
</html>
