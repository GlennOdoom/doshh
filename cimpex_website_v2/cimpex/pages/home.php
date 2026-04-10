<!-- ── Hero ───────────────────────────────────────────────────── -->
<section class="hero bg-section" style="--section-bg: url('assets/pictures/coverman.png')">
    <div class="hero-bg-orb hero-bg-orb-1"></div>
    <div class="hero-bg-orb hero-bg-orb-2"></div>
    <div class="hero-grid"></div>

    <div class="hero-content">
        <div class="hero-eyebrow">Project Advisory &amp; International Consultancy</div>
        <h1 class="hero-title">
            Building a<br>
            <em>Better Tomorrow</em><br>
            <strong>With You.</strong>
        </h1>
        <p class="hero-desc">
            End-to-end advisory, EPC contracting, and financing solutions for infrastructure, renewable energy, and development projects across Africa, the Middle East, and beyond.
        </p>
        <div class="hero-actions">
            <a href="index.php?page=services" class="btn-primary">Explore Services →</a>
            <a href="index.php?page=contact" class="btn-outline">Get In Touch</a>
        </div>
    </div>

    <div class="hero-visual">
        <div class="hero-stat-card">
            <div class="stat-icon">⚡</div>
            <div>
                <div class="stat-num" data-count="40" data-suffix="+">40+</div>
                <div class="stat-label">Years Combined Experience</div>
            </div>
        </div>
        <div class="hero-stat-card">
            <div class="stat-icon">🌍</div>
            <div>
                <div class="stat-num" data-count="15" data-suffix="+">15+</div>
                <div class="stat-label">Countries Served</div>
            </div>
        </div>
        <div class="hero-stat-card">
            <div class="stat-icon">🏗</div>
            <div>
                <div class="stat-num" data-count="100" data-suffix="%">100%</div>
                <div class="stat-label">Finance Packages Available</div>
            </div>
        </div>
        <div class="hero-stat-card">
            <div class="stat-icon">♻️</div>
            <div>
                <div class="stat-num">Zero</div>
                <div class="stat-label">Waste — Our W2E Goal</div>
            </div>
        </div>
    </div>
</section>

<!-- ── What We Do ────────────────────────────────────────────── -->
<div class="section">
    <div class="section-label">What We Do</div>
    <h2 class="section-title">Integrated Solutions Across<br><em>The Full Project Lifecycle</em></h2>
    <p class="section-desc">From feasibility and financing to engineering, construction, and operations — we manage complexity so our clients can focus on results.</p>

    <div class="cards-grid">
        <?php
        $offerings = [
            ['🏗', 'EPC Contracting',    'Full Engineering, Procurement & Construction responsibility — on time, on budget.'],
            ['☀️', 'Renewable Energy',   'Solar, wind, microgrids, and battery storage for on-grid and off-grid applications.'],
            ['💧', 'Water Treatment',    'Complete water supply, wastewater, and treatment infrastructure from design to delivery.'],
            ['🔥', 'Waste to Energy',    '100% zero-waste incineration and gasification systems that generate electricity from refuse.'],
            ['🏙', 'Smart Cities',       'Masterplan design, smart poles, LED street lighting, and urban infrastructure development.'],
            ['💰', 'Project Finance',    'EPC, PPP, PPA, BOO, and BOOT financing structures — 100% funding packages arranged.'],
        ];
        foreach ($offerings as $item): ?>
            <div class="card fade-up">
                <div class="card-icon"><?= $item[0] ?></div>
                <div class="card-title"><?= $item[1] ?></div>
                <p class="card-text"><?= $item[2] ?></p>
            </div>
        <?php endforeach; ?>
    </div>
</div>

<hr class="divider">

<!-- ── Africa Off-Grid ───────────────────────────────────────── -->
<div class="section-dark">
    <div class="section-inner" style="display:grid;grid-template-columns:1fr 1fr;gap:5rem;align-items:center;">
        <div>
            <div class="section-label">Africa Focus</div>
            <h2 class="section-title section-title-light">Powering Rural Africa<br><em>Off the Grid</em></h2>
            <p class="section-desc section-desc-light">
                Half of Africa's population lacks electricity access. Cimpex delivers solar-powered microgrids and 15 MW battery storage systems to remote villages, bringing energy independence where the grid cannot reach.
            </p>
            <a href="index.php?page=projects" class="btn-outline">View Projects →</a>
        </div>
        <div style="display:flex;flex-direction:column;gap:0.875rem;">
            <?php
            $africa = [
                ['🌍', '54 Nations', 'African countries within our project scope'],
                ['⚡', '15 MW',      'Microgrid battery storage capacity'],
                ['🏘', '100s',       'Villages electrified and growing'],
                ['💡', '50%',        'Of Africans without power — we\'re changing that'],
            ];
            foreach ($africa as $s): ?>
                <div class="finance-type fade-up">
                    <div style="display:flex;align-items:center;gap:1rem;">
                        <span style="font-size:1.4rem;flex-shrink:0"><?= $s[0] ?></span>
                        <div>
                            <div class="finance-type-title"><?= $s[1] ?></div>
                            <p><?= $s[2] ?></p>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</div>

<!-- ── Team ──────────────────────────────────────────────────── -->
<div class="section-full">
    <div class="section-inner">
        <div class="section-label">Leadership</div>
        <h2 class="section-title">Guided by <em>Expert Hands</em></h2>
        <p class="section-desc">Decades of international project management, consultancy, and financial structuring experience.</p>

        <div class="team-cards">
            <div class="team-card fade-up">
                <div class="team-avatar">HJ</div>
                <div class="team-name">Mr. Hilal Jaafar</div>
                <div class="team-role">Director</div>
            </div>
            <div class="team-card fade-up">
                <div class="team-avatar">KS</div>
                <div class="team-name">Mr. Kariem Saeed</div>
                <div class="team-role">International Consultant</div>
            </div>
            <div class="team-card fade-up">
                <div class="team-avatar">FI</div>
                <div class="team-name">Mr. Felix Ideva</div>
                <div class="team-role">Project Consultant — West Africa</div>
            </div>
        </div>
    </div>
</div>

<!-- ── CTA Strip ─────────────────────────────────────────────── -->
<div class="cta-strip">
    <div class="cta-strip-inner">
        <h2>Ready to Build Something Great?</h2>
        <p>Contact our team to discuss your next infrastructure, energy, or development project.</p>
        <a href="index.php?page=contact" class="btn-dark">Get In Touch →</a>
    </div>
</div>
