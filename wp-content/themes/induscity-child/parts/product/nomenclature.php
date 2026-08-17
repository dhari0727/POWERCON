<?php
$intro = rwmb_meta( 'nomenclature_intro', '', get_the_ID() );
$rows  = rwmb_meta( 'nomenclature_rows', '', get_the_ID() );
if ( empty( $rows ) && empty( $intro ) ) {
	return;
}
?>
<div class="powercon-nomenclature">
	<h3 class="powercon-nomenclature-title"><?php esc_html_e( 'Nomenclature', 'induscity-child' ); ?></h3>
	<?php if ( $intro ) : ?>
		<p class="powercon-nomenclature-intro"><?php echo esc_html( $intro ); ?></p>
	<?php endif; ?>
	<?php if ( ! empty( $rows ) ) : ?>
		<table class="powercon-nomenclature-table">
			<?php foreach ( $rows as $row ) : ?>
				<tr>
					<td><?php echo esc_html( $row[0] ?? '' ); ?></td>
					<td><?php echo esc_html( $row[1] ?? '' ); ?></td>
				</tr>
			<?php endforeach; ?>
		</table>
	<?php endif; ?>
</div>
