<?php

$stack = [];
$top = 0;

function push(&$stack, &$top, $value){

    $stack[$top] = $value;
    $top++;

    echo $value . " pushed into stack<br>";

}

function pop(&$stack, &$top){

    if($top == 0){

        echo "Stack is empty<br>";

    }
    else{

        $top--;

        echo "Removed element: " . $stack[$top] . "<br>";

    }

}

function peek(&$stack, &$top){

    if($top == 0){

        echo "Stack is empty<br>";

    }
    else{

        echo "Top element: " . $stack[$top - 1] . "<br>";

    }

}

function display(&$stack, &$top){

    if($top == 0){

        echo "Stack is empty<br>";

    }
    else{

        echo "<h3>Stack Elements</h3>";

        for($i = $top - 1; $i >= 0; $i--){

            echo $stack[$i] . "<br>";

        }

    }

}
 

push($stack, $top, 10);
push($stack, $top, 20);
push($stack, $top, 30);
push($stack, $top, 40);

display($stack, $top);

peek($stack, $top);

pop($stack, $top);
pop($stack, $top);

display($stack, $top);
