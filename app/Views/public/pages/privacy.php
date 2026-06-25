<?= $this->extend('public/layouts/main') ?>

<?= $this->section('styles') ?>
<style>
    .page-hero {
        background: var(--navy);
        color: var(--cream);
        padding: 60px 0 40px;
        position: relative;
        overflow: hidden;
    }
    .page-hero::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background: url('<?= base_url('assets/images/page-hero-bg.jpg') ?>') center/cover no-repeat;
        opacity: 0.1;
    }
    .page-hero .container {
        position: relative;
        z-index: 1;
    }
    .page-hero h1 {
        font-family: var(--font-heading);
        font-size: clamp(2.5rem, 5vw, 4rem);
        font-weight: 700;
        color: var(--cream);
    }
    .page-hero .hero-ornament {
        color: var(--gold);
        font-size: 0.8rem;
        letter-spacing: 8px;
        margin-bottom: 15px;
    }
    .page-hero .last-updated {
        font-family: var(--font-caption);
        color: var(--gold);
        font-size: 0.9rem;
        margin-top: 10px;
    }

    .page-content {
        padding: 60px 0;
        background: var(--cream);
    }
    .page-content .content-wrapper {
        background: white;
        border: 1px solid #ded7c9;
        padding: 40px;
    }
    .page-content .content-wrapper h2 {
        font-family: var(--font-heading);
        color: var(--navy);
        font-weight: 600;
        margin-top: 30px;
        padding-bottom: 10px;
        border-bottom: 2px solid var(--gold);
    }
    .page-content .content-wrapper h2:first-child {
        margin-top: 0;
    }
    .page-content .content-wrapper h3 {
        font-family: var(--font-heading);
        color: var(--navy);
        font-weight: 600;
        margin-top: 20px;
    }
    .page-content .content-wrapper p {
        color: var(--earth);
        line-height: 1.8;
        margin-bottom: 15px;
    }
    .page-content .content-wrapper ul {
        padding-left: 25px;
        margin-bottom: 15px;
    }
    .page-content .content-wrapper ul li {
        color: var(--earth);
        line-height: 1.8;
        margin-bottom: 8px;
    }
    .page-content .content-wrapper .back-to-top {
        display: inline-block;
        margin-top: 30px;
        font-family: var(--font-caption);
        font-size: 0.8rem;
        text-transform: uppercase;
        letter-spacing: 1px;
        color: var(--navy);
        text-decoration: none;
        border-bottom: 2px solid var(--gold);
        padding-bottom: 2px;
    }
    .page-content .content-wrapper .back-to-top:hover {
        color: var(--gold);
    }
    .page-content .content-wrapper .divider {
        display: flex;
        align-items: center;
        justify-content: center;
        color: var(--gold);
        font-size: 0.8rem;
        letter-spacing: 8px;
        margin: 30px 0;
        opacity: 0.4;
    }
    .page-content .content-wrapper .divider::before,
    .page-content .content-wrapper .divider::after {
        content: '';
        flex: 1;
        border-bottom: 1px solid #d8cdbd;
        margin: 0 20px;
    }

    .download-pdf {
        display: inline-flex;
        align-items: center;
        gap: 10px;
        padding: 10px 25px;
        background: var(--parchment);
        border: 1px solid #ded7c9;
        color: var(--navy);
        text-decoration: none;
        font-family: var(--font-caption);
        font-size: 0.85rem;
        transition: all 0.3s ease;
        margin-top: 20px;
    }
    .download-pdf:hover {
        background: var(--navy);
        color: white;
        border-color: var(--navy);
    }

    @media (max-width: 768px) {
        .page-content .content-wrapper {
            padding: 20px;
        }
        .page-content .content-wrapper h2 {
            font-size: 1.3rem;
        }
    }
</style>
<?= $this->endSection() ?>

<?= $this->section('content') ?>

