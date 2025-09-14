<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Assignment 1">
    <meta name="keywords" content="PHP">
    <meta name="author" content="Rui Chosa">
    <link rel="stylesheet" href="style/style.css">
    <title>Home</title>
</head>

<body>
    <h1 class="header">Job Vacancy Posting System</h1>
    <!-- navbar  -->
    <nav>
        <ul class="list">
            <!-- Links to eacb pages -->
            <li class="content"><a class="btn" href="index.php">Home</a></li>
            <li class="content"><a class="btn" href="postjobform.php">Post a job vacancy</a></li>
            <li class="content"><a class="btn" href="searchjobform.php">Search for a job vacancy</a></li>
            <li class="content"><a class="btn" href="about.php">About this assignment</a></li>
        </ul>
    </nav>
    <!-- my information content  -->
    <!-- Section for displaying user information -->
    <div class="form">
        <h1>My Profile</h1>
        <div class="me">
            <img src="images/avatar.jpg" alt="avatar" class="float-right">
        </div>

        <div class="row">
            <div class="name">
                <p>Name: </p>
            </div>
            <div class="infor-name">
                <p>Rui Chosa</p> <!-- User's name -->

            </div>
        </div>

        <div class="row">
            <div class="name">
                <p>Student ID: </p>
            </div>
            <div class="infor-name">
                <p>104206242</p> <!-- Student ID -->
            </div>
        </div>

        <div class="row">
            <div class="name">
                <p>Email: </p>
            </div>
            <div class="infor-name">
                <!-- Email link for user -->
                <p class="mail"><a href="mailto:104206242@student.swin.edu.au">104206242@student.swin.edu.au</a></p>
            </div>
        </div>

        <!-- Declaration statement for assignment integrity -->
        <div class="row">
            <div class="desc">
                <p class="para">I declare that this assignment is my individual work. I have not worked collaboratively, nor
                    have I copied from any other student's work or from any other source</p>
            </div>
        </div>
    </div>
    <footer>
        <p>&copy; Rui Chosa</p>
    </footer>

</body>

</html>