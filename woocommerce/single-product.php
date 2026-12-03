<?php
defined('ABSPATH') || exit;

get_header('shop');

if (!function_exists('gelikon_product_get_field')) {
	function gelikon_product_get_field($field_name, $default = '', $post_id = 0) {
		if (function_exists('get_field')) {
			$value = get_field($field_name, $post_id);
			if ($value !== null && $value !== false && $value !== '') {
				return $value;
			}
		}
		return $default;
	}
}

if (!function_exists('gelikon_product_image_url')) {
	function gelikon_product_image_url($image_field, $size = 'large') {
		if (empty($image_field)) {
			return '';
		}

		if (is_array($image_field)) {
			if (!empty($image_field['sizes'][$size])) {
				return $image_field['sizes'][$size];
			}
			if (!empty($image_field['url'])) {
				return $image_field['url'];
			}
			if (!empty($image_field['ID'])) {
				$image = wp_get_attachment_image_src((int) $image_field['ID'], $size);
				return !empty($image[0]) ? $image[0] : '';
			}
		}

		if (is_numeric($image_field)) {
			$image = wp_get_attachment_image_src((int) $image_field, $size);
			return !empty($image[0]) ? $image[0] : '';
		}

		if (is_string($image_field)) {
			return $image_field;
		}

		return '';
	}
}

while (have_posts()) :
	the_post();

	global $product;

	if (!$product || !is_a($product, 'WC_Product')) {
		$product = wc_get_product(get_the_ID());
	}

	$product_id = get_the_ID();

	// The subtitle is optional: do not replace an empty ACF value with placeholder copy.
	$subtitle = function_exists('get_field') ? trim((string) get_field('product_subtitle', $product_id)) : '';
	$top_note = gelikon_product_get_field('product_top_note', 'Боль в суставах или спорте', $product_id);

$global_benefits = function_exists('get_field') ? get_field('product_global_benefits', 'option') : [];
$product_benefits = [];

if (!empty($global_benefits) && is_array($global_benefits)) {
	foreach ($global_benefits as $benefit) {
		$icon_url = '';

		if (!empty($benefit['icon']) && is_array($benefit['icon']) && !empty($benefit['icon']['url'])) {
			$icon_url = $benefit['icon']['url'];
		}

		$product_benefits[] = [
			'icon_url' => $icon_url,
			'text'     => $benefit['text'] ?? '',
			'link'     => $benefit['link'] ?? '',
		];
	}
}

	if (empty($product_benefits)) {
		$product_benefits = [
			['text' => gelikon_product_get_field('product_feature_1_text', 'Доставка за 1 день', $product_id), 'icon_url' => ''],
			['text' => gelikon_product_get_field('product_feature_2_text', 'Гарантия 12 месяцев', $product_id), 'icon_url' => ''],
			['text' => gelikon_product_get_field('product_feature_3_text', 'Поддержка клиентов', $product_id), 'icon_url' => ''],
		];
	}

	$section_1_title = gelikon_product_get_field('product_section_1_title', 'Контроль давления без лишних устройств', $product_id);
	$section_1_text  = gelikon_product_get_field('product_section_1_text', '', $product_id);
	$section_1_image = gelikon_product_image_url(gelikon_product_get_field('product_section_1_image', '', $product_id), 'large');

	$section_2_title = gelikon_product_get_field('product_section_2_title', 'Полный контроль показателей здоровья', $product_id);
	$section_2_image = gelikon_product_image_url(gelikon_product_get_field('product_section_2_image', '', $product_id), 'large');
	$section_2_list  = gelikon_product_get_field('product_section_2_list', [], $product_id);
	$section_2_icons = gelikon_product_get_field('product_section_2_icons', [], $product_id);

	$section_3_title = gelikon_product_get_field('product_section_3_title', 'Стильный и продуманный дизайн', $product_id);
	$section_3_text  = gelikon_product_get_field('product_section_3_text', '', $product_id);
	$section_3_image = gelikon_product_image_url(gelikon_product_get_field('product_section_3_image', '', $product_id), 'large');

	$section_3_feature_1 = gelikon_product_get_field('product_section_3_feature_1', 'Доставка за 1 день', $product_id);
	$section_3_feature_2 = gelikon_product_get_field('product_section_3_feature_2', 'Гарантия качества', $product_id);
	$section_3_feature_3 = gelikon_product_get_field('product_section_3_feature_3', 'Поддержка клиентов', $product_id);

	$is_in_stock = $product && $product->is_in_stock();
	$is_purchase_available = function_exists('gelikon_product_can_be_purchased') ? gelikon_product_can_be_purchased($product) : $is_in_stock;
	$purchase_note_html = function_exists('gelikon_render_product_purchase_note') ? gelikon_render_product_purchase_note($product_id) : '';
	$mobile_button_text = $product && $product->is_type('simple') ? 'Купить' : 'В корзину';
	$online_payment_price_html = function_exists('gelikon_get_online_payment_price_html')
		? gelikon_get_online_payment_price_html($product)
		: '';


    



// Мета-поля
$meta_row       = gelikon_product_get_field('product_meta_row', [], $product_id);
$highlights_raw = gelikon_product_get_field('product_highlights_list', [], $product_id);
$consultation   = gelikon_product_get_field('product_consultation', [], $product_id);



$meta_rating    = $product ? $product->get_average_rating() : '';
$meta_reviews   = $product ? $product->get_review_count() : 0;
$meta_questions = gelikon_get_product_questions_count($product_id);

$reviews        = gelikon_get_product_reviews($product_id);
$questions      = gelikon_get_product_questions($product_id);
$question_replies = gelikon_get_product_question_replies($product_id, $questions);

$consultation   = gelikon_product_get_field('product_consultation', [], $product_id);
$consultation_text = !empty($consultation['text']) ? $consultation['text'] : '';
$consultation_url  = !empty($consultation['url']) ? $consultation['url'] : '';


$consultation_text = !empty($consultation['text']) ? $consultation['text'] : '';
$consultation_url  = !empty($consultation['url']) ? $consultation['url'] : '';

$highlights_left  = [];
$highlights_right = [];

if (!empty($highlights_raw) && is_array($highlights_raw)) {
	foreach ($highlights_raw as $item) {
		$text      = isset($item['text']) ? trim((string) $item['text']) : '';
		$column    = isset($item['column']) ? $item['column'] : 'left';
		$important = !empty($item['important']);

		if ($text === '') {
			continue;
		}

		$row = [
			'text'      => $text,
			'important' => $important,
		];

		if ($column === 'right') {
			$highlights_right[] = $row;
		} else {
			$highlights_left[] = $row;
		}
	}
}

?>

	<main id="primary" class="site-main gl-product-page">
		<div class="gl-container">

			<?php echo do_shortcode('[gelikon_breadcrumbs]'); ?>

			<section class="gl-product-hero gl-home-section">
				<div class="gl-product-hero__grid">
					
					<div class="gl-card gl-product-gallery">
						
						<?php echo gelikon_render_product_badges($product_id, 'single'); ?>
						
						<?php
						if (has_post_thumbnail()) {
							woocommerce_show_product_images();
						} else {
							echo wc_placeholder_img('full');
						}
						?>
					</div>

					<div class="gl-product-summary">
	<h1 class="product-title"><?php echo esc_html(get_the_title()); ?></h1>
						
						
						
	<?php if (!empty($subtitle)) : ?>
		<div class="gl-product-summary__subtitle">
			<?php echo esc_html($subtitle); ?>
		</div>
	<?php endif; ?>					
	

		<div class="gl-product-summary__meta-inline">
			<button type="button" class="gl-product-summary__meta-link" data-gl-popup-open="reviews" aria-controls="gelikon-product-popup">
				<span class="gl-product-summary__rating">
					<span class="gl-product-summary__rating-star" aria-hidden="true">★</span>
					<span class="gl-product-summary__rating-value"><?php echo esc_html($meta_rating !== '' ? number_format((float) $meta_rating, 1, '.', '') : '0.0'); ?></span>
				</span>
			</button>

			<button type="button" class="gl-product-summary__meta-link" data-gl-popup-open="reviews" aria-controls="gelikon-product-popup">
				<span class="gl-product-summary__meta-text gl-product-summary__meta-text--reviews">(<?php echo esc_html(sprintf(_n('%d отзыв', '%d отзывов', (int) $meta_reviews, 'gelikon'), (int) $meta_reviews)); ?>)</span>
			</button>
		</div>

						
<style>
	.product-title {
       font-size: 24px;
	   line-height: 1.25;
       font-weight: 600;
	   margin: 0;
    }

	.gl-product-summary {
		display: flex;
		flex-direction: column;
	}

	.gl-product-summary__meta-inline {
	display: flex;
	flex-wrap: wrap;
	align-items: center;
	gap: 8px;
	margin: 12px 0 20px;
	font-size: 15px;
	line-height: 1.2;
	font-weight: 500;
}

.gl-product-summary__meta-link {
	display: inline-flex;
	align-items: center;
	gap: 6px;
	padding: 0;
	border: 0;
	background: transparent;
	cursor: pointer;
	color: inherit;
	font: inherit;
	text-decoration: none;
}

.gl-product-summary__rating {
	display: inline-flex;
	align-items: center;
	gap: 4px;
	color: var(--gl-color-text);
	font-weight: 700;
}

.gl-product-summary__rating-star {
	font-size: 13px;
	line-height: 1;
	color: var(--gl-color-text);
	transform: translateY(-1px);
}

.gl-product-summary__rating-value {
	font-size: 15px;
	line-height: 1;
}

.gl-product-summary__meta-text {
	color: var(--gl-color-helper);
	font-size: 13px;
	line-height: 1.2;
}

.gl-product-summary__meta-text--reviews {
	text-decoration: underline;
	text-underline-offset: 2px;
}

.gl-product-summary__meta-sep {
	font-size: 13px;
	line-height: 1;
}

@media (max-width: 767px) {
	.gl-product-summary__meta-inline {
		margin: 8px 0 14px;
		font-size: 13px;
		gap: 6px;
	}

	.gl-product-summary__rating-value,
	.gl-product-summary__meta-text {
		font-size: 13px;
	}
}
</style>
						
						
						
	
<div class="gl-product-summary__excerpt-wrap">
	<div class="gl-product-summary__excerpt" id="gl-product-summary-excerpt">
		<?php
		global $product;

		if ($product) {
			$post_object = get_post($product->get_id());

			if ($post_object && !empty($post_object->post_content)) {
				echo gelikon_clean_product_description_html($post_object->post_content);
			}
		}
		?>
	</div>

	<button class="gl-product-summary__more" type="button" data-scroll-to="#gl-product-details">
		Подробнее о модели →
	</button>
</div>

<style>
.gl-product-summary__excerpt-wrap {
	display: flex;
	flex-direction: column;
	gap: 12px;
}

.gl-product-summary__excerpt {
	position: relative;
	max-height: 130px;
	overflow: hidden;
	color: #5C6168;
	font-size: 16px;
	line-height: 1.7;
}

