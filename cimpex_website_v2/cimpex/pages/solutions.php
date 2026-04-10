<!-- ── Page Hero ─────────────────────────────────────────────────── -->
<div section class="hero bg-section" style="--section-bg: url('assets/pictures/coverman.png')>
    <div class="page-hero-inner">
        <div class="page-hero-label">Financing Solutions</div>
        <h1 class="page-hero-title">100% Finance Packages<br><em>Arranged for You</em></h1>
        <p class="page-hero-desc">Cimpex arranges project and export finance that eliminates major risks and delivers attractive capital at low interest rates — often with no requirement for client funding from own budgets.</p>
    </div>
</div>

<!-- ── Business Model ─────────────────────────────────────────────── -->
<div class="section">
    <div class="section-label">Business Model</div>
    <h2 class="section-title">Four Paths to <em>Project Financing</em></h2>

    <div class="cards-grid" style="margin-top:2.5rem;grid-template-columns:repeat(2,1fr);">
        <?php
        $models = [
            ['EPC', '🏗', 'Engineering, Procurement &amp; Construction', 'As an EPC contractor and turnkey partner, Cimpex assumes complete responsibility for achieving project completion on time and to budget. Years of experience in project management across diverse large-scale projects make us a partner you can truly rely on.'],
            ['PPP', '🤝', 'Public-Private Partnership', 'Cimpex assumes complete responsibility for cooperative arrangements between public and private sectors, typically long-term in nature. The private party provides a public service or project and assumes substantial financial, technical, and operational risk.'],
            ['Direct Finance', '💬', 'Direct Financial Negotiation', 'Cimpex assumes complete responsibilities to ensure the manufacturer provides financing in accordance with the contract signed between parties — a direct, transparent arrangement.'],
            ['PPA', '⚡', 'Power Purchase Agreement', 'A contract between electricity generator (seller) and buyer. The PPA defines revenue and credit quality of a generating project, serving as a key instrument of project finance with many forms to suit buyer, seller, and financier needs.'],
        ];
        foreach ($models as $m): ?>
            <div class="card fade-up" style="padding:2.5rem;">
                <div style="display:flex;align-items:center;gap:1rem;margin-bottom:1.25rem;">
                    <div class="card-icon" style="margin-bottom:0;"><?= $m[1] ?></div>
                    <div>
                        <div style="font-family:var(--font-cond);font-size:0.68rem;font-weight:700;letter-spacing:0.2em;text-transform:uppercase;color:var(--cyan);"><?= $m[0] ?></div>
                        <div class="card-title" style="margin-bottom:0;"><?= $m[2] ?></div>
                    </div>
                </div>
                <p class="card-text"><?= $m[3] ?></p>
            </div>
        <?php endforeach; ?>
    </div>
</div>

<hr class="divider">

<!-- ── Finance Packages ───────────────────────────────────────────── -->
<div class="section-dark">
    <div class="section-inner">
        <div class="finance-grid">
            <div>
                <div class="section-label">Funding Packages</div>
                <h2 class="section-title section-title-light">The Funding Packages<br><em>We Arrange</em></h2>
                <p class="section-desc section-desc-light">
                    Project and export finance arrangements are put in place according to client requirements to fund vital long-term governmental projects.
                    In many cases, our partners can arrange <strong style="color:var(--cyan)">100% finance packages</strong>, relieving the client of the need to provide funding from their own budgets.
                </p>
                <a href="index.php?page=contact" class="btn-primary">Discuss Financing</a>
            </div>

            <div class="finance-types">
                <?php
                $packages = [
                    ['Short-Term Buyer Credit', 'Working capital support and short-term buyer credit lines.'],
                    ['Long-Term Buyer Credit', 'Long-term buyer credit and bond support for major projects.'],
                    ['Down Payment Financing', 'Financing for advance payments and mobilisation requirements.'],
                    ['Capital Markets', 'Infrastructure bonds and capital market instruments.'],
                    ['PPP Structures', 'Public-Private Partnership financing and co-investment arrangements.'],
                    ['PPA Agreements', 'Power Purchase Agreement structures for energy projects.'],
                    ['Grant & Concessional', 'Grant funding and concessional finance from multilateral sources.'],
                    ['Equity Investment', 'Equity participation and co-investment structures.'],
                ];
                foreach ($packages as $pkg): ?>
                    <div class="finance-type fade-up">
                        <div class="finance-type-title"><?= $pkg[0] ?></div>
                        <p><?= $pkg[1] ?></p>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </div>
