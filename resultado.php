<?php

$nombre= $_GET['nom'];
$edad= $_GET['edad'];

$juan = ['juan'];
$edad35 =['35'];

if ($nombre== 'juan'){
    echo $edad + 35;
}

else{
    echo 'No coincide el nombre';
}
    

