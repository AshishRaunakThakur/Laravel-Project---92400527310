<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="<?php echo e(csrf_token()); ?>">
    <title><?php echo $__env->yieldContent('title'); ?> · CampusCare</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Instrument+Serif:ital@0;1&family=Inter:wght@400;500;600;700;800&family=JetBrains+Mono:wght@400;500;600&family=Manrope:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="<?php echo e(asset('css/app.css')); ?>?v=20261205-hero360-v18" rel="stylesheet">
    <link href="<?php echo e(asset('css/peacock-theme.css')); ?>?v=20261215-interactive-campus-v15" rel="stylesheet">
</head>
<body class="guest-page">
    <canvas id="loginLiquidCanvas" class="login-liquid-canvas" aria-hidden="true"></canvas>
    <canvas id="loginCampusCanvas" class="login-campus-canvas" aria-hidden="true"></canvas>
    <div class="login-liquid-scrim" aria-hidden="true"></div>
    <div class="login-zone-stage" id="loginZoneStage" aria-label="Interactive campus zones">
        <button type="button" class="login-zone-pill z-1" data-zone="Main Building" data-nx="0.16" data-ny="0.24"><i class="bi bi-building-check"></i><span><strong>Main Building</strong><small>Spotless</small></span></button>
        <button type="button" class="login-zone-pill z-2" data-zone="6th Fl. Library" data-nx="0.13" data-ny="0.52"><i class="bi bi-book"></i><span><strong>6th Fl. Library</strong><small>Ready</small></span></button>
        <button type="button" class="login-zone-pill z-3" data-zone="Auditorium" data-nx="0.17" data-ny="0.79"><i class="bi bi-easel2"></i><span><strong>Auditorium</strong><small>Prepared</small></span></button>
        <button type="button" class="login-zone-pill z-4" data-zone="Hostel &amp; Mess" data-nx="0.84" data-ny="0.25"><i class="bi bi-cup-hot"></i><span><strong>Hostel &amp; Mess</strong><small>Fresh</small></span></button>
        <button type="button" class="login-zone-pill z-5" data-zone="Sports Ground" data-nx="0.86" data-ny="0.53"><i class="bi bi-trophy"></i><span><strong>Sports Ground</strong><small>Clear</small></span></button>
        <button type="button" class="login-zone-pill z-6" data-zone="Workshop" data-nx="0.82" data-ny="0.78"><i class="bi bi-tools"></i><span><strong>Workshop</strong><small>Tidy</small></span></button>
    </div>
    <button type="button" class="login-fx-pill" id="loginCleanSweepBtn" title="Trigger a campus clean sweep wave">
        <i class="bi bi-stars" aria-hidden="true"></i>
        <span id="loginFxStatus">Glide to polish · Click for clean sweep</span>
    </button>
    <header class="landing-nav auth-site-header">
        <div class="landing-nav-inner auth-site-header-inner">
            <a class="landing-brand" href="<?php echo e(route('home', ['entered' => 1])); ?>" aria-label="Marwadi University home"><img class="brand-logo-img landing-brand-logo" src="<?php echo e(asset('images/marwadi-university-logo.png')); ?>?v=1" alt="Marwadi University"></a>
            <nav class="landing-nav-links auth-site-links" aria-label="Main navigation">
                <a href="<?php echo e(route('home', ['entered' => 1])); ?>#how-it-works">How it works</a>
                <a href="<?php echo e(route('home', ['entered' => 1])); ?>#features">Features</a>
                <a class="btn btn-primary landing-nav-cta" href="<?php echo e(route('home', ['entered' => 1])); ?>"><i class="bi bi-arrow-left"></i> Home</a>
            </nav>
        </div>
    </header>
    <main class="guest-wrap <?php echo $__env->yieldContent('wrap-class'); ?>">
        <section class="guest-card <?php echo $__env->yieldContent('card-class'); ?>"><?php echo $__env->yieldContent('content'); ?></section>
    </main>
    <script src="<?php echo e(asset('js/app.js')); ?>?v=20261211-allpages-v7" defer></script>
    <script>
    (() => {
        const canvas = document.getElementById('loginLiquidCanvas');
        if (!canvas) return;
        const reduce = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;
        const TRAIL_LEN = 12;
        const trail = Array.from({ length: TRAIL_LEN }, () => ({ x: 0.5, y: 0.48, p: 0 }));
        const target = { x: 0.5, y: 0.48, vx: 0, vy: 0, energy: 0.15 };
        let pulse = { x: 0.5, y: 0.48, t: -10 };
        let startTs = performance.now();

        function updatePointer(clientX, clientY, boost = 1) {
            const w = Math.max(window.innerWidth, 1);
            const h = Math.max(window.innerHeight, 1);
            const nx = clientX / w;
            const ny = 1 - clientY / h;
            target.vx = (nx - target.x) * 1.4;
            target.vy = (ny - target.y) * 1.4;
            target.x = nx;
            target.y = ny;
            target.energy = Math.min(1.0, target.energy + 0.35 * boost);
        }

        window.addEventListener('pointermove', (e) => updatePointer(e.clientX, e.clientY, 1), { passive: true });
        window.addEventListener('pointerdown', (e) => {
            updatePointer(e.clientX, e.clientY, 1.5);
            pulse = {
                x: e.clientX / Math.max(window.innerWidth, 1),
                y: 1 - e.clientY / Math.max(window.innerHeight, 1),
                t: (performance.now() - startTs) * 0.001
            };
        }, { passive: true });

        function resizeCanvas() {
            const dpr = Math.min(window.devicePixelRatio || 1, 2);
            canvas.width = Math.max(1, Math.floor(window.innerWidth * dpr));
            canvas.height = Math.max(1, Math.floor(window.innerHeight * dpr));
        }
        resizeCanvas();
        window.addEventListener('resize', resizeCanvas);

        const gl = canvas.getContext('webgl', { alpha: false, antialias: true, powerPreference: 'high-performance' });
        if (gl) {
            const vsSource = `
                attribute vec2 aPos;
                varying vec2 vUv;
                void main() {
                    vUv = aPos * 0.5 + 0.5;
                    gl_Position = vec4(aPos, 0.0, 1.0);
                }
            `;
            const fsSource = `
                precision highp float;
                varying vec2 vUv;
                uniform float uTime;
                uniform vec2 uRes;
                uniform vec3 uTrail[${TRAIL_LEN}];
                uniform vec3 uPulse;

                float hash(vec2 p) {
                    p = fract(p * vec2(123.34, 456.21));
                    p += dot(p, p + 45.32);
                    return fract(p.x * p.y);
                }

                float noise(vec2 p) {
                    vec2 i = floor(p);
                    vec2 f = fract(p);
                    f = f * f * (3.0 - 2.0 * f);
                    float a = hash(i);
                    float b = hash(i + vec2(1.0, 0.0));
                    float c = hash(i + vec2(0.0, 1.0));
                    float d = hash(i + vec2(1.0, 1.0));
                    return mix(mix(a, b, f.x), mix(c, d, f.x), f.y);
                }

                float fbm(vec2 p) {
                    float v = 0.0;
                    float amp = 0.5;
                    mat2 rot = mat2(0.8, -0.6, 0.6, 0.8);
                    for (int i = 0; i < 4; i++) {
                        v += amp * noise(p);
                        p = rot * p * 2.04 + vec2(1.7, 9.2);
                        amp *= 0.5;
                    }
                    return v;
                }

                void main() {
                    vec2 aspect = vec2(uRes.x / max(uRes.y, 1.0), 1.0);
                    vec2 uv = vUv;
                    vec2 p = (uv - 0.5) * aspect;

                    // Gentle, silky cursor trail wake + soft luminous aura
                    vec2 wake = vec2(0.0);
                    float cursorGlow = 0.0;
                    float rippleSum = 0.0;
                    for (int i = 0; i < ${TRAIL_LEN}; i++) {
                        float fi = float(i);
                        float w = (1.0 - fi / float(${TRAIL_LEN})) * (0.35 + uTrail[i].z * 0.65);
                        vec2 tp = (uTrail[i].xy - 0.5) * aspect;
                        vec2 diff = p - tp;
                        float dist = length(diff) + 0.001;
                        float falloff = exp(-dist * (3.8 + fi * 0.35));
                        vec2 swirl = vec2(-diff.y, diff.x) * 0.12;
                        wake += (diff * 0.35 + swirl) * falloff * w * 0.14;
                        cursorGlow += exp(-dist * 4.8) * w * 0.11;
                    }

                    // Single delicate click water ripple
                    float pulseAge = uTime - uPulse.z;
                    if (pulseAge >= 0.0 && pulseAge < 1.8) {
                        vec2 pp = (uPulse.xy - 0.5) * aspect;
                        float pd = length(p - pp);
                        float ringRadius = pulseAge * 0.42;
                        float ringBand = exp(-abs(pd - ringRadius) * 18.0) * (1.0 - pulseAge / 1.8);
                        wake += normalize(p - pp + vec2(0.0001)) * ringBand * 0.045;
                        rippleSum += ringBand * 0.12;
                    }

                    // Slow, broad, calm mist-liquid currents
                    float t = uTime * 0.11;
                    vec2 q = vec2(
                        fbm(p * 1.15 + wake + vec2(t * 0.5, -t * 0.3)),
                        fbm(p * 1.15 + wake + vec2(4.2 - t * 0.35, 1.8 + t * 0.4))
                    );
                    vec2 r = vec2(
                        fbm(p * 1.25 + 0.65 * q + wake * 1.3 + vec2(1.7 + t * 0.25, 6.2)),
                        fbm(p * 1.25 + 0.65 * q + wake * 1.3 + vec2(7.1, 2.4 - t * 0.2))
                    );
                    float flow = fbm(p * 1.1 + 0.55 * r + wake * 1.2);

                    // Soft satin liquid highlight
                    float eps = 0.025;
                    float fx = fbm((p + vec2(eps, 0.0)) * 1.1 + 0.55 * r + wake * 1.2);
                    float fy = fbm((p + vec2(0.0, eps)) * 1.1 + 0.55 * r + wake * 1.2);
                    vec3 normal = normalize(vec3((flow - fx) * 4.5, (flow - fy) * 4.5, 1.0));
                    vec3 lightDir = normalize(vec3((uTrail[0].x - 0.5) * 0.8 + 0.25, (uTrail[0].y - 0.5) * 0.8 + 0.35, 0.92));
                    float spec = pow(max(dot(normal, lightDir), 0.0), 8.0);

                    // Airy, understated CampusCare Sage, Soft Mint & Champagne Gold palette
                    vec3 colBase = vec3(0.905, 0.952, 0.932);   // calm pale sage-ivory
                    vec3 colMint = vec3(0.75, 0.91, 0.845);     // airy seafoam mint
                    vec3 colTeal = vec3(0.42, 0.78, 0.76);      // soft tranquil teal
                    vec3 colEmerald = vec3(0.18, 0.62, 0.52);   // gentle emerald tint
                    vec3 colGold = vec3(0.92, 0.81, 0.56);      // soft sunlit gold

                    vec3 liquid = mix(colBase, colMint, smoothstep(0.28, 0.68, flow) * 0.68);
                    liquid = mix(liquid, colTeal, smoothstep(0.45, 0.84, r.x) * 0.28);
                    liquid = mix(liquid, colEmerald, smoothstep(0.60, 0.95, q.y) * 0.16);
                    liquid += colGold * (spec * 0.09 + smoothstep(0.72, 0.96, r.y * flow) * 0.08);
                    liquid += mix(vec3(0.68, 0.93, 0.86), colGold, 0.35) * clamp(cursorGlow + rippleSum, 0.0, 0.22);

                    gl_FragColor = vec4(clamp(liquid, 0.0, 1.0), 1.0);
                }
            `;

            function compile(type, src) {
                const s = gl.createShader(type);
                gl.shaderSource(s, src);
                gl.compileShader(s);
                return s;
            }
            const prog = gl.createProgram();
            gl.attachShader(prog, compile(gl.VERTEX_SHADER, vsSource));
            gl.attachShader(prog, compile(gl.FRAGMENT_SHADER, fsSource));
            gl.linkProgram(prog);
            gl.useProgram(prog);

            const buf = gl.createBuffer();
            gl.bindBuffer(gl.ARRAY_BUFFER, buf);
            gl.bufferData(gl.ARRAY_BUFFER, new Float32Array([-1, -1, 1, -1, -1, 1, 1, 1]), gl.STATIC_DRAW);
            const loc = gl.getAttribLocation(prog, 'aPos');
            gl.enableVertexAttribArray(loc);
            gl.vertexAttribPointer(loc, 2, gl.FLOAT, false, 0, 0);

            const uTime = gl.getUniformLocation(prog, 'uTime');
            const uRes = gl.getUniformLocation(prog, 'uRes');
            const uTrail = gl.getUniformLocation(prog, 'uTrail');
            const uPulse = gl.getUniformLocation(prog, 'uPulse');

            const renderWebGL = () => {
                const elapsed = (performance.now() - startTs) * 0.001;
                target.energy *= 0.955;
                trail[0].x += (target.x - trail[0].x) * 0.24;
                trail[0].y += (target.y - trail[0].y) * 0.24;
                trail[0].p = target.energy;
                for (let i = 1; i < TRAIL_LEN; i++) {
                    trail[i].x += (trail[i - 1].x - trail[i].x) * 0.34;
                    trail[i].y += (trail[i - 1].y - trail[i].y) * 0.34;
                    trail[i].p += (trail[i - 1].p * 0.88 - trail[i].p) * 0.28;
                }
                const flatTrail = new Float32Array(TRAIL_LEN * 3);
                for (let i = 0; i < TRAIL_LEN; i++) {
                    flatTrail[i * 3] = trail[i].x;
                    flatTrail[i * 3 + 1] = trail[i].y;
                    flatTrail[i * 3 + 2] = trail[i].p;
                }
                gl.viewport(0, 0, canvas.width, canvas.height);
                gl.uniform1f(uTime, reduce ? 1.5 : elapsed);
                gl.uniform2f(uRes, canvas.width, canvas.height);
                gl.uniform3fv(uTrail, flatTrail);
                gl.uniform3f(uPulse, pulse.x, pulse.y, pulse.t);
                gl.drawArrays(gl.TRIANGLE_STRIP, 0, 4);
                if (!reduce) requestAnimationFrame(renderWebGL);
            };
            requestAnimationFrame(renderWebGL);
        } else {
            // 2D liquid metaball + cursor wake fallback
            const ctx = canvas.getContext('2d');
            if (!ctx) return;
            const render2D = () => {
                const t = (performance.now() - startTs) * 0.001;
                const w = canvas.width, h = canvas.height;
                target.energy *= 0.95;
                trail[0].x += (target.x - trail[0].x) * 0.22;
                trail[0].y += (1 - target.y - trail[0].y) * 0.22;
                for (let i = 1; i < TRAIL_LEN; i++) {
                    trail[i].x += (trail[i - 1].x - trail[i].x) * 0.32;
                    trail[i].y += (trail[i - 1].y - trail[i].y) * 0.32;
                }
                const bg = ctx.createLinearGradient(0, 0, w, h);
                bg.addColorStop(0, '#E8F4EF');
                bg.addColorStop(0.5, '#DDF0E9');
                bg.addColorStop(1, '#EFF5EF');
                ctx.fillStyle = bg;
                ctx.fillRect(0, 0, w, h);

                const blobs = [
                    { x: 0.25 + Math.sin(t * 0.28) * 0.08, y: 0.3 + Math.cos(t * 0.24) * 0.08, r: 0.38, c: 'rgba(13,148,136,0.14)' },
                    { x: 0.76 + Math.cos(t * 0.25) * 0.07, y: 0.68 + Math.sin(t * 0.3) * 0.07, r: 0.36, c: 'rgba(14,122,95,0.13)' },
                    { x: 0.5 + Math.sin(t * 0.22) * 0.1, y: 0.8 + Math.cos(t * 0.32) * 0.06, r: 0.3, c: 'rgba(226,184,90,0.12)' }
                ];
                for (const b of blobs) {
                    const g = ctx.createRadialGradient(b.x * w, b.y * h, 10, b.x * w, b.y * h, Math.max(w, h) * b.r);
                    g.addColorStop(0, b.c);
                    g.addColorStop(1, 'transparent');
                    ctx.fillStyle = g;
                    ctx.fillRect(0, 0, w, h);
                }
                for (let i = 0; i < TRAIL_LEN; i++) {
                    const fade = (1 - i / TRAIL_LEN);
                    const rx = trail[i].x * w, ry = trail[i].y * h;
                    const rad = Math.max(w, h) * (0.11 * fade + 0.035);
                    const cg = ctx.createRadialGradient(rx, ry, 2, rx, ry, rad);
                    cg.addColorStop(0, `rgba(13, 148, 136, ${(0.12 * fade).toFixed(3)})`);
                    cg.addColorStop(0.55, `rgba(226, 184, 90, ${(0.07 * fade).toFixed(3)})`);
                    cg.addColorStop(1, 'transparent');
                    ctx.fillStyle = cg;
                    ctx.fillRect(0, 0, w, h);
                }
                if (!reduce) requestAnimationFrame(render2D);
            };
            requestAnimationFrame(render2D);
        }
    })();

    // Layer 2: Interactive Campus Polish & Blueprint Reveal Constellation
    (() => {
        const campusCanvas = document.getElementById('loginCampusCanvas');
        if (!campusCanvas) return;
        const ctx = campusCanvas.getContext('2d');
        if (!ctx) return;

        const reduce = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;
        const statusEl = document.getElementById('loginFxStatus');
        const sweepBtn = document.getElementById('loginCleanSweepBtn');
        const zonePills = Array.from(document.querySelectorAll('.login-zone-pill'));

        let vw = window.innerWidth;
        let vh = window.innerHeight;
        let dpr = 1;
        let sweptCount = 0;

        const ptr = { x: vw * 0.5, y: vh * 0.45, active: false, vx: 0, vy: 0, lastX: vw * 0.5, lastY: vh * 0.45 };
        const waves = [];
        const sparkles = [];
        const dust = Array.from({ length: 44 }, (_, i) => ({
            x: Math.random(),
            y: Math.random(),
            r: 1.4 + Math.random() * 2.1,
            vx: (Math.random() - 0.5) * 0.00022,
            vy: (Math.random() - 0.5) * 0.00018,
            clean: 0,
            hue: i % 3 === 0 ? 'gold' : (i % 2 === 0 ? 'teal' : 'emerald'),
            phase: Math.random() * Math.PI * 2
        }));

        const anchorCoords = [
            { nx: 0.16, ny: 0.24, label: 'Main' },
            { nx: 0.13, ny: 0.52, label: 'Library' },
            { nx: 0.17, ny: 0.79, label: 'Auditorium' },
            { nx: 0.84, ny: 0.25, label: 'Hostel' },
            { nx: 0.86, ny: 0.53, label: 'Sports' },
            { nx: 0.82, ny: 0.78, label: 'Workshop' },
            { nx: 0.34, ny: 0.18, label: 'Gate' },
            { nx: 0.67, ny: 0.84, label: 'Lawn' }
        ];

        function resize() {
            dpr = Math.min(window.devicePixelRatio || 1, 2);
            vw = Math.max(1, window.innerWidth);
            vh = Math.max(1, window.innerHeight);
            campusCanvas.width = Math.round(vw * dpr);
            campusCanvas.height = Math.round(vh * dpr);
            ctx.setTransform(dpr, 0, 0, dpr, 0, 0);
        }
        resize();
        window.addEventListener('resize', resize);

        function spawnSparkle(x, y, colorType, sizeScale = 1) {
            if (sparkles.length > 90) sparkles.shift();
            sparkles.push({
                x,
                y,
                vx: (Math.random() - 0.5) * 1.15,
                vy: -0.45 - Math.random() * 1.1,
                life: 1,
                decay: 0.016 + Math.random() * 0.014,
                size: (4.2 + Math.random() * 5.5) * sizeScale,
                rot: Math.random() * Math.PI,
                vRot: (Math.random() - 0.5) * 0.06,
                type: colorType || (Math.random() > 0.38 ? 'emerald' : 'gold')
            });
        }

        function triggerSweepWave(x, y, label, burstCount = 14) {
            waves.push({
                x,
                y,
                r: 12,
                maxR: Math.max(vw, vh) * 0.52,
                alpha: 0.42
            });
            for (let i = 0; i < burstCount; i++) {
                const angle = (Math.PI * 2 * i) / burstCount + Math.random() * 0.25;
                const dist = 12 + Math.random() * 26;
                spawnSparkle(
                    x + Math.cos(angle) * dist,
                    y + Math.sin(angle) * dist,
                    i % 3 === 0 ? 'gold' : 'emerald',
                    1.15
                );
            }
            if (label && statusEl) {
                sweptCount += 1;
                statusEl.textContent = `${label} · Polished ✦ (${sweptCount})`;
            }
        }

        function drawFourPointStar(x, y, size, rot, color, alpha) {
            ctx.save();
            ctx.translate(x, y);
            ctx.rotate(rot);
            ctx.globalAlpha = Math.max(0, alpha);
            ctx.fillStyle = color;
            ctx.beginPath();
            const inner = size * 0.24;
            for (let i = 0; i < 8; i++) {
                const rad = i % 2 === 0 ? size : inner;
                const ang = (i * Math.PI) / 4;
                if (i === 0) ctx.moveTo(Math.cos(ang) * rad, Math.sin(ang) * rad);
                else ctx.lineTo(Math.cos(ang) * rad, Math.sin(ang) * rad);
            }
            ctx.closePath();
            ctx.fill();
            ctx.restore();
        }

        window.addEventListener('pointermove', (e) => {
            ptr.active = true;
            ptr.vx = e.clientX - ptr.lastX;
            ptr.vy = e.clientY - ptr.lastY;
            ptr.lastX = ptr.x;
            ptr.lastY = ptr.y;
            ptr.x = e.clientX;
            ptr.y = e.clientY;

            const speed = Math.hypot(ptr.vx, ptr.vy);
            if (!reduce && speed > 4 && Math.random() < 0.36) {
                spawnSparkle(
                    ptr.x + (Math.random() - 0.5) * 18,
                    ptr.y + (Math.random() - 0.5) * 18,
                    Math.random() > 0.35 ? 'teal' : 'gold',
                    0.82
                );
            }

            // Subtle parallax tilt on outer campus zone pills
            if (!reduce && vw >= 1120) {
                const ox = (ptr.x / vw - 0.5) * 10;
                const oy = (ptr.y / vh - 0.5) * 8;
                zonePills.forEach((pill, idx) => {
                    const dir = idx < 3 ? 1 : -1;
                    pill.style.setProperty('--px', `${(ox * dir * 0.65).toFixed(1)}px`);
                    pill.style.setProperty('--py', `${(oy * 0.55).toFixed(1)}px`);
                });
            }
        }, { passive: true });

        window.addEventListener('pointerdown', (e) => {
            if (e.target && e.target.closest && e.target.closest('.guest-card, .landing-nav, .login-zone-pill, .login-fx-pill')) return;
            triggerSweepWave(e.clientX, e.clientY, 'Campus field', 12);
        }, { passive: true });

        zonePills.forEach((pill) => {
            pill.addEventListener('click', () => {
                const rect = pill.getBoundingClientRect();
                const cx = rect.left + rect.width * 0.5;
                const cy = rect.top + rect.height * 0.5;
                pill.classList.add('is-swept');
                const tag = pill.querySelector('small');
                if (tag) tag.textContent = 'Polished ✦';
                triggerSweepWave(cx, cy, pill.dataset.zone || 'Campus zone', 16);
                setTimeout(() => pill.classList.remove('is-swept'), 1800);
            });
        });

        if (sweepBtn) {
            sweepBtn.addEventListener('click', () => {
                triggerSweepWave(vw * 0.5, vh * 0.5, 'All 6 MU zones', 22);
                zonePills.forEach((pill, idx) => {
                    setTimeout(() => {
                        pill.classList.add('is-swept');
                        const tag = pill.querySelector('small');
                        if (tag) tag.textContent = 'Polished ✦';
                        const rect = pill.getBoundingClientRect();
                        spawnSparkle(rect.left + rect.width * 0.5, rect.top + rect.height * 0.5, 'gold', 1.15);
                        setTimeout(() => pill.classList.remove('is-swept'), 1600);
                    }, idx * 75);
                });
            });
        }

        let tick = 0;
        function render() {
            tick += 0.016;
            ctx.clearRect(0, 0, vw, vh);

            // 1. Subtle architectural blueprint grid + MU concentric compass revealed under cursor lens
            if (ptr.active && !reduce) {
                ctx.save();
                ctx.beginPath();
                ctx.arc(ptr.x, ptr.y, 175, 0, Math.PI * 2);
                ctx.clip();

                const spacing = 34;
                ctx.strokeStyle = 'rgba(14, 122, 95, 0.11)';
                ctx.lineWidth = 1;
                const startX = Math.floor((ptr.x - 180) / spacing) * spacing;
                const endX = ptr.x + 180;
                const startY = Math.floor((ptr.y - 180) / spacing) * spacing;
                const endY = ptr.y + 180;
                ctx.beginPath();
                for (let gx = startX; gx <= endX; gx += spacing) {
                    ctx.moveTo(gx, startY);
                    ctx.lineTo(gx, endY);
                }
                for (let gy = startY; gy <= endY; gy += spacing) {
                    ctx.moveTo(startX, gy);
                    ctx.lineTo(endX, gy);
                }
                ctx.stroke();

                // Soft isometric compass rings centered on cursor
                ctx.strokeStyle = 'rgba(184, 134, 42, 0.14)';
                ctx.beginPath();
                ctx.arc(ptr.x, ptr.y, 58 + Math.sin(tick * 1.8) * 3, 0, Math.PI * 2);
                ctx.arc(ptr.x, ptr.y, 112, 0, Math.PI * 2);
                ctx.stroke();
                ctx.restore();
            }

            // 2. Whisper-thin constellation connections across campus anchors
            ctx.save();
            for (let i = 0; i < anchorCoords.length; i++) {
                const a = anchorCoords[i];
                const ax = a.nx * vw + Math.sin(tick * 0.7 + i) * 6;
                const ay = a.ny * vh + Math.cos(tick * 0.6 + i) * 5;
                const b = anchorCoords[(i + 1) % anchorCoords.length];
                const bx = b.nx * vw + Math.sin(tick * 0.7 + i + 1) * 6;
                const by = b.ny * vh + Math.cos(tick * 0.6 + i + 1) * 5;

                const distToPtr = Math.hypot((ax + bx) * 0.5 - ptr.x, (ay + by) * 0.5 - ptr.y);
                const highlight = ptr.active ? Math.max(0, 1 - distToPtr / 280) : 0;

                ctx.strokeStyle = highlight > 0.15
                    ? `rgba(14, 122, 95, ${(0.08 + highlight * 0.16).toFixed(3)})`
                    : 'rgba(14, 122, 95, 0.06)';
                ctx.lineWidth = 1;
                ctx.setLineDash([4, 6]);
                ctx.beginPath();
                ctx.moveTo(ax, ay);
                ctx.lineTo(bx, by);
                ctx.stroke();

                // Anchor node jewel
                ctx.setLineDash([]);
                const dNode = Math.hypot(ax - ptr.x, ay - ptr.y);
                const nodeBoost = ptr.active ? Math.max(0, 1 - dNode / 180) : 0;
                ctx.fillStyle = nodeBoost > 0.25 ? 'rgba(184, 134, 42, 0.48)' : 'rgba(14, 122, 95, 0.22)';
                ctx.beginPath();
                ctx.arc(ax, ay, 3 + nodeBoost * 2.5, 0, Math.PI * 2);
                ctx.fill();
            }
            ctx.restore();

            // 3. Dust-to-Sparkle ambient field (sweeping cursor transforms specks into sparkles)
            for (const d of dust) {
                if (!reduce) {
                    d.x += d.vx;
                    d.y += d.vy;
                    if (d.x < -0.02) d.x = 1.02;
                    if (d.x > 1.02) d.x = -0.02;
                    if (d.y < -0.02) d.y = 1.02;
                    if (d.y > 1.02) d.y = -0.02;
                }
                const px = d.x * vw;
                const py = d.y * vh;
                const dist = Math.hypot(px - ptr.x, py - ptr.y);

                if (ptr.active && dist < 96 && !reduce) {
                    if (d.clean < 0.2) {
                        sweptCount += 1;
                        if (statusEl && sweptCount % 4 === 0) {
                            statusEl.textContent = `Polishing campus · ${sweptCount} sparkles ✦`;
                        }
                        spawnSparkle(px, py, d.hue, 0.9);
                    }
                    d.clean = 1;
                    // Gently nudge particles cleanly away like brushing glass
                    const push = (1 - dist / 96) * 0.0022;
                    d.x += ((px - ptr.x) / Math.max(dist, 1)) * push;
                    d.y += ((py - ptr.y) / Math.max(dist, 1)) * push;
                } else {
                    d.clean = Math.max(0, d.clean - 0.008);
                }

                if (d.clean > 0.15) {
                    const col = d.hue === 'gold' ? 'rgba(184, 134, 42, 0.72)' : 'rgba(0, 141, 160, 0.65)';
                    drawFourPointStar(px, py, d.r * 2.2, tick + d.phase, col, d.clean * 0.65);
                } else {
                    ctx.fillStyle = 'rgba(14, 122, 95, 0.16)';
                    ctx.beginPath();
                    ctx.arc(px, py, d.r, 0, Math.PI * 2);
                    ctx.fill();
                }
            }

            // 4. Clean sweep expanding ripples
            for (let i = waves.length - 1; i >= 0; i--) {
                const wv = waves[i];
                wv.r += 9.5;
                wv.alpha *= 0.955;
                if (wv.r > wv.maxR || wv.alpha < 0.015) {
                    waves.splice(i, 1);
                    continue;
                }
                const ringGrad = ctx.createRadialGradient(wv.x, wv.y, Math.max(1, wv.r - 18), wv.x, wv.y, wv.r);
                ringGrad.addColorStop(0, 'transparent');
                ringGrad.addColorStop(0.55, `rgba(14, 122, 95, ${(wv.alpha * 0.38).toFixed(3)})`);
                ringGrad.addColorStop(0.85, `rgba(226, 184, 90, ${(wv.alpha * 0.45).toFixed(3)})`);
                ringGrad.addColorStop(1, 'transparent');
                ctx.strokeStyle = `rgba(14, 122, 95, ${(wv.alpha * 0.55).toFixed(3)})`;
                ctx.lineWidth = 1.6;
                ctx.fillStyle = ringGrad;
                ctx.beginPath();
                ctx.arc(wv.x, wv.y, wv.r, 0, Math.PI * 2);
                ctx.fill();
                ctx.stroke();
            }

            // 5. Sparkles (✦) floating up
            for (let i = sparkles.length - 1; i >= 0; i--) {
                const sp = sparkles[i];
                sp.x += sp.vx;
                sp.y += sp.vy;
                sp.rot += sp.vRot;
                sp.life -= sp.decay;
                if (sp.life <= 0) {
                    sparkles.splice(i, 1);
                    continue;
                }
                const fill = sp.type === 'gold'
                    ? '#B8862A'
                    : (sp.type === 'teal' ? '#008DA0' : '#0E7A5F');
                drawFourPointStar(sp.x, sp.y, sp.size * (0.55 + sp.life * 0.45), sp.rot, fill, sp.life * 0.78);
            }

            if (!reduce) requestAnimationFrame(render);
        }
        render();
    })();
    </script>
</body>
</html>
<?php /**PATH C:\laragon\www\campus-cleaning\resources\views/layouts/guest.blade.php ENDPATH**/ ?>