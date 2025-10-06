<?php
session_start();
include("../Assets/Connection/Connection.php");

// Check if manager is logged in
if (!isset($_SESSION["mid"])) {
    echo "Please log in as a manager.";
    exit;
}
$manager_id = $_SESSION["mid"];
$auction_id = isset($_GET["auctionid"]) ? mysqli_real_escape_string($conn, $_GET["auctionid"]) : 0;

// Handle bid submission
if (isset($_POST["place_bid"])) {
    $bid_point = (int)$_POST["bid_point"];
    $auction_body_id = (int)$_POST["auction_body_id"];

    // Check remaining points
    $selPoints = "SELECT remaining_points 
                  FROM tbl_points 
                  WHERE manager_id = '$manager_id' AND head_id = '$auction_id'";
    $result = $conn->query($selPoints);
    $points = $result->fetch_assoc();
    $remaining_points = $points["remaining_points"] ?? 0;

    if ($bid_point > $remaining_points) {
        echo "<script>alert('Not enough points!');</script>";
    } else {
        // Insert bid
        $insBid = "INSERT INTO tbl_manage_bid (auctionbody_id, manager_id, bid_point, bid_time) 
                   VALUES ('$auction_body_id', '$manager_id', '$bid_point', NOW())";
        if ($conn->query($insBid)) {
            // Update auction_body_point
            $updBody = "UPDATE tbl_auction_body 
                        SET auction_body_point = '$bid_point' 
                        WHERE auction_body_id = '$auction_body_id'";
            $conn->query($updBody);

            // Update remaining points
            $updPoints = "UPDATE tbl_points 
                          SET remaining_points = remaining_points - '$bid_point' 
                          WHERE manager_id = '$manager_id' AND head_id = '$auction_id'";
            $conn->query($updPoints);

            echo "<script>alert('Bid placed!');</script>";
        }
    }
}

// Fetch current player in auction
$selAuctionBody = "SELECT ab.*, p.player_name, p.player_photo, p.player_basepoint 
                  FROM tbl_auction_body ab 
                  JOIN tbl_player p ON ab.player_id = p.player_id 
                  WHERE ab.head_id = '$auction_id' AND ab.auction_body_status = 0 
                  LIMIT 1";
$result = $conn->query($selAuctionBody);
$auction_body = $result->fetch_assoc();
?>

