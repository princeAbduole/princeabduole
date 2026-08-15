<!DOCTYPE html>
<html>
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title>Credit card crime detection system</title>
<style type="text/css">
	body{
			font-family: sans-serif;
	 		font-weight: bold;
	 		font-size: 14px;
	 		text-transform: capitalize;
	 		z-index: 1;
	 		padding-bottom: 1000px;
	 		

		}
		.header{
			background-color: blue;
	 		color: black;
	 		font-family: sans-serif;
	 		font-weight: bold;
	 		font-size: 14px;
	 		margin-left: 0;
	 		padding: 15px;
	 		text-transform: capitalize;
	 		display: inline-block;
	 		z-index: 10;
 	}
 	button{
	 		background-color: blue;
	 		border: none;
	 		color: black;
	 		font-family: sans-serif;
	 		font-weight: bold;
	 		font-size: 14px;
	 		text-transform: capitalize;
	 		display: inline-flex;
	 		float: right;
	 		margin-bottom: 35px;
	 		padding: 15px;
	 		cursor: pointer;

 	}
 	button:hover{
	 		transition: 15s;
	 		opacity: 0.8;
	 		border-width: 15px;
	 		box-shadow: 10px;
	 		color: gray;

 	}
 	.topnav{
	 		background-color: blue;
	 		border-color: black;
	 		border-width: 15px;
	 		z-index: 10;
 	
 	}
 	.dashboard{
 			text-align: center;
 			color: black;
 			text-transform: capitalize;
 			
}	
			.h2{
				display: inline-block;
				margin-top: 5px;
				color: black;
			}
.container{
			background-color: blue;
			width: 300px;
			text-transform: capitalize;
			text-align: center;
			padding-top: 15px ;
			padding-bottom: 15px;
			margin-bottom: 10px;
			border-color: ;
			display: flex;
			justify-content: center;
}
input{
			width: 290px;
			margin-bottom: 10px;
			margin-top: 10px;
			text-transform: capitalize;
			height: 30px;

			
}
fieldset{
			margin-top: 10px;
			width: 300px;
			display: inline-grid;
			grid-template-rows: right;
			align-items: center;
			margin-right: 50px;
			margin-left: 60px;
			border: 5px solid blue;
			border-radius: 10px;

	}

.withdraw{
		background-color: blue;
		color: black;
		text-transform: capitalize;
		border: none;
		border-radius: 5px;
		width: 100px;
		text-align: center;

}
.withdraw:hover{
		transition: 1s;
		opacity: 0.5;
}

.setting{
		background-color: lightseagreen;
		color: black;
		margin-button: 50px;
		padding-top: 20px;
		text-align: center;
		height: 34px;


}
.update{
		margin-top: 10px;
		color: black;
		background-color: lightseagreen;
		padding-left: 25px;
		width: 100px;
		border-radius: 10px;

}
.update:hover{
		opacity: 0.5;
}
.transaction-limit{
		width: 300px;
}
.per-transaction-limit{
		padding-top: 50px;


}
input{
			width: 290px;
			margin-bottom: 10px;
			margin-top: 10px;
			text-transform: capitalize;
			height: 30px;

			
}
fieldset{
			margin-top: 10px;
			width: 300px;
			display: inline-grid;
			grid-template-rows: right;
			align-items: center;
			margin-right: 50px;
			margin-left: 60px;
			border: 5px solid blue;
			border-radius: 10px;

	}
</style>
</head>
<body>
	
	<header>
		<div class="topnav">
		<div class="header">credit card fraud detection system</div>

		<button typpe="Next" name="login" onclick="

alert('welcome');
		">logout</button>
		<button typpe="Next" name="history">history</button>
		<button typpe="Next" name="setting">setting</button>
		<button typpe="Next" name="home">home</button>	
		</div>
		<div class="dashboard">
		<p class="h2"><h2>dashboard</h2></p>
		<p>Authorized card number 5531886652142950, pin code: 3310</p>
		<p>login email: tester@gmail.com, password: 12345</p>
</div>
</header>
<div class="Banks">
<fieldset>
<div class="container">unity bank branch
</div>
<label for="card number">card number</label><br/>
<input type="number" placeholder="card number"><br/>
<label>your pin</label><br/>
<input type="password" placeholder="password">
<br/>
<button class="withdraw">withdraw</button> 
<br/>
</fieldset>
<fieldset>
<div class="container">gt bank branch
</div>
<label for="card number">card number</label><br/>
<input type="number" placeholder="card number"><br/>
<label>your pin</label><br/>
<input type="password" placeholder="password">
<br/>
<button class="withdraw">withdraw</button> 
<br/>
</fieldset>	
<fieldset>
<div class="container">first bank branch
</div>
<label for="card number">card number</label><br/>
<input type="number" placeholder="card number"><br/>
<label>your pin</label><br/>
<input type="password" placeholder="password">
<br/>
<button class="withdraw">withdraw</button> 
</fieldset>
</div>
</body>
</html>
