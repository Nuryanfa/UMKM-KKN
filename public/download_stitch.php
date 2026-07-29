<?php
$urls = [
    'beranda.html' => 'https://contribution.usercontent.google.com/download?c=CgthaWRhX2NvZGVmeBJ7Eh1hcHBfY29tcGFuaW9uX2dlbmVyYXRlZF9maWxlcxpaCiVodG1sXzAwMDY1N2E3MGE3MzAxYjgwNzc5YTRhODllM2Q0ZWViEgsSBxC9qe7h-Q8YAZIBIwoKcHJvamVjdF9pZBIVQhM4MTQyMTU2MzU1MzMxMTA1NTMz&filename=&opi=89354086',
    'katalog.html' => 'https://contribution.usercontent.google.com/download?c=CgthaWRhX2NvZGVmeBJ7Eh1hcHBfY29tcGFuaW9uX2dlbmVyYXRlZF9maWxlcxpaCiVodG1sXzAwMDY1N2E3MmU3MDc4ZGYwOTI1ZDNhNjBlM2FhMjhlEgsSBxC9qe7h-Q8YAZIBIwoKcHJvamVjdF9pZBIVQhM4MTQyMTU2MzU1MzMxMTA1NTMz&filename=&opi=89354086',
    'detail.html' => 'https://contribution.usercontent.google.com/download?c=CgthaWRhX2NvZGVmeBJ7Eh1hcHBfY29tcGFuaW9uX2dlbmVyYXRlZF9maWxlcxpaCiVodG1sXzAwMDY1N2E3NGU1ZGY2YzAwODlhZjZmZDA0MGRhOTU5EgsSBxC9qe7h-Q8YAZIBIwoKcHJvamVjdF9pZBIVQhM4MTQyMTU2MzU1MzMxMTA1NTMz&filename=&opi=89354086',
    'keranjang.html' => 'https://contribution.usercontent.google.com/download?c=CgthaWRhX2NvZGVmeBJ7Eh1hcHBfY29tcGFuaW9uX2dlbmVyYXRlZF9maWxlcxpaCiVodG1sXzAwMDY1N2E3NTZmYjU3MjcwMmQzYzZkYjYxMGMwOGM5EgsSBxC9qe7h-Q8YAZIBIwoKcHJvamVjdF9pZBIVQhM4MTQyMTU2MzU1MzMxMTA1NTMz&filename=&opi=89354086'
];

$dir = 'C:/Users/Lenovo/.gemini/antigravity-ide/brain/607c93c0-9679-42a6-b561-a744f4572dce/scratch/';
if (!is_dir($dir)) {
    mkdir($dir, 0777, true);
}

foreach ($urls as $file => $url) {
    echo "Downloading $file...\n";
    $html = file_get_contents($url);
    if ($html) {
        file_put_contents($dir . $file, $html);
        echo "Saved to $dir$file\n";
    } else {
        echo "Failed to download $file\n";
    }
}
echo "Done.";
