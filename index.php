<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Miss Baraklaan 2025</title>
  <style>
    * {
      margin: 0;
      padding: 0;
      box-sizing: border-box;
    }

    body, html {
      height: 100%;
      font-family: 'Arial', sans-serif;
      color: #fff;
    }

    /* Video Background */
    .bg-video {
      position: fixed;
      top: 0;
      left: 0;
      width: 100%;
      height: 100%;
      object-fit: cover;
      z-index: -1;
    }

    /* Overlay to make text readable */
    .overlay {
      position: fixed;
      top: 0;
      left: 0;
      width: 100%;
      height: 100%;
      background: rgba(0,0,0,0.4);
      z-index: 0;
    }

    /* Menu Styling */
    nav {
      position: fixed;
      top: 0;
      width: 100%;
      display: flex;
      justify-content: center;
      background: rgba(0,0,0,0.5);
      padding: 10px 0;
      z-index: 2;
      backdrop-filter: blur(5px);
    }

    nav a {
      color: #fff;
      text-decoration: none;
      font-size: 1.2em;
      margin: 0 20px;
      padding: 8px 15px;
      border-radius: 8px;
      transition: background 0.3s, color 0.3s;
    }

    nav a:hover {
      background-color: #b02e0c;
      color: #fff;
    }

    /* Page Content */
    .content {
      position: relative;
      z-index: 1;
      height: 100%;
      display: flex;
      flex-direction: column;
      align-items: center;
      justify-content: center;
      text-align: center;
      padding: 20px;
    }

    h1 {
      font-size: 3em;
      margin-bottom: 10px;
      text-shadow: 2px 2px 10px rgba(0,0,0,0.7);
    }

    p {
      font-size: 1.2em;
      margin-bottom: 20px;
      text-shadow: 1px 1px 5px rgba(0,0,0,0.7);
    }

    @media (max-width: 600px) {
      h1 {
        font-size: 2em;
      }
      p {
        font-size: 1em;
      }
      nav a {
        margin: 0 10px;
        font-size: 1em;
        padding: 6px 10px;
      }
    }
  </style>
</head>
<body>

  <!-- Video Background -->
  <video class="bg-video" autoplay muted loop playsinline>
    <source src="logo.mp4" type="video/mp4">
    Your browser does not support the video tag.
  </video>

  <!-- Overlay -->
  <div class="overlay"></div>

  <!-- Navigation Menu -->
  <nav>
    <a href="minor.php" target="_blank">Minor Awards</a>
    <a href="major.php" target="_blank">Final Results</a>
  </nav>

</body>
</html>
