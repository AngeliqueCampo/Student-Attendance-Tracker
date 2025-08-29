<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>School Management System - Dashboard</title>

  <script src="https://cdn.tailwindcss.com"></script>
  <link href="https://fonts.googleapis.com/css2?family=Instrument+Sans:wght@400;600&display=swap" rel="stylesheet">

  <style>
    :root {
      --primary: #217B71;
      --accent: #8ACBA9;
      --light: #F0FFE3;
    }
    body {
      font-family: 'Instrument Sans', sans-serif;
    }
    .bg-primary {
      background-color: var(--primary);
    }
    .bg-accent {
      background-color: var(--accent);
    }
    .bg-light {
      background-color: var(--light);
    }
    .text-primary {
      color: var(--primary);
    }
  </style>
</head>
<body class="bg-light min-h-screen flex flex-col">

  <!-- header -->
  <header class="bg-primary text-white text-center py-10 shadow-md">
    <h1 class="text-4xl font-bold">School Management System</h1>
  </header>

  <!-- main -->
  <main class="container mx-auto px-6 py-12 flex-grow">
    <h2 class="text-2xl font-semibold text-primary text-center mb-10">Choose a Module</h2>

    <div class="grid md:grid-cols-2 gap-8 max-w-4xl mx-auto">
      
      <!-- student management -->
      <a href="students.php" class="block bg-white border border-gray-200 rounded-2xl shadow-md hover:shadow-lg hover:scale-[1.02] transition transform duration-200">
        <div class="bg-accent text-white px-5 py-3 rounded-t-2xl flex justify-between items-center">
          <h3 class="text-lg font-semibold">Student Management</h3>
        </div>
        <div class="p-6">
          <p class="text-gray-700 mb-4">
            Create, Read, Update, and Delete student records. Manage student information including personal details and contact information.
          </p>
          <div class="inline-block bg-primary text-white px-5 py-2 rounded-full font-semibold text-sm">
            Manage Students
          </div>
        </div>
      </a>

      <!-- attendance management -->
      <a href="attendance.php" class="block bg-white border border-gray-200 rounded-2xl shadow-md hover:shadow-lg hover:scale-[1.02] transition transform duration-200">
        <div class="bg-accent text-white px-5 py-3 rounded-t-2xl flex justify-between items-center">
          <h3 class="text-lg font-semibold">Attendance Management</h3>
        </div>
        <div class="p-6">
          <p class="text-gray-700 mb-4">
            Track student attendance, mark present/absent/late status, and view attendance reports with detailed records.
          </p>
          <div class="inline-block bg-primary text-white px-5 py-2 rounded-full font-semibold text-sm">
            Manage Attendance
          </div>
        </div>
      </a>

    </div>
  </main>

  <!-- footer -->
  <footer class="bg-primary text-white text-center py-4">
  </footer>

</body>

</html>
