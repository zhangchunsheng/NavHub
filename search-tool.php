<?php
$search_groups = array(
	'常用' => array(
		array( 'type-baidu', '百度', 'https://www.baidu.com/s?wd=', '百度一下' ),
		array( 'type-google', 'Google', 'https://www.google.com/search?q=', '谷歌两下' ),
		array( 'type-zhannei', '站内', home_url( '/?s=' ), '站内搜索' ),
		array( 'type-bing-home', 'Bing', 'https://cn.bing.com/search?q=', '微软 Bing 搜索' ),
	),
	'搜索' => array(
		array( 'type-baidu-more', '百度', 'https://www.baidu.com/s?wd=', '百度一下' ),
		array( 'type-360', '360 好搜', 'https://www.so.com/s?q=', '360 好搜' ),
		array( 'type-sogou', '搜狗', 'https://www.sogou.com/web?query=', '搜狗' ),
		array( 'type-sm', '神马', 'https://yz.m.sm.cn/s?q=', 'UC 移动端搜索' ),
	),
	'工具' => array(
		array( 'type-br', '权重查询', 'https://rank.chinaz.com/all/', '请输入网址（不带 http://）' ),
		array( 'type-icp', '备案查询', 'https://icp.aizhan.com/', '请输入网址（不带 http://）' ),
		array( 'type-ping', 'PING 检测', 'https://ping.chinaz.com/', '请输入网址（不带 http://）' ),
		array( 'type-ciku', '关键词挖掘', 'https://www.ciku5.com/?q=', '请输入关键词' ),
	),
	'社区' => array(
		array( 'type-zhihu', '知乎', 'https://www.zhihu.com/search?type=content&q=', '知乎' ),
		array( 'type-wechat', '微信', 'https://weixin.sogou.com/weixin?type=2&query=', '微信' ),
		array( 'type-weibo', '微博', 'https://s.weibo.com/weibo/', '微博' ),
		array( 'type-douban', '豆瓣', 'https://www.douban.com/search?q=', '豆瓣' ),
	),
	'生活' => array(
		array( 'type-taobao', '淘宝', 'https://s.taobao.com/search?q=', '淘宝' ),
		array( 'type-jd', '京东', 'https://search.jd.com/Search?keyword=', '京东' ),
		array( 'type-12306', '12306', 'https://www.12306.cn/?', '12306' ),
		array( 'type-kuaidi', '快递 100', 'https://www.kuaidi100.com/?', '快递 100' ),
	),
	'求职' => array(
		array( 'type-zhaopin', '智联招聘', 'https://sou.zhaopin.com/jobs/searchresult.ashx?kw=', '智联招聘' ),
		array( 'type-51job', '前程无忧', 'https://search.51job.com/?', '前程无忧' ),
		array( 'type-lagou', '拉勾', 'https://www.lagou.com/jobs/list_', '拉勾' ),
		array( 'type-liepin', '猎聘', 'https://www.liepin.com/zhaopin/?key=', '猎聘' ),
	),
);
$group_letters = array( 'a', 'b', 'c', 'd', 'e', 'f' );
?>
<div id="search" class="s-search rounded-2xl border border-slate-200 bg-white p-5 shadow-hero dark:border-slate-800 dark:bg-slate-900 sm:p-6">
	<div id="search-list" class="relative mb-3">
		<div class="s-type absolute left-0 top-0 z-20 h-8 w-20">
			<span class="block h-8 w-20" aria-hidden="true"></span>
			<div class="s-type-list absolute left-0 top-10 w-24 rounded-xl border border-slate-200 bg-white p-2 shadow-xl dark:border-slate-700 dark:bg-slate-800">
				<?php foreach ( $search_groups as $group_name => $search_engines ) : ?>
					<label class="block cursor-pointer rounded-lg px-3 py-2 text-center text-sm text-slate-500 hover:bg-slate-100 dark:text-slate-300 dark:hover:bg-slate-700"><?php echo esc_html( $group_name ); ?></label>
				<?php endforeach; ?>
			</div>
		</div>
		<?php $group_index = 0; ?>
		<?php foreach ( $search_groups as $group_name => $search_engines ) : ?>
			<div class="search-group group-<?php echo esc_attr( $group_letters[ $group_index ] . ( 0 === $group_index ? ' s-current' : '' ) ); ?>">
				<span class="type-text absolute left-0 top-0 flex h-8 w-20 items-center pl-2 text-sm text-slate-500 dark:text-slate-400"><?php echo esc_html( $group_name ); ?><i class="fa fa-angle-right ml-3" aria-hidden="true"></i></span>
				<ul class="search-type flex min-w-0 list-none items-center overflow-x-auto pl-20">
					<?php foreach ( $search_engines as $engine_index => $engine ) : ?>
					<li class="shrink-0">
						<input hidden type="radio" name="type" id="<?php echo esc_attr( $engine[0] ); ?>" value="<?php echo esc_attr( $engine[2] ); ?>" data-placeholder="<?php echo esc_attr( $engine[3] ); ?>" <?php checked( 0 === $group_index && 0 === $engine_index ); ?>>
						<label for="<?php echo esc_attr( $engine[0] ); ?>" class="block cursor-pointer rounded-lg px-3 py-1.5 text-sm text-slate-500 dark:text-slate-400"><?php echo esc_html( $engine[1] ); ?></label>
					</li>
					<?php endforeach; ?>
				</ul>
			</div>
			<?php $group_index++; ?>
		<?php endforeach; ?>
	</div>
	<form action="<?php echo esc_attr( home_url( '/?s=' ) ); ?>" method="get" target="_blank" id="super-search-fm" class="relative">
		<input type="text" id="search-text" class="h-14 w-full rounded-xl border border-slate-200 bg-slate-50 pl-4 pr-16 text-[15px] text-slate-800 outline-none placeholder:text-slate-400 focus:border-nav-600 focus:bg-white focus:ring-4 focus:ring-nav-50 dark:border-slate-700 dark:bg-slate-950 dark:text-slate-200 dark:focus:bg-slate-950 dark:focus:ring-nav-900/50" placeholder="<?php esc_attr_e( '输入关键字搜索', 'i_theme' ); ?>" aria-label="<?php esc_attr_e( '输入关键字搜索', 'i_theme' ); ?>">
		<button type="submit" class="absolute right-2 top-2 inline-flex h-10 w-10 items-center justify-center rounded-xl bg-nav-600 text-white hover:bg-nav-700" aria-label="<?php esc_attr_e( '搜索', 'i_theme' ); ?>"><i class="fa fa-search" aria-hidden="true"></i></button>
	</form>
	<div class="hidden"><input type="checkbox" id="set-search-blank" checked></div>
