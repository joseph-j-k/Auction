<?php
session_start();
include("../Assets/Connection/Connection.php");
$auctionid = $_GET["auctionid"];
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Auction Countdown</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    body {
      background: linear-gradient(135deg, #6b7280, #1e3a8a);
      color: #fff;
      display: flex;
      min-height: 100vh;
      align-items: center;
      justify-content: center;
      font-family: Arial, sans-serif;
    }
    .timer-container {
      background: rgba(255, 255, 255, 0.1);
      border-radius: 15px;
      padding: 2rem;
      text-align: center;
      width: 350px;
    }
    .time-display {
      font-size: 3rem;
      font-weight: bold;
      margin: 1rem 0;
    }
    .btn {
      margin: 0.5rem;
    }
  </style>
</head>
<body>
  <div class="timer-container">
    <h4>Auction Timer</h4>
    <div id="timer" class="time-display">05:00</div>
    <div id="displayTime" class="time-display"></div>
    <input type="hidden" id="auctionid" value="<?php echo $auctionid; ?>">
    <button id="startBtn" class="btn btn-success" onclick="startTimer()">Start</button>
    <button id="endBtn" class="btn btn-danger" onclick="endAuctionNow()">End Auction</button>
  </div>

  <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
  <script>
    const timerDisplay = document.getElementById("timer");
    const startBtn = document.getElementById("startBtn");
    const stopBtn = document.getElementById("stopBtn");

    let localEndTime = null;
    let interval = null;

    // Simulated auction end time (5 minutes from now for demo purposes)
    function getAuctionEndTime() {
      const now = new Date();
      return new Date(now.getTime() + 5 * 60 * 1000); // 5 minutes in the future
    }

    function formatTime(ms) {
      if (ms <= 0) return "00:00";
      const minutes = Math.floor(ms / 60000);
      const seconds = Math.floor((ms % 60000) / 1000);
      return `${minutes.toString().padStart(2, "0")}:${seconds.toString().padStart(2, "0")}`;
    }

    function endAuction() {
      clearInterval(interval);
      interval = null;
      timerDisplay.textContent = "Auction Ended";
      startBtn.style.display = "none";
      stopBtn.style.display = "none";
    }

    function updateTimer() {
      const now = new Date();
      const timeLeft = localEndTime - now;
      timerDisplay.textContent = formatTime(timeLeft);

      if (timeLeft <= 0) {
        endAuction();
      }
    }

    startBtn.addEventListener("click", () => {
      if (!interval) {
        localEndTime = getAuctionEndTime();
        updateTimer();
        interval = setInterval(updateTimer, 1000);
        startBtn.style.display = "none";
        stopBtn.style.display = "inline-block";
      }
    });

    stopBtn.addEventListener("click", () => {
      if (interval) {
        endAuction();
      }
    });

    // Initialize timer display
    timerDisplay.textContent = formatTime(5 * 60 * 1000); // Show 5:00 initially
  </script>



 <!-- Set and get times -->
  <script src="../Assets/JQuery/JQuery.js"></script>
  <script>
          function startTimer()
          {
            // get auction id
            var auctionid = document.getElementById("auctionid").value;
            var startMs = Date.now();// start in ms
            var duration = 300;   
            // get auction end time (5 minutes from now)
            var endTime = startMs + duration*1000;

            // set auction end time
              $.ajax({
                url:"../Assets/AjaxPages/setStartTime.php",
                type: "POST",
                data:{ 
                  auctionid: auctionid,
                  start_ms: startMs,
                  duration: duration,
                  endtime: endTime
                },
                success:function(response){
                  document.getElementById("displayTime").innerText = response;
                }
              })
          }


  function fetchAuctionTime() {
    var auctionid = document.getElementById("auctionid").value;

    $.ajax({
      url: "../Assets/AjaxPages/getAuctionTime.php",
      type: "GET",
      data: { auctionid: auctionid },
      success: function(response) {
        let data = JSON.parse(response);


        if (!data || !data.auction_start_ms) {
          document.getElementById("timer").textContent = "Auction not started";
          return;
        }

        let startMs = parseInt(data.auction_start_ms);
        let duration = parseInt(data.auction_duration);
        let endTime = startMs + (duration * 1000);

        // Start countdown
        startCountdown(endTime);
      }
    });
  }

  function startCountdown(endTime) {
    if (interval) clearInterval(interval);

    interval = setInterval(function() {
      let now = Date.now();
      let timeLeft = endTime - now;

      if (timeLeft <= 0) {
        clearInterval(interval);
        document.getElementById("timer").textContent = "Auction Ended";
      } else {
        document.getElementById("timer").textContent = formatTime(timeLeft);
      }
    }, 1000);
  }

setInterval(fetchAuctionTime, 5000);
// 👇 Call it once the page loads
fetchAuctionTime();

function endAuctionNow() {
  var auctionid = document.getElementById("auctionid").value;

  $.ajax({
    url: "../Assets/AjaxPages/endAuction.php",
    type: "POST",
    data: { auctionid: auctionid },
    success: function(response) {
      clearInterval(interval);
      document.getElementById("timer").textContent = "Auction Ended";
      document.getElementById("displayTime").innerText = response;
    }
  });
}


</script>
</body>
</html>