<!-- Page Hero -->
<section class="page-hero">
    <div class="container">
        <div class="row">
            <div class="col-lg-8">
                <div class="hero-ornament">◆ ◇ ◆</div>
                <h1>Privacy Policy</h1>
                <p style="font-size: 1.1rem; opacity: 0.85; max-width: 600px; line-height: 1.8;">
                    Your privacy matters to us. Learn how we collect, use, and protect your personal information.
                </p>
                <div class="last-updated">Last Updated: <?= $lastUpdated ?? 'January 1, 2026' ?></div>
            </div>
        </div>
    </div>
</section>

<!-- Page Content -->
<section class="page-content">
    <div class="container">
        <div class="row">
            <div class="col-lg-10 offset-lg-1">
                <div class="content-wrapper" data-aos="fade-up">
                    <div class="divider">◆ ◇ ◆</div>

                    <h2>1. Introduction</h2>
                    <p>
                        Heritage Trust ("we," "our," or "us") is committed to protecting your privacy. This Privacy Policy explains how we collect, use, disclose, and safeguard your information when you visit our website, use our services, or interact with us.
                    </p>
                    <p>
                        By using our website and services, you agree to the collection and use of information in accordance with this policy.
                    </p>

                    <div class="divider">◆ ◇ ◆</div>

                    <h2>2. Information We Collect</h2>
                    <h3>2.1 Personal Information</h3>
                    <p>We may collect the following personal information:</p>
                    <ul>
                        <li><strong>Contact Information:</strong> Name, email address, phone number, mailing address</li>
                        <li><strong>Demographic Information:</strong> Date of birth, gender, nationality</li>
                        <li><strong>Professional Information:</strong> Occupation, position, organization</li>
                        <li><strong>Membership Information:</strong> Membership status, preferences</li>
                        <li><strong>Donation Information:</strong> Donation history, payment details</li>
                        <li><strong>Communication Information:</strong> Correspondence with us, feedback, inquiries</li>
                    </ul>

                    <h3>2.2 Automatically Collected Information</h3>
                    <p>When you visit our website, we automatically collect:</p>
                    <ul>
                        <li><strong>Device Information:</strong> IP address, browser type, operating system</li>
                        <li><strong>Usage Data:</strong> Pages visited, time spent, links clicked</li>
                        <li><strong>Location Data:</strong> Approximate location based on IP address</li>
                        <li><strong>Cookies:</strong> Small data files stored on your device</li>
                    </ul>

                    <div class="divider">◆ ◇ ◆</div>

                    <h2>3. How We Use Your Information</h2>
                    <p>We use your information for the following purposes:</p>
                    <ul>
                        <li><strong>Provide Services:</strong> To deliver our services, process donations, and manage memberships</li>
                        <li><strong>Communication:</strong> To respond to your inquiries, send updates, and share information</li>
                        <li><strong>Improvement:</strong> To improve our website, services, and user experience</li>
                        <li><strong>Security:</strong> To protect against fraud, unauthorized access, and maintain security</li>
                        <li><strong>Compliance:</strong> To comply with legal obligations and regulatory requirements</li>
                        <li><strong>Analytics:</strong> To analyze website usage and trends</li>
                    </ul>

                    <div class="divider">◆ ◇ ◆</div>

                    <h2>4. Information Sharing</h2>
                    <p>
                        We do not sell, trade, or rent your personal information to third parties. We may share your information in the following circumstances:
                    </p>
                    <ul>
                        <li><strong>Service Providers:</strong> With trusted third-party service providers who assist us in operating our website and services</li>
                        <li><strong>Legal Compliance:</strong> When required by law, court order, or governmental regulation</li>
                        <li><strong>Protection:</strong> To protect the rights, property, or safety of Heritage Trust, our users, or others</li>
                        <li><strong>Consent:</strong> With your explicit consent for specific purposes</li>
                    </ul>

                    <div class="divider">◆ ◇ ◆</div>

                    <h2>5. Cookies and Tracking</h2>
                    <p>
                        We use cookies and similar tracking technologies to enhance your experience on our website. Cookies are small text files stored on your device that help us understand how you use our site.
                    </p>
                    <p><strong>Types of cookies we use:</strong></p>
                    <ul>
                        <li><strong>Essential Cookies:</strong> Necessary for the basic functioning of our website</li>
                        <li><strong>Analytics Cookies:</strong> Help us understand how visitors interact with our site</li>
                        <li><strong>Preference Cookies:</strong> Remember your preferences and settings</li>
                    </ul>
                    <p>
                        You can control cookie settings in your browser preferences. However, disabling cookies may affect your experience on our website.
                    </p>

                    <div class="divider">◆ ◇ ◆</div>

                    <h2>6. Data Security</h2>
                    <p>
                        We implement appropriate technical and organizational measures to protect your personal information against unauthorized access, alteration, disclosure, or destruction. We use:
                    </p>
                    <ul>
                        <li>Encryption for data transmission (SSL/TLS)</li>
                        <li>Secure storage systems</li>
                        <li>Regular security assessments</li>
                        <li>Access controls and authentication</li>
                        <li>Data backup and recovery procedures</li>
                    </ul>

                    <div class="divider">◆ ◇ ◆</div>

                    <h2>7. Data Retention</h2>
                    <p>
                        We retain your personal information for as long as necessary to fulfill the purposes outlined in this policy, unless a longer retention period is required or permitted by law. We will securely delete or anonymize your information when it is no longer needed.
                    </p>

                    <div class="divider">◆ ◇ ◆</div>

                    <h2>8. Your Rights</h2>
                    <p>You have the following rights regarding your personal information:</p>
                    <ul>
                        <li><strong>Access:</strong> Request access to your personal information</li>
                        <li><strong>Correction:</strong> Request correction of inaccurate or incomplete information</li>
                        <li><strong>Deletion:</strong> Request deletion of your personal information</li>
                        <li><strong>Restriction:</strong> Request restriction of processing your information</li>
                        <li><strong>Portability:</strong> Request transfer of your information to another organization</li>
                        <li><strong>Objection:</strong> Object to the processing of your information</li>
                        <li><strong>Withdraw Consent:</strong> Withdraw consent at any time where we rely on your consent</li>
                    </ul>
                    <p>
                        To exercise any of these rights, please contact us using the information provided below.
                    </p>

                    <div class="divider">◆ ◇ ◆</div>

                    <h2>9. Children's Privacy</h2>
                    <p>
                        Our website and services are not intended for children under the age of 13. We do not knowingly collect personal information from children under 13. If you believe we have collected information from a child under 13, please contact us immediately.
                    </p>

                    <div class="divider">◆ ◇ ◆</div>

                    <h2>10. Third-Party Links</h2>
                    <p>
                        Our website may contain links to third-party websites. We are not responsible for the privacy practices or content of these third-party sites. We encourage you to review the privacy policies of any third-party websites you visit.
                    </p>

                    <div class="divider">◆ ◇ ◆</div>

                    <h2>11. Changes to This Privacy Policy</h2>
                    <p>
                        We may update this Privacy Policy from time to time. We will notify you of any changes by posting the new Privacy Policy on this page and updating the "Last Updated" date. We encourage you to review this policy periodically.
                    </p>

                    <div class="divider">◆ ◇ ◆</div>

                    <h2>12. Contact Us</h2>
                    <p>
                        If you have any questions, concerns, or requests regarding this Privacy Policy, please contact us:
                    </p>
                    <ul>
                        <li><strong>Email:</strong> privacy@heritagetrust.org</li>
                        <li><strong>Phone:</strong> +123 456 7890</li>
                        <li><strong>Address:</strong> 123 Main Street, City, Country</li>
                    </ul>

                    <div class="divider">◆ ◇ ◆</div>

                    <a href="<?= base_url('privacy-policy') ?>" class="download-pdf">
                        <i class="bi bi-file-pdf"></i> Download PDF Version
                    </a>
                    <br>
                    <a href="#top" class="back-to-top">↑ Back to Top</a>
                </div>
            </div>
        </div>
    </div>
</section>

<?= $this->endSection() ?>