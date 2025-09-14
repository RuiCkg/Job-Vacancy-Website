<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Assignment 1">
    <meta name="keywords" content="PHP">
    <meta name="author" content="Rui Chosa">
    <link rel="stylesheet" href="style/style.css">
    <title>About</title>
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
    <div class="form">
        <h1>About this assignment</h1>
        <!-- requirement 1  -->
        <div class="content-box">
            <div class="about">
                <h3>Part 1</h3>
                <ul>
                    <li>What is the PHP version installed in mercury? (Use PHP function to generate this answer)</li>
                    <h4>Answer:</h4>
                    <p>The PHP version installed in mercury is <?php echo phpversion(); ?></p>
                    <li>What tasks you have attempted or not completed.</li>
                    <h4>Answer:</h4>
                    <p>I have attempted and completed all the tasks.</p>
                    <li>What special features have you done, or attempted, in creating the site that we should
                        know about?</li>
                    <h4>Answer:</h4>
                    <p>On the Search Process Page, I have added advanced sorting features that allow users to sort all job listings by title, job ID, or closing date. 
                        These sorting options are available when no specific search criteria are selected and all jobs are displayed.
                        Additionally, I implemented a flexible search by job ID, where users can simply enter the number portion of the ID to find a job, without needing to type the full ID. 
                        The system also highlights any keywords entered in the general search field within the search results, 
                        making it easier for users to identify relevant information.</p>
                </ul>
            </div>
        </div>
        <!-- requirement 2  -->
        <div class="content-box">
            <div class="about">
                <h3>Part 2</h3>
                <li>What discussion points did you participated on in the unit’s discussion board for
                    Assignment 1? If you did not participate, state your reason</li>
                <h4>Answer:</h4>
                <p>No, I didn't participate because I personally didn't have anything to ask on the discussion board. And also, when it comes to someone else's questions, 
                    other studnets already answered to those questions.</p>
            </div>
        </div>
        <!-- requirement 3  -->
        <div>
            <div class='return-button'><a class='return-link' href='index.php'>Return to Home Page</a></div>
        </div>
    </div>
    <!-- footer  -->
    <footer>
        <p>&copy; Rui Chosa</p>
    </footer>
</body>

</html>