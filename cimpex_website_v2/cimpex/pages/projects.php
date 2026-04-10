<!-- ── Page Hero ─────────────────────────────────────────────────── -->
<div class="page-hero">
    <div class="page-hero-inner">
        <div class="page-hero-label">Our Work</div>
        <h1 class="page-hero-title">Projects That <em>Shape Nations</em></h1>
        <p class="page-hero-desc">A portfolio spanning renewable energy, water, waste-to-energy, infrastructure, and smart city development across Africa, the Middle East, and beyond.</p>
    </div>
</div>

<!-- ── Project Grid ───────────────────────────────────────────────── -->
<div class="section">
    <div class="section-label">Featured Projects</div>
    <h2 class="section-title">Business Projects <em>&amp; Solutions</em></h2>

    <div class="project-grid" style="margin-top:2.5rem;">
        <?php
        $projects = [
            ['☀️', 'West Africa', 'Solar Microgrid Programme', 'Off-grid 15 MW battery storage microgrids delivering energy independence to rural communities across West Africa.'],
            ['🔋', 'Sub-Saharan Africa', 'Off-Grid Battery Storage', '1 MW Power Storage Battery systems providing stable power for telecom towers and community grids in off-grid areas.'],
            ['💧', 'MENA Region', 'Water Treatment Plant', 'Full-cycle water treatment covering supply, purification, and wastewater management for a major municipality.'],
            ['🔥', 'West Africa', 'Waste-to-Energy Plant', '100% zero-waste incineration facility generating electricity from municipal refuse, with ash bricks for construction.'],
            ['⚡', 'Transmission & Distribution', 'Power Grid Upgrade', 'High-voltage transmission infrastructure, HVAC and FACTS solutions, grid planning and energy assessments.'],
            ['🌬', 'Coastal Region', 'Windfarm Station', 'Onshore wind farm development providing clean, reliable electricity for regional grids.'],
            ['🏙', 'Urban Development', 'Smart City Masterplan', 'Designing a smart city with LED street lighting, smart poles, CCTV surveillance, and integrated management systems.'],
            ['🏗', 'Infrastructure', 'Airport Development', 'Full EPC and advisory services for the design, procurement, and construction of regional aviation infrastructure.'],
            ['🌊', 'Hydro Power', 'Gordon Butte (USA)', 'Pumped storage hydropower project development, combining dam safety, rehabilitation, and energy storage integration.'],
        ];
        foreach ($projects as $p): ?>
            <div class="project-card fade-up">
                <div class="project-emoji"><?= $p[0] ?></div>
                <div class="project-region"><?= $p[1] ?></div>
                <div class="project-name"><?= $p[2] ?></div>
                <p class="project-desc"><?= $p[3] ?></p>
            </div>
        <?php endforeach; ?>
    </div>
</div>

<hr class="divider">

<!-- ── Sectors ────────────────────────────────────────────────────── -->
<div class="section-dark">
    <div class="section-inner">
        <div class="section-label">Sectors We Serve</div>
        <h2 class="section-title section-title-light">Everything a Nation <em>Needs to Grow</em></h2>
        <p class="section-desc section-desc-light">We concentrate on the sectors that move economies forward and improve quality of life for citizens.</p>

        <div style="display:grid;grid-template-columns:repeat(4,1fr);gap:1rem;margin-top:2rem;">
            <?php
            $sectors = ['⚡ Renewable Energy','💧 Water & Sanitation','🔥 Waste Management','🏗 Infrastructure','✈️ Airports','🏥 Hospitals','🎓 Universities','🏘 Housing','🔌 Electric Power','🌬 Wind Energy','☀️ Solar Energy','🔋 Energy Storage','📡 Telecom Towers','🛣 Highways & Roads','🌊 Hydro Power','🏭 Industrial'];
            foreach ($sectors as $s): ?>
                <div style="background:rgba(255,255,255,0.05);border:1px solid rgba(58,181,212,0.15);border-radius:4px;padding:1rem 1.25rem;font-size:0.85rem;color:rgba(255,255,255,0.75);font-family:var(--font-cond);letter-spacing:0.05em;" class="fade-up"><?= $s ?></div>
            <?php endforeach; ?>
        </div>
    </div>
</div>

<!-- ── Local Management ───────────────────────────────────────────── -->
<div class="section">
    <div class="section-label">Project Delivery</div>
    <h2 class="section-title">Local Administration <em>&amp; Management</em></h2>
    <p class="section-desc">During, before, and after kick-off, Cimpex provides comprehensive local management support to ensure every project moves as planned.</p>

    <div class="cards-grid">
        <?php
        $mgmt = [
            ['🔗', 'Interface Management', 'Systematic methodology for working with multiple contractors and clients — streamlining communication and monitoring progress.'],
            ['🤝', 'Community Relations', 'Building and maintaining mutually beneficial relationships with local communities for long-term project success.'],
            ['👥', 'Stakeholder Management', 'Developing appropriate strategies to effectively engage stakeholders throughout the full project lifecycle.'],
            ['🗺', 'Political Navigation', 'Expert handling of political aspects, social effects, and planning requirements in complex environments.'],
            ['📡', 'Communication', 'Clear, structured communication frameworks ensuring all parties remain aligned throughout delivery.'],
            ['⚡', 'Problem Resolution', 'Rapid resolution of complex problems as they arise, keeping projects on schedule and within budget.'],
        ];
        foreach ($mgmt as $m): ?>
            <div class="card fade-up">
                <div class="card-icon"><?= $m[0] ?></div>
                <div class="card-title"><?= $m[1] ?></div>
                <p class="card-text"><?= $m[2] ?></p>
            </div>
        <?php endforeach; ?>
    </div>
</div>
