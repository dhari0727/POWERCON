<?php
$files = rwmb_meta( 'downloads_files', '', get_the_ID() );
?>
<div class="powercon-downloads">
	<div class="container">
		<h3><?php esc_html_e( 'Documentation & Downloads', 'induscity-child' ); ?></h3>
		<?php if ( ! empty( $files ) ) : ?>
			<ul>
				<?php foreach ( $files as $file ) :
					if ( empty( $file['url'] ) ) {
						continue;
					}
					$label = ! empty( $file['name'] ) ? $file['name'] : basename( $file['url'] );
					?>
					<li><a href="<?php echo esc_url( $file['url'] ); ?>" target="_blank" rel="noopener"><?php echo esc_html( $label ); ?></a></li>
				<?php endforeach; ?>
			</ul>
		<?php else : ?>
			<p class="powercon-downloads-empty"><?php esc_html_e( 'Documentation for this product will be available here soon.', 'induscity-child' ); ?></p>
		<?php endif; ?>
	</div>
</div>
