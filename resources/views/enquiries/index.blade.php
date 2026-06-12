<body>
    <div class="wrapper">
        @include('sidebar')

        <div class="main-panel">
            @livewire('header')

            <div class="container">
                
                <div class="page-inner">
                    <div class="page-header">
                        <h3 class="fw-bold mb-3">Enquiries</h3>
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
                                                    <th>Subject</th>
                                                    <th>Message</th>
                                                    <!--<th>File</th>-->
                                                    <th>Date</th>
                                                </tr>
                                            </thead>

                                            <tbody>
                                                @if(!empty($enquiries))
                                                @foreach(@$enquiries as $key => $enquiry)
                                                <tr>
                                                    <td>{{$enquiry->name}}</td>
                                                    <td>{{$enquiry->email}}</td>
                                                    <td>{{$enquiry->phone}}</td>
                                                    <td>{{$enquiry->subject}}</td>
                                                    <td title="{{$enquiry->message}}">
                                                        {{ \Illuminate\Support\Str::limit($enquiry->message, $limit = 150, $end = '...') }}
                                                    </td>
                                                    <!--<td>-->
                                                    <!--    @if(!empty($enquiry->image))-->
                                                    <!--    <a href="{{ asset($enquiry->image) }}" class="btn btn-primary">Download</a>-->
                                                    <!--    @else-->
                                                    <!--    NA-->
                                                    <!--    @endif-->
                                                    <!--</td>-->
                                                    <td>{{$enquiry->created_at}}</td>
                                                    <!-- <td><img src="{{ asset('assets/img/enquiry/' . $enquiry->profile_photo_path) }}" width="30"></td> -->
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