</div>
<script>
(function () {
	var form = document.getElementById('super-search-fm');
	var text = document.getElementById('search-text');
	var newWindowToggle = document.getElementById('set-search-blank');
	var inputs = Array.prototype.slice.call(document.querySelectorAll('input[name="type"]'));
	var groups = Array.prototype.slice.call(document.querySelectorAll('.search-group'));
	if (!form || !text || !inputs.length) return;

	function readPreference(key) {
		try { return window.localStorage.getItem(key); } catch (error) { return null; }
	}
	function savePreference(key, value) {
		try { window.localStorage.setItem(key, value); } catch (error) {}
	}
	function selectEngine(input, persist) {
		selected = input;
		inputs.forEach(function (item) { item.checked = item === input; });
		groups.forEach(function (group) { group.classList.remove('s-current'); });
		var group = input.closest('.search-group');
		if (group) group.classList.add('s-current');
		form.action = input.value;
		text.placeholder = input.getAttribute('data-placeholder') || '';
		if (persist) savePreference('superSearchtype', input.value);
	}
	function opensInNewWindow() {
		var saved = readPreference('superSearchnewWindow');
		return saved === null ? true : saved === '1';
	}

	var savedValue = readPreference('superSearchtype');
	var selected = inputs.find(function (input) { return input.value === savedValue; }) || inputs[0];
	selectEngine(selected, false);
	newWindowToggle.checked = opensInNewWindow();
	form.target = newWindowToggle.checked ? '_blank' : '_self';

	inputs.forEach(function (input) {
		input.addEventListener('change', function () { selectEngine(input, true); });
	});
	newWindowToggle.addEventListener('change', function () {
		savePreference('superSearchnewWindow', newWindowToggle.checked ? '1' : '-1');
		form.target = newWindowToggle.checked ? '_blank' : '_self';
	});
	form.addEventListener('submit', function (event) {
		event.preventDefault();
		var query = text.value.trim();
		if (!query) { text.focus(); return; }
		var destination = selected.value + encodeURIComponent(query);
		if (newWindowToggle.checked) {
			window.open(destination, '_blank', 'noopener');
		} else {
			window.location.href = destination;
		}
	});
})();
</script>
