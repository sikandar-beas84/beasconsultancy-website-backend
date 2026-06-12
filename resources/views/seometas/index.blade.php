<body>
    <div class="wrapper">
        @include('sidebar')

        <div class="main-panel">
            @livewire('header')

            <div class="container">
                
                <div class="page-inner">
                    <div class="page-header">
                        <h3 class="fw-bold mb-3">Seo Meta</h3>
                        
                        <a href="{{ route('seometas.create') }}" class="btn btn-primary btn-round ms-auto">
                            Add Seo Meta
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
                                                    <th>Page Slug</th>
                                                    <th>Page Name</th>
                                                    <th>Title</th>
                                                    <th>Description</th>
                                                    <th>keyword</th>
                                                    <th>url</th>
                                                    <!--<th>robots</th>-->
                                                    <th>Image</th>
                                                    <th>Action</th>
                                                </tr>
                                            </thead>

                                            <tbody>
                                                @foreach($seometas as $seometa)
                                                <tr>
                                                    <td>{{$seometa->page_slug}}</td>
                                                    <td>{{$seometa->page_name}}</td>
                                                    <td>{{$seometa->title}}</td>
                                                    <td>{{$seometa->description}}</td>
                                                    <td>{{$seometa->keyword}}</td>
                                                    <td>{{$seometa->url}}</td>
                                                    <!--<td>{{$seometa->robots}}</td>-->
                                                    
                                                    <td>
                                                    @if (!empty($seometa->image) && file_exists(public_path($seometa->image)))
                                                        <img src="{{ asset($seometa->image) }}" width="150" height="50">
                                                    @else
                                                        NA
                                                    @endif
                                                    </td>
                                                   
                                                    <td>
                                                        <div class="form-button-action" style="align-items: baseline;">
                                                            <a href="{{ route('seometas.edit', $seometa->id) }}" class="btn btn-outline-primary btn-sm"><i class="fa fa-edit"></i></a>
                                                            &nbsp;
                                                            <form action="{{ route('seometas.destroy', $seometa->id) }}" method="post">
                                                                @csrf
                                                                @method('DELETE')
                                                                <input type="text" value="{{$seometa->id}}" name="id" hidden />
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