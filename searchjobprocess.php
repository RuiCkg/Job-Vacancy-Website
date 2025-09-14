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
    <?php
    // permissions mask
    umask(0007);
    $dir = "../../data/jobs/";
    // create directory if it doesn't exist
    if (!file_exists($dir)) {
        mkdir($dir, 02770, true);
    }
    $filename = $dir . 'positions.txt';

    // function to display nav buttons and footer
    function displayButtonAndFooter()
    {
        echo "<div class='button-group'>";
        echo "<div class='return-button'><a class='return-link' href='index.php'>Return to Home Page</a></div>";
        echo "<div class='return-button'><a class='return-link' href='searchjobform.php'>Back to Search Page</a></div>";
        echo "<footer><p>&copy; Rui Chosa</p></footer>";
        echo "</div>";
    }

    // function to read job data from the file and parses it into an array
    function readDataFromFile($filename)
    {
        $data = [];
        if (file_exists($filename)) {
            $jobData = file($filename, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
            foreach ($jobData as $line) {
                $fields = explode("\t", $line);
                if (count($fields) < 9) continue; // ensure 9 columns
                $applicationMethods = [];
                if (trim($fields[7]) === "Yes") $applicationMethods[] = "Post";
                if (trim($fields[8]) === "Yes") $applicationMethods[] = "Email";
                $data[] = [
                    'posID' => $fields[0],
                    'title' => $fields[1],
                    'desc' => $fields[2],
                    'date' => $fields[3],
                    'position' => $fields[4],
                    'contract' => $fields[5],
                    'location' => $fields[6],
                    'application' => $applicationMethods
                ];
            }
        } else {
            return false;
        }
        return $data;
    }

    // function to sort jobs by future to today 
    function sortByDate($job1, $job2)
    {
        $date1 = DateTime::createFromFormat('d/m/y', $job1['date']);
        $date2 = DateTime::createFromFormat('d/m/y', $job2['date']);
        if ($date1 < $date2) return 1;
        if ($date1 > $date2) return -1;
        return 0;
    }

    // function to highlight search keywords in the displayed text
    function highlightSearchWord($text, $keyword)
    {
        $keyword = preg_quote($keyword, '/');
        $keywordArray = explode(' ', $keyword);
        $pattern = implode('|', $keywordArray);
        return preg_replace('/(' . $pattern . ')/iu', '<span class="highlighted-word">$1</span>', $text);
    }

    // function to check if a job matches the search criteria
    function searchMatchesJob($data, $keyword, $posID, $title, $position, $contract, $location, $application)
    {
        $matches = [];
        foreach ($data as $job) {
            $match = true;
            // keyword search (check all fields)
            if (!empty($keyword)) {
                $keywordWords = explode(" ", $keyword);
                $found = false;
                foreach ($keywordWords as $word) {
                    if (
                        stripos($job['title'], $word) !== false ||
                        stripos($job['desc'], $word) !== false ||
                        stripos($job['posID'], $word) !== false ||
                        stripos($job['location'], $word) !== false ||
                        stripos($job['position'], $word) !== false ||
                        stripos($job['contract'], $word) !== false ||
                        stripos(implode(",", $job['application']), $word) !== false
                    ) {
                        $found = true;
                        break;
                    }
                }
                if (!$found) $match = false;
            }
            if (!empty($title) && stripos($job['title'], $title) === false) $match = false;
            if (!empty($posID) && stripos($job['posID'], $posID) === false) $match = false;
            if (!empty($position) && !in_array($job['position'], $position)) $match = false;
            if (!empty($contract) && !in_array($job['contract'], $contract)) $match = false;
            if (!empty($location) && !in_array($job['location'], $location)) $match = false;
            if (!empty($application) && !array_intersect($application, $job['application'])) $match = false;
            if ($match) $matches[] = $job;
        }
        return $matches;
    }

    // function to display the jobs in a table and highlight keywords
    function displayJobs($data, $keyword)
    {
        if (empty($data)) {
            echo "<p class='error-message'>There are no jobs posted.</p>";
        } else {
            echo "<div class='results'><table><thead><tr>
            <th>ID</th><th>Job Title</th><th style='text-align:center;'>Job Description</th>
            <th>Closing Date</th><th>Location</th><th>Position</th><th>Contract</th><th>Application by</th>
            </tr></thead><tbody>";
            foreach ($data as $job) {
                // highlight search keywords in each field
                $highlightedTitle = !empty($keyword) ? highlightSearchWord($job['title'], $keyword) : $job['title'];
                $highlightedDesc = !empty($keyword) ? highlightSearchWord($job['desc'], $keyword) : $job['desc'];
                $highlightedLocation = !empty($keyword) ? highlightSearchWord($job['location'], $keyword) : $job['location'];
                $highlightedPosID = !empty($keyword) ? highlightSearchWord($job['posID'], $keyword) : $job['posID'];
                $highlightedPosition = !empty($keyword) ? highlightSearchWord($job['position'], $keyword) : $job['position'];
                $highlightedContract = !empty($keyword) ? highlightSearchWord($job['contract'], $keyword) : $job['contract'];
                $highlightedApplication = !empty($keyword) ? highlightSearchWord(implode(",", $job['application']), $keyword) : implode(",", $job['application']);
                echo "<tr>
                <td data-label='ID'>$highlightedPosID</td>
                <td data-label='Job Title'>$highlightedTitle</td>
                <td data-label='Job Description'>$highlightedDesc</td>
                <td data-label='Closing Date'>{$job['date']}</td>
                <td data-label='Location'>$highlightedLocation</td>
                <td data-label='Position'>$highlightedPosition</td>
                <td data-label='Contract'>$highlightedContract</td>
                <td data-label='Application by'>$highlightedApplication</td>
            </tr>";
            }
            echo "</tbody></table></div>";
            displayButtonAndFooter();
        }
    }

    // function to filter out jobs whose closing date has passed
    function filterJobsByDate($data)
    {
        $today = new DateTime();
        $today->setTime(0, 0, 0);
        $filterData = [];
        foreach ($data as $job) {
            $jobDate = DateTime::createFromFormat("d/m/y", $job['date']);
            if ($jobDate && $jobDate >= $today) $filterData[] = $job;
        }
        return $filterData;
    }

    // main logic: handles GET request and search/filterin
    if ($_SERVER['REQUEST_METHOD'] === 'GET') {
        // get search/filter parameters from GET request
        $keyword = isset($_GET["keyword"]) ? $_GET["keyword"] : '';
        $posID = isset($_GET["jobID"]) ? trim($_GET["jobID"]) : '';
        $title = isset($_GET["jobTitle"]) ? trim($_GET["jobTitle"]) : '';
        $location = isset($_GET["jobLocation"]) ? $_GET["jobLocation"] : [];
        $position = isset($_GET["jobPosition"]) ? $_GET["jobPosition"] : [];
        $contract = isset($_GET["jobContract"]) ? $_GET["jobContract"] : [];
        $application = isset($_GET["jobApplication"]) ? $_GET["jobApplication"] : [];
        
        //read job data from file
        $fileData = readDataFromFile($filename);
        if (!$fileData) {
            echo "<p class='error-message'>File does not exist.</p>";
            displayButtonAndFooter();
            exit;
        }
        // filter out expired jobs
        $fileData = filterJobsByDate($fileData);
        if (!$fileData) {
            echo "<p class='error-message'>No up-to-date jobs have been posted.</p>";
            displayButtonAndFooter();
            exit;
        }

        // If all fields are empty, show all jobs (no filtering)
        if (
            empty($keyword) && empty($posID) && empty($title) &&
            empty($position) && empty($location) && empty($contract) && empty($application)
        ) {
            // Sort by closing date (future to today)
            usort($fileData, "sortByDate");
            displayJobs($fileData, $keyword);
        } else {
            $matchingJobs = searchMatchesJob($fileData, $keyword, $posID, $title, $position, $contract, $location, $application);
            if ($matchingJobs) {
                // Sort by closing date (future to today)
                usort($matchingJobs, "sortByDate");
                displayJobs($matchingJobs, $keyword);
            } else {
                echo "<p class='error-message'>No matching jobs found.</p>";
                displayButtonAndFooter();
            }
        }
    }
    ?>
</body>

</html>