<?php
$c = new mysqli("localhost", "root", "", "the game");
$c->set_charset("utf8");
if ($c->connect_error) {
  die("Connection failed: " . $c->connect_error);
}