<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
     </div>
</section>

<style>
/* Custom CSS for Contact Table */
.contact-table {
  border-radius: 10px;
  overflow: hidden;
}

.contact-table thead th {
  background-color: #28a745; /* Bootstrap green */
  color: white;
  font-weight: 600;
  text-align: center;
  border: none;
}

.contact-table tbody td {
  vertical-align: middle;
  padding: 15px;
}

.contact-table tbody tr:nth-child(even) {
  background-color: #f8f9fa; /* light grey for stripes */
}

.contact-table tbody tr:hover {
  background-color: #d4edda; /* light green on hover */
  transition: 0.3s;
}

.contact-table tbody td:last-child {
  text-align: center;
}

@media (max-width: 768px) {
  .contact-table tbody td {
    padding: 10px;
    font-size: 14px;
  }
}
</style>
<!-- Contact Messages Table Section -->
<section class="container my-5">
  <h2 class="text-success text-center mb-4">Contact Messages</h2>
  <p class="text-center text-muted mb-4">Below are all the messages submitted by users.</p>

  <div class="table-responsive">
    <table class="table table-striped table-bordered shadow contact-table">
      <thead class="table-success">
        <tr>
          <th>id</th>
          <th>Full Name</th>
          <th>Email Address</th>
          <th>Message</th>
          <th>Action</th>

          
        </tr>
      </thead>
      <tbody>
        @foreach($health as $health)
          <tr>
            <td>{{ $health->id }}</td>
            <td>{{$health->name }}</td>
            <td>{{ $health->email }}</td>
            <td>{{ $health->message }}</td>
            <td>
              
            <form action="{{route('delete',$health->id)}}" method="post">
               @csrf
             @METHOD('DELETE')
                <BUtton type="SUBMIT">DELETE</BUtton>
                <a href="{{route('edit',$health->id)}}">Edit</a>
            </form>
          </td>
          </tr>
          
        
        @endforeach
      </tbody>
    </table>
  </div>
</body>
</html>