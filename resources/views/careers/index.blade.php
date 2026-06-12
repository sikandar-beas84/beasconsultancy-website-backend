<body>
    <div class="wrapper">
        @include('sidebar')

        <div class="main-panel">
            @livewire('header')

            <div class="container">
                
                <div class="page-inner">
                    <div class="page-header">
                        <h3 class="fw-bold mb-3">Careers</h3>
                        <a href="{{ route('careers.create') }}" class="btn btn-primary btn-round ms-auto">
                            Add Career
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
                                                    <th>Slug</th>
                                                    <th>Role</th>
                                                    <th>Level</th>
                                                    <!-- <th>Description</th> -->
                                                    <!-- <th>Required Skills</th>
                                                    <th>Aditional Skills</th>
                                                    <th>Key Responsibility</th> -->
                                                    <th>Experience</th>
                                                    <th>Duration</th>
                                                    <th>Vacancy</th>
                                                    <!-- <th>Joining</th> -->
                                                    <!-- <th>Image</th> -->
                                                    <th>Order</th>
                                                     <th>Status</th> 
                                                    <th>Action</th>
                                                </tr>
                                            </thead>

                                            <tbody>
                                                @foreach($careers as $client)
                                                <tr>
                                                    <td>{{$client->title}}</td>
                                                    <td>{{$client->role}}</td>
                                                    <td>{{$client->level}}</td>
                                                    <!-- <td>{{$client->description}}</td> -->
                                                    <!-- @php 
                                                    $client->required_skills = is_array($client->required_skills) ? implode(', ', $client->required_skills) : $client->required_skills;  
                                                    $client->additional_skills = is_array($client->additional_skills) ? implode(', ', $client->additional_skills) : $client->additional_skills;
                                                    @endphp
                                                    <td title="{{$client->required_skills}}">
                                                        {{ \Illuminate\Support\Str::limit($client->required_skills) }}
                                                    </td>
                                                    <td title="{{$client->additional_skills}}">
                                                        {{ \Illuminate\Support\Str::limit($client->additional_skills) }}
                                                    </td> -->
                                                    <td>{{$client->experience}}</td>
                                                    <td>{{$client->duration}}</td>
                                                    <td>{{$client->vacancy}}</td>
                                                    <!-- <td>{{$client->joining_from}}</td> -->
                                                    
                                                    <!-- <td>
                                                    @if (!empty($client->image) && file_exists(public_path($client->image)))
                                                        <img src="{{ asset($client->image) }}" width="150" height="50">
                                                    @else
                                                        NA
                                                    @endif
                                                    </td> -->
                                                    <td>{{$client->order}}</td>
                                                    <td>
                                                        @if($client->status == 1)
                                                        <span style="color: green;">Active</span>
                                                        @else
                                                        <span style="color: red;">Inactive</span>
                                                        @endif
                                                    </td>
                                                    <td>
                                                        <div class="form-button-action" style="align-items: baseline;">
                                                            <a href="{{ route('careers.edit', $client->id) }}" class="btn btn-outline-primary btn-sm"><i class="fa fa-edit"></i></a>
                                                            &nbsp;
                                                            <form action="{{ route('careers.destroy', $client->id) }}" method="post">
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