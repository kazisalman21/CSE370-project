<!DOCTYPE html>
<html>
    <head>
        <meta charset="utf-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <title> LOG IN</title>
        <meta name="description" content="">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <link rel="stylesheet" href="login_design.css">
    </head>
    <body>
    
<div class="container" id="container">
	<div class="form-container sign-up-container">
        <!-- Sign Up form -->
            <form action="#">
                <h1>Create Account</h1>
          
                <span>or use your email for registration</span>
                <input type="text" placeholder="Name" />
                <input type="text" placeholder="ID" />
                <input type="email" placeholder="Email" />
                <input type="password" placeholder="Password" />
                <button>Sign Up</button>
            </form>
	</div>
    <!-- Sign In form -->
        <div class="form-container sign-in-container">
            <form action="signin.php" method="post">
                <h1>Sign in</h1>
              <input type="email" name="fname" placeholder="Email" />
              <input type="password" name="pass" placeholder="Password" />
                <!-- <a href="#">Forgot your password?</a> -->
                <button type="submit" value="Sign in" >Sign In</button>
                <button type="submit" value="Sign in" style="margin-top: 10px;" >Admin</button>
            </form>
	</div>
	<div class="overlay-container">
		<div class="overlay">
			<div class="overlay-panel overlay-left">
				<h1>Welcome Back!</h1>
				<p>To keep connected with us please login with your personal info</p>
				<button class="ghost" id="signIn">Sign In</button>
			</div>
			<div class="overlay-panel overlay-right">
				<h1>Hello, Friend!</h1>
                <br></br>
			
				<button class="ghost" id="signUp">Sign Up</button>
			</div>
		</div>
	</div>
</div>
        
        <script src="script.js" async defer></script>
    </body>
</html>

