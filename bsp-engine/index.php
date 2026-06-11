<?php

// Convenience redirect for environments (e.g. XAMPP htdocs) where this
// folder is hit directly instead of /bsp-engine/public/.

header('Location: public/index.php');
exit;
