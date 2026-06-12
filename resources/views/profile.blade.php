<body>
    <div class="wrapper">
        @include('sidebar')

        <div class="main-panel">
            @livewire('header')

            <div class="container">
                <div class="page-inner">
                    <div class="page-header">
                        <h3 class="fw-bold mb-3">Profile</h3>
                        <a href="{{ url('/dashboard') }}" class="btn btn-danger btn-round ms-auto">
                            Back
                            <i class="fa fa-arrow-left"></i>
                        </a>
                    </div>
                    <div class="row">
                        <div class="col-md-12">
                            <div class="card">
                                <div class="card-body">
                                    <div class="row">
                                        <div class="col-md-8">
                                            <div class="row">
                                                <div class="col-md-4">
                                                    <div class="form-group">
                                                        <label for="name">Name</label>
                                                        <input type="text" class="form-control" name="name" id="name" readonly value="{{@$user->name}}" placeholder="Enter Name" />
                                                        
                                                    </div>
                                                </div>
                                                <div class="col-md-4">
                                                    <div class="form-group">
                                                        <label for="email2">Email Address</label>
                                                        <input type="email" class="form-control" name="email" id="email2" readonly value="{{@$user->email}}" placeholder="Enter Email" />
                                                        
                                                    </div>
                                                </div>
                                                <div class="col-md-4">
                                                    <div class="form-group">
                                                        <label for="password">Password</label>
                                                        <input type="password" class="form-control" name="password" id="password" readonly value="{{@$user->password}}" placeholder="Password" />
                                                        
                                                    </div>
        
                                                </div>
        
                                                <div class="col-md-4">
                                                    <div class="form-group">
                                                        <label for="address">Address</label>
                                                        <input type="text" class="form-control" name="address" id="address" readonly value="{{@$user->address}}" placeholder="Enter Address" />
                                                    </div>
                                                </div>
                                                <div class="col-md-4">
                                                    <div class="form-group">
                                                        <label for="phone">Phone</label>
                                                        <input type="number" class="form-control" name="phone" id="phone" readonly value="{{@$user->phone}}" placeholder="Enter Phone" />
                                                        
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-md-4">
                                            <div class="form-group">
                                            <img src="{{ asset('assets/img/user/' . $user->profile_photo_path) }}" width="150" >
                                            </div>
                                        </div>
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