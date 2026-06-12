<body>
    <div class="wrapper">
        @include('sidebar')

        <div class="main-panel">
            @livewire('header')

            <div class="container">
                
                <div class="page-inner">
                    <div class="page-header">
                        <h3 class="fw-bold mb-3">Applicants</h3>
                        <!-- <a href="{{url('/testimonial/add')}}" class="btn btn-primary btn-round ms-auto">
                            Add
                            <i class="fa fa-plus"></i>
                        </a> -->
                    </div>
                    <div class="row">
                        <div class="col-md-12">
                            <div class="card">
                                <div class="card-body">
                                    <div class="table-responsive">
                                        <table id="basic-datatables" class="display table table-striped table-hover">
                                            <thead>
                                                <tr>
                                                    <th>Name</th>
                                                    <th>Email</th>
                                                    <th>Phone</th>
                                                    <th>Job </th>
                                                    <th>Resume</th>
                                                    <th>Date</th>
                                                </tr>
                                            </thead>

                                            <tbody>
                                                @if(!empty($applicants))
                                                @foreach(@$applicants as $key => $applicant)
                                                <tr>
                                                    <td>{{$applicant->name}}</td>
                                                    <td>{{$applicant->email}}</td>
                                                    <td>{{$applicant->phone}}</td>
                                                    <td>{{$applicant->title}}</td>
                                                    <td>
                                                        <a href="{{ asset($applicant->resume) }}" class="btn btn-primary">Download</a>
                                                    </td>
                                                    <td>{{$applicant->created_at}}</td>
                                                    <!-- <td><img src="{{ asset('assets/img/applicant/' . $applicant->resume) }}" width="30"></td> -->
                                                </tr>
                                                @endforeach
                                                @endif

                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>
                        </div>

                    </div>
                </div>
            </div>
            @livewireScripts
            @include('footer')
        </div>


    </div>

</body>

</html>