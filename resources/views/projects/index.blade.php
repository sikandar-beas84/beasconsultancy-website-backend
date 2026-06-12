<body>
    <div class="wrapper">
        @include('sidebar')

        <div class="main-panel">
            @livewire('header')

            <div class="container">
                
                <div class="page-inner">
                    <div class="page-header">
                        <h3 class="fw-bold mb-3">Projects</h3>
                        <a href="{{ route('projects.create') }}" class="btn btn-primary btn-round ms-auto">
                            Add Project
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
                                                    <th>Image</th>
                                                    <th>Order</th>
                                                    <th>Technology</th>
                                                    <th>Slug</th>
                                                    <th>Status</th>
                                                    <th>Action</th>
                                                </tr>
                                            </thead>

                                            <tbody>
                                                @foreach($projects as $project)
                                                <tr>
                                                    <td>{{$project->title}}</td>
                                                    <td>
                                                    @if (!empty($project->image) && file_exists(public_path($project->image)))
                                                        <img src="{{ asset($project->image) }}" width="150" height="100">
                                                    @else
                                                        NA
                                                    @endif
                                                    </td>
                                                    <td>{{$project->order}}</td>
                                                    <td>
                                                    @php
                                                            $platforms = old('technology_platform', $project->technology_platform ?? []);
                                                            $platforms = is_array($platforms) && count($platforms) > 0 ? $platforms : [''];
                                                        @endphp
                                                        @if(!empty($platforms))
                                                        @foreach ($platforms as $index => $platform)
                                                        <div>{{ $platform }}</div>
                                                        @endforeach
                                                        @endif
                                                    </td>
                                                    
                                                    <td>{{$project->slug}}</td>
                                                    <td>
                                                        @if($project->status == 1)
                                                        <span style="color: green;">Active</span>
                                                        @else
                                                        <span style="color: red;">InActive</span>
                                                        @endif
                                                    </td>
                                                    <td>
                                                        <div class="form-button-action" style="align-items: baseline;">
                                                            <a href="{{ route('projects.edit', $project->id) }}" class="btn btn-outline-primary btn-sm"><i class="fa fa-edit"></i></a>
                                                            &nbsp;
                                                            <form action="{{ route('projects.destroy', $project->id) }}" method="post">
                                                                @csrf
                                                                @method('DELETE')
                                                                <input type="text" value="{{$project->id}}" name="id" hidden />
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