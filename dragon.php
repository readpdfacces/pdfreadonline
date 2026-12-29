<?php 
$isbn = str_replace(array( '\'', '"', ',' , ';', '<', '>', '*', '#', '(', ')' ), '', $isbn1);
$pagea = ('https://www.goodreads.com/book/isbn/'.$isbn.'?key=3oX0qVm2JXJognJ59LcHA');
$page = file_get_contents($pagea);
$xml = simplexml_load_string($page,'SimpleXMLElement', LIBXML_NOCDATA);
$js = json_encode($xml);
$data = json_decode($js, 1);
$title = $data['book']['title'];
$new = $data['book']['isbn'];
$gambar3 = ('https://m.media-amazon.com/images/P/'.$new.'.jpg');
$gambar1 = $data['book']['image_url'];
$gambar2 = str_replace(array('._SX98_.jpg','._SY160_.jpg'), '.jpg', $gambar1);
$gambar = str_replace(array('https://s.gr-assets.com/assets/nophoto/book/111x148-bcc042a9c91a29c1d680899eff700a03.png','https://s.gr-assets.com/assets/nophoto/book/111x148-bcc042a9c91a29c1d680899eff700a03.png'), "$gambar3", $gambar2);
$author = $data['book']['authors']['author']['name'];
$authorIMG = $data['book']['authors']['author']['name']['image_url'];
$publiser = $data['book']['publisher'];
$tanggal1 = $data['book']['publication_year'];
$tanggal = str_replace(array('Array','none'), 'N/A', $tanggal1);
$page = $data['book']['num_pages'];
$deskripsi = $data['book']['description'];
$keyword = str_replace(array('#','&'), '+', $title);
//$offer = "https://fbmedia-bls.com/get?cid=3654&kw=".urlencode($keyword);
//$offerread = "https://fbmedia-bls.com/get?cid=3654&kw=".urlencode($keyword);

$offer = "https://www.8pp33.com/scripts/un981c6l?a_aid=62aac1cd&a_bid=e86303d4&chan=mama";
$offerread = "https://www.8pp33.com/scripts/un981c6l?a_aid=62aac1cd&a_bid=e86303d4&chan=mama";


?>