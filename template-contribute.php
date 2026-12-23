<?php
/*
Template Name: 投稿模板
*/
get_header();
include( 'templates/header-nav.php' );
?>
<div class="main-content">
	<?php include( 'templates/header-banner.php' ); ?>
	<main class="mx-auto w-full max-w-4xl px-4 py-8 sm:px-6 lg:px-10">
		<article class="mb-6 rounded-2xl border border-slate-200 bg-white p-6 dark:border-slate-800 dark:bg-slate-900 sm:p-8">
			<?php while ( have_posts() ) : the_post(); ?>
				<h1 class="mb-5 text-2xl font-bold text-slate-900 dark:text-white"><?php the_title(); ?></h1>
				<div class="nh-prose"><?php the_content(); ?></div>
				<?php edit_post_link( __( '编辑', 'i_theme' ), '<span class="mt-4 inline-block text-sm">', '</span>' ); ?>
			<?php endwhile; ?>
		</article>

		<section class="rounded-2xl border border-slate-200 bg-white p-6 dark:border-slate-800 dark:bg-slate-900 sm:p-8" aria-labelledby="contribute-title">
			<h2 id="contribute-title" class="mb-6 text-xl font-semibold text-slate-900 dark:text-white"><?php _e( '添加网站', 'i_theme' ); ?></h2>
			<form id="tougao" method="post" class="space-y-5">
				<div>
					<label class="mb-2 block text-sm font-medium text-slate-700 dark:text-slate-300"><?php _e( '网站图标:', 'i_theme' ); ?></label>
					<input type="hidden" value="" id="tougao_sites_ico" name="tougao_sites_ico">
					<div class="relative inline-flex">
						<label class="upload-control flex h-20 w-20 cursor-pointer items-center justify-center rounded-2xl border border-dashed border-slate-300 bg-slate-50 p-3 hover:border-nav-600 dark:border-slate-700 dark:bg-slate-950">
							<img id="show_sites_ico" class="h-full w-full rounded-xl object-contain" src="<?php echo esc_url( get_theme_file_uri( '/images/add.png' ) ); ?>" alt="<?php esc_attr_e( '网站图标', 'i_theme' ); ?>">
							<input type="file" id="upload_sites_ico" class="sr-only" data-type="sites_ico" accept="image/*" onchange="uploadImg(this)">
						</label>
						<button type="button" id="remove_sites_ico" class="remove absolute -right-2 -top-2 hidden h-7 w-7 rounded-full bg-slate-800 text-white" data-id="" data-type="sites_ico" aria-label="<?php esc_attr_e( '删除图片', 'i_theme' ); ?>"><i class="fa fa-times" aria-hidden="true"></i></button>
					</div>
				</div>

				<div class="grid gap-5 sm:grid-cols-2">
					<label class="text-sm font-medium text-slate-700 dark:text-slate-300"><?php _e( '网站名称', 'i_theme' ); ?> *<input type="text" class="nh-input mt-2" id="tougao_title" name="tougao_title" maxlength="30" required></label>
					<label class="text-sm font-medium text-slate-700 dark:text-slate-300"><?php _e( '网站链接', 'i_theme' ); ?><input type="url" class="nh-input mt-2" id="tougao_sites_link" name="tougao_sites_link" placeholder="https://"></label>
					<label class="text-sm font-medium text-slate-700 dark:text-slate-300"><?php _e( '网站描叙', 'i_theme' ); ?> *<input type="text" class="nh-input mt-2" id="tougao_sites_sescribe" name="tougao_sites_sescribe" maxlength="50" required></label>
					<label class="text-sm font-medium text-slate-700 dark:text-slate-300"><?php _e( '选择分类', 'i_theme' ); ?> *
						<?php wp_dropdown_categories( array( 'show_option_all' => __( '选择分类', 'i_theme' ), 'hide_empty' => 0, 'id' => 'tougaocategorg', 'taxonomy' => 'favorites', 'name' => 'tougao_cat', 'class' => 'nh-input mt-2', 'hierarchical' => 1 ) ); ?>
					</label>
				</div>

				<div>
					<label class="mb-2 block text-sm font-medium text-slate-700 dark:text-slate-300"><?php _e( '公众号二维码:', 'i_theme' ); ?></label>
					<input type="hidden" value="" id="tougao_wechat_qr" name="tougao_wechat_qr">
					<div class="relative inline-flex">
						<label class="upload-control flex h-32 w-32 cursor-pointer items-center justify-center rounded-2xl border border-dashed border-slate-300 bg-slate-50 p-3 hover:border-nav-600 dark:border-slate-700 dark:bg-slate-950">
							<img id="show_wechat_qr" class="h-full w-full rounded-xl object-contain" src="<?php echo esc_url( get_theme_file_uri( '/images/add.png' ) ); ?>" alt="<?php esc_attr_e( '公众号二维码', 'i_theme' ); ?>">
							<input type="file" id="upload_wechat_qr" class="sr-only" data-type="wechat_qr" accept="image/*" onchange="uploadImg(this)">
						</label>
						<button type="button" id="remove_wechat_qr" class="remove absolute -right-2 -top-2 hidden h-7 w-7 rounded-full bg-slate-800 text-white" data-id="" data-type="wechat_qr" aria-label="<?php esc_attr_e( '删除图片', 'i_theme' ); ?>"><i class="fa fa-times" aria-hidden="true"></i></button>
					</div>
				</div>

				<label class="block text-sm font-medium text-slate-700 dark:text-slate-300"><?php _e( '网站介绍:', 'i_theme' ); ?><textarea class="nh-input mt-2 min-h-36" id="tougao_content" name="tougao_content" rows="6"></textarea></label>

				<div class="flex flex-wrap items-center gap-3 pt-2">
					<label for="inputVeri" class="sr-only"><?php _e( '输入验证码', 'i_theme' ); ?></label>
					<div class="flex items-stretch">
						<input type="text" name="tougao_form" class="nh-input w-32 rounded-r-none" id="inputVeri" maxlength="4" placeholder="<?php esc_attr_e( '验证码', 'i_theme' ); ?>">
						<span id="verification-text" class="inline-flex items-center rounded-r-xl border border-l-0 border-slate-300 bg-slate-100 px-4 font-semibold tracking-widest text-slate-600 dark:border-slate-700 dark:bg-slate-800 dark:text-slate-300">0000</span>
					</div>
					<button id="submit" type="submit" class="nh-button px-7"><?php _e( '提交', 'i_theme' ); ?></button>
				</div>
			</form>
		</section>
	</main>
	<div id="alert_placeholder" class="fixed bottom-5 right-5 z-[100] w-[min(24rem,calc(100vw-2.5rem))]" aria-live="polite"></div>