.gl-product-summary__excerpt::after {
	content: "";
	position: absolute;
	left: 0;
	right: 0;
	bottom: 0;
	height: 60px;
	pointer-events: none;
	background: linear-gradient(
		to bottom,
		rgba(255, 255, 255, 0) 0%,
		rgba(255, 255, 255, 0.6) 40%,
		rgba(255, 255, 255, 1) 100%
	);
}

.gl-product-summary__excerpt.is-full::after {
	display: none;
}

.gl-product-summary__excerpt p {
	margin: 0 0 16px;
}

.gl-product-summary__excerpt p:last-child {
	margin-bottom: 0;
}

.gl-product-summary__excerpt ul,
.gl-product-summary__excerpt ol {
	margin: 0 0 16px 20px;
	padding: 0;
}

.gl-product-summary__excerpt li {
	margin-bottom: 6px;
}

.gl-product-summary__excerpt strong,
.gl-product-summary__excerpt b {
	font-weight: 400;
}

.gl-product-summary__excerpt img {
	display: block;
	max-width: 100%;
	height: auto;
	margin: 12px 0;
	border-radius: 16px;
}

.gl-product-summary__excerpt table,
.gl-product-summary__description table {
	width: 100%;
	border-collapse: collapse;
	margin: 16px 0;
}

.gl-product-summary__excerpt th,
.gl-product-summary__excerpt td,
.gl-product-summary__description th,
.gl-product-summary__description td {
	padding: 10px 12px;
	border: 1px solid rgba(23, 29, 42, 0.14);
	vertical-align: top;
}

.gl-product-summary__excerpt th,
.gl-product-summary__description th {
	font-weight: 700;
	background: rgba(23, 29, 42, 0.04);
}

.gl-product-summary__more {
	align-self: flex-start;
	padding: 0;
	border: 0;
	background: transparent;
	cursor: pointer;
	font-size: 15px;
	font-weight: 500;
	line-height: 1.4;
	color: var(--gl-color-helper);
	transition: color 0.2s ease, opacity 0.2s ease;
}

.gl-product-summary__more:hover {
	color: var(--gl-color-accent);
}

.gl-product-summary__cta-block {
	margin-top: auto;
	display: flex;
	flex-direction: column;
	gap: 16px;
}


	@media (max-width: 767px) {
		.gl-product-buybox--simple {
			display: none;
		}

		.gl-product-summary__subtitle {
			font-size: 16px;
			margin-top: 10px;
		}

		.gl-product-summary__excerpt {
			max-height: 100px;
			font-size: 15px;
		line-height: 1.6;
	}

	.gl-product-summary__excerpt::after {
		height: 46px;
	}

	.gl-product-summary__more {
		font-size: 13px;
	}
	.woocommerce-Price-currencySymbol{
		font-size: 18px;
	}
}
</style>

<script>
document.addEventListener('DOMContentLoaded', function () {
	const wrap = document.querySelector('.gl-product-summary__excerpt-wrap');
	if (!wrap) return;

	const excerpt = wrap.querySelector('.gl-product-summary__excerpt');
	const button = wrap.querySelector('.gl-product-summary__more');

	if (excerpt && button) {
		const isOverflowing = excerpt.scrollHeight > excerpt.clientHeight + 5;
		if (!isOverflowing) {
			excerpt.classList.add('is-full');
		}
	}

	const buttons = document.querySelectorAll('[data-scroll-to]');

	buttons.forEach(function (btn) {
		btn.addEventListener('click', function () {
			const targetSelector = btn.getAttribute('data-scroll-to');
			if (!targetSelector) return;

			const target = document.querySelector(targetSelector);
			if (!target) return;

			const offset = 150;
			const top = target.getBoundingClientRect().top + window.pageYOffset - offset;

			window.scrollTo({
				top: top,
				behavior: 'smooth'
			});
		});
	});
});
</script>
						
						

							<div class="gl-product-summary__cta-block">
								<div class="gl-card gl-product-buybox<?php echo $product->is_type('variable') ? ' gl-product-buybox--variable' : ' gl-product-buybox--simple'; ?>">
							
<!-- 							Статус наличия -->
							<?php echo gelikon_get_stock_status_html(); ?>

							<div class="gl-product-buybox__row">
								<div class="gl-product-buybox__price<?php echo $product->is_type('variable') ? ' is-awaiting-variation' : ''; ?>">
									<?php if ($product->is_type('variable')) : ?>
										<span class="gl-product-buybox__variable-price" aria-live="polite"></span>
									<?php else : ?>
										<?php echo wp_kses_post(gelikon_get_product_price_html($product)); ?>
									<?php endif; ?>
									<?php if ($online_payment_price_html) : ?>
										<div class="gl-online-payment-price" aria-label="<?php esc_attr_e('Цена при оплате на сайте со скидкой 5%', 'gelikon'); ?>">
											<?php echo wp_kses_post($online_payment_price_html); ?>
										</div>
									<?php endif; ?>
								</div>

								<div class="gl-product-buybox__button-wrap">
									<div class="gl-product-buybox__button">
										<?php
										add_filter('woocommerce_get_stock_html', '__return_empty_string', 20);
										woocommerce_template_single_add_to_cart();
										remove_filter('woocommerce_get_stock_html', '__return_empty_string', 20);
										?>
									</div>

									<?php echo wp_kses_post($purchase_note_html); ?>
								</div>
							</div>
								</div>

<div class="gl-product-benefits">
	<?php foreach ($product_benefits as $benefit_item) :
		$benefit_link = !empty($benefit_item['link']) ? $benefit_item['link'] : '#';
	?>
		<a 
			class="gl-card gl-product-benefit"
			href="<?php echo esc_url($benefit_link); ?>"
		>
			<div class="gl-trust-item__icon">
				<?php if (!empty($benefit_item['icon_url'])) : ?>
					<img 
						src="<?php echo esc_url($benefit_item['icon_url']); ?>" 
						alt="" 
						loading="lazy" 
						decoding="async"
					>
				<?php endif; ?>
			</div>

			<div class="gl-product-benefit__text">
				<?php echo esc_html($benefit_item['text']); ?>
			</div>
		</a>
	<?php endforeach; ?>
</div>
								
								
						</div>
					</div>
				</div>
			</section>
			
<style>
	.gl-product-stock-status {
		cursor: initial;
		color: #0f9f57;
		font-weight: 400;
		text-decoration: none;
	}

	.gl-product-stock-status .gl-write-btn__text {
		display: inline-flex;
		align-items: center;
		gap: 5px;
	}

	.gl-product-stock-status__dot {
		display: inline-block;
		width: 6px;
		height: 6px;
		border-radius: 50%;
		background: currentColor;
		flex: 0 0 6px;
	}

	.gl-product-stock-status.is-preorder {
		color: var(--gl-color-accent);
	}

	.gl-product-stock-status.is-outofstock,
	.gl-product-stock-status.is-discontinued {
		color: #ef4444;
	}

	.gl-product-buybox__button-wrap {
		display: flex;
		align-items: center;
		gap: 14px;
		min-width: 0;
	}

	.gl-product-purchase-note {
		max-width: 260px;
		color: var(--gl-color-helper);
		font-size: 13px;
		font-weight: 400;
		line-height: 1.35;
	}

	.gl-product-purchase-note p {
		margin: 0;
	}

	@media (max-width: 767px) {
		.gl-product-buybox__button-wrap {
			align-items: flex-start;
			flex-direction: column;
			gap: 8px;
		}

		.gl-product-purchase-note {
			max-width: none;
		}
	}

	.gl-trust-item__icon{
	display: flex;
    align-items: center;
    justify-content: center;
	margin-bottom: 0px;
	
	background: linear-gradient(
	180deg,
	rgba(44,188,99,.12),
	rgba(44,188,99,.03));
}
</style>
			
			
			<style>
.gl-product-summary__description strong,
.gl-product-summary__description b {
	font-weight: 400;
}

.gl-product-summary__description img {
	display: block;
	max-width: 100%;
	height: auto;
	margin: 18px 0;
	border-radius: 20px;
}
</style>

<div id="gl-product-details" class="gl-product-summary__description">
	<?php
	global $post;

	if (!empty($post->post_content)) {
		echo gelikon_clean_product_description_html($post->post_content);
	}
	?>
</div>

<?php echo do_shortcode('[gl_product_landing_builder]'); ?>
			
			
			
			
			
			
			
			
			
			
				
			
			<?php
global $product;

$product_id = $product ? $product->get_id() : get_the_ID();
$related_catalog_url = function_exists('gelikon_get_product_catalog_url')
	? gelikon_get_product_catalog_url($product_id)
	: wc_get_page_permalink('shop');

$products_to_show = [];
$section_title = __('Похожие товары', 'gelikon');

if ($product instanceof WC_Product) {
	$upsell_ids = $product->get_upsell_ids();

	if (!empty($upsell_ids)) {
		$products_to_show = array_slice(array_filter(array_map('absint', $upsell_ids)), 0, 4);
		$section_title = __('Рекомендуемые товары', 'gelikon');
	}
}

if (empty($products_to_show)) {
	$products_to_show = wc_get_related_products($product_id, 4);
	$section_title = __('Похожие товары', 'gelikon');
}

if (!empty($products_to_show)) :
	?>
	<section class="gl-home-section">
		<div class="gl-section-head gl-section-head--between">
			<h2><?php echo esc_html($section_title); ?></h2>

			<a class="gl-section-link" href="<?php echo esc_url($related_catalog_url); ?>">
				<?php esc_html_e('В каталог', 'gelikon'); ?>
			</a>
		</div>

		<ul class="products columns-4">
			<?php
			foreach ($products_to_show as $product_to_show_id) {
				$post_object = get_post($product_to_show_id);

				if (!$post_object || 'product' !== $post_object->post_type) {
					continue;
				}

				$GLOBALS['post'] = $post_object;
				setup_postdata($post_object);

				wc_get_template_part('content', 'product');
			}

			wp_reset_postdata();
			?>
		</ul>
	</section>
<?php endif; ?>

		</div>

		
		
<!-- Мобильный sticky bar -->
<?php if ($product && $is_purchase_available) : ?>
	<div class="gl-product-mobile-bar">
		<div class="gl-product-mobile-bar__inner">
			<div class="gl-product-mobile-bar__price">
				<div class="gl-product-mobile-bar__price-current"><?php echo wp_kses_post(gelikon_get_product_price_html($product)); ?></div>
				<?php if ($online_payment_price_html) : ?>
					<div class="gl-online-payment-price"><?php echo wp_kses_post($online_payment_price_html); ?></div>
				<?php endif; ?>
			</div>

			<div class="gl-product-mobile-bar__button">
				<div class="gl-product-mobile-bar__action">
					<?php if ($product->is_type('variable')) : ?>
						<button type="button" class="button alt single_add_to_cart_button gl-variable-sticky-add-to-cart" aria-disabled="false" aria-describedby="glVariationSelectionNotice">
							<?php echo esc_html($mobile_button_text); ?>
						</button>
					<?php else : ?>
					<form class="cart" method="post" enctype="multipart/form-data">
						<input type="hidden" name="add-to-cart" value="<?php echo esc_attr($product_id); ?>">
						<button type="submit" class="button alt single_add_to_cart_button">
							<?php echo esc_html($mobile_button_text); ?>
						</button>
					</form>
					<?php endif; ?>

					<?php echo wp_kses_post($purchase_note_html); ?>
				</div>
			</div>
		</div>
	</div>
