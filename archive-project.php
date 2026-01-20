<?php
get_header();
?>

<main class="projects-archive">

    <header class="archive-header">
        <h1>Projects</h1>
        <p>A selection of demonstration projects showcasing custom WordPress development.</p>
    </header>

    <?php if ( have_posts() ) : ?>
        <section class="projects-grid">

            <?php while ( have_posts() ) : the_post(); ?>
                <article class="project-card">

                    <?php if ( has_post_thumbnail() ) : ?>
                        <a href="<?php the_permalink(); ?>">
                            <?php the_post_thumbnail('medium'); ?>
                        </a>
                    <?php endif; ?>

                    <h2 class="project-title">
                        <a href="<?php the_permalink(); ?>">
                            <?php the_title(); ?>
                        </a>
                    </h2>

                    <div class="project-excerpt">
                        <?php the_excerpt(); ?>
                    </div>

                </article>
            <?php endwhile; ?>

        </section>
    <?php else : ?>
        <p>No projects found.</p>
    <?php endif; ?>

</main>

<?php
get_footer();
