<body>
    <div class="wrapper">
        @include('sidebar')

        <div class="main-panel">
            @livewire('header')

            <div class="container">
                
                <div class="page-inner">
                    <div class="page-header">
                        <h3 class="fw-bold mb-3">Expert</h3>
                        @if( count( $experts) == 0 )
                        <a href="{{ route('experts.create') }}" class="btn btn-primary btn-round ms-auto">
                            Add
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
                                                    <th>Description</th>
                                                    <th>Image</th>
                                                    <th>Status</th>
                                                    <th>Action</th>
                                                </tr>
                                            </thead>

                                            <tbody>
                                                @foreach($experts as $expert)
                                                <tr>
                                                    <td>{{$expert->title}}</td>
                                                    <td>{{$expert->description}}</td>
                                                    <td>
                                                    @if (!empty($expert->image) && file_exists(public_path($expert->image)))
                                                        <img src="{{ asset($expert->image) }}" width="150" height="50">
                                                    @else
                                                        NA
                                                    @endif
                                                    </td>
                                                   
                                                    <td>
                                                        @if($expert->status == 1)
                                                        <span style="color: green;">Active</span>
                                                        @else
                                                        <span style="color: green;">InActive</span>
                                                        @endif
                                                    </td>
                                                    <td>
                                                        <div class="form-button-action" style="align-items: baseline;">
                                                            <a href="{{ route('experts.edit', $expert->id) }}" class="btn btn-outline-primary btn-sm"><i class="fa fa-edit"></i></a>
                                                            &nbsp;
                                                            <form action="{{ route('experts.destroy', $expert->id) }}" method="post">
                                                                @csrf
                                                                @method('DELETE')
                                                                <input type="text" value="{{$expert->id}}" name="id" hidden />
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