<?php
echo "<pre>";
exec('git status 2>&1', $output, $return_var);
echo "Status:\n" . implode("\n", $output) . "\n\n";

exec('git add . 2>&1', $output2);
exec('git commit -m "feat: Add component architecture and admin forms" 2>&1', $output3);
echo "Commit:\n" . implode("\n", $output3) . "\n\n";

exec('git checkout -b feature/public-pages-integration 2>&1', $output4, $return_var4);
echo "Branch:\n" . implode("\n", $output4) . "\n\n";
echo "</pre>";
