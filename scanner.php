<?php
function scanFolder($path) {
    $files = scandir($path);
    
    foreach ($files as $file) {
        if ($file === '.' || $file === '..') {
            continue;
        }
        
        echo "File: " . $file . "<br>";
        
        if (is_dir($path . '/' . $file)) {
            scanFolder($path . '/' . $file);
        }
    }
}
?>