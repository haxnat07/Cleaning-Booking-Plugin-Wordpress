<?php if ( ! defined( 'ABSPATH' ) ) exit;
$pricing = cb_get_pricing();
?>
<div class="wrap cb-admin-wrap">
  <h1>&#128176; <?php esc_html_e( 'Pricing Settings', 'cleaning-booking' ); ?></h1>
  <p style="color:#4a7a8a;margin-bottom:20px;"><?php esc_html_e( 'Changes here update prices displayed on the booking form immediately.', 'cleaning-booking' ); ?></p>

  <form method="POST" action="">
    <?php wp_nonce_field( 'cb_save_pricing' ); ?>

    <!-- ── Residential Services ── -->
    <div class="cb-settings-section">
      <h2 class="cb-settings-heading">&#127968; <?php esc_html_e( 'Residential Services', 'cleaning-booking' ); ?></h2>
      <table class="cb-settings-table">
        <thead><tr>
          <th><?php esc_html_e( 'Service', 'cleaning-booking' ); ?></th>
          <th><?php esc_html_e( 'Base Price ($)', 'cleaning-booking' ); ?></th>
          <th><?php esc_html_e( 'Extra per Hour ($)', 'cleaning-booking' ); ?></th>
        </tr></thead>
        <tbody>
        <?php foreach ( $pricing['res'] as $key => $svc ) :
            $sk = sanitize_key( $key ); ?>
        <tr>
          <td><strong><?php echo esc_html( $svc['label'] ); ?></strong></td>
          <td><input type="number" class="cb-price-input" name="res[<?php echo esc_attr( $sk ); ?>][base]"
                     value="<?php echo esc_attr( number_format( (float) $svc['base'], 2, '.', '' ) ); ?>"
                     step="0.01" min="0" placeholder="0.00"></td>
          <td><input type="number" class="cb-price-input" name="res[<?php echo esc_attr( $sk ); ?>][extra]"
                     value="<?php echo esc_attr( number_format( (float) $svc['extra'], 2, '.', '' ) ); ?>"
                     step="0.01" min="0" placeholder="0.00"></td>
        </tr>
        <?php endforeach; ?>
        </tbody>
      </table>
    </div>

    <!-- ── Commercial Services ── -->
    <div class="cb-settings-section">
      <h2 class="cb-settings-heading">&#127970; <?php esc_html_e( 'Commercial Services', 'cleaning-booking' ); ?></h2>
      <table class="cb-settings-table">
        <thead><tr>
          <th><?php esc_html_e( 'Service', 'cleaning-booking' ); ?></th>
          <th><?php esc_html_e( 'Base Price ($)', 'cleaning-booking' ); ?></th>
          <th><?php esc_html_e( 'Extra per Hour ($)', 'cleaning-booking' ); ?></th>
        </tr></thead>
        <tbody>
        <?php foreach ( $pricing['com'] as $key => $svc ) :
            $sk = sanitize_key( $key ); ?>
        <tr>
          <td><strong><?php echo esc_html( $svc['label'] ); ?></strong></td>
          <td><input type="number" class="cb-price-input" name="com[<?php echo esc_attr( $sk ); ?>][base]"
                     value="<?php echo esc_attr( number_format( (float) $svc['base'], 2, '.', '' ) ); ?>"
                     step="0.01" min="0" placeholder="0.00"></td>
          <td><input type="number" class="cb-price-input" name="com[<?php echo esc_attr( $sk ); ?>][extra]"
                     value="<?php echo esc_attr( number_format( (float) $svc['extra'], 2, '.', '' ) ); ?>"
                     step="0.01" min="0" placeholder="0.00"></td>
        </tr>
        <?php endforeach; ?>
        </tbody>
      </table>
    </div>

    <div style="display:grid;grid-template-columns:1fr 1fr;gap:20px;">

      <!-- ── Residential Special Services ── -->
      <div class="cb-settings-section">
        <h2 class="cb-settings-heading">&#10022; <?php esc_html_e( 'Residential Special Services', 'cleaning-booking' ); ?></h2>
        <p class="cb-settings-note"><?php esc_html_e( '"Windows" is the price per window.', 'cleaning-booking' ); ?></p>
        <table class="cb-settings-table">
          <thead><tr><th><?php esc_html_e( 'Service', 'cleaning-booking' ); ?></th><th><?php esc_html_e( 'Price ($)', 'cleaning-booking' ); ?></th></tr></thead>
          <tbody>
          <?php foreach ( $pricing['specials'] as $key => $price ) :
              $sk = sanitize_key( $key ); ?>
          <tr>
            <td><?php echo esc_html( $key ); ?></td>
            <td><input type="number" class="cb-price-input cb-price-input--sm"
                       name="specials[<?php echo esc_attr( $sk ); ?>]"
                       value="<?php echo esc_attr( number_format( (float) $price, 2, '.', '' ) ); ?>"
                       step="0.01" min="0"></td>
          </tr>
          <?php endforeach; ?>
          </tbody>
        </table>
      </div>

      <!-- ── Commercial Special Services ── -->
      <div class="cb-settings-section">
        <h2 class="cb-settings-heading">&#10022; <?php esc_html_e( 'Commercial Special Services', 'cleaning-booking' ); ?></h2>
        <p class="cb-settings-note"><?php esc_html_e( '"Exterior Window Cleaning" is price per window.', 'cleaning-booking' ); ?></p>
        <table class="cb-settings-table">
          <thead><tr><th><?php esc_html_e( 'Service', 'cleaning-booking' ); ?></th><th><?php esc_html_e( 'Price ($)', 'cleaning-booking' ); ?></th></tr></thead>
          <tbody>
          <?php foreach ( $pricing['com_specials'] as $key => $price ) :
              $sk = sanitize_key( $key ); ?>
          <tr>
            <td><?php echo esc_html( $key ); ?></td>
            <td><input type="number" class="cb-price-input cb-price-input--sm"
                       name="com_specials[<?php echo esc_attr( $sk ); ?>]"
                       value="<?php echo esc_attr( number_format( (float) $price, 2, '.', '' ) ); ?>"
                       step="0.01" min="0"></td>
          </tr>
          <?php endforeach; ?>
          </tbody>
        </table>
      </div>

      <!-- ── Room Rates (Residential estimate) ── -->
      <div class="cb-settings-section">
        <h2 class="cb-settings-heading">&#127968; <?php esc_html_e( 'Room Rates — Residential Estimate', 'cleaning-booking' ); ?></h2>
        <p class="cb-settings-note"><?php esc_html_e( 'Added per unit beyond the first, on top of the base price.', 'cleaning-booking' ); ?></p>
        <table class="cb-settings-table">
          <thead><tr><th><?php esc_html_e( 'Room Type', 'cleaning-booking' ); ?></th><th><?php esc_html_e( 'Rate ($)', 'cleaning-booking' ); ?></th></tr></thead>
          <tbody>
          <?php foreach ( $pricing['room_rates'] as $key => $rate ) :
              $sk = sanitize_key( $key ); ?>
          <tr>
            <td><?php echo esc_html( ucfirst( str_replace( '_', ' ', $key ) ) ); ?></td>
            <td><input type="number" class="cb-price-input cb-price-input--sm"
                       name="room_rates[<?php echo esc_attr( $sk ); ?>]"
                       value="<?php echo esc_attr( number_format( (float) $rate, 2, '.', '' ) ); ?>"
                       step="0.01" min="0"></td>
          </tr>
          <?php endforeach; ?>
          </tbody>
        </table>
      </div>

      <!-- ── Space Rates (Commercial estimate) ── -->
      <div class="cb-settings-section">
        <h2 class="cb-settings-heading">&#127970; <?php esc_html_e( 'Space Rates — Commercial Estimate', 'cleaning-booking' ); ?></h2>
        <p class="cb-settings-note"><?php esc_html_e( 'Added per unit beyond the first, on top of the base price.', 'cleaning-booking' ); ?></p>
        <table class="cb-settings-table">
          <thead><tr><th><?php esc_html_e( 'Space Type', 'cleaning-booking' ); ?></th><th><?php esc_html_e( 'Rate ($)', 'cleaning-booking' ); ?></th></tr></thead>
          <tbody>
          <?php foreach ( $pricing['com_rates'] as $key => $rate ) :
              $sk = sanitize_key( $key ); ?>
          <tr>
            <td><?php echo esc_html( ucfirst( $key ) ); ?></td>
            <td><input type="number" class="cb-price-input cb-price-input--sm"
                       name="com_rates[<?php echo esc_attr( $sk ); ?>]"
                       value="<?php echo esc_attr( number_format( (float) $rate, 2, '.', '' ) ); ?>"
                       step="0.01" min="0"></td>
          </tr>
          <?php endforeach; ?>
          </tbody>
        </table>
      </div>

    </div><!-- grid -->

    <p style="margin-top:24px;">
      <input type="submit" name="cb_save_pricing" value="<?php esc_attr_e( 'Save All Prices', 'cleaning-booking' ); ?>"
             class="button button-primary" style="font-size:14px;height:36px;padding:0 20px;">
    </p>

  </form>
</div>
