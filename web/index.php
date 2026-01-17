<html>
<head>
	<title>News n Events</title>
	<link rel="stylesheet" href="style.css">
</head>
<body>
<?php $EADev = include('config.php'); ?>
	<div class="newsEvents">
		<div id="news">
			<?php
				if( $EADev['EnableRSS']):
					require_once("rsslib.php");
					echo RSS_Display($EADev['RSSLib'], 9, 0);
				endif;
			?>	
		</div>
	</div>
</body>
</html>