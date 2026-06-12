<body>
    <div class="wrapper">
        @include('sidebar')

        <div class="main-panel">
            @livewire('header')

            <div class="container">
                
                <div class="page-inner">
                    <div class="page-header">
                        <h3 class="fw-bold mb-3">Gallery</h3>
                        <a href="{{ route('gallery_add') }}" class="btn btn-primary btn-round ms-auto">
                            Add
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
                                                    <th>Title</th>
                                                    <th>Slug</th>
                                                    <th>Type</th>
                                                    <th>Image</th>
                                                    <th>Status</th>
                                                    <th>Action</th>
                                                </tr>
                                            </thead>

                                            <tbody>
                                                @foreach($gallery as $gallery)
                                                <tr>
                                                    <td>{{$gallery->title}}</td>
                                                    <td>{{$gallery->slug}}</td>
                                                    <td>
                                                        @if($gallery->type == 1)
                                                        <span>Certificate</span>
                                                        @else
                                                        <span>Other</span>
                                                        @endif
                                                    </td>
                                                    <td>
                                                    @if (!empty($gallery->image) && file_exists(public_path($gallery->image)))
                                                        <img src="{{ asset($gallery->image) }}" width="150" height="50">
                                                    @else
                                                        NA
                                                    @endif
                                                    </td>
                                                   
                                                    <td>
                                                        @if($gallery->status == 1)
                                                        <span style="color: green;">Active</span>
                                                        @else
                                                        <span style="color: red;">InActive</span>
                                                        @endif
                                                    </td>
                                                    <td>
                                                        <div class="form-button-action" style="align-items: baseline;">
                                                            <a href="{{ route('gallery_edit', $gallery->id) }}" class="btn btn-outline-primary btn-sm"><i class="fa fa-edit"></i></a>
                                                            &nbsp;
                                                            <form action="{{ route('gallery_delete') }}" method="post">
                                                                @csrf
                                                                <input type="text" value="{{$gallery->id}}" name="id" hidden />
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
            
            @livewireScripts
            @include('footer')
        </div>


    </div>

</body>

</html>