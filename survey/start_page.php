<?php
/*
********************************************************
*** This script from MySQL/PHP Database Applications ***
***         by Jay Greenspan and Brad Bulger         ***
***                                                  ***
***   You are free to resuse the material in this    ***
***   script in any manner you see fit. There is     ***
***   no need to ask for permission or provide       ***
***   credit.                                        ***
********************************************************
*/

/*
Application: Survey
Described in: Chapter 9
Name: start_page.php
Purpose: This script opens an HTML page and prints out a page title.

It is accessed by an include statement in each page of this application.

*/

if (empty($page_title)) { $page_title = "User Survey"; }

?>
<html>
<title><?php print $page_title; ?></title>
<head>
</head>
<body bgcolor=white>

<h2><?php print $page_title; ?></h2>
