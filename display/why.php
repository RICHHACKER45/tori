
<?php
$imageFileName = "jj.jpeg";
$validExtensions = array("jpg", "peg", "png", "gif");
$lastFourCharacters = substr($imageFileName, -3);
$lastFourCharacters = strtolower($lastFourCharacters);

if (in_array($lastFourCharacters, $validExtensions)) {
    echo "Valid image extension";
} else {
    echo "Invalid image extension";
}
?>


<html>
<head>
    
</head>
<body>

</body>
</html>