<?php endif; ?>


<!-- ПК sticky bar -->
<?php if ($product && $is_purchase_available) : ?>
	<div class="gl-product-desktop-bar" id="glProductDesktopBar" aria-hidden="true">
		<div class="gl-product-desktop-bar__inner gl-container">
			<div class="gl-product-desktop-bar__left">

			</div>

			<div class="gl-product-desktop-bar__right">
				<div class="gl-product-desktop-bar__price">
					<div class="gl-product-desktop-bar__price-current"><?php echo wp_kses_post(gelikon_get_product_price_html($product)); ?></div>
					<?php if ($online_payment_price_html) : ?>
						<div class="gl-online-payment-price"><?php echo wp_kses_post($online_payment_price_html); ?></div>
					<?php endif; ?>
				</div>
				
				<div class="gl-product-desktop-bar__action">
					<?php if ($product->is_type('variable')) : ?>
						<button type="button" class="button alt single_add_to_cart_button gl-variable-sticky-add-to-cart" aria-disabled="false" aria-describedby="glVariationSelectionNotice">
							<?php echo esc_html($mobile_button_text); ?>
						</button>
					<?php else : ?>
					<form class="cart" method="post" enctype="multipart/form-data">
						<input type="hidden" name="add-to-cart" value="<?php echo esc_attr($product_id); ?>">
						<button type="submit" class="button alt single_add_to_cart_button">
							<?php echo esc_html($mobile_button_text); ?>
						</button>
					</form>
					<?php endif; ?>

					<?php echo wp_kses_post($purchase_note_html); ?>
				</div>
			</div>
		</div>
	</div>
<?php endif; ?>

<style>
/* =========================
   MOBILE STICKY BUY BAR
========================= */
.gl-product-mobile-bar {
	position: fixed;
	left: 0;
	right: 0;
	bottom: 0;
	z-index: 999;
	margin: 0;
	padding: 0;
}

.gl-product-mobile-bar__inner {
	display: flex;
	align-items: center;
	justify-content: space-between;
	gap: 12px;
	padding: 10px 12px;
	margin: 0;
	background: #fff;
	border: 1px solid rgba(16, 24, 40, 0.06);
	border-radius: 16px 16px 0 0;
    box-shadow: 0 -2px 6px rgba(16, 24, 40, 0.18), 0 -1px 0 rgba(16, 24, 40, 0.1);
}

.gl-product-mobile-bar__price {
	flex: 1 1 auto;
	min-width: 0;
	text-align: left;
}

.gl-product-mobile-bar__price .price {
	margin: 0;
	line-height: 1;
}

.gl-product-mobile-bar__price .amount,
.gl-product-mobile-bar__price bdi {
	font-size: 20px;
	font-weight: 700;
	line-height: 1;
	letter-spacing: -0.03em;
	color: var(--gl-color-heading);
}

.gl-product-mobile-bar__button {
	flex: 0 0 auto;
}

.gl-product-mobile-bar__button form.cart {
	margin: 0;
}

.gl-product-mobile-bar__button .quantity {
	display: none !important;
}

.gl-product-mobile-bar__button .single_add_to_cart_button,
.gl-product-mobile-bar__button button.single_add_to_cart_button.button.alt {
	min-width: 132px;
	min-height: 48px;
	padding: 10px 20px;
	border: 0;
	border-radius: 999px;
	background: var(--gl-color-buy-button) !important;
	border-color: var(--gl-color-buy-button) !important;
	color: #fff !important;
	font-size: 16px;
	font-weight: 700;
	line-height: 1;
	box-shadow: none;
}
	
	
	
/* =========================
   DESKTOP STICKY BUY BAR
========================= */
.gl-product-desktop-bar {
	position: fixed;
	left: 0;
	right: 0;
	bottom: 0;
	z-index: 998;
	padding: 8px 0;
	background: rgba(255, 255, 255, 0.92);
	backdrop-filter: blur(12px);
	-webkit-backdrop-filter: blur(12px);
	border-top: 1px solid rgba(0, 0, 0, 0.08);
	box-shadow: 0 -10px 30px rgba(0, 0, 0, 0.06);
	opacity: 0;
	visibility: hidden;
	transform: translateY(100%);
	pointer-events: none;
	transition: opacity .25s ease, visibility .25s ease, transform .25s ease;
	border-radius: 14px 14px 0 0;
	box-shadow: 0 -2px 6px rgba(16, 24, 40, 0.18), 0 -1px 0 rgba(16, 24, 40, 0.1);
}

.gl-product-desktop-bar.is-visible {
	opacity: 1;
	visibility: visible;
	transform: translateY(0);
	pointer-events: auto;
}

.gl-product-desktop-bar__inner {
	display: flex;
	align-items: center;
	justify-content: space-between;
	gap: 20px;
}

.gl-product-desktop-bar__left {
	display: flex;
	align-items: center;
	gap: 18px;
	min-width: 0;
	flex: 1 1 auto;
}

.gl-product-desktop-bar__consultation {
	display: inline-flex;
	align-items: center;
	justify-content: center;
	min-height: 54px;
	padding: 12px 26px;
	border: 2px solid var(--gl-color-accent);
	border-radius: 999px;
	background: transparent;
	color: var(--gl-color-accent);
	font-size: 16px;
	font-weight: 600;
	line-height: 1;
	text-decoration: none;
	white-space: nowrap;
	transition: background-color .2s ease, color .2s ease, transform .2s ease;
}

.gl-product-desktop-bar__consultation:hover {
	background: rgba(18, 212, 87, 0.06);
	transform: translateY(-1px);
	color: var(--gl-color-accent);
}

.gl-product-desktop-bar__price {
	flex: 0 0 auto;
}

.gl-online-payment-price {
	display: flex;
	align-items: center;
	flex-wrap: wrap;
	gap: 5px 7px;
	margin-top: 8px;
	font-size: 13px;
	font-weight: 500;
	line-height: 1.2;
	color: #66706a;
}

.gl-online-payment-price__amount,
.gl-online-payment-price__amount .amount,
.gl-online-payment-price__amount bdi {
	font-size: 22px !important;
	font-weight: 800 !important;
	line-height: 1 !important;
	letter-spacing: -0.03em !important;
	color: var(--gl-color-accent) !important;
}

.gl-online-payment-price__badge {
	display: inline-flex;
	align-items: center;
	justify-content: center;
	min-height: 22px;
	padding: 3px 9px;
	border-radius: 999px;
	background: var(--gl-color-accent);
	color: #fff;
	font-size: 12px;
	font-weight: 700;
	line-height: 1;
	white-space: nowrap;
}

.gl-product-mobile-bar__price .gl-online-payment-price {
	gap: 3px 5px;
	margin-top: 5px;
	font-size: 11px;
}

.gl-product-mobile-bar__price .gl-online-payment-price__amount,
.gl-product-mobile-bar__price .gl-online-payment-price__amount .amount,
.gl-product-mobile-bar__price .gl-online-payment-price__amount bdi {
	font-size: 17px !important;
}

.gl-product-mobile-bar__price .gl-online-payment-price__badge {
	min-height: 19px;
	padding: 2px 7px;
	font-size: 10px;
}

.gl-product-desktop-bar__price .price {
	margin: 0;
	line-height: 1;
}

.gl-product-desktop-bar__price .amount,
.gl-product-desktop-bar__price bdi {
	font-size: 28px;
	font-weight: 700;
	line-height: 1;
	letter-spacing: -0.03em;
	color: var(--gl-color-heading);
}

.gl-product-desktop-bar__right {
	flex: 0 0 auto;
	display: flex;
	align-items: end;
    gap: 25px;
}

.gl-product-mobile-bar__action,
.gl-product-desktop-bar__action {
	display: flex;
	align-items: center;
	gap: 14px;
}

.gl-product-mobile-bar__action .gl-product-purchase-note {
	display: none;
}

.gl-product-desktop-bar__action .gl-product-purchase-note {
	max-width: 240px;
}

.gl-product-desktop-bar__right form.cart {
	margin: 0;
}

.gl-product-desktop-bar__right .quantity {
	display: none !important;
}

.gl-product-desktop-bar__right .single_add_to_cart_button,
.gl-product-desktop-bar__right button.single_add_to_cart_button.button.alt {
	min-width: 180px;
	min-height: 54px;
	padding: 12px 26px;
	border: 0;
	border-radius: 999px;
	background: var(--gl-color-buy-button) !important;
	border-color: var(--gl-color-buy-button) !important;
	color: #fff !important;
	font-size: 16px;
	font-weight: 700;
	line-height: 1;
	box-shadow: none;
	transition: transform .2s ease, filter .2s ease;
}

.gl-product-desktop-bar__right .single_add_to_cart_button:hover,
.gl-product-desktop-bar__right button.single_add_to_cart_button.button.alt:hover {
	transform: translateY(-1px);
	filter: brightness(.96);
}

/* =========================
   RESPONSIVE
========================= */
@media (min-width: 768px) {
	.gl-product-mobile-bar {
		display: none !important;
	}
}

@media (max-width: 767px) {
	.gl-product-desktop-bar {
		display: none !important;
	}

	.gl-product-mobile-bar__inner {
		padding: 10px 10px;
		border-radius: 14px 14px 0 0;
		gap: 10px;
	}

	.gl-product-mobile-bar__button .single_add_to_cart_button,
	.gl-product-mobile-bar__button button.single_add_to_cart_button.button.alt {
		min-width: 120px;
		min-height: 44px;
		padding: 10px 16px;
		font-size: 15px;
	}
}
</style>

