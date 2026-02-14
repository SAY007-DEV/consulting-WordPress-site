<!-- Features Block Style1-->
<?php
$working_item['settings'] = $settings;

?>
<div class="working-block-style3 <?php echo esc_html( $working_item['show_reverse_position'] ); ?>">
  <div class="work-item">
    <div class="icon">
      <?php mascot_core_finclix_get_shortcode_template_part( 'icon-type', $working_item['icon_type'], 'working-block/tpl', $working_item, false );?>
      <?php mascot_core_finclix_get_shortcode_template_part( 'part-count', null, 'working-block/tpl', $working_item, false );?>
    </div>
    <div class="content">
      <?php mascot_core_finclix_get_shortcode_template_part( 'part-title', null, 'working-block/tpl', $working_item, false );?>
      <?php mascot_core_finclix_get_shortcode_template_part( 'part-content', null, 'working-block/tpl', $working_item, false );?>
    </div>
    <div class="line">
      <?php mascot_core_finclix_get_shortcode_template_part( 'featured-image', null, 'working-block/tpl', $working_item, false );?>
    </div>
  </div>
</div>