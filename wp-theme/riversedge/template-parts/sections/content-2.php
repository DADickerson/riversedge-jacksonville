<?php
/**
 * Section: Content 2
 */

defined( 'ABSPATH' ) || exit;
?>
<div uk-scrollspy="cls: uk-animation-fade; repeat: false">
	<video id="lazy-video" src="<?php dd_url( 'video_url' ); ?>" width="1920" height="780" controls playsinline muted uk-video></video>
</div>
<script>
	document.addEventListener('DOMContentLoaded', () => {
		const video = document.getElementById('lazy-video');
		UIkit.util.on(video.parentElement, 'inview', () => {
			if (video.paused) {
				video.play();
			}
		});
	});
</script>
