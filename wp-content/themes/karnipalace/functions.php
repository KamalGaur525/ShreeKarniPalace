<?php

function karnipalace_assets() {

  // Google Fonts
  wp_enqueue_style(
    'karnipalace-fonts',
    'https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@300;400;600;700&family=Montserrat:wght@200;300;400;500&display=swap'
  );

  // Font Awesome
  wp_enqueue_style(
    'fontawesome',
    'https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css'
  );

  // Main CSS
  wp_enqueue_style(
    'main-style',
    get_template_directory_uri() . '/assets/css/style.css'
  );

  // Main JS
  wp_enqueue_script(
    'main-js',
    get_template_directory_uri() . '/assets/js/main.js',
    [],
    false,
    true
  );

  wp_localize_script('main-js', 'themeData', [
  'themeUrl' => get_template_directory_uri()
]);

}

add_action('wp_enqueue_scripts', 'karnipalace_assets');



function karnipalace_register_bookings() {
  register_post_type('bookings', [
    'labels' => [
      'name' => 'Bookings',
      'singular_name' => 'Booking',
    ],
    'public' => false,
    'show_ui' => true,
    'menu_icon' => 'dashicons-calendar-alt',
    'supports' => ['title'],
  ]);
}
add_action('init', 'karnipalace_register_bookings');



function karnipalace_handle_booking_form() {

  if (
    isset($_POST['submit_booking']) &&
    isset($_POST['booking_nonce']) &&
    wp_verify_nonce($_POST['booking_nonce'], 'booking_form_nonce')
  ) {

    $booking_id = wp_insert_post([
      'post_type'   => 'bookings',
      'post_title'  => sanitize_text_field($_POST['customer_name']) . ' Booking',
      'post_status' => 'publish',
    ]);

    if ($booking_id) {
      update_post_meta($booking_id, 'check_in', sanitize_text_field($_POST['check_in']));
      update_post_meta($booking_id, 'check_out', sanitize_text_field($_POST['check_out']));
      update_post_meta($booking_id, 'guests', sanitize_text_field($_POST['guests']));
      update_post_meta($booking_id, 'room_type', sanitize_text_field($_POST['room_type']));
      update_post_meta($booking_id, 'phone', sanitize_text_field($_POST['phone']));
    }
  }
}
add_action('init', 'karnipalace_handle_booking_form');






function karnipalace_booking_meta_box() {
  add_meta_box(
    'booking_details',
    'Booking Details',
    'karnipalace_booking_meta_callback',
    'bookings',
    'normal',
    'high'
  );
}
add_action('add_meta_boxes', 'karnipalace_booking_meta_box');

function karnipalace_booking_meta_callback($post) {
  ?>
  <p><strong>Check In:</strong> <?php echo get_post_meta($post->ID, 'check_in', true); ?></p>
  <p><strong>Check Out:</strong> <?php echo get_post_meta($post->ID, 'check_out', true); ?></p>
  <p><strong>Guests:</strong> <?php echo get_post_meta($post->ID, 'guests', true); ?></p>
  <p><strong>Room Type:</strong> <?php echo get_post_meta($post->ID, 'room_type', true); ?></p>
  <p><strong>Phone:</strong> <?php echo get_post_meta($post->ID, 'phone', true); ?></p>
  <?php
}
