<body>
    <div class="wrapper">
        @include('sidebar')

        <div class="main-panel">
            @livewire('header')

            <div class="container">
                
                <div class="page-inner">
                    <div class="page-header">
                        <h3 class="fw-bold mb-3">Blog</h3>
                        <a href="{{ route('blogs.create') }}" class="btn btn-primary btn-round ms-auto">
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
                                                    <th>Order</th>
                                                    <th>Image</th>
                                                    <th>Status</th>
                                                    <th>Action</th>
                                                </tr>
                                            </thead>

                                            <tbody>
                                                @foreach($blogs as $blog)
                                                <tr>
                                                    <td>{{$blog->title}}</td>
                                                    <td>{{$blog->slug}}</td>
                                                    <td>{{$blog->order}}</td>
                                                    
                                                    <td>
                                                    @if (!empty($blog->image) && file_exists(public_path($blog->image)))
                                                        <img src="{{ asset($blog->image) }}" width="150" height="50">
                                                    @else
                                                        NA
                                                    @endif
                                                    </td>
                                                   
                                                    <td>
                                                        @if($blog->status == 1)
                                                        <span style="color: green;">Active</span>
                                                        @else
                                                        <span style="color: red;">InActive</span>
                                                        @endif
                                                    </td>
                                                    <td>
                                                        <div class="form-button-action" style="align-items: baseline;">
                                                        <a href="{{ route('blogs.content', $blog->id) }}" class="btn btn-sm btn-outline-primary" title="Show Comments">
                                                            <i class="fa fa-indent"></i>
                                                        </a> &nbsp;
                                                            <a href="{{ route('blogs.edit', $blog->id) }}" class="btn btn-outline-primary btn-sm" title="Edit"><i class="fa fa-edit"></i></a>
                                                            &nbsp;
                                                            <form action="{{ route('blogs.destroy', $blog->id) }}" method="post">
                                                                @csrf
                                                                <input type="text" value="{{$blog->id}}" name="id" hidden />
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