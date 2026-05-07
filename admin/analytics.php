<?php if ( ! defined( 'ABSPATH' ) ) exit;

$period = max( 3, min( 24, (int) ( $_GET['period'] ?? 12 ) ) );

$stats          = CB_Database::get_summary_stats();
$monthly        = CB_Database::get_monthly_counts( $period );
$revenue        = CB_Database::get_monthly_revenue( $period );
$status_counts  = CB_Database::get_status_counts();
$service_counts = CB_Database::get_service_counts();
$type_counts    = CB_Database::get_type_counts();
$hood_counts    = CB_Database::get_top_neighborhoods( 8 );

// Build full month axis (fill missing months with 0)
$now          = new DateTime();
$month_labels = [];
$lead_data    = [];
$rev_data     = [];
for ( $i = $period - 1; $i >= 0; $i-- ) {
    $dt  = clone $now;
    $dt->modify( "-{$i} months" );
    $key            = $dt->format( 'Y-m' );
    $month_labels[] = $dt->format( 'M Y' );
    $lead_data[]    = $monthly[ $key ] ?? 0;
    $rev_data[]     = $revenue[ $key ] ?? 0;
}

$status_palette = [
    'new'       => '#3b82f6',
    'contacted' => '#eab308',
    'scheduled' => '#22c55e',
    'completed' => '#0ea5e9',
    'cancelled' => '#ef4444',
];

$page_url = admin_url( 'admin.php?page=cb-analytics' );

// Pre-compute chart data arrays for JS
$s_labels  = array_map( 'ucfirst', array_keys( $status_counts ) );
$s_values  = array_values( $status_counts );
$s_colors  = array_map( fn( $s ) => $status_palette[ strtolower( $s ) ] ?? '#94a3b8', array_keys( $status_counts ) );

$tc_labels = array_keys( $type_counts );
$tc_values = array_values( $type_counts );
$tc_colors = array_map( fn( $t ) => $t === 'Commercial' ? '#eab308' : '#0ea5e9', $tc_labels );

$svc_labels = array_keys( $service_counts );
$svc_values = array_values( $service_counts );

$hood_labels = array_keys( $hood_counts );
$hood_values = array_values( $hood_counts );

