<?php

/*
<a href="<?php echo esc_url( wp_logout_url( home_url('/login/') ) ); ?>">
  Log out
</a>

or
<a href="/?do_logout=1">Log out</a>

*/

add_action('init', function () {
  if ( isset($_GET['do_logout']) && $_GET['do_logout'] === '1' && is_user_logged_in() ) {
    wp_logout();
    wp_safe_redirect( home_url('/login/') );
    exit;
  }
});
