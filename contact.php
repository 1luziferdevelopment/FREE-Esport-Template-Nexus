<?php 
require_once 'includes/header.php'; 

// Basic PHP Mail Processing
$form_status = '';
$form_status_class = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = isset($_POST['name']) ? strip_tags(trim($_POST['name'])) : '';
    $email = isset($_POST['email']) ? filter_var(trim($_POST['email']), FILTER_SANITIZE_EMAIL) : '';
    $subject = isset($_POST['subject']) ? strip_tags(trim($_POST['subject'])) : '';
    $message = isset($_POST['message']) ? strip_tags(trim($_POST['message'])) : '';

    if (empty($name) || empty($email) || empty($subject) || empty($message)) {
        $form_status = 'Bitte füllen Sie alle Felder korrekt aus.';
        $form_status_class = 'error';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $form_status = 'Bitte geben Sie eine gültige E-Mail-Adresse ein.';
        $form_status_class = 'error';
    } else {
        // Send email (for demonstration we just output success, as real mail depends on SMTP config)
        $to = CONTACT_EMAIL;
        $headers = "From: $name <$email>\r\nReply-To: $email\r\nContent-Type: text/plain; charset=UTF-8";
        $mail_body = "Name: $name\nE-Mail: $email\nBetreff: $subject\n\nNachricht:\n$message";
        
        // Uncomment in live environment
        // @mail($to, $subject, $mail_body, $headers);
        
        $form_status = 'Vielen Dank! Ihre Nachricht wurde erfolgreich gesendet.';
        $form_status_class = 'success';
    }
}
?>

<!-- Subpage Hero Sektion -->
<section style="padding: 140px 0 60px; background: var(--gradient-hero); border-bottom: 1px solid rgba(255, 255, 255, 0.05); text-align: center; position: relative;">
    <div class="container animate-on-scroll">
        <h1 style="font-size: 3rem; margin-bottom: 0.5rem; letter-spacing: 2px;">Kontakt</h1>
        <p style="color: var(--accent-primary); font-family: var(--font-mono); text-transform: uppercase; letter-spacing: 3px; font-size: 0.9rem;">
            Nimm direkt Verbindung mit uns auf
        </p>
    </div>
</section>

<!-- Contact Form Section -->
<section class="py-section">
    <div class="container">
        
        <div class="contact-wrapper">
            <!-- Left Panel: Contact Info & Action Widgets -->
            <div class="contact-info animate-on-scroll">
                <h2 class="contact-info-title">NEXUS Headquarters</h2>
                <p style="margin-bottom: 2rem;">Haben Sie Fragen zu unseren Rostern, Bewerbungen, Sponsoring oder Partnerschaften? Kontaktieren Sie uns direkt oder treten Sie unserer Community bei.</p>
                
                <div class="contact-detail-item">
                    <div class="contact-detail-icon">&#128398;</div>
                    <div class="contact-detail-text">
                        <h4>E-Mail Adresse</h4>
                        <p><a href="mailto:<?php echo CONTACT_EMAIL; ?>"><?php echo CONTACT_EMAIL; ?></a></p>
                    </div>
                </div>

                <div class="contact-detail-item">
                    <div class="contact-detail-icon">&#128205;</div>
                    <div class="contact-detail-text">
                        <h4>Standort</h4>
                        <p>NEXUS Esports HQ, Berlin, Deutschland</p>
                    </div>
                </div>

                <!-- Discord & Merch Sektion -->
                <div class="contact-actions">
                    <h3 class="contact-actions-title">Community & Support</h3>
                    
                    <a href="<?php echo MERCH_SHOP_URL; ?>" target="_blank" class="btn btn-secondary" style="width: 100%; margin-bottom: 1.5rem;" id="contact-merch-btn">
                        Besuche den Merch-Shop
                    </a>
                    
                    <!-- Discord Invite Widget -->
                    <div class="discord-widget-card">
                        <div class="discord-widget-info">
                            <h4>Discord Community</h4>
                            <p>Tritt über 15.000 Mitgliedern bei</p>
                        </div>
                        <a href="https://discord.gg/<?php echo DISCORD_INVITE_CODE; ?>" target="_blank" class="discord-widget-btn" id="contact-discord-invite">Beitreten</a>
                    </div>
                </div>
            </div>

            <!-- Right Panel: Form Container -->
            <div class="contact-form-container animate-on-scroll animate-delay-100">
                <h2 style="font-size: 1.75rem; margin-bottom: 2rem;">Sende uns eine Nachricht</h2>
                
                <?php if (!empty($form_status)): ?>
                    <div class="form-status <?php echo $form_status_class; ?>">
                        <?php echo $form_status; ?>
                    </div>
                <?php endif; ?>

                <form action="contact.php" method="POST" novalidate id="contact-form">
                    <div class="form-group">
                        <label for="name" class="form-label">Dein Name</label>
                        <input type="text" name="name" id="name" class="form-control" placeholder="z.B. Max Mustermann" required value="<?php echo isset($_POST['name']) ? htmlspecialchars($_POST['name']) : ''; ?>">
                        <span class="form-feedback">Bitte gib deinen Namen ein.</span>
                    </div>

                    <div class="form-group">
                        <label for="email" class="form-label">E-Mail Adresse</label>
                        <input type="email" name="email" id="email" class="form-control" placeholder="z.B. max@domain.de" required value="<?php echo isset($_POST['email']) ? htmlspecialchars($_POST['email']) : ''; ?>">
                        <span class="form-feedback">Bitte gib eine gültige E-Mail-Adresse ein.</span>
                    </div>

                    <div class="form-group">
                        <label for="subject" class="form-label">Betreff</label>
                        <input type="text" name="subject" id="subject" class="form-control" placeholder="z.B. Sponsoring Anfrage" required value="<?php echo isset($_POST['subject']) ? htmlspecialchars($_POST['subject']) : ''; ?>">
                        <span class="form-feedback">Bitte gib einen Betreff an.</span>
                    </div>

                    <div class="form-group">
                        <label for="message" class="form-label">Deine Nachricht</label>
                        <textarea name="message" id="message" class="form-control" placeholder="Schreibe uns deine Nachricht..." required><?php echo isset($_POST['message']) ? htmlspecialchars($_POST['message']) : ''; ?></textarea>
                        <span class="form-feedback">Die Nachricht darf nicht leer sein.</span>
                    </div>

                    <button type="submit" class="btn btn-primary" style="width: 100%;" id="contact-submit-btn">Nachricht senden</button>
                </form>
            </div>
        </div>

    </div>
</section>

<?php 
require_once 'includes/footer.php'; 
?>
