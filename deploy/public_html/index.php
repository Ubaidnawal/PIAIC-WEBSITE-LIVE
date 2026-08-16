<?php
// Root redirect: sends pvafast.online/ → pvafast.online/Website/
// Your public site lives in /Website/; admin lives in /admin/.
// Remove this file only if you restructure so the site serves from the domain root.
header('Location: Website/', true, 301);
exit;
