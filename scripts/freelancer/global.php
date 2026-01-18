<?php
$actions = scandir("scripts/freelancer/classes/");
unset($actions[0]);
unset($actions[1]);

foreach($actions as $gets){
    include "classes/$gets";
}

$actions = scandir("scripts/freelancer/services/");
unset($actions[0]);
unset($actions[1]);

foreach($actions as $gets){
    include "services/$gets";
}





include "functions.php";
