<?php if ( ! defined( 'ABSPATH' ) ) exit;

$f_search    = sanitize_text_field( wp_unslash( $_GET['search']    ?? '' ) );
$f_type      = sanitize_text_field( wp_unslash( $_GET['ctype']     ?? '' ) );
$f_service   = sanitize_text_field( wp_unslash( $_GET['service']   ?? '' ) );
$f_status    = sanitize_text_field( wp_unslash( $_GET['status']    ?? '' ) );
$f_date_from = sanitize_text_field( wp_unslash( $_GET['date_from'] ?? '' ) );
$f_date_to   = sanitize_text_field( wp_unslash( $_GET['date_to']   ?? '' ) );

$bookings = CB_Database::get_all( [
    'search'       => $f_search,
    'client_type'  => $f_type,
    'service_type' => $f_service,
    'status'       => $f_status,
    'date_from'    => $f_date_from,
    'date_to'      => $f_date_to,
    'limit'        => 200,
] );

$all_services = CB_Database::get_distinct_services();
$statuses     = [ 'new', 'contacted', 'scheduled', 'completed', 'cancelled' ];
$is_filtered  = ( $f_search || $f_type || $f_service || $f_status || $f_date_from || $f_date_to );
?>
<div class="wrap cb-admin-wrap">
  <div style="display:flex;align-items:center;gap:12px;margin-bottom:16px;flex-wrap:wrap;">
    <h1 style="margin:0;">&#129529; <?php esc_html_e( 'Cleaning Booking Requests', 'cleaning-booking' ); ?></h1>
    <button type="button" class="button button-primary" id="cb-open-add-lead">&#43; <?php esc_html_e( 'Add Lead', 'cleaning-booking' ); ?></button>
  </div>

  <?php if ( isset( $_GET['updated'] ) ) : ?>
    <div class="notice notice-success is-dismissible"><p><?php esc_html_e( 'Status updated.', 'cleaning-booking' ); ?></p></div>
  <?php endif; ?>
  <?php if ( isset( $_GET['lead_added'] ) ) : ?>
    <div class="notice notice-success is-dismissible"><p>
      <?php printf( esc_html__( 'Lead #%d added successfully.', 'cleaning-booking' ), (int) $_GET['lead_added'] ); ?>
      <a href="<?php echo esc_url( admin_url( 'admin.php?page=cleaning-bookings&view=' . (int) $_GET['lead_added'] ) ); ?>"><?php esc_html_e( 'View', 'cleaning-booking' ); ?></a>
    </p></div>
  <?php endif; ?>
  <?php if ( isset( $_GET['lead_error'] ) ) : ?>
    <div class="notice notice-error is-dismissible"><p><?php esc_html_e( 'Name, email and phone are required.', 'cleaning-booking' ); ?></p></div>
  <?php endif; ?>
  <?php if ( isset( $_GET['deleted'] ) ) : ?>
    <div class="notice notice-success is-dismissible"><p><?php esc_html_e( 'Lead deleted successfully.', 'cleaning-booking' ); ?></p></div>
  <?php endif; ?>

  <!-- Stats -->
  <div class="cb-stats">
    <?php
    $stat_rows = [
        [ 'label' => 'Total',       'value' => CB_Database::count() ],
        [ 'label' => 'New',         'value' => CB_Database::count( 'new' ) ],
        [ 'label' => 'Contacted',   'value' => CB_Database::count( 'contacted' ) ],
        [ 'label' => 'Scheduled',   'value' => CB_Database::count( 'scheduled' ) ],
        [ 'label' => 'Completed',   'value' => CB_Database::count( 'completed' ) ],
        [ 'label' => 'Residential', 'value' => CB_Database::count( '', 'Residential' ) ],
        [ 'label' => 'Commercial',  'value' => CB_Database::count( '', 'Commercial' ) ],
    ];
    foreach ( $stat_rows as $s ) :
    ?>
    <div class="cb-stat-card">
      <strong><?php echo esc_html( $s['value'] ); ?></strong>
      <span><?php echo esc_html( $s['label'] ); ?></span>
    </div>
    <?php endforeach; ?>
  </div>

  <!-- Filter bar -->
  <form method="GET" action="" class="cb-filter-bar">
    <input type="hidden" name="page" value="cleaning-bookings">

    <input type="text" name="search" class="cb-filter-input"
           placeholder="<?php esc_attr_e( 'Search name, email, phone…', 'cleaning-booking' ); ?>"
           value="<?php echo esc_attr( $f_search ); ?>">

    <select name="ctype" class="cb-filter-select">
      <option value=""><?php esc_html_e( 'All Types', 'cleaning-booking' ); ?></option>
      <option value="Residential" <?php selected( $f_type, 'Residential' ); ?>><?php esc_html_e( 'Residential', 'cleaning-booking' ); ?></option>
      <option value="Commercial"  <?php selected( $f_type, 'Commercial'  ); ?>><?php esc_html_e( 'Commercial',  'cleaning-booking' ); ?></option>
    </select>

    <select name="status" class="cb-filter-select">
      <option value=""><?php esc_html_e( 'All Statuses', 'cleaning-booking' ); ?></option>
      <?php foreach ( $statuses as $s ) : ?>
        <option value="<?php echo esc_attr( $s ); ?>" <?php selected( $f_status, $s ); ?>><?php echo esc_html( ucfirst( $s ) ); ?></option>
      <?php endforeach; ?>
    </select>

    <select name="service" class="cb-filter-select">
      <option value=""><?php esc_html_e( 'All Services', 'cleaning-booking' ); ?></option>
      <?php foreach ( $all_services as $svc ) : ?>
        <option value="<?php echo esc_attr( $svc ); ?>" <?php selected( $f_service, $svc ); ?>><?php echo esc_html( $svc ); ?></option>
      <?php endforeach; ?>
    </select>

    <label class="cb-filter-label"><?php esc_html_e( 'From', 'cleaning-booking' ); ?>
      <input type="date" name="date_from" class="cb-filter-date" value="<?php echo esc_attr( $f_date_from ); ?>">
    </label>

    <label class="cb-filter-label"><?php esc_html_e( 'To', 'cleaning-booking' ); ?>
      <input type="date" name="date_to" class="cb-filter-date" value="<?php echo esc_attr( $f_date_to ); ?>">
    </label>

    <button type="submit" class="button button-primary"><?php esc_html_e( 'Filter', 'cleaning-booking' ); ?></button>

    <?php if ( $is_filtered ) : ?>
      <a href="<?php echo esc_url( admin_url( 'admin.php?page=cleaning-bookings' ) ); ?>" class="button"><?php esc_html_e( 'Reset', 'cleaning-booking' ); ?></a>
    <?php endif; ?>

    <?php
    $export_args = array_filter( [
        'page'      => 'cleaning-bookings',
        'export'    => 'csv',
        'search'    => $f_search,
        'ctype'     => $f_type,
        'service'   => $f_service,
        'status'    => $f_status,
        'date_from' => $f_date_from,
        'date_to'   => $f_date_to,
        '_wpnonce'  => wp_create_nonce( 'cb_export_csv' ),
    ] );
    $export_url = admin_url( 'admin.php?' . http_build_query( $export_args ) );
    ?>
    <a href="<?php echo esc_url( $export_url ); ?>" class="button cb-export-btn">&#8681; <?php esc_html_e( 'Export CSV', 'cleaning-booking' ); ?></a>
  </form>

  <p style="color:#4a7a8a;font-size:13px;margin:8px 0 14px;">
    <?php printf( esc_html__( 'Showing %d booking(s)', 'cleaning-booking' ), count( $bookings ) ); ?>
    <?php if ( $is_filtered ) : ?>&mdash; <?php esc_html_e( 'filtered', 'cleaning-booking' ); ?><?php endif; ?>
  </p>

  <table class="cb-admin-table">
    <thead>
      <tr>
        <th>#</th>
        <th><?php esc_html_e( 'Date', 'cleaning-booking' ); ?></th>
        <th><?php esc_html_e( 'Client', 'cleaning-booking' ); ?></th>
        <th><?php esc_html_e( 'Type', 'cleaning-booking' ); ?></th>
        <th><?php esc_html_e( 'Service', 'cleaning-booking' ); ?></th>
        <th><?php esc_html_e( 'Space', 'cleaning-booking' ); ?></th>
        <th><?php esc_html_e( 'Phone', 'cleaning-booking' ); ?></th>
        <th><?php esc_html_e( 'Via', 'cleaning-booking' ); ?></th>
        <th><?php esc_html_e( 'Estimate', 'cleaning-booking' ); ?></th>
        <th><?php esc_html_e( 'Status', 'cleaning-booking' ); ?></th>
        <th><?php esc_html_e( 'Update', 'cleaning-booking' ); ?></th>
      </tr>
    </thead>
    <tbody>
    <?php if ( empty( $bookings ) ) : ?>
      <tr><td colspan="11" style="text-align:center;padding:32px;color:#4a7a8a;"><?php esc_html_e( 'No bookings found.', 'cleaning-booking' ); ?></td></tr>
    <?php else : ?>
      <?php foreach ( $bookings as $b ) :
          $nonce        = wp_create_nonce( 'cb_status' );
          $tasks_count  = count( json_decode( $b['tasks'],  true ) ?: [] );
          $addons_count = count( json_decode( $b['addons'], true ) ?: [] );
          $is_com       = ( ( $b['client_type'] ?? '' ) === 'Commercial' );
      ?>
      <tr>
        <td style="color:#4a7a8a;font-size:12px;">#<?php echo esc_html( $b['id'] ); ?></td>
        <td style="white-space:nowrap;font-size:12px;"><?php echo esc_html( date_i18n( 'M j, Y', strtotime( $b['submitted_at'] ) ) ); ?></td>
        <td>
          <a href="<?php echo esc_url( admin_url( 'admin.php?page=cleaning-bookings&view=' . $b['id'] ) ); ?>">
            <?php echo esc_html( $b['client_name'] ); ?>
          </a>
          <?php if ( $b['neighborhood'] ) : ?>
            <br><span style="font-size:11px;color:#4a7a8a;"><?php echo esc_html( $b['neighborhood'] ); ?></span>
          <?php endif; ?>
        </td>
        <td>
          <span class="cb-type-badge cb-type-badge--<?php echo $is_com ? 'com' : 'res'; ?>">
            <?php echo $is_com ? '&#127970;' : '&#127968;'; ?> <?php echo esc_html( $b['client_type'] ?? '' ); ?>
          </span>
        </td>
        <td style="font-size:12px;"><?php echo esc_html( $b['service_type'] ); ?></td>
        <td style="font-size:12px;color:#4a7a8a;">
          <?php if ( $is_com ) : ?>
            <?php echo esc_html( $b['offices'] ); ?> offices &bull;
            <?php echo esc_html( $b['bathrooms'] ); ?> baths &bull;
            <?php echo esc_html( $b['floors'] ); ?> fl
            <?php if ( $b['space_type'] ) : ?><br><em><?php echo esc_html( $b['space_type'] ); ?></em><?php endif; ?>
          <?php else : ?>
            <?php echo esc_html( $b['bedrooms'] ); ?>bd &bull;
            <?php echo esc_html( $b['bathrooms'] ); ?>ba &bull;
            <?php echo esc_html( $b['kitchens'] ); ?>kit
          <?php endif; ?>
          <br><span style="color:#1a6fa8;">
            <?php echo esc_html( $tasks_count ); ?> tasks
            <?php if ( $addons_count ) : ?>, <?php echo esc_html( $addons_count ); ?> add-ons<?php endif; ?>
          </span>
        </td>
        <td style="white-space:nowrap;"><?php echo esc_html( $b['client_phone'] ); ?></td>
        <td style="font-size:12px;"><?php echo esc_html( $b['contact_method'] ); ?></td>
        <td style="white-space:nowrap;">
          <?php if ( (float) ( $b['price_charged'] ?? 0 ) > 0 ) : ?>
            <span style="color:#15803d;font-weight:800;font-size:14px;">$<?php echo esc_html( number_format( (float) $b['price_charged'], 2 ) ); ?></span><br>
          <?php endif; ?>
          <?php if ( (float) ( $b['total_estimate'] ?? 0 ) > 0 ) : ?>
            <span style="color:#94a3b8;font-size:11px;">est. $<?php echo esc_html( number_format( (float) $b['total_estimate'], 2 ) ); ?></span>
          <?php elseif ( ! (float) ( $b['price_charged'] ?? 0 ) ) : ?>
            <span style="color:#94a3b8;">—</span>
          <?php endif; ?>
        </td>
        <td><span class="cb-status cb-status--<?php echo esc_attr( $b['status'] ); ?>"><?php echo esc_html( $b['status'] ); ?></span></td>
        <td>
          <div style="display:flex;flex-wrap:wrap;gap:3px;">
          <?php
          foreach ( $statuses as $s ) {
              if ( $s === $b['status'] ) continue;
              $url = admin_url( 'admin.php?page=cleaning-bookings&action=' . $s . '&id=' . $b['id'] . '&_wpnonce=' . $nonce );
              echo '<a href="' . esc_url( $url ) . '" class="cb-status-btn">' . esc_html( ucfirst( $s ) ) . '</a>';
          }
          ?>
          </div>
        </td>
      </tr>
      <?php endforeach; ?>
    <?php endif; ?>
    </tbody>
  </table>
