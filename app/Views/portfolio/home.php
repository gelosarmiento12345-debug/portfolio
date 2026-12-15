
<?= $this->extend('portfolio/layout') ?>

<?= $this->section('content') ?>

<!-- Home Introduction -->
<section class="home-intro mb-4">

    <p class="eyebrow">
        CITY COLLEGE OF CALAPAN • BSIS
    </p>

    <h1 class="display-5 fw-bold">
        Two Perspectives. <span>One Portfolio.</span>
    </h1>

    <p class="lead text-secondary">
        Welcome to our shared space for skills, ideas, and projects.
    </p>

</section>


<!-- Member Information -->
<?= $this->include('portfolio/member_fragment', [
    'member'       => $member,
    'activeMember' => $activeMember
]) ?>


<?= $this->endSection() ?>