<script>
var verification = Math.floor(Math.random() * 9000 + 1000);
$('#verification-text').text(verification);

function showAlert(data) {
	var tones = {
		1: 'border-emerald-200 bg-emerald-50 text-emerald-800',
		2: 'border-sky-200 bg-sky-50 text-sky-800',
		3: 'border-amber-200 bg-amber-50 text-amber-800',
		4: 'border-rose-200 bg-rose-50 text-rose-800'
	};
	var icons = { 1: 'fa-check-circle', 2: 'fa-comment', 3: 'fa-exclamation-circle', 4: 'fa-meh-o' };
	var $alert = $('<div>', { 'class': 'alert-body mb-2 flex items-center gap-3 rounded-xl border px-4 py-3 text-sm shadow-lg ' + (tones[data.status] || tones[3]) });
	$alert.append($('<i>', { 'class': 'fa ' + (icons[data.status] || icons[3]) }), $('<span>').text(data.msg));
	$('#alert_placeholder').append($alert);
	$alert.hide().fadeIn(150).delay(3000).fadeOut(200, function () { $(this).remove(); });
}

$('#tougao').submit(function () {
	if ($('#inputVeri').val() != verification) {
		showAlert({ status: 3, msg: '<?php echo esc_js( __( '验证码错误！', 'i_theme' ) ); ?>' });
		return false;
	}
	$.ajax({ url: theme.ajaxurl, type: 'POST', dataType: 'json', data: $(this).serialize() + '&action=contribute_post' })
		.done(function (result) {
			if (result.status == 1) {
				verification = Math.floor(Math.random() * 9000 + 1000);
				$('#verification-text').text(verification);
			}
			showAlert(result);
		})
		.fail(function () { showAlert({ status: 3, msg: '<?php echo esc_js( __( '网络连接错误！', 'i_theme' ) ); ?>' }); });
	return false;
});

function uploadImg(file) {
	var doc_id = file.getAttribute('data-type');
	if (!file.files || !file.files[0]) {
		showAlert({ status: 2, msg: '<?php echo esc_js( __( '请选择文件！', 'i_theme' ) ); ?>' });
		return false;
	}
	if (!/\.(jpg|jpeg|png)$/i.test(file.files[0].name)) {
		showAlert({ status: 3, msg: '<?php echo esc_js( __( '图片类型只能是jpeg,jpg,png！', 'i_theme' ) ); ?>' });
		return false;
	}
	if (file.files[0].size > 128000) {
		showAlert({ status: 3, msg: '<?php echo esc_js( __( '图片大小不能超过128kb', 'i_theme' ) ); ?>' });
		return false;
	}
	var formData = new FormData();
	formData.append('files', file.files[0]);
	formData.append('action', 'img_upload');
	$.ajax({ url: theme.ajaxurl, type: 'POST', data: formData, dataType: 'json', cache: false, processData: false, contentType: false })
		.done(function (result) {
			showAlert(result);
			if (result.status == 1) {
				$('#show_' + doc_id).attr('src', result.data.src);
				$('#tougao_' + doc_id).val(result.data.src);
				$('#remove_' + doc_id).data('id', result.data.id).show();
				$(file).prop('disabled', true).closest('.upload-control').addClass('opacity-50');
			}
		})
		.fail(function () { showAlert({ status: 3, msg: '<?php echo esc_js( __( '网络连接错误！', 'i_theme' ) ); ?>' }); });
}

$('.remove').click(function () {
	if (!confirm('<?php echo esc_js( __( '确定要删除图片吗?', 'i_theme' ) ); ?>')) return false;
	var doc_id = $(this).data('type');
	$.ajax({ url: theme.ajaxurl, type: 'POST', dataType: 'json', data: { action: 'img_remove', id: $(this).data('id') } })
		.done(function (result) {
			showAlert(result);
			if (result.status == 1) {
				$('#show_' + doc_id).attr('src', theme.addico);
				$('#tougao_' + doc_id).val('');
				$('#remove_' + doc_id).data('id', '').hide();
				$('#upload_' + doc_id).prop('disabled', false).val('').closest('.upload-control').removeClass('opacity-50');
			}
		})
		.fail(function () { showAlert({ status: 3, msg: '<?php echo esc_js( __( '网络连接错误！', 'i_theme' ) ); ?>' }); });
});
</script>
<?php get_footer(); ?>
