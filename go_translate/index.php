<?php
# Copyright © 2026 Carles Bataller <cucurella@gmail.com>
# http://www.cucurella.net

include("language.inc.php");
include("lang.inc.php");


// cap
include("cap.inc.php");
print "<h3>go_translate speed test (po_translate.inc.php)</h3>\n\n";


print T_("Please select a font!"); print "<br>\n";
print T_("Actual font"); print "<br>\n";
print T_("Download and unzip fonts"); print "<br>\n";
print T_("Other actions with themes and fonts."); print "<br>\n";
print T_("Admin themes and fonts"); print "<br>\n";
print T_("upload theme file"); print "<br>\n";
print T_("Compress and download"); print "<br>\n";
print T_("actual theme"); print "<br>\n";
print T_("+ INFO themes and fonts"); print "<br>\n";
print T_("Visibility borders divs."); print "<br>\n";
print T_("Pending finish upgrades."); print "<br>\n";
print T_("clic here"); print "<br>\n";
print T_("for finish upgrade"); print "<br>\n";
print T_("Found upgrade !"); print "<br>\n";
print T_("Downloading"); print "<br>\n";
print T_("Apply upgrade now"); print "<br>\n";
print T_("size is 0"); print "<br>\n";
print T_("No upgrades."); print "<br>\n";
print T_("check now"); print "<br>\n";
print T_("It has been successfully updated!"); print "<br>\n";
print T_("updating: unzip error."); print "<br>\n";
print T_("File  not found."); print "<br>\n";
print T_("Very large files !"); print "<br>\n";
print T_("selected files!"); print "<br>\n";

?>

<script type="text/javascript">
window.onload = function () {
	const performanceTiming = performance.timing;
	const navigationStart = performanceTiming.navigationStart;
	const loadEventStart = performanceTiming.loadEventStart;
	const pageLoadTime = loadEventStart - navigationStart;
	document.getElementById("loadtime").innerHTML = "Page load time is <b>" + pageLoadTime + "</b> ms";
}
</script>

<p id="loadtime">Loading...</p>

<p>&nbsp;</p>
<p><a href="other_dir/index.php" target="_blank">other_dir/index.php</a></p>

<p>&nbsp;</p>
</body>
</html>
