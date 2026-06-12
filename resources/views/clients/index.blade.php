<body>
    <div class="wrapper">
        @include('sidebar')

        <div class="main-panel">
            @livewire('header')

            <div class="container">
                
                <div class="page-inner">
                    <div class="page-header">
                        <h3 class="fw-bold mb-3">Clients</h3>
                        <a href="{{ route('clients.create') }}" class="btn btn-primary btn-round ms-auto">
                            Add Client
                            <i class="fa fa-plus"></i>
                        </a>
                    </div>
                    <div class="row">
                        <div class="col-md-12">
                            <div class="card">
                                <div class="card-body">
                                    <div class="table-responsive">
                                        <table id="basic-datatables" class="display table table-striped table-hover">
                                            <thead>
                                                <tr>
                                                    <th>Type</th>
                                                    <th>Name</th>
                                                    <th>Title</th>
                                                    <!-- <th>Description</th> -->
                                                    <th>Logo</th>
                                                    <th>Image</th>
                                                    <th>Order</th>
                                                    <!-- <th>Status</th> -->
                                                    <th>Action</th>
                                                </tr>
                                            </thead>

                                            <tbody>
                                                @foreach($clients as $client)
                                                <tr>
                                                    <td>
                                                        @if($client->type == 1)
                                                        <span>Client</span>
                                                        @else
                                                        <span>Partner</span>
                                                        @endif
                                                    </td>
                                                    <td>{{$client->name}}</td>
                                                    <td>{{$client->title}}</td>
                                                    <!-- <td>{{$client->description}}</td> -->
                                                    <td>
                                                    @if (!empty($client->logo) && file_exists(public_path($client->logo)))
                                                        <img src="{{ asset($client->logo) }}" width="150" height="50">
                                                    @else
                                                        NA
                                                    @endif
                                                    </td>
                                                    <td>
                                                    @if (!empty($client->image) && file_exists(public_path($client->image)))
                                                        <img src="{{ asset($client->image) }}" width="150" height="50">
                                                    @else
                                                        NA
                                                    @endif
                                                    </td>
                                                    <td>{{$client->order}}</td>
                                                    <!-- <td>
                                                        @if($client->status == 1)
                                                        <span style="color: green;">Active</span>
                                                        @else
                                                        <span style="color: green;">InActive</span>
                                                        @endif
                                                    </td> -->
                                                    <td>
                                                        <div class="form-button-action" style="align-items: baseline;">
                                                            <a href="{{ route('clients.edit', $client->id) }}" class="btn btn-outline-primary btn-sm"><i class="fa fa-edit"></i></a>
                                                            &nbsp;
                                                            <form action="{{ route('clients.destroy', $client->id) }}" method="post">
                                                                @csrf
                                                                @method('DELETE')
                                                                <input type="text" value="{{$client->id}}" name="id" hidden />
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