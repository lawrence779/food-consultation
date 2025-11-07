<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Contact Us Nutrition path consulting </title>

  <!-- Bootstrap CSS -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="style.css">
</head>
<body>
  <!-- Header -->
  <header class="bg-success text-white text-center py-4 shadow">
    <h1>Contact Nutrition path consulting</h1>
    <nav>
      <a class="text-white fw-bold mx-3 text-decoration-none" href="index">Home</a>
      <a class="text-white fw-bold mx-3 text-decoration-none" href="about">About Us</a>
      <a class="text-white fw-bold mx-3 text-decoration-none" href="contact">Contact</a>
    </nav>
  </header>

  <!-- Contact Form Section -->
  <section class="container my-5">
    <h2 class="text-success text-center mb-4">We’d Love to Hear From You!</h2>
    <p class="text-center text-muted mb-5">Have a question, feedback, or partnership idea? Fill out the form below and we’ll get back to you shortly.</p>

    <div class="row justify-content-center">
      <div class="col-md-6">
        <div class="card shadow p-4">
          <form action="{{route('store')}}" method="post">
            @csrf
            <div class="mb-3">
              <label for="name" class="form-label">Full Name</label>
              <input type="text" id="name" class="form-control" placeholder="Enter your full name" required name="name">
            </div>
            <div class="mb-3">
              <label for="email" class="form-label">Email Address</label>
              <input type="email" id="email" class="form-control" placeholder="Enter your email" required name="email">
            </div>
            <div class="mb-3">
              <label for="message" class="form-label">Message</label>
              <textarea id="message" rows="4" class="form-control" placeholder="Write your message..." required name="message"></textarea>
            </div>
            <button type="submit" class="btn btn-success w-100">Send Message</button>
          </form>
        </div>
      </div>
    </div>
  </section>

  <!-- Footer -->
  <footer class="bg-dark text-white text-center py-3 mt-5">
    <p class="mb-0">&copy; 2025 Nutrition path consulting | Eat Healthy, Live Happy</p>
  </footer>

  <!-- Bootstrap JS -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
