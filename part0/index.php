<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <pre>

    
    <?php
    
    $contents = file_get_contents(__DIR__.'/../data/index.json');

    $data = json_decode($contents,true);

    

var_dump($data[0]['city']);

// echo filesize(__DIR__.'/../data/dubai.json.bz2');

$dubai= json_decode(file_get_contents(	'compress.bzip2://'.__DIR__.'/../data/dubai.json.bz2'),true);
var_dump($dubai);
// phpinfo();
    
    ?>
    </pre>
</body>
</html>