<?php


function e($value){
    return htmlspecialchars($value,ENT_QUOTES,'UTF-8');
}

function videourl(){
    $videopath = dirname('/../AirQualityProject/part1/videos/ "" /');
    // $videopath = realpath('/../AirQualityProject/part1/videos/');

    echo $videopath;
}

?>