<!DOCTYPE html>
<html lang="en">

<head>
	<meta charset="utf-8">
	<meta http-equiv="X-UA-Compatible" content="IE=edge">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<!-- The above 3 meta tags *must* come first in the head; any other head content must come *after* these tags -->
	<meta name="description" content="">
	<meta name="author" content="">

	<title>Sponsorer til FDF K 19 - Vanl&oslash;ses julemarked <?php echo date("Y"); ?></title>

	<!-- Bootstrap core CSS -->
	<link href="/css/bootstrap.css" rel="stylesheet">
	<link href="/css/custom.css" rel="stylesheet">

	<!-- HTML5 shim and Respond.js for IE8 support of HTML5 elements and media queries -->
	<!--[if lt IE 9]>
      <script src="https://oss.maxcdn.com/html5shiv/3.7.3/html5shiv.min.js"></script>
      <script src="https://oss.maxcdn.com/respond/1.4.2/respond.min.js"></script>
    <![endif]-->

	<!-- Custom styles for this template -->
</head>
<!-- NAVBAR
================================================== -->

<body style="background:white;padding:0px;margin:0px;">
	<div style="height:5vw;text-align:center;color:white;background-color:#5e8ab4;margin-bottom:0px;">
		<h1 style="padding:0px;margin:0;font-weight: 700;">Sponsorer til FDF K 19 - Vanl&oslash;ses julemarked <?php echo date("Y"); ?></h1>
	</div>
	<?php
	$string = file_get_contents("sponsorer.json");
	$json = json_decode($string, true); ?>
	<div class="" style="width:100%;height:calc(100% - 6vw);">
		<div style="width:100%;height:100%;">
			<!-- The carousel -->
			<div id="transition-timer-carousel" class="carousel slide transition-timer-carousel" data-ride="carousel" style="width:100%;height:100%;">

				<!-- Wrapper for slides -->
				<div class="carousel-inner" style="width:100%;height:100%;">

					<?php
					$i = 1;
					foreach ($json as $sponsor) {
					?>
						<div class="item <?php echo ($i == 1 ? "active" : ""); ?>" style="width:100%;height:100%;padding:0px;">
							<div style="padding:0px 10px;width:100%;height:40vw;">
								<div style="background: white url('billeder/<?php echo $sponsor['billede']; ?>');background-repeat: no-repeat; background-position: center;    background-size: contain;width:100%;height:40vw;" />
							</div>
						</div>
						<div class="carousel-caption" style="width:100%;position:relative;background-color: #ccc;padding-left:20px;padding-right: 20px;">
							<h1 class="carousel-caption-header" style="font-size:30pt;text-align:center;color: #333;font-weight: 700;"><?php echo $sponsor['navn']; ?> - <i><?php echo $sponsor['adresse']; ?></i></h1>
						</div>
				</div>
			<?php $i++;
					}  ?>
			</div>

			<!-- Controls -->
			<a class="carousel-control" href="#transition-timer-carousel" data-slide="prev">
			</a>
			<a class="carousel-control" href="#transition-timer-carousel" data-slide="next" style="right:0px;left:auto;">
			</a>
		</div>
	</div>
	</div>
	<div class="container">
	</div><!-- /.container -->


	<!-- Bootstrap core JavaScript
    ================================================== -->
	<!-- Placed at the end of the document so the pages load faster -->
	<script src="https://ajax.googleapis.com/ajax/libs/jquery/1.12.4/jquery.min.js"></script>
	<script>
		window.jQuery || document.write('<script src="/js/vendor/jquery.min.js"><\/script>')
	</script>
	<script src="/js/bootstrap.min.js"></script>
</body>

</html>