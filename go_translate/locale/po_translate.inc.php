<?php
# © 2026, Carles Bataller Cucurella  [cucurella@gmail.com]

if ($lang == "ca") { $translation_file = "{$root}/locale/cat/LC_MESSAGES/default.po"; }
if ($lang == "es") { $translation_file = "{$root}/locale/esp/LC_MESSAGES/default.po"; }


// idioma content
if (file_exists("$translation_file")) {
	$IDIOMA_CONTENT = file("$translation_file");
	$IDIOMA_CONTENT = array_map('rtrim', $IDIOMA_CONTENT);
} else {
	$IDIOMA_CONTENT = false;
}


function T_($contenido) {
	global $IDIOMA_CONTENT;
	$key = -1;

	if (! $IDIOMA_CONTENT) {
		return $contenido;
	}

	$key = array_search("msgid \"$contenido\"", $IDIOMA_CONTENT);

	if ($key > -1) {
		$trad = $IDIOMA_CONTENT[$key + 1];
		$trad = str_replace("msgstr ", "", $trad, $num);
		$trad = str_replace("\"", "", $trad);

		if ($num == 1) {
			return $trad;
		} else {
			return $contenido;
		}
	}

	return $contenido;
}

?>
