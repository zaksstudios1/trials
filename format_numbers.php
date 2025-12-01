<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title></title>
</head>
<body>

    <?php 



function formatlikes($number){
    if($number >= 1000000000){
        echo round($number / 1000000000, 1) . "B"; //format in billions
    }
    elseif($number >= 1000000){
        echo round($number / 1000000, 1) . "M"; //format in millions
    }
    elseif($number >= 1000){
        echo round($number / 1000, 1) . "K"; //format in thousands
    }
    else{
        echo $number;
    }
   
}


$likes = 14500;

formatlikes($likes);


?>
</body>
</html>