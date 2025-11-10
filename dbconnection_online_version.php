<?php
$c = new mysqli("sql113.epizy.com", "epiz_32927740", "V2w2lJE3pYOzbkJ", "epiz_32927740_pitanja");
$c->set_charset("utf8");
if ($c->connect_error) {
  die("Connection failed: " . $c->connect_error);
}