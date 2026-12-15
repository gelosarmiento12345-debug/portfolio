
<?= $this->extend('portfolio/layout') ?>

<?= $this->section('content') ?>

<!-- Page Heading -->
<section class="page-heading">
    <p class="eyebrow">BEHIND THE WEBSITE</p>

    <h1 class="display-4 fw-bold">
        Developer Information
    </h1>

    <p class="lead text-secondary">
        A two-member BSIS student team working together on one portfolio experience.
    </p>
</section>


<!-- Developer Information -->
<div class="row g-4 mt-2">

    <?php foreach ($members as $slug => $person): ?>

        <div class="col-md-6">
            <article class="developer-card h-100">

                <h2 class="h3">
                    <?= esc($person->getName()) ?>
                </h2>

                <p class="eyebrow">
                    <?= esc($person->getCourse()) ?>
                    •
                    <?= esc($person->getSection()) ?>
                </p>

                <p>
                    <?= esc($person->getBio()) ?>
                </p>

            </article>
        </div>

    <?php endforeach; ?>

</div>


<!-- Group Introduction -->
<div class="content-panel mt-4">

    <h2 class="h4">
        Group Introduction
    </h2>

    <p>
        We are BSIS students learning to plan and develop a responsive
        website using front-end and back-end technologies. Update this
        paragraph with your group's own introduction.
    </p>


    <!-- Technologies Used -->
    <h3 class="h5 mt-4">
        Technologies Used
    </h3>

    <div class="d-flex flex-wrap gap-2">

        <?php
        $technologies = [
            'PHP',
            'PHP OOP',
            'CodeIgniter 4',
            'HTML5',
            'CSS3',
            'JavaScript',
            'Bootstrap 5',
            'Git',
            'GitHub'
        ];
        ?>

        <?php foreach ($technologies as $tech): ?>

            <span class="skill-chip">
                <?= esc($tech) ?>
            </span>

        <?php endforeach; ?>

    </div>


    <!-- Development Process -->
    <h3 class="h5 mt-4">
        Development Process
    </h3>

    <p class="mb-0">
        The team planned the pages and shared design system, developed
        assigned features in separate Git branches, tested locally,
        then reviewed and merged changes through pull requests.
    </p>

</div>

<?= $this->endSection() ?>
