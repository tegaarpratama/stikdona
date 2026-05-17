
$p = [Environment]::GetEnvironmentVariable('Path', 'Machine')
$p = $p -replace '(?i)[C|D]:\\xamppfolders?\\php;?', ''
$p = 'C:\xampp\php;' + $p
[Environment]::SetEnvironmentVariable('Path', $p, 'Machine')

