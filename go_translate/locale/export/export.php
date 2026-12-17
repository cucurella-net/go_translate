<?php
# © 2010-2020, Carles Bataller Cucurella  [cucurella@gmail.com]


if (isset($argv[1])) {
	$entrada = $argv[1];
} else {
	print "\n";
	print "USE: php " . $argv[0] . " filename.po > filename.txt\n\n";
	print "EXAMPLE:\n";
	print "php " . $argv[0] . " ../esp/LC_MESSAGES/default.po > ../esp/LC_MESSAGES/default.txt\n";
	print "php " . $argv[0] . " ../cat/LC_MESSAGES/default.po > ../cat/LC_MESSAGES/default.txt\n\n";
	exit;
}


if (file_exists("$entrada")) {
	$CONTENT = file("$entrada");
} else {
	print "\nERROR: File $entrada not found\n";
	exit;
}


foreach ($CONTENT as $linea) {
	$linea = rtrim($linea);
	
	$string6 = substr($linea, 0, 6);
	$string7 = substr($linea, 0, 7);
	
	if ($string6 == "msgid ") {
		$orig = $linea;
		$orig = str_replace($string6, "", $orig);
		$orig = str_replace("\"", "", $orig);
		print "{$orig}\n";
	}

	if ($string7 == "msgstr ") {
		$trad = $linea;
		$trad = str_replace($string7, "", $trad);
		$trad = str_replace("\"", "", $trad);
		print "{$trad}\n\n";
	}
}

?>