</div>

<!-- ===== Add Lead Modal ===== -->
<div id="cb-add-lead-modal" class="cb-modal-overlay" style="display:none;">
  <div class="cb-modal">
    <div class="cb-modal-header">
      <h2>&#43; <?php esc_html_e( 'Add Lead Manually', 'cleaning-booking' ); ?></h2>
      <button type="button" class="cb-modal-close" id="cb-close-add-lead">&times;</button>
    </div>
    <form method="POST" action="" class="cb-modal-form">
      <?php wp_nonce_field( 'cb_add_lead' ); ?>
      <input type="hidden" name="cb_add_lead" value="1">

      <!-- Name / Email -->
      <div class="cb-modal-row">
        <label><?php esc_html_e( 'Client Name *', 'cleaning-booking' ); ?>
          <input type="text" name="client_name" required>
        </label>
        <label><?php esc_html_e( 'Email *', 'cleaning-booking' ); ?>
          <input type="email" name="client_email" required>
        </label>
      </div>

      <!-- Phone / Neighborhood -->
      <div class="cb-modal-row">
        <label><?php esc_html_e( 'Phone *', 'cleaning-booking' ); ?>
          <input type="text" name="client_phone" required>
        </label>
        <label><?php esc_html_e( 'Neighborhood', 'cleaning-booking' ); ?>
          <input type="text" name="neighborhood">
        </label>
      </div>

      <!-- Type / Service -->
      <div class="cb-modal-row">
        <label><?php esc_html_e( 'Client Type', 'cleaning-booking' ); ?>
          <select name="client_type" id="cb-lead-type">
            <option value="Residential"><?php esc_html_e( 'Residential', 'cleaning-booking' ); ?></option>
            <option value="Commercial"><?php esc_html_e( 'Commercial', 'cleaning-booking' ); ?></option>
          </select>
        </label>
        <label><?php esc_html_e( 'Service Type', 'cleaning-booking' ); ?>
          <select name="service_type" id="cb-lead-service"></select>
        </label>
      </div>

      <!-- Contact / Language -->
      <div class="cb-modal-row">
        <label><?php esc_html_e( 'Contact Method', 'cleaning-booking' ); ?>
          <select name="contact_method">
            <option value=""><?php esc_html_e( '— Select —', 'cleaning-booking' ); ?></option>
            <option value="Phone Call"><?php esc_html_e( 'Phone Call', 'cleaning-booking' ); ?></option>
            <option value="WhatsApp">WhatsApp</option>
            <option value="SMS/iMessage">SMS/iMessage</option>
            <option value="Email"><?php esc_html_e( 'Email', 'cleaning-booking' ); ?></option>
          </select>
        </label>
        <label><?php esc_html_e( 'Language', 'cleaning-booking' ); ?>
          <select name="language">
            <option value="English">English</option>
            <option value="French">French</option>
          </select>
        </label>
      </div>

      <!-- Status / Date -->
      <div class="cb-modal-row">
        <label><?php esc_html_e( 'Status', 'cleaning-booking' ); ?>
          <select name="status">
            <?php foreach ( $statuses as $_st ) : ?>
              <option value="<?php echo esc_attr( $_st ); ?>"><?php echo esc_html( ucfirst( $_st ) ); ?></option>
            <?php endforeach; ?>
          </select>
        </label>
        <label><?php esc_html_e( 'Date & Time', 'cleaning-booking' ); ?>
          <input type="datetime-local" name="submitted_at" value="<?php echo esc_attr( date( 'Y-m-d\TH:i' ) ); ?>">
        </label>
      </div>

      <!-- ── Residential Details ── -->
      <div id="cb-lead-res-section">
        <p class="cb-modal-section-label">&#127968; <?php esc_html_e( 'Home Details', 'cleaning-booking' ); ?></p>
        <div class="cb-modal-row">
          <label><?php esc_html_e( 'Bedrooms', 'cleaning-booking' ); ?>
            <input type="number" name="bedrooms" value="2" min="1" max="20">
          </label>
          <label><?php esc_html_e( 'Bathrooms', 'cleaning-booking' ); ?>
            <input type="number" name="bathrooms" value="1" min="1" max="20">
          </label>
        </div>
        <div class="cb-modal-row">
          <label><?php esc_html_e( 'Kitchens', 'cleaning-booking' ); ?>
            <input type="number" name="kitchens" value="1" min="1" max="10">
          </label>
          <label><?php esc_html_e( 'Extra Rooms', 'cleaning-booking' ); ?>
            <input type="number" name="extra_rooms" value="0" min="0" max="20">
          </label>
        </div>
        <div class="cb-modal-row">
          <label><?php esc_html_e( 'Square Footage', 'cleaning-booking' ); ?>
            <input type="number" name="square_footage" value="0" min="0">
          </label>
          <label><?php esc_html_e( 'Windows (inside)', 'cleaning-booking' ); ?>
            <input type="number" name="windows" value="0" min="0" max="50">
          </label>
        </div>
        <div class="cb-modal-row">
          <label><?php esc_html_e( 'Bed Making Preference', 'cleaning-booking' ); ?>
            <select name="bed_preference">
              <option value=""><?php esc_html_e( 'No preference', 'cleaning-booking' ); ?></option>
              <option value="Tucked"><?php esc_html_e( 'Tucked', 'cleaning-booking' ); ?></option>
              <option value="Untucked"><?php esc_html_e( 'Untucked', 'cleaning-booking' ); ?></option>
            </select>
          </label>
          <label></label>
        </div>
        <p class="cb-modal-section-label"><?php esc_html_e( 'Add-ons', 'cleaning-booking' ); ?></p>
        <div class="cb-lead-addon-grid">
          <label><input type="checkbox" name="addons[]" value="Extra dirty baseboards"><?php esc_html_e( 'Extra dirty baseboards', 'cleaning-booking' ); ?></label>
          <label><input type="checkbox" name="addons[]" value="Inside Cabinets"><?php esc_html_e( 'Inside Cabinets', 'cleaning-booking' ); ?></label>
          <label><input type="checkbox" name="addons[]" value="I smoke inside"><?php esc_html_e( 'I smoke inside', 'cleaning-booking' ); ?></label>
          <label><input type="checkbox" name="addons[]" value="I have pets"><?php esc_html_e( 'I have pets', 'cleaning-booking' ); ?></label>
          <label><input type="checkbox" name="addons[]" value="Inside Fridge">Inside Fridge (+$35)</label>
          <label><input type="checkbox" name="addons[]" value="Inside Oven">Inside Oven (+$35)</label>
          <label><input type="checkbox" name="addons[]" value="Grout Cleaning">Grout Cleaning (+$45)</label>
          <label><input type="checkbox" name="addons[]" value="Upholstery Deep Clean (Full Carpets, Couches, Chairs)">Upholstery Deep Clean (+$80)</label>
        </div>
      </div>

      <!-- ── Commercial Details ── -->
      <div id="cb-lead-com-section" style="display:none;">
        <p class="cb-modal-section-label">&#127970; <?php esc_html_e( 'Commercial Space Details', 'cleaning-booking' ); ?></p>
        <div class="cb-modal-row">
          <label><?php esc_html_e( 'Offices', 'cleaning-booking' ); ?>
            <input type="number" name="offices" value="1" min="1" max="999">
          </label>
          <label><?php esc_html_e( 'Bathrooms', 'cleaning-booking' ); ?>
            <input type="number" name="bathrooms" value="1" min="1" max="50">
          </label>
        </div>
        <div class="cb-modal-row">
          <label><?php esc_html_e( 'Floors', 'cleaning-booking' ); ?>
            <input type="number" name="floors" value="1" min="1" max="100">
          </label>
          <label><?php esc_html_e( 'Square Footage', 'cleaning-booking' ); ?>
            <input type="number" name="square_footage" value="0" min="0">
          </label>
        </div>
        <div class="cb-modal-row">
          <label><?php esc_html_e( 'Space Type', 'cleaning-booking' ); ?>
            <select name="space_type">
              <option value=""><?php esc_html_e( '— Select —', 'cleaning-booking' ); ?></option>
              <option value="Office Building"><?php esc_html_e( 'Office Building', 'cleaning-booking' ); ?></option>
              <option value="Retail Store"><?php esc_html_e( 'Retail Store', 'cleaning-booking' ); ?></option>
              <option value="Restaurant"><?php esc_html_e( 'Restaurant', 'cleaning-booking' ); ?></option>
              <option value="Medical / Dental"><?php esc_html_e( 'Medical / Dental', 'cleaning-booking' ); ?></option>
              <option value="Industrial / Warehouse"><?php esc_html_e( 'Industrial / Warehouse', 'cleaning-booking' ); ?></option>
              <option value="Other"><?php esc_html_e( 'Other', 'cleaning-booking' ); ?></option>
            </select>
          </label>
          <label><?php esc_html_e( 'Windows (inside)', 'cleaning-booking' ); ?>
            <input type="number" name="windows" value="0" min="0" max="200">
          </label>
        </div>
        <p class="cb-modal-section-label"><?php esc_html_e( 'Add-ons', 'cleaning-booking' ); ?></p>
        <div class="cb-lead-addon-grid">
          <label><input type="checkbox" name="addons[]" value="Sanitizing Services"><?php esc_html_e( 'Sanitizing Services', 'cleaning-booking' ); ?></label>
          <label><input type="checkbox" name="addons[]" value="Office Kitchen Cleaning"><?php esc_html_e( 'Office Kitchen Cleaning', 'cleaning-booking' ); ?></label>
          <label><input type="checkbox" name="addons[]" value="Common Area Deep Clean"><?php esc_html_e( 'Common Area Deep Clean', 'cleaning-booking' ); ?></label>
          <label><input type="checkbox" name="addons[]" value="Waste Removal Assistance"><?php esc_html_e( 'Waste Removal Assistance', 'cleaning-booking' ); ?></label>
          <label><input type="checkbox" name="addons[]" value="Floor Waxing/Buffing">Floor Waxing/Buffing (+$150)</label>
          <label><input type="checkbox" name="addons[]" value="Carpet Shampooing">Carpet Shampooing (+$120)</label>
          <label><input type="checkbox" name="addons[]" value="High Dusting Package">High Dusting Package (+$75)</label>
          <label><input type="checkbox" name="addons[]" value="Exterior Window Cleaning">Exterior Window Cleaning (+$8/win)</label>
        </div>
      </div>

      <!-- Notes -->
      <label style="display:block;margin-bottom:16px;"><?php esc_html_e( 'Notes', 'cleaning-booking' ); ?>
        <textarea name="notes" rows="3" style="width:100%;margin-top:4px;"></textarea>
      </label>

      <div class="cb-modal-actions">
        <button type="submit" class="button button-primary"><?php esc_html_e( 'Save Lead', 'cleaning-booking' ); ?></button>
        <button type="button" class="button" id="cb-close-add-lead-2"><?php esc_html_e( 'Cancel', 'cleaning-booking' ); ?></button>
      </div>
    </form>
  </div>
