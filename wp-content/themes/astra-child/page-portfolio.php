<?php


get_header(); ?>

<div class="ast-container">
  <main class="site-main">
    <h1 class="entry-title">My Projects</h1>
    <div class="project-grid">
      <?php
      $args = array(
        'post_type' => 'projects',
        'posts_per_page' => -1
      );
      $projects = new WP_Query($args);

      if ($projects->have_posts()) :
        while ($projects->have_posts()) : $projects->the_post();
          $tech = get_post_meta(get_the_ID(), 'technology_used', true);
          $url = get_post_meta(get_the_ID(), 'project_url', true);
          ?>
          <div class="project-card">
            <?php the_post_thumbnail('medium'); ?>
            <h2><?php the_title(); ?></h2>
            <p><strong>Technology:</strong> <?php echo esc_html($tech); ?></p>
            <a href="<?php echo esc_url($url); ?>" target="_blank" class="button">View Project</a>
          </div>
        <?php endwhile;
        wp_reset_postdata();
      else :
        echo '<p>No projects found.</p>';
      endif;
      ?>
    </div>
  </main>
</div>

<?php get_footer(); ?>
