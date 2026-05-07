<?php if ( ! defined( 'ABSPATH' ) ) exit;

$tasks        = json_decode( $booking['tasks'],  true ) ?: [];
$addons       = json_decode( $booking['addons'], true ) ?: [];
$is_com       = ( ( $booking['client_type'] ?? '' ) === 'Commercial' );

// Group tasks by area prefix ("Kitchen: Clean countertops" → area = "Kitchen")
$grouped_tasks = [];
foreach ( $tasks as $t ) {
    $parts = explode( ': ', $t, 2 );
    $area  = count( $parts ) === 2 ? $parts[0] : 'Other';
    $item  = count( $parts ) === 2 ? $parts[1] : $t;
    $grouped_tasks[ $area ][] = $item;
}

// Separate regular and priced add-ons
$special_keywords = [ 'Inside Fridge', 'Inside Oven', 'Grout Cleaning', 'Upholstery', 'Windows', 'Floor Waxing', 'Carpet Shampoo', 'High Dusting', 'Exterior Window' ];
$regular_addons   = [];
$special_addons   = [];
foreach ( $addons as $a ) {
    $is_special = false;
    foreach ( $special_keywords as $kw ) {
        if ( stripos( $a, $kw ) !== false ) { $is_special = true; break; }
    }
    if ( $is_special ) {
        $special_addons[] = $a;
    } else {
        $regular_addons[] = $a;
    }
}