<script>
document.addEventListener('DOMContentLoaded', function () {
	if (!window.jQuery) return;

	const $variationForm = window.jQuery('.gl-product-buybox--variable form.variations_form').first();
	const $stickyButtons = window.jQuery('.gl-variable-sticky-add-to-cart');
	const $stickyPrices = window.jQuery('.gl-product-mobile-bar__price-current, .gl-product-desktop-bar__price-current');
	const $onlinePaymentPrices = window.jQuery('.gl-online-payment-price');
	const defaultStickyPrice = $stickyPrices.first().html();
	const defaultOnlinePaymentPrice = $onlinePaymentPrices.first().html();

	if (!$variationForm.length) return;

	const $variationRows = $variationForm.find('table.variations tr');
	const $variablePrice = window.jQuery('.gl-product-buybox__variable-price');
	const $variablePriceBox = $variablePrice.closest('.gl-product-buybox__price').addClass('is-awaiting-variation');
	const $notice = window.jQuery(
		'<p id="glVariationSelectionNotice" class="gl-variation-selection-notice" role="alert" aria-live="assertive"><?php echo esc_js(__('Выберите опцию', 'gelikon')); ?></p>'
	).insertAfter($variationForm.find('table.variations'));

	function clearVariationError() {
		$variationForm.removeClass('has-variation-error');
		$variationRows.removeClass('has-variation-error');
		$notice.removeClass('is-visible');
	}

	function showVariationError() {
		const $emptySelects = $variationForm.find('table.variations select').filter(function () {
			return !this.value;
		});
		const $invalidRows = $emptySelects.length ? $emptySelects.closest('tr') : $variationRows;

		clearVariationError();
		$variationForm.addClass('has-variation-error');
		$invalidRows.addClass('has-variation-error');
		$notice.addClass('is-visible');

		const target = $invalidRows.first().get(0) || $variationForm.find('table.variations').get(0);
		if (target) {
			const stickyOffset = window.innerWidth > 767 ? 120 : 24;
			window.scrollTo({
				top: target.getBoundingClientRect().top + window.pageYOffset - stickyOffset,
				behavior: 'smooth'
			});
		}

		window.setTimeout(function () {
			const firstEmptySelect = $emptySelects.get(0);
			if (firstEmptySelect) firstEmptySelect.focus({ preventScroll: true });
		}, 450);
	}

	$variationForm.on('change', 'select', clearVariationError);

	$variationForm.on('click.glVariationValidation', '.single_add_to_cart_button', function (event) {
		const hasEmptyOptions = $variationForm.find('table.variations select').filter(function () {
			return !this.value;
		}).length > 0;

		if (hasEmptyOptions || window.jQuery(this).hasClass('disabled')) {
			event.preventDefault();
			event.stopImmediatePropagation();
			showVariationError();
		}
	});

	$variationForm
		.on('found_variation', function (_event, variation) {
			const discountBadge = document.querySelector('.gl-product-gallery .gl-product-discount-badge');
			const discountPercent = variation ? Number(variation.gelikon_discount_percent || 0) : 0;
			if (discountBadge) {
				discountBadge.textContent = '−' + Math.round(discountPercent) + '%';
				discountBadge.style.display = discountPercent > 0 ? '' : 'none';
			}
			const price = this.closest('.gl-product-buybox').querySelector('.gl-product-buybox__variable-price');
			if (price && variation && variation.price_html) {
				price.innerHTML = variation.price_html;
				$variablePriceBox.removeClass('is-awaiting-variation');
			}
			if (variation && variation.price_html) $stickyPrices.html(variation.price_html);
			if (variation && variation.gelikon_online_payment_price_html) {
				$onlinePaymentPrices.html(variation.gelikon_online_payment_price_html);
			}

			const canPurchase = variation && variation.is_purchasable && variation.is_in_stock;
			$stickyButtons.attr('aria-disabled', canPurchase ? 'false' : 'true');
			if (canPurchase) clearVariationError();
		})
		.on('reset_data hide_variation', function () {
			const discountBadge = document.querySelector('.gl-product-gallery .gl-product-discount-badge');
			if (discountBadge) {
				discountBadge.textContent = discountBadge.dataset.defaultText || discountBadge.textContent;
				discountBadge.style.display = '';
			}
			const price = this.closest('.gl-product-buybox').querySelector('.gl-product-buybox__variable-price');
			if (price) price.textContent = '';
			$variablePriceBox.addClass('is-awaiting-variation');
			$stickyPrices.html(defaultStickyPrice);
			$onlinePaymentPrices.html(defaultOnlinePaymentPrice);
			$stickyButtons.attr('aria-disabled', 'false');
		});

	$stickyButtons.on('click', function () {
		const $mainButton = $variationForm.find('.single_add_to_cart_button').first();

		if ($mainButton.length && !$mainButton.hasClass('disabled')) {
			clearVariationError();
			$variationForm.trigger('submit');
		} else {
			showVariationError();
		}
	});
});
</script>
		
<script>
document.addEventListener('DOMContentLoaded', function () {
	const desktopBar = document.getElementById('glProductDesktopBar');
	const buyBox = document.querySelector('.gl-product-buybox');

	if (!desktopBar || !buyBox) return;

	function updateDesktopBar() {
		if (window.innerWidth <= 767) {
			desktopBar.classList.remove('is-visible');
			desktopBar.setAttribute('aria-hidden', 'true');
			return;
		}

		const rect = buyBox.getBoundingClientRect();
		const buyBoxOutOfView = rect.bottom < 0 || rect.top < -120;

		if (buyBoxOutOfView) {
			desktopBar.classList.add('is-visible');
			desktopBar.setAttribute('aria-hidden', 'false');
		} else {
			desktopBar.classList.remove('is-visible');
			desktopBar.setAttribute('aria-hidden', 'true');
		}
	}

	updateDesktopBar();

	window.addEventListener('scroll', updateDesktopBar, { passive: true });
	window.addEventListener('resize', updateDesktopBar);
});
</script>
		
		
		
	</main>

<style>
	/* SINGLE PRODUCT */
.gl-product-page {
	padding: 28px 0 96px;
	background: #ffff;
}

.gl-product-page .woocommerce-breadcrumb {
	margin: 0 0 24px;
	font-size: 13px;
	color: var(--gl-color-text);
}

.gl-product-page .woocommerce-breadcrumb a {
	color: inherit;
	text-decoration: none;
}

.gl-product-hero {
	margin-bottom: 28px;
}

.gl-product-hero__grid {
	display: grid;
	grid-template-columns: minmax(360px, 0.92fr) minmax(0, 1.08fr);
	gap: 32px;
	align-items: start;
}

.gl-product-gallery {
	padding: 28px;
	background: #fff;
	border-radius: 30px;
	overflow: hidden;
}

.gl-product-gallery .woocommerce-product-gallery {
	margin: 0 !important;
}

.gl-product-gallery .woocommerce-product-gallery__wrapper {
	height: 100%;
}

.gl-product-gallery .woocommerce-product-gallery__image {
	margin: 0 !important;
}

.gl-product-gallery .woocommerce-product-gallery__image a,
.gl-product-gallery .woocommerce-product-gallery__image img {
	display: block;
	width: 100%;
	height: 550px;
	object-fit: contain;
}

.gl-product-summary {
	padding-top: 6px;
}
	
	
@media (max-width: 767px) {
	.gl-product-gallery .woocommerce-product-gallery__image a,
	.gl-product-gallery .woocommerce-product-gallery__image img {
		height: 320px;
	}
}


.gl-product-summary__subtitle {
	font-size: 18px;
	margin: 24px 0 16px;
	line-height: 150%;
	font-weight: 500;
	color: #414141;
}

.gl-product-summary__description {
	margin: 0 0 24px;
	font-size: 16px;
	line-height: 1.65;
	color: var(--gl-color-text);
}

.gl-product-summary__description p {
	margin: 0 0 12px;
}

.gl-product-buybox {
	container-type: inline-size;
	padding: 18px 18px 18px 20px;
	margin-bottom: 18px;
	background: #ffffff;
	border: 1px solid #e6e9e7;
	border-radius: 22px;
}

.gl-product-buybox__row {
	display: flex;
	align-items: end;
	gap: 18px;
	justify-content: space-between;
}

.gl-product-buybox__price {
	flex: 1 1 auto;
	min-width: 0;
}

.gl-product-buybox__price .price {
	display: block;
	margin: 0;
	color: var(--gl-color-heading);
	font-weight: 700;
	line-height: 1;
}

.gl-product-buybox__price .amount,
.gl-product-buybox__price bdi {
	font-size: 34px;
	line-height: 1;
	font-weight: 700;
	letter-spacing: -0.04em;
	color: var(--gl-color-heading);
}

/* Keep the crossed-out regular price visually separate from the sale price.
 * WooCommerce applies the amount typography to both values, so without these
 * overrides two long prices run into each other in the buy box and sticky bars. */
.gl-product-buybox__price del,
.gl-product-buybox__variable-price del,
.gl-product-mobile-bar__price del,
.gl-product-desktop-bar__price del {
	display: inline-flex;
	align-items: baseline;
	margin: 0 10px 0 0;
	color: #7b817e;
	font-size: 20px;
	font-weight: 500;
	line-height: 1;
	white-space: nowrap;
	text-decoration-thickness: 1px;
	text-decoration-color: currentColor;
	opacity: 1;
}

.gl-product-buybox__price ins,
.gl-product-buybox__variable-price ins,
.gl-product-mobile-bar__price ins,
.gl-product-desktop-bar__price ins {
	display: inline-flex;
	align-items: baseline;
	color: var(--gl-color-heading);
	white-space: nowrap;
	text-decoration: none;
}

.gl-product-buybox__price del .amount,
.gl-product-buybox__price del bdi,
.gl-product-buybox__price del .woocommerce-Price-currencySymbol,
.gl-product-buybox__variable-price del .amount,
.gl-product-buybox__variable-price del bdi,
.gl-product-buybox__variable-price del .woocommerce-Price-currencySymbol,
.gl-product-mobile-bar__price del .amount,
.gl-product-mobile-bar__price del bdi,
.gl-product-mobile-bar__price del .woocommerce-Price-currencySymbol,
.gl-product-desktop-bar__price del .amount,
.gl-product-desktop-bar__price del bdi,
.gl-product-desktop-bar__price del .woocommerce-Price-currencySymbol {
	color: inherit;
	font-size: inherit;
	font-weight: inherit;
	letter-spacing: -0.02em;
}

.gl-product-mobile-bar__price del {
	margin-right: 6px;
	font-size: 14px;
}

.gl-product-desktop-bar__price del {
	font-size: 18px;
}

.gl-product-buybox__button {
	flex: 0 0 auto;
}

.gl-product-buybox form.cart {
	display: flex;
	align-items: end;
	gap: 12px;
	margin: 0;
}

.gl-product-buybox .quantity {
	display: none !important;
}

.gl-product-buybox .single_add_to_cart_button,
.gl-product-buybox button.single_add_to_cart_button.button.alt {
	display: inline-flex;
	align-items: center;
	justify-content: center;
	box-sizing: border-box;
	min-width: 180px;
	height: 54px;
	min-height: 54px;
	padding: 0 26px;
	border: 0;
	border-radius: 999px;
	background: var(--gl-color-buy-button) !important;
	border-color: var(--gl-color-buy-button) !important;
	color: #fff !important;
	font-size: 16px;
	font-weight: 700;
	line-height: 1;
	box-shadow: none;
	transition: transform .2s ease, filter .2s ease;
}

.gl-product-buybox .single_add_to_cart_button:hover,
.gl-product-buybox button.single_add_to_cart_button.button.alt:hover {
	transform: translateY(-1px);
	filter: brightness(.96);
}

/* Variable product: one calm row instead of WooCommerce's price-range layout. */
.gl-product-buybox--variable .gl-product-buybox__price {
	flex: 0 0 185px;
	margin: 0;
}

/* Variable products contain an extra row of selectors, so use slightly tighter
 * vertical rhythm here without changing the roomier simple-product card. */
.gl-product-buybox--variable {
	padding-top: 14px;
	padding-bottom: 14px;
}

.gl-product-buybox--variable .gl-product-stock-status {
	font-size: 14px;
	line-height: 1;
}

.gl-product-buybox--variable .gl-online-payment-price {
	gap: 3px 6px;
	margin-top: 5px;
	line-height: 1.1;
}

.gl-product-buybox--variable .gl-online-payment-price__badge {
	min-height: 20px;
	padding-block: 2px;
}

.gl-product-buybox--variable .gl-product-buybox__price.is-awaiting-variation {
	display: none;
}

.gl-product-buybox--variable .gl-product-buybox__row {
	align-items: end;
}

