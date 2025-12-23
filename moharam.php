
<html>

<body>
<?php 

    $binary = trim($_POST['bin'] ?? '');

if ($binary === '' || !preg_match('/^[01]+$/', $binary)) {
    die("Invalid input: only 0 and 1 allowed");
}
    $power= 0;
    $mul = 0  ; 
    for($i=strlen($binary)-1;$i>=0;$i--){
           $mul += pow(2,$power) *(int)$binary[$i]  ;
           $power++;          
    }


?>    

<h1 style="text-align:center;align-items:center;margin: 120px;"> <?php echo  $mul ?> </h1> 
</body>
</html>