$bar_palette = [
    'rgba(40,182,200,.75)', 'rgba(26,111,168,.75)', 'rgba(87,187,106,.75)',
    'rgba(234,179,8,.75)',  'rgba(14,165,233,.75)', 'rgba(168,85,247,.75)',
    'rgba(239,68,68,.75)',  'rgba(249,115,22,.75)', 'rgba(20,184,166,.75)',
    'rgba(99,102,241,.75)',
];
$svc_colors  = array_slice( $bar_palette, 0, count( $svc_labels ) );
$hood_colors = array_slice( array_reverse( $bar_palette ), 0, count( $hood_labels ) );
?>
<div class="wrap cb-admin-wrap">

  <!-- Header -->
  <div style="display:flex;align-items:center;gap:12px;margin-bottom:20px;flex-wrap:wrap;">
    <h1 style="margin:0;">&#128202; <?php esc_html_e( 'Analytics', 'cleaning-booking' ); ?></h1>
    <div style="display:flex;gap:6px;margin-left:auto;">
      <?php foreach ( [ 3 => '3 Mo', 6 => '6 Mo', 12 => '12 Mo', 24 => '24 Mo' ] as $p => $label ) : ?>
        <a href="<?php echo esc_url( $page_url . '&period=' . $p ); ?>"
           class="button<?php echo ( $period === $p ? ' button-primary' : '' ); ?>"
           style="font-size:12px;padding:4px 12px;height:auto;line-height:1.6;">
          <?php echo esc_html( $label ); ?>
        </a>
      <?php endforeach; ?>
    </div>
  </div>

  <!-- Summary cards -->
  <?php
  $stat_cards = [
      [ 'icon' => '&#128203;', 'value' => $stats['total'],      'label' => __( 'Total Leads',       'cleaning-booking' ), 'color' => '#1a6fa8' ],
      [ 'icon' => '&#128197;', 'value' => $stats['this_month'], 'label' => __( 'This Month',         'cleaning-booking' ), 'color' => '#28b6c8' ],
      [ 'icon' => '&#128336;', 'value' => $stats['this_week'],  'label' => __( 'This Week',          'cleaning-booking' ), 'color' => '#0369a1' ],
      [ 'icon' => '&#9989;',   'value' => $stats['completed'],  'label' => __( 'Completed',          'cleaning-booking' ), 'color' => '#15803d' ],
      [ 'icon' => '&#128181;', 'value' => '$' . number_format( $stats['revenue'], 0 ), 'label' => __( 'Total Revenue', 'cleaning-booking' ), 'color' => '#7c3aed' ],
      [ 'icon' => '&#127919;', 'value' => $stats['avg_job'] > 0 ? '$' . number_format( $stats['avg_job'], 0 ) : '—', 'label' => __( 'Avg Job Value', 'cleaning-booking' ), 'color' => '#0891b2' ],
      [ 'icon' => '&#128200;', 'value' => $stats['conv_rate'] . '%', 'label' => __( 'Completion Rate', 'cleaning-booking' ), 'color' => '#057a55' ],
  ];
  ?>
  <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(120px,1fr));gap:12px;margin-bottom:22px;">
    <?php foreach ( $stat_cards as $c ) : ?>
      <div style="background:#fff;border:1.5px solid #d4eef5;border-radius:10px;padding:14px 12px;text-align:center;">
        <div style="font-size:20px;margin-bottom:4px;"><?php echo $c['icon']; // phpcs:ignore ?></div>
        <strong style="display:block;font-size:22px;font-weight:800;color:<?php echo esc_attr( $c['color'] ); ?>;"><?php echo esc_html( $c['value'] ); ?></strong>
        <span style="font-size:10px;color:#4a7a8a;text-transform:uppercase;letter-spacing:.5px;"><?php echo esc_html( $c['label'] ); ?></span>
      </div>
    <?php endforeach; ?>
  </div>

  <!-- Monthly Leads (full width) -->
  <div style="background:#fff;border:1.5px solid #d4eef5;border-radius:10px;overflow:hidden;margin-bottom:16px;">
    <div style="padding:11px 18px;background:linear-gradient(135deg,#eaf7fa,#ddf0f8);border-bottom:1.5px solid #d4eef5;">
      <h3 style="margin:0;font-size:12px;font-weight:700;color:#1a6fa8;text-transform:uppercase;letter-spacing:.5px;">
        &#128200; <?php esc_html_e( 'Monthly Leads', 'cleaning-booking' ); ?>
        <span style="font-weight:400;color:#4a7a8a;text-transform:none;letter-spacing:0;font-size:12px;">
          &mdash; <?php printf( esc_html__( 'Last %d months', 'cleaning-booking' ), $period ); ?>
        </span>
      </h3>
    </div>
    <div style="padding:16px 18px;">
      <canvas id="cb-chart-leads" height="75"></canvas>
    </div>
  </div>

  <!-- Status + Type row -->
  <div style="display:grid;grid-template-columns:1fr 1fr;gap:16px;margin-bottom:16px;">

    <div style="background:#fff;border:1.5px solid #d4eef5;border-radius:10px;overflow:hidden;">
      <div style="padding:11px 18px;background:linear-gradient(135deg,#eaf7fa,#ddf0f8);border-bottom:1.5px solid #d4eef5;">
        <h3 style="margin:0;font-size:12px;font-weight:700;color:#1a6fa8;text-transform:uppercase;letter-spacing:.5px;">&#9685; <?php esc_html_e( 'Status Breakdown', 'cleaning-booking' ); ?></h3>
      </div>
      <div style="padding:16px 18px;display:flex;justify-content:center;align-items:center;min-height:260px;">
        <?php if ( array_sum( $s_values ) > 0 ) : ?>
          <canvas id="cb-chart-status" style="max-width:260px;max-height:260px;"></canvas>
        <?php else : ?>
          <p style="color:#94a3b8;margin:0;font-size:13px;"><?php esc_html_e( 'No data yet.', 'cleaning-booking' ); ?></p>
        <?php endif; ?>
      </div>
    </div>

    <div style="background:#fff;border:1.5px solid #d4eef5;border-radius:10px;overflow:hidden;">
      <div style="padding:11px 18px;background:linear-gradient(135deg,#eaf7fa,#ddf0f8);border-bottom:1.5px solid #d4eef5;">
        <h3 style="margin:0;font-size:12px;font-weight:700;color:#1a6fa8;text-transform:uppercase;letter-spacing:.5px;">&#127968; <?php esc_html_e( 'Residential vs Commercial', 'cleaning-booking' ); ?></h3>
      </div>
      <div style="padding:16px 18px;display:flex;justify-content:center;align-items:center;min-height:260px;">
        <?php if ( array_sum( $tc_values ) > 0 ) : ?>
          <canvas id="cb-chart-type" style="max-width:260px;max-height:260px;"></canvas>
        <?php else : ?>
          <p style="color:#94a3b8;margin:0;font-size:13px;"><?php esc_html_e( 'No data yet.', 'cleaning-booking' ); ?></p>
        <?php endif; ?>
      </div>
    </div>

  </div>

  <!-- Revenue (full width) -->
  <div style="background:#fff;border:1.5px solid #d4eef5;border-radius:10px;overflow:hidden;margin-bottom:16px;">
    <div style="padding:11px 18px;background:linear-gradient(135deg,#eaf7fa,#ddf0f8);border-bottom:1.5px solid #d4eef5;">
      <h3 style="margin:0;font-size:12px;font-weight:700;color:#1a6fa8;text-transform:uppercase;letter-spacing:.5px;">
        &#128181; <?php esc_html_e( 'Revenue by Month', 'cleaning-booking' ); ?>
        <span style="font-weight:400;color:#4a7a8a;text-transform:none;letter-spacing:0;font-size:12px;">
          &mdash; <?php esc_html_e( 'from jobs with price charged', 'cleaning-booking' ); ?>
        </span>
      </h3>
    </div>
    <div style="padding:16px 18px;">
      <canvas id="cb-chart-revenue" height="75"></canvas>
    </div>
  </div>

  <!-- Services + Neighborhoods row -->
  <div style="display:grid;grid-template-columns:1fr 1fr;gap:16px;margin-bottom:16px;">

    <div style="background:#fff;border:1.5px solid #d4eef5;border-radius:10px;overflow:hidden;">
      <div style="padding:11px 18px;background:linear-gradient(135deg,#eaf7fa,#ddf0f8);border-bottom:1.5px solid #d4eef5;">
        <h3 style="margin:0;font-size:12px;font-weight:700;color:#1a6fa8;text-transform:uppercase;letter-spacing:.5px;">&#129529; <?php esc_html_e( 'Service Types', 'cleaning-booking' ); ?></h3>
      </div>
      <div style="padding:16px 18px;">
        <?php if ( $svc_labels ) : ?>
          <canvas id="cb-chart-services" height="<?php echo esc_attr( max( 120, count( $svc_labels ) * 36 ) ); ?>"></canvas>
        <?php else : ?>
          <p style="color:#94a3b8;margin:0;font-size:13px;"><?php esc_html_e( 'No data yet.', 'cleaning-booking' ); ?></p>
        <?php endif; ?>
      </div>
    </div>

    <div style="background:#fff;border:1.5px solid #d4eef5;border-radius:10px;overflow:hidden;">
      <div style="padding:11px 18px;background:linear-gradient(135deg,#eaf7fa,#ddf0f8);border-bottom:1.5px solid #d4eef5;">
        <h3 style="margin:0;font-size:12px;font-weight:700;color:#1a6fa8;text-transform:uppercase;letter-spacing:.5px;">&#128205; <?php esc_html_e( 'Top Neighborhoods', 'cleaning-booking' ); ?></h3>
      </div>
      <div style="padding:16px 18px;">
        <?php if ( $hood_labels ) : ?>
          <canvas id="cb-chart-hoods" height="<?php echo esc_attr( max( 120, count( $hood_labels ) * 36 ) ); ?>"></canvas>
        <?php else : ?>
          <p style="color:#94a3b8;margin:0;font-size:13px;"><?php esc_html_e( 'No data yet.', 'cleaning-booking' ); ?></p>
        <?php endif; ?>
      </div>
    </div>

  </div>

