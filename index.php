<?php
include_once "header.php";

?>

<main id="main" class="flex-grow-1">
        <section class="hero">
            <div class="container page-container">
                <div class="row align-items-center g-5">
                    <div class="col-lg-8">
                        <!-- EDIT 1: Nama paparan, bidang, dan pengenalan ringkas. -->
                        <p class="eyebrow">Hello, I'm</p>
                        <h1>Afiqah Syahirah</h1>
                        <p class="hero-role">Web Development Student</p>
                        <p class="hero-description">Saya berminat dalam pembangunan web, reka bentuk antara muka dan pembangunan aplikasi. Portfolio ini menghimpunkan projek dan kemahiran yang sedang saya bina.</p>
                        <div class="d-flex flex-wrap gap-2 mt-4">
                            <a href="projects.html" class="btn btn-primary btn-lg">View My Projects</a>
                            <a href="about.html" class="btn btn-outline-secondary btn-lg">About Me</a>
                        </div>
                    </div>
                    <div class="col-lg-4">
                        <!-- EDIT 2: Tukar NA kepada initial nama paparan. -->
                        <div class="profile-initials" aria-label="Profile initials">
                            <span>AS<span class="brand-dot">.</span></span>
                            <small>DIGITAL PORTFOLIO</small>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <section class="section-space border-top">
            <div class="container page-container">
                <div class="d-flex flex-wrap justify-content-between align-items-baseline gap-2 mb-4">
                    <h2 class="section-title mb-0">What I'm Learning</h2>
                    <a href="about.html">More about my skills</a>
                </div>
                <!-- EDIT 3: Tukar bidang pembelajaran kepada kemahiran anda. -->
                <div class="row g-4">
                    <div class="col-md-4">
                        <article class="feature-block">
                            <h3>Front-end</h3>
                            <p class="mb-0 text-secondary">HTML, CSS, Bootstrap dan responsive web design.</p>
                        </article>
                    </div>
                    <div class="col-md-4">
                        <article class="feature-block">
                            <h3>Programming</h3>
                            <p class="mb-0 text-secondary">JavaScript, logik pengaturcaraan dan interaksi pengguna.</p>
                        </article>
                    </div>
                    <div class="col-md-4">
                        <article class="feature-block">
                            <h3>Version Control</h3>
                            <p class="mb-0 text-secondary">Git, GitHub, feature branch dan collaboration.</p>
                        </article>
                    </div>
                </div>
            </div>
        </section>
    </main>

    <?php
    include_once "footer.php";

    ?>