  <?php
  session_start();
  include("../Assets/Connection/Connection.php");
  $auctionid = $_GET["auctionid"];
  $playerid = $_GET["playerid"];
  ?>
  <!DOCTYPE html>
  <html lang="en">
  <head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manager :: Auction Countdown</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
      body {
        margin: 0;
        padding: 0;
        min-height: 100vh;
        font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        transition: background 1s ease-in-out;
      }

      body.bg-green  { background: linear-gradient(135deg, #86efac, #4ade80); }
      body.bg-blue   { background: linear-gradient(135deg, #93c5fd, #60a5fa); }
      body.bg-purple { background: linear-gradient(135deg, #d8b4fe, #c084fc); }
      body.bg-orange { background: linear-gradient(135deg, #fdba74, #fb923c); }
      body.bg-red    { background: linear-gradient(135deg, #fca5a5, #f87171); }

      .timer-container {
        background: rgba(255, 255, 255, 0.25);
        border-radius: 20px;
        padding: 2rem;
        text-align: center;
        width: 360px;
        box-shadow: 0 8px 20px rgba(0,0,0,0.2);
        backdrop-filter: blur(10px);
      }

      .time-display {
        font-size: 3rem;
        font-weight: bold;
        margin: 1rem 0;
        color: #fff;
        text-shadow: 0 2px 6px rgba(0,0,0,0.3);
      }

      .card {
        background: rgba(255,255,255,0.95);
        border-radius: 15px;
      }

      .btn-primary {
        background: linear-gradient(135deg, #3b82f6, #2563eb);
        border: none;
      }
      .btn-primary:hover {
        background: linear-gradient(135deg, #2563eb, #1d4ed8);
      }

      /* Chat Feed */
      #bidFeed {
        max-height: 80vh;
        overflow-y: auto;
        background: #f9fafb;
        padding: 15px;
        border-radius: 12px;
      }
      .bid-entry {
        background: #e0f2fe;
        padding: 10px 15px;
        margin-bottom: 10px;
        border-radius: 12px;
        animation: fadeIn 0.3s ease-in-out;
      }
      .bid-entry strong { color: #1d4ed8; }
      @keyframes fadeIn {
        from {opacity:0; transform: translateY(8px);}
        to {opacity:1; transform: translateY(0);}
      }
    </style>
  </head>
  <body class="bg-green">
  <div class="container-fluid py-4">
    <div class="row">
      <!-- LEFT: Timer -->
      <div class="col-md-4 d-flex justify-content-center">
        <div class="timer-container">
          <h4 class="mb-3">⏳ Auction Timer</h4>
          <div id="timer" class="time-display">05:00</div>
          <div id="displayTime" class="time-display"></div>
          <input type="hidden" id="auctionid" value="<?php echo $auctionid; ?>">

          <!-- Inside the timer-container div, before the bid form -->
          <div id="remainingPointsDisplay" class="text-muted mb-3">Remaining Points: Loading...</div><br />
          
          <!-- Existing bid form -->
          <div id="auctionForm" style="display:none; margin-top:20px;">
            <div class="card shadow-lg border-0">
              <div class="card-body">
                <h5 class="card-title text-center mb-3">💰 Place Your Bid</h5>
                <div class="input-group mb-3">
                  <span class="input-group-text">₹</span>
                  <input type="hidden" id="playerid" value="<?php echo $playerid; ?>" />
                  <input type="number" id="bidAmount" class="form-control" placeholder="Enter bid amount">
                </div>
                <div class="d-grid">
                  <button type="button" id="submitBid" class="btn btn-primary btn-lg" onclick="submitBid()">
                    Submit Bid
                  </button>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>

      <!-- RIGHT: Chat Feed -->
      <div class="col-md-8">
        <div class="card shadow-lg border-0 h-100">
          <div class="card-body d-flex flex-column">
            <h5 class="card-title mb-3">📢 Live Bidding Feed</h5>
            <div id="bidFeed"></div>
          </div>
        </div>
      </div>
    </div>
  </div>

  <!-- Scripts -->
  <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
  <script>
    let interval = null;
    let bidInterval = setInterval(fetchBids, 3000); // live feed refresh

    function formatTime(ms) {
      if (ms <= 0) return "00:00";
      const minutes = Math.floor(ms / 60000);
      const seconds = Math.floor((ms % 60000) / 1000);
      return `${minutes.toString().padStart(2,"0")}:${seconds.toString().padStart(2,"0")}`;
    }

    function changeBackground(timeLeft, duration) {
      const body = document.body;
      const percent = (timeLeft / (duration * 1000)) * 100;
      if (timeLeft <= 0) body.className = "bg-red";
      else if (percent <= 20) body.className = "bg-red";
      else if (percent <= 40) body.className = "bg-orange";
      else if (percent <= 60) body.className = "bg-purple";
      else if (percent <= 80) body.className = "bg-blue";
      else body.className = "bg-green";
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
          startCountdown(endTime, duration);
        }
      });
    }

    function startCountdown(endTime, duration) {
      if (interval) clearInterval(interval);
      interval = setInterval(function() {
        let now = Date.now();
        let timeLeft = endTime - now;

        if (timeLeft <= 0) {
          clearInterval(interval);
          clearInterval(bidInterval);

          document.getElementById("timer").textContent = "Auction Ended";
          document.getElementById("auctionForm").style.display = "none";
          changeBackground(0, duration);

          // fetch final result
          fetchHighestBid();
        } else {
          document.getElementById("timer").textContent = formatTime(timeLeft);
          document.getElementById("auctionForm").style.display = "block";
          changeBackground(timeLeft, duration);
        }
      }, 1000);
    }

    setInterval(fetchAuctionTime, 5000);
    fetchAuctionTime();

    // Function to submit a bid
    function submitBid() {
        var auctionid = document.getElementById("auctionid").value;
        var bidAmount = document.getElementById("bidAmount").value;
        var playerid = document.getElementById("playerid").value;

        if (bidAmount <= 0) {
            alert("Please enter a number greater than 0!");
            return;
        }

        $.ajax({
            url: "../Assets/AjaxPages/submitBid.php",
            type: "POST",
            data: { auctionid: auctionid, bidAmount: bidAmount, playerid: playerid },
            success: function(response) {
                alert(response); // Show the result
                document.getElementById("bidAmount").value = ""; // Clear the input
                fetchRemainingPoints(); // Update remaining points
            }
        });
    }

    function fetchBids() {
      var auctionid = document.getElementById("auctionid").value;
      $.ajax({
        url: "../Assets/AjaxPages/getBids.php",
        type: "GET",
        data: { auctionid: auctionid },
        success: function(response) {
          let data = JSON.parse(response);
          let feed = document.getElementById("bidFeed");
          feed.innerHTML = "";
          data.forEach(bid => {
            let div = document.createElement("div");
            div.classList.add("bid-entry");
            div.innerHTML = `<strong>${bid.manager_name}</strong> bid 
                            <span class="text-primary">₹${bid.auction_body_point}</span> 
                            on <em>${bid.player_name}</em><br>`;
            feed.appendChild(div);
          });
          feed.scrollTop = feed.scrollHeight;
        }
      });
    }

    setInterval(fetchBids, 3000);
    fetchBids();


   function fetchHighestBid() {
    var auctionid = document.getElementById("auctionid").value;
    var playerid  = document.getElementById("playerid").value;

    $.ajax({
      url: "../Assets/AjaxPages/getHighestBid.php",
      type: "GET",
      data: { auctionid: auctionid, playerid: playerid },
      success: function(response) {
        let data = JSON.parse(response);
        let feed = document.getElementById("bidFeed");

        if (data && data.manager_name) {
          feed.innerHTML = `<div class="alert alert-success">
                              🏆 <strong>${data.manager_name}</strong> won 
                              <em>${data.player_name}</em> for 
                              <span class="text-primary">₹${data.auction_body_point}</span>
                            </div>`;
        } else {
          feed.innerHTML = `<div class="alert alert-success">
                              🏆 <strong>${data.manager_name}</strong> won 
                              <em>${data.player_name}</em> for 
                              <span class="text-primary">₹${data.auction_body_point}</span>
                            </div>`;
        }
      }
    });
}
  // Function to get remaining points
function fetchRemainingPoints() {
    var auctionid = document.getElementById("auctionid").value;
    console.log("Fetching points for auction ID: " + auctionid); // Debug: Check auction ID

    $.ajax({
        url: "../Assets/AjaxPages/getRemainingPoints.php", // Check this path
        type: "GET",
        data: { auctionid: auctionid },
        success: function(response) {
            console.log("Received response: " + response); // Debug: What’s returned
            document.getElementById("remainingPointsDisplay").innerHTML = 
                "Remaining Points: ₹" + response;
        },
        error: function(xhr, status, error) {
            console.log("Error occurred: " + error); // Debug: Show any errors
            document.getElementById("remainingPointsDisplay").innerHTML = 
                "Remaining Points: Error loading points";
        }
    });
}

// Check remaining points every 5 seconds and load immediately
setInterval(fetchRemainingPoints, 5000);
fetchRemainingPoints(); // Load points when page opens
  </script>
  </body>
  </html>
