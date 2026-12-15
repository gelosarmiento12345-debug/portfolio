
<?= $this->extend('portfolio/layout') ?>

<?= $this->section('content') ?>

<!-- Page Heading -->
<section class="page-heading">

    <p class="eyebrow">GET IN TOUCH</p>

    <h1 class="display-4 fw-bold">
        Contact Our Team
    </h1>

    <p class="lead text-secondary">
        This demo validates your details but does not send or store messages.
    </p>

</section>


<!-- Contact Section -->
<div class="row g-4 mt-2">

    <!-- Contact Form -->
    <div class="col-lg-7">

        <form 
            id="contactForm"
            action="<?= site_url('portfolio/contact') ?>"
            method="post"
            class="contact-card"
            novalidate
        >

            <?= csrf_field() ?>

            <!-- Form Feedback -->
            <div id="formFeedback" aria-live="polite"></div>


            <!-- Name, Email, and Subject Fields -->
            <?php
            $fields = [
                'name'    => 'Full Name',
                'email'   => 'Email Address',
                'subject' => 'Subject'
            ];
            ?>

            <?php foreach ($fields as $field => $label): ?>

                <div class="mb-3">

                    <label class="form-label" for="<?= $field ?>">
                        <?= $label ?>
                    </label>

                    <input
                        class="form-control"
                        id="<?= $field ?>"
                        name="<?= $field ?>"
                        <?= $field === 'email' ? 'type="email"' : 'type="text"' ?>
                        required
                    >

                    <div class="invalid-feedback">
                        Please enter a valid <?= strtolower($label) ?>.
                    </div>

                </div>

            <?php endforeach; ?>


            <!-- Message Field -->
            <div class="mb-3">

                <label class="form-label" for="message">
                    Message
                </label>

                <textarea
                    class="form-control"
                    id="message"
                    name="message"
                    rows="5"
                    required
                ></textarea>

                <div class="invalid-feedback">
                    Please enter a message.
                </div>

            </div>


            <!-- Submit Button -->
            <button class="btn btn-silver" type="submit">
                Validate Message
            </button>

        </form>

    </div>


    <!-- Contact Information -->
    <div class="col-lg-5">

        <aside class="contact-aside h-100">

            <p class="eyebrow">
                A QUICK NOTE
            </p>

            <h2 class="h3">
                Student Project Contact Form
            </h2>

            <p>
                No email service or database is connected.
                A successful response means only that your
                information passed validation.
            </p>

        </aside>

    </div>

</div>


<?= $this->endSection() ?>