.gl-product-buybox__variable-price {
	display: block;
	color: var(--gl-color-heading);
	font-size: 20px;
	font-weight: 700;
	line-height: 1.2;
}

.gl-product-buybox__variable-price .amount,
.gl-product-buybox__variable-price bdi {
	font-size: 30px;
}

.gl-product-buybox--variable .gl-product-buybox__button-wrap,
.gl-product-buybox--variable .gl-product-buybox__button {
	flex: 1 1 auto;
}

.gl-product-buybox--variable form.variations_form.cart {
	display: grid;
	grid-template-columns: minmax(210px, 1fr) auto;
	gap: 18px;
	width: 100%;
}

.gl-product-buybox--variable table.variations,
.gl-product-buybox--variable table.variations tbody,
.gl-product-buybox--variable table.variations tr {
	display: block;
	width: 100%;
	margin: 0;
}

.gl-product-buybox--variable table.variations th,
.gl-product-buybox--variable table.variations td {
	display: block;
	padding: 0;
	border: 0;
	text-align: left;
}

.gl-product-buybox--variable table.variations th.label {
	margin-bottom: 5px;
	color: #7b817e;
	font-size: 12px;
	font-weight: 600;
	line-height: 1;
}

.gl-product-buybox--variable table.variations tr + tr {
	margin-top: 8px;
}

.gl-product-buybox--variable table.variations select {
	width: 100%;
	min-height: 44px;
	margin: 0;
	padding: 0 42px 0 15px;
	border: 1px solid #dfe3e0;
	border-radius: 12px;
	background-color: #f8f9f8;
	color: var(--gl-color-heading);
	font: inherit;
	font-size: 15px;
	font-weight: 600;
	box-shadow: none;
}

.gl-product-buybox--variable table.variations select:focus {
	border-color: var(--gl-color-accent);
	outline: 3px solid rgba(18, 212, 87, .14);
}

.gl-product-buybox--variable table.variations tr.has-variation-error select {
	border-color: #dc2626;
	background-color: #fff7f7;
	box-shadow: 0 0 0 3px rgba(220, 38, 38, .12);
}

.gl-product-buybox--variable table.variations tr.has-variation-error th.label {
	color: #b91c1c;
}

.gl-variation-selection-notice {
	display: none;
	grid-column: 1;
	grid-row: 2;
	margin: 10px 0 0;
	padding: 10px 12px;
	border: 1px solid #fecaca;
	border-radius: 10px;
	background: #fef2f2;
	color: #b91c1c;
	font-size: 14px;
	font-weight: 600;
	line-height: 1.35;
}

.gl-variation-selection-notice.is-visible {
	display: block;
}

.gl-product-buybox--variable .reset_variations {
	display: inline-block;
	margin-top: 4px;
	color: #7b817e;
	font-size: 12px;
	line-height: 1;
	text-decoration: none;
}

.gl-product-buybox--variable .single_variation_wrap,
.gl-product-buybox--variable .woocommerce-variation-add-to-cart {
	display: flex;
	align-items: flex-end;
	margin: 0;
}

.gl-product-buybox--variable .woocommerce-variation-price,
.gl-product-buybox--variable .woocommerce-variation-description {
	display: none !important;
}

.gl-product-buybox--variable .single_add_to_cart_button.disabled {
	opacity: 1;
	cursor: pointer;
	transform: none;
}

/* Keep the variable-product controls inside the card, regardless of the
 * surrounding page layout. The product column can become narrow before the
 * viewport reaches the mobile breakpoint. */
@container (max-width: 650px) {
	.gl-product-buybox--variable .gl-product-buybox__row {
		align-items: stretch;
		flex-direction: column;
	}

	.gl-product-buybox--variable .gl-product-buybox__price {
		flex-basis: auto;
		margin-top: 0;
	}
}

@container (max-width: 470px) {
	.gl-product-buybox--variable form.variations_form.cart {
		display: flex;
		flex-direction: column;
		align-items: stretch;
		gap: 14px;
	}

	.gl-product-buybox--variable .single_variation_wrap,
	.gl-product-buybox--variable .woocommerce-variation-add-to-cart,
	.gl-product-buybox--variable .single_add_to_cart_button,
	.gl-product-buybox--variable button.single_add_to_cart_button.button.alt {
		width: 100%;
		min-width: 0;
	}
}

.gl-product-benefits {
	display: grid;
	grid-template-columns: repeat(3, minmax(0, 1fr));
	gap: 14px;
}

.gl-product-benefits--inline {
	margin-top: 26px;
}

.gl-product-benefit {
	display: flex;
	align-items: center;
	gap: 12px;
	padding: 18px 16px;
	min-height: 96px;
	background: #fff;
	border: 1px solid #e8ece8;
	border-radius: 20px;
}

.gl-product-benefit__icon {
	width: 36px;
	border-radius: 50%;
	flex: 0 0 36px;
	position: relative;
}

.gl-product-benefit__icon::before {
    display: none;
	content: "";
	position: absolute;
	inset: 9px;
	border: 2px solid var(--gl-color-accent);
	border-radius: 50%;
}

.gl-product-benefit__icon img{
	margin: auto;
}

.gl-product-benefit__text {
	font-size: 15px;
	line-height: 1.35;
	color: var(--gl-color-text);
	font-weight: 600;
}

.gl-product-info-block,
.gl-product-health-block {
	display: grid;
	grid-template-columns: minmax(360px, 0.92fr) minmax(0, 1.08fr);
	gap: 34px;
	padding: 24px;
	align-items: center;
	background: #f8f9f8;
	border-radius: 28px;
}

.gl-product-info-block__media img,
.gl-product-health-block__media img {
	display: block;
	width: 100%;
	height: auto;
	object-fit: cover;
	border-radius: 22px;
}

.gl-product-info-block__content h2,
.gl-product-health-block__content h2 {
	margin: 0 0 20px;
	font-size: clamp(28px, 2.8vw, 50px);
	line-height: 1.03;
	letter-spacing: -0.04em;
	color: var(--gl-color-text);
}

.gl-product-info-block__text,
.gl-product-health-block__content {
	font-size: 15px;
	line-height: 1.5;
	color: var(--gl-color-text);
}

.gl-product-info-block__text p {
	margin: 0 0 14px;
}

.gl-product-health-block {
	grid-template-columns: minmax(0, 1fr) minmax(380px, 0.92fr);
}

.gl-product-health-list {
	display: grid;
	grid-template-columns: repeat(2, minmax(0, 1fr));
	gap: 14px 34px;
	margin: 0 0 28px;
	padding: 0;
	list-style: none;
}

.gl-product-health-list li {
	position: relative;
	padding-left: 18px;
	font-size: 15px;
	line-height: 1.5;
	color: var(--gl-color-text);
}

.gl-product-health-list li::before {
	content: "";
	position: absolute;
	top: 11px;
	left: 0;
	width: 7px;
	height: 7px;
	border-radius: 50%;
	background: var(--gl-color-accent);
}

.gl-product-health-icons {
	display: grid;
	grid-template-columns: repeat(4, minmax(0, 1fr));
	gap: 12px;
}

.gl-product-health-icons__item {
	padding: 16px 12px;
	text-align: center;
	min-height: 114px;
	display: flex;
	flex-direction: column;
	align-items: center;
	justify-content: center;
	gap: 12px;
	background: #fff;
	border: 1px solid #e8ece8;
	border-radius: 18px;
}

.gl-product-health-icons__item img {
	width: 34px;
	height: 34px;
	object-fit: contain;
}

.gl-product-health-icons__item span {
	font-size: 13px;
	line-height: 1.35;
	color: var(--gl-color-text);
}

.gl-product-page ul.products.columns-4 {
	display: grid;
	grid-template-columns: repeat(4, minmax(0, 1fr));
	gap: 20px;
	margin: 0;
	padding: 0;
	list-style: none;
}

.gl-product-page ul.products.columns-4 li.product {
	width: auto !important;
	float: none !important;
	margin: 0 !important;
}
	
.gl-home-section{
	margin: 50px 0;
}



@media (max-width: 1199px) {
	.gl-product-info-block,
	.gl-product-health-block {
		grid-template-columns: 1fr;
	}

	.gl-product-benefits,
	.gl-product-health-icons,
	.gl-product-page ul.products.columns-4 {
		grid-template-columns: repeat(2, minmax(0, 1fr));
	}
}

@media (max-width: 767px) {
	.gl-product-page {
		padding: 16px 0 16px;
	}

	.gl-product-page .woocommerce-breadcrumb {
		font-size: 12px;
		margin-bottom: 14px;
	}

	.gl-product-gallery,
	.gl-product-info-block,
	.gl-product-health-block {
		padding: 16px;
		border-radius: 22px;
	}

	.gl-product-hero__grid {
		grid-template-columns: 1fr;
		gap: 18px;
	}

	.gl-product-summary {
		padding-top: 0;
	}

	.gl-product-summary__subtitle {
		font-size: 18px;
	margin: 24px 0 16px;
	line-height: 150%;
	font-weight: 500;
	color: #414141;
	}

	.gl-product-summary__description {
		font-size: 15px;
		line-height: 1.6;
		margin-bottom: 18px;
		max-width: none;
	}

	.gl-product-buybox--simple {
		display: none;
		width: 100%;
		padding: 16px;
		margin-bottom: 16px;
		border-radius: 18px;
		box-sizing: border-box;
	}

	.gl-product-buybox__row {
		flex-direction: column;
		align-items: stretch;
		gap: 14px;
	}

	/* Keep the regular purchase controls full-width on phones. The sticky
	 * purchase bars have their own selectors and intentionally stay unchanged. */
	.gl-product-buybox__button-wrap,
	.gl-product-buybox__button,
	.gl-product-buybox form.cart {
		width: 100%;
	}

	.gl-product-buybox--variable .gl-product-buybox__price {
		flex-basis: auto;
		width: 100%;
	}

	.gl-product-buybox--variable form.variations_form.cart {
		display: flex;
		flex-direction: column;
		align-items: stretch;
		gap: 14px;
	}

	.gl-product-buybox--variable table.variations {
		width: 100%;
	}

	.gl-product-buybox--variable .single_variation_wrap,
	.gl-product-buybox--variable .woocommerce-variation-add-to-cart {
		width: 100%;
	}

	.gl-product-buybox .single_add_to_cart_button,
	.gl-product-buybox button.single_add_to_cart_button.button.alt {
		width: 100%;
		min-width: 0;
	}

	.gl-product-benefits,
	.gl-product-health-list,
	.gl-product-health-icons,
	.gl-product-page ul.products.columns-4 {
		grid-template-columns: 1fr;
	}

	.gl-product-info-block--reverse-mobile .gl-product-info-block__media {
		order: -1;
	}

	.gl-product-mobile-bar {
		display: block;
	}
}
	
	
	
/* Миниатюры галереи */
.gl-product-gallery .woocommerce-product-gallery {
    display: flex;
    flex-direction: column;
    gap: 16px;
}

.gl-product-gallery .woocommerce-product-gallery__wrapper {
    margin: 0;
}

.gl-product-gallery .flex-control-thumbs {
    display: flex !important;
    flex-wrap: wrap;
    gap: 12px;
    margin: 0 !important;
    padding: 0 !important;
    list-style: none !important;
}

