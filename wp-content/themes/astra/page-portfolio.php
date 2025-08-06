<?php
/**
 * Template Name: Portfolio Template
 */

get_header();
?>

<div class="container">
  <h1>My Portfolio</h1>
  <div class="project-grid" style="display: flex; flex-wrap: wrap; gap: 30px;">
    <?php
    $args = array('post_type' => 'projects');
    $loop = new WP_Query($args);
    while ($loop->have_posts()) : $loop->the_post();
        $tech = get_post_meta(get_the_ID(), 'tech_used', true);
        $url = get_post_meta(get_the_ID(), 'project_url', true);
    ?>
      <div class="project-card" style="width: 30%; border: 1px solid #ccc; padding: 10px;">
        <?php the_post_thumbnail('medium'); ?>
        <h2><?php the_title(); ?></h2>
        <p><strong>Technology:</strong> <?php echo esc_html($tech); ?></p>
        <a href="<?php echo esc_url($url); ?>" target="_blank" class="btn">View Project</a>
      </div>
    <?php endwhile;
    wp_reset_postdata(); ?>
  </div>
</div>

<?php
get_footer();
?>
