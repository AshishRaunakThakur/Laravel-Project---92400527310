<?php $__env->startSection('title','Campus cleaning, made simple'); ?>
<?php $__env->startSection('content'); ?>
<style>
  body.landing-page:not(.peacock-finished) .landing-nav,body.landing-page.peacock-active .landing-nav{display:none!important;opacity:0!important;pointer-events:none!important}
  .peacock-curtain{position:fixed;inset:0;z-index:99999;width:100vw;height:100svh;overflow:hidden;background:var(--peacock-bg,#E2E8E1)}
  .peacock-curtain.is-dismissed{display:none!important}
  .peacock-video-frame{position:absolute;inset:0;overflow:hidden}
  #peacockVideo{position:absolute;inset:0;width:100%;height:100%;object-fit:cover;filter:contrast(1.06) saturate(1.1) brightness(1.01)}
  .peacock-scrim{position:absolute;inset:0;z-index:1;pointer-events:none;opacity:0}
  #peacockFx,.peacock-veil{position:absolute;inset:0;width:100%;height:100%;pointer-events:none}
  #peacockFx{z-index:2}
  .peacock-veil{z-index:5;opacity:0}
  .peacock-welcome{position:absolute;left:50%;bottom:clamp(32px,7.2vh,74px);transform:translateX(-50%);z-index:3;width:min(920px,calc(100vw - 32px));text-align:center;pointer-events:none}
  .peacock-tap-play{position:fixed;left:50%;top:50%;transform:translate(-50%,-50%);z-index:12;display:none}
  .peacock-tap-play.is-visible{display:inline-flex}
</style>

<div class="peacock-curtain" id="peacockIntro" role="region" aria-label="Welcome to Campus - Cleaning">
    <div class="peacock-video-frame">
        <video id="peacockVideo" src="https://thinkingods.com/demos/peacock-hero/hero.mp4" muted autoplay playsinline preload="auto" crossorigin="anonymous"></video>
    </div>
    <div class="peacock-scrim" aria-hidden="true"></div>
    <canvas id="peacockFx" aria-hidden="true"></canvas>

    <div class="peacock-welcome" aria-live="polite">
        <p class="peacock-welcome-kicker">Welcome to</p>
        <h2 class="peacock-welcome-title"><em>Campus</em> - Cleaning</h2>
        <div class="peacock-welcome-bar" aria-hidden="true"></div>
        <p class="peacock-welcome-sub">Marwadi University · Interactive 360° &amp; 3D Campus Care</p>
    </div>

    <button class="peacock-tap-play" id="peacockPlayBtn" type="button" aria-label="Play peacock intro">
        <i class="bi bi-play-fill"></i>
        <span>Play intro</span>
    </button>
    <div class="peacock-veil" id="peacockVeil" aria-hidden="true"></div>
</div>
<script>
(() => {
    const curtain = document.getElementById('peacockIntro');
    if (!curtain) return;
    const navEntry = performance.getEntriesByType && performance.getEntriesByType('navigation')[0];
    const isReload = navEntry ? navEntry.type === 'reload' : false;
    const params = new URLSearchParams(window.location.search);
    const skipIntro = !isReload && params.get('entered') === '1';

    if (params.has('entered')) {
        try {
            window.history.replaceState(null, '', window.location.pathname + window.location.hash);
        } catch (_) {}
    }

    if (skipIntro) {
        curtain.classList.add('is-dismissed');
        curtain.setAttribute('aria-hidden', 'true');
        document.body.classList.add('peacock-finished');
    } else {
        document.body.classList.add('peacock-active');
    }
})();
</script>

<section class="landing-hero">
    <div class="campus-hero-stage campus-stage-3d" id="campusStage3d" data-stage-mode-state="pano360" data-campus-url="<?php echo e(asset('data/marwadi-campus-osm.json')); ?>?v=20261205-osm3" data-tour-base="<?php echo e(asset('images/mu-tour')); ?>" aria-label="Interactive 360 degree and 3D Marwadi University campus viewer">
        <div class="campus-canvas-wrap">
            <canvas class="campus-stage-canvas" aria-label="Interactive 360 degree and 3D Marwadi University Rajkot campus"></canvas>
        </div>
        <div class="hero-stage-scrim" aria-hidden="true"></div>

        <div class="landing-hero-overlay">
            <div class="hero-stage-topbar">
                <div class="campus-drag-hint" id="stageDragHint"><i class="bi bi-arrows-move"></i> Drag 360° to look around · Real MU campus</div>
                <div class="hero-stage-controls">
                    <div class="stage-mode-switch" role="group" aria-label="Switch between 360 Real Tour and 3D Campus Map">
                        <button type="button" class="stage-mode-btn active" data-stage-mode="pano360"><i class="bi bi-badge-vr"></i> 360° Real</button>
                        <button type="button" class="stage-mode-btn" data-stage-mode="map3d"><i class="bi bi-box"></i> 3D Map</button>
                    </div>
                    <button type="button" class="stage-auto-btn" id="stageAutoBtn" aria-pressed="false" title="Stop or play automatic camera rotation"><i class="bi bi-pause-fill"></i><span>Stop</span></button>
                    <button type="button" class="stage-auto-btn stage-intro-btn" id="replayPeacockBtn" title="Replay Peacock intro"><i class="bi bi-stars"></i><span>Intro</span></button>
                </div>
            </div>

            <div class="hero-stage-middle">
                <div class="landing-hero-copy">
                    <div class="landing-eyebrow"><span class="landing-eyebrow-dot"></span> A CLEANER CAMPUS STARTS HERE</div>
                    <h1>Every space ready<br>for <span>what’s next.</span></h1>
                    <p class="landing-lede">A simple way to report cleaning needs, coordinate campus teams, and keep the spaces where you learn and work feeling their best.</p>
                    <div class="landing-hero-actions"><?php if(auth()->guard()->check()): ?><a href="<?php echo e(route('dashboard')); ?>" class="btn btn-primary landing-main-cta">Go to Dashboard <i class="bi bi-arrow-right"></i></a><?php else: ?><a href="<?php echo e(route('login')); ?>" class="btn btn-primary landing-main-cta">Submit a cleaning request <i class="bi bi-arrow-right"></i></a><?php endif; ?><a href="https://marwadiuniversity.ac.in/360-virtual-tour/" target="_blank" rel="noopener noreferrer" class="landing-secondary-link">Open MU 360° Virtual Tour <i class="bi bi-box-arrow-up-right"></i></a></div>
                    <div class="landing-proof"><span class="landing-proof-icon"><i class="bi bi-check2"></i></span><span><strong>One campus, one clear view</strong><small>Requests, schedules and progress in one place</small></span></div>
                </div>
            </div>

            <div class="hero-stage-bottom">
                <div class="campus-stage-hud">
                    <div>
                        <strong id="hudBuildingTitle">Main Building Entrance</strong>
                        <small id="hudBuildingSub">Real 360° Marwadi University · Academic Hub &amp; Lawn</small>
                    </div>
                    <span class="mini-status status-live" id="hudBuildingBadge">360° Live</span>
                </div>

                <div class="campus-focus-bar" id="panoFocusBar" role="group" aria-label="Choose 360 degree campus location">
                    <button type="button" class="campus-focus-btn active" data-pano-scene="main_building_entran_149"><i class="bi bi-building"></i> Main Building</button>
                    <button type="button" class="campus-focus-btn" data-pano-scene="main_gate_153"><i class="bi bi-signpost-2"></i> Main Gate</button>
                    <button type="button" class="campus-focus-btn" data-pano-scene="main_building_corrid_145"><i class="bi bi-columns-gap"></i> Main Building Corridor</button>
                    <button type="button" class="campus-focus-btn" data-pano-scene="ground_floor_library_127"><i class="bi bi-book"></i> Gr. Floor Library</button>
                    <button type="button" class="campus-focus-btn" data-pano-scene="class_room_123"><i class="bi bi-easel2"></i> Corner Classroom</button>
                    <button type="button" class="campus-focus-btn" data-pano-scene="_6th_floor_library_115"><i class="bi bi-journal-bookmark"></i> Learning Resource Center</button>
                    <button type="button" class="campus-focus-btn" data-pano-scene="workshop_168"><i class="bi bi-tools"></i> Engineering Workshop</button>
                    <button type="button" class="campus-focus-btn" data-pano-scene="ios_lab_141"><i class="bi bi-laptop"></i> IOS Lab</button>
                    <button type="button" class="campus-focus-btn" data-pano-scene="pg_building_entrance_160"><i class="bi bi-mortarboard"></i> PG Building</button>
                    <button type="button" class="campus-focus-btn" data-pano-scene="auditorium_119"><i class="bi bi-easel"></i> Auditorium</button>
                    <button type="button" class="campus-focus-btn" data-pano-scene="student_mess_277"><i class="bi bi-cup-hot"></i> Student Mess</button>
                    <button type="button" class="campus-focus-btn" data-pano-scene="sports_ground_162"><i class="bi bi-tree"></i> Sports Ground</button>
                    <button type="button" class="campus-focus-btn" data-pano-scene="hostel_room_135"><i class="bi bi-house-door"></i> Hostel Room</button>
                    <button type="button" class="campus-focus-btn" data-pano-scene="gym_131"><i class="bi bi-heart-pulse"></i> Gym</button>
                </div>
                <div class="campus-focus-bar d-none" id="mapFocusBar" role="group" aria-label="Focus 3D Marwadi University building">
                    <button type="button" class="campus-focus-btn active" data-campus-focus="overview"><i class="bi bi-globe2"></i> All MU</button>
                    <button type="button" class="campus-focus-btn" data-campus-focus="main"><i class="bi bi-building"></i> Main</button>
                    <button type="button" class="campus-focus-btn" data-campus-focus="satyrthi"><i class="bi bi-mortarboard"></i> Satyrthi</button>
                    <button type="button" class="campus-focus-btn" data-campus-focus="tagore"><i class="bi bi-book"></i> Tagore</button>
                    <button type="button" class="campus-focus-btn" data-campus-focus="hostel"><i class="bi bi-house-door"></i> Hostel</button>
                    <button type="button" class="campus-focus-btn" data-campus-focus="garden"><i class="bi bi-flower1"></i> Garden</button>
                    <button type="button" class="campus-focus-btn" data-campus-focus="lake"><i class="bi bi-water"></i> Lake</button>
                </div>
            </div>
        </div>
    </div>
</section>

<div class="landing-lower-stage">
    <div class="lower-bg-ambient" aria-hidden="true">
        <div class="lower-bg-grid"></div>
        <div class="lower-orb lower-orb-one"></div>
        <div class="lower-orb lower-orb-two"></div>
        <div class="lower-orb lower-orb-three"></div>
        <div class="lower-orb lower-orb-four"></div>
        <div class="lower-ring lower-ring-one"></div>
        <div class="lower-ring lower-ring-two"></div>
    </div>

<section class="landing-features fernroot-section" id="features">
    <div class="fernroot-bg" id="fernrootBg" aria-hidden="true">
        <div class="fernroot-canopy-rays"></div>
        <div class="fernroot-log-stage" id="fernrootLogStage">
            <div class="fernroot-layer">
                <div class="fernroot-pose"><img src="https://thinkingods.com/demos/fernroot-hero/assets/base.webp" alt="" decoding="async" loading="lazy"></div>
            </div>
            <div class="fernroot-layer fernroot-reveal">
                <div class="fernroot-pose"><img src="https://thinkingods.com/demos/fernroot-hero/assets/reveal.webp" alt="" decoding="async" loading="lazy"></div>
            </div>
        </div>
        <div class="fernroot-soft-scrim"></div>
    </div>

    <div class="fernroot-content">
    <div class="landing-section-heading">
        <div class="landing-eyebrow"><span class="landing-eyebrow-dot"></span> A BETTER WAY TO TAKE CARE OF CAMPUS</div>
        <h2>Small details. <span>Big difference.</span></h2>
        <p>From the first request to the final check, everyone knows what needs care and what’s already taken care of.</p>
    </div>

    <div class="landing-pulse-strip" aria-label="CampusCare highlights">
        <div class="pulse-chip"><span class="pulse-chip-dot"></span><strong>14 Zones</strong><small>360° &amp; 3D Campus Coverage</small></div>
        <div class="pulse-chip"><span class="pulse-chip-dot"></span><strong>3-Step Flow</strong><small>Report · Assign · Complete</small></div>
        <div class="pulse-chip"><span class="pulse-chip-dot"></span><strong>Live Tracking</strong><small>Clear Status at Every Stage</small></div>
        <div class="pulse-chip"><span class="pulse-chip-dot"></span><strong>Team Sync</strong><small>Staff Schedules &amp; Reports</small></div>
    </div>

    <div class="landing-feature-grid">
        <article class="landing-feature">
            <span class="feature-icon feature-purple"><i class="bi bi-chat-square-text"></i></span>
            <h3>Ask for a clean</h3>
            <p>Report a location and describe what needs attention. Follow your request while the team reviews it.</p>
            <div class="feature-mini-ui feature-mini-tags" aria-hidden="true">
                <span><i class="bi bi-geo-alt"></i> Main Block</span>
                <span class="is-highlighted"><i class="bi bi-stars"></i> Library</span>
                <span><i class="bi bi-cup-hot"></i> Mess</span>
            </div>
            <a href="<?php echo e(route('login')); ?>">Make a request <i class="bi bi-arrow-up-right"></i></a>
        </article>

        <article class="landing-feature">
            <span class="feature-icon feature-pink"><i class="bi bi-kanban"></i></span>
            <h3>Keep work moving</h3>
            <p>Facilities teams can review requests, assign staff, set priorities and track tasks as they progress.</p>
            <div class="feature-mini-ui feature-mini-flow" aria-hidden="true">
                <span>Assigned</span>
                <div class="mini-progress-track"><i></i></div>
                <span class="is-done"><i class="bi bi-check2"></i> Ready</span>
            </div>
            <a href="<?php echo e(route('login')); ?>">Team sign in <i class="bi bi-arrow-up-right"></i></a>
        </article>

        <article class="landing-feature">
            <span class="feature-icon feature-lilac"><i class="bi bi-graph-up-arrow"></i></span>
            <h3>See the whole picture</h3>
            <p>Get a clear view of schedules, status and reports so campus spaces stay ready for the day.</p>
            <div class="feature-mini-ui feature-mini-bars" aria-hidden="true">
                <span></span><span></span><span></span><span></span><span></span><span></span>
            </div>
            <a href="#how-it-works">Explore the workflow <i class="bi bi-arrow-down-right"></i></a>
        </article>
    </div>
    </div>
</section>

<div class="kingfisher-unified-zone" id="kingfisherZone">
    <div class="how-video-backdrop" aria-hidden="true">
        <video class="how-kingfisher-video" id="howKingfisherVideo" src="https://thinkingods.com/demos/kingfisher-hero/hero.mp4" muted loop autoplay playsinline preload="metadata" crossorigin="anonymous"></video>
        <div class="how-video-scrim"></div>
    </div>

<section class="landing-how" id="how-it-works">
    <div class="how-bg-glow" aria-hidden="true"></div>
    <div class="how-copy">
        <div class="landing-eyebrow"><span class="landing-eyebrow-dot"></span> SIMPLE FROM START TO FINISH</div>
        <h2>From “needs attention”<br>to <span>“all taken care of.”</span></h2>
        <p>CampusCare gives every request a clear next step and every team member a shared view of the work.</p>
        <div class="how-live-pill" id="howLivePill"><span class="how-live-dot"></span> <span>Step 01 · Share what needs care</span></div>
        <a href="<?php echo e(route('login')); ?>" class="btn btn-primary landing-main-cta">Get started <i class="bi bi-arrow-right"></i></a>
    </div>
    <div class="how-steps" id="howInteractiveSteps">
        <div class="how-step is-active" data-how-step="0" data-step-label="Step 01 · Share what needs care">
            <span class="step-number">01</span>
            <span class="step-icon step-purple"><i class="bi bi-pencil-square"></i></span>
            <span><strong>Share what needs care</strong><small>Campus users choose a location and tell the team what they noticed.</small></span>
            <span class="step-arrow"><i class="bi bi-chevron-right"></i></span>
        </div>
        <div class="how-connector"><i></i></div>
        <div class="how-step" data-how-step="1" data-step-label="Step 02 · Review and assign">
            <span class="step-number">02</span>
            <span class="step-icon step-pink"><i class="bi bi-person-check"></i></span>
            <span><strong>Review and assign</strong><small>An administrator reviews the request and assigns an available staff member.</small></span>
            <span class="step-arrow"><i class="bi bi-chevron-right"></i></span>
        </div>
        <div class="how-connector"><i></i></div>
        <div class="how-step" data-how-step="2" data-step-label="Step 03 · Track it through completion">
            <span class="step-number">03</span>
            <span class="step-icon step-green"><i class="bi bi-stars"></i></span>
            <span><strong>Track it through completion</strong><small>Follow progress and see when the space is ready again.</small></span>
            <span class="step-arrow"><i class="bi bi-check2-circle"></i></span>
        </div>
        <div class="how-live-footer" aria-hidden="true">
            <span class="how-stage-tag is-active" data-how-dot="0">Reported</span>
            <span class="how-stage-line"></span>
            <span class="how-stage-tag" data-how-dot="1">Assigned</span>
            <span class="how-stage-line"></span>
            <span class="how-stage-tag" data-how-dot="2">Space Ready</span>
        </div>
    </div>
</section>

<section class="landing-bottom-cta" id="ctaLiquidCard">
    <div class="cta-liquid-backdrop" aria-hidden="true">
        <span class="cta-liquid-orb orb-a"></span>
        <span class="cta-liquid-orb orb-b"></span>
        <span class="cta-liquid-orb orb-c"></span>
        <span class="cta-liquid-sheen"></span>
        <span class="cta-liquid-lens"></span>
    </div>
    <div class="cta-grid-pattern" aria-hidden="true"></div>
    <div class="cta-decoration cta-decoration-one"></div>
    <div class="cta-decoration cta-decoration-two"></div>
    <div class="cta-float-badge badge-left" aria-hidden="true"><i class="bi bi-building-check"></i> Main Building · Clean</div>
    <div class="cta-float-badge badge-right" aria-hidden="true"><i class="bi bi-stars"></i> Central Library · Ready</div>
    <div class="landing-eyebrow">LET’S TAKE CARE OF CAMPUS</div>
    <h2>A little care goes a long way.</h2>
    <p>Sign in with your campus account and help keep every shared space welcoming.</p>
    <a href="<?php echo e(auth()->check() ? route('dashboard') : route('login')); ?>" class="btn landing-white-cta"><?php echo e(auth()->check() ? 'Open your Dashboard' : 'Sign in to your account'); ?> <i class="bi bi-arrow-right"></i></a>
</section>
</div>
</div>

<script>
(() => {
    const curtain = document.getElementById('peacockIntro');
    const video = document.getElementById('peacockVideo');
    const canvas = document.getElementById('peacockFx');
    const veil = document.getElementById('peacockVeil');
    const playBtn = document.getElementById('peacockPlayBtn');
    const replayBtn = document.getElementById('replayPeacockBtn');
    if (!curtain || !video || !canvas || !veil) return;

    const ctx = canvas.getContext('2d');
    const reduceMotion = matchMedia('(prefers-reduced-motion: reduce)').matches;

    // Timing knob: update REVEAL_AT if the feather fan in your clip opens at a different second
    const REVEAL_AT = 6.0;
    const HOLD_AFTER_REVEAL_MS = 2150;
    const FALLBACK_MS = 12000;

    const PALETTE = ['#E8C76A', '#B8862A', '#0E7A5F', '#14B8A6', '#1F55A8', '#F7F5EE'];

    let revealed = false;
    let transitioning = false;
    let sampled = false;
    let holdTimer = null;
    let fallbackTimer = null;
    let w = 0, h = 0, dpr = 1;
    let particles = [];
    let rafId = null;

    function resize() {
        dpr = Math.min(window.devicePixelRatio || 1, 2);
        w = canvas.clientWidth || window.innerWidth;
        h = canvas.clientHeight || window.innerHeight;
        canvas.width = Math.round(w * dpr);
        canvas.height = Math.round(h * dpr);
        ctx.setTransform(dpr, 0, 0, dpr, 0, 0);
    }

    function spawn(mode, ox, oy) {
        const cx = ox ?? w * 0.5;
        const cy = oy ?? h * 0.45;
        const angle = Math.random() * Math.PI * 2;
        const speed = mode === 'burst' ? (Math.random() * 6.8 + 2.0) : (Math.random() * 1.1 + 0.35);
        return {
            x: mode === 'ambient' ? (cx + (Math.random() - 0.5) * w * 0.65) : (cx + (Math.random() - 0.5) * 40),
            y: mode === 'ambient' ? (cy + (Math.random() - 0.5) * h * 0.45) : (cy + (Math.random() - 0.5) * 32),
            vx: Math.cos(angle) * speed,
            vy: Math.sin(angle) * speed - (mode === 'burst' ? 1.5 : 0.4),
            r: mode === 'burst' ? (Math.random() * 4.8 + 1.5) : (Math.random() * 2.4 + 0.8),
            maxA: mode === 'burst' ? (Math.random() * 0.45 + 0.55) : (Math.random() * 0.4 + 0.25),
            life: 0,
            ttl: mode === 'burst' ? (44 + Math.random() * 40) : (85 + Math.random() * 80),
            color: PALETTE[(Math.random() * PALETTE.length) | 0],
            swirl: (Math.random() - 0.5) * 0.08,
            mode
        };
    }

    function tick() {
        ctx.clearRect(0, 0, w, h);

        if (revealed && !transitioning && particles.length < 44 && Math.random() < 0.42) {
            particles.push(spawn('ambient'));
        }

        for (let i = particles.length - 1; i >= 0; i--) {
            const p = particles[i];
            p.life++;

            if (p.mode === 'burst') {
                const cos = Math.cos(p.swirl);
                const sin = Math.sin(p.swirl);
                const nvx = (p.vx * cos - p.vy * sin) * 1.03;
                const nvy = (p.vx * sin + p.vy * cos) * 1.03 - 0.04;
                p.vx = nvx;
                p.vy = nvy;
            } else {
                p.vx += Math.sin(p.life * 0.05 + i) * 0.014;
                p.vy -= 0.008;
            }

            p.x += p.vx;
            p.y += p.vy;

            const t = p.life / p.ttl;
            const env = t < 0.2 ? (t / 0.2) : Math.max(0, 1 - (t - 0.2) / 0.8);

            ctx.save();
            ctx.globalAlpha = p.maxA * env;
            ctx.fillStyle = p.color;
            ctx.shadowBlur = p.mode === 'burst' ? 15 : 7;
            ctx.shadowColor = p.color;
            ctx.beginPath();
            ctx.arc(p.x, p.y, p.r, 0, Math.PI * 2);
            ctx.fill();

            if (p.mode === 'burst') {
                ctx.strokeStyle = p.color;
                ctx.lineWidth = Math.max(0.8, p.r * 0.4);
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

        if (particles.length > 0 || (revealed && !curtain.classList.contains('is-dismissed'))) {
            rafId = requestAnimationFrame(tick);
        } else {
            rafId = null;
        }
    }

    function ensureLoop() {
        if (!rafId && !reduceMotion) {
            rafId = requestAnimationFrame(tick);
        }
    }

    function sampleBg() {
        if (sampled || !video.videoWidth || !video.videoHeight) return;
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
                curtain.style.setProperty('--peacock-bg', `rgb(${r}, ${gr}, ${b})`);
                sampled = true;
            }
        } catch (_) {}
    }

    function dismissIntoCampusCare(cx, cy) {
        if (transitioning || curtain.classList.contains('is-dismissed')) return;
        transitioning = true;
        clearTimeout(holdTimer);
        clearTimeout(fallbackTimer);

        const px = typeof cx === 'number' ? cx : w * 0.5;
        const py = typeof cy === 'number' ? cy : h * 0.45;
        curtain.style.setProperty('--px', `${Math.round(px)}px`);
        curtain.style.setProperty('--py', `${Math.round(py)}px`);

        if (!reduceMotion) {
            for (let i = 0; i < 160; i++) {
                particles.push(spawn('burst', px, py));
            }
            ensureLoop();
        }

        curtain.classList.add('is-transitioning');
        requestAnimationFrame(() => veil.classList.add('is-active'));

        setTimeout(() => {
            curtain.classList.add('is-dismissed');
            curtain.setAttribute('aria-hidden', 'true');
            document.body.classList.remove('peacock-active');
            document.body.classList.add('peacock-finished');
            try { video.pause(); } catch (_) {}
        }, reduceMotion ? 60 : 960);
    }

    function revealWelcome() {
        if (revealed || curtain.classList.contains('is-dismissed')) return;
        revealed = true;
        curtain.classList.add('is-revealed');

        if (!reduceMotion) {
            for (let i = 0; i < 36; i++) {
                particles.push(spawn('ambient'));
            }
            ensureLoop();
        }

        holdTimer = setTimeout(() => {
            dismissIntoCampusCare(w * 0.5, h * 0.45);
        }, reduceMotion ? 700 : HOLD_AFTER_REVEAL_MS);
    }

    function startIntro() {
        clearTimeout(holdTimer);
        clearTimeout(fallbackTimer);
        revealed = false;
        transitioning = false;
        particles = [];
        resize();

        curtain.classList.remove('is-dismissed', 'is-revealed', 'is-transitioning');
        curtain.removeAttribute('aria-hidden');
        veil.classList.remove('is-active');
        playBtn.classList.remove('is-visible');
        document.body.classList.remove('peacock-finished');
        document.body.classList.add('peacock-active');

        if (reduceMotion) {
            const snapLast = () => {
                if (isFinite(video.duration) && video.duration > 0) {
                    try { video.currentTime = Math.max(0, video.duration - 0.05); } catch (_) {}
                }
                sampleBg();
                revealWelcome();
            };
            if (video.readyState >= 1) snapLast();
            else video.addEventListener('loadedmetadata', snapLast, { once: true });
        } else {
            try { video.currentTime = 0; } catch (_) {}
            video.muted = true;
            const p = video.play();
            if (p && typeof p.catch === 'function') {
                p.catch(() => {
                    playBtn.classList.add('is-visible');
                });
            }
            fallbackTimer = setTimeout(() => {
                if (!revealed) revealWelcome();
            }, FALLBACK_MS);
        }
    }

    window.addEventListener('resize', resize);

    playBtn.addEventListener('click', (e) => {
        e.stopPropagation();
        playBtn.classList.remove('is-visible');
        video.muted = true;
        video.play().catch(() => {});
    });

    curtain.addEventListener('click', (e) => {
        if (e.target.closest('#peacockPlayBtn')) return;
        revealWelcome();
        dismissIntoCampusCare(e.clientX, e.clientY);
    });

    video.addEventListener('loadeddata', sampleBg);
    video.addEventListener('timeupdate', () => {
        if (!revealed && video.currentTime >= REVEAL_AT) {
            revealWelcome();
        }
    });
    video.addEventListener('ended', revealWelcome);
    video.addEventListener('error', revealWelcome);

    if (replayBtn) {
        replayBtn.addEventListener('click', () => {
            window.scrollTo({ top: 0, behavior: 'auto' });
            startIntro();
        });
    }

    if (!curtain.classList.contains('is-dismissed')) {
        startIntro();
    }
})();

(() => {
    const section = document.getElementById('features');
    const bg = document.getElementById('fernrootBg');
    const stage = document.getElementById('fernrootLogStage');
    if (!section || !bg || !stage) return;

    const reduce = matchMedia('(prefers-reduced-motion: reduce)').matches;
    const AXIS = -16.6 * Math.PI / 180;
    const AX = Math.cos(AXIS);
    const AY = Math.sin(AXIS);
    const PAR = 0.065;
    const PAR_LERP = 0.07;
    const REV_LERP = 0.1;
    const WIPE_MS = 2200;
    const SLIDE_MS = 2800;
    const SLIDE = 0.1;
    const BRUSH_URL = 'https://thinkingods.com/demos/fernroot-hero/assets/brush-wipe.webp';

    let maskOk = true;
    let W = bg.clientWidth || section.clientWidth;
    let H = bg.clientHeight || section.clientHeight;
    let inView = false;
    let activeSweep = false;
    let started = false;
    let rafId = null;

    const m = { x: W * 0.5, y: H * 0.5, tx: W * 0.5, ty: H * 0.5, seen: false };
    const par = { d: 0, target: 0 };
    const intro = { on: false, t0: 0, done: false };
    const last = {};

    function setVar(k, v) {
        if (last[k] !== v) {
            last[k] = v;
            bg.style.setProperty(k, v);
        }
    }

    function measure() {
        W = bg.clientWidth || section.clientWidth;
        H = bg.clientHeight || section.clientHeight;
    }

    function clamp(v, a, b) {
        return Math.max(a, Math.min(b, v));
    }

    function easeOut(t, p) {
        return 1 - Math.pow(1 - t, p);
    }

    function frame(now) {
        let slide = 0;

        if (intro.on) {
            const t = now - intro.t0;
            const pw = easeOut(clamp(t / WIPE_MS, 0, 1), 1.75);
            const ps = easeOut(clamp(t / SLIDE_MS, 0, 1), 4);
            const ew = Math.max(240, 0.82 * H);
            setVar('--ew', `${ew.toFixed(1)}px`);
            setVar('--ix', `${(W - pw * (W + ew)).toFixed(1)}px`);
            slide = (1 - ps) * SLIDE * W;

            if (t >= Math.max(WIPE_MS, SLIDE_MS)) {
                intro.on = false;
                intro.done = true;
                stage.classList.add('done');
            }
        }

        // Gentle self-sweep along the timber grain when pointer hasn't hovered yet
        if (!m.seen && activeSweep) {
            const s = Math.sin(now / 1700);
            const x = W * (0.5 + 0.28 * s);
            const y = H * 0.52 + (x - W * 0.44) * Math.tan(AXIS);
            m.tx = x;
            m.ty = y;
        }

        m.x += (m.tx - m.x) * REV_LERP;
        m.y += (m.ty - m.y) * REV_LERP;
        setVar('--mx', `${m.x.toFixed(1)}px`);
        setVar('--my', `${m.y.toFixed(1)}px`);

        par.d += (par.target - par.d) * PAR_LERP;
        const dist = (reduce ? 0 : par.d * PAR * W) + slide;
        setVar('--tx', `${(dist * AX).toFixed(2)}px`);
        setVar('--ty', `${(dist * AY).toFixed(2)}px`);

        if (inView || intro.on) {
            rafId = requestAnimationFrame(frame);
        } else {
            rafId = null;
        }
    }

    function startLoop() {
        if (!rafId) {
            rafId = requestAnimationFrame(frame);
        }
    }

    function bootFernroot() {
        if (started) return;
        started = true;
        measure();
        if (reduce || !maskOk) {
            stage.classList.add('done');
            bg.classList.add('is-in');
            intro.done = true;
            activeSweep = !reduce;
            startLoop();
            return;
        }
        bg.classList.add('is-in');
        intro.on = true;
        intro.t0 = performance.now();
        activeSweep = true;
        startLoop();
    }

    window.addEventListener('resize', measure);

    section.addEventListener('pointermove', (e) => {
        const rect = bg.getBoundingClientRect();
        m.seen = true;
        m.tx = e.clientX - rect.left;
        m.ty = e.clientY - rect.top;
        par.target = -clamp((m.tx - W / 2) / (W / 2), -1, 1);
    }, { passive: true });

    section.addEventListener('pointerleave', () => {
        par.target = 0;
        m.seen = false;
    });

    fetch(BRUSH_URL, { mode: 'cors' })
        .then((r) => { if (!r.ok) maskOk = false; })
        .catch(() => { maskOk = false; });

    if ('IntersectionObserver' in window) {
        const io = new IntersectionObserver((entries) => {
            entries.forEach((entry) => {
                inView = entry.isIntersecting;
                if (inView) {
                    if (!started) bootFernroot();
                    else startLoop();
                }
            });
        }, { threshold: 0.12 });
        io.observe(section);
    } else {
        inView = true;
        bootFernroot();
    }
})();

(() => {
    const howSec = document.getElementById('kingfisherZone') || document.getElementById('how-it-works');
    const kfVid = document.getElementById('howKingfisherVideo');
    if (!howSec || !kfVid) return;

    const reduce = matchMedia('(prefers-reduced-motion: reduce)').matches;
    kfVid.muted = true;

    const ensureKf = () => {
        if (reduce) {
            try { kfVid.pause(); } catch (_) {}
            return;
        }
        kfVid.play().catch(() => {});
    };

    if ('IntersectionObserver' in window) {
        const kio = new IntersectionObserver((entries) => {
            entries.forEach((e) => {
                if (e.isIntersecting) ensureKf();
            });
        }, { threshold: 0.08 });
        kio.observe(howSec);
    } else {
        ensureKf();
    }
})();

(() => {
    const cta = document.getElementById('ctaLiquidCard');
    if (!cta) return;
    cta.addEventListener('pointermove', (e) => {
        const r = cta.getBoundingClientRect();
        cta.style.setProperty('--cta-mx', `${(e.clientX - r.left).toFixed(1)}px`);
        cta.style.setProperty('--cta-my', `${(e.clientY - r.top).toFixed(1)}px`);
    }, { passive: true });
    cta.addEventListener('pointerleave', () => {
        cta.style.setProperty('--cta-mx', '50%');
        cta.style.setProperty('--cta-my', '50%');
    });
})();
</script>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.public', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\laragon\www\campus-cleaning\resources\views/home.blade.php ENDPATH**/ ?>