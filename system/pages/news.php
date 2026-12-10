	<?php
	if($config['banner_status'] == true){
	?>
	<div class="modal fade" id="BannerModal" tabindex="-1" aria-labelledby="BannerModalLabel" aria-hidden="true">
	  <div class="modal-dialog">
		<div class="modal-content" style="background: none; border: none; border-radius: 0.3rem;">
		  <div class="modal-body">
			  <a href="http://<?php echo $config['banner_link'] ?>">
				<img src="<?php echo $template_path; ?>/images/carousel/<?php echo $config['banner_image'] ?>" style="width: 100%;">
			  </a>
		  </div>
		</div>
	  </div>
	</div>
	<script type="text/javascript">
	$(document).ready(function(){
		$("#BannerModal").modal('show');
	});
	</script>
	<?php } ?>
	<?php
	/**
	 * News
	 *
	 * @package   MyAAC
	 * @author    Gesior <jerzyskalski@wp.pl>
	 * @author    Slawkens <slawkens@gmail.com>
	 * @copyright 2023 MyAAC
	 */
	defined('MYAAC') or die('Direct access not allowed!');

	require_once LIBS . 'forum.php';
	require_once LIBS . 'news.php';

	if(isset($_GET['archive']))
	{
		$title = 'News Archive';

		$categories = array();
		foreach($db->query('SELECT id, name, icon_id FROM ' . TABLE_PREFIX . 'news_categories WHERE hidden != 1') as $cat)
		{
			$categories[$cat['id']] = array(
				'name' => $cat['name'],
				'icon_id' => $cat['icon_id']
			);
		}

		// display big news by id
		if(isset($_GET['id']))
		{
			$field_name = 'date';
			if($_REQUEST['id'] < 100000)
				$field_name = 'id';

			$news = $db->query('SELECT * FROM `'.TABLE_PREFIX . 'news` WHERE `hidden` != 1 AND `' . $field_name . '` = ' . (int)$_REQUEST['id']  . '');
			if($news->rowCount() == 1)
			{
				$news = $news->fetch();
				$author = '';
				$query = $db->query('SELECT `name` FROM `players` WHERE id = ' . $db->quote($news['player_id']) . ' LIMIT 1;');
				if($query->rowCount() > 0) {
					$query = $query->fetch();
					$author = $query['name'];
				}

				$content_ = $news['body'];
				$firstLetter = '';
				if($content_[0] != '<')
				{
					$tmp = $template_path.'/images/letters/' . $content_[0] . '.gif';
					if(file_exists($tmp)) {
						$firstLetter = '<img src="' . $tmp . '" alt="' . $content_[0] . '" border="0" align="bottom">';
						$content_ = $firstLetter . substr($content_, 1);
					}
				}

				$twig->display('news.html.twig', array(
					'title' => stripslashes($news['title']),
					'content' => $content_,
					'date' => $news['date'],
					'icon' => $categories[$news['category']]['icon_id'],
					'author' => $config['news_author'] ? $author : '',
					'comments' => $news['comments'] != 0 ? getForumThreadLink($news['comments']) : null,
					'news_date_format' => $config['news_date_format']
				));
			}
			else
				echo "This news doesn't exist or is hidden.<br/>";

			$twig->display('news.back_button.html.twig');
			return;
		}
		?>

		<?php

		$newses = array();
		$news_DB = $db->query('SELECT * FROM '.$db->tableName(TABLE_PREFIX . 'news').' WHERE `type` = 1 AND `hidden` != 1 ORDER BY `date` DESC');
		foreach($news_DB as $news)
		{
			$newses[] = array(
				'link' => getLink('news') . '/archive/' . $news['id'],
				'icon_id' => $categories[$news['category']]['icon_id'],
				'title' => stripslashes($news['title']),
				'date' => $news['date']
			);
		}

		$twig->display('news.archive.html.twig', array(
			'newses' => $newses
		));

		return;
	}

	header('X-XSS-Protection: 0');
	$title = 'Latest News';

	$cache = Cache::getInstance();
	$canEdit = hasFlag(FLAG_CONTENT_NEWS) || superAdmin();

	$news_cached = false;
	if($cache->enabled())
		$news_cached = News::getCached(NEWS);

	if(!$news_cached)
	{
		$categories = array();
		foreach($db->query('SELECT `id`, `name`, `icon_id` FROM `' . TABLE_PREFIX . 'news_categories` WHERE `hidden` != 1') as $cat)
		{
			$categories[$cat['id']] = array(
				'name' => $cat['name'],
				'icon_id' => $cat['icon_id']
			);
		}

		$tickers_db = $db->query('SELECT * FROM `' . TABLE_PREFIX . 'news` WHERE `type` = ' . TICKER .($canEdit ? '' : ' AND `hidden` != 1') .' ORDER BY `date` DESC LIMIT ' . $config['news_ticker_limit']);
		$tickers_content = '';
		if($tickers_db->rowCount() > 0)
		{
			$tickers = $tickers_db->fetchAll();
			foreach($tickers as &$ticker) {
				$ticker['icon'] = $categories[$ticker['category']]['icon_id'];
				$ticker['body_short'] = short_text(strip_tags($ticker['body']), 100);
			}

			$tickers_content = $twig->render('news.tickers.html.twig', array(
				'tickers' => $tickers,
				'canEdit' => $canEdit
			));
		}

		if($cache->enabled() && !$canEdit)
			$cache->set('news_' . $template_name . '_' . TICKER, $tickers_content, 60 * 60);

		$featured_article_db =$db->query('SELECT `id`, `title`, `article_text`, `article_image`, `hidden` FROM `' . TABLE_PREFIX . 'news` WHERE `type` = ' . ARTICLE . ($canEdit ? '' : ' AND `hidden` != 1') .' ORDER BY `date` DESC LIMIT 1');
		$article = '';
		if($featured_article_db->rowCount() > 0) {
			$article = $featured_article_db->fetch();

			$featured_article = '';
			if($twig->getLoader()->exists('news.featured_article.html.twig')) {
				$featured_article = $twig->render('news.featured_article.html.twig', array(
					'article' => array(
						'id' => $article['id'],
						'title' => $article['title'],
						'text' => $article['article_text'],
						'image' => $article['article_image'],
						'hidden' => $article['hidden'],
						'read_more'=> getLink('news/archive/') . $article['id']
					),
					'canEdit' => $canEdit
				));
			}

			if($cache->enabled() && !$canEdit)
				$cache->set('news_' . $template_name . '_' . ARTICLE, $featured_article, 60 * 60);
		}
	}
	else {
		$tickers_content = News::getCached(TICKER);
		$featured_article = News::getCached(ARTICLE);
	}

	if(!$news_cached)
	{
		ob_start();
		$newses = $db->query('SELECT * FROM ' . $db->tableName(TABLE_PREFIX . 'news') . ' WHERE type = ' . NEWS . ($canEdit ? '' : ' AND hidden != 1') . ' ORDER BY date' . ' DESC LIMIT ' . $config['news_limit']);
		if($newses->rowCount() > 0)
		{
			foreach($newses as $news)
			{
				$author = '';
				$query = $db->query('SELECT `name` FROM `players` WHERE id = ' . $db->quote($news['player_id']) . ' LIMIT 1');
				if($query->rowCount() > 0) {
					$query = $query->fetch();
					$author = $query['name'];
				}

				$admin_options = '';
				if($canEdit)
				{
					$admin_options = '<br/><br/><a target="_blank" rel="noopener noreferrer" href="/admin/?p=news&action=edit&id=' . $news['id'] . '" title="Edit">
						<img src="images/edit.png"/>Edit
					</a>
					<a id="delete" target="_blank" rel="noopener noreferrer" href="/admin/?p=news&action=delete&id=' . $news['id'] . '" onclick="return confirm(\'Are you sure?\');" title="Delete">
						<img src="images/del.png"/>Delete
					</a>
					<a target="_blank" rel="noopener noreferrer" href="/admin/?p=news&action=hide&id=' . $news['id'] . '" title="' . ($news['hidden'] != 1 ? 'Hide' : 'Show') . '">
						<img src="images/' . ($news['hidden'] != 1 ? 'success' : 'error') . '.png"/>
						' . ($news['hidden'] != 1 ? 'Hide' : 'Show') . '
					</a>';
				}

				$content_ = $news['body'];
				$firstLetter = '';
				if($content_[0] != '<')
				{
					$tmp = $template_path.'/images/letters/' . $content_[0] . '.gif';
					if(file_exists($tmp)) {
						$firstLetter = '<img src="' . $tmp . '" alt="' . $content_[0] . '" border="0" align="bottom">';
						$content_ = $firstLetter . substr($content_, 1);
					}
				}

				$twig->display('news.html.twig', array(
					'id' => $news['id'],
					'title' => stripslashes($news['title']),
					'content' => $content_ . $admin_options,
					'date' => $news['date'],
					'icon' => $categories[$news['category']]['icon_id'],
					'author' => $config['news_author'] ? $author : '',
					'comments' => $news['comments'] != 0 ? getForumThreadLink($news['comments']) : null,
					'news_date_format' => $config['news_date_format'],
					'hidden'=> $news['hidden']
				));
			}
		}

		$tmp_content = ob_get_contents();
		ob_end_clean();

		if($cache->enabled() && !$canEdit)
			$cache->set('news_' . $template_name . '_' . NEWS, $tmp_content, 60 * 60);

		echo $tmp_content;
	}
	else
		echo $news_cached;

	// EPIC WELCOME SECTION - Show before news
	$welcome_content = '
	<style>
	.welcome-section { 
		background: linear-gradient(135deg, rgba(139, 0, 0, 0.3) 0%, rgba(0, 0, 0, 0.5) 50%, rgba(139, 0, 0, 0.3) 100%);
		border: 2px solid rgba(255, 215, 0, 0.6);
		border-radius: 10px;
		padding: 30px;
		margin: 20px 0;
		box-shadow: 0 0 30px rgba(255, 0, 0, 0.5), inset 0 0 20px rgba(0, 0, 0, 0.5);
	}
	.welcome-title {
		font-size: 36px;
		color: #ffd700;
		text-align: center;
		text-shadow: 3px 3px 0px rgba(0, 0, 0, 0.9), 0 0 20px rgba(255, 215, 0, 0.8), 0 0 40px rgba(255, 0, 0, 0.6);
		margin-bottom: 20px;
		font-family: "Cinzel", "MedievalSharp", serif;
		letter-spacing: 3px;
	}
	.welcome-subtitle {
		font-size: 20px;
		color: #ffffff;
		text-align: center;
		margin-bottom: 30px;
		text-shadow: 2px 2px 4px rgba(0, 0, 0, 0.8);
	}
	.features-grid {
		display: grid;
		grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
		gap: 20px;
		margin: 30px 0;
	}
	.feature-box {
		background: rgba(10, 0, 0, 0.8);
		border: 1px solid rgba(255, 215, 0, 0.4);
		border-radius: 8px;
		padding: 20px;
		text-align: center;
		transition: transform 0.3s, box-shadow 0.3s;
	}
	.feature-box:hover {
		transform: translateY(-5px);
		box-shadow: 0 5px 20px rgba(255, 215, 0, 0.6);
		border-color: rgba(255, 215, 0, 0.8);
	}
	.feature-icon {
		font-size: 48px;
		margin-bottom: 10px;
	}
	.feature-title {
		color: #ffd700;
		font-size: 18px;
		font-weight: bold;
		margin: 10px 0;
	}
	.feature-text {
		color: #ffffff;
		font-size: 14px;
		line-height: 1.6;
	}
	.stats-row {
		display: flex;
		justify-content: space-around;
		flex-wrap: wrap;
		margin: 30px 0;
		padding: 20px;
		background: rgba(0, 0, 0, 0.5);
		border-radius: 8px;
	}
	.stat-item {
		text-align: center;
		margin: 10px;
	}
	.stat-number {
		font-size: 32px;
		color: #ffd700;
		font-weight: bold;
		text-shadow: 0 0 10px rgba(255, 215, 0, 0.8);
	}
	.stat-label {
		color: #ffffff;
		font-size: 14px;
		margin-top: 5px;
	}
	.quick-links {
		display: flex;
		justify-content: center;
		flex-wrap: wrap;
		gap: 15px;
		margin: 30px 0;
	}
	.quick-link-btn {
		background: linear-gradient(135deg, rgba(139, 0, 0, 0.8) 0%, rgba(255, 0, 0, 0.6) 100%);
		border: 2px solid rgba(255, 215, 0, 0.6);
		color: #ffd700;
		padding: 12px 24px;
		border-radius: 5px;
		text-decoration: none;
		font-weight: bold;
		transition: all 0.3s;
		text-shadow: 1px 1px 2px rgba(0, 0, 0, 0.8);
	}
	.quick-link-btn:hover {
		background: linear-gradient(135deg, rgba(255, 0, 0, 0.8) 0%, rgba(139, 0, 0, 0.8) 100%);
		box-shadow: 0 0 15px rgba(255, 215, 0, 0.8);
		transform: scale(1.05);
		color: #ffffff;
	}
	.item-showcase {
		display: flex;
		justify-content: center;
		align-items: center;
		gap: 15px;
		flex-wrap: wrap;
		margin: 20px 0;
		padding: 15px;
		background: rgba(0, 0, 0, 0.4);
		border-radius: 8px;
	}
	.showcase-item {
		text-align: center;
	}
	.showcase-item img {
		max-width: 64px;
		height: auto;
		filter: drop-shadow(0 0 5px rgba(255, 215, 0, 0.6));
		transition: transform 0.3s;
	}
	.showcase-item:hover img {
		transform: scale(1.2);
	}
	.showcase-item-name {
		color: #ffd700;
		font-size: 12px;
		margin-top: 5px;
	}
	.epic-star {
		display: inline-block;
		color: #ffd700;
		font-size: 0.9em;
		margin-right: 8px;
		text-shadow: 0 0 8px rgba(255, 215, 0, 0.9);
		vertical-align: middle;
	}
	.epic-star:before {
		content: "\272F";
	}
	.countdown-section {
		background: linear-gradient(135deg, rgba(0, 0, 0, 0.8) 0%, rgba(139, 0, 0, 0.6) 100%);
		border: 2px solid rgba(255, 215, 0, 0.7);
		border-radius: 10px;
		padding: 30px;
		margin: 30px 0;
		text-align: center;
		box-shadow: 0 0 30px rgba(255, 215, 0, 0.5), inset 0 0 20px rgba(0, 0, 0, 0.5);
	}
	.countdown-title {
		font-size: 24px;
		color: #ffd700;
		font-weight: bold;
		margin-bottom: 20px;
		text-shadow: 2px 2px 4px rgba(0, 0, 0, 0.9), 0 0 15px rgba(255, 215, 0, 0.8);
	}
	.countdown-container {
		display: flex;
		justify-content: center;
		gap: 15px;
		flex-wrap: wrap;
		margin: 20px 0;
	}
	.countdown-box {
		background: rgba(0, 0, 0, 0.7);
		border: 2px solid rgba(255, 215, 0, 0.6);
		border-radius: 8px;
		padding: 20px;
		min-width: 100px;
		box-shadow: 0 0 15px rgba(255, 215, 0, 0.4);
	}
	.countdown-number {
		font-size: 42px;
		font-weight: bold;
		color: #ffffff;
		text-shadow: 0 0 10px rgba(255, 255, 255, 0.8);
		line-height: 1;
		margin-bottom: 8px;
	}
	.countdown-label {
		font-size: 14px;
		color: #ffd700;
		text-transform: uppercase;
		letter-spacing: 1px;
		text-shadow: 1px 1px 2px rgba(0, 0, 0, 0.8);
	}
	.create-account-btn {
		background: linear-gradient(135deg, rgba(255, 215, 0, 0.9) 0%, rgba(255, 200, 0, 0.9) 100%);
		border: 2px solid rgba(255, 215, 0, 1);
		color: #000000;
		padding: 15px 40px;
		border-radius: 8px;
		font-size: 18px;
		font-weight: bold;
		text-decoration: none;
		display: inline-block;
		margin-top: 25px;
		box-shadow: 0 0 20px rgba(255, 215, 0, 0.6);
		transition: all 0.3s;
		text-transform: uppercase;
		letter-spacing: 1px;
	}
	.create-account-btn:hover {
		background: linear-gradient(135deg, rgba(255, 255, 0, 1) 0%, rgba(255, 215, 0, 1) 100%);
		box-shadow: 0 0 30px rgba(255, 215, 0, 0.9);
		transform: scale(1.05);
		color: #000000;
		text-decoration: none;
	}
	/* Efectos especiales de apertura oficial */
	.opening-event-banner {
		display: none;
		position: fixed;
		top: 0;
		left: 0;
		width: 100%;
		z-index: 10000;
		background: linear-gradient(135deg, rgba(255, 0, 0, 0.95) 0%, rgba(255, 215, 0, 0.95) 50%, rgba(255, 0, 0, 0.95) 100%);
		border-bottom: 4px solid #ffd700;
		padding: 20px;
		text-align: center;
		box-shadow: 0 0 50px rgba(255, 215, 0, 0.8);
		animation: bannerPulse 2s ease-in-out infinite;
	}
	.opening-event-banner.active {
		display: block;
	}
	.opening-event-banner h2 {
		color: #000000;
		font-size: 32px;
		font-weight: bold;
		text-shadow: 2px 2px 4px rgba(255, 255, 255, 0.8);
		margin: 0;
		animation: textShine 1.5s ease-in-out infinite;
	}
	.opening-event-banner p {
		color: #000000;
		font-size: 18px;
		font-weight: bold;
		margin: 10px 0 0 0;
		text-shadow: 1px 1px 2px rgba(255, 255, 255, 0.6);
	}
	@keyframes bannerPulse {
		0%, 100% {
			box-shadow: 0 0 50px rgba(255, 215, 0, 0.8);
		}
		50% {
			box-shadow: 0 0 80px rgba(255, 215, 0, 1), 0 0 120px rgba(255, 0, 0, 0.6);
		}
	}
	@keyframes textShine {
		0%, 100% {
			text-shadow: 2px 2px 4px rgba(255, 255, 255, 0.8);
		}
		50% {
			text-shadow: 2px 2px 4px rgba(255, 255, 255, 0.8), 0 0 20px rgba(255, 255, 255, 1);
		}
	}
	.countdown-section.opening-active {
		border: 3px solid rgba(255, 215, 0, 1);
		box-shadow: 0 0 40px rgba(255, 215, 0, 0.8), inset 0 0 30px rgba(255, 215, 0, 0.3);
		animation: sectionGlow 2s ease-in-out infinite;
	}
	@keyframes sectionGlow {
		0%, 100% {
			box-shadow: 0 0 40px rgba(255, 215, 0, 0.8), inset 0 0 30px rgba(255, 215, 0, 0.3);
		}
		50% {
			box-shadow: 0 0 60px rgba(255, 215, 0, 1), 0 0 100px rgba(255, 0, 0, 0.5), inset 0 0 40px rgba(255, 215, 0, 0.5);
		}
	}
	.countdown-box.opening-active {
		background: rgba(255, 215, 0, 0.2);
		border: 2px solid rgba(255, 215, 0, 1);
		animation: boxPulse 1.5s ease-in-out infinite;
	}
	@keyframes boxPulse {
		0%, 100% {
			transform: scale(1);
			box-shadow: 0 0 15px rgba(255, 215, 0, 0.4);
		}
		50% {
			transform: scale(1.05);
			box-shadow: 0 0 25px rgba(255, 215, 0, 0.8);
		}
	}
	.fireworks-container {
		position: fixed;
		top: 0;
		left: 0;
		width: 100%;
		height: 100%;
		pointer-events: none;
		z-index: 9999;
		display: none;
	}
	.fireworks-container.active {
		display: block;
	}
	.firework {
		position: absolute;
		width: 4px;
		height: 4px;
		border-radius: 50%;
		animation: fireworkExplode 1s ease-out forwards;
	}
	@keyframes fireworkExplode {
		0% {
			opacity: 1;
			transform: scale(1);
		}
		100% {
			opacity: 0;
			transform: scale(0);
		}
	}
	</style>

	<div class="welcome-section">
		<!-- Banner de Apertura Oficial -->
		<div class="opening-event-banner" id="opening-banner">
			<h2><span class="glyphicon glyphicon-star"></span> APERTURA OFICIAL 100%! <span class="glyphicon glyphicon-star"></span></h2>
			<p>Reset de cuentas completado y servidor mejorado al 100%. Unete ahora y se parte de la leyenda!</p>
		</div>
		
		<!-- Contenedor de fuegos artificiales -->
		<div class="fireworks-container" id="fireworks-container"></div>
		
		<div class="welcome-title">
			<div style="margin-bottom: 10px;"><span class="glyphicon glyphicon-fire"></span> WELCOME TO: <span class="glyphicon glyphicon-fire"></span></div>
			<div style="margin-bottom: 20px;">THALORIA-GLOBAL</div>
		</div>
		<div class="welcome-subtitle">New Season - The Most Epic Tibia Server Experience Awaits You!</div>
		
		<div class="countdown-section" id="countdown-section">
			<div class="countdown-title" id="countdown-title">Apertura OFICIAL: Sábado 03/01/2026 5:30 PM - Reset de Cuentas y Mejoras Completadas</div>
			<div class="countdown-container">
				<div class="countdown-box">
					<div class="countdown-number" id="days">00</div>
					<div class="countdown-label" id="label-days">Days</div>
				</div>
				<div class="countdown-box">
					<div class="countdown-number" id="hours">00</div>
					<div class="countdown-label" id="label-hours">Hours</div>
				</div>
				<div class="countdown-box">
					<div class="countdown-number" id="minutes">00</div>
					<div class="countdown-label" id="label-minutes">Minutes</div>
				</div>
				<div class="countdown-box">
					<div class="countdown-number" id="seconds">00</div>
					<div class="countdown-label" id="label-seconds">Seconds</div>
				</div>
			</div>
			<a href="?subtopic=createaccount" class="create-account-btn">CREATE ACCOUNT</a>
		</div>
		
		<div class="stats-row">
			<div class="stat-item">
				<div class="stat-number">' . ($status['online'] ? $status['players'] : '0') . '</div>
				<div class="stat-label">Players Online</div>
			</div>
			<div class="stat-item">
				<div class="stat-number">24/7</div>
				<div class="stat-label">Server Uptime</div>
			</div>
			<div class="stat-item">
				<div class="stat-number">100+</div>
				<div class="stat-label">Hunting Zones</div>
			</div>
			<div class="stat-item">
				<div class="stat-number">50+</div>
				<div class="stat-label">Bosses</div>
			</div>
		</div>

		<div class="features-grid">
			<div class="feature-box">
				<div class="feature-icon"><span class="glyphicon glyphicon-star" style="font-size: 48px; color: #ffd700;"></span></div>
				<div class="feature-title"><span class="epic-star"></span> Epic Achievements</div>
				<div class="feature-text">
					<img src="https://thaloriarpg.com/images/items/34109.gif" style="max-width: 32px; vertical-align: middle; margin-right: 5px;">
					<img src="https://thaloriarpg.com/images/items/43895.gif" style="max-width: 32px; vertical-align: middle; margin-right: 5px;">
					<img src="https://thaloriarpg.com/images/items/43865.gif" style="max-width: 32px; vertical-align: middle;">
					<br>Global achievements with epic rewards! Be the first to complete them!
				</div>
			</div>
			
			<div class="feature-box">
				<div class="feature-icon"><span class="glyphicon glyphicon-fire" style="font-size: 48px; color: #ff6b6b;"></span></div>
				<div class="feature-title"><span class="epic-star"></span> AutoBots War Event</div>
				<div class="feature-text">
					Every Friday, Saturday & Sunday! Epic battles in Thais with 50 advanced bots fighting!
				</div>
			</div>
			
			<div class="feature-box">
				<div class="feature-icon"><span class="glyphicon glyphicon-flash" style="font-size: 48px; color: #ffd700;"></span></div>
				<div class="feature-title"><span class="epic-star"></span> Daily Double Events</div>
				<div class="feature-text">
					<strong>14:00-18:00:</strong> Double Skills<br>
					<strong>20:00-22:00:</strong> Double Experience<br>
					<strong>22:30-01:30:</strong> Double Loot
				</div>
			</div>
			
			<div class="feature-box">
				<div class="feature-icon"><span class="glyphicon glyphicon-briefcase" style="font-size: 48px; color: #4ecdc4;"></span></div>
				<div class="feature-title"><span class="epic-star"></span> Advanced Autoloot</div>
				<div class="feature-text">
					<img src="https://thaloriarpg.com/images/items/23721.gif" style="max-width: 32px; vertical-align: middle; margin-right: 5px;">
					Loot Pouch system! Auto-collect items with smart destination management!
				</div>
			</div>
			
			<div class="feature-box">
				<div class="feature-icon"><span class="glyphicon glyphicon-map-marker" style="font-size: 48px; color: #95e1d3;"></span></div>
				<div class="feature-title"><span class="epic-star"></span> Cube Teleport</div>
				<div class="feature-text">
					<img src="https://thaloriarpg.com/images/items/31633.gif" style="max-width: 32px; vertical-align: middle; margin-right: 5px;">
					Instant teleportation to 100+ locations! Cities, bosses, hunting spots!
				</div>
			</div>
			
			<div class="feature-box">
				<div class="feature-icon"><span class="glyphicon glyphicon-shopping-cart" style="font-size: 48px; color: #f38181;"></span></div>
				<div class="feature-title"><span class="epic-star"></span> Thaloria Loot Seller</div>
				<div class="feature-text">
					<img src="https://thaloriarpg.com/images/items/44759.gif" style="max-width: 32px; vertical-align: middle; margin-right: 5px;">
					Massive NPC in Thais Depot! Buy & sell everything! Auto-sell from Loot Pouch!
				</div>
			</div>
			
			<div class="feature-box">
				<div class="feature-icon"><span class="glyphicon glyphicon-flash" style="font-size: 48px; color: #4ecdc4;"></span></div>
				<div class="feature-title"><span class="epic-star"></span> Infinite Potions</div>
				<div class="feature-text">
					<img src="https://thaloriarpg.com/images/items/7643.gif" style="max-width: 32px; vertical-align: middle; margin-right: 5px;">
					Unlock unlimited use for specific potion types! Prices from 750 to 1,750 Tibia Coins per potion type for 30 days!
				</div>
			</div>
			
			<div class="feature-box">
				<div class="feature-icon"><span class="glyphicon glyphicon-time" style="font-size: 48px; color: #ff6b6b;"></span></div>
				<div class="feature-title"><span class="epic-star"></span> Optimized Spawn Times</div>
				<div class="feature-text">
					<strong style="color: #51cf66;">All Monsters:</strong> 60 seconds<br>
					<strong style="color: #ff6b6b;">Mini Bosses:</strong> 4 hours<br>
					<span style="font-size: 12px;">All regular monsters respawn every 60 seconds. Mini bosses respawn every 4 hours!</span>
				</div>
			</div>
		</div>

		<div class="item-showcase">
			<div class="showcase-item">
				<img src="https://thaloriarpg.com/images/items/3043.gif" alt="Crystal Coin">
				<div class="showcase-item-name">Crystal Coins</div>
			</div>
			<div class="showcase-item">
				<img src="https://thaloriarpg.com/images/items/37317.gif" alt="Tibia Coins">
				<div class="showcase-item-name">Tibia Coins</div>
			</div>
			<div class="showcase-item">
				<img src="https://thaloriarpg.com/images/items/34109.gif" alt="Bag You Desire">
				<div class="showcase-item-name">Bag You Desire</div>
			</div>
			<div class="showcase-item">
				<img src="https://thaloriarpg.com/images/items/43895.gif" alt="Bag You Covet">
				<div class="showcase-item-name">Bag You Covet</div>
			</div>
			<div class="showcase-item">
				<img src="https://thaloriarpg.com/images/items/43865.gif" alt="Grand Sanguine">
				<div class="showcase-item-name">Grand Sanguine</div>
			</div>
			<div class="showcase-item">
				<img src="https://thaloriarpg.com/images/items/28714.gif" alt="Falcon">
				<div class="showcase-item-name">Falcon Items</div>
			</div>
		</div>

		<div class="quick-links">
			<a href="?subtopic=achievements" class="quick-link-btn"><span class="glyphicon glyphicon-star"></span> Achievements</a>
			<a href="?subtopic=autobots_war" class="quick-link-btn"><span class="glyphicon glyphicon-fire"></span> AutoBots War</a>
			<a href="?subtopic=autoloot" class="quick-link-btn"><span class="glyphicon glyphicon-briefcase"></span> Autoloot</a>
			<a href="?subtopic=cube_teleport" class="quick-link-btn"><span class="glyphicon glyphicon-map-marker"></span> Teleport</a>
			<a href="?subtopic=tasks" class="quick-link-btn"><span class="glyphicon glyphicon-list-alt"></span> Tasks</a>
			<a href="?subtopic=daily_double_events" class="quick-link-btn"><span class="glyphicon glyphicon-flash"></span> Daily Events</a>
			<a href="?subtopic=loot_seller" class="quick-link-btn"><span class="glyphicon glyphicon-shopping-cart"></span> Loot Seller</a>
			<a href="?subtopic=infinite_potions" class="quick-link-btn"><span class="glyphicon glyphicon-flash"></span> Infinite Potions</a>
			<a href="?subtopic=spawn" class="quick-link-btn"><span class="glyphicon glyphicon-time"></span> Spawn Times</a>
			<a href="?subtopic=stamina" class="quick-link-btn"><span class="glyphicon glyphicon-dashboard"></span> Stamina</a>
			<a href="?subtopic=commands" class="quick-link-btn"><span class="glyphicon glyphicon-comment"></span> Commands</a>
			<a href="?subtopic=marketplace" class="quick-link-btn"><span class="glyphicon glyphicon-gift"></span> Market</a>
		</div>

		<hr style="border-color: rgba(255, 215, 0, 0.3); margin: 40px 0;">

		<div class="infinite-potions-section" style="background: linear-gradient(135deg, rgba(139, 0, 0, 0.4) 0%, rgba(0, 0, 0, 0.6) 50%, rgba(139, 0, 0, 0.4) 100%); border: 3px solid rgba(255, 215, 0, 0.8); border-radius: 10px; padding: 30px; margin: 30px 0; box-shadow: 0 0 30px rgba(255, 215, 0, 0.5), inset 0 0 20px rgba(0, 0, 0, 0.5);">
			<h2 style="color: #ffd700; text-align: center; font-size: 32px; margin-bottom: 20px; text-shadow: 3px 3px 0px rgba(0, 0, 0, 0.9), 0 0 20px rgba(255, 215, 0, 0.8);">
				<span class="glyphicon glyphicon-flash"></span> <span class="epic-star"></span> Infinite Potions System <span class="epic-star"></span>
			</h2>
			<div style="text-align: center; margin-bottom: 25px;">
				<p style="color: #ffffff; font-size: 18px; line-height: 1.8; margin-bottom: 20px;">
					<strong style="color: #ffd700;">Unlock unlimited use for specific potion types for 30 days!</strong> Purchase individual unlocks from the Store and enjoy unlimited use without consuming potions!
				</p>
				<div style="display: flex; justify-content: center; align-items: center; gap: 15px; flex-wrap: wrap; margin: 20px 0;">
					<div style="background: rgba(10, 0, 0, 0.7); border: 1px solid rgba(255, 215, 0, 0.4); border-radius: 6px; padding: 15px; min-width: 180px;">
						<div style="color: #ffd700; font-size: 20px; font-weight: bold; margin-bottom: 5px;">Health/Mana</div>
						<div style="color: #51cf66; font-size: 22px; font-weight: bold;">750 Coins</div>
					</div>
					<div style="background: rgba(10, 0, 0, 0.7); border: 1px solid rgba(255, 215, 0, 0.4); border-radius: 6px; padding: 15px; min-width: 180px;">
						<div style="color: #ffd700; font-size: 20px; font-weight: bold; margin-bottom: 5px;">Strong</div>
						<div style="color: #51cf66; font-size: 22px; font-weight: bold;">1,000 Coins</div>
					</div>
					<div style="background: rgba(10, 0, 0, 0.7); border: 1px solid rgba(255, 215, 0, 0.4); border-radius: 6px; padding: 15px; min-width: 180px;">
						<div style="color: #ffd700; font-size: 20px; font-weight: bold; margin-bottom: 5px;">Great</div>
						<div style="color: #51cf66; font-size: 22px; font-weight: bold;">1,250 Coins</div>
					</div>
					<div style="background: rgba(10, 0, 0, 0.7); border: 1px solid rgba(255, 215, 0, 0.4); border-radius: 6px; padding: 15px; min-width: 180px;">
						<div style="color: #ffd700; font-size: 20px; font-weight: bold; margin-bottom: 5px;">Ultimate</div>
						<div style="color: #51cf66; font-size: 22px; font-weight: bold;">1,500 Coins</div>
					</div>
					<div style="background: rgba(10, 0, 0, 0.7); border: 1px solid rgba(255, 215, 0, 0.4); border-radius: 6px; padding: 15px; min-width: 180px;">
						<div style="color: #ffd700; font-size: 20px; font-weight: bold; margin-bottom: 5px;">Supreme</div>
						<div style="color: #51cf66; font-size: 22px; font-weight: bold;">1,750 Coins</div>
					</div>
				</div>
				<div style="margin-top: 25px;">
					<a href="?subtopic=infinite_potions" class="quick-link-btn" style="font-size: 18px; padding: 15px 35px;">
						<span class="glyphicon glyphicon-info-sign"></span> Learn More About Infinite Potions
					</a>
				</div>
				<p style="color: #d5c3af; font-size: 14px; margin-top: 20px; font-style: italic;">
					Available in Store ? Consumables ? Potions. Only purchasable with Tibia Coins (not transferable coins).
				</p>
			</div>
		</div>

		<div class="spawn-times-section" style="background: linear-gradient(135deg, rgba(139, 0, 0, 0.4) 0%, rgba(0, 0, 0, 0.6) 50%, rgba(139, 0, 0, 0.4) 100%); border: 3px solid rgba(255, 215, 0, 0.8); border-radius: 10px; padding: 30px; margin: 30px 0; box-shadow: 0 0 30px rgba(255, 215, 0, 0.5), inset 0 0 20px rgba(0, 0, 0, 0.5);">
			<h2 style="color: #ffd700; text-align: center; font-size: 32px; margin-bottom: 20px; text-shadow: 3px 3px 0px rgba(0, 0, 0, 0.9), 0 0 20px rgba(255, 215, 0, 0.8);">
				<span class="glyphicon glyphicon-time"></span> <span class="epic-star"></span> Optimized Spawn System <span class="epic-star"></span>
			</h2>
			<div style="text-align: center; margin-bottom: 25px;">
				<p style="color: #ffffff; font-size: 18px; line-height: 1.8; margin-bottom: 20px;">
					<strong style="color: #ffd700;">Balanced respawn times for optimal gameplay!</strong> Regular monsters respawn quickly for continuous hunting, while bosses maintain their exclusivity with strategic respawn times.
				</p>
				<div style="display: flex; justify-content: center; align-items: center; gap: 20px; flex-wrap: wrap; margin: 20px 0;">
					<div style="background: rgba(0, 150, 0, 0.3); border: 2px solid rgba(0, 255, 0, 0.5); border-radius: 8px; padding: 20px; min-width: 220px;">
						<div style="color: #90ee90; font-size: 36px; font-weight: bold; margin-bottom: 10px;">60 Seconds</div>
						<div style="color: #ffd700; font-size: 20px; font-weight: bold; margin-bottom: 10px;">All Monsters</div>
						<div style="color: #ffffff; font-size: 14px;">
							Fast respawn for continuous gameplay<br>
							<strong style="color: #90ee90;">All regular monsters</strong>
						</div>
					</div>
					<div style="background: rgba(150, 0, 0, 0.3); border: 2px solid rgba(255, 0, 0, 0.5); border-radius: 8px; padding: 20px; min-width: 220px;">
						<div style="color: #ff6b6b; font-size: 36px; font-weight: bold; margin-bottom: 10px;">4 Hours</div>
						<div style="color: #ffd700; font-size: 20px; font-weight: bold; margin-bottom: 10px;">Mini Bosses</div>
						<div style="color: #ffffff; font-size: 14px;">
							Strategic respawn for exclusive rewards<br>
							<strong style="color: #ff6b6b;">All mini bosses configured</strong>
						</div>
					</div>
				</div>
				<div style="margin-top: 25px;">
					<a href="?subtopic=spawn" class="quick-link-btn" style="font-size: 18px; padding: 15px 35px;">
						<span class="glyphicon glyphicon-info-sign"></span> View Complete Spawn Information
					</a>
				</div>
				<p style="color: #d5c3af; font-size: 14px; margin-top: 20px; font-style: italic;">
					All regular monsters respawn every 60 seconds. Mini bosses respawn every 4 hours for balanced gameplay!
				</p>
			</div>
		</div>

		<div class="events-calendar-section" style="background: rgba(20, 0, 0, 0.8); border: 2px solid rgba(255, 215, 0, 0.6); border-radius: 8px; padding: 25px; margin: 30px 0;">
			<h2 style="color: #ffd700; text-align: center; font-size: 28px; margin-bottom: 30px; text-shadow: 2px 2px 4px rgba(0, 0, 0, 0.8);">
				<span class="glyphicon glyphicon-calendar"></span> Daily Events Calendar
			</h2>
			
			<div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(280px, 1fr)); gap: 20px; margin: 20px 0;">
				<div style="background: rgba(10, 0, 0, 0.7); border: 1px solid rgba(255, 215, 0, 0.4); border-radius: 6px; padding: 15px;">
					<h3 style="color: #ffd700; font-size: 18px; margin-bottom: 10px;">
						<span class="epic-star"></span><span class="glyphicon glyphicon-flash"></span> Double Skill Event
					</h3>
					<p style="color: #ffffff; font-size: 14px; margin: 5px 0;">
						<strong style="color: #ffd700;">Time:</strong> 14:00 - 18:00 (4 hours)
					</p>
					<p style="color: #ffffff; font-size: 14px; margin: 5px 0;">
						<strong style="color: #ffd700;">Bonus:</strong> 200% Skill Rate
					</p>
					<p style="color: #d5c3af; font-size: 12px; margin-top: 10px;">
						Perfect for training combat skills, magic level, and shield blocking!
					</p>
				</div>

				<div style="background: rgba(10, 0, 0, 0.7); border: 1px solid rgba(255, 215, 0, 0.4); border-radius: 6px; padding: 15px;">
					<h3 style="color: #ffd700; font-size: 18px; margin-bottom: 10px;">
						<span class="epic-star"></span><span class="glyphicon glyphicon-star"></span> Double Experience Event
					</h3>
					<p style="color: #ffffff; font-size: 14px; margin: 5px 0;">
						<strong style="color: #ffd700;">Time:</strong> 20:00 - 22:00 (2 hours)
					</p>
					<p style="color: #ffffff; font-size: 14px; margin: 5px 0;">
						<strong style="color: #ffd700;">Bonus:</strong> 200% Experience Rate
					</p>
					<p style="color: #d5c3af; font-size: 12px; margin-top: 10px;">
						Maximize your leveling! Perfect time to hunt and complete tasks!
					</p>
				</div>

				<div style="background: rgba(10, 0, 0, 0.7); border: 1px solid rgba(255, 215, 0, 0.4); border-radius: 6px; padding: 15px;">
					<h3 style="color: #ffd700; font-size: 18px; margin-bottom: 10px;">
						<span class="epic-star"></span><span class="glyphicon glyphicon-gift"></span> Double Loot Event
					</h3>
					<p style="color: #ffffff; font-size: 14px; margin: 5px 0;">
						<strong style="color: #ffd700;">Time:</strong> 22:30 - 01:30 (3 hours)
					</p>
					<p style="color: #ffffff; font-size: 14px; margin: 5px 0;">
						<strong style="color: #ffd700;">Bonus:</strong> 200% Loot Rate
					</p>
					<p style="color: #d5c3af; font-size: 12px; margin-top: 10px;">
						Double your loot! Best time to farm rare items and gold!
					</p>
				</div>

				<div style="background: rgba(10, 0, 0, 0.7); border: 1px solid rgba(255, 215, 0, 0.4); border-radius: 6px; padding: 15px;">
					<h3 style="color: #ffd700; font-size: 18px; margin-bottom: 10px;">
						<span class="epic-star"></span><span class="glyphicon glyphicon-fire"></span> AutoBots War Event
					</h3>
					<p style="color: #ffffff; font-size: 14px; margin: 5px 0;">
						<strong style="color: #ffd700;">Days:</strong> Fridays, Saturdays & Sundays
					</p>
					<p style="color: #ffffff; font-size: 14px; margin: 5px 0;">
						<strong style="color: #ffd700;">Location:</strong> Thais
					</p>
					<p style="color: #d5c3af; font-size: 12px; margin-top: 10px;">
						Epic battles with 50 advanced bots! Join the war and claim epic rewards!
					</p>
				</div>
			</div>

			<div style="text-align: center; margin-top: 20px;">
				<a href="?subtopic=daily_double_events" style="display: inline-block; background: linear-gradient(135deg, rgba(139, 0, 0, 0.8) 0%, rgba(255, 0, 0, 0.6) 100%); border: 2px solid rgba(255, 215, 0, 0.6); color: #ffd700; padding: 12px 24px; border-radius: 5px; text-decoration: none; font-weight: bold; transition: all 0.3s;">
					<span class="glyphicon glyphicon-list-alt"></span> View Full Schedule & Details
				</a>
			</div>
		</div>

		<div class="server-features-section" style="margin-top: 40px;">
			<h2 style="color: #ffd700; text-align: center; font-size: 28px; margin-bottom: 30px; text-shadow: 2px 2px 4px rgba(0, 0, 0, 0.8);">
				<span class="glyphicon glyphicon-cog"></span> Server Features & Updates
			</h2>

			<div class="update-box" style="background: rgba(20, 0, 0, 0.8); border: 2px solid rgba(255, 215, 0, 0.6); border-radius: 8px; padding: 25px; margin: 20px 0;">
				<h3 style="color: #ffd700; font-size: 22px; margin-bottom: 15px;">
					<span class="epic-star"></span><span class="glyphicon glyphicon-arrow-up"></span> Update 15.11 - Full Client Experience!
				</h3>
				<p style="color: #ffffff; font-size: 16px; line-height: 1.8;">
					Thaloria-Global is now running on <strong style="color: #ffd700;">Update 15.11</strong> with all the latest features from the official Tibia client!
				</p>
				<div style="background: rgba(0, 0, 0, 0.4); padding: 20px; border-radius: 5px; margin: 15px 0;">
					<h4 style="color: #ffd700; margin-bottom: 15px;">
						<span class="glyphicon glyphicon-ok-circle"></span> Our Custom OTClient - Full Official Experience!
					</h4>
					<p style="color: #ffffff; margin-bottom: 10px;">
						Experience Thaloria-Global with our <strong style="color: #ffd700;">custom OTClient</strong> that includes all official client features:
					</p>
					<ul style="color: #ffffff; line-height: 2; padding-left: 30px;">
						<li><strong style="color: #ffd700;">Wheel of Destiny:</strong> Unlock powerful abilities and bonuses!</li>
						<li><strong style="color: #ffd700;">Forge System:</strong> Upgrade your weapons and armor to legendary levels!</li>
						<li><strong style="color: #ffd700;">Imbuements:</strong> Enhance your equipment with powerful magical properties!</li>
						<li><strong style="color: #ffd700;">Proficiency System:</strong> Master your weapon skills and unlock special abilities!</li>
					</ul>
					<p style="color: #ffffff; margin-top: 15px; font-style: italic;">
						<strong style="color: #ffd700;">Download our OTClient</strong> and enjoy the full Tibia experience with all official features working perfectly!
					</p>
				</div>
			</div>

			<div class="monk-section" style="background: rgba(20, 0, 0, 0.8); border: 2px solid rgba(255, 215, 0, 0.6); border-radius: 8px; padding: 25px; margin: 20px 0;">
				<h3 style="color: #ffd700; font-size: 22px; margin-bottom: 15px;">
					<span class="epic-star"></span><span class="glyphicon glyphicon-user"></span> New Vocation: Monk
				</h3>
				<p style="color: #ffffff; font-size: 16px; line-height: 1.8;">
					Experience the power of the <strong style="color: #ffd700;">Monk</strong> vocation! A unique melee fighter with special abilities and combat style. 
					Master the art of hand-to-hand combat and become a legendary warrior!
				</p>
			</div>

			<div class="access-section" style="background: rgba(20, 0, 0, 0.8); border: 2px solid rgba(255, 215, 0, 0.6); border-radius: 8px; padding: 25px; margin: 20px 0;">
				<h3 style="color: #ffd700; font-size: 22px; margin-bottom: 15px;">
					<span class="epic-star"></span><span class="glyphicon glyphicon-lock"></span> Liberated Access System
				</h3>
				<p style="color: #ffffff; font-size: 16px; line-height: 1.8; margin-bottom: 15px;">
					<strong style="color: #ffd700;">No more complex quest mechanics!</strong> All doors, bosses, and areas are <strong style="color: #ffd700;">liberated and accessible</strong> without complicated quest requirements.
				</p>
				<div style="background: rgba(0, 0, 0, 0.4); padding: 15px; border-radius: 5px;">
					<ul style="color: #ffffff; line-height: 2; padding-left: 30px; margin: 0;">
						<li>All <strong style="color: #ffd700;">bosses</strong> are accessible without quest requirements</li>
						<li>All <strong style="color: #ffd700;">doors</strong> and areas are open for exploration</li>
						<li>Focus on <strong style="color: #ffd700;">hunting, leveling, and PvP</strong> instead of questing</li>
						<li>More time to enjoy the epic content and battles!</li>
					</ul>
				</div>
			</div>

			<div class="additional-features" style="display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 20px; margin: 30px 0;">
				<div style="background: rgba(10, 0, 0, 0.8); border: 1px solid rgba(255, 215, 0, 0.4); border-radius: 8px; padding: 20px;">
					<h4 style="color: #ffd700; margin-bottom: 10px;">
						<span class="epic-star"></span><span class="glyphicon glyphicon-home"></span> House System
					</h4>
					<p style="color: #ffffff; font-size: 14px; line-height: 1.6;">
						Buy your own house using <code style="background: rgba(0,0,0,0.5); color: #ffd700; padding: 2px 6px; border-radius: 3px;">!buyhouse</code> command! 
						Get a <img src="https://thaloriarpg.com/images/items/23398.gif" style="max-width: 24px; vertical-align: middle; margin: 0 3px;">
						<strong>Decoration Kit</strong> as reward for your first house purchase!
					</p>
				</div>

				<div style="background: rgba(10, 0, 0, 0.8); border: 1px solid rgba(255, 215, 0, 0.4); border-radius: 8px; padding: 20px;">
					<h4 style="color: #ffd700; margin-bottom: 10px;">
						<span class="epic-star"></span><span class="glyphicon glyphicon-usd"></span> Bank System
					</h4>
					<p style="color: #ffffff; font-size: 14px; line-height: 1.6;">
						Manage your gold safely! Use <code style="background: rgba(0,0,0,0.5); color: #ffd700; padding: 2px 6px; border-radius: 3px;">!balance</code>, 
						<code style="background: rgba(0,0,0,0.5); color: #ffd700; padding: 2px 6px; border-radius: 3px;">!deposit</code>, 
						<code style="background: rgba(0,0,0,0.5); color: #ffd700; padding: 2px 6px; border-radius: 3px;">!withdraw</code>, 
						<code style="background: rgba(0,0,0,0.5); color: #ffd700; padding: 2px 6px; border-radius: 3px;">!transfer</code>
					</p>
				</div>

				<div style="background: rgba(10, 0, 0, 0.8); border: 1px solid rgba(255, 215, 0, 0.4); border-radius: 8px; padding: 20px;">
					<h4 style="color: #ffd700; margin-bottom: 10px;">
						<span class="epic-star"></span><span class="glyphicon glyphicon-tower"></span> Guild System
					</h4>
					<p style="color: #ffffff; font-size: 14px; line-height: 1.6;">
						Create or join a guild! Use <code style="background: rgba(0,0,0,0.5); color: #ffd700; padding: 2px 6px; border-radius: 3px;">!createguild</code>, 
						<code style="background: rgba(0,0,0,0.5); color: #ffd700; padding: 2px 6px; border-radius: 3px;">!joinguild</code>, 
						<code style="background: rgba(0,0,0,0.5); color: #ffd700; padding: 2px 6px; border-radius: 3px;">!war</code> for epic guild wars!
					</p>
				</div>

				<div style="background: rgba(10, 0, 0, 0.8); border: 1px solid rgba(255, 215, 0, 0.4); border-radius: 8px; padding: 20px;">
					<h4 style="color: #ffd700; margin-bottom: 10px;">
						<span class="epic-star"></span><span class="glyphicon glyphicon-dashboard"></span> Stamina System
					</h4>
					<p style="color: #ffffff; font-size: 14px; line-height: 1.6;">
						Buy stamina to maximize your experience gain! Use <code style="background: rgba(0,0,0,0.5); color: #ffd700; padding: 2px 6px; border-radius: 3px;">!stamina</code> 
						to purchase up to 40 hours of bonus experience!
					</p>
				</div>

				<div style="background: rgba(10, 0, 0, 0.8); border: 1px solid rgba(255, 215, 0, 0.4); border-radius: 8px; padding: 20px;">
					<h4 style="color: #ffd700; margin-bottom: 10px;">
						<span class="epic-star"></span><span class="glyphicon glyphicon-gift"></span> VIP System
					</h4>
					<p style="color: #ffffff; font-size: 14px; line-height: 1.6;">
						Become a VIP and enjoy exclusive benefits! Double autoloot capacity (100 items), 10% bonus on tasks, and more!
					</p>
				</div>

				<div style="background: rgba(10, 0, 0, 0.8); border: 1px solid rgba(255, 215, 0, 0.4); border-radius: 8px; padding: 20px;">
					<h4 style="color: #ffd700; margin-bottom: 10px;">
						<span class="epic-star"></span><span class="glyphicon glyphicon-heart"></span> Party Experience
					</h4>
					<p style="color: #ffffff; font-size: 14px; line-height: 1.6;">
						Hunt in parties for shared experience! Use <code style="background: rgba(0,0,0,0.5); color: #ffd700; padding: 2px 6px; border-radius: 3px;">!partyexp</code> 
						to manage your party experience sharing!
					</p>
				</div>
			</div>
		</div>

		<hr style="border-color: rgba(255, 215, 0, 0.3); margin: 40px 0;">

		<div class="final-welcome-section" style="background: linear-gradient(135deg, rgba(139, 0, 0, 0.4) 0%, rgba(0, 0, 0, 0.6) 50%, rgba(139, 0, 0, 0.4) 100%); border: 2px solid rgba(255, 215, 0, 0.7); border-radius: 10px; padding: 40px; margin: 40px 0; text-align: center; box-shadow: 0 0 40px rgba(255, 0, 0, 0.6), inset 0 0 30px rgba(0, 0, 0, 0.5);">
			<h2 style="color: #ffd700; font-size: 42px; margin-bottom: 30px; text-shadow: 3px 3px 0px rgba(0, 0, 0, 0.9), 0 0 25px rgba(255, 215, 0, 0.9), 0 0 50px rgba(255, 0, 0, 0.7); font-family: \'Cinzel\', \'MedievalSharp\', serif; letter-spacing: 4px;">
				<div style="margin-bottom: 15px;"><span class="glyphicon glyphicon-fire"></span> WELCOME TO: <span class="glyphicon glyphicon-fire"></span></div>
				<div>THALORIA-GLOBAL</div>
			</h2>
			<p style="color: #ffffff; font-size: 20px; line-height: 1.8; margin-bottom: 30px; text-shadow: 2px 2px 4px rgba(0, 0, 0, 0.8);">
				Embark on an epic journey where legends are born and warriors rise! Join our vibrant community and experience the most brutal Tibia server adventure!
			</p>
			
			<div style="background: rgba(0, 0, 0, 0.5); border: 1px solid rgba(255, 215, 0, 0.5); border-radius: 8px; padding: 25px; margin: 30px 0;">
				<h3 style="color: #ffd700; font-size: 28px; margin-bottom: 20px; text-shadow: 2px 2px 4px rgba(0, 0, 0, 0.8);">
					<span class="epic-star"></span><span class="glyphicon glyphicon-share-alt"></span> Share Thaloria-Global with Your Friends!
				</h3>
				<p style="color: #ffffff; font-size: 18px; line-height: 1.8; margin-bottom: 25px;">
					Invite your friends to join the epic battle! The more warriors, the greater the adventure!
				</p>
				<div style="display: flex; justify-content: center; flex-wrap: wrap; gap: 15px; margin-top: 25px;">
					<div style="background: rgba(10, 0, 0, 0.8); border: 1px solid rgba(255, 215, 0, 0.4); border-radius: 6px; padding: 15px; min-width: 200px;">
						<h4 style="color: #ffd700; font-size: 16px; margin-bottom: 10px;">
							<span class="epic-star"></span><span class="glyphicon glyphicon-user"></span> Invite Friends
						</h4>
						<p style="color: #d5c3af; font-size: 14px; line-height: 1.6;">
							Share the link with your friends and build your own legendary guild together!
						</p>
					</div>
					<div style="background: rgba(10, 0, 0, 0.8); border: 1px solid rgba(255, 215, 0, 0.4); border-radius: 6px; padding: 15px; min-width: 200px;">
						<h4 style="color: #ffd700; font-size: 16px; margin-bottom: 10px;">
							<span class="epic-star"></span><span class="glyphicon glyphicon-tower"></span> Build Your Guild
						</h4>
						<p style="color: #d5c3af; font-size: 14px; line-height: 1.6;">
							Create powerful alliances and dominate the server with your friends!
						</p>
					</div>
					<div style="background: rgba(10, 0, 0, 0.8); border: 1px solid rgba(255, 215, 0, 0.4); border-radius: 6px; padding: 15px; min-width: 200px;">
						<h4 style="color: #ffd700; font-size: 16px; margin-bottom: 10px;">
							<span class="epic-star"></span><span class="glyphicon glyphicon-trophy"></span> Epic Rewards
						</h4>
						<p style="color: #d5c3af; font-size: 14px; line-height: 1.6;">
							Unlock exclusive achievements and rewards as you progress together!
						</p>
					</div>
				</div>
			</div>

			<div class="epic-text-container" style="position: relative; display: inline-block; margin-top: 30px; padding: 20px;">
				<p class="epic-legend-text" style="color: #ffd700; font-size: 22px; text-shadow: 2px 2px 4px rgba(0, 0, 0, 0.8), 0 0 20px rgba(255, 215, 0, 0.6); font-weight: bold; position: relative; z-index: 2;">
					<span class="glyphicon glyphicon-sword"></span> Join the Legend. Become the Legend. <span class="glyphicon glyphicon-sword"></span>
				</p>
				<div class="fire-effect" style="position: absolute; top: 0; left: 0; width: 100%; height: 100%; pointer-events: none; z-index: 1; overflow: hidden;">
					<div class="fire-wave fire-left" style="position: absolute; top: 50%; left: -100px; width: 200px; height: 60px; background: 
						linear-gradient(90deg, 
							transparent 0%, 
							rgba(255, 215, 0, 0.8) 20%, 
							rgba(255, 140, 0, 0.9) 40%, 
							rgba(255, 69, 0, 1) 50%, 
							rgba(255, 140, 0, 0.9) 60%, 
							rgba(255, 215, 0, 0.8) 80%, 
							transparent 100%
						);
						border-radius: 50%;
						filter: blur(8px);
						transform: translateY(-50%);
						animation: fireMoveLeft 3s ease-in-out infinite;
						box-shadow: 0 0 30px rgba(255, 69, 0, 0.8), 0 0 60px rgba(255, 140, 0, 0.6);
					"></div>
					<div class="fire-wave fire-right" style="position: absolute; top: 50%; right: -100px; width: 200px; height: 60px; background: 
						linear-gradient(90deg, 
							transparent 0%, 
							rgba(255, 215, 0, 0.8) 20%, 
							rgba(255, 140, 0, 0.9) 40%, 
							rgba(255, 69, 0, 1) 50%, 
							rgba(255, 140, 0, 0.9) 60%, 
							rgba(255, 215, 0, 0.8) 80%, 
							transparent 100%
						);
						border-radius: 50%;
						filter: blur(8px);
						transform: translateY(-50%);
						animation: fireMoveRight 3s ease-in-out infinite 1.5s;
						box-shadow: 0 0 30px rgba(255, 69, 0, 0.8), 0 0 60px rgba(255, 140, 0, 0.6);
					"></div>
				</div>
			</div>
			
			<style>
			@keyframes fireMoveLeft {
				0% {
					left: -100px;
					opacity: 0;
				}
				10% {
					opacity: 1;
				}
				50% {
					left: calc(100% + 100px);
					opacity: 1;
				}
				60% {
					opacity: 0;
				}
				100% {
					left: calc(100% + 100px);
					opacity: 0;
				}
			}
			@keyframes fireMoveRight {
				0% {
					right: -100px;
					opacity: 0;
				}
				10% {
					opacity: 1;
				}
				50% {
					right: calc(100% + 100px);
					opacity: 1;
				}
				60% {
					opacity: 0;
				}
				100% {
					right: calc(100% + 100px);
					opacity: 0;
				}
			}
			</style>
		</div>
	</div>

	<script>
	(function() {
		// Calcular fecha de hoy a las 5:30 PM (17:30) hora de México
		var now = new Date();
		var today = new Date();
		
		// Función auxiliar para formatear números con padding
		function pad(num) {
			return (num < 10 ? "0" : "") + num;
		}
		
		// Obtener fecha de hoy
		var year = today.getFullYear();
		var month = pad(today.getMonth() + 1);
		var day = pad(today.getDate());
		// Fecha objetivo: Hoy a las 5:30 PM (17:30) hora de México
		var openingDate = new Date(year + "-" + month + "-" + day + "T17:30:00-06:00");
		// Si la fecha ya pasó hoy, usar la misma fecha (ya está abierto)
		if (openingDate.getTime() < now.getTime() && openingDate.getDate() === today.getDate()) {
			// Ya pasó la hora de apertura hoy, el servidor está abierto
		}
		
		// Array de eventos de apertura: cada uno tiene fecha inicio y fecha fin (2 horas después)
		var openingEvents = [
			{
				start: openingDate,
				end: new Date(openingDate.getTime() + (2 * 60 * 60 * 1000)) // +2 horas
			}
		];
		
		// Usar la fecha de apertura como fecha objetivo principal para el contador
		var targetDate = openingDate;
		var isOnline = false;
		var openingEffectsActive = false;
		var titleElement = document.getElementById("countdown-title");
		var bannerElement = document.getElementById("opening-banner");
		var countdownSection = document.getElementById("countdown-section");
		var fireworksContainer = document.getElementById("fireworks-container");
		var fireworkInterval = null;
		
		// Función para verificar si estamos en algún período de apertura
		function isInOpeningPeriod() {
			var currentTime = new Date().getTime();
			for (var i = 0; i < openingEvents.length; i++) {
				var event = openingEvents[i];
				if (currentTime >= event.start.getTime() && currentTime < event.end.getTime()) {
					return true;
				}
			}
			return false;
		}
		
		// Función para activar efectos especiales
		function activateOpeningEffects() {
			if (openingEffectsActive) return;
			openingEffectsActive = true;
			
			// Mostrar banner
			bannerElement.classList.add("active");
			
			// Activar efectos en la sección del contador
			countdownSection.classList.add("opening-active");
			
			// Activar efectos en las cajas del contador
			var countdownBoxes = document.querySelectorAll(".countdown-box");
			countdownBoxes.forEach(function(box) {
				box.classList.add("opening-active");
			});
			
			// Activar fuegos artificiales
			fireworksContainer.classList.add("active");
			createFireworks();
			
			// Crear fuegos artificiales cada 3 segundos
			fireworkInterval = setInterval(createFireworks, 3000);
		}
		
		// Función para desactivar efectos especiales
		function deactivateOpeningEffects() {
			if (!openingEffectsActive) return;
			openingEffectsActive = false;
			
			// Ocultar banner
			bannerElement.classList.remove("active");
			
			// Desactivar efectos en la sección del contador
			countdownSection.classList.remove("opening-active");
			
			// Desactivar efectos en las cajas del contador
			var countdownBoxes = document.querySelectorAll(".countdown-box");
			countdownBoxes.forEach(function(box) {
				box.classList.remove("opening-active");
			});
			
			// Desactivar fuegos artificiales
			fireworksContainer.classList.remove("active");
			if (fireworkInterval) {
				clearInterval(fireworkInterval);
				fireworkInterval = null;
			}
		}
		
		// Función para crear fuegos artificiales
		function createFireworks() {
			var colors = ["#ffd700", "#ff6b6b", "#4ecdc4", "#95e1d3", "#f38181", "#ffa500"];
			var numFireworks = 3;
			
			for (var i = 0; i < numFireworks; i++) {
				setTimeout(function() {
					var x = Math.random() * 100;
					var y = Math.random() * 40 + 10; // Entre 10% y 50% desde arriba
					var color = colors[Math.floor(Math.random() * colors.length)];
					
					// Crear partículas alrededor del punto central
					for (var j = 0; j < 16; j++) {
						var particle = document.createElement("div");
						particle.className = "firework";
						particle.style.position = "absolute";
						particle.style.left = x + "%";
						particle.style.top = y + "%";
						particle.style.width = "4px";
						particle.style.height = "4px";
						particle.style.borderRadius = "50%";
						particle.style.backgroundColor = color;
						particle.style.boxShadow = "0 0 10px " + color;
						
						var angle = (j * 22.5) * Math.PI / 180;
						var distance = 80 + Math.random() * 40;
						var endX = x + Math.cos(angle) * (distance / 10);
						var endY = y + Math.sin(angle) * (distance / 10);
						
						particle.style.transition = "all 1s ease-out";
						particle.style.transform = "translate(0, 0) scale(1)";
						particle.style.opacity = "1";
						
						fireworksContainer.appendChild(particle);
						
						// Animar partícula
						setTimeout(function() {
							particle.style.transform = "translate(" + (endX - x) + "%, " + (endY - y) + "%) scale(0)";
							particle.style.opacity = "0";
						}, 10);
						
						// Remover después de la animación
						setTimeout(function() {
							if (particle.parentNode) {
								particle.remove();
							}
						}, 1100);
					}
				}, i * 300);
			}
		}
		
		function updateCountdown() {
			var now = new Date();
			var nowTime = now.getTime();
			var openingTime = openingDate.getTime();
			
			// Verificar si estamos en algún período de apertura (hoy 5:30 PM)
			if (isInOpeningPeriod()) {
				// Estamos en un período de apertura oficial - activar efectos
				activateOpeningEffects();
				
				// Encontrar qué evento está activo
				var activeEvent = null;
				for (var i = 0; i < openingEvents.length; i++) {
					var event = openingEvents[i];
					if (nowTime >= event.start.getTime() && nowTime < event.end.getTime()) {
						activeEvent = event;
						break;
					}
				}
				
				if (activeEvent) {
					// Mostrar tiempo transcurrido desde el inicio del evento
					if (!isOnline) {
						isOnline = true;
						titleElement.innerHTML = "¡APERTURA OFICIAL 100% EN CURSO! - Reset de Cuentas y Mejoras Completadas";
					}
					
					var elapsed = nowTime - activeEvent.start.getTime();
					var hours = Math.floor((elapsed % (1000 * 60 * 60 * 24)) / (1000 * 60 * 60));
					var minutes = Math.floor((elapsed % (1000 * 60 * 60)) / (1000 * 60));
					var seconds = Math.floor((elapsed % (1000 * 60)) / 1000);
					
					document.getElementById("days").innerHTML = "00";
					document.getElementById("hours").innerHTML = String(hours).padStart(2, "0");
					document.getElementById("minutes").innerHTML = String(minutes).padStart(2, "0");
					document.getElementById("seconds").innerHTML = String(seconds).padStart(2, "0");
					return;
				}
			} else {
				// No estamos en período de apertura - desactivar efectos
				deactivateOpeningEffects();
				
				// Si la fecha de apertura ya pasó, mostrar tiempo online
				if (nowTime >= openingTime) {
					if (!isOnline) {
						isOnline = true;
						titleElement.innerHTML = "¡SERVIDOR 100% ABIERTO OFICIALMENTE! - Reset de Cuentas y Mejoras Completadas";
						document.getElementById("label-days").innerHTML = "Days";
						document.getElementById("label-hours").innerHTML = "Hours";
						document.getElementById("label-minutes").innerHTML = "Minutes";
						document.getElementById("label-seconds").innerHTML = "Seconds";
					}
					
					// Calcular tiempo transcurrido desde la apertura (uptime)
					var elapsed = nowTime - openingTime;
					var days = Math.floor(elapsed / (1000 * 60 * 60 * 24));
					var hours = Math.floor((elapsed % (1000 * 60 * 60 * 24)) / (1000 * 60 * 60));
					var minutes = Math.floor((elapsed % (1000 * 60 * 60)) / (1000 * 60));
					var seconds = Math.floor((elapsed % (1000 * 60)) / 1000);
					
					document.getElementById("days").innerHTML = String(days).padStart(2, "0");
					document.getElementById("hours").innerHTML = String(hours).padStart(2, "0");
					document.getElementById("minutes").innerHTML = String(minutes).padStart(2, "0");
					document.getElementById("seconds").innerHTML = String(seconds).padStart(2, "0");
					return;
				}
			}
			
			// Determinar qué contador mostrar
			var distanceToOpening = openingTime - nowTime;
			
			if (distanceToOpening > 0) {
				// Aún no ha llegado la hora de apertura - mostrar countdown
				var todayDate = new Date();
				var todayStr = todayDate.getDate() + "/" + (todayDate.getMonth() + 1) + "/" + todayDate.getFullYear();
				titleElement.innerHTML = "Apertura OFICIAL: Hoy " + todayStr + " 5:30 PM - Reset de Cuentas y Mejoras Completadas";
				
				var days = Math.floor(distanceToOpening / (1000 * 60 * 60 * 24));
				var hours = Math.floor((distanceToOpening % (1000 * 60 * 60 * 24)) / (1000 * 60 * 60));
				var minutes = Math.floor((distanceToOpening % (1000 * 60 * 60)) / (1000 * 60));
				var seconds = Math.floor((distanceToOpening % (1000 * 60)) / 1000);
				
				document.getElementById("days").innerHTML = String(days).padStart(2, "0");
				document.getElementById("hours").innerHTML = String(hours).padStart(2, "0");
				document.getElementById("minutes").innerHTML = String(minutes).padStart(2, "0");
				document.getElementById("seconds").innerHTML = String(seconds).padStart(2, "0");
			}
		}
		
		// Actualizar inmediatamente
		updateCountdown();
		
		// Actualizar cada segundo
		setInterval(updateCountdown, 1000);
	})();
	</script>
	';

	// Show welcome section before news
	echo $welcome_content;

