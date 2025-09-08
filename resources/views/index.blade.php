<!DOCTYPE html>
<html lang="en">
<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<title>Home | Meet Group Chat</title>
	<link rel="stylesheet" href="css/index.css">
</head>
<body>
	<main>

		<nav>
			<img src="images/logo.png" alt="logo image" class="logo">
		</nav>

		<header>
			<div class="banner-img">
				<img src="images/banner_left_side.png" alt="">
			</div>
			<div class="banner-text">
				<h1>Group Chat <br> for Everyone</h1>
				<p>Meet makes it easy to connect with others face-to-face virtually and collaborate across any device.</p>
				<button id="btn">Download App</button>
			</div>
			<div class="banner-img">
				<img src="images/banner_right_side.png" alt="">
			</div>
		</header>

		<div class="title">
			<h2>join us</h2>
		</div>

		<div class="sub-title">
			<h1>Create an account.</h1>
			<p id="welcomeMessage" style="background: #e6f4ea; font-weight: bold; text-align: center; padding: 10px; border-radius: 5px; display: none; color: #2e7d32;"></p>
		</div>
		<div class="form-box">
			<!-- Form to create an account -->
			<form action="{{route('student.store')}}" method="POST">
							@csrf
				  <div>
               <label for="name">Name:</label>
               <input type="text"  name="name" >
                  </div>
    <div>
        <label for="email">Email:</label>
        <input type="email"  name="email" >
    </div>

    <div>
        <label for="date_of_birth">Date of Birth:</label>
        <input type="date"  name="date_of_birth">
    </div>
    <div>
        <label for="is_male">Is Male:</label>
        <input type="checkbox"  name="is_male" value="1">
    </div>
    <button type="submit">Submit</button>
    </form>
			


		<footer>
			<h2>Experiencing more together</h2>
			<p>&copy; Business Computing — WAD Exam 2025</p>			
		</footer>
	</main>

	<script src="js/shift1.js"></script>
</body>
</html>