</div><!-- .wrap -->

<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>
<script>
(function () {
  if (typeof Chart === 'undefined') return;

  Chart.defaults.font.family = '-apple-system,BlinkMacSystemFont,"Segoe UI",Roboto,sans-serif';
  Chart.defaults.font.size   = 12;
  Chart.defaults.color       = '#4a7a8a';

  var gridColor = 'rgba(212,238,245,.6)';

  // ── Monthly Leads ──────────────────────────────────────────
  new Chart(document.getElementById('cb-chart-leads'), {
    type: 'line',
    data: {
      labels: <?php echo wp_json_encode( $month_labels ); ?>,
      datasets: [{
        label: '<?php echo esc_js( __( 'Leads', 'cleaning-booking' ) ); ?>',
        data:  <?php echo wp_json_encode( $lead_data ); ?>,
        borderColor:     '#28b6c8',
        backgroundColor: 'rgba(40,182,200,.10)',
        borderWidth: 2.5,
        pointRadius: 4,
        pointHoverRadius: 6,
        pointBackgroundColor: '#28b6c8',
        fill: true,
        tension: 0.38,
      }]
    },
    options: {
      responsive: true,
      plugins: { legend: { display: false }, tooltip: { callbacks: {
        label: function(ctx) { return ' ' + ctx.parsed.y + ' lead' + (ctx.parsed.y !== 1 ? 's' : ''); }
      }}},
      scales: {
        y: { beginAtZero: true, ticks: { stepSize: 1, precision: 0 }, grid: { color: gridColor } },
        x: { grid: { display: false }, ticks: { maxTicksLimit: 12 } }
      }
    }
  });

  // ── Status Doughnut ────────────────────────────────────────
  <?php if ( array_sum( $s_values ) > 0 ) : ?>
  new Chart(document.getElementById('cb-chart-status'), {
    type: 'doughnut',
    data: {
      labels: <?php echo wp_json_encode( $s_labels ); ?>,
      datasets: [{
        data:            <?php echo wp_json_encode( $s_values ); ?>,
        backgroundColor: <?php echo wp_json_encode( $s_colors ); ?>,
        borderWidth: 3,
        borderColor: '#fff',
        hoverOffset: 6,
      }]
    },
    options: {
      responsive: true,
      cutout: '62%',
      plugins: {
        legend: { position: 'bottom', labels: { padding: 14, usePointStyle: true, pointStyle: 'circle' } }
      }
    }
  });
  <?php endif; ?>

  // ── Res vs Com Doughnut ────────────────────────────────────
  <?php if ( array_sum( $tc_values ) > 0 ) : ?>
  new Chart(document.getElementById('cb-chart-type'), {
    type: 'doughnut',
    data: {
      labels: <?php echo wp_json_encode( $tc_labels ); ?>,
      datasets: [{
        data:            <?php echo wp_json_encode( $tc_values ); ?>,
        backgroundColor: <?php echo wp_json_encode( $tc_colors ); ?>,
        borderWidth: 3,
        borderColor: '#fff',
        hoverOffset: 6,
      }]
    },
    options: {
      responsive: true,
      cutout: '62%',
      plugins: {
        legend: { position: 'bottom', labels: { padding: 14, usePointStyle: true, pointStyle: 'circle' } }
      }
    }
  });
  <?php endif; ?>

  // ── Revenue Bar ────────────────────────────────────────────
  new Chart(document.getElementById('cb-chart-revenue'), {
    type: 'bar',
    data: {
      labels: <?php echo wp_json_encode( $month_labels ); ?>,
      datasets: [{
        label: '<?php echo esc_js( __( 'Revenue', 'cleaning-booking' ) ); ?>',
        data:  <?php echo wp_json_encode( $rev_data ); ?>,
        backgroundColor: 'rgba(124,58,237,.70)',
        borderColor:     '#7c3aed',
        borderWidth: 1.5,
        borderRadius: 5,
        borderSkipped: false,
      }]
    },
    options: {
      responsive: true,
      plugins: { legend: { display: false }, tooltip: { callbacks: {
        label: function(ctx) { return ' $' + ctx.parsed.y.toLocaleString(undefined, {minimumFractionDigits:2, maximumFractionDigits:2}); }
      }}},
      scales: {
        y: { beginAtZero: true, grid: { color: gridColor }, ticks: {
          callback: function(v) { return '$' + v.toLocaleString(); }
        }},
        x: { grid: { display: false }, ticks: { maxTicksLimit: 12 } }
      }
    }
  });

  // ── Service Types ──────────────────────────────────────────
  <?php if ( $svc_labels ) : ?>
  new Chart(document.getElementById('cb-chart-services'), {
    type: 'bar',
    data: {
      labels: <?php echo wp_json_encode( $svc_labels ); ?>,
      datasets: [{
        label: '<?php echo esc_js( __( 'Bookings', 'cleaning-booking' ) ); ?>',
        data:            <?php echo wp_json_encode( $svc_values ); ?>,
        backgroundColor: <?php echo wp_json_encode( $svc_colors ); ?>,
        borderRadius: 4,
        borderSkipped: false,
      }]
    },
    options: {
      indexAxis: 'y',
      responsive: true,
      plugins: { legend: { display: false } },
      scales: {
        x: { beginAtZero: true, ticks: { stepSize: 1, precision: 0 }, grid: { color: gridColor } },
        y: { grid: { display: false } }
      }
    }
  });
  <?php endif; ?>

  // ── Top Neighborhoods ──────────────────────────────────────
  <?php if ( $hood_labels ) : ?>
  new Chart(document.getElementById('cb-chart-hoods'), {
    type: 'bar',
    data: {
      labels: <?php echo wp_json_encode( $hood_labels ); ?>,
      datasets: [{
        label: '<?php echo esc_js( __( 'Leads', 'cleaning-booking' ) ); ?>',
        data:            <?php echo wp_json_encode( $hood_values ); ?>,
        backgroundColor: <?php echo wp_json_encode( $hood_colors ); ?>,
        borderRadius: 4,
        borderSkipped: false,
      }]
    },
    options: {
      indexAxis: 'y',
      responsive: true,
      plugins: { legend: { display: false } },
      scales: {
        x: { beginAtZero: true, ticks: { stepSize: 1, precision: 0 }, grid: { color: gridColor } },
        y: { grid: { display: false } }
      }
    }
  });
  <?php endif; ?>

})();
</script>
