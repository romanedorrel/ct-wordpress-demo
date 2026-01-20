<?php
get_header();
?>

<main class="single-project">

    <?php if ( have_posts() ) : ?>
        <?php while ( have_posts() ) : the_post(); ?>

            <article class="project">

                <header class="project-header">
                    <h1 class="project-title"><?php the_title(); ?></h1>

                    <?php if ( has_post_thumbnail() ) : ?>
                        <div class="project-image">
                            <?php the_post_thumbnail('large'); ?>
                        </div>
                    <?php endif; ?>
                </header>

                    <div class="project-content">

                         <?php if ( get_field('project_summary') ) : ?>
                            <div class="project-summary">
                                <?php echo wp_kses_post( get_field('project_summary') ); ?>
                            </div>
                        <?php endif; ?>

                        <?php if ( get_field('tech_stack') ) : ?>
                            <p class="project-tech">
                                <strong>Tech Stack:</strong>
                                <?php echo esc_html( get_field('tech_stack') ); ?>
                            </p>
                        <?php endif; ?>

                        <?php the_content(); ?>

                        <?php if ( get_field('project_url') ) : ?>
                            <p class="project-link">
                                <a href="<?php echo esc_url( get_field('project_url') ); ?>" target="_blank" rel="noopener">
                                    View Project
                                </a>
                            </p>
                        <?php endif; ?>

                    </div>

            </article>

        <?php endwhile; ?>
    <?php else : ?>
        <p>Project not found.</p>
    <?php endif; ?>

</main>

<?php
get_footer();
