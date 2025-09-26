<!doctype html>
<html lang="en">
    <head>
        <title>Title</title>
        <!-- Required meta tags -->
        <meta charset="utf-8" />
        <meta
            name="viewport"
            content="width=device-width, initial-scale=1, shrink-to-fit=no"
        />

        <!-- Bootstrap CSS v5.2.1 -->
        <link
            href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css"
            rel="stylesheet"
            integrity="sha384-T3c6CoIi6uLrA9TneNEoa7RxnatzjcDSCmG1MXxSR1GAsXEV/Dwwykc2MPK8M2HN"
            crossorigin="anonymous"
        />
    </head>

    <body class="bg-dark">
        <div class="container">
            <div class="card p-5 mt-4 "> 
                <div class="card-header bg-dark text-white rounded mb-2">
                    <div class="d-flex justify-content-between align-items-center">
                        <h5 class="mb-0">Student List</h5>
                            <div class="d-flex align-items-center">
                                <form action="{{route('Students.search')}}" method="GET" class="d-flex me-2">
                                    <input type="text" name="search" placeholder="Search..." 
                                        class="form-control form-control-sm me-2" 
                                        value="{{ request('search') }}">
                                    <button type="submit" class="btn btn-primary btn-sm fw-bold">Search</button>
                                </form>

                                <!-- Create Button -->
                                <a href="{{ route('Students.create') }}" 
                                class="btn btn-success btn-sm fw-bold">+ Create</a>
                            </div>
                    </div>
                </div>


               @if (Session :: has('success'))
                    <div class="alert alert-success alert-dismissible fade show" role="alert">
                        {{ session::get('success') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                @endif
    
                @if (Session :: has('error'))
                     <div class="alert alert-success alert-dismissible fade show" role="alert">
                        {{ session::get('error') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                @endif

                {{-- <hr> --}}
                <table class="table table-bordered table-striped rounded shadow-sm">
                    <thead>
                        <tr>
                            <th scope="col">Sr.</th>
                            <th scope="col">Student Name</th>
                            <th scope="col">Fee</th>
                            <th scope="col">Image</th>
                            <th scope="col">Address</th>
                            <th scope="col">Course</th>
                            <th scope="col">Status</th>
                            <th scope="col">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $i=1; ?>
                        @if ($students->count() > 0)
                            {{-- Loop through the products --}}
                            {{-- $products is a collection of product objects --}}
                            {{-- Each $row represents a single product object --}}
                            @foreach ($students as $row)
                                <tr>
                                    <td>{{$i++}}</td>
                                    <td>{{$row->name}}</td>
                                    <td>{{$row->fee}} ₹/-</td>
                                    <td>
                                        @if ($row->image)
                                            {{-- Display the image if it exists --}}
                                        <img src="{{ asset('uploads/images/'.$row->image) }}" alt="Product Image" width="50" height="50" class="rounded">
                                       @else
                                            {{-- Display a placeholder image if it doesn't exist --}}
                                            <img src="{{ asset('uploads/images/image.png') }}" alt="No Image" width="50" height="50" class="rounded">
                                        @endif
                                    </td>
                                    <td>{{ $row->address }} </td>
                                    <td>{{$row->course}}</td>
                                    <td>
                                        @if ($row->status == 'Active')
                                            <span class="badge bg-success">Active</span>
                                        @else
                                            <span class="badge bg-danger">Inactive</span>
                                        @endif
                                    </td>
                                    <td>
                                        <a href="{{ route('Students.edit',$row->id) }}" class="btn btn-primary btn-sm m-1 ">Edit</a>
                                        <form action="{{route('Students.destroy',$row->id)}}" method="POST" onsubmit="return confirm('Are You Sure to Delete ?');">
                                            @csrf
                                            @method('DELETE')
                                            <button class="btn btn-danger btn-sm " type="submit" name="submit">Delete</button>
                                        </form>
                                       
                                     </td>
                                </tr>
                            @endforeach
                        @else
                            <tr>
                                <td colspan="7" class="text-center">No Data Found</td>
                            </tr>
                         @endif
                        
                    </tbody>
                </table>

            </div>
        </div>
        <!-- Bootstrap JavaScript Libraries -->
        <script
            src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.8/dist/umd/popper.min.js"
            integrity="sha384-I7E8VVD/ismYTF4hNIPjVp/Zjvgyol6VFvRkX/vR+Vc4jQkC+hVqc2pM8ODewa9r"
            crossorigin="anonymous"
        ></script>

        <script
            src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.min.js"
            integrity="sha384-BBtl+eGJRgqQAUMxJ7pMwbEyER4l1g+O15P+16Ep7Q9Q+zqX6gSbd85u4mG4QzX+"
            crossorigin="anonymous"
        ></script>
    </body>
</html>
