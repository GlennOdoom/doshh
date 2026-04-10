<!-- ── Page Hero ─────────────────────────────────────────────────── -->
<div class="page-hero">
    <div class="page-hero-inner">
        <div class="page-hero-label">Who We Are</div>
        <h1 class="page-hero-title">International Expertise,<br><em>Local Understanding</em></h1>
        <p class="page-hero-desc">Cimpex Ltd is a Professional Project Advisory &amp; International Consultancy serving Developers, EPC Contractors, and Investment &amp; Financier companies worldwide.</p>
    </div>
</div>

<!-- ── Mission ───────────────────────────────────────────────────── -->
<div class="section">
    <div class="about-split">
        <div class="about-visual">
            <div class="about-stat">
                <div class="about-stat-num">40+</div>
                <div class="about-stat-label">Years of Combined<br>Industry Experience</div>
            </div>
            <div style="height:1px;background:rgba(255,255,255,0.1);"></div>
            <div class="about-stat">
                <div class="about-stat-num">100%</div>
                <div class="about-stat-label">Finance Packages<br>Available</div>
            </div>
            <div style="height:1px;background:rgba(255,255,255,0.1);"></div>
            <div class="about-stat">
                <div class="about-stat-num">15+</div>
                <div class="about-stat-label">Nations Served<br>Across 3 Continents</div>
            </div>
        </div>

        <div>
            <div class="section-label">Our Mission</div>
            <h2 class="section-title">Building Nations, <em>Creating Legacies</em></h2>
            <p style="font-size:0.95rem;color:var(--gray-dk);line-height:1.8;margin-bottom:1.25rem;">
                Cimpex Ltd focuses on projects that result in economic stimulation and job growth through infrastructure development that has a positive environmental and humanitarian impact on nations.
            </p>
            <p style="font-size:0.95rem;color:var(--gray-dk);line-height:1.8;margin-bottom:1.25rem;">
                Typical projects include refineries, hospitals, electric power plants, water treatment facilities, and infrastructure in general. We concentrate on almost anything a nation needs to grow while creating an improved quality of life for its citizens.
            </p>
            <p style="font-size:0.95rem;color:var(--gray-dk);line-height:1.8;">
                Our in-house project finance experts facilitate project finance arrangements to deliver appropriate financial solutions that support government projects of any size or scope.
            </p>
        </div>
    </div>
</div>

<hr class="divider">

<!-- ── Values ────────────────────────────────────────────────────── -->
<div class="section-full">
    <div class="section-inner">
        <div class="section-label">Our Values</div>
        <h2 class="section-title">Great Things Are Done <em>By Teamwork</em></h2>
        <div class="cards-grid" style="margin-top:2.5rem;">
            <?php
            $values = [
                ['💡', 'Fresh Ideas', 'We bring innovative, never-before-seen approaches to every challenge our clients face.'],
                ['🔧', 'Problem Solving', 'We navigate complexity to deliver practical, workable solutions on time and on budget.'],
                ['🎯', 'Creative Thinking', 'We introduce creative concepts tailored specifically to buyers and clients\' unique needs.'],
                ['🤝', 'Solution-Finding', 'We have the ability to find solutions to the challenges our clients face, however difficult.'],
                ['✅', 'Client Satisfaction', 'We find and create solutions that satisfy our clients completely and sustainably.'],
                ['🔍', 'Problem Resolution', 'We search proactively for solutions before problems arise, not just when they surface.'],
            ];
            foreach ($values as $v): ?>
                <div class="card fade-up">
                    <div class="card-icon"><?= $v[0] ?></div>
                    <div class="card-title"><?= $v[1] ?></div>
                    <p class="card-text"><?= $v[2] ?></p>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</div>

<!-- ── Team ───────────────────────────────────────────────────────── -->
<div class="section">
    <div class="section-label">Leadership</div>
    <h2 class="section-title">The Team Behind <em>Cimpex</em></h2>
    <p class="section-desc">Our leadership brings together decades of international consultancy, project management, and financial structuring expertise.</p>

    <div class="team-cards" style="grid-template-columns:repeat(3,1fr);">
        <div class="team-card fade-up">
            <div class="team-avatar">HJ</div>
            <div class="team-name">Mr. Hilal Jaafar</div>
            <div class="team-role">Director</div>
            <p style="margin-top:0.75rem;font-size:0.85rem;color:var(--gray);line-height:1.6;">Leads Cimpex Ltd with a wealth of experience in international project advisory and consultancy across the Middle East and Africa.</p>
        </div>
        <div class="team-card fade-up">
            <div class="team-avatar">KS</div>
            <div class="team-name">Mr. Kariem Saeed</div>
            <div class="team-role">International Consultant</div>
            <p style="margin-top:0.75rem;font-size:0.85rem;color:var(--gray);line-height:1.6;">Specialist in international markets, financing structures, and cross-border project development and execution.</p>
        </div>
        <div class="team-card fade-up">
            <div class="team-avatar">FI</div>
            <div class="team-name">Mr. Felix Ideva</div>
            <div class="team-role">Project Consultant — West Africa</div>
            <p style="margin-top:0.75rem;font-size:0.85rem;color:var(--gray);line-height:1.6;">Expert in West African infrastructure markets, community relations, and stakeholder engagement for complex development projects.</p>
        </div>
    </div>
</div>

<!-- ── Location ───────────────────────────────────────────────────── -->
<div class="section-dark">
    <div class="section-inner" style="text-align:center;">
        <div class="section-label" style="justify-content:center;">Based In</div>
        <h2 class="section-title section-title-light" style="text-align:center;">Beirut, <em>Lebanon</em></h2>
        <p class="section-desc section-desc-light" style="margin:0 auto 3rem;text-align:center;">
            Tour De Lyon, Lyon Street, Hamra, Second Floor, Section 18 — Beirut, Lebanon<br>
            <a href="mailto:hilal96@hotmail.co.uk" style="color:var(--cyan);">hilal96@hotmail.co.uk</a> &nbsp;|&nbsp;
            <a href="tel:+9611755772" style="color:var(--cyan);">+961.1.755.772</a>
        </p>
        <a href="index.php?page=contact" class="btn-primary">Contact Our Team</a>
    </div>
</div>