.gl-product-gallery .flex-control-thumbs li {
    list-style: none !important;
    margin: 0 !important;
    padding: 0 !important;
    float: none !important;
    width: 84px !important;
    flex: 0 0 84px;
}

.gl-product-gallery .flex-control-thumbs li::marker {
    content: none;
}

.gl-product-gallery .flex-control-thumbs img {
    display: block;
    width: 100% !important;
    height: 84px !important;
    object-fit: cover;
    border-radius: 16px;
    border: 1px solid #e3e7e5;
    background: #fff;
    padding: 4px;
    opacity: 1 !important;
    cursor: pointer;
    transition: border-color .2s ease, transform .2s ease, box-shadow .2s ease;
}

.gl-product-gallery .flex-control-thumbs img:hover,
.gl-product-gallery .flex-control-thumbs img.flex-active {
    border-color: var(--gl-color-accent);
    box-shadow: 0 0 0 3px rgba(34, 197, 94, 0.12);
    transform: translateY(-1px);
}

@media (max-width: 767px) {
    .gl-product-gallery .flex-control-thumbs {
        gap: 8px;
    }

    .gl-product-gallery .flex-control-thumbs li {
        width: 68px !important;
        flex: 0 0 68px;
    }

    .gl-product-gallery .flex-control-thumbs img {
        height: 68px !important;
        border-radius: 12px;
    }
}
</style>







<!-- Попап отзывов -->
<div class="gl-product-popup" id="gelikon-product-popup" hidden>
	<div class="gl-product-popup__overlay" data-gl-popup-close></div>

	<div class="gl-product-popup__dialog" role="dialog" aria-modal="true" aria-labelledby="gl-product-popup-title">
		<button type="button" class="gl-product-popup__close" aria-label="Закрыть" data-gl-popup-close>
			×
		</button>

		<div class="gl-product-popup__head">
			<h3 class="gl-product-popup__title" id="gl-product-popup-title">
				Отзывы и вопросы
			</h3>

			<div class="gl-product-popup__tabs">
				<button type="button" class="gl-product-popup__tab is-active" data-gl-tab="reviews">Отзывы</button>
				<button type="button" class="gl-product-popup__tab" data-gl-tab="questions">Вопросы</button>
			</div>
		</div>

		<div class="gl-product-popup__body">
			<div class="gl-product-popup__panel is-active" data-gl-panel="reviews">
				<?php if (isset($_GET['review_sent'])) : // phpcs:ignore WordPress.Security.NonceVerification.Recommended ?>
					<div class="gl-product-popup__notice" role="status">Спасибо! Ваш отзыв отправлен на модерацию.</div>
				<?php endif; ?>
				<div class="gl-product-popup__section">
					<div class="gl-product-popup__section-top">
						<strong>Рейтинг товара:</strong>
						<span><?php echo esc_html(number_format((float) $meta_rating, 1)); ?> / 5</span>
					</div>

					<?php if (!empty($reviews)) : ?>
						<ul class="gl-product-comments">
							<?php foreach ($reviews as $comment) : ?>
								<?php $rating = get_comment_meta($comment->comment_ID, 'rating', true); ?>
								<li class="gl-product-comments__item">
									<div class="gl-product-comments__top">
										<strong><?php echo esc_html($comment->comment_author); ?></strong>
										<?php if ($rating) : ?>
											<span class="gl-product-comments__rating"><?php echo esc_html($rating); ?>/5</span>
										<?php endif; ?>
									</div>
									<div class="gl-product-comments__date">
										<?php echo esc_html(get_comment_date('', $comment)); ?>
									</div>
									<div class="gl-product-comments__text">
										<?php echo wp_kses_post(wpautop($comment->comment_content)); ?>
									</div>
									<?php do_action('woocommerce_review_after_comment_text', $comment); ?>
								</li>
							<?php endforeach; ?>
						</ul>
					<?php else : ?>
						<p>Пока отзывов нет.</p>
					<?php endif; ?>
				</div>

				<div class="gl-product-popup__section">
					<button
						type="button"
						class="gl-product-popup__form-toggle"
						aria-expanded="false"
						aria-controls="gelikon-review-form"
						data-gl-review-form-toggle
					>
						<span>Оставить отзыв</span>
						<span class="gl-product-popup__form-toggle-icon" aria-hidden="true"></span>
					</button>

					<div id="gelikon-review-form" class="gl-product-popup__form-content" hidden>
						<?php
						comment_form([
	'title_reply'          => '',
	'title_reply_before'   => '',
	'title_reply_after'    => '',
	'comment_notes_before' => '',
	'comment_notes_after'  => function_exists('gelikon_personal_data_consent_markup') ? gelikon_personal_data_consent_markup('gelikon_review_personal_data_consent', 'gelikon_personal_data_consent', 'comment-form-gelikon-consent gl-personal-data-consent gl-personal-data-consent--review') : '',
	'label_submit'         => 'Отправить отзыв',
	'class_submit'         => 'gl-product-form__submit',
	'fields' => [
		'author' =>
			'<p class="comment-form-author">
				<label for="author">Имя <span class="required">*</span></label>
				<input id="author" name="author" type="text" autocomplete="name" required>
			</p>',
		'email' =>
			'<p class="comment-form-email">
				<label for="email">Email <span class="required">*</span></label>
				<input id="email" name="email" type="email" autocomplete="email" required>
			</p>',
	],
	'comment_field' =>
		'<fieldset class="comment-form-rating">
			<legend>Оценка</legend>
			<div class="gl-product-rating-stars">
				<input type="radio" name="rating" id="rating-5" value="5" required><label for="rating-5"><span class="screen-reader-text">5 из 5 звёзд</span></label>
				<input type="radio" name="rating" id="rating-4" value="4"><label for="rating-4"><span class="screen-reader-text">4 из 5 звёзд</span></label>
				<input type="radio" name="rating" id="rating-3" value="3"><label for="rating-3"><span class="screen-reader-text">3 из 5 звёзд</span></label>
				<input type="radio" name="rating" id="rating-2" value="2"><label for="rating-2"><span class="screen-reader-text">2 из 5 звёзд</span></label>
				<input type="radio" name="rating" id="rating-1" value="1"><label for="rating-1"><span class="screen-reader-text">1 из 5 звёзд</span></label>
			</div>
		</fieldset>
		<p class="comment-form-comment">
			<label for="comment">Ваш отзыв</label>
			<textarea id="comment" name="comment" cols="45" rows="6" required></textarea>
		</p>',
						], $product_id);
						?>
					</div>
				</div>
			</div>

			<div class="gl-product-popup__panel" data-gl-panel="questions">
				<?php if (isset($_GET['question_sent'])) : // phpcs:ignore WordPress.Security.NonceVerification.Recommended ?>
					<div class="gl-product-popup__notice" role="status">Спасибо! Ваш вопрос отправлен на модерацию.</div>
				<?php endif; ?>
				<div class="gl-product-popup__section">
					<?php if (!empty($questions)) : ?>
						<ul class="gl-product-comments">
							<?php foreach ($questions as $comment) : ?>
								<li class="gl-product-comments__item">
									<div class="gl-product-comments__top">
										<strong><?php echo esc_html($comment->comment_author); ?></strong>
									</div>
									<div class="gl-product-comments__date">
										<?php echo esc_html(get_comment_date('', $comment)); ?>
									</div>
									<div class="gl-product-comments__text">
										<?php echo wp_kses_post(wpautop($comment->comment_content)); ?>
									</div>
									<?php if (!empty($question_replies[$comment->comment_ID])) : ?>
										<ul class="gl-product-comments__replies">
											<?php foreach ($question_replies[$comment->comment_ID] as $reply) : ?>
												<li class="gl-product-comments__reply">
													<strong><?php esc_html_e('Ответ магазина', 'gelikon'); ?></strong>
													<div class="gl-product-comments__date">
														<?php echo esc_html(get_comment_date('', $reply)); ?>
													</div>
													<div class="gl-product-comments__text">
														<?php echo wp_kses_post(wpautop($reply->comment_content)); ?>
													</div>
												</li>
											<?php endforeach; ?>
										</ul>
									<?php endif; ?>
								</li>
							<?php endforeach; ?>
						</ul>
					<?php else : ?>
						<p>Пока вопросов нет.</p>
					<?php endif; ?>
				</div>

				<div class="gl-product-popup__section">
					<h4>Задать вопрос</h4>

					<form class="gl-product-form" method="post" action="">
						<?php if (!is_user_logged_in()) : ?>
							<div class="gl-product-form__row">
								<p class="gl-product-form__field">
									<label for="gelikon_question_author">Имя <span class="required">*</span></label>
									<input type="text" id="gelikon_question_author" name="author" autocomplete="name" required>
								</p>

								<p class="gl-product-form__field">
									<label for="gelikon_question_email">Email <span class="required">*</span></label>
									<input type="email" id="gelikon_question_email" name="email" autocomplete="email" required>
								</p>
							</div>
						<?php endif; ?>

						<p class="gl-product-form__field">
							<label for="gelikon_question_comment">Ваш вопрос</label>
							<textarea id="gelikon_question_comment" name="comment" rows="6" required></textarea>
						</p>

						<input type="hidden" name="comment_post_ID" value="<?php echo esc_attr($product_id); ?>">
						<?php wp_nonce_field('gelikon_product_question', 'gelikon_question_nonce'); ?>
						<?php
						if (function_exists('gelikon_personal_data_consent_markup')) {
							echo gelikon_personal_data_consent_markup('gelikon_question_personal_data_consent', 'gelikon_personal_data_consent', 'gl-product-form__field gl-personal-data-consent gl-personal-data-consent--question'); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
						}
						?>

						<button type="submit" name="gelikon_submit_product_question" class="gl-product-form__submit">
							Отправить вопрос
						</button>
					</form>
				</div>
			</div>
		</div>
	</div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
	const popup = document.getElementById('gelikon-product-popup');
	if (!popup) return;

	const openButtons = document.querySelectorAll('[data-gl-popup-open]');
	const closeButtons = popup.querySelectorAll('[data-gl-popup-close]');
	const tabs = popup.querySelectorAll('[data-gl-tab]');
	const panels = popup.querySelectorAll('[data-gl-panel]');
	const reviewFormToggle = popup.querySelector('[data-gl-review-form-toggle]');
	const reviewForm = document.getElementById('gelikon-review-form');

	function openPopup(tabName) {
		popup.hidden = false;
		document.documentElement.classList.add('gl-popup-open');
		document.body.classList.add('gl-popup-open');

		if (tabName) {
			switchTab(tabName);
		}
	}

	function closePopup() {
		popup.hidden = true;
		document.documentElement.classList.remove('gl-popup-open');
		document.body.classList.remove('gl-popup-open');
	}

	function switchTab(tabName) {
		tabs.forEach(tab => {
			tab.classList.toggle('is-active', tab.dataset.glTab === tabName);
		});

		panels.forEach(panel => {
			panel.classList.toggle('is-active', panel.dataset.glPanel === tabName);
		});
	}

	openButtons.forEach(button => {
		button.addEventListener('click', function () {
			openPopup(this.dataset.glPopupOpen || 'reviews');
		});
	});

	closeButtons.forEach(button => {
		button.addEventListener('click', function () {
			closePopup();
		});
	});

	tabs.forEach(tab => {
		tab.addEventListener('click', function () {
			switchTab(this.dataset.glTab);
		});
	});

	if (reviewFormToggle && reviewForm) {
		reviewFormToggle.addEventListener('click', function () {
			const isOpen = this.getAttribute('aria-expanded') === 'true';
			this.setAttribute('aria-expanded', String(!isOpen));
			reviewForm.hidden = isOpen;

			if (!isOpen) {
				const firstField = reviewForm.querySelector('input:not([type="hidden"]), select, textarea');
				if (firstField) firstField.focus({ preventScroll: true });
			}
		});
	}

	document.addEventListener('keydown', function (e) {
		if (e.key === 'Escape' && !popup.hidden) {
			closePopup();
		}
	});

	if (window.location.hash === '#gelikon-product-popup') {
		const params = new URLSearchParams(window.location.search);
		openPopup(params.has('question_sent') ? 'questions' : 'reviews');
	}
});
</script>

