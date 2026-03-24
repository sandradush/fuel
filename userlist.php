<?php
$c=new PDO("mysql:host=127.0.0.1;dbname=spfuel","root","");
foreach($c->query("select userName,userPassword,userRole from users") as $r){
    echo implode(" | ",$r)."\n";
}
