
<?= $this->extend('portfolio/layout') ?>

<?= $this->section('content') ?>

<!-- Page Heading -->
<section class="page-heading">

    <p class="eyebrow">
        OUR SCHOOL
    </p>

    <h1 class="display-4 fw-bold">
        City College of Calapan
    </h1>

    <p class="lead text-secondary">
        The school community behind our learning journey.
    </p>

</section>


<!-- School Banner -->
<div class="school-banner mt-4">

    <img
        src="<?= base_url('assets/portfolio/school/school.png') ?>"
        alt="School image placeholder"
    >

    <div>

        <p class="eyebrow">
            CITY COLLEGE OF CALAPAN
        </p>

        <h2 class="h3">
            Learning, Service, and Growth.
        </h2>

    </div>

</div>


<!-- School Vision, Mission, and Philosophy -->
<div class="row g-4 mt-2">

    <!-- Vision -->
    <div class="col-md-4">

        <article class="school-card h-100">

            <p class="eyebrow">
                VISION
            </p>

            <h2 class="h4">
                Our Vision
            </h2>

            <p>
                A center of quality and equitable education in the
                21st century for environmentally responsible, culture
                advocate, morally upright, and empowered citizen.
            </p>

        </article>

    </div>


    <!-- Mission -->
    <div class="col-md-4">

        <article class="school-card h-100">

            <p class="eyebrow">
                MISSION
            </p>

            <h2 class="h4">
                Our Mission
            </h2>

            <p class="text-secondary">
                To provide opportunities and the learning environment
                that nurtures critical thinking and innovation,
                interdisciplinary studies and global perspectives
                into industry-aligned curricula.
            </p>

            <p class="text-secondary">
                To conduct and disseminate research on diverse issues
                for the progress of Calapan City and in response to
                the UN Sustainable Development Goals.
            </p>

            <p class="text-secondary">
                To deliver responsive and sustainable extension
                services to address the diverse needs of communities
                through collaboration with partners and stakeholders.
            </p>

        </article>

    </div>


    <!-- Philosophy -->
    <div class="col-md-4">

        <article class="school-card h-100">

            <p class="eyebrow">
                PHILOSOPHY
            </p>

            <h2 class="h4">
                Our Philosophy
            </h2>

            <p class="text-secondary">
                A diverse and empowered community of transformed
                self-determined lifelong learners.
            </p>

        </article>

    </div>

</div>


<!-- Reminder -->
<p class="small text-secondary mt-3">
    Verify all statements against current official school
    materials before submission.
</p>


<?= $this->endSection() ?>