<style>
	.gl-product-highlights__meta-link{
	padding: 0;
	border: 0;
	background: transparent;
	cursor: pointer;
	font: inherit;
	color: inherit;
}

.gl-product-highlights__meta-link:hover .gl-product-highlights__meta-item{
	color: var(--gl-color-accent-2);
}

.gl-product-highlights__actions{
	display: flex;
	flex-wrap: wrap;
	gap: 10px;
	margin-top: 14px;
}

.gl-product-highlights__button--ghost{
	background: transparent;
	border: 1px solid var(--gl-color-line);
	color: var(--gl-color-text);
}

.gl-product-popup{
	position: fixed;
	inset: 0;
	z-index: 9999;
}

.gl-product-popup__overlay{
	position: absolute;
	inset: 0;
	background: rgba(17, 24, 39, .52);
}

.gl-product-popup__dialog{
	position: relative;
	z-index: 2;
	width: min(960px, calc(100% - 32px));
	max-height: calc(100vh - 40px);
	margin: 20px auto;
	background: #fff;
	border-radius: 28px;
	overflow: hidden;
	box-shadow: 0 30px 80px rgba(0,0,0,.18);
	display: flex;
	flex-direction: column;
}

.gl-product-popup__close{
	position: absolute;
	top: 14px;
	right: 14px;
	width: 42px;
	height: 42px;
	border: 0;
	border-radius: 50%;
	background: #f4f6f8;
	font-size: 28px;
	line-height: 1;
	cursor: pointer;
	z-index: 3;
}

.gl-product-popup__head{
	padding: 28px 32px 18px;
	border-bottom: 1px solid #edf1f4;
}

.gl-product-popup__title{
	margin: 0 0 18px;
	font-size: 28px;
	line-height: 1.1;
}

.gl-product-popup__tabs{
	display: flex;
	flex-wrap: wrap;
	gap: 10px;
}

.gl-product-popup__tab{
	padding: 10px 16px;
	border: 1px solid #d8e1e8;
	border-radius: 999px;
	background: transparent;
	cursor: pointer;
	font: inherit;
	font-weight: 600;
}

.gl-product-popup__tab.is-active{
	border-color: var(--gl-color-accent);
	color: var(--gl-color-accent);
}

.gl-product-popup__body{
	padding: 24px 32px 32px;
	overflow: auto;
}

.gl-product-popup__panel{
	display: none;
}

.gl-product-popup__panel.is-active{
	display: block;
}

.gl-product-popup__section + .gl-product-popup__section{
	margin-top: 28px;
	padding-top: 28px;
	border-top: 1px solid #edf1f4;
}

.gl-product-popup__section-top{
	display: flex;
	align-items: center;
	gap: 10px;
	margin-bottom: 18px;
	font-size: 18px;
}

.gl-product-comments{
	list-style: none;
	margin: 0;
	padding: 0;
	display: grid;
	gap: 16px;
}

.gl-product-comments__item{
	padding: 18px 20px;
	border: 1px solid #e8edf1;
	border-radius: 18px;
	background: #fafcfd;
}

.gl-product-comments__replies{
	list-style:none;
	display:grid;
	gap:12px;
	margin:14px 0 0 clamp(12px, 4vw, 36px);
	padding:0;
}

.gl-product-comments__reply{
	background:#fff;
	border-inline-start:3px solid var(--gl-color-accent, #16a34a);
	border-radius:10px;
	padding:12px 16px;
	overflow-wrap:anywhere;
}

.gl-product-comments__top{
	display: flex;
	justify-content: space-between;
	gap: 12px;
	margin-bottom: 6px;
}

.gl-product-comments__date{
	font-size: 13px;
	color: var(--gl-color-helper);
	margin-bottom: 10px;
}

.gl-product-comments__rating{
	color: var(--gl-color-accent-2);
	font-weight: 700;
}

.gl-product-popup__notice{
	margin: 0 0 20px;
	padding: 14px 18px;
	border: 1px solid rgba(24, 183, 91, .28);
	border-radius: 14px;
	background: rgba(24, 183, 91, .08);
	color: #11743b;
	font-weight: 600;
}

.gl-product-popup__section h4{
	margin: 0 0 20px;
	font-size: 22px;
	line-height: 1.25;
}

.gl-product-popup__form-toggle{
	display: inline-flex;
	align-items: center;
	justify-content: space-between;
	gap: 16px;
	width: auto;
	min-height: 48px;
	padding: 11px 18px;
	border: 0;
	border-radius: 14px;
	background: var(--gl-color-buy-button, #18b75b);
	color: #fff;
	font: inherit;
	font-size: 16px;
	font-weight: 700;
	text-align: left;
	cursor: pointer;
	transition: filter .2s ease, box-shadow .2s ease;
}

.gl-product-popup__form-toggle:hover{
	filter: brightness(.95);
}

.gl-product-popup__form-toggle:focus-visible{
	outline: 3px solid rgba(24, 183, 91, .25);
	outline-offset: 3px;
}

.gl-product-popup__form-toggle-icon{
	position: relative;
	flex: 0 0 18px;
	width: 18px;
	height: 18px;
}

.gl-product-popup__form-toggle-icon::before,
.gl-product-popup__form-toggle-icon::after{
	position: absolute;
	top: 50%;
	left: 50%;
	width: 16px;
	height: 2px;
	border-radius: 2px;
	background: currentColor;
	content: '';
	transform: translate(-50%, -50%);
	transition: transform .2s ease;
}

.gl-product-popup__form-toggle-icon::after{
	transform: translate(-50%, -50%) rotate(90deg);
}

.gl-product-popup__form-toggle[aria-expanded="true"] .gl-product-popup__form-toggle-icon::after{
	transform: translate(-50%, -50%) rotate(0deg);
}

.gl-product-popup__form-content{
	margin-top: 20px;
}

.gl-product-popup__form-content[hidden]{
	display: none;
}

.gl-product-popup .gl-product-form,
.gl-product-popup .comment-form{
	display: grid;
	grid-template-columns: repeat(2, minmax(0, 1fr));
	gap: 18px 20px;
	margin: 0;
}

.gl-product-popup .gl-product-form__row{
	display: grid;
	grid-template-columns: repeat(2, minmax(0, 1fr));
	gap: 20px;
	grid-column: 1 / -1;
}

.gl-product-popup .gl-product-form__field,
.gl-product-popup .comment-form > p,
.gl-product-popup .form-submit{
	margin: 0;
}

.gl-product-popup .gl-product-form > .gl-product-form__field,
.gl-product-popup .comment-form-comment,
.gl-product-popup .comment-form-rating,
.gl-product-popup .comment-form-gelikon-consent,
.gl-product-popup .logged-in-as,
.gl-product-popup .gelikon-review-upload,
.gl-product-popup .form-submit{
	grid-column: 1 / -1;
}

.gl-product-popup .comment-form-rating{
	min-width: 0;
	padding: 0;
	border: 0;
}

.gl-product-popup .comment-form-rating legend{
	margin: 0 0 8px;
	font-size: 14px;
	line-height: 1.4;
	font-weight: 700;
	color: var(--gl-color-heading);
}

.gl-product-rating-stars{
	display: inline-flex;
	flex-direction: row-reverse;
	align-items: center;
	gap: 4px;
}

.gl-product-rating-stars input{
	position: absolute;
	width: 1px !important;
	height: 1px;
	min-height: 0 !important;
	margin: -1px;
	padding: 0 !important;
	overflow: hidden;
	clip: rect(0 0 0 0);
	clip-path: inset(50%);
	white-space: nowrap;
}

.gl-product-rating-stars label{
	margin: 0 !important;
	color: #d7dde1 !important;
	font-size: 34px !important;
	line-height: 1;
	cursor: pointer;
	transition: color .15s ease, transform .15s ease;
}

.gl-product-rating-stars label::before{
	content: '\2605';
}

.gl-product-rating-stars label:hover,
.gl-product-rating-stars label:hover ~ label,
.gl-product-rating-stars input:checked ~ label{
	color: #f5b301 !important;
}

.gl-product-rating-stars label:hover{
	transform: scale(1.08);
}

.gl-product-rating-stars input:focus-visible + label{
	border-radius: 4px;
	outline: 3px solid rgba(24, 183, 91, .28);
	outline-offset: 2px;
}

.gl-product-popup .gl-product-form label,
.gl-product-popup .comment-form label,
.gl-product-popup .gelikon-review-upload__label{
	display: block;
	margin: 0 0 8px;
	font-size: 14px;
	line-height: 1.4;
	font-weight: 700;
	color: var(--gl-color-heading);
}

.gl-product-popup .required{
	color: var(--gl-color-accent);
}

.gl-product-popup .gl-product-form input:not([type="checkbox"]),
.gl-product-popup .gl-product-form textarea,
.gl-product-popup .comment-form input:not([type="checkbox"]):not([type="file"]),
.gl-product-popup .comment-form textarea,
.gl-product-popup .comment-form select{
	width: 100%;
	min-height: 52px;
	padding: 13px 16px;
	border: 1px solid #dbe4ea;
	border-radius: 14px;
	outline: none;
	background: #fff;
	color: var(--gl-color-heading);
	font: inherit;
	box-sizing: border-box;
	transition: border-color .2s ease, box-shadow .2s ease;
}

.gl-product-popup .gl-product-form textarea,
.gl-product-popup .comment-form textarea{
	min-height: 140px;
	resize: vertical;
}

.gl-product-popup .gl-product-form input:focus,
.gl-product-popup .gl-product-form textarea:focus,
.gl-product-popup .comment-form input:focus,
.gl-product-popup .comment-form textarea:focus,
.gl-product-popup .comment-form select:focus{
	border-color: var(--gl-color-accent);
	box-shadow: 0 0 0 3px rgba(24, 183, 91, .12);
}

.gl-product-popup .gl-personal-data-consent{
	grid-column: 1 / -1;
	margin: 0;
}

.gl-product-popup .gl-personal-data-consent label{
	display: flex;
	align-items: flex-start;
	gap: 10px;
	margin: 0;
	font-size: 13px;
	line-height: 1.5;
	font-weight: 400;
	color: var(--gl-color-helper);
}

.gl-product-popup .gl-personal-data-consent input[type="checkbox"]{
	flex: 0 0 18px;
	width: 18px;
	height: 18px;
	margin: 1px 0 0;
	accent-color: var(--gl-color-accent);
}

.gl-product-popup .gl-personal-data-consent a{
	color: var(--gl-color-accent-2);
	text-decoration: underline;
	text-underline-offset: 2px;
}

.gl-product-popup .gl-product-form__submit,
.gl-product-popup #review_form .submit{
	display: inline-flex;
	align-items: center;
	justify-content: center;
	width: auto;
	min-height: 52px;
	padding: 0 26px;
	border: 0;
	border-radius: 999px;
	background: var(--gl-color-buy-button, #18b75b);
	color: #fff;
	font: inherit;
	font-weight: 700;
	cursor: pointer;
	transition: transform .2s ease, box-shadow .2s ease, opacity .2s ease;
}

.gl-product-popup .gl-product-form__submit:hover,
.gl-product-popup #review_form .submit:hover{
	transform: translateY(-1px);
	box-shadow: 0 8px 20px rgba(24, 183, 91, .24);
}

.gl-product-popup .gl-product-form__submit:disabled,
.gl-product-popup #review_form .submit:disabled{
	cursor: not-allowed;
	opacity: .55;
	transform: none;
	box-shadow: none;
}

