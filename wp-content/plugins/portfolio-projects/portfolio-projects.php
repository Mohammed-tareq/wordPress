<?php
/**
 * Plugin Name: Portfolio Projects
 * Description: Custom Post Type for Projects in a Portfolio
 * Version: 1.0
 * Author: Mohamed
 */

function register_projects_post_type() {
    register_post_type('projects', array(
        'labels' => array(
            'name' => 'Projects',
            'singular_name' => 'Project'
        ),
        'public' => true,
        'has_archive' => true,
        'supports' => array('title', 'editor', 'thumbnail'),
        'menu_icon' => 'dashicons-portfolio',
        'rewrite' => array('slug' => 'projects')
    ));
}
add_action('init', 'register_projects_post_type');

// Add Meta Boxes
function project_custom_fields() {
    add_meta_box('project_details', 'Project Details', 'project_details_callback', 'projects');
}
add_action('add_meta_boxes', 'project_custom_fields');

function project_details_callback($post) {
    $client = get_post_meta($post->ID, 'client_name', true);
    $url = get_post_meta($post->ID, 'project_url', true);
    $date = get_post_meta($post->ID, 'completion_date', true);
    $tech = get_post_meta($post->ID, 'tech_used', true);
    ?>
    <p><label>Client Name:</label><br><input type="text" name="client_name" value="<?php echo esc_attr($client); ?>" style="width:100%"/></p>
    <p><label>Project URL:</label><br><input type="url" name="project_url" value="<?php echo esc_attr($url); ?>" style="width:100%"/></p>
    <p><label>Completion Date:</label><br><input type="date" name="completion_date" value="<?php echo esc_attr($date); ?>" /></p>
    <p><label>Technology Used:</label><br><input type="text" name="tech_used" value="<?php echo esc_attr($tech); ?>" style="width:100%"/></p>
    <?php
}

function save_project_fields($post_id) {
    if (array_key_exists('client_name', $_POST)) {
        update_post_meta($post_id, 'client_name', $_POST['client_name']);
    }
    if (array_key_exists('project_url', $_POST)) {
        update_post_meta($post_id, 'project_url', $_POST['project_url']);
    }
    if (array_key_exists('completion_date', $_POST)) {
        update_post_meta($post_id, 'completion_date', $_POST['completion_date']);
    }
    if (array_key_exists('tech_used', $_POST)) {
        update_post_meta($post_id, 'tech_used', $_POST['tech_used']);
    }
}
add_action('save_post', 'save_project_fields');