</div>

<!-- ── Contract Types ─────────────────────────────────────────────── -->
<div class="section">
    <div class="section-label">Contract Structures</div>
    <h2 class="section-title">Contract Types We <em>Deliver</em></h2>
    <p class="section-desc">The financing arrangements Cimpex structures can produce a wide range of contract types tailored to the client's needs.</p>

    <div style="display:grid;grid-template-columns:repeat(3,1fr);gap:1rem;margin-top:2rem;">
        <?php
        $contracts = [
            ['EPC', 'Engineering, Procurement & Construction'],
            ['DFBO', 'Design, Finance, Build & Operate'],
            ['BOOT', 'Build, Own, Operate & Transfer'],
            ['BOO', 'Build, Own & Operate'],
            ['DBO', 'Design, Build & Operate'],
            ['DBB', 'Design, Bid & Build'],
            ['PPP', 'Public-Private Partnerships'],
            ['O&M', 'Operation & Maintenance'],
            ['Concession', 'Concession Agreements'],
        ];
        foreach ($contracts as $c): ?>
            <div style="background:var(--off-white);border:1px solid var(--gray-lt);border-radius:4px;padding:1.5rem;transition:border-color 0.3s,transform 0.3s var(--ease-out);" class="fade-up" onmouseover="this.style.borderColor='var(--cyan)';this.style.transform='translateY(-3px)'" onmouseout="this.style.borderColor='var(--gray-lt)';this.style.transform=''">
                <div style="font-family:var(--font-cond);font-size:1.2rem;font-weight:700;color:var(--navy);margin-bottom:0.3rem;"><?= $c[0] ?></div>
                <div style="font-size:0.82rem;color:var(--gray-dk);"><?= $c[1] ?></div>
            </div>
        <?php endforeach; ?>
    </div>
</div>

<!-- ── Advice Section ─────────────────────────────────────────────── -->
<div class="section-full">
    <div class="section-inner">
        <div class="section-label">Advisory Services</div>
        <h2 class="section-title">We Have Advised On <em>Transactions In</em></h2>

        <div style="display:grid;grid-template-columns:repeat(4,1fr);gap:1rem;margin-top:2rem;margin-bottom:2.5rem;">
            <?php
            $advised = ['🎓 Education','🏥 Health','🏠 University Accommodation','♻️ Waste Management','⚡ Utilities (Gas & Electric)','☀️ Renewable Energy','🌱 Biomass Energy','📡 Communication Towers'];
            foreach ($advised as $a): ?>
                <div style="background:var(--white);border:1px solid var(--gray-lt);border-radius:4px;padding:1rem 1.25rem;font-size:0.9rem;color:var(--gray-dk);" class="fade-up"><?= $a ?></div>
            <?php endforeach; ?>
        </div>

        <p style="font-size:0.95rem;color:var(--gray-dk);line-height:1.8;max-width:780px;padding:1.5rem;background:var(--white);border-radius:4px;border-left:3px solid var(--cyan);">
            We can also make helpful recommendations of other advisers that governments need — including <strong>legal advisers, technical advisers, insurance advisers,</strong> and <strong>model auditors</strong>. We believe governments should ensure knowledge transfer occurs so their employees are better equipped for future projects.
        </p>
    </div>
</div>
