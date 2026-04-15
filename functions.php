<?php
/**
 * SeamaeBook Theme Functions
 * Mama-doc's Guide to Preventing Teenage Depression
 *
 * @package SeamaeBook
 * @version 1.0.0
 */

defined( 'ABSPATH' ) || exit;

define( 'SEAMAEBOOK_VERSION', '1.0.0' );

// ── Theme Setup ────────────────────────────────────────────────────────────────

function seamaebook_setup() {
    add_theme_support( 'title-tag' );
    add_theme_support( 'post-thumbnails' );
    add_theme_support( 'html5', [ 'search-form', 'comment-form', 'comment-list', 'gallery', 'caption' ] );
}
add_action( 'after_setup_theme', 'seamaebook_setup' );

// ── Enqueue Scripts & Styles ───────────────────────────────────────────────────

function seamaebook_scripts() {
    wp_enqueue_style(
        'google-fonts',
        'https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700;800&family=Inter:wght@400;500;600&display=swap',
        [],
        null
    );
    wp_enqueue_style( 'seamaebook-style', get_stylesheet_uri(), [ 'google-fonts' ], SEAMAEBOOK_VERSION );
    wp_enqueue_script( 'seamaebook-main', get_template_directory_uri() . '/assets/js/main.js', [], SEAMAEBOOK_VERSION, true );

    wp_localize_script( 'seamaebook-main', 'seamaebook_ajax', [
        'ajaxurl' => admin_url( 'admin-ajax.php' ),
        'nonce'   => wp_create_nonce( 'seamaebook_register_nonce' ),
        'pdfUrl'  => esc_url( get_option( 'seamaebook_pdf_url', '' ) ),
    ] );
}
add_action( 'wp_enqueue_scripts', 'seamaebook_scripts' );

// ── Database Table (created on theme activation) ───────────────────────────────

function seamaebook_create_table() {
    global $wpdb;
    $table   = $wpdb->prefix . 'seamae_subscribers';
    $collate = $wpdb->get_charset_collate();

    $sql = "CREATE TABLE IF NOT EXISTS {$table} (
        id         mediumint(9)  NOT NULL AUTO_INCREMENT,
        name       varchar(200)  NOT NULL,
        email      varchar(200)  NOT NULL,
        source     varchar(100)  NOT NULL DEFAULT 'website',
        created_at datetime      NOT NULL DEFAULT CURRENT_TIMESTAMP,
        PRIMARY KEY (id),
        UNIQUE KEY email (email)
    ) {$collate};";

    require_once ABSPATH . 'wp-admin/includes/upgrade.php';
    dbDelta( $sql );
}
add_action( 'after_switch_theme', 'seamaebook_create_table' );

// ── AJAX: Register Subscriber ──────────────────────────────────────────────────

function seamaebook_register_subscriber() {
    if ( ! check_ajax_referer( 'seamaebook_register_nonce', 'nonce', false ) ) {
        wp_send_json_error( [ 'message' => 'Security check failed. Please refresh and try again.' ], 403 );
    }

    $name  = sanitize_text_field( wp_unslash( $_POST['name']  ?? '' ) );
    $email = sanitize_email(      wp_unslash( $_POST['email'] ?? '' ) );

    if ( strlen( $name ) < 2 ) {
        wp_send_json_error( [ 'message' => 'Please enter your full name (at least 2 characters).' ] );
    }

    if ( ! is_email( $email ) ) {
        wp_send_json_error( [ 'message' => 'Please enter a valid email address.' ] );
    }

    global $wpdb;
    $table = $wpdb->prefix . 'seamae_subscribers';

    // Duplicate check
    $existing = $wpdb->get_var( $wpdb->prepare( "SELECT id FROM {$table} WHERE email = %s", $email ) );
    if ( $existing ) {
        wp_send_json_success( [
            'message' => 'You are already registered! Check your inbox for the PDF link.',
            'pdfUrl'  => esc_url( get_option( 'seamaebook_pdf_url', '' ) ),
        ] );
    }

    $inserted = $wpdb->insert(
        $table,
        [ 'name' => $name, 'email' => $email, 'source' => 'website' ],
        [ '%s', '%s', '%s' ]
    );

    if ( $inserted === false ) {
        wp_send_json_error( [ 'message' => 'Registration failed. Please try again later.' ] );
    }

    $count   = (int) $wpdb->get_var( "SELECT COUNT(*) FROM {$table}" );
    $pdf_url = esc_url( get_option( 'seamaebook_pdf_url', '' ) );

    seamaebook_send_confirmation( $name, $email, $pdf_url );
    seamaebook_send_admin_notice( $name, $email, $count );

    wp_send_json_success( [
        'message' => "Thank you, {$name}! Check your inbox for your free parenting tips PDF.",
        'pdfUrl'  => $pdf_url,
    ] );
}
add_action( 'wp_ajax_nopriv_seamaebook_register', 'seamaebook_register_subscriber' );
add_action( 'wp_ajax_seamaebook_register',        'seamaebook_register_subscriber' );

