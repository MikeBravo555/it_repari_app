<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width,initial-scale=1" />
  <title>IT Repair App</title>
  <!-- Futuristic font -->
  <link href="https://fonts.googleapis.com/css2?family=Exo+2:wght@400;700&display=swap" rel="stylesheet"/>
  <!-- TailwindCSS -->
  <script src="https://cdn.tailwindcss.com"></script>

  <!-- Anti-cache meta tags -->
  <meta http-equiv="Cache-Control" content="no-cache, no-store, must-revalidate" />
  <meta http-equiv="Pragma" content="no-cache" />
  <meta http-equiv="Expires" content="0" />

  <style>
    body {
      font-family: 'Exo 2', sans-serif;
      background: linear-gradient(135deg, #0D0D0D 0%, #1A1A1A 100%);
    }
    /* Glass card */
    .glass {
      background: rgba(255, 255, 255, 0.05);
      backdrop-filter: blur(10px);
      -webkit-backdrop-filter: blur(10px);
      border: 1px solid rgba(255,255,255,0.1);
    }
    /* Gradient-clipped headings */
    .gradient-text {
      background: linear-gradient(90deg, #00D1FF, #FF00E4);
      -webkit-background-clip: text;
      -webkit-text-fill-color: transparent;
    }
    /* Button glow on hover */
    .btn-futuristic {
      transition: box-shadow 0.2s;
    }
    .btn-futuristic:hover {
      box-shadow: 0 0 15px rgba(0, 209, 255, 0.6),
                  0 0 30px rgba(255, 0, 228, 0.6);
    }
  </style>
</head>
<body class="min-h-screen flex items-center justify-center">
