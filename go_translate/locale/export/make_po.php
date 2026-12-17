<?php
# © 2010-2020, Carles Bataller Cucurella  [cucurella@gmail.com]


// CONFIG
$basePath = "../../..";

$langOrig = "english";
$langTrad = "es_ES";

$lastTranslator = "Carles Bataller <cucurella@gmail.com>";





// use
if (isset($argv[1])) {
	$entrada = $argv[1];
} else {
	print "\n";
	print "USE: php " . $argv[0] . " filename.txt > filename.po\n\n";
	print "EXAMPLE:\n";
	print "php " . $argv[0] . " ../esp/LC_MESSAGES/default.txt > ../esp/LC_MESSAGES/default.po\n";
	print "php " . $argv[0] . " ../cat/LC_MESSAGES/default.txt > ../cat/LC_MESSAGES/default.po\n\n";
	exit;
}


if (file_exists("$entrada")) {
	$CONTENT = file("$entrada");
} else {
	print "\nERROR: File $entrada not found\n";
	exit;
}





function unique_multidim_array($array, $key) {
	$temp_array = array();
	$i = 0;
	$key_array = array();

	foreach($array as $val) {
		if (! in_array($val[$key], $key_array)) {
			$key_array[$i] = $val[$key];
			$temp_array[$i] = $val;
		}
		$i++;
	}
	return $temp_array;
}






// create array DADES[]
$num = count($CONTENT);
$num--;


for ($a = 0; $a <= $num; $a = $a + 3) {

	$linea1 = $CONTENT[$a];
	$orig = rtrim($linea1);

	if (strlen($orig) > 0) {
		$linea2 =  $CONTENT[$a + 1];
		$trad = rtrim($linea2);

		$DADES[] = array('ORIG' => "$orig", 'TRAD' => "$trad");
	} else {
		next;
	}
}



// repetits a ORIG
$DADES_UNIQ = unique_multidim_array($DADES,'ORIG'); 





// print cap
$cont = "msgid \"\"\n";
$cont .= "msgstr \"\"\n";
$cont .= "\"Project-Id-Version: {$langOrig}\\n\"\n";
$cont .= "\"POT-Creation-Date: 2020-10-27 10:10+0100\\n\"\n";
$cont .= "\"PO-Revision-Date: 2020-10-27 10:18+0100\\n\"\n";
$cont .= "\"Last-Translator: {$lastTranslator}\\n\"\n";
$cont .= "\"Language-Team: \\n\"\n";
$cont .= "\"Language: {$langTrad}\\n\"\n";
$cont .= "\"MIME-Version: 1.0\\n\"\n";
$cont .= "\"Content-Type: text/plain; charset=UTF-8\\n\"\n";
$cont .= "\"Content-Transfer-Encoding: 8bit\\n\"\n";
$cont .= "\"X-Generator: Poedit 1.8.13\\n\"\n";
$cont .= "\"X-Poedit-Basepath: {$basePath}\\n\"\n";
$cont .= "\"Plural-Forms: nplurals=2; plural=(n != 1);\\n\"\n";
$cont .= "\"X-Poedit-SourceCharset: UTF-8\\n\"\n";
$cont .= "\"X-Poedit-KeywordsList: T_\\n\"\n";
$cont .= "\"X-Poedit-SearchPath-0: .\\n\"\n";
$cont .= "\n";

print "$cont";




// print data
$n = 1;

foreach ($DADES_UNIQ as $key => $valor) {
	$origin = $valor['ORIG'];
	$traduc = $valor['TRAD'];


	print "#: {$n}\n";
	print "msgid \"{$origin}\"\n";
	print "msgstr \"{$traduc}\"\n";
	print "\n";

	$n++;
}

?>
