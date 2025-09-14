<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Assignment 1">
    <meta name="keywords" content="PHP">
    <meta name="author" content="Rui Chosa">
    <link rel="stylesheet" href="style/style.css">
    <title>Search</title>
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

    <form action="searchjobprocess.php" method="get">
        <div class="form">
            <h1>Search Job by</h1>
            <!-- common search  -->
            <div>
                <div class="row-postjob">
                    <label for="keyword" class="font">Search:</label>
                    <input type="text" id="keyword" name="keyword" placeholder="search by keywords">
                </div>
            </div>
            <!-- search by ID  -->
            <div>
                <div class="row-postjob">
                    <label for="jobID" class="font">Job ID:</label>
                    <input type="text" id="jobID" name="jobID" placeholder="e.g. 001">
                </div>
            </div>
            <!-- search by title  -->
            <div>
                <div class="row-postjob">
                    <label for="jobTitle" class="font">Job Title:</label>
                    <input type="text" id="jobTitle" name="jobTitle" placeholder="e.g. IT Manager">
                </div>
            </div>
            <!-- search by position -->
            <div class="radio-postjob">
                <label for="position" class="font">Job Position:</label><br>
                <input type="checkbox" id="fTime" name="jobPosition[]" value="Full Time">
                <label for="fTime">Full Time</label>
                <input type="checkbox" id="pTime" name="jobPosition[]" value="Part Time">
                <label for="pTime">Part Time</label>
                </span>
            </div>
            <!-- search by contract  -->
            <div class="radio-postjob">
                <label for="contract" class="font">Job Contract:</label><br>
                    <input type="checkbox" id="onGoing" name="jobContract[]" value="On-going">
                    <label for="onGoing">On-going</label>
                    <input type="checkbox" id="fTerm" name="jobContract[]" value="Fixed Term">
                    <label for="fTerm">Fixed Term</label>
            </div>
            <!-- search by application  -->
            <div class="radio-postjob">
                <label for="application" class="font">Job Application: </label><br>
                    <input type="checkbox" id="post" name="jobApplication[]" value="Post">
                    <label for="post">Post</label>
                    <input type="checkbox" id="email" name="jobApplication[]" value="Email">
                    <label for="email">Email</label>
            </div>
            <!-- search by location  -->
            <div class="radio-postjob">
                <label for="location" class="font">Job Location:</label><br>
                    <input type="checkbox" id="onSite" name="jobLocation[]" value="On-site">
                    <label for="onSite">On-site</label>
                    <input type="checkbox" id="remote" name="jobLocation[]" value="Remote">
                    <label for="remote">Remote</label>
                </span>
            </div><br>
            <!-- submit and reset form button  -->
            <div class="button-post">
                <button type="submit">Search</button>
            </div>
            <!-- return to home page button -->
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