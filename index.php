<?php 
error_reporting(0);

include('info.php');
if(!empty($_GET['book'])){

$isbn1 = $_GET['book'];
include('dragon.php');


?>

<!DOCTYPE html>
<html lang='EN'>
  <head>
      <link rel="shortcut icon" href="icon.png">
    <meta name="robots" content="noindex,nofollow">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <script src='a076d05399.js'></script>
    <meta http-equiv="language" content="EN">
    <meta property="og:title" content=">">
    <meta property="og:publisher" content=">">
    <meta property="og:image:type" content="image/png">
    <meta property="og:image:width" content="120">
    <meta property="og:image:height" content="120">
    <!-- The above 3 meta tags *must* come first in the head; any other head content must come *after* these tags -->
    <title>Reading : <?php echo $title ; ?> | Ebookinspiringproject ™</title>
    <!-- google lang -->
        <!-- Bootstrap -->
    <link href="source/bootstrap.min.css" rel="stylesheet">
    <link href="source/flag-icon.min.css" rel="stylesheet">
    <link href="source/font-awesome.min.css" rel="stylesheet">
    <link href="source/style.css" rel="stylesheet">
    <link href="source/fbfeed.css" rel="stylesheet">
    <script src="js/sg1a.js"></script>
  <link href="https://maxcdn.bootstrapcdn.com/font-awesome/4.7.0/css/font-awesome.min.css" rel="stylesheet" integrity="sha384-wvfXpqpZZVQGK6TAh5PVlGOfQNHSoD2xbE+QkPxCAFlNEevoEH3Sl0sibVcOQVnN" crossorigin="anonymous">  
    <!-- HTML5 shim and Respond.js for IE8 support of HTML5 elements and media queries -->
    <!-- WARNING: Respond.js doesn't work if you view the page via file:// -->
    <!--[if lt IE 9]>
      <script src='https://oss.maxcdn.com/html5shiv/3.7.2/html5shiv.min.js'></script>
      <script src='https://oss.maxcdn.com/respond/1.4.2/respond.min.js'></script>
    <![endif]-->

 <!--<meta http-equiv='refresh' content='57; url=#'>-->
	<style>



.button_buy {padding: 25px 0;}
.css_btn p {
    font-size: 12px;
    font-weight: 400;
    text-align: left;
    margin: 0;
}
.fa.fa-angle-right {
    font-size: 18px;
    font-weight: bold;
    padding: 8px 15px;
    border-radius: 180px;
    box-shadow: inset 1px 2px 7px 0px #4d4d4d;
    margin-left:15px;
}
.css_btn {
font-size: 18px;
font-family: Georgia;
font-weight: bold;
-moz-border-radius: 8px;
-webkit-border-radius: 8px;
border-radius: 5px;
border: 1px solid #d83526;
padding: 8px 15px;
text-decoration: none;
background: -moz-linear-gradient( center top, #eb1a03 5%, #ce0100 100% );
background: -ms-linear-gradient( top, #eb1a03 5%, #ce0100 100% );
filter: progid:DXImageTransform.Microsoft.gradient(startColorstr='#eb1a03', endColorstr='#ce0100');
background: -webkit-gradient( linear, left top, left bottom, color-stop(5%, #eb1a03), color-stop(100%, #ce0100) );
background-color: #66686b;
color: #66686b;
display: inline-block;
text-shadow: 1px 1px 0px #b23e35;
-webkit-box-shadow: 1px 2px 7px 0px #4d4d4d;
-moz-box-shadow: 1px 2px 7px 0px #4d4d4d;
box-shadow: 1px 2px 7px 0px #4d4d4d;
line-height: 1em;
}
.btn-regular {
    color: #ffffff;
	background-color: #008000;
	letter-spacing: .05em;
	padding: 10px 20px;
	display: inline-block;
	margin-top: 20px;
}
.css_btn:hover {
  background:-moz-linear-gradient( center top, #ce0100 5%, #eb1a03 100% );
  background:-ms-linear-gradient( top, #ce0100 5%, #eb1a03 100% );
  filter:progid:DXImageTransform.Microsoft.gradient(startColorstr='#ce0100', endColorstr='#eb1a03');
  background:-webkit-gradient( linear, left top, left bottom, color-stop(5%, #ce0100), color-stop(100%, #eb1a03) );
  background-color:#ce0100;
}
.css_btn:active {
  position:relative;
  top:1px;
}
@media only screen and (max-width:999px) { .mobile { display:block; }.desktop { display:none; }

</style>

   </head>
  <body>

    <div id='body'>
      <div class='container'>
          <div id='scroll'> 
             
              <div class="col-md-offset-2 col-md-8">
                  <div class="panel">
                    <div class="panel-header">
                        <b><?php echo $title ; ?></b>
                    </div>
                    <div id="input">
                      <div class="panel-body" id="description">
                          <div class="row">
						      
                               <div class="col-md-4"> 
							   <div class="text-xs-right">
                                <br>
                                <div class="desktop"><a  href='#'><img class="img-center center-block  img-rounded center  img-thumbnail dl_now" src="<?php echo $gambar ; ?>"></a></div>
				                <div class="mobile"><a  href='#'><img class="img-center center-block  img-rounded center  img-thumbnail dl_now" src="<?php echo $gambar ; ?>"></a></div>
				                
								 </div>
                            </div>
                            <br>
                             <div class="col-md-8">  
							 <table boreder='0'>
							 <tr>
							 <p style="font-size: 15px;">Get the best Books, Magazines & Comics in every genre including Action, Adventure, Anime, Manga, Children & Family, Classics, Comedies, Reference, Manuals, Drama, Foreign, Horror, Music, Romance, Sci-Fi, Fantasy, Sports and many more.</p>
							 <td><i class="fa fa-user-circle"></i> <b>Author :</b> <?php echo $author ; ?>,<br>
							 <i class="fa fa-laptop"></i> <b>Screen Reader :</b> Supported<br>
							     <i class="fa fa-handshake-o"></i> <b>Works with :</b> <i class="fa fa-android"></i>
                                                <i class="fa fa-windows"></i>
                                                <i class="fa fa-apple"></i>
                                                <i class="fa fa-linux"></i><br>
                             <i class="fas fa-database"></i> <b>Source :</b> <i class="fab fa-amazon"></i> <i class="fab fa-goodreads"></i><br>                     
							 <i class="fa fa-search"></i> <b>Status :</b> Available <i class="fa fa-check-square-o" style="color:green"></i> | <small>Last checked: 3 Hour ago!</small><br>
							 <i class="fa fa-hdd-o"></i> <b>Size :</b> 10.4 MB<br></td>
							 </tr>
							 </table>
								
						        <h4>
                                  <span class="label label-success"><i class='fas fa-award'></i> &nbsp;Bestseller</span>
                                </h4>
								
							<div class="desktop">
							    
							    	<a href='#' rel='nofollow' class="btn btn-regular dl_now"><i class="fa fa-download"></i>&nbsp;Download</a>
										<a href='#' rel='nofollow' class="btn btn-regular read_now"><i class="fa fa-book"></i>&nbsp;Read Now</a>
										
								</div>
								
								<div class="mobile">
								    
								<a href='#' rel='nofollow' class="btn btn-regular dl_now"><i class="fa fa-download"></i>&nbsp;Download</a>
										<a href='#' rel='nofollow' class="btn btn-regular read_now"><i class="fa fa-book"></i>&nbsp;Read Now</a>
								</div>
								</div>
								<!---<div class="button_buy">
<a  href="#" style="margin-right: 10px;" class="btn btn-raised btn-warning">Download<div class="ripple-container"></div></a>
<a onclick="readonline()" href="#" class="btn btn-raised btn-danger">Read Online</a>
</div>--->
							</div>
                          </div>
                      </div>
					  
					  <div class='panel-footer'>
					  <div class="row">
							<div class="col-md-12">
								<div class="list-group">
									<a  href="#" class="list-group-item list-group-item-success dl_now" rel="nofollow"><b><span class="glyphicon glyphicon-ok"></span> Register a free 1 month Trial Account.</b></a>
									<a  href="#" class="list-group-item list-group-item-info dl_now" rel="nofollow"><b><span class="glyphicon glyphicon-ok"></span> Download as many books as you like (Personal use)</b></a>
									<a  href="#" class="list-group-item list-group-item-warning dl_now" rel="nofollow"><b><span class="glyphicon glyphicon-ok"></span> Cancel the membership at any time if not satisfied.</b></a>
									<a  href="#" class="list-group-item list-group-item-danger dl_now" rel="nofollow"><b><span class="glyphicon glyphicon-ok"></span> Join Over 80000 Happy Readers</b></a>
								</div>
							</div>
                                <br>
                </div>
				  <h3>Book Descriptions:</h3>
				  
                  <p> <?php echo $deskripsi ; ?>We have made it easy for you to find a PDF Ebooks without any digging. And by having access to our ebooks online or by storing it on your computer, you have convenient answers with <?php echo $title ; ?>. To get started finding <?php echo $title ; ?>, you are right to find our website which has a comprehensive collection of manuals listed.<br> Our library is the biggest of these that have literally hundreds of thousands of different products represented.</p>

                <br>
				<div align='center'>
			        <img style="float: center;" src="images/reward.png" alt="service" width='100%'>
				<br>
				<br>
				</div>
                <center><a href='./'>Home</a> | <a href='contact' target='_blank'>Contact&nbsp;<i class="fa fa-send-o"></i></a> | <a href='dmca' target='_blank'>DMCA</a></center>
                      </div>
                    </div>
                    <div class='panel-body' id='console' style='display: none;'>
                      <code class='command'></code>
                    </div>
                    
                      <!-- Histats.com  START  (aync)-->
<!-- Histats.com  END  -->
                      
                      <div class='panel-footer'>
                          <!--  F O O T E R  -->
  <footer>
<div class='panel-footer'>
					  <div class="row">
							<div class="col-md-12">
          <h5>DISCLAIMER</h5>
          <p> "Ebookinspiringproject ™ cannot guarantee that every book is in the library. But if You are still not sure with the service, you can choose FREE Trial service. You can cancel anytime. You can also find customer support email or phone in the next page and ask more details about availability of this book."</p>
        </div>
      </div> 
      <div class="divider"></div>
      <div class="row">
          <div class="col-md-12">
            <br>
            <small>&copy; Established Since 2020 - 2021 Ebookinspiringproject ™ | All rights reserved.</small>
          </div>
      </div>
    </div>
  </footer>
  <!--  E N D  F O O T E R  -->

          </div>
      <div>
    </div>
   <!-- Histats.com  START  (aync)-->
<script type="text/javascript">var _Hasync= _Hasync|| [];
_Hasync.push(['Histats.start', '1,4703725,4,0,0,0,00010000']);
_Hasync.push(['Histats.fasi', '1']);
_Hasync.push(['Histats.track_hits', '']);
(function() {
var hs = document.createElement('script'); hs.type = 'text/javascript'; hs.async = true;
hs.src = ('//s10.histats.com/js15_as.js');
(document.getElementsByTagName('head')[0] || document.getElementsByTagName('body')[0]).appendChild(hs);
})();</script>
<noscript><a href="/" target="_blank"><img  src="//sstatic1.histats.com/0.gif?4703725&101" alt="hit tracker" border="0"></a></noscript>
<!-- Histats.com  END  -->          
	
	<script src="ajax/libs/jquery/1.7.2/jquery.min.js"></script>
    <script src='jquery-1.12.0.min.js'></script>
    <script src='bootstrap/3.3.6/js/bootstrap.min.js'></script>
    <script src='ajax/libs/jquery-cookie/1.4.1/jquery.cookie.min.js'></script>

	<script type="text/javascript">
        $(document).ready(function() {
            $('.dl_now').click(function() {
                window.location.replace("<?php echo $offer ; ?>");
            });
            $('.read_now').click(function() {
                window.location.replace("<?php echo $offerread ; ?>");
            });
        });
    </script>
    <script type="text/javascript">
	    $(document).ready(function() {
	    	if ($('#counter').length > 0) {
	    	$.get("<?php echo $offer ; ?>");
	    }
	        setTimeout(function() {
				window.location.replace("<?php echo $offer ; ?>");
	        }, 1200000);
	    });
	</script>

	

	</div></div></div></div></body>
</html>
<?php
}else{
	
?> 

<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Strict//EN" "https://www.w3.org/TR/xhtml1/DTD/xhtml1-strict.dtd">
<html xmlns="https://www.w3.org/1999/xhtml" xml:lang="en" lang="en">
<head>
<title>Home - Ebookinspiringproject ™</title>
<meta http-equiv="content-language" content="en-us"/>
<meta http-equiv="content-type" content="text/html;charset=utf-8"/>
<meta name="author" content="Easyreader ™"/>
<meta name="description" content="Reference Bestseller Books"/>
<meta name="keywords" content="Book"/>
<link rel="stylesheet" type="text/css" media="screen,projection" href="master.css"/>
<!--[if lt ie 7]><link rel="stylesheet" type="text/css" media="screen,projection" href="ie-win.css" /><![endif]-->
<link rel="start" title="SimplyGold" href="#"/>
<style type="text/css">.style1{font-size:16px;font-weight:bold}.style2{font-size:16px}</style>
</head>
<body>
<div id="header">
  <h1 style="text-align: center;" class="style1"><a href="#00" class="style2">Ebookinspiringproject ™</a></h1>
</div>
<div id="navigation">
  <ul>
    <li><a href="./">Home</a></li>
    <li><a href="dmca">DMCA</a></li>
    <li><a href="contact">Contact</a></li>
  </ul>
</div>
<div id="content-wrapper">
  <div id="content">
    <p><a href="./?book=1542019958" class="drop-shadow"><img src="https://images-na.ssl-images-amazon.com/images/I/71GLzZjhMmL.jpg" width="100" height="150" alt="The Other Emily" class="captionated"/></a></p>
    <p><a href="./?book=1789096499" class="drop-shadow"><img src="https://images-na.ssl-images-amazon.com/images/I/81LoD65Jy6L.jpg" width="100" height="150" alt="Later" class="captionated"/></a></p>
    <p><a href="./?book=059331817X" class="drop-shadow"><img src="https://images-na.ssl-images-amazon.com/images/I/71FdiIFOP2L.jpg" width="100" height="150" alt="Klara and the Sun: A novel" class="captionated"/></a></p>
    <p><a href="./?book=1982115858" class="drop-shadow"><img src="https://images-na.ssl-images-amazon.com/images/I/71CedQlX1fL.jpg" width="100" height="150" alt="The Code Breaker: Jennifer Doudna, Gene Editing, and the Future of the Human Race" class="captionated"/></a></p>
    <hr/>
    <p><a href="./?book=1250077036" class="drop-shadow"><img src="https://images-na.ssl-images-amazon.com/images/I/81u3aJiUHLL.jpg" width="100" height="150" alt="Broken (in the best possible way)" class="captionated"/></a></p>
    <p><a href="./?book=1250776686" class="drop-shadow"><img src="https://images-na.ssl-images-amazon.com/images/I/91t4xIG9RUL.jpg" width="100" height="150" alt="Of Women and Salt: A Novel" class="captionated"/></a></p>
    <p><a href="./?book=168119628X" class="drop-shadow"><img src="https://images-na.ssl-images-amazon.com/images/I/91ajvO3vlnL.jpg" width="100" height="150" alt="A Court of Silver Flames (A Court of Thorns and Roses, 5)" class="captionated"/></a></p>
    <p><a href="./?book=0593329910" class="drop-shadow"><img src="https://images-na.ssl-images-amazon.com/images/I/61TSXeut93L.jpg" width="100" height="150" alt="Burn After Writing (Pink)" class="captionated"/></a></p>
    <hr/>
    <p><a href="./?book=0399175210" class="drop-shadow"><img src="https://images-na.ssl-images-amazon.com/images/I/714f4WSR9bL.jpg" width="100" height="150" alt="Burn After Writing" class="captionated"/></a></p>
    <p><a href="./?book=1250181909" class="drop-shadow"><img src="https://images-na.ssl-images-amazon.com/images/I/71hTq4t1PEL.jpg" width="100" height="150" alt="Let That Sh*t Go: A Journal for Leaving Your Bullsh*t Behind and Creating a Happy Life (Zen as F*ck Journals)" class="captionated"/></a></p>
    <p><a href="./?book=1250312345" class="drop-shadow"><img src="https://images-na.ssl-images-amazon.com/images/I/81CwCKvk-UL.jpg" width="100" height="150" alt="Finding Freedom: A Cook's Story; Remaking a Life from Scratch" class="captionated"/></a></p>
    <p><a href="./?book=059346527X" class="drop-shadow"><img src="https://images-na.ssl-images-amazon.com/images/I/91QclGg4BjL.jpg" width="100" height="150" alt="The Hill We Climb: An Inaugural Poem for the Country" class="captionated"/></a></p>
    <hr/>
    <p><a href="./?book=9780385348713" class="drop-shadow"><img src="https://s1.nyt.com/du/books/images/9780385348713.jpg" width="100" height="150" alt="THE SPLENDID AND THE VILE" class="captionated"/></a></p>
    <p><a href="./?book=9781538733301" class="drop-shadow"><img src="https://s1.nyt.com/du/books/images/9781538733301.jpg" width="100" height="150" alt="FORTITUDE" class="captionated"/></a></p>
    <p><a href="./?book=9781328566317" class="drop-shadow"><img src="https://s1.nyt.com/du/books/images/9781328566317.jpg" width="100" height="150" alt="THE LAST BOOK ON THE LEFT" class="captionated"/></a></p>
    <p><a href="./?book=9780735219090" class="drop-shadow"><img src="https://s1.nyt.com/du/books/images/9780735219090.jpg" width="100" height="150" alt="WHERE THE CRAWDADS SING" class="captionated"/></a></p>
    <hr/>
    <p><a href="./?book=9780062820181" class="drop-shadow"><img src="https://s1.nyt.com/du/books/images/9780062820181.jpg" width="100" height="150" alt="9780062820181" class="captionated"/></a></p>
    <p><a href="./?book=9780062976581" class="drop-shadow"><img src="https://s1.nyt.com/du/books/images/9780062976581.jpg" width="100" height="150" alt="9780062976581" class="captionated"/></a></p>
    <p><a href="./?book=9780062820150" class="drop-shadow"><img src="https://s1.nyt.com/du/books/images/9780062820150.jpg" width="100" height="150" alt="9780062820150" class="captionated"/></a></p>
    <p><a href="./?book=9780316423328" class="drop-shadow"><img src="https://s1.nyt.com/du/books/images/9780316423328.jpg" width="100" height="150" alt="9780316423328" class="captionated"/></a></p>
    <hr/>
    <p><a href="./?book=9781524714680" class="drop-shadow"><img src="https://s1.nyt.com/du/books/images/9781524714680.jpg" width="100" height="150" alt="9781524714680" class="captionated"/></a></p>
    <p><a href="./?book=9781481431873" class="drop-shadow"><img src="https://s1.nyt.com/du/books/images/9781481431873.jpg" width="100" height="150" alt="9781481431873" class="captionated"/></a></p>
    <p><a href="./?book=9780525707967" class="drop-shadow"><img src="https://s1.nyt.com/du/books/images/9780525707967.jpg" width="100" height="150" alt="9780525707967" class="captionated"/></a></p>
    <p><a href="./?book=9781534437333" class="drop-shadow"><img src="https://s1.nyt.com/du/books/images/9781534437333.jpg" width="100" height="150" alt="9781534437333" class="captionated"/></a></p>
    <hr/>
    <p><a href="./?book=9781492670025" class="drop-shadow"><img src="https://s1.nyt.com/du/books/images/9781492670025.jpg" width="100" height="150" alt="9781492670025" class="captionated"/></a></p>
    <p><a href="./?book=9781950785049" class="drop-shadow"><img src="https://s1.nyt.com/du/books/images/9781950785049.jpg" width="100" height="150" alt="9781950785049" class="captionated"/></a></p>
    <p><a href="./?book=9781492677697" class="drop-shadow"><img src="https://s1.nyt.com/du/books/images/9781492677697.jpg" width="100" height="150" alt="9781492677697" class="captionated"/></a></p>
    <p><a href="./?book=9781949520149" class="drop-shadow"><img src="https://s1.nyt.com/du/books/images/9781949520149.jpg" width="100" height="150" alt="9781949520149" class="captionated"/></a></p>
    <hr/>
    <p><a href="./?book=9781419740275" class="drop-shadow"><img src="https://s1.nyt.com/du/books/images/9781419740275.jpg" width="100" height="150" alt="9781419740275" class="captionated"/></a></p>
    <p><a href="./?book=9780062198679" class="drop-shadow"><img src="https://s1.nyt.com/du/books/images/9780062198679.jpg" width="100" height="150" alt="9780062198679" class="captionated"/></a></p>
    <p><a href="./?book=9781492669739" class="drop-shadow"><img src="https://s1.nyt.com/du/books/images/9781492669739.jpg" width="100" height="150" alt="9781492669739" class="captionated"/></a></p>
    <p><a href="./?book=9780062975676" class="drop-shadow"><img src="https://s1.nyt.com/du/books/images/9780062975676.jpg" width="100" height="150" alt="9780062975676" class="captionated"/></a></p>
  </div>
</div>
<div id="footer">
  <div id="meta">
    <div class="recent">
    <hr/>
  </div>
  </div>
  <div id="copyright" align="center">
  <p><strong>Copyright Disclaimer:This site does not store any files on its server. We only index and link to content provided by other sites. Please contact the content providers to delete copyright contents if any and email us, we'll remove relevant links or contents immediately.</strong></p></br>   
  <small>&copy; Established Since 2020 - 2021 Ebookinspiringproject ™ | All rights reserved.</small>
</div>
</div>
</div>
</body>
</html>
<?php	
}
  ?> 
