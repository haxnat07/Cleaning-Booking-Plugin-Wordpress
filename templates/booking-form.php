<?php if ( ! defined( 'ABSPATH' ) ) exit;
$pricing = cb_get_pricing();
$res     = $pricing['res'];
$com     = $pricing['com'];
?>
<div class="cb-wrap" id="cb-booking-form">

  <!-- ===== PROGRESS BAR ===== -->
  <div class="cb-progress">
    <div class="cb-progress-line"><div class="cb-progress-fill" id="cb-progress-fill"></div></div>
    <div class="cb-step-dots">
      <div class="cb-dot active" data-step="1"><span class="cb-dot-icon">&#127968;</span><span class="cb-dot-label"><?php esc_html_e( 'Type', 'cleaning-booking' ); ?></span></div>
      <div class="cb-dot" data-step="2"><span class="cb-dot-icon">&#128203;</span><span class="cb-dot-label"><?php esc_html_e( 'Service', 'cleaning-booking' ); ?></span></div>
      <div class="cb-dot" data-step="3"><span class="cb-dot-icon">&#128196;</span><span class="cb-dot-label"><?php esc_html_e( 'Details', 'cleaning-booking' ); ?></span></div>
      <div class="cb-dot" data-step="4"><span class="cb-dot-icon">&#9881;</span><span class="cb-dot-label"><?php esc_html_e( 'Customize', 'cleaning-booking' ); ?></span></div>
      <div class="cb-dot" data-step="5"><span class="cb-dot-icon">&#128100;</span><span class="cb-dot-label"><?php esc_html_e( 'Contact', 'cleaning-booking' ); ?></span></div>
    </div>
  </div>

  <!-- ===== STEP 1: TYPE ===== -->
  <div class="cb-panel" id="cb-step-1">
    <h2 class="cb-title"><?php esc_html_e( 'What type of cleaning do you need?', 'cleaning-booking' ); ?></h2>
    <p class="cb-subtitle"><?php esc_html_e( 'Choose the option that best fits your space', 'cleaning-booking' ); ?></p>
    <div class="cb-type-grid">
      <label class="cb-type-card" data-value="Residential">
        <input type="radio" name="client_type" value="Residential">
        <span class="cb-type-icon cb-icon--blue">&#127968;</span>
        <strong><?php esc_html_e( 'Residential', 'cleaning-booking' ); ?></strong>
        <span class="cb-type-sub"><?php esc_html_e( 'Homes, apartments & condos', 'cleaning-booking' ); ?></span>
      </label>
      <label class="cb-type-card" data-value="Commercial">
        <input type="radio" name="client_type" value="Commercial">
        <span class="cb-type-icon cb-icon--teal">&#127970;</span>
        <strong><?php esc_html_e( 'Commercial', 'cleaning-booking' ); ?></strong>
        <span class="cb-type-sub"><?php esc_html_e( 'Offices, retail & commercial spaces', 'cleaning-booking' ); ?></span>
      </label>
    </div>
    <p class="cb-error" id="cb-err-1" style="display:none;"><?php esc_html_e( 'Please select a type to continue.', 'cleaning-booking' ); ?></p>
    <div class="cb-actions cb-actions--right">
      <button class="cb-btn cb-btn--primary cb-next" data-step="1"><?php esc_html_e( 'Continue', 'cleaning-booking' ); ?> &rsaquo;</button>
    </div>
  </div>

  <!-- ===== STEP 2: SERVICE ===== -->
  <div class="cb-panel cb-panel--hidden" id="cb-step-2">
    <h2 class="cb-title"><?php esc_html_e( 'Select your cleaning service', 'cleaning-booking' ); ?></h2>
    <p class="cb-subtitle"><?php esc_html_e( 'Recurring services are commitment-free', 'cleaning-booking' ); ?> &mdash; <strong><?php esc_html_e( '3 Hour Minimum', 'cleaning-booking' ); ?></strong></p>
    <p class="cb-error" id="cb-err-2" style="display:none;"><?php esc_html_e( 'Please select a service to continue.', 'cleaning-booking' ); ?></p>

    <!-- Residential services -->
    <div class="cb-res-only">
      <h3 class="cb-section-label"><?php esc_html_e( 'Recurring Services', 'cleaning-booking' ); ?></h3>
      <div class="cb-service-grid cb-service-grid--3">
        <?php
        $res_recurring = [
          'Weekly'    => [ 'icon' => '&#127968;', 'color' => 'cb-icon--green'  ],
          'Bi-Weekly' => [ 'icon' => '&#128336;', 'color' => 'cb-icon--purple' ],
          'Monthly'   => [ 'icon' => '&#9889;',   'color' => 'cb-icon--orange' ],
        ];
        foreach ( $res_recurring as $key => $ic ) :
          $svc = $res[ $key ];
        ?>
        <label class="cb-service-card" data-value="<?php echo esc_attr( $key ); ?>">
          <input type="radio" name="service_type" value="<?php echo esc_attr( $key ); ?>">
          <span class="cb-card-icon <?php echo esc_attr( $ic['color'] ); ?>"><?php echo wp_kses_post( $ic['icon'] ); ?></span>
          <strong><?php echo esc_html( __( $key, 'cleaning-booking' ) ); ?></strong>
          <span class="cb-card-sub"><?php echo esc_html( __( $svc['label'], 'cleaning-booking' ) ); ?></span>
          <span class="cb-card-price"><?php printf( esc_html__( 'From $%s for 3 hrs', 'cleaning-booking' ), number_format( $svc['base'], 0 ) ); ?></span>
          <span class="cb-card-extra">+$<?php echo esc_html( number_format( $svc['extra'], 2 ) ); ?>/hr</span>
        </label>
        <?php endforeach; ?>
      </div>
      <h3 class="cb-section-label"><?php esc_html_e( 'One-Time Services', 'cleaning-booking' ); ?></h3>
      <div class="cb-service-grid cb-service-grid--3">
        <?php
        $res_onetime = [
          'Deep Clean'              => [ 'icon' => '&#129529;', 'color' => 'cb-icon--blue' ],
          'Move-in/Move-out Clean'  => [ 'icon' => '&#128666;', 'color' => 'cb-icon--teal' ],
          'Post Construction Clean' => [ 'icon' => '&#128736;', 'color' => 'cb-icon--gray' ],
        ];
        foreach ( $res_onetime as $key => $ic ) :
          $svc = $res[ $key ];
        ?>
        <label class="cb-service-card" data-value="<?php echo esc_attr( $key ); ?>">
          <input type="radio" name="service_type" value="<?php echo esc_attr( $key ); ?>">
          <span class="cb-card-icon <?php echo esc_attr( $ic['color'] ); ?>"><?php echo wp_kses_post( $ic['icon'] ); ?></span>
          <strong><?php echo esc_html( __( $key, 'cleaning-booking' ) ); ?></strong>
          <span class="cb-card-price"><?php printf( esc_html__( 'From $%s', 'cleaning-booking' ), number_format( $svc['base'], 0 ) ); ?></span>
          <span class="cb-card-extra">+$<?php echo esc_html( number_format( $svc['extra'], 0 ) ); ?>/hr</span>
        </label>
        <?php endforeach; ?>
      </div>
    </div><!-- .cb-res-only -->

    <!-- Commercial services -->
    <div class="cb-com-only" style="display:none;">
      <h3 class="cb-section-label"><?php esc_html_e( 'Recurring Commercial Services', 'cleaning-booking' ); ?></h3>
      <div class="cb-service-grid cb-service-grid--3">
        <?php
        $com_recurring = [
          'Weekly Office'    => [ 'icon' => '&#127970;', 'color' => 'cb-icon--green'  ],
          'Bi-Weekly Office' => [ 'icon' => '&#128336;', 'color' => 'cb-icon--purple' ],
          'Monthly Office'   => [ 'icon' => '&#9889;',   'color' => 'cb-icon--orange' ],
        ];
        foreach ( $com_recurring as $key => $ic ) :
          $svc = $com[ $key ];
        ?>
        <label class="cb-service-card" data-value="<?php echo esc_attr( $key ); ?>">
          <input type="radio" name="service_type" value="<?php echo esc_attr( $key ); ?>">
          <span class="cb-card-icon <?php echo esc_attr( $ic['color'] ); ?>"><?php echo wp_kses_post( $ic['icon'] ); ?></span>
          <strong><?php echo esc_html( __( $key, 'cleaning-booking' ) ); ?></strong>
          <span class="cb-card-sub"><?php echo esc_html( __( $svc['label'], 'cleaning-booking' ) ); ?></span>
          <span class="cb-card-price"><?php printf( esc_html__( 'From $%s', 'cleaning-booking' ), number_format( $svc['base'], 0 ) ); ?></span>
          <span class="cb-card-extra">+$<?php echo esc_html( number_format( $svc['extra'], 0 ) ); ?>/hr</span>
        </label>
        <?php endforeach; ?>
      </div>
      <h3 class="cb-section-label"><?php esc_html_e( 'One-Time Commercial Services', 'cleaning-booking' ); ?></h3>
      <div class="cb-service-grid cb-service-grid--3">
        <?php
        $com_onetime = [
          'Deep Office Clean'            => [ 'icon' => '&#129529;', 'color' => 'cb-icon--blue' ],
          'Commercial Move-in/out'       => [ 'icon' => '&#128666;', 'color' => 'cb-icon--teal' ],
          'Post Construction Commercial' => [ 'icon' => '&#128736;', 'color' => 'cb-icon--gray' ],
        ];
        foreach ( $com_onetime as $key => $ic ) :
          $svc = $com[ $key ];
        ?>
        <label class="cb-service-card" data-value="<?php echo esc_attr( $key ); ?>">
          <input type="radio" name="service_type" value="<?php echo esc_attr( $key ); ?>">
          <span class="cb-card-icon <?php echo esc_attr( $ic['color'] ); ?>"><?php echo wp_kses_post( $ic['icon'] ); ?></span>
          <strong><?php echo esc_html( __( $key, 'cleaning-booking' ) ); ?></strong>
          <span class="cb-card-price"><?php printf( esc_html__( 'From $%s', 'cleaning-booking' ), number_format( $svc['base'], 0 ) ); ?></span>
          <span class="cb-card-extra">+$<?php echo esc_html( number_format( $svc['extra'], 0 ) ); ?>/hr</span>
        </label>
        <?php endforeach; ?>
      </div>
    </div><!-- .cb-com-only -->

    <div class="cb-actions cb-actions--split">
      <button class="cb-btn cb-btn--outline cb-back" data-step="2">&lsaquo; <?php esc_html_e( 'Back', 'cleaning-booking' ); ?></button>
      <button class="cb-btn cb-btn--primary cb-next" data-step="2"><?php esc_html_e( 'Continue', 'cleaning-booking' ); ?> &rsaquo;</button>
    </div>
  </div>

  <!-- ===== STEP 3: DETAILS ===== -->
  <div class="cb-panel cb-panel--hidden" id="cb-step-3">

    <!-- Residential details -->
    <div class="cb-res-only">
      <h2 class="cb-title"><?php esc_html_e( 'Home Details', 'cleaning-booking' ); ?></h2>
      <?php
      $res_sliders = [
        [ 'id' => 'range-res-bedrooms',   'label' => 'Bedrooms',      'min' => 1, 'max' => 10,   'default' => 1, 'step' => 1,   'note' => '' ],
        [ 'id' => 'range-res-bathrooms',  'label' => 'Bathrooms',     'min' => 1, 'max' => 10,   'default' => 1, 'step' => 1,   'note' => '' ],
        [ 'id' => 'range-res-kitchens',   'label' => 'Kitchens',      'min' => 1, 'max' => 5,    'default' => 1, 'step' => 1,   'note' => '' ],
        [ 'id' => 'range-res-extra',      'label' => 'Extra Rooms',   'min' => 0, 'max' => 10,   'default' => 0, 'step' => 1,   'note' => 'e.g. Game room, Basement, Fitness room, Office' ],
        [ 'id' => 'range-res-sqft',       'label' => 'Square Footage','min' => 0, 'max' => 5000, 'default' => 0, 'step' => 100, 'note' => '' ],
      ];
      foreach ( $res_sliders as $s ) :
        $val_id = 'val-' . $s['id'];
      ?>
      <div class="cb-slider-card">
        <div class="cb-slider-header">
          <span class="cb-slider-val" id="<?php echo esc_attr( $val_id ); ?>"><?php echo esc_html( $s['default'] ); ?></span>
          <span class="cb-slider-label"><?php echo esc_html( __( $s['label'], 'cleaning-booking' ) ); ?></span>
        </div>
        <?php if ( $s['note'] ) : ?><p class="cb-slider-note"><?php echo esc_html( __( $s['note'], 'cleaning-booking' ) ); ?></p><?php endif; ?>
        <input type="range" class="cb-range" id="<?php echo esc_attr( $s['id'] ); ?>"
               data-display="<?php echo esc_attr( $val_id ); ?>"
               min="<?php echo esc_attr( $s['min'] ); ?>" max="<?php echo esc_attr( $s['max'] ); ?>"
               step="<?php echo esc_attr( $s['step'] ); ?>" value="<?php echo esc_attr( $s['default'] ); ?>">
        <?php if ( $s['id'] === 'range-res-sqft' ) : ?>
          <label class="cb-checkbox-label">
            <input type="checkbox" id="cb-sq-unknown-res">
            <?php esc_html_e( "I don't know", 'cleaning-booking' ); ?>
          </label>
        <?php endif; ?>
      </div>
      <?php endforeach; ?>
    </div><!-- .cb-res-only -->

    <!-- Commercial details -->
    <div class="cb-com-only" style="display:none;">
      <h2 class="cb-title"><?php esc_html_e( 'Commercial Space Details', 'cleaning-booking' ); ?></h2>

      <p class="cb-section-label"><?php esc_html_e( 'Space Type', 'cleaning-booking' ); ?></p>
      <div class="cb-service-grid cb-service-grid--3">
        <?php
        $space_types = [
          [ 'value' => 'Office',     'icon' => '&#128187;', 'color' => 'cb-icon--blue'   ],
          [ 'value' => 'Retail',     'icon' => '&#127978;', 'color' => 'cb-icon--green'  ],
          [ 'value' => 'Restaurant', 'icon' => '&#127860;', 'color' => 'cb-icon--orange' ],
          [ 'value' => 'Healthcare', 'icon' => '&#127973;', 'color' => 'cb-icon--red'    ],
          [ 'value' => 'Warehouse',  'icon' => '&#127981;', 'color' => 'cb-icon--gray'   ],
          [ 'value' => 'Other',      'icon' => '&#127970;', 'color' => 'cb-icon--teal'   ],
        ];
        foreach ( $space_types as $st ) :
        ?>
        <label class="cb-service-card cb-service-card--sm" data-value="<?php echo esc_attr( $st['value'] ); ?>">
          <input type="radio" name="space_type" value="<?php echo esc_attr( $st['value'] ); ?>">
          <span class="cb-card-icon <?php echo esc_attr( $st['color'] ); ?>"><?php echo wp_kses_post( $st['icon'] ); ?></span>
          <span><?php echo esc_html( __( $st['value'], 'cleaning-booking' ) ); ?></span>
        </label>
        <?php endforeach; ?>
      </div>

      <?php
      $com_sliders = [
        [ 'id' => 'range-com-offices',  'label' => 'Offices / Work Areas', 'min' => 1, 'max' => 50,    'default' => 1, 'step' => 1,   'note' => '' ],
        [ 'id' => 'range-com-bathrooms','label' => 'Bathrooms',            'min' => 1, 'max' => 20,    'default' => 1, 'step' => 1,   'note' => '' ],
        [ 'id' => 'range-com-floors',   'label' => 'Floors',               'min' => 1, 'max' => 20,    'default' => 1, 'step' => 1,   'note' => '' ],
        [ 'id' => 'range-com-sqft',     'label' => 'Square Footage',       'min' => 0, 'max' => 50000, 'default' => 0, 'step' => 500, 'note' => '' ],
      ];
      foreach ( $com_sliders as $s ) :
        $val_id = 'val-' . $s['id'];
      ?>
      <div class="cb-slider-card">
        <div class="cb-slider-header">
          <span class="cb-slider-val" id="<?php echo esc_attr( $val_id ); ?>"><?php echo esc_html( $s['default'] ); ?></span>
          <span class="cb-slider-label"><?php echo esc_html( __( $s['label'], 'cleaning-booking' ) ); ?></span>
        </div>
        <?php if ( $s['note'] ) : ?><p class="cb-slider-note"><?php echo esc_html( __( $s['note'], 'cleaning-booking' ) ); ?></p><?php endif; ?>
        <input type="range" class="cb-range" id="<?php echo esc_attr( $s['id'] ); ?>"
               data-display="<?php echo esc_attr( $val_id ); ?>"
               min="<?php echo esc_attr( $s['min'] ); ?>" max="<?php echo esc_attr( $s['max'] ); ?>"
               step="<?php echo esc_attr( $s['step'] ); ?>" value="<?php echo esc_attr( $s['default'] ); ?>">
        <?php if ( $s['id'] === 'range-com-sqft' ) : ?>
          <label class="cb-checkbox-label">
            <input type="checkbox" id="cb-sq-unknown-com">
            <?php esc_html_e( "I don't know", 'cleaning-booking' ); ?>
          </label>
        <?php endif; ?>
      </div>
      <?php endforeach; ?>
    </div><!-- .cb-com-only -->

    <div class="cb-actions cb-actions--split">
      <button class="cb-btn cb-btn--outline cb-back" data-step="3">&lsaquo; <?php esc_html_e( 'Back', 'cleaning-booking' ); ?></button>
      <button class="cb-btn cb-btn--primary cb-next" data-step="3"><?php esc_html_e( 'Continue', 'cleaning-booking' ); ?> &rsaquo;</button>
    </div>
  </div>

  <!-- ===== STEP 4: CUSTOMIZE ===== -->
  <div class="cb-panel cb-panel--hidden" id="cb-step-4">
    <h2 class="cb-title"><?php esc_html_e( 'Customize Your Service', 'cleaning-booking' ); ?></h2>
    <p class="cb-subtitle"><?php esc_html_e( 'Optional — you can discuss details with our expert by phone', 'cleaning-booking' ); ?></p>

    <!-- ── Residential Customize ── -->
    <div class="cb-res-only">
      <?php
      $res_task_groups = [
        'Kitchen' => [
          'Clean countertops & surfaces',
          'Clean stovetop & appliance exteriors',
          'Wipe exterior of cabinets',
          'Clean sink & fixtures',
          'Sweep & mop floors',
        ],
        'Bathrooms' => [
          'Clean & disinfect toilet, sink, tub/shower',
          'Wipe mirrors & fixtures',
          'Sanitize high-touch spots (doorknobs, handles, switches)',
          'Empty trash & replace liner',
          'Sweep & mop floors',
        ],
        'Living Areas' => [
          'Dust furniture & surfaces',
          'Vacuum carpets & rugs',
          'Wipe high-touch spots',
          'Tidy & organize visible areas',
        ],
        'Bedrooms' => [
          'Make beds',
          'Dust furniture & surfaces',
          'Vacuum carpets & rugs',
          'Wipe high-touch spots',
          'Empty trash',
        ],
        'Optional Housekeeping Chores (May require additional time)' => [
          'Wash dishes / load dishwasher',
          'Clean microwave interior',
          'Wipe down small appliances',
          'Take out trash & recycling',
          'Water plants',
          'Tidy entryway / mudroom',
          'Wipe light switches & outlet covers',
          'Clean patio / balcony (sweep)',
          'Fold & put away laundry',
        ],
      ];
      $res_group_icons = [
        'Kitchen'       => '&#127859;',
        'Bathrooms'     => '&#128700;',
        'Living Areas'  => '&#128250;',
        'Bedrooms'      => '&#128716;',
        'Optional Housekeeping Chores (May require additional time)' => '&#128196;',
      ];
      $res_optional = 'Optional Housekeeping Chores (May require additional time)';

      foreach ( $res_task_groups as $group => $tasks ) :
        $is_opt  = ( $group === $res_optional );
        $checked = ! $is_opt;
        $sel     = $checked ? count( $tasks ) : 0;
        $key     = 'res-' . sanitize_title( $group );
      ?>
      <div class="cb-task-group" id="tg-<?php echo esc_attr( $key ); ?>">
        <button type="button" class="cb-task-group-header" aria-expanded="false">
          <span class="cb-tg-icon"><?php echo wp_kses_post( $res_group_icons[ $group ] ?? '&#9744;' ); ?></span>
          <span class="cb-tg-title"><?php echo esc_html( __( $group, 'cleaning-booking' ) ); ?></span>
          <span class="cb-tg-count" id="count-<?php echo esc_attr( $key ); ?>"><?php echo esc_html( $sel . '/' . count( $tasks ) ); ?> <?php esc_html_e( 'tasks selected', 'cleaning-booking' ); ?></span>
          <span class="cb-tg-arrow">&#8250;</span>
        </button>
        <div class="cb-task-list" style="display:none;">
          <?php foreach ( $tasks as $task ) : ?>
          <label class="cb-task-item">
            <input type="checkbox" name="tasks[]" value="<?php echo esc_attr( $group . ': ' . $task ); ?>" <?php checked( $checked ); ?> data-group="<?php echo esc_attr( $key ); ?>">
            <span class="cb-task-check"></span>
            <?php echo esc_html( __( $task, 'cleaning-booking' ) ); ?>
          </label>
          <?php endforeach; ?>
        </div>
      </div>
      <?php endforeach; ?>

      <h3 class="cb-section-label cb-section-label--top"><?php esc_html_e( 'Additional Options', 'cleaning-booking' ); ?></h3>
      <p class="cb-subtitle cb-subtitle--sm"><?php esc_html_e( 'May require additional time', 'cleaning-booking' ); ?></p>
      <div class="cb-addon-grid">
        <?php
        $res_addons = [
          [ 'value' => 'Extra dirty baseboards', 'icon' => '&#128718;', 'color' => 'cb-icon--orange' ],
          [ 'value' => 'Inside Cabinets',        'icon' => '&#128718;', 'color' => 'cb-icon--blue'   ],
          [ 'value' => 'I smoke inside',          'icon' => '&#128684;', 'color' => 'cb-icon--dark'   ],
          [ 'value' => 'I have pets',             'icon' => '&#128062;', 'color' => 'cb-icon--orange' ],
        ];
        foreach ( $res_addons as $a ) : ?>
        <label class="cb-addon-card">
          <input type="checkbox" name="addons[]" value="<?php echo esc_attr( $a['value'] ); ?>">
          <span class="cb-card-icon <?php echo esc_attr( $a['color'] ); ?>"><?php echo wp_kses_post( $a['icon'] ); ?></span>
          <span><?php echo esc_html( __( $a['value'], 'cleaning-booking' ) ); ?></span>
        </label>
        <?php endforeach; ?>
      </div>

      <h3 class="cb-section-label cb-section-label--top"><?php esc_html_e( 'Special Services', 'cleaning-booking' ); ?></h3>
      <p class="cb-subtitle cb-subtitle--sm cb-subtitle--green"><?php esc_html_e( 'Extra fees waived on bi-weekly & more frequent recurring subscriptions!', 'cleaning-booking' ); ?></p>
      <div class="cb-addon-grid">
        <?php
        $res_specials = [
          [ 'value' => 'Inside Fridge',                                         'icon' => '&#128716;', 'color' => 'cb-icon--blue',   'price' => '+$' . number_format( $pricing['specials']['Inside Fridge'], 0 ) ],
          [ 'value' => 'Inside Oven',                                           'icon' => '&#128718;', 'color' => 'cb-icon--red',    'price' => '+$' . number_format( $pricing['specials']['Inside Oven'],   0 ) ],
          [ 'value' => 'Grout Cleaning',                                        'icon' => '&#128718;', 'color' => 'cb-icon--dark',   'price' => '+$' . number_format( $pricing['specials']['Grout Cleaning'],0 ) ],
          [ 'value' => 'Upholstery Deep Clean (Full Carpets, Couches, Chairs)', 'icon' => '&#128718;', 'color' => 'cb-icon--orange', 'price' => 'From $' . number_format( $pricing['specials']['Upholstery Deep Clean (Full Carpets, Couches, Chairs)'], 0 ), 'pc' => 'cb-price--green' ],
        ];
        foreach ( $res_specials as $sp ) : ?>
        <label class="cb-addon-card">
          <input type="checkbox" name="addons[]" value="<?php echo esc_attr( $sp['value'] ); ?>">
          <span class="cb-card-icon <?php echo esc_attr( $sp['color'] ); ?>"><?php echo wp_kses_post( $sp['icon'] ); ?></span>
          <span><?php echo esc_html( __( $sp['value'], 'cleaning-booking' ) ); ?></span>
          <span class="cb-addon-price <?php echo esc_attr( $sp['pc'] ?? '' ); ?>"><?php echo esc_html( $sp['price'] ); ?></span>
        </label>
        <?php endforeach; ?>
      </div>

      <div class="cb-windows-row">
        <span class="cb-card-icon cb-icon--blue">&#128196;</span>
        <div class="cb-windows-info">
          <strong><?php esc_html_e( 'Windows (Inside only, winter)', 'cleaning-booking' ); ?></strong>
          <span class="cb-addon-price">+$<?php echo esc_html( number_format( $pricing['specials']['Windows'], 0 ) ); ?> <?php esc_html_e( 'each', 'cleaning-booking' ); ?></span>
        </div>
        <div class="cb-counter" data-target="windows-res">
          <button type="button" class="cb-counter-btn cb-counter-dec" aria-label="<?php esc_attr_e( 'Decrease', 'cleaning-booking' ); ?>">&#8722;</button>
          <span class="cb-counter-val" id="windows-res-val">0</span>
          <input type="hidden" id="windows-res-input" value="0">
          <button type="button" class="cb-counter-btn cb-counter-inc" aria-label="<?php esc_attr_e( 'Increase', 'cleaning-booking' ); ?>">&#43;</button>
        </div>
      </div>

      <div class="cb-section-label cb-section-label--top"><?php esc_html_e( 'Bed Making Preference', 'cleaning-booking' ); ?></div>
      <div class="cb-service-grid cb-service-grid--2">
        <label class="cb-service-card cb-service-card--sm" data-value="Tucked">
          <input type="radio" name="bed_preference" value="Tucked">
          <span class="cb-card-icon cb-icon--blue">
            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 44 44" width="34" height="34" fill="none" aria-hidden="true">
              <rect x="2" y="28" width="40" height="12" rx="3" fill="#94a3b8"/>
              <rect x="2" y="10" width="6" height="30" rx="2" fill="#7c8fa1"/>
              <rect x="36" y="22" width="6" height="18" rx="2" fill="#7c8fa1"/>
              <rect x="9" y="14" width="27" height="24" rx="2" fill="#bfdbfe"/>
              <rect x="11" y="16" width="9" height="6" rx="2" fill="#fff" stroke="#93c5fd" stroke-width="1"/>
              <rect x="9" y="22" width="27" height="3" rx="1" fill="#60a5fa"/>
            </svg>
          </span>
          <?php esc_html_e( 'Tucked', 'cleaning-booking' ); ?>
        </label>
        <label class="cb-service-card cb-service-card--sm" data-value="Untucked">
          <input type="radio" name="bed_preference" value="Untucked">
          <span class="cb-card-icon cb-icon--purple">
            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 44 44" width="34" height="34" fill="none" aria-hidden="true">
              <rect x="2" y="28" width="40" height="12" rx="3" fill="#94a3b8"/>
              <rect x="2" y="10" width="6" height="30" rx="2" fill="#7c8fa1"/>
              <rect x="36" y="22" width="6" height="18" rx="2" fill="#7c8fa1"/>
              <rect x="9" y="14" width="27" height="24" rx="2" fill="#e9d5ff"/>
              <rect x="11" y="15" width="9" height="6" rx="2" fill="#fff" stroke="#d8b4fe" stroke-width="1" transform="rotate(-8 15 18)"/>
              <path d="M9 23 Q15 19 21 23 Q27 27 33 23 Q36 21 36 23" stroke="#a855f7" stroke-width="2.5" fill="none" stroke-linecap="round"/>
            </svg>
          </span>
          <?php esc_html_e( 'Untucked', 'cleaning-booking' ); ?>
        </label>
      </div>
    </div><!-- .cb-res-only -->

    <!-- ── Commercial Customize ── -->
    <div class="cb-com-only" style="display:none;">
      <?php
      $com_task_groups = [
        'Entrance & Reception' => [
          'Clean entrance mats & doors',
          'Wipe reception desk & surfaces',
          'Sanitize high-touch points (handles, intercom)',
          'Sweep & mop entrance floors',
          'Empty trash & replace liner',
        ],
        'Workstations & Offices' => [
          'Wipe down desks and monitors',
          'Sanitize keyboards and phones',
          'Dust shelves and filing cabinets',
          'Vacuum carpets and chairs',
          'Empty trash & replace liner',
          'Clean glass partitions and doors',
        ],
        'Bathrooms' => [
          'Clean & disinfect toilets and urinals',
          'Scrub sinks and faucets',
          'Restock soap, paper towels & toilet paper',
          'Wipe mirrors and surfaces',
          'Sweep & mop floors',
          'Empty trash & replace liner',
        ],
        'Kitchen / Break Room' => [
          'Wipe countertops and table surfaces',
          'Clean microwave interior & exterior',
          'Clean sink and fixtures',
          'Wipe appliance exteriors (fridge, toaster, etc.)',
          'Sweep & mop floors',
          'Empty trash & replace liner',
        ],
        'Meeting Rooms' => [
          'Wipe conference table & chairs',
          'Clean whiteboard / glass board',
          'Dust AV equipment and surfaces',
          'Vacuum carpet or mop floors',
          'Empty trash & replace liner',
        ],
        'Common Areas & Hallways' => [
          'Vacuum carpets and rugs',
          'Sweep & mop hard floors',
          'Dust handrails and ledges',
          'Wipe elevator buttons and door frames',
          'Empty trash cans',
        ],
      ];
      $com_group_icons = [
        'Entrance & Reception'    => '&#127968;',
        'Workstations & Offices'  => '&#128187;',
        'Bathrooms'               => '&#128700;',
        'Kitchen / Break Room'    => '&#127860;',
        'Meeting Rooms'           => '&#128203;',
        'Common Areas & Hallways' => '&#128682;',
      ];

      foreach ( $com_task_groups as $group => $tasks ) :
        $key = 'com-' . sanitize_title( $group );
      ?>
      <div class="cb-task-group" id="tg-<?php echo esc_attr( $key ); ?>">
        <button type="button" class="cb-task-group-header" aria-expanded="false">
          <span class="cb-tg-icon"><?php echo wp_kses_post( $com_group_icons[ $group ] ?? '&#9744;' ); ?></span>
          <span class="cb-tg-title"><?php echo esc_html( __( $group, 'cleaning-booking' ) ); ?></span>
          <span class="cb-tg-count" id="count-<?php echo esc_attr( $key ); ?>"><?php echo esc_html( count( $tasks ) . '/' . count( $tasks ) ); ?> <?php esc_html_e( 'tasks selected', 'cleaning-booking' ); ?></span>
          <span class="cb-tg-arrow">&#8250;</span>
        </button>
        <div class="cb-task-list" style="display:none;">
          <?php foreach ( $tasks as $task ) : ?>
          <label class="cb-task-item">
            <input type="checkbox" name="tasks[]" value="<?php echo esc_attr( $group . ': ' . $task ); ?>" checked data-group="<?php echo esc_attr( $key ); ?>">
            <span class="cb-task-check"></span>
            <?php echo esc_html( __( $task, 'cleaning-booking' ) ); ?>
          </label>
          <?php endforeach; ?>
        </div>
      </div>
      <?php endforeach; ?>

      <h3 class="cb-section-label cb-section-label--top"><?php esc_html_e( 'Additional Options', 'cleaning-booking' ); ?></h3>
      <p class="cb-subtitle cb-subtitle--sm"><?php esc_html_e( 'May require additional time', 'cleaning-booking' ); ?></p>
      <div class="cb-addon-grid">
        <?php
        $com_addons = [
          [ 'value' => 'Extra dirty areas',    'icon' => '&#128718;', 'color' => 'cb-icon--orange' ],
          [ 'value' => 'Inside cabinets',      'icon' => '&#128718;', 'color' => 'cb-icon--blue'   ],
          [ 'value' => 'Sanitization service', 'icon' => '&#128137;', 'color' => 'cb-icon--teal'   ],
          [ 'value' => 'Post-event cleanup',   'icon' => '&#127881;', 'color' => 'cb-icon--purple'  ],
        ];
        foreach ( $com_addons as $a ) : ?>
        <label class="cb-addon-card">
          <input type="checkbox" name="addons[]" value="<?php echo esc_attr( $a['value'] ); ?>">
          <span class="cb-card-icon <?php echo esc_attr( $a['color'] ); ?>"><?php echo wp_kses_post( $a['icon'] ); ?></span>
          <span><?php echo esc_html( __( $a['value'], 'cleaning-booking' ) ); ?></span>
        </label>
        <?php endforeach; ?>
      </div>

      <h3 class="cb-section-label cb-section-label--top"><?php esc_html_e( 'Special Services', 'cleaning-booking' ); ?></h3>
      <div class="cb-addon-grid">
        <?php
        $com_specials = [
          [ 'value' => 'Floor Waxing/Buffing',    'icon' => '&#129529;', 'color' => 'cb-icon--blue',   'price' => '+$' . number_format( $pricing['com_specials']['Floor Waxing/Buffing'],    0 ) ],
          [ 'value' => 'Carpet Shampooing',        'icon' => '&#128718;', 'color' => 'cb-icon--teal',   'price' => '+$' . number_format( $pricing['com_specials']['Carpet Shampooing'],        0 ) ],
          [ 'value' => 'High Dusting Package',     'icon' => '&#128218;', 'color' => 'cb-icon--orange', 'price' => '+$' . number_format( $pricing['com_specials']['High Dusting Package'],     0 ) ],
          [ 'value' => 'Exterior Window Cleaning', 'icon' => '&#128196;', 'color' => 'cb-icon--gray',   'price' => '+$' . number_format( $pricing['com_specials']['Exterior Window Cleaning'], 0 ) . '/win' ],
        ];
        foreach ( $com_specials as $sp ) : ?>
        <label class="cb-addon-card">
          <input type="checkbox" name="addons[]" value="<?php echo esc_attr( $sp['value'] ); ?>">
          <span class="cb-card-icon <?php echo esc_attr( $sp['color'] ); ?>"><?php echo wp_kses_post( $sp['icon'] ); ?></span>
          <span><?php echo esc_html( __( $sp['value'], 'cleaning-booking' ) ); ?></span>
          <span class="cb-addon-price"><?php echo esc_html( $sp['price'] ); ?></span>
        </label>
        <?php endforeach; ?>
      </div>

      <div class="cb-windows-row">
        <span class="cb-card-icon cb-icon--blue">&#128196;</span>
        <div class="cb-windows-info">
          <strong><?php esc_html_e( 'Interior Windows', 'cleaning-booking' ); ?></strong>
          <span class="cb-addon-price">+$<?php echo esc_html( number_format( $pricing['specials']['Windows'], 0 ) ); ?> <?php esc_html_e( 'each', 'cleaning-booking' ); ?></span>
        </div>
        <div class="cb-counter" data-target="windows-com">
          <button type="button" class="cb-counter-btn cb-counter-dec" aria-label="<?php esc_attr_e( 'Decrease', 'cleaning-booking' ); ?>">&#8722;</button>
          <span class="cb-counter-val" id="windows-com-val">0</span>
          <input type="hidden" id="windows-com-input" value="0">
          <button type="button" class="cb-counter-btn cb-counter-inc" aria-label="<?php esc_attr_e( 'Increase', 'cleaning-booking' ); ?>">&#43;</button>
        </div>
      </div>
    </div><!-- .cb-com-only -->

    <!-- Estimate bar hidden from user — value still calculated for admin -->
    <div id="cb-estimate-bar" style="display:none;">
      <span id="cb-estimate-value"></span>
    </div>

    <div class="cb-actions cb-actions--split">
      <button class="cb-btn cb-btn--outline cb-back" data-step="4">&lsaquo; <?php esc_html_e( 'Back', 'cleaning-booking' ); ?></button>
      <button class="cb-btn cb-btn--primary cb-next" data-step="4"><?php esc_html_e( 'Continue', 'cleaning-booking' ); ?> &rsaquo;</button>
    </div>
  </div>

  <!-- ===== STEP 5: CONTACT ===== -->
  <div class="cb-panel cb-panel--hidden" id="cb-step-5">
    <h2 class="cb-title"><?php esc_html_e( 'Contact Information', 'cleaning-booking' ); ?></h2>
    <p class="cb-subtitle"><?php esc_html_e( 'An expert will reach out to finalize your cleaning needs and confirm your estimate', 'cleaning-booking' ); ?></p>

    <!-- Estimate bar hidden from user — value still calculated for admin -->
    <div id="cb-estimate-bar-contact" style="display:none;">
      <span id="cb-estimate-value-contact"></span>
    </div>

    <div class="cb-field-group">
      <input type="text"  class="cb-input" name="client_name"  placeholder="<?php esc_attr_e( 'Your name *', 'cleaning-booking' ); ?>" required>
      <input type="email" class="cb-input" name="client_email" placeholder="<?php esc_attr_e( 'your@email.com *', 'cleaning-booking' ); ?>" required>
      <input type="tel"   class="cb-input" name="client_phone" placeholder="<?php esc_attr_e( '(514) 123-4567 *', 'cleaning-booking' ); ?>" required>
      <input type="text"  class="cb-input" name="neighborhood" placeholder="<?php esc_attr_e( 'Neighborhood (e.g., Plateau, Westmount — optional)', 'cleaning-booking' ); ?>">
    </div>

    <p class="cb-field-label"><?php esc_html_e( 'Preferred Contact Method *', 'cleaning-booking' ); ?></p>
    <div class="cb-contact-grid">
      <?php
      $methods = [
        [ 'value' => 'Phone Call',   'icon' => '&#128222;' ],
        [ 'value' => 'WhatsApp',     'icon' => '&#128172;' ],
        [ 'value' => 'SMS/iMessage', 'icon' => '&#128172;' ],
        [ 'value' => 'Email',        'icon' => '&#9993;'   ],
      ];
      foreach ( $methods as $m ) : ?>
      <label class="cb-contact-card" data-value="<?php echo esc_attr( $m['value'] ); ?>">
        <input type="radio" name="contact_method" value="<?php echo esc_attr( $m['value'] ); ?>">
        <span><?php echo wp_kses_post( $m['icon'] ); ?> <?php echo esc_html( $m['value'] ); ?></span>
      </label>
      <?php endforeach; ?>
    </div>

    <p class="cb-field-label"><?php esc_html_e( 'Additional Notes', 'cleaning-booking' ); ?> <span class="cb-optional">(<?php esc_html_e( 'optional', 'cleaning-booking' ); ?>)</span></p>
    <textarea class="cb-input cb-textarea" name="notes" rows="4" placeholder="<?php esc_attr_e( "Anything specific you'd like us to know? (e.g., allergies, access instructions, focus areas...)", 'cleaning-booking' ); ?>"></textarea>

    <p class="cb-field-label"><?php esc_html_e( 'Discount Code', 'cleaning-booking' ); ?> <span class="cb-optional">(<?php esc_html_e( 'optional', 'cleaning-booking' ); ?>)</span></p>
    <input type="text" class="cb-input" name="discount_code" placeholder="<?php esc_attr_e( 'Enter your discount code', 'cleaning-booking' ); ?>">

    <p class="cb-error" id="cb-err-5" style="display:none;"></p>

    <div class="cb-actions cb-actions--split">
      <button class="cb-btn cb-btn--outline cb-back" data-step="5">&lsaquo; <?php esc_html_e( 'Back', 'cleaning-booking' ); ?></button>
      <button class="cb-btn cb-btn--primary" id="cb-submit">
        <span id="cb-submit-text"><?php esc_html_e( 'Submit Request', 'cleaning-booking' ); ?> &rsaquo;</span>
        <span id="cb-submit-spinner" style="display:none;">&#9696;</span>
      </button>
    </div>
  </div>

  <!-- ===== STEP 6: THANK YOU ===== -->
  <div class="cb-panel cb-panel--hidden cb-thankyou" id="cb-step-6">
    <div class="cb-ty-check">&#10003;</div>
    <h2 class="cb-ty-title"><?php esc_html_e( 'Thank You!', 'cleaning-booking' ); ?></h2>
    <p class="cb-ty-sub"><?php esc_html_e( "We've received your request", 'cleaning-booking' ); ?></p>
    <p class="cb-ty-body"><?php esc_html_e( 'Thank you for reaching out! We will do our best to reach out today or tomorrow.', 'cleaning-booking' ); ?></p>
    <div class="cb-ty-next">
      <h3><?php esc_html_e( 'What Happens Next?', 'cleaning-booking' ); ?></h3>
      <div class="cb-ty-steps">
        <div class="cb-ty-step"><span class="cb-ty-num">1</span><div><strong><?php esc_html_e( 'Review', 'cleaning-booking' ); ?></strong><p><?php esc_html_e( 'Our team reviews your request and prepares a customized quote.', 'cleaning-booking' ); ?></p></div></div>
        <div class="cb-ty-step"><span class="cb-ty-num">2</span><div><strong><?php esc_html_e( 'Contact', 'cleaning-booking' ); ?></strong><p><?php esc_html_e( 'We will reach out today or tomorrow via your preferred method.', 'cleaning-booking' ); ?></p></div></div>
        <div class="cb-ty-step"><span class="cb-ty-num">3</span><div><strong><?php esc_html_e( 'Schedule', 'cleaning-booking' ); ?></strong><p><?php esc_html_e( "Once approved, we'll schedule your cleaning at your convenience.", 'cleaning-booking' ); ?></p></div></div>
      </div>
    </div>
  </div>

</div><!-- .cb-wrap -->