// ── Email: Subscriber Confirmation ────────────────────────────────────────────

function seamaebook_send_confirmation( $name, $email, $pdf_url ) {
    $pdf_btn = $pdf_url
        ? "<div style='text-align:center;margin:28px 0;'><a href='{$pdf_url}' style='display:inline-block;background:linear-gradient(135deg,#634aaa,#8b6ec5);color:#fff;padding:14px 32px;border-radius:50px;text-decoration:none;font-weight:600;font-size:16px;'>&#11015; Download Your Free PDF</a></div>"
        : "<p style='color:#6e6494;text-align:center;'>Your PDF will arrive in your inbox shortly.</p>";

    $body = "
<html><body style='margin:0;padding:0;background:#f8f5ff;font-family:Georgia,serif;'>
<div style='max-width:600px;margin:0 auto;'>
  <div style='background:linear-gradient(135deg,#3a2872,#7759b8);padding:40px 32px;text-align:center;border-radius:0 0 0 0;'>
    <h1 style='color:#fff;font-size:26px;margin:0 0 8px;font-family:Times New Roman,serif;'>MAMA-DOC&#39;S GUIDE</h1>
    <p style='color:rgba(255,255,255,.8);margin:0;font-size:15px;'>to Preventing Teenage Depression</p>
  </div>
  <div style='background:#fff;padding:40px 32px;'>
    <p style='font-size:20px;color:#3a2872;font-weight:600;margin:0 0 16px;'>Thank you, " . esc_html( $name ) . "!</p>
    <p style='color:#6e6494;line-height:1.7;margin:0 0 14px;'>You have registered for <strong>Mama-doc&#39;s Guide to Preventing Teenage Depression</strong> by Dr. Seamae Erfani, MD.</p>
    <p style='color:#6e6494;line-height:1.7;margin:0 0 14px;'>Your free PDF — <em>10 Tips to Protect Your Teen from Depression</em> — is ready for you:</p>
    {$pdf_btn}
    <p style='color:#6e6494;line-height:1.7;margin:0;'>With warmth,<br><strong>Dr. Seamae Erfani, MD</strong><br><em>Mama-doc</em></p>
  </div>
  <div style='background:#3a2872;padding:20px 32px;text-align:center;'>
    <p style='color:rgba(255,255,255,.5);font-size:12px;margin:0;'>&copy; " . gmdate( 'Y' ) . " Dr. Seamae Erfani. All rights reserved.</p>
  </div>
</div>
</body></html>";

    wp_mail(
        $email,
        'Your Free PDF: Parenting Tips from Mama-doc',
        $body,
        [ 'Content-Type: text/html; charset=UTF-8' ]
    );
}

// ── Email: Admin Notification ──────────────────────────────────────────────────

function seamaebook_send_admin_notice( $name, $email, $count ) {
    $to      = get_option( 'seamaebook_admin_email', get_option( 'admin_email' ) );
    $subject = "New Registration: " . esc_html( $name ) . " — Total: {$count} subscribers";

    $body = "
<html><body style='font-family:Arial,sans-serif;max-width:600px;margin:0 auto;'>
<h2 style='color:#3a2872;'>New Subscriber Registration</h2>
<table style='border-collapse:collapse;width:100%;'>
  <tr><td style='padding:8px 12px;border:1px solid #e2d9f3;font-weight:700;background:#f8f5ff;'>Name</td><td style='padding:8px 12px;border:1px solid #e2d9f3;'>" . esc_html( $name ) . "</td></tr>
  <tr><td style='padding:8px 12px;border:1px solid #e2d9f3;font-weight:700;background:#f8f5ff;'>Email</td><td style='padding:8px 12px;border:1px solid #e2d9f3;'>" . esc_html( $email ) . "</td></tr>
  <tr><td style='padding:8px 12px;border:1px solid #e2d9f3;font-weight:700;background:#f8f5ff;'>Registered</td><td style='padding:8px 12px;border:1px solid #e2d9f3;'>" . current_time( 'mysql' ) . "</td></tr>
  <tr><td style='padding:8px 12px;border:1px solid #e2d9f3;font-weight:700;background:#f8f5ff;'>Total Subscribers</td><td style='padding:8px 12px;border:1px solid #e2d9f3;'>{$count}</td></tr>
</table>
</body></html>";

    wp_mail( $to, $subject, $body, [ 'Content-Type: text/html; charset=UTF-8' ] );
}

// ── Admin Menu ─────────────────────────────────────────────────────────────────

function seamaebook_admin_menu() {
    add_menu_page(
        'SeamaeBook Subscribers',
        'Book Subscribers',
        'manage_options',
        'seamaebook-subscribers',
        'seamaebook_subscribers_page',
        'dashicons-email-alt',
        30
    );
    add_submenu_page(
        'seamaebook-subscribers',
        'SeamaeBook Settings',
        'Settings',
        'manage_options',
        'seamaebook-settings',
        'seamaebook_settings_page'
    );
}
add_action( 'admin_menu', 'seamaebook_admin_menu' );

