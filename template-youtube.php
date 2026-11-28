<?php
/**
 * Template Name: YouTube Videos
 *
 * @package devnahian
 */

get_header();

// Fetch and cache YouTube RSS feed via WordPress HTTP API & Transients.
$channel_id    = 'UCOwyfgQcUnq9uAx9e8rUWqg';
$transient_key = 'devnahian_yt_feed_' . md5( $channel_id );
$videos        = get_transient( $transient_key );

if ( false === $videos ) {
	$videos   = array();
	$rss_url  = 'https://www.youtube.com/feeds/videos.xml?channel_id=' . rawurlencode( $channel_id );
	$response = wp_remote_get(
		$rss_url,
		array(
			'timeout' => 10,
		)
	);

	if ( ! is_wp_error( $response ) && 200 === wp_remote_retrieve_response_code( $response ) ) {
		$body = wp_remote_retrieve_body( $response );

		if ( ! empty( $body ) ) {
			libxml_use_internal_errors( true );
			$rss = simplexml_load_string( $body );
			libxml_clear_errors();

			if ( $rss && ! empty( $rss->entry ) ) {
				foreach ( $rss->entry as $video ) {
					$yt_children = $video->children( 'yt', true );
					$video_id    = isset( $yt_children->videoId ) ? sanitize_text_field( (string) $yt_children->videoId ) : '';
					$title       = isset( $video->title ) ? sanitize_text_field( (string) $video->title ) : '';

					if ( ! empty( $video_id ) ) {
						$videos[] = array(
							'id'        => $video_id,
							'title'     => $title,
							'thumbnail' => 'https://i.ytimg.com/vi/' . rawurlencode( $video_id ) . '/hqdefault.jpg',
							'link'      => 'https://www.youtube.com/watch?v=' . rawurlencode( $video_id ),
						);
					}
				}
			}
		}
	}

	if ( ! empty( $videos ) ) {
		set_transient( $transient_key, $videos, HOUR_IN_SECONDS );
	}
}

// Randomize and slice initial load.
if ( ! empty( $videos ) && is_array( $videos ) ) {
	shuffle( $videos );
} else {
	$videos = array();
}

$initial_videos   = array_slice( $videos, 0, 9 );
$remaining_videos = array_slice( $videos, 9 );
?>

<section class="breadcumb-area" style="background-image:url('<?php echo esc_url( get_template_directory_uri() . '/assets/img/bg-footer.jpg' ); ?>');">
	<div class="container">
		<div class="row">
			<div class="col-md-12">
				<div class="post-single-content">
					<h4><?php the_title(); ?></h4>
				</div>
			</div>
		</div>
	</div>
</section>

<main id="primary" class="site-main py-5">
	<section class="youtube-top-videos-section">
		<div class="container">
			<h2 class="section-title"><?php esc_html_e( 'Latest YouTube Videos', 'devnahian' ); ?></h2>

			<?php if ( ! empty( $initial_videos ) ) : ?>
				<div id="youtube-video-grid" class="row">
					<?php foreach ( $initial_videos as $video ) : ?>
						<div class="col-md-4 mb-4 video-card">
							<div class="youtube-video-card">
								<a href="<?php echo esc_url( $video['link'] ); ?>" target="_blank" rel="noopener noreferrer">
									<img src="<?php echo esc_url( $video['thumbnail'] ); ?>" alt="<?php echo esc_attr( $video['title'] ); ?>" class="img-fluid" loading="lazy">
									<h5><?php echo esc_html( $video['title'] ); ?></h5>
								</a>
							</div>
						</div>
					<?php endforeach; ?>
				</div>

				<?php if ( ! empty( $remaining_videos ) ) : ?>
					<div class="text-center mt-4">
						<button type="button" id="load-more-videos" class="btn btn-primary">
							<?php esc_html_e( 'Load More', 'devnahian' ); ?>
						</button>
					</div>
				<?php endif; ?>
			<?php else : ?>
				<p class="text-center"><?php esc_html_e( 'No videos available at the moment. Please check back soon.', 'devnahian' ); ?></p>
			<?php endif; ?>

			<script>
				const allVideos = <?php echo wp_json_encode( $remaining_videos, JSON_HEX_TAG | JSON_HEX_AMP ); ?>;

				document.addEventListener( 'DOMContentLoaded', function () {
					const grid = document.getElementById( 'youtube-video-grid' );
					const button = document.getElementById( 'load-more-videos' );

					if ( button && grid && Array.isArray( allVideos ) ) {
						button.addEventListener( 'click', function () {
							const nextVideos = allVideos.splice( 0, 9 );

							nextVideos.forEach( function ( video ) {
								const col = document.createElement( 'div' );
								col.className = 'col-md-4 mb-4 video-card';

								const card = document.createElement( 'div' );
								card.className = 'youtube-video-card';

								const link = document.createElement( 'a' );
								link.href = video.link;
								link.target = '_blank';
								link.rel = 'noopener noreferrer';

								const img = document.createElement( 'img' );
								img.src = video.thumbnail;
								img.alt = video.title;
								img.className = 'img-fluid';
								img.loading = 'lazy';

								const heading = document.createElement( 'h5' );
								heading.textContent = video.title;

								link.appendChild( img );
								link.appendChild( heading );
								card.appendChild( link );
								col.appendChild( card );
								grid.appendChild( col );
							} );

							if ( allVideos.length === 0 ) {
								button.style.display = 'none';
							}
						} );
					}
				} );
			</script>

			<style>
				.youtube-video-card {
					border: 1px solid #ddd;
					padding: 10px;
					border-radius: 8px;
					text-align: center;
					transition: all 0.3s ease;
					background: #fff;
					box-shadow: 0 2px 6px rgba(0, 0, 0, 0.05);
				}
				.youtube-video-card:hover {
					transform: translateY(-5px);
					box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
				}
				.youtube-video-card img {
					border-radius: 6px;
					margin-bottom: 10px;
				}
				.youtube-video-card h5 {
					font-size: 16px;
					color: #333;
					margin: 0;
				}
				#load-more-videos {
					background-color: #000d16;
					border: none;
					padding: 10px 20px;
					border-radius: 5px;
					color: #fff;
					font-weight: 600;
					cursor: pointer;
					transition: background 0.3s;
				}
				#load-more-videos:hover {
					background-color: #000d16;
				}
			</style>
		</div>
	</section>
</main><!-- #main -->

<?php
get_footer();