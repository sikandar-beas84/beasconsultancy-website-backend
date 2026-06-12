<body>
    <div class="wrapper">
        @include('sidebar')

        <div class="main-panel">
            @livewire('header')

            <div class="container">
                
                <div class="page-inner">
                    <div class="page-header">
                        <h3 class="fw-bold mb-3">Contact Us</h3>
                        @if( count( $contactuses) == 0 )
                        <a href="{{ route('contactuses.create') }}" class="btn btn-primary btn-round ms-auto">
                            Add Contact Us
                            <i class="fa fa-plus"></i>
                        </a>
                        @endif
                    </div>
                    <div class="row">
                        <div class="col-md-12">
                            <div class="card">
                                <div class="card-body">
                                    <div class="table-responsive">
                                        <table id="basic-datatables" class="display table table-striped table-hover">
                                            <thead>
                                                <tr>
                                                    <th>Title</th>
                                                    <!-- <th>Long Description</th> -->
                                                    <th>Contact Name</th>
                                                    <th>Email</th>
                                                    <th>Phone</th>
                                                    <th>Mobile</th>
                                                    <!-- <th>Address</th>
                                                    <th>Url</th>
                                                    <th>Banner</th> -->
                                                    <!-- <th>Image</th> -->
                                                    <th>Status</th>
                                                    <th>Action</th>
                                                </tr>
                                            </thead>

                                            <tbody>
                                                @foreach($contactuses as $contactus)
                                                <tr>
                                                    <td>{{$contactus->title}}</td>
                                                    <!-- <td>{{$contactus->long_desc}}</td> -->
                                                    <td>{{$contactus->contactname}}</td>
                                                    <td>{{$contactus->email}}</td>
                                                    <td>{{$contactus->phone}}</td>
                                                    <td>{{$contactus->mobile}}</td>
                                                    <!-- <td>{{$contactus->address}}</td>
                                                    <td>{{$contactus->url}}</td>
                        
                                                    <td>
                                                    @if (!empty($contactus->banner) && file_exists(public_path($contactus->banner)))
                                                        <img src="{{ asset($contactus->banner) }}" width="150" height="50">
                                                    @else
                                                        NA
                                                    @endif
                                                    </td> -->
                                                   
                                                    <td>
                                                        @if($contactus->status == 1)
                                                        <span style="color: green;">Active</span>
                                                        @else
                                                        <span style="color: green;">InActive</span>
                                                        @endif
                                                    </td>
                                                    <td>
                                                        <div class="form-button-action" style="align-items: baseline;">
                                                            <a href="{{ route('contactuses.edit', $contactus->id) }}" class="btn btn-outline-primary btn-sm"><i class="fa fa-edit"></i></a>
                                                            &nbsp;
                                                            <form action="{{ route('contactuses.destroy', $contactus->id) }}" method="post">
                                                                @csrf
                                                                @method('DELETE')
                                                                <input type="text" value="{{$contactus->id}}" name="id" hidden />
                                                                <button type="submit" data-bs-toggle="tooltip" class="btn btn-outline-danger btn-sm" title="Remove">
                                                                    <i class="fa fa-times"></i>
                                                                </button>
                                                            </form>
                                                        </div>
                                                    </td>
                                                </tr>
                                                @endforeach
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>
                        </div>

                    </div>
                </div>
            </div>
            <!-- Modal -->
            <div class="modal fade" id="addRowModal" tabindex="-1" role="dialog" aria-hidden="true">
                <div class="modal-dialog" role="document">
                    <div class="modal-content">
                        <div class="modal-header border-0">
                            <h5 class="modal-title">
                                <span class="fw-mediumbold"> New</span>
                                <span class="fw-light"> Row </span>
                            </h5>
                            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                <span aria-hidden="true">&times;</span>
                            </button>
                        </div>
                        <div class="modal-body">
                            <p class="small">
                                Create a new row using this form, make sure you
                                fill them all
                            </p>
                            <form>
                                <div class="row">
                                    <div class="col-sm-12">
                                        <div class="form-group form-group-default">
                                            <label>Name</label>
                                            <input id="addName" type="text" class="form-control" placeholder="fill name" />
                                        </div>
                                    </div>
                                    <div class="col-md-6 pe-0">
                                        <div class="form-group form-group-default">
                                            <label>Position</label>
                                            <input id="addPosition" type="text" class="form-control" placeholder="fill position" />
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group form-group-default">
                                            <label>Office</label>
                                            <input id="addOffice" type="text" class="form-control" placeholder="fill office" />
                                        </div>
                                    </div>
                                </div>
                            </form>
                        </div>
                        <div class="modal-footer border-0">
                            <button type="button" id="addRowButton" class="btn btn-primary">
                                Add
                            </button>
                            <button type="button" class="btn btn-danger" data-dismiss="modal">
                                Close
                            </button>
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