$group_icons = [
    'Kitchen'                    => '&#127859;',
    'Bathrooms'                  => '&#128700;',
    'Living Areas'               => '&#128250;',
    'Bedrooms'                   => '&#128716;',
    'Entrance & Reception'       => '&#127968;',
    'Workstations & Offices'     => '&#128187;',
    'Kitchen / Break Room'       => '&#127860;',
    'Meeting Rooms'              => '&#128203;',
    'Common Areas & Hallways'    => '&#128682;',
    'Optional Housekeeping Chores (May require additional time)' => '&#128196;',
];
?>
<div class="wrap cb-admin-wrap">

  <h1 style="display:flex;align-items:center;flex-wrap:wrap;gap:10px;">
    <?php echo $is_com ? '&#127970;' : '&#127968;'; ?>
    <?php printf( esc_html__( 'Booking #%d — %s', 'cleaning-booking' ), (int) $booking['id'], esc_html( $booking['client_name'] ) ); ?>
    <a href="<?php echo esc_url( admin_url( 'admin.php?page=cleaning-bookings' ) ); ?>"
       style="font-size:13px;font-weight:500;margin-left:14px;color:#1a6fa8;text-decoration:none;">
      &larr; <?php esc_html_e( 'Back to all bookings', 'cleaning-booking' ); ?>
    </a>
    <?php
    $del_nonce = wp_create_nonce( 'cb_delete' );
    $del_url   = admin_url( 'admin.php?page=cleaning-bookings&action=delete_lead&id=' . (int) $booking['id'] . '&_wpnonce=' . $del_nonce );
    ?>
    <a href="<?php echo esc_url( $del_url ); ?>"
       class="cb-delete-btn"
       style="margin-left:auto;"
       onclick="return confirm('<?php echo esc_js( __( 'Are you sure you want to delete this lead? This cannot be undone.', 'cleaning-booking' ) ); ?>')">
      &#128465; <?php esc_html_e( 'Delete Lead', 'cleaning-booking' ); ?>
    </a>
  </h1>

  <div class="cb-detail-grid">

    <!-- ── Service & Status ── -->
    <div class="cb-detail-card">
      <h3>&#129529; <?php esc_html_e( 'Service', 'cleaning-booking' ); ?></h3>
      <div class="cb-detail-card-body">
        <dl class="cb-dl">
          <dt><?php esc_html_e( 'Client Type', 'cleaning-booking' ); ?></dt>
          <dd>
            <span class="cb-type-badge cb-type-badge--<?php echo $is_com ? 'com' : 'res'; ?>">
              <?php echo $is_com ? '&#127970;' : '&#127968;'; ?> <?php echo esc_html( $booking['client_type'] ?? '' ); ?>
            </span>
          </dd>
          <dt><?php esc_html_e( 'Service', 'cleaning-booking' ); ?></dt>
          <dd><strong><?php echo esc_html( $booking['service_type'] ); ?></strong></dd>
          <dt><?php esc_html_e( 'Estimate', 'cleaning-booking' ); ?></dt>
          <dd>
            <?php if ( (float) ( $booking['total_estimate'] ?? 0 ) > 0 ) : ?>
              <span class="cb-estimate-badge">$<?php echo esc_html( number_format( (float) ( $booking['total_estimate'] ?? 0 ), 2 ) ); ?></span>
              <span style="font-size:11px;color:#4a7a8a;"><?php esc_html_e( '* starting estimate', 'cleaning-booking' ); ?></span>
            <?php else : ?>
              <span style="color:#94a3b8;"><?php esc_html_e( 'Not calculated', 'cleaning-booking' ); ?></span>
            <?php endif; ?>
          </dd>
          <dt><?php esc_html_e( 'Price Charged', 'cleaning-booking' ); ?></dt>
          <dd>
            <?php if ( (float) ( $booking['price_charged'] ?? 0 ) > 0 ) : ?>
              <span class="cb-estimate-badge" style="background:linear-gradient(135deg,#57bb6a,#1a8a3a);">$<?php echo esc_html( number_format( (float) $booking['price_charged'], 2 ) ); ?></span>
            <?php else : ?>
              <span style="color:#94a3b8;"><?php esc_html_e( 'Not set', 'cleaning-booking' ); ?></span>
            <?php endif; ?>
          </dd>
          <dt><?php esc_html_e( 'Status', 'cleaning-booking' ); ?></dt>
          <dd><span class="cb-status cb-status--<?php echo esc_attr( $booking['status'] ); ?>"><?php echo esc_html( $booking['status'] ); ?></span></dd>
          <dt><?php esc_html_e( 'Submitted', 'cleaning-booking' ); ?></dt>
          <dd><?php echo esc_html( date_i18n( 'M j, Y \a\t g:i a', strtotime( $booking['submitted_at'] ) ) ); ?></dd>
          <?php if ( $booking['discount_code'] ) : ?>
          <dt><?php esc_html_e( 'Discount Code', 'cleaning-booking' ); ?></dt>
          <dd><code style="background:#f0f8fb;padding:2px 8px;border-radius:4px;"><?php echo esc_html( $booking['discount_code'] ); ?></code></dd>
          <?php endif; ?>
        </dl>
      </div>
    </div>

    <!-- ── Contact ── -->
    <div class="cb-detail-card">
      <h3>&#128222; <?php esc_html_e( 'Contact', 'cleaning-booking' ); ?></h3>
      <div class="cb-detail-card-body">
        <dl class="cb-dl">
          <dt><?php esc_html_e( 'Name', 'cleaning-booking' ); ?></dt>
          <dd><strong><?php echo esc_html( $booking['client_name'] ); ?></strong></dd>
          <dt><?php esc_html_e( 'Email', 'cleaning-booking' ); ?></dt>
          <dd><a href="mailto:<?php echo esc_attr( $booking['client_email'] ); ?>" style="color:#1a6fa8;"><?php echo esc_html( $booking['client_email'] ); ?></a></dd>
          <dt><?php esc_html_e( 'Phone', 'cleaning-booking' ); ?></dt>
          <dd><a href="tel:<?php echo esc_attr( $booking['client_phone'] ); ?>" style="color:#1a6fa8;font-weight:600;"><?php echo esc_html( $booking['client_phone'] ); ?></a></dd>
          <?php if ( $booking['neighborhood'] ) : ?>
          <dt><?php esc_html_e( 'Neighborhood', 'cleaning-booking' ); ?></dt>
          <dd><?php echo esc_html( $booking['neighborhood'] ); ?></dd>
          <?php endif; ?>
          <dt><?php esc_html_e( 'Contact via', 'cleaning-booking' ); ?></dt>
          <dd><strong><?php echo esc_html( $booking['contact_method'] ); ?></strong></dd>
        </dl>
      </div>
    </div>

    <!-- ── Space Details ── -->
    <div class="cb-detail-card">
      <h3><?php echo $is_com ? '&#127970;' : '&#127968;'; ?> <?php echo $is_com ? esc_html__( 'Commercial Space Details', 'cleaning-booking' ) : esc_html__( 'Home Details', 'cleaning-booking' ); ?></h3>
      <div class="cb-detail-card-body">
        <dl class="cb-dl">
          <?php if ( $is_com ) : ?>
            <?php if ( $booking['space_type'] ) : ?>
            <dt><?php esc_html_e( 'Space Type', 'cleaning-booking' ); ?></dt>
            <dd><strong><?php echo esc_html( $booking['space_type'] ); ?></strong></dd>
            <?php endif; ?>
            <dt><?php esc_html_e( 'Offices', 'cleaning-booking' ); ?></dt>     <dd><?php echo esc_html( $booking['offices'] ); ?></dd>
            <dt><?php esc_html_e( 'Bathrooms', 'cleaning-booking' ); ?></dt>   <dd><?php echo esc_html( $booking['bathrooms'] ); ?></dd>
            <dt><?php esc_html_e( 'Floors', 'cleaning-booking' ); ?></dt>      <dd><?php echo esc_html( $booking['floors'] ); ?></dd>
            <dt><?php esc_html_e( 'Sq. Footage', 'cleaning-booking' ); ?></dt> <dd><?php echo esc_html( $booking['square_footage'] ); ?> sq ft</dd>
          <?php else : ?>
            <dt><?php esc_html_e( 'Bedrooms', 'cleaning-booking' ); ?></dt>    <dd><?php echo esc_html( $booking['bedrooms'] ); ?></dd>
            <dt><?php esc_html_e( 'Bathrooms', 'cleaning-booking' ); ?></dt>   <dd><?php echo esc_html( $booking['bathrooms'] ); ?></dd>
            <dt><?php esc_html_e( 'Kitchens', 'cleaning-booking' ); ?></dt>    <dd><?php echo esc_html( $booking['kitchens'] ); ?></dd>
            <dt><?php esc_html_e( 'Extra Rooms', 'cleaning-booking' ); ?></dt> <dd><?php echo esc_html( $booking['extra_rooms'] ); ?></dd>
            <dt><?php esc_html_e( 'Sq. Footage', 'cleaning-booking' ); ?></dt>
            <dd><?php echo $booking['sq_unknown'] ? esc_html__( 'Unknown', 'cleaning-booking' ) : esc_html( $booking['square_footage'] ) . ' sq ft'; ?></dd>
          <?php endif; ?>
          <?php if ( $booking['windows'] ) : ?>
            <dt><?php esc_html_e( 'Windows', 'cleaning-booking' ); ?></dt>     <dd><?php echo esc_html( $booking['windows'] ); ?></dd>
          <?php endif; ?>
          <?php if ( $booking['bed_preference'] ) : ?>
            <dt><?php esc_html_e( 'Bed Preference', 'cleaning-booking' ); ?></dt><dd><?php echo esc_html( $booking['bed_preference'] ); ?></dd>
          <?php endif; ?>
        </dl>
      </div>
    </div>

    <!-- ── Add-ons ── -->
    <div class="cb-detail-card">
      <h3>&#10010; <?php esc_html_e( 'Add-ons & Specials', 'cleaning-booking' ); ?></h3>
      <div class="cb-detail-card-body">
        <?php if ( $regular_addons ) : ?>
          <p class="cb-addon-section-label"><?php esc_html_e( 'Additional Options', 'cleaning-booking' ); ?></p>
          <div class="cb-addon-pills">
            <?php foreach ( $regular_addons as $a ) : ?>
              <span class="cb-pill"><?php echo esc_html( $a ); ?></span>
            <?php endforeach; ?>
          </div>
        <?php endif; ?>
        <?php if ( $special_addons ) : ?>
          <p class="cb-addon-section-label" style="margin-top:12px;"><?php esc_html_e( 'Special Services', 'cleaning-booking' ); ?></p>
          <div class="cb-addon-pills">
            <?php foreach ( $special_addons as $a ) : ?>
              <span class="cb-pill cb-pill--special"><?php echo esc_html( $a ); ?></span>
            <?php endforeach; ?>
          </div>
        <?php endif; ?>
        <?php if ( ! $regular_addons && ! $special_addons ) : ?>
          <p style="color:#4a7a8a;margin:0;font-size:13px;"><?php esc_html_e( 'None selected.', 'cleaning-booking' ); ?></p>
        <?php endif; ?>
      </div>
    </div>

    <!-- ── Cleaning Tasks (full width) ── -->
    <div class="cb-detail-card cb-detail-card--full">
      <h3>&#9745; <?php esc_html_e( 'Cleaning Tasks', 'cleaning-booking' ); ?>
        <span style="font-weight:400;font-size:13px;"> — <?php echo esc_html( count( $tasks ) ); ?> <?php esc_html_e( 'selected', 'cleaning-booking' ); ?></span>
      </h3>
      <div class="cb-detail-card-body">
        <?php if ( $grouped_tasks ) : ?>
          <div style="display:grid;grid-template-columns:repeat(auto-fill,minmax(260px,1fr));gap:20px 32px;">
          <?php foreach ( $grouped_tasks as $area => $items ) : ?>
            <div class="cb-task-section">
              <div class="cb-task-group-label">
                <span class="cb-tg-dot"></span>
                <?php echo wp_kses_post( $group_icons[ $area ] ?? '&#9642;' ); ?>
                <?php echo esc_html( $area ); ?>
                <span style="font-weight:400;color:#94a3b8;margin-left:auto;"><?php echo esc_html( count( $items ) ); ?></span>
              </div>
              <ul class="cb-task-item-list">
                <?php foreach ( $items as $item ) : ?>
                  <li><?php echo esc_html( $item ); ?></li>
                <?php endforeach; ?>
              </ul>
            </div>
          <?php endforeach; ?>
          </div>
        <?php else : ?>
          <p style="color:#4a7a8a;margin:0;"><?php esc_html_e( 'No tasks selected.', 'cleaning-booking' ); ?></p>
        <?php endif; ?>
      </div>
    </div>

    <!-- ── Notes ── -->
    <?php if ( $booking['notes'] ) : ?>
    <div class="cb-detail-card cb-detail-card--full">
      <h3>&#128203; <?php esc_html_e( 'Client Notes', 'cleaning-booking' ); ?></h3>
      <div class="cb-detail-card-body">
        <p style="font-size:14px;line-height:1.6;white-space:pre-wrap;margin:0;"><?php echo esc_html( $booking['notes'] ); ?></p>
      </div>
    </div>
    <?php endif; ?>

    <!-- ── Price Charged ── -->
    <div class="cb-detail-card cb-detail-card--full">
      <h3>&#128181; <?php esc_html_e( 'Price Charged', 'cleaning-booking' ); ?></h3>
      <div class="cb-detail-card-body">
        <?php if ( isset( $_GET['price_saved'] ) ) : ?>
          <div class="notice notice-success is-dismissible" style="margin:0 0 12px;"><p><?php esc_html_e( 'Price saved.', 'cleaning-booking' ); ?></p></div>
        <?php endif; ?>
        <form method="POST" style="display:flex;align-items:center;gap:10px;flex-wrap:wrap;">
          <?php wp_nonce_field( 'cb_save_price' ); ?>
          <input type="hidden" name="cb_save_price" value="1">
          <input type="hidden" name="booking_id" value="<?php echo esc_attr( $booking['id'] ); ?>">
          <span style="font-size:22px;font-weight:800;color:#1a6fa8;">$</span>
          <input type="number" name="price_charged" step="0.01" min="0"
                 value="<?php echo esc_attr( number_format( (float) ( $booking['price_charged'] ?? 0 ), 2, '.', '' ) ); ?>"
                 style="width:150px;padding:7px 10px;border:1.5px solid #d4eef5;border-radius:6px;font-size:18px;font-weight:700;color:#1a6fa8;text-align:right;">
          <button type="submit" class="button button-primary"><?php esc_html_e( 'Save Price', 'cleaning-booking' ); ?></button>
          <span style="font-size:12px;color:#4a7a8a;"><?php esc_html_e( 'Actual amount charged to the client after job completion.', 'cleaning-booking' ); ?></span>
        </form>
      </div>
    </div>

    <!-- ── Update Status ── -->
    <div class="cb-detail-card cb-detail-card--full">
      <h3>&#9997; <?php esc_html_e( 'Update Status', 'cleaning-booking' ); ?></h3>
      <div class="cb-detail-card-body">
        <div class="cb-status-actions">
          <?php
          $nonce    = wp_create_nonce( 'cb_status' );
          $statuses = [ 'new', 'contacted', 'scheduled', 'completed', 'cancelled' ];
          foreach ( $statuses as $s ) :
              $active = ( $s === $booking['status'] );
          ?>
            <a href="<?php echo $active ? '#' : esc_url( admin_url( 'admin.php?page=cleaning-bookings&action=' . $s . '&id=' . $booking['id'] . '&_wpnonce=' . $nonce ) ); ?>"
               class="cb-status-btn <?php echo $active ? 'cb-status-btn--active' : ''; ?>">
              <?php echo esc_html( ucfirst( $s ) ); ?>
            </a>
          <?php endforeach; ?>
        </div>
      </div>
    </div>

  </div><!-- .cb-detail-grid -->
</div>
