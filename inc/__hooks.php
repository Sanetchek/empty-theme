<?php
/**
 * Whether the user may access wp-admin (denylist from Admin Access settings).
 *
 * @param \WP_User|null $user User to check; defaults to current user.
 * @return bool
 */
function emptytheme_user_can_access_wp_admin( $user = null ) {
	if ( ! ( $user instanceof \WP_User ) ) {
		$user = wp_get_current_user();
	}

	if ( ! $user->exists() || empty( $user->roles ) ) {
		return false;
	}

	if ( in_array( 'administrator', (array) $user->roles, true ) ) {
		return true;
	}

	$blocked = function_exists( 'emptytheme_get_blocked_admin_roles' )
		? emptytheme_get_blocked_admin_roles()
		: array( 'subscriber', 'customer' );

	return array() === array_intersect( $blocked, (array) $user->roles );
}

/**
 * Block wp-admin for roles on the denylist.
 */
add_action( 'admin_init', function (): void {
	if ( ( defined( 'DOING_AJAX' ) && DOING_AJAX ) || ( defined( 'DOING_CRON' ) && DOING_CRON ) ) {
		return;
	}

	if ( emptytheme_user_can_access_wp_admin() ) {
		return;
	}

	wp_safe_redirect( home_url( '/' ) );
	exit;
} );

/**
 * After login, send blocked roles to the homepage instead of wp-admin.
 */
add_filter( 'login_redirect', function ( $redirect_to, $requested_redirect_to, $user ) {
	if ( ! $user instanceof WP_User ) {
		return $redirect_to;
	}

	if ( emptytheme_user_can_access_wp_admin( $user ) ) {
		return $redirect_to;
	}

	return home_url( '/' );
}, 10, 3 );

/**
 * Hide the admin bar on the front end for blocked roles.
 */
add_filter( 'show_admin_bar', function ( $show ) {
	if ( ! emptytheme_user_can_access_wp_admin() ) {
		return false;
	}

	return $show;
} );

/**
 * Counting the number of page visits
 */
add_action('wp_head', function ($args = []) {
	global $wpdb, $post, $user_ID;
	$rg = (object) wp_parse_args($args, [
		'meta_key' => 'views',
		'who_count' => 0,
		'exclude_bots' => true,
	]);

	$do_count = $rg->who_count === 0 ? true : ($rg->who_count === 1 ? !$user_ID : (bool) $user_ID);

	if ($do_count && $rg->exclude_bots) {
		$user_agent = $_SERVER['HTTP_USER_AGENT'] ?: '';
		if ($user_agent && !preg_match('/Mozilla|Opera/i', $user_agent) || preg_match('/Bot\/|robot|Slurp\/|yahoo/i', $user_agent)) {
			$do_count = false;
		}
	}

	if (!$do_count) return;

	if (is_singular()) {
		$updated = $wpdb->query($wpdb->prepare(
			"UPDATE $wpdb->postmeta SET meta_value = (meta_value+1) WHERE post_id = %d AND meta_key = %s",
			$post->ID, $rg->meta_key
		));

		if (!$updated) {
			add_post_meta($post->ID, $rg->meta_key, 1, true);
		}
		wp_cache_delete($post->ID, 'post_meta');
	} elseif (is_author()) {
		$user = get_user_by('slug', get_query_var('author_name'));
		$updated = $wpdb->query($wpdb->prepare(
			"UPDATE $wpdb->usermeta SET meta_value = (meta_value+1) WHERE user_id = %d AND meta_key = %s",
			$user->ID, $rg->meta_key
		));

		if (!$updated) {
			add_user_meta($user->ID, $rg->meta_key, 1, true);
		}
		wp_cache_delete($user->ID, 'user_meta');
	}
});

/**
 * Contact form 7 remove span
 */
add_filter('wpcf7_form_elements', function ($content) {
	$content = preg_replace('/<(span).*?class="\s*(?:.*\s)?wpcf7-form-control-wrap(?:\s[^"]+)?\s*"[^\>]*>(.*)<\/\1>/i', '\2', $content);

	$content = str_replace('<br />', '', $content);

	return $content;
});