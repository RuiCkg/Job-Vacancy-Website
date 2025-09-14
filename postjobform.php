<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Assignment 1">
    <meta name="keywords" content="PHP">
    <meta name="author" content="Rui Chosa">
    <link rel="stylesheet" href="style/style.css?v=1">
    <title>Post</title>
</head>

<body>
    <h1 class="header">Job Vacancy Posting System</h1>
    <!-- navbar  -->
    <nav>
        <ul class="list">
            <!-- Links to each pages -->
            <li class="content"><a class="btn" href="index.php">Home</a></li>
            <li class="content"><a class="btn" href="postjobform.php">Post a job vacancy</a></li>
            <li class="content"><a class="btn" href="searchjobform.php">Search for a job vacancy</a></li>
            <li class="content"><a class="btn" href="about.php">About this assignment</a></li>
        </ul>
    </nav>
    <!-- post job form  -->
    <form action="postjobprocess.php" method="post">
        <div class="form">
            <h1>Post Job Form</h1>
            <!-- enter position ID and title field  -->
            <div>
                <div class="row-postjob">
                    <label for="posID" class="font">Position ID:</label>
                    <input type="text" id="posID" name="posID" placeholder="e.g. ID001">
                </div>
                <div class="row-postjob">
                    <label for="title" class="font">Title:</label>
                    <input type="text" id="title" name="title" placeholder="e.g. IT Manager">
                </div>
            </div>
            <!-- enter job description  -->
            <div class="row-postjob">
                <label for="desc" class="font">Description:</label>
                <textarea id="desc" name="desc" rows="4" cols="75" placeholder="e.g. This position promotes and supports the use of information technology throughout the organisation."></textarea>
            </div>
            <!-- enter closing date  -->
            <div>
                <div class="row-postjob">
                    <label for="date" class="font">Closing Date:</label>
                    <input type="text" id="date" name="date" value="<?php echo date('d/m/y') ?>"> <!-- date value set to current day  -->
                </div>
            </div>
            <!-- choose job position. radio input type  -->
            <div class="radio-postjob">
                <label for="position" class="font">Position:</label><br>
                    <input type="radio" id="fTime" name="position" value="Full Time">
                    <label for="fTime">Full Time</label>
                    <input type="radio" id="pTime" name="position" value="Part Time">
                    <label for="pTime">Part Time</label>
            </div>
            <!-- choose contract option. radio input type  -->
            <div class="radio-postjob">
                <label for="contract" class="font">Contract:</label><br>
                    <input type="radio" id="onGoing" name="contract" value="On-going">
                    <label for="onGoing">On-going</label>
                    <input type="radio" id="fTerm" name="contract" value="Fixed Term">
                    <label for="fTerm">Fixed Term</label>
            </div>
            <!-- choose location option. radio input type  -->
            <div class="radio-postjob">
                <label for="location" class="font">Location:</label><br>
                    <input type="radio" id="onSite" name="location" value="On-site">
                    <label for="onSite">On-site</label>
                    <input type="radio" id="remote" name="location" value="Remote">
                    <label for="remote">Remote</label>
            </div>
            <!-- choose application method. checkbox input type  -->
            <div class="radio-postjob">
                <label for="application" class="font">Accept Application by:</label><br>
                    <input type="checkbox" id="post" name="applications[]" value="Post">
                    <label for="post">Post</label>
                    <input type="checkbox" id="email" name="applications[]" value="Email">
                    <label for="email">Email</label>
            </div><br>
            <!-- submit and reset button  -->
            <div class="button-post">
                <button type="submit">Post</button>
            </div>
            <!-- return to home page button  -->
            <div class="return-button">
                <a class="return-link" href="index.php">Return to Home Page</a>
            </div>
        </div>
    </form>
    <!-- footer  -->
    <footer>
        <p>&copy; Rui Chosa</p>
    </footer>
</body>

</html>