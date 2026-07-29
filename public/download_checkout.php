<?php
$url = 'https://contribution.usercontent.google.com/download?c=CgthaWRhX2NvZGVmeBJ7Eh1hcHBfY29tcGFuaW9uX2dlbmVyYXRlZF9maWxlcxpaCiVodG1sXzAwMDY1N2E0N2ZhNTIwZWQwMzM4NWIyNmI1MDQ4ZDFmEgsSBxC9qe7h-Q8YAZIBIwoKcHJvamVjdF9pZBIVQhM4MTQyMTU2MzU1MzMxMTA1NTMz&filename=&opi=89354086';
$html = file_get_contents($url);
file_put_contents(__DIR__ . '/../storage/app/stitch_checkout.html', $html);
echo "Done";