/* Стили кастомизации форм в popup временно отключены.
.gl-product-form__field,
.comment-form-author,
.comment-form-email,
.comment-form-rating,
.comment-form-comment{
	margin: 0 0 14px;
}

.gl-product-form label,
#review_form label{
	display: block;
	margin-bottom: 6px;
	font-weight: 600;
}

.gl-product-form input,
.gl-product-form textarea,
#review_form input,
#review_form textarea,
#review_form select{
	width: 100%;
	min-height: 48px;
	padding: 12px 14px;
	border: 1px solid #dbe4ea;
	border-radius: 14px;
	background: #fff;
	font: inherit;
}

.gl-product-form textarea,
#review_form textarea{
	min-height: 140px;
	resize: vertical;
}

.gl-personal-data-consent label,
.gl-product-popup .gl-personal-data-consent label{
	display: flex;
	align-items: flex-start;
	gap: 10px;
	margin: 0;
	font-size: 13px;
	line-height: 1.45;
	font-weight: 400;
	color: var(--gl-color-helper);
}

.gl-personal-data-consent input[type="checkbox"],
.gl-product-form .gl-personal-data-consent input[type="checkbox"],
#review_form .gl-personal-data-consent input[type="checkbox"]{
	flex: 0 0 auto;
	width: 18px;
	height: 18px;
	min-height: 18px;
	margin: 2px 0 0;
	padding: 0;
	accent-color: var(--gl-color-accent);
}

.gl-personal-data-consent a{
	color: var(--gl-color-accent-2);
	text-decoration: underline;
	text-underline-offset: 3px;
}

.comment-form-gelikon-consent{
	grid-column: 1 / -1;
}

.gl-product-form__submit,
#review_form .submit{
	display: inline-flex;
	align-items: center;
	justify-content: center;
	min-height: 48px;
	padding: 0 22px;
	border: 0;
	border-radius: 999px;
	background: var(--gl-color-buy-button) !important;
	border-color: var(--gl-color-buy-button) !important;
	color: #fff !important;
	font-weight: 700;
	cursor: pointer;
}
*/

html.gl-popup-open,
body.gl-popup-open{
	overflow: hidden;
}

@media (max-width: 767px){
	.gl-product-popup__dialog{
		width: calc(100% - 16px);
		margin: 8px auto;
		max-height: calc(100vh - 16px);
		border-radius: 20px;
	}

	.gl-product-popup__head{
		padding: 20px 20px 16px;
	}

	.gl-product-popup__body{
		padding: 18px 20px 24px;
	}

	.gl-product-popup__title{
		font-size: 24px;
	}

	.gl-product-popup .gl-product-form,
	.gl-product-popup .comment-form,
	.gl-product-popup .gl-product-form__row{
		grid-template-columns: 1fr;
		gap: 16px;
	}
}
	
	
	
	
/* Стили кастомизации формы отзыва в popup временно отключены.
/ * =========================
   Форма отзыва в popup
   ========================= * /

.gl-product-popup #review_form,
.gl-product-popup #respond,
.gl-product-popup .comment-respond,
.gl-product-popup .comment-form {
	width: 100%;
}

.gl-product-popup #respond{
	margin: 0;
	padding: 0;
}

.gl-product-popup .comment-reply-title{
	display: none;
}

.gl-product-popup .comment-form{
	display: grid;
	grid-template-columns: 1fr 1fr;
	gap: 18px 20px;
	align-items: start;
	margin: 0;
}

.gl-product-popup .comment-form > p{
	margin: 0;
}

/ * Заголовок блока * /
.gl-product-popup .gl-review-form-title,
.gl-product-popup .comment-form-title{
	grid-column: 1 / -1;
	margin: 0 0 6px;
	font-size: 30px;
	line-height: 1.1;
	font-weight: 800;
	color: var(--gl-color-heading);
}

/ * Лейблы * /
.gl-product-popup .comment-form label{
	display: block;
	margin: 0 0 8px;
	font-size: 15px;
	line-height: 1.3;
	font-weight: 600;
	color: var(--gl-color-heading);
}

.gl-product-popup .comment-form .required{
	color: #21c45d;
	text-decoration: none;
	border: 0;
}


/ * Текст отзыва * /
.gl-product-popup .comment-form-comment{
	grid-column: 1 / -1;
}

.gl-product-popup .comment-form-comment textarea{
	width: 100%;
	min-height: 150px;
	padding: 16px 18px;
	border: 1px solid #dbe3ea;
	border-radius: 18px;
	background: #fff;
	font: inherit;
	font-size: 16px;
	line-height: 1.5;
	color: var(--gl-color-heading);
	resize: vertical;
	box-sizing: border-box;
	transition: border-color .2s ease, box-shadow .2s ease, background .2s ease;
}

.gl-product-popup .comment-form-comment textarea::placeholder{
	color: var(--gl-color-helper);
}

/ * Поля имя / email / сайт * /
.gl-product-popup .comment-form-author,
.gl-product-popup .comment-form-email,
.gl-product-popup .comment-form-url{
	min-width: 0;
}

.gl-product-popup .comment-form-author input,
.gl-product-popup .comment-form-email input,
.gl-product-popup .comment-form-url input{
	width: 100%;
	height: 54px;
	padding: 0 16px;
	border: 1px solid #dbe3ea;
	border-radius: 14px;
	background: #fff;
	font: inherit;
	font-size: 16px;
	line-height: 1.2;
	color: var(--gl-color-heading);
	box-sizing: border-box;
	transition: border-color .2s ease, box-shadow .2s ease, background .2s ease;
}

.gl-product-popup .comment-form textarea:focus,
.gl-product-popup .comment-form input:focus,
.gl-product-popup .comment-form select:focus{
	outline: none;
	border-color: rgba(33, 196, 93, 0.65);
	box-shadow: 0 0 0 4px rgba(33, 196, 93, 0.10);
	background: #fff;
}

/ * чекбокс * /
.gl-product-popup .comment-form-cookies-consent{
	grid-column: 1 / -1;
	display: flex;
	align-items: flex-start;
	gap: 12px;
	padding: 2px 0 0;
	font-size: 13px;
	line-height: 1.45;
	color: var(--gl-color-text);
}

.gl-product-popup .comment-form-cookies-consent input[type="checkbox"]{
	flex: 0 0 auto;
	width: 18px;
	height: 18px;
	margin: 2px 0 0;
	accent-color: var(--gl-color-accent);
}

.gl-product-popup .comment-form-cookies-consent label{
	margin: 0;
	font-size: 13px;
	line-height: 1.45;
	font-weight: 400;
	color: var(--gl-color-helper);
	cursor: pointer;
}

/ * submit * /
.gl-product-popup .form-submit{
	grid-column: 1 / -1;
	margin-top: 4px;
}

.gl-product-popup .form-submit .submit,
.gl-product-popup .form-submit input[type="submit"],
.gl-product-popup .gl-product-form__submit{
	display: inline-flex;
	align-items: center;
	justify-content: center;
	min-height: 54px;
	padding: 0 28px;
	border: 0;
	border-radius: 999px;
	background: var(--gl-color-buy-button) !important;
	border-color: var(--gl-color-buy-button) !important;
	color: #fff !important;
	font-size: 17px;
	line-height: 1;
	font-weight: 700;
	cursor: pointer;
	box-shadow: none;
	transition: transform .2s ease, box-shadow .2s ease, background .2s ease;
}

.gl-product-popup .form-submit .submit:hover,
.gl-product-popup .form-submit input[type="submit"]:hover,
.gl-product-popup .gl-product-form__submit:hover{
	background: #1db954;
	transform: translateY(-1px);
	box-shadow: 0 10px 24px rgba(34, 197, 94, 0.22);
}

.gl-product-popup .form-submit .submit:active,
.gl-product-popup .form-submit input[type="submit"]:active,
.gl-product-popup .gl-product-form__submit:active{
	transform: translateY(0);
}

/ * скрытый select рейтинга * /
.gl-product-popup .comment-form-rating select{
	display: none !important;
}

/ * вспомогательные тексты WP * /
.gl-product-popup .logged-in-as,
.gl-product-popup .comment-notes,
.gl-product-popup .form-allowed-tags{
	grid-column: 1 / -1;
	margin: 0;
	font-size: 13px;
	line-height: 1.45;
	color: var(--gl-color-helper);
}

/ * ошибки * /
.gl-product-popup .comment-form .woocommerce-error,
.gl-product-popup .comment-form .error,
.gl-product-popup .comment-form .form-error{
	grid-column: 1 / -1;
	padding: 14px 16px;
	border-radius: 14px;
	background: #fff4f4;
	border: 1px solid #fecaca;
	color: #b91c1c;
	font-size: 13px;
}

/ * адаптив * /
@media (max-width: 767px){
	.gl-product-popup .comment-form{
		grid-template-columns: 1fr;
		gap: 14px;
	}

	.gl-product-popup .comment-form-author,
	.gl-product-popup .comment-form-email,
	.gl-product-popup .comment-form-url,
	.gl-product-popup .comment-form-comment,
	.gl-product-popup .comment-form-rating,
	.gl-product-popup .comment-form-cookies-consent,
	.gl-product-popup .form-submit{
		grid-column: 1 / -1;
	}

	.gl-product-popup .comment-form-rating .stars a{
		width: 34px;
		height: 34px;
		margin-right: 4px;
	}

	.gl-product-popup .form-submit .submit,
	.gl-product-popup .form-submit input[type="submit"],
	.gl-product-popup .gl-product-form__submit{
		width: 100%;
	}
}
	
.gl-product-popup .comment-form-rating .stars span{
	display: inline-flex;
	align-items: center;
	gap: 6px;
}
*/
	
.added_to_cart.wc-forward {
display: none;
}
</style>

<?php
endwhile;

get_footer('shop');
