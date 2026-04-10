<?php
$success = false;
$error   = '';
$fields  = ['name' => '', 'company' => '', 'email' => '', 'phone' => '', 'service' => '', 'message' => ''];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    foreach ($fields as $k => $_) {
        $fields[$k] = trim($_POST[$k] ?? '');
    }

    if (empty($fields['name'])) {
        $error = 'Please enter your full name.';
    } elseif (empty($fields['email']) || !filter_var($fields['email'], FILTER_VALIDATE_EMAIL)) {
        $error = 'Please enter a valid email address.';
    } elseif (empty($fields['message'])) {
        $error = 'Please enter a message.';
    } else {
        // In production, use mail() or a mail library
        // mail('hilal96@hotmail.co.uk', 'New Enquiry from '.$fields['name'], $fields['message']);
        $success = true;
        $fields  = array_fill_keys(array_keys($fields), '');
    }
}
?>

<!-- ── Page Hero ─────────────────────────────────────────────────── -->
<div class="page-hero">
    <div class="page-hero-inner">
        <div class="page-hero-label">Get In Touch</div>
        <h1 class="page-hero-title">Let's Build <em>Together</em></h1>
        <p class="page-hero-desc">Contact our team to discuss your infrastructure, energy, or development project. We respond to all enquiries within 48 hours.</p>
    </div>
</div>

<!-- ── Contact ────────────────────────────────────────────────────── -->
<div class="section">
    <div class="contact-split">

        <!-- Info -->
        <div>
            <div class="section-label">Our Details</div>
            <h2 class="section-title" style="margin-bottom:2rem;">How to <em>Reach Us</em></h2>

            <div class="contact-info-item">
                <div class="contact-icon">📍</div>
                <div>
                    <div class="contact-info-label">Office Address</div>
                    <div class="contact-info-value">
                        Tour De Lyon, Lyon Street, Hamra<br>
                        Second Floor, Section 18<br>
                        Beirut, Lebanon
                    </div>
                </div>
            </div>

            <div class="contact-info-item">
                <div class="contact-icon">📞</div>
                <div>
                    <div class="contact-info-label">Telephone</div>
                    <div class="contact-info-value">
                        <a href="tel:+9611755772">+961.1.755.772</a><br>
                        <a href="tel:+9611755773">+961.1.755.773</a>
                    </div>
                </div>
            </div>

            <div class="contact-info-item">
                <div class="contact-icon">📱</div>
                <div>
                    <div class="contact-info-label">Mobile</div>
                    <div class="contact-info-value">
                        <a href="tel:+96176415269">+961.76.415.269</a>
                    </div>
                </div>
            </div>

            <div class="contact-info-item">
                <div class="contact-icon">✉️</div>
                <div>
                    <div class="contact-info-label">Email</div>
                    <div class="contact-info-value">
                        <a href="mailto:hilal96@hotmail.co.uk">hilal96@hotmail.co.uk</a>
                    </div>
                </div>
            </div>

            <div style="margin-top:2rem;padding:1.5rem;background:var(--off-white);border-radius:4px;border-left:3px solid var(--cyan);">
                <div style="font-family:var(--font-cond);font-size:0.68rem;font-weight:700;letter-spacing:0.2em;text-transform:uppercase;color:var(--cyan);margin-bottom:0.5rem;">Response Time</div>
                <p style="font-size:0.875rem;color:var(--gray-dk);line-height:1.65;">We respond to all project enquiries within <strong>48 hours</strong>. For urgent matters, please call directly.</p>
            </div>
        </div>

        <!-- Form -->
        <div>
            <div class="section-label">Send a Message</div>
            <h2 class="section-title" style="margin-bottom:2rem;">Start the <em>Conversation</em></h2>

            <?php if ($success): ?>
                <div class="alert alert-success">
                    ✅ Thank you, <strong><?= htmlspecialchars($fields['name'] ?: 'there') ?></strong>! Your message has been received. We'll be in touch within 48 hours.
                </div>
            <?php endif; ?>
            <?php if ($error): ?>
                <div class="alert alert-error">⚠️ <?= htmlspecialchars($error) ?></div>
            <?php endif; ?>

            <form method="POST" action="index.php?page=contact">
                <div class="form-row">
                    <div class="form-group">
                        <label class="form-label" for="name">Full Name *</label>
                        <input type="text" id="name" name="name" class="form-control" value="<?= htmlspecialchars($fields['name']) ?>" placeholder="John Doe" required>
                    </div>
                    <div class="form-group">
                        <label class="form-label" for="company">Company</label>
                        <input type="text" id="company" name="company" class="form-control" value="<?= htmlspecialchars($fields['company']) ?>" placeholder="Your Organisation">
                    </div>
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label class="form-label" for="email">Email Address *</label>
                        <input type="email" id="email" name="email" class="form-control" value="<?= htmlspecialchars($fields['email']) ?>" placeholder="you@company.com" required>
                    </div>
                    <div class="form-group">
                        <label class="form-label" for="phone">Phone Number</label>
                        <input type="tel" id="phone" name="phone" class="form-control" value="<?= htmlspecialchars($fields['phone']) ?>" placeholder="+1 234 567 8900">
                    </div>
                </div>

                <div class="form-group">
                    <label class="form-label" for="service">Service of Interest</label>
                    <select id="service" name="service" class="form-control">
                        <option value="">— Select a service —</option>
                        <option value="Renewable Energy" <?= $fields['service']==='Renewable Energy'?'selected':'' ?>>Renewable Energy</option>
                        <option value="Water Treatment" <?= $fields['service']==='Water Treatment'?'selected':'' ?>>Water Treatment</option>
                        <option value="Waste to Energy" <?= $fields['service']==='Waste to Energy'?'selected':'' ?>>Waste to Energy</option>
                        <option value="Infrastructure" <?= $fields['service']==='Infrastructure'?'selected':'' ?>>Infrastructure</option>
                        <option value="Project Finance" <?= $fields['service']==='Project Finance'?'selected':'' ?>>Project Finance</option>
                        <option value="EPC Contracting" <?= $fields['service']==='EPC Contracting'?'selected':'' ?>>EPC Contracting</option>
                        <option value="PPP / PPA" <?= $fields['service']==='PPP / PPA'?'selected':'' ?>>PPP / PPA</option>
                        <option value="Other" <?= $fields['service']==='Other'?'selected':'' ?>>Other</option>
                    </select>
                </div>

                <div class="form-group">
                    <label class="form-label" for="message">Your Message *</label>
                    <textarea id="message" name="message" class="form-control" rows="6" placeholder="Please describe your project, location, scale, and any specific requirements..." required><?= htmlspecialchars($fields['message']) ?></textarea>
                </div>

                <button type="submit" class="form-submit">Send Enquiry →</button>
            </form>
        </div>

    </div>
</div>