<!DOCTYPE html>
<html>
<head>
<meta charset="utf-8" />
<title>Live Auction</title>
<style>
    body { font-family: Arial, sans-serif; text-align: center; }
    table { margin: 20px auto; border-collapse: collapse; }
    th, td { padding: 10px; border: 1px solid #ccc; }
    input[type="submit"] { padding: 10px 20px; background: #4CAF50; color: white; border: none; cursor: pointer; }
    input[type="submit"]:hover { background: #45a049; }

    .container { margin: auto; width: 400px; text-align: center; margin-top: 40px; }
    .path--background { fill: rgb(34, 213, 201); stroke: #fff; stroke-width: 0px; }
    .pulse { fill: rgb(255, 74, 74) !important; }
    .path--foreground { fill: #eee; stroke: #eee; stroke-width: 2px; }
    .label { font: 90px "Open Sans"; font-weight: 900; text-anchor: middle; fill: rgb(34, 213, 201); }
    .auction-time-box {
        margin: 20px auto;
        width: 400px;
        text-align: center;
        font-size: 22px;
        font-weight: bold;
        background: #eafaf7;
        padding: 15px;
        border-radius: 10px;
        box-shadow: 0 2px 8px rgba(34,213,201,0.10);
    }
</style>
</head>
<body>
    <h1>Live Auction</h1>

    <!-- Real-time Auction Start Time -->
    <div class="auction-time-box">
        Auction Start Time: <span id="startTimeDisplay">Loading...</span>
        <br>
        Current Time: <span id="currentTimeDisplay"></span>
        <br>
        <span id="remainingTimeDisplay" style="color:#22d5c9;font-size:28px;"></span>
    </div>

    <!-- Timer Visualization -->
    <div class="container"></div>

    <?php if ($auction_body) { ?>
        <table>
            <tr>
                <td colspan="2" align="center">
                    <img src="../Assets/File/Playerdocs/Photo/<?php echo $auction_body["player_photo"] ?>" width="100" height="100"/>
                </td>
            </tr>
            <tr><th>Player Name</th><td><?php echo $auction_body["player_name"] ?></td></tr>
            <tr><th>Base Point</th><td><?php echo $auction_body["player_basepoint"] ?></td></tr>
            <tr><th>Current Highest Bid</th><td id="highest_bid"><?php echo $auction_body["auction_body_point"] ?> (None)</td></tr>
            <tr>
                <th>Place Bid</th>
                <td>
                    <form method="post" id="bid_form">
                        <input type="number" name="bid_point" id="bid_point" min="<?php echo $auction_body["auction_body_point"] + 1 ?>" required />
                        <input type="hidden" name="auction_body_id" value="<?php echo $auction_body["auction_body_id"] ?>" />
                        <input type="submit" name="place_bid" value="Place Bid" />
                    </form>
                </td>
            </tr>
        </table>
    <?php } else { ?>
        <p>No active players in this auction.</p>
    <?php } ?>

<script src="https://d3js.org/d3.v3.min.js"></script>
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
// Real-time auction start time polling
let auctionStartMs = null;

function fetchAuctionStartTime() {
    $.get("../Assets/AjaxPages/getAuctionTime.php?auctionid=<?php echo $auction_id; ?>", function(response){
        try {
            var data = JSON.parse(response);
            if (data.start_time && data.start_ms) {
                $("#startTimeDisplay").text(data.start_time);
                auctionStartMs = data.start_ms * 1000; // convert to ms
            } else {
                $("#startTimeDisplay").text("Not started");
                auctionStartMs = null;
            }
        } catch {
            $("#startTimeDisplay").text(response ? response : "Not started");
            auctionStartMs = null;
        }
    });
}
fetchAuctionStartTime();
setInterval(fetchAuctionStartTime, 5000);

// Show live auction time (elapsed since auction start)
function updateCurrentTime() {
    if (auctionStartMs) {
        let now = Date.now();
        let elapsedSec = Math.floor((now - auctionStartMs) / 1000);
        if (elapsedSec < 0) elapsedSec = 0;
        let m = Math.floor(elapsedSec / 60);
        let s = elapsedSec % 60;
        let timeStr = m.toString().padStart(2, '0') + ":" + s.toString().padStart(2, '0');
        $("#currentTimeDisplay").text(timeStr);
    } else {
        $("#currentTimeDisplay").text("Auction Not Started");
    }
}
updateCurrentTime();
setInterval(updateCurrentTime, 1000);

// Timer Visualization
var width = 400, height = 400;
var fields = [{ value: 0, size: 120 }]; // size will be updated when we fetch duration

var arc = d3.svg.arc()
    .innerRadius(width / 3 - 55)
    .outerRadius(width / 3 - 25)
    .startAngle(0)
    .endAngle(function(d) { return ((d.value / d.size) * 2 * Math.PI); });

var svg = d3.select(".container").append("svg")
    .attr("width", width).attr("height", height);

var field = svg.selectAll(".field")
    .data(fields).enter().append("g")
    .attr("transform", "translate(" + width / 2 + "," + height / 2 + ")")
    .attr("class", "field");

var back = field.append("path")
    .attr("class", "path path--background")
    .attr("d", arc);

var path = field.append("path")
    .attr("class", "path path--foreground");

var label = field.append("text")
    .attr("class", "label")
    .attr("dy", ".35em");

// Poll auction time from DB
function formatTime(seconds) {
    let m = Math.floor(seconds / 60);
    let s = seconds % 60;
    return m.toString().padStart(2, '0') + ":" + s.toString().padStart(2, '0');
}

function updateTimer() {
    fetch("../Assets/AjaxPages/getAuctionTime.php?auctionid=<?php echo $auction_id; ?>")
        .then(response => response.json())
        .then(data => {
            if (data.start_ms && data.duration) {
                fields[0].size = data.duration; // total duration

                let passed = Math.floor((Date.now() / 1000) - data.start_ms);
                let remaining = data.duration - passed;

                if (remaining <= 0) {
                    label.text(0);
                    fields[0].value = fields[0].size;
                    path.attr("d", arc);
                    $("#remainingTimeDisplay").text("Auction Ended");
                } else {
                    fields[0].previous = fields[0].value || 0;
                    fields[0].value = passed;
                    path.transition().ease("linear").duration(500).attrTween("d", arcTween);
                    label.text(remaining);

                    $("#remainingTimeDisplay").text("Time Left: " + formatTime(remaining));

                    if (remaining <= 10) pulseText();
                }
            } else {
                // Auction not started yet
                label.text("Not Started");
                fields[0].value = 0;
                path.attr("d", arc);
                $("#remainingTimeDisplay").text("Auction Not Started");
            }
        });
}

function pulseText() {
    back.classed("pulse", true);
    label.classed("pulse", true);
    label.style("font-size", "120px").attr("transform", "translate(0,4)");
    label.transition().ease("elastic").duration(900).style("font-size", "90px").attr("transform", "translate(0,-10)");
}

function arcTween(b) {
    var i = d3.interpolate({ value: b.previous || 0 }, b);
    return function(t) { return arc(i(t)); };
}

// Run update every second
setInterval(updateTimer, 1000);
</script>

</body>
</html>
