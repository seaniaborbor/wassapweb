<?= $this->extend('public/layouts/main') ?>

<?= $this->section('styles') ?>
<!-- No inline styles - all in public-theme.css -->
<?= $this->endSection() ?>

<?= $this->section('content') ?>

<!-- Contact Hero -->
<section class="contact-hero public-hero">
    <div class="container">
        <div class="row">
            <div class="col-lg-8">
                <div class="hero-ornament">◆ ◇ ◆</div>
                <h1>Contact WASSAP, Inc.</h1>
                <p class="hero-subtitle">
                    Reach out to the Work and Study Student Assistance Program (WASSAP) for partnership, support, or program inquiries.
                </p>
            </div>
        </div>
    </div>
</section>

<!-- Contact Section -->
<section class="contact-section">
    <div class="container">
        <!-- Success/Error Messages -->
        <?php if (session()->getFlashdata('success')): ?>
            <div class="alert alert-success alert-dismissible fade show mb-4">
                <i class="bi bi-check-circle me-2"></i>
                <?= session()->getFlashdata('success') ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>

        <?php if (session()->getFlashdata('error')): ?>
            <div class="alert alert-danger alert-dismissible fade show mb-4">
                <i class="bi bi-exclamation-circle me-2"></i>
                <?= session()->getFlashdata('error') ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>

        <?php if (isset($errors) && is_array($errors)): ?>
            <div class="alert alert-danger mb-4">
                <ul class="mb-0">
                    <?php foreach ($errors as $error): ?>
                        <li><?= $error ?></li>
                    <?php endforeach; ?>
                </ul>
            </div>
        <?php endif; ?>

        <div class="row">
            <!-- Contact Information -->
            <div class="col-lg-4 mb-4">
                <div class="contact-info-card" data-aos="fade-up">
                    <span class="info-icon"><i class="bi bi-geo-alt"></i></span>
                    <span class="info-ornament">◆ ◇ ◆</span>
                    <h5>Visit Us</h5>
                    <p>Monrovia, Liberia<br>Central Office (please contact ahead)</p>
                </div>

                <div class="contact-info-card mt-3" data-aos="fade-up" data-aos-delay="100">
                    <span class="info-icon"><i class="bi bi-envelope"></i></span>
                    <span class="info-ornament">◆ ◇ ◆</span>
                    <h5>Email Us</h5>
                    <p>info@wassap.org.lr</p>
                </div>

                <div class="contact-info-card mt-3" data-aos="fade-up" data-aos-delay="200">
                    <span class="info-icon"><i class="bi bi-phone"></i></span>
                    <span class="info-ornament">◆ ◇ ◆</span>
                    <h5>Call Us</h5>
                    <p>+231 770 000 000</p>
                </div>

                <!-- Office Hours -->
                <div class="office-hours" data-aos="fade-up" data-aos-delay="300">
                    <h5><i class="bi bi-clock me-2" style="color: var(--gold);"></i>Office Hours</h5>
                    <div class="hours-row">
                        <span class="day">Monday – Friday</span>
                        <span class="time">9:00 AM – 6:00 PM</span>
                    </div>
                    <div class="hours-row">
                        <span class="day">Saturday</span>
                        <span class="time">10:00 AM – 2:00 PM</span>
                    </div>
                    <div class="hours-row">
                        <span class="day">Sunday</span>
                        <span class="time">Closed</span>
                    </div>
                </div>

                <!-- Social Connect -->
                <div class="social-connect" data-aos="fade-up" data-aos-delay="400">
                    <h5>Connect With Us</h5>
                    <div class="social-links">
                        <a href="#" class="facebook" aria-label="Facebook"><i class="bi bi-facebook"></i></a>
                        <a href="#" class="twitter" aria-label="Twitter"><i class="bi bi-twitter"></i></a>
                        <a href="#" class="instagram" aria-label="Instagram"><i class="bi bi-instagram"></i></a>
                        <a href="#" class="linkedin" aria-label="LinkedIn"><i class="bi bi-linkedin"></i></a>
                        <a href="#" class="youtube" aria-label="YouTube"><i class="bi bi-youtube"></i></a>
                    </div>
                </div>
            </div>

            <!-- Contact Form -->
            <div class="col-lg-8">
                <div class="contact-form-wrapper" data-aos="fade-left">
                    <h3 class="form-title">Send Us a Message</h3>
                    <p class="form-subtitle">We'll get back to you within 24 hours.</p>

                    <form action="<?= base_url('contact/send') ?>" method="POST">
                        <?= csrf_field() ?>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="name" class="form-label fw-semibold">
                                    Full Name <span class="text-danger">*</span>
                                </label>
                                <input type="text" 
                                       class="form-control <?= isset($errors['name']) ? 'is-invalid' : '' ?>" 
                                       id="name" 
                                       name="name" 
                                       value="<?= old('name') ?>"
                                       placeholder="Your full name"
                                       required>
                                <?php if (isset($errors['name'])): ?>
                                    <div class="invalid-feedback"><?= $errors['name'] ?></div>
                                <?php endif; ?>
                            </div>

                            <div class="col-md-6 mb-3">
                                <label for="email" class="form-label fw-semibold">
                                    Email Address <span class="text-danger">*</span>
                                </label>
                                <input type="email" 
                                       class="form-control <?= isset($errors['email']) ? 'is-invalid' : '' ?>" 
                                       id="email" 
                                       name="email" 
                                       value="<?= old('email') ?>"
                                       placeholder="your@email.com"
                                       required>
                                <?php if (isset($errors['email'])): ?>
                                    <div class="invalid-feedback"><?= $errors['email'] ?></div>
                                <?php endif; ?>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label for="phone" class="form-label fw-semibold">Phone Number</label>
                            <input type="text" 
                                   class="form-control <?= isset($errors['phone']) ? 'is-invalid' : '' ?>" 
                                   id="phone" 
                                   name="phone" 
                                   value="<?= old('phone') ?>"
                                   placeholder="+123 456 7890">
                            <?php if (isset($errors['phone'])): ?>
                                <div class="invalid-feedback"><?= $errors['phone'] ?></div>
                            <?php endif; ?>
                        </div>

                        <div class="mb-3">
                            <label for="subject" class="form-label fw-semibold">
                                Subject <span class="text-danger">*</span>
                            </label>
                            <input type="text" 
                                   class="form-control <?= isset($errors['subject']) ? 'is-invalid' : '' ?>" 
                                   id="subject" 
                                   name="subject" 
                                   value="<?= old('subject') ?>"
                                   placeholder="What is this about?"
                                   required>
                            <?php if (isset($errors['subject'])): ?>
                                <div class="invalid-feedback"><?= $errors['subject'] ?></div>
                            <?php endif; ?>
                        </div>

                        <div class="mb-3">
                            <label for="message" class="form-label fw-semibold">
                                Message <span class="text-danger">*</span>
                            </label>
                            <textarea class="form-control <?= isset($errors['message']) ? 'is-invalid' : '' ?>" 
                                      id="message" 
                                      name="message" 
                                      rows="6"
                                      placeholder="Tell us how we can help..."
                                      required><?= old('message') ?></textarea>
                            <?php if (isset($errors['message'])): ?>
                                <div class="invalid-feedback"><?= $errors['message'] ?></div>
                            <?php endif; ?>
                        </div>

                        <button type="submit" class="btn-submit">
                            <i class="bi bi-send me-2"></i>Send Message
                        </button>
                    </form>
                </div>
            </div>
        </div>

        <!-- Map -->
        <div class="map-container" data-aos="fade-up">
            <iframe 
                src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3024.2219901290355!2d-74.00369368400567!3d40.71312937933038!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x89c25a316bb7c1ed%3A0x8e0a82c7b2a6b9c1!2s123%20Main%20St%2C%20New%20York%2C%20NY%2010001!5e0!3m2!1sen!2sus!4v1700000000000" 
                allowfullscreen="" 
                loading="lazy" 
                referrerpolicy="no-referrer-when-downgrade">
            </iframe>
        </div>
    </div>
</section>

<?= $this->endSection() ?>