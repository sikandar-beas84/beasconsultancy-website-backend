<body>
    <div class="wrapper">
        @include('sidebar')

        <div class="main-panel">
            @livewire('header')

            <div class="container">
                
                <div class="page-inner">
                    <div class="page-header">
                        <h3 class="fw-bold mb-3">Blog Cmment</h3>
                        <a href="{{ route('blogs.index') }}" class="btn btn-danger btn-round ms-auto">
                            Back
                            <i class="fa fa-arrow-left"></i>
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
                                                    <th>Name</th>
                                                    <th>Email</th>
                                                    <th>Url</th>
                                                    <th>Comment</th>
                                                </tr>
                                            </thead>

                                            <tbody>
                                                @foreach($contents as $blog)
                                                <tr>
                                                    <td>{{$blog->name}}</td>
                                                    <td>{{$blog->email}}</td>
                                                    <td>{{$blog->url}}</td>
                                                    <td>{{$blog->comment}}</td>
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