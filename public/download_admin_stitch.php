<?php
$screens = [
    'admin_kategori' => 'https://contribution.usercontent.google.com/download?c=CgthaWRhX2NvZGVmeBJ7Eh1hcHBfY29tcGFuaW9uX2dlbmVyYXRlZF9maWxlcxpaCiVodG1sXzAwMDY1N2E4ZWE3ZGEwNTUwMzM4NWIyNmI1MDQ4ZDFmEgsSBxC9qe7h-Q8YAZIBIwoKcHJvamVjdF9pZBIVQhM4MTQyMTU2MzU1MzMxMTA1NTMz&filename=&opi=89354086',
];

$dir = 'C:/Users/Lenovo/.gemini/antigravity-ide/brain/607c93c0-9679-42a6-b561-a744f4572dce/scratch/';

foreach ($screens as $name => $url) {
    echo "Downloading $name...\n";
    $content = file_get_contents($url);
    if ($content) {
        file_put_contents($dir . $name . '.html', $content);
        echo "Saved to {$name}.html\n";
    } else {
        echo "Failed to download $name\n";
    }
}
echo "Done.\n";
