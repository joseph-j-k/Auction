<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Countdown Timer</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    body {
      background: linear-gradient(135deg, #6b7280, #1e3a8a);
      color: #fff;
      display: flex;
      min-height: 100vh;
      align-items: center;
      justify-content: center;
      font-family: 'Arial', sans-serif;
    }
    .timer-container {
      background: rgba(255, 255, 255, 0.1);
      border-radius: 15px;
      padding: 2rem;
      backdrop-filter: blur(10px);
      box-shadow: 0 8px 32px rgba(0, 0, 0, 0.5);
      text-align: center;
      max-width: 400px;
      width: 100%;
    }
    .time-display {
      font-size: 3rem;
      font-weight: bold;
      margin-bottom: 1.5rem;
      letter-spacing: 2px;
      transition: transform 0.3s ease;
    }
    .time-display.active {
      transform: scale(1.1);
    }
    .btn {
      padding: 0.5rem 1.5rem;
      font-size: 1.1rem;
      border-radius: 25px;
      transition: transform 0.2s ease;
    }
    .btn:hover {
      transform: translateY(-2px);
    }
    .btn-success {
      background-color: #22c55e;
      border: none;
    }
    .btn-danger {
      background-color: #ef4444;
      border: none;
    }
    .label {
      font-size: 1.2rem;
      color: #d1d5db;
      margin-bottom: 0.5rem;
    }
  </style>
</head>
<body>
  <div class="timer-container">
    <div class="label">Time Remaining</div>
    <div id="timer" class="time-display">05:00</div>
    <button id="startBtn" class="btn btn-success">Start</button>
    <button id="stopBtn" class="btn btn-danger" style="display: none;">Stop</button>
  </div>

  <script>
    const timerDisplay = document.getElementById('timer');
    const startBtn = document.getElementById('startBtn');
    const stopBtn = document.getElementById('stopBtn');
    
    const initialDuration = 5 * 60 * 1000; // 5 minutes in ms
    let endTime = null;
    let isActive = false;
    let interval = null;

    function formatTime(ms) {
      const minutes = Math.floor(ms / 60000);
      const seconds = Math.floor((ms % 60000) / 1000);
      return `${minutes.toString().padStart(2, '0')}:${seconds.toString().padStart(2, '0')}`;
    }

    function updateTimer() {
      const now = Date.now();
      const timeLeft = endTime - now;
      if (timeLeft <= 0) {
        timerDisplay.textContent = '00:00';
        stopTimer();
        return;
      }
      timerDisplay.textContent = formatTime(timeLeft);
      timerDisplay.classList.add('active');
    }

    function startTimer() {
      if (!isActive) {
        isActive = true;
        endTime = Date.now() + initialDuration;
        interval = setInterval(updateTimer, 1000);
        startBtn.style.display = 'none';
        stopBtn.style.display = 'inline-block';
      }
    }

    function stopTimer() {
      if (isActive) {
        isActive = false;
        clearInterval(interval);
        timerDisplay.textContent = formatTime(initialDuration);
        timerDisplay.classList.remove('active');
        startBtn.style.display = 'inline-block';
        stopBtn.style.display = 'none';
      }
    }

    startBtn.addEventListener('click', startTimer);
    stopBtn.addEventListener('click', stopTimer);

    // Initialize display
    timerDisplay.textContent = formatTime(initialDuration);
  </script>
</body>
</html>