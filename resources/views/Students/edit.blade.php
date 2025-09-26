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

    <body>
        <div class="container p-4">
             @if (Session :: has('success'))
                    <div class="alert alert-success alert-dismissible fade show" role="alert">
                        {{ session::get('success') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                @endif

            <div class="card p-5">
                <h2>Student</h2>
               
                <hr>
                <form action="{{ route('Students.update',$student->id) }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')
                    <div class="row mt-2">

                        <div class="col-md-12">
                            <label class="form-label">Student Name :  </label>
                            <input type="text" name="name" class="form-control @error('name') is-invalid @enderror" value="{{old('name',$student->name)}}">
                            @error('name')
                                <p class="invalid-feedback">{{ $message }}</p>
                            @enderror
                        </div>
                        <div class="row mt-2">
                            <div class="col-md-6">
                                <label>Fee : </label>
                                <input type="text" value="{{old('fee',$student->fee)}}" name="fee" class="form-control @error('fee') is-invalid @enderror" value="{{old('fee')}}">
                                @error('fee')
                                    <p class="invalid-feedback">{{ $message }}</p>
                                @enderror
                            </div>
                            <div class="col-md-6">
                                <label>Image : </label>
                                <input type="file" name="image" class="form-control  @error('image') is-invalid @enderror" id="image" value="{{old('image')}}">
                                @error('image')
                                     <p class="invalid-feedback">{{ $message }}</p>
                                 @enderror
                                  @if ($student->image)
                                        {{-- Display the image if it exists --}}
                                        <img src="{{ asset('uploads/Images/'.$student->image) }}" alt="Product Image" width="50" height="50" class="rounded">
                                     @else
                                        {{-- Display a placeholder image if it doesn't exist --}}
                                        <img src="{{ asset('uploads/Images/image.png') }}" alt="No Image" width="50" height="50" class="rounded">
                                    @endif
                            </div>
                        </div>
                        <div class="row mt-2">
                            <div class="col-md-6">
                                <label>Address : </label>
                                <input type="text" class="form-control  @error('address') is-invalid @enderror" name="address" value="{{old('address',$student->address)}}">
                                @error('address')
                                    <p class="invalid-feedback">{{ $message }}</p>
                                 @enderror
                            </div>
                            <div class="col-md-6 ">
                                <label>Course : </label>
                                <select name="course" class="form-select @error('course') is-invalid @enderror">
                                    <option {{ ($student->course=='') ? 'selected' :'' }} value="">Select...</option>
                                    <option {{ ($student->course=='BCA') ? 'selected' :'' }} value="BCA">BCA</option>
                                    <option {{ ($student->course=='MCA') ? 'selected' :'' }} value="MCA">MCA</option>
                                    <option {{ ($student->course=='BBA') ? 'selected' :'' }} value="BBA">BBA</option>
                                    <option {{ ($student->course=='MBA') ? 'selected' :'' }} value="MBA">MBA</option>
                                    <option {{ ($student->course=='B-TECH') ? 'selected' :'' }} value="B-TECH">B-TECH</option>
                                    <option {{ ($student->course=='HOTEL MANAGEMENT') ? 'selected' :'' }} value="HOTEL MANAGEMENT">HOTEL MANAGEMENT</option>
                                </select>
                                  @error('course')
                                    <p class="invalid-feedback">{{ $message }}</p>
                                 @enderror
                            </div>
                        </div>
                        <div class="row mt-2">
                            <div class="col-md-6 ">
                                <label>Status : </label>
                                <select name="status" id="status" class="form-select ">
                                    <option {{ ($student->status=='HOTEL MANAGEMENT') ? 'selected' :'' }} value="">Select...</option>
                                    <option {{ ($student->status=='Active') ? 'selected' :'' }} value="Active">Active</option>
                                    <option {{ ($student->status=='Inactive') ? 'selected' :'' }} value="Inactive">Inactive</option>
                                </select>
                                  {{-- @error('status')
                                    <p class="invalid-feedback">{{ $message }}</p>
                                 @enderror --}}
                            </div>
                        </div>
                        {{-- <div class="row mt-2">
                            <div class="col-md-6">
                                <label>Password : </label>
                                <input type="password" name="form-control" class="form-control  @error('password') is-invalid @enderror" id="password">
                                @error('password')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                 @enderror
                            </div>
                            <div class="col-md-6">
                                <label>Confirm Password : </label>
                                <input type="password" name="confirm_password" id="confirm_password" class="form-control  @error('confirm_password') is-invalid @enderror">
                                @error('confirm_password')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div> --}}
                        <div class="row mt-4">
                            <div class="col-md-8"></div>
                            <div class="col-md-4">
                                <!-- <input type="submit" name="submit" class="btn float-end btn-primary"> -->
                                <button type="submit" name="sublit" class="btn btn-outline-dark float-end fw-bold">Update</button>
                            </div>
                        </div>
                    </div>
                </form>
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