</div>

<script>
(function(){
  var modal  = document.getElementById('cb-add-lead-modal');
  var open   = document.getElementById('cb-open-add-lead');
  var close1 = document.getElementById('cb-close-add-lead');
  var close2 = document.getElementById('cb-close-add-lead-2');

  var resServices = ['Weekly','Bi-Weekly','Monthly','Deep Clean','Move-in/Move-out Clean','Post Construction Clean'];
  var comServices = ['Weekly Office','Bi-Weekly Office','Monthly Office','Deep Office Clean','Commercial Move-in/out','Post Construction Commercial'];

  function setInputsDisabled(section, disabled) {
    section.querySelectorAll('input,select,textarea').forEach(function(el) {
      el.disabled = disabled;
    });
  }

  function updateLeadType(type) {
    var isRes     = (type !== 'Commercial');
    var resSection = document.getElementById('cb-lead-res-section');
    var comSection = document.getElementById('cb-lead-com-section');
    var svcSelect  = document.getElementById('cb-lead-service');

    resSection.style.display = isRes ? '' : 'none';
    comSection.style.display = isRes ? 'none' : '';
    setInputsDisabled(resSection, !isRes);
    setInputsDisabled(comSection,  isRes);

    var services = isRes ? resServices : comServices;
    svcSelect.innerHTML = services.map(function(s) {
      return '<option value="' + s + '">' + s + '</option>';
    }).join('');
  }

  function openModal()  { modal.style.display = 'flex'; }
  function closeModal() { modal.style.display = 'none'; }

  open.addEventListener('click', openModal);
  close1.addEventListener('click', closeModal);
  close2.addEventListener('click', closeModal);
  modal.addEventListener('click', function(e){ if (e.target === modal) closeModal(); });
  document.getElementById('cb-lead-type').addEventListener('change', function() {
    updateLeadType(this.value);
  });

  updateLeadType('Residential');
})();
</script>
