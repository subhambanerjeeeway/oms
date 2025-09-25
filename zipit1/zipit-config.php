<?php 
###############################################################
# Zipit Backup Utility
###############################################################
# Developed by Jereme Hancock for Cloud Sites
# Visit http://zipitbackup.com for updates
############################################################### 

// Zipit Backup Utility -- Be sure to change the password!!
$zipituser = "7sRLHI5XXIRZZFR1skoz";
$password = "S2A2HTOQHbj3M9sl9wsx";

// Cloud Files API -- Required!!
$username = "ewaycorpadmin";
$key = "f7e7a3ec0408b7bed3af4c32eb3146fd";

// Zipit Auto Hash
$auto_hash = "0e929f9ef697";

// determine datacenter for storage
$string = $_SERVER["PHP_DOCUMENT_ROOT"];
    $pos = strpos($string, "dfw");
    if ($pos == false) {
        $datacenter = "ORD";
    } else {
        $datacenter = "DFW";
    }

?>