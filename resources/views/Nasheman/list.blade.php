<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <link rel="stylesheet" href="{{asset('css/Bootstrap.min.css')}}">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.2.1/css/all.min.css"
        integrity="sha512-MV7K8+y+gLIBoVD59lQIYicR65iaqukzvf/nwasF0nqhPay5w/9lJmVM2hMDcnK1OnMGCdVK+iQrJ7lzPJQd1w=="
        crossorigin="anonymous" referrerpolicy="no-referrer" />
    <title>SDC (PWD) Form</title>
    <style>
        body {
            margin: 0;
            background-color: rgb(91, 91, 255);
        }
    </style>
</head>

<body>
    <div class="container py-3">
        <div class="m-3">
            <a href="/nashemantracking" class="btn btn-secondary">
                BACK
            </a>
        </div>
        <section class="h-100" style="background-color: #eee;">
            <div class="container h-100 py-5">
                <div class="row d-flex justify-content-center align-items-center h-100">
                    <div class="col-10">

                        <div class="d-flex justify-content-between align-items-center mb-4">
                            <h3 class="fw-normal mb-0 text-black">SDC (PWD) Applied Courses</h3>
                        </div>

                        <div class="card rounded-3 mb-4">
                            <div class="card-body p-4">
                                @foreach ($nashemans as $nasheman)
                                    <div class="row d-flex justify-content-between align-items-center mb-3"
                                        style="border-bottom: 1px solid black;">

                                        <div class="col-md-8 col-lg-8 col-xl-8">
                                            <h3 class="lead fw-normal mb-2"><b style="">Course : </b>
                                                @foreach (App\Models\NashemanCourse::all() as $course)
                                                @if ($course->id == $nasheman->course_id)
                                                    {{ $course->name }}
                                                @endif
                                                @endforeach
                                            </h3>
                                            <p>
                                                <span class="text-muted">Course Center :
                                                </span>
                                                @foreach (App\Models\Nashemancenter::all() as $center)
                                                @if ($center->id == $nasheman->center_id)
                                                    {{ $center->name }}
                                                @endif
                                                @endforeach
                                                <br>
                                                <span class="text-muted">District :
                                                </span>
                                                @foreach (App\Models\Bdistrict::all() as $dis)
                                                @if ($dis->id == $nasheman->district_id)
                                                    {{ $dis->name }}
                                                @endif
                                                @endforeach
                                                <br>
                                                <span class="text-muted">Qualification of Trainee :
                                                </span>
                                                @foreach (App\Models\Degreename::all() as $deg)
                                                @if ($deg->id == $nasheman->qualification_id)
                                                    {{ $deg->name }}
                                                @endif
                                                @endforeach
                                                <br>
                                                <span class="text-muted">Duration of the course :
                                                </span>
                                                {{ $nasheman->duration }}
                                            </p>
                                        </div>
                                        <div class="col-md-2 col-lg-2 col-xl-2 text-end">
                                            @if ($nasheman->approval == 'Accepted')
                                                <button class="btn btn-success">
                                                    Approved
                                                </button>
                                            @else
                                                <a href="/nasheman/edit/{{ $nasheman->id }}" class="text-success">
                                                    <i class="fas fa-edit fa-lg"></i>
                                                </a>
                                                &nbsp; &nbsp;
                                                <a type="button" class="text-danger" data-toggle="modal"
                                                    data-target="#deleteNasheman">
                                                    <i class="fas fa-trash fa-lg"></i>
                                                </a>
                                            @endif
                                        </div>
                                    </div>
                                    {{-- update apply course --}}
                                    <div class="modal fade" id="updateCourseModal" tabindex="-1" role="dialog"
                                        aria-labelledby="updateCourseModal" aria-hidden="true">
                                        <div class="modal-dialog" role="document">
                                            <div class="modal-content">
                                                <div class="modal-header">
                                                    <h5 class="modal-title" id="updateCourseModal">{{ $nasheman->id }}</h5>
                                                    <button type="button" class="close" data-dismiss="modal"
                                                        aria-label="Close">
                                                        <span aria-hidden="true">&times;</span>
                                                    </button>
                                                </div>
                                                <div class="modal-body">
                                                    <form>
                                                        <div class="form-group">
                                                            <label for="recipient-name"
                                                                class="col-form-label">Recipient:</label>
                                                            <input type="text" class="form-control"
                                                                id="recipient-name">
                                                        </div>
                                                        <div class="form-group">
                                                            <label for="message-text"
                                                                class="col-form-label">Message:</label>
                                                            <textarea class="form-control" id="message-text"></textarea>
                                                        </div>
                                                    </form>
                                                </div>
                                                <div class="modal-footer">
                                                    <button type="button" class="btn btn-secondary"
                                                        data-dismiss="modal">Close</button>

                                                    <button type="button" class="btn btn-primary">Send message</button>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    {{-- end update apply course --}}
                                    {{-- delete course --}}
                                    <div class="modal fade" id="deleteNasheman" tabindex="-1" role="dialog"
                                        aria-labelledby="deleteNashemanLabel" aria-hidden="true">
                                        <div class="modal-dialog" role="document">
                                            <div class="modal-content">
                                                <div class="modal-header">
                                                    <h5 class="modal-title" id="deleteNashemanLabel">Delete Applied
                                                        Course </h5>
                                                    <button type="button" class="close" data-dismiss="modal"
                                                        aria-label="Close">
                                                        <span aria-hidden="true">&times;</span>
                                                    </button>
                                                </div>
                                                <div class="modal-body">
                                                    You are really want to delete course request!
                                                </div>
                                                <div class="modal-footer">
                                                    <button type="button" class="btn btn-secondary"
                                                        data-dismiss="modal">Close</button>
                                                    <a href="/nasheman/{{ $nasheman->id }}" class="btn btn-danger">
                                                        Delete
                                                    </a>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    {{-- end delete course --}}
                                @endforeach
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </div>
    <!--/container-->



    <script src="https://code.jquery.com/jquery-3.2.1.slim.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/popper.js@1.12.9/dist/umd/popper.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.0.0/dist/js/bootstrap.min.js"></script>
     <!-- Google tag (gtag.js) -->
 <script async src="https://www.googletagmanager.com/gtag/js?id=G-MEJMNHHFKH"></script>
 <script>
   window.dataLayer = window.dataLayer || [];
   function gtag(){dataLayer.push(arguments);}
   gtag('js', new Date());
   gtag('config', 'G-MEJMNHHFKH');
 </script>


</body>

</html>
