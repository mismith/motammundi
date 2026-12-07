<?php
	$pages = array('home','film','makers','watch');
	$page = $pages[0];
	if(isset($_GET['go']) && trim($_GET['go'],'/')) $page = trim($_GET['go'],'/');
	$css = 'assets/css/'.$page.'.sub.css'; if(!file_exists($css)) $css = false;
	$sub = 'content/'.$page.'.sub.php';    if(!file_exists($sub)) $sub = false;
	$error = !$sub;
	
	if($page=='logout'){
		setcookie('auth',0,time()-100);
		header("Location: /");
	}
	
	$desc = "Motam Mundi: A Dr. Seussian mind porno based on a collection of curiously true stories. 2011 experimental-narrative short film by Chris Bragg and Murray Smith starring Angie Wong and Jesse Collin along with Luke Burton.";
?><!DOCTYPE html>
<html lang="en" xmlns:fb="https://www.facebook.com/2008/fbml">
<head>
	<meta charset="utf-8" />
	<meta name="description" content="<?php echo $desc; ?>" />
	<meta name="keywords" content="calgary,yyc,cinema,short,film,art,mindfuck,movie,video,youtube,vimeo,mime,doctor,dr,seuss,experimental,narrative,challenge" />
	<title>Motam Mundi</title>
	<link rel="shortcut icon" href="/images/favicon.gif" type="image/gif" />
	<link rel="stylesheet" href="/assets/css/styles.css" type="text/css" />
	<?php if($css) echo '<link rel="stylesheet" href="/'.$css.'" type="text/css" />'; ?>
	<!--[if lt IE 9]><script src="//html5shiv.googlecode.com/svn/trunk/html5.js"></script><![endif]-->
	
	<!--<link rel="apple-touch-icon" type="images/png" href="/images/touchicon.png" />-->
	<meta name="viewport" content="width=420" />
	<!--[if !IE]>--><link rel="stylesheet" media="only screen and (max-width:820px)" type="text/css" href="/assets/css/shrink.css" /><!--<![endif]-->
	
	<meta property="fb:app_id" content="153440041419305" /> 
    <meta property="og:type" content="movie" /> 
    <meta property="og:title" content="Motam Mundi" /> 
    <meta property="og:image" content="http://motammundi.com/images/favicon.gif" /> 
    <meta property="og:description" content="<?php echo $desc; ?>" /> 
    <meta property="og:url" content="http://motammundi.com/"> 
    <meta property="og:locale" content="en_US" /> 
</head>
<body id="page" class="<?php echo $error ? 'error' : $page; ?>">

<div id="mm_bg"></div>
<div id="mm_layout">
	<div>
		<nav id="mm_nav">
		<?php foreach($pages as $p) echo "\t\t".'<a href="/'.($p==$pages[0]?'':$p).'" class="'.($p==$page?'active ':'') .'link-'.$p.'">'.$p.'</a>'."\n"; ?>
		</nav>
	</div>	
	<div style="height:100%;">
		<div style="vertical-align:middle;">
			<div id="mm_content">
				<?php
					if(!$error) include($sub);
					else{
				?>
				<h1>Error 404: Page not found.</h1>
				<? } ?>
			</div>
		</div>
	</div>
	<div><div>
		<footer id="mm_footer"><div>
			<?php
				$prev = $next = false;
				$i = array_search($page,$pages);
				if($i>0) $prev = $pages[$i-1];
				if($i<count($pages)-1) $next = $pages[$i+1];
			?>
			<?php if($prev!==false){ ?><a href="/<?php echo $prev; ?>" title="<?php echo ucwords($prev); ?>" class="prev"><span class="pagecurl"></span><span class="text"><b>&lsaquo;</b><span> <?php echo $prev; ?></span></span></a><?php } ?>
			<div class="middle">
				<!--<fb:like send="false" layout="button_count" width="80" show_faces="false"></fb:like>-->
				<a href="mailto:info@motammundi.com">info@motammundi.com</a>
			</div>
			<?php if($next!==false){ ?><a href="/<?php echo $next; ?>" title="<?php echo ucwords($next); ?>" class="next"><span class="pagecurl"></span><span class="text"><span><?php echo $next; ?> </span><b>&rsaquo;</b></span></a><?php } ?>
		</div></footer>
	</div></div>
</div>

<div id="fb-root"></div>
<script src="http://connect.facebook.net/en_US/all.js"></script>
<script>FB.init({appId:'153440041419305', cookie:true, status:true, xfbml:true, oauth:true});</script>
	
</body>
</html>