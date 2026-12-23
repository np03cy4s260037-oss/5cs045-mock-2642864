<?php
require __DIR__ . '/connect.php';
?>
<html>
<head>
	 <link rel="stylesheet" href="style.css">
	<title><h1>mock exam</h1></title>
	<h1 class="title">mock exam</h1>
</head>
<body>
	<form action="/action_page.php">
  <label for="fname">snackName:</label><br>
  <input type="text" id="fname" name="fname" value="food"><br>
 <label for="quantity">price</label>
<input type="number" id="price" name="price" min="1" max="2000">
  <input type="submit" value="Submit">
</form> 
	
<div class="card">
	<div class="card1">
  <div class="header">
    <h1>Burger</h1>
  </div>

  <div class="container">
    <p>price is 230</p>
  </div>
</div>
	<div class="card2">
    <div class="header1">
    <h1>Pizza</h1>
  </div>

  <div class="containe1">
    <p>price is 500</p>

  </div>
</div>
</div>

</body>
</html>