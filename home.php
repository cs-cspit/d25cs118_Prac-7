<?php
session_start();
if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Portal Home</title>
<style>
body{margin:0;font-family:Arial, sans-serif;background:#f4f6f9;}
/* Navbar */
.navbar{display:flex;justify-content:space-between;align-items:center;background:#0077cc;padding:15px 40px;color:white;}
.navbar h2{margin:0;}
.navbar a{color:white;text-decoration:none;margin:0 12px;font-weight:bold;}
.navbar a:hover{color:#ffeb3b;}

/* Logout button special styling */
.logout-btn{
    background:#ff4d4d;
    padding:8px 18px;
    border-radius:30px;
    color:white !important;
    font-weight:bold;
    transition:0.3s;
}
.logout-btn:hover{
    background:#cc0000;
    transform:scale(1.1);
    box-shadow:0 3px 8px rgba(0,0,0,0.3);
}

/* Hero Section */
.hero{background:#eef6ff;padding:40px;text-align:center;}
.hero h1{margin:0;font-size:28px;}
.hero p{color:#444;font-size:18px;}

/* Section Layout */
.section{padding:30px 40px;}
.section h2{color:#0077cc;margin-bottom:20px;}

/* Events */
.events{display:grid;grid-template-columns:repeat(auto-fit,minmax(250px,1fr));gap:20px;}
.event{background:white;padding:20px;border-radius:12px;box-shadow:0 4px 10px rgba(0,0,0,0.1);}
.event h3{margin:0 0 10px;}
.event p{margin:0;color:#555;}

/* Quick Links */
.quick-links{display:flex;justify-content:center;gap:20px;margin-top:20px;}
.quick-links button{padding:15px 25px;border:none;border-radius:10px;background:#0077cc;color:white;font-size:16px;font-weight:bold;cursor:pointer;transition:0.3s;}
.quick-links button:hover{background:#005fa3;transform:scale(1.05);}

/* Announcements */
.announcements{background:#fff;padding:20px;border-radius:12px;box-shadow:0 4px 10px rgba(0,0,0,0.1);}
.announcements ul{padding-left:20px;}
.announcements li{margin:10px 0;color:#333;}

/* Footer */
.footer{background:#0077cc;color:white;text-align:center;padding:15px;margin-top:30px;}
</style>
</head>
<body>

<!-- Navbar -->
<div class="navbar">
  <h2>Student Portal</h2>
  <div>
    <a href="#">Home</a>
    <a href="#">Courses</a>
    <a href="#">Events</a>
    <a href="logout.php" class="logout-btn">🚪 Logout</a>
  </div>
</div>

<!-- Hero -->
<div class="hero">
  <h1>Welcome, <?php echo $_SESSION['username']; ?> 👋</h1>
  <p>Your one-stop portal for college updates, courses, and announcements.</p>
</div>

<!-- Quick Links -->
<div class="section">
  <h2>Quick Access</h2>
  <div class="quick-links">
    <button>📚 Courses</button>
    <button>📢 Announcements</button>
    <button>👨‍🏫 Faculty</button>
    <button>📝 Registration</button>
  </div>
</div>

<!-- Events -->
<div class="section">
  <h2>Upcoming Events</h2>
  <div class="events" id="events"></div>
</div>

<!-- Announcements -->
<div class="section">
  <h2>Latest Announcements</h2>
  <div class="announcements">
    <ul>
      <li>🎓 Mid-term exams start from 15th October.</li>
      <li>📢 Workshop on Cybersecurity on 20th October.</li>
      <li>📝 Registration for Hackathon closes on 10th October.</li>
    </ul>
  </div>
</div>

<!-- Footer -->
<div class="footer">
  <p>© 2025 Student Portal. All rights reserved.</p>
</div>

<script>
// Events Data (JSON Array)
const events = [
  {title: "Tech Fest 2025", date: "Oct 18, 2025", desc: "A full-day event with coding, gaming, and robotics competitions."},
  {title: "Sports Meet", date: "Oct 25, 2025", desc: "Annual inter-college sports championship."},
  {title: "Alumni Meet", date: "Nov 5, 2025", desc: "Meet our successful alumni and hear their experiences."}
];

const eventsContainer = document.getElementById("events");

events.forEach(ev=>{
  const card = document.createElement("div");
  card.className = "event";
  card.innerHTML = `<h3>${ev.title}</h3><p><b>Date:</b> ${ev.date}</p><p>${ev.desc}</p>`;
  eventsContainer.appendChild(card);
});
</script>

</body>
</html>
