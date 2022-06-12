<?php
if (empty($page_title)) { $page_title = "BagO'Stuff Catalog"; }
$tag_title = cleanup_text($page_title);
?>
<html>
<head>
<title><?php print $tag_title; ?></title>
</head>
<body bgcolor=white>

<h2><?php print $page_title; ?></h2>
