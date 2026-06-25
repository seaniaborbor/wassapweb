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
                <h1>Terms & Conditions</h1>
                <p style="font-size: 1.1rem; opacity: 0.85; max-width: 600px; line-height: 1.8;">
                    Please read these terms and conditions carefully before using our website and services.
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

                    <h2>1. Acceptance of Terms</h2>
                    <p>
                        By accessing and using the Heritage Trust website ("we," "our," or "us"), you agree to comply with and be bound by these Terms and Conditions. If you do not agree to these terms, please do not use our website or services.
                    </p>

                    <div class="divider">◆ ◇ ◆</div>

                    <h2>2. Definitions</h2>
                    <p>In these Terms and Conditions:</p>
                    <ul>
                        <li><strong>"Heritage Trust"</strong> refers to the organization operating this website</li>
                        <li><strong>"User," "You," "Your"</strong> refers to any person accessing or using our website or services</li>
                        <li><strong>"Services"</strong> includes all features, functionalities, and content available on our website</li>
                        <li><strong>"Content"</strong> includes text, images, videos, documents, and all other materials on the website</li>
                    </ul>

                    <div class="divider">◆ ◇ ◆</div>

                    <h2>3. Membership Registration</h2>
                    <h3>3.1 Account Creation</h3>
                    <p>
                        To become a member, you must provide accurate and complete information during the registration process. You are responsible for maintaining the confidentiality of your account credentials.
                    </p>

                    <h3>3.2 Membership Eligibility</h3>
                    <p>
                        Membership is open to individuals who agree to comply with these Terms and Conditions. We reserve the right to accept or reject membership applications at our discretion.
                    </p>

                    <h3>3.3 Member Conduct</h3>
                    <p>Members agree to:</p>
                    <ul>
                        <li>Provide accurate and truthful information</li>
                        <li>Maintain the security of their account</li>
                        <li>Use the website in a lawful and respectful manner</li>
                        <li>Not engage in any fraudulent or deceptive activities</li>
                        <li>Respect the rights of other users and organizations</li>
                    </ul>

                    <div class="divider">◆ ◇ ◆</div>

                    <h2>4. Donations</h2>
                    <h3>4.1 Donation Processing</h3>
                    <p>
                        Donations are processed securely through our payment partners. All donations are final and non-refundable unless otherwise required by law.
                    </p>

                    <h3>4.2 Use of Donations</h3>
                    <p>
                        Donations are used to support our humanitarian programs and organizational operations. We are committed to transparency and provide regular reports on how donations are utilized.
                    </p>

                    <h3>4.3 Tax Deductibility</h3>
                    <p>
                        Donations may be tax-deductible as permitted by law. Please consult your tax advisor for specific guidance. You will receive a receipt for your donation.
                    </p>

                    <div class="divider">◆ ◇ ◆</div>

                    <h2>5. Website Usage</h2>
                    <h3>5.1 Acceptable Use</h3>
                    <p>You agree to use our website in compliance with all applicable laws and regulations. You must not:</p>
                    <ul>
                        <li>Use the website for any unlawful purpose</li>
                        <li>Attempt to gain unauthorized access to our systems</li>
                        <li>Interfere with the normal operation of the website</li>
                        <li>Upload malicious code, viruses, or harmful content</li>
                        <li>Impersonate any person or entity</li>
                    </ul>

                    <h3>5.2 User Content</h3>
                    <p>
                        You retain ownership of any content you submit to our website. By submitting content, you grant us a non-exclusive, royalty-free license to use, reproduce, and distribute your content for the purpose of providing our services.
                    </p>

                    <div class="divider">◆ ◇ ◆</div>

                    <h2>6. Intellectual Property</h2>
                    <p>
                        All content on this website, including text, graphics, logos, images, and software, is the property of Heritage Trust or our content suppliers and is protected by intellectual property laws.
                    </p>
                    <p>
                        You may not reproduce, distribute, modify, or create derivative works of any content without our prior written consent, except for personal, non-commercial use.
                    </p>

                    <div class="divider">◆ ◇ ◆</div>

                    <h2>7. User Responsibilities</h2>
                    <p>As a user of our website, you are responsible for:</p>
                    <ul>
                        <li>Providing accurate and up-to-date information</li>
                        <li>Maintaining the confidentiality of your account credentials</li>
                        <li>Complying with all applicable laws and regulations</li>
                        <li>Respecting the rights of other users and organizations</li>
                        <li>Not interfering with the normal operation of the website</li>
                        <li>Reporting any suspected security breaches or misuse</li>
                    </ul>

                    <div class="divider">◆ ◇ ◆</div>

                    <h2>8. Limitation of Liability</h2>
                    <p>
                        To the fullest extent permitted by law, Heritage Trust shall not be liable for any indirect, incidental, special, consequential, or punitive damages arising from your use of our website or services. Our total liability shall not exceed the amount you have paid to us, if any.
                    </p>

                    <div class="divider">◆ ◇ ◆</div>

                    <h2>9. Disclaimer of Warranties</h2>
                    <p>
                        Our website and services are provided "as is" and "as available" without any warranties of any kind, either express or implied. We do not warrant that our website will be uninterrupted, error-free, or free of viruses or other harmful components.
                    </p>

                    <div class="divider">◆ ◇ ◆</div>

                    <h2>10. Indemnification</h2>
                    <p>
                        You agree to indemnify, defend, and hold harmless Heritage Trust, its officers, directors, employees, and volunteers from any claims, liabilities, damages, and expenses arising from your use of our website or services, your violation of these Terms and Conditions, or your violation of any third-party rights.
                    </p>

                    <div class="divider">◆ ◇ ◆</div>

                    <h2>11. Termination</h2>
                    <p>
                        We reserve the right to suspend or terminate your access to our website and services at our sole discretion, without notice, for any reason, including if you violate these Terms and Conditions.
                    </p>

                    <div class="divider">◆ ◇ ◆</div>

                    <h2>12. Governing Law</h2>
                    <p>
                        These Terms and Conditions are governed by and construed in accordance with the laws of [Country/State], without regard to its conflict of law provisions. Any disputes arising under these Terms and Conditions shall be resolved in the courts of [Country/State].
                    </p>

                    <div class="divider">◆ ◇ ◆</div>

                    <h2>13. Changes to Terms</h2>
                    <p>
                        We may update these Terms and Conditions from time to time. We will notify you of any changes by posting the new Terms and Conditions on this page. Your continued use of our website constitutes acceptance of the updated terms.
                    </p>

                    <div class="divider">◆ ◇ ◆</div>

                    <h2>14. Contact Information</h2>
                    <p>
                        If you have any questions or concerns about these Terms and Conditions, please contact us:
                    </p>
                    <ul>
                        <li><strong>Email:</strong> legal@heritagetrust.org</li>
                        <li><strong>Phone:</strong> +123 456 7890</li>
                        <li><strong>Address:</strong> 123 Main Street, City, Country</li>
                    </ul>

                    <div class="divider">◆ ◇ ◆</div>

                    <a href="<?= base_url('terms-conditions') ?>" class="download-pdf">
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