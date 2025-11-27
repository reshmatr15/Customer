<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Login Page</title>

  <!-- Bootstrap 5 CDN -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

  <style>
    body {
      background-color: #f8f9fa;
      min-height: 100vh;
      display: flex;
      flex-direction: column;
    }
    header {
      background-color: #0d6efd;
      color: white;
      padding: 15px 0;
    }
    footer {
      background-color: #212529;
      color: white;
      padding: 10px 0;
      margin-top: auto;
    }
    .login-card {
      max-width: 400px;
      margin: 60px auto;
      box-shadow: 0 4px 10px rgba(0,0,0,0.1);
      border-radius: 10px;
    }
  </style>
</head>
<body>

  <!-- Header -->
  <header class="text-center">
    <h2>My Application</h2>
  </header>

  <!-- Login Form -->
      <h4 class="card-title text-center mb-4">Registerd users list</h4>
      
 <table class="table table-dark">
  <thead>
      <th scope="row">Name</th>
        <th scope="row">Email</th>
  </thead>
  <tbody>
   
   <?php  foreach($table_array as $arr){?>
    <tr>
    
      <td ><?=$arr->name?></td>
      <td><?=$arr->email?></td>
      <td><a >edit</a></td>
    </tr>
    <?php }?>
  </tbody>
</table>
    </div>

  <!-- Footer -->
  <footer class="text-center">
    <p class="mb-0">&copy; 2025 My Application. All rights reserved.</p>
  </footer>

  <!-- Bootstrap JS -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