// ── Admin Page: Subscribers List & CSV Export ──────────────────────────────────

function seamaebook_subscribers_page() {
    global $wpdb;
    $table = $wpdb->prefix . 'seamae_subscribers';

    // CSV export
    if ( isset( $_GET['export'] ) && $_GET['export'] === 'csv' && current_user_can( 'manage_options' ) ) {
        check_admin_referer( 'seamaebook_export' );
        $rows = $wpdb->get_results( "SELECT * FROM {$table} ORDER BY created_at DESC", ARRAY_A );

        header( 'Content-Type: text/csv; charset=UTF-8' );
        header( 'Content-Disposition: attachment; filename="seamaebook-subscribers-' . gmdate( 'Y-m-d' ) . '.csv"' );
        $out = fopen( 'php://output', 'w' );
        fputcsv( $out, [ 'ID', 'Name', 'Email', 'Source', 'Registered' ] );
        foreach ( $rows as $row ) {
            fputcsv( $out, $row );
        }
        fclose( $out );
        exit;
    }

    $subscribers = $wpdb->get_results( "SELECT * FROM {$table} ORDER BY created_at DESC" );
    $count       = (int) $wpdb->get_var( "SELECT COUNT(*) FROM {$table}" );
    $export_url  = wp_nonce_url( admin_url( 'admin.php?page=seamaebook-subscribers&export=csv' ), 'seamaebook_export' );
    ?>
    <div class="wrap">
        <h1 class="wp-heading-inline">Book Subscribers</h1>
        <span class="title-count theme-count"><?php echo $count; ?></span>
        <p style="margin:12px 0;">
            <a href="<?php echo esc_url( $export_url ); ?>" class="button button-primary">&#11015; Export CSV</a>
        </p>
        <table class="wp-list-table widefat fixed striped">
            <thead>
                <tr>
                    <th style="width:50px;">ID</th>
                    <th>Name</th>
                    <th>Email</th>
                    <th style="width:100px;">Source</th>
                    <th style="width:180px;">Registered</th>
                </tr>
            </thead>
            <tbody>
            <?php if ( $subscribers ) : ?>
                <?php foreach ( $subscribers as $sub ) : ?>
                <tr>
                    <td><?php echo (int) $sub->id; ?></td>
                    <td><?php echo esc_html( $sub->name ); ?></td>
                    <td><a href="mailto:<?php echo esc_attr( $sub->email ); ?>"><?php echo esc_html( $sub->email ); ?></a></td>
                    <td><?php echo esc_html( $sub->source ); ?></td>
                    <td><?php echo esc_html( $sub->created_at ); ?></td>
                </tr>
                <?php endforeach; ?>
            <?php else : ?>
                <tr><td colspan="5" style="text-align:center;padding:24px;">No subscribers yet.</td></tr>
            <?php endif; ?>
            </tbody>
        </table>
    </div>
    <?php
}

// ── Admin Page: Settings ───────────────────────────────────────────────────────

function seamaebook_settings_page() {
    if ( isset( $_POST['seamaebook_save'] ) ) {
        check_admin_referer( 'seamaebook_settings_nonce' );
        update_option( 'seamaebook_pdf_url',    esc_url_raw( wp_unslash( $_POST['pdf_url']     ?? '' ) ) );
        update_option( 'seamaebook_admin_email', sanitize_email( wp_unslash( $_POST['admin_email'] ?? '' ) ) );
        echo '<div class="notice notice-success is-dismissible"><p>Settings saved.</p></div>';
    }

    $pdf_url     = get_option( 'seamaebook_pdf_url', '' );
    $admin_email = get_option( 'seamaebook_admin_email', get_option( 'admin_email' ) );
    ?>
    <div class="wrap">
        <h1>SeamaeBook Settings</h1>
        <form method="post">
            <?php wp_nonce_field( 'seamaebook_settings_nonce' ); ?>
            <table class="form-table" role="presentation">
                <tr>
                    <th scope="row"><label for="pdf_url">PDF Download URL</label></th>
                    <td>
                        <input type="url" id="pdf_url" name="pdf_url" value="<?php echo esc_attr( $pdf_url ); ?>" class="regular-text" />
                        <p class="description">The public URL of the free PDF sent to subscribers after registration.</p>
                    </td>
                </tr>
                <tr>
                    <th scope="row"><label for="admin_email">Admin Notification Email</label></th>
                    <td>
                        <input type="email" id="admin_email" name="admin_email" value="<?php echo esc_attr( $admin_email ); ?>" class="regular-text" />
                        <p class="description">Receives a notification email each time someone registers.</p>
                    </td>
                </tr>
            </table>
            <?php submit_button( 'Save Settings', 'primary', 'seamaebook_save' ); ?>
        </form>
    </div>
    <?php
}
