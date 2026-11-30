<?php
$db = new PDO("mysql:host=localhost;dbname=trouve1stage;charset=utf8", "root", "");
$db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);