<body>
    <div class="wrapper">
        @include('sidebar')

        <div class="main-panel">
            @livewire('header')

            <div class="container">
                <div class="page-inner">
                    <div class="page-header">
                        <h3 class="fw-bold mb-3">Testimonials: Edit</h3>
                        <a href="{{ url('/testimonials') }}" class="btn btn-danger btn-round ms-auto">
                            Back
                            <i class="fa fa-arrow-left"></i>
                        </a>
                    </div>
                    <div class="row">
                        <div class="col-md-12">
                            <div class="card">
                                <div class="card-body">
                                    <form action="{{ url('/testimonial/update-save') }}" method="post" enctype="multipart/form-data">
                                        @csrf
                                        <div class="row">
                                            <div class="col-md-4">
                                                <div class="form-group">
                                                    <label for="name">Name</label>
                                                    <input type="text" class="form-control" name="name" id="name" value="{{@$toReturn['testimonial']->name}}" placeholder="Enter Name" />
                                                    <input type="text" class="form-control" value="{{@$toReturn['testimonial']->id}}" name="id" hidden />
                                                    @error('name')
                                                    <small class="form-text text-muted text-danger">{{$message}}</small>
                                                    @enderror
                                                </div>
                                            </div>
                                            <div class="col-md-4">
                                                <div class="form-group">
                                                    <label for="email2">Email Address</label>
                                                    <input type="email" class="form-control" name="email" value="{{@$toReturn['testimonial']->email}}" id="email2" placeholder="Enter Email" />
                                                    @error('email')
                                                    <small class="form-text text-muted text-danger">{{$message}}</small>
                                                    @enderror
                                                </div>
                                            </div>
                                            <div class="col-md-4">
                                                <div class="form-group">
                                                    <label for="role">Role</label>
                                                    <input type="text" class="form-control" name="role" id="role" value="{{@$toReturn['testimonial']->role}}" placeholder="Enter Role" />
                                                   
                                                </div>
                                            </div>
                                            
    
                                            <div class="col-md-4">
                                                <div class="form-group">
                                                    <label for="message">Message</label>
                                                    <input type="text" class="form-control" name="message" id="message" value="{{@$toReturn['testimonial']->message}}" placeholder="Enter Messages" />
                                                    @error('message')
                                                    <small class="form-text text-muted text-danger">{{$message}}</small>
                                                    @enderror
                                                </div>
                                            </div>
                                            <div class="col-md-4">
                                                <div class="form-group">
                                                    <label for="profile_photo_path">Profile Pic</label>
                                                    <input type="file" class="form-control" name="profile_photo_path" id="profile_photo_path" placeholder="Enter Profile Pic" />
                                                    @if (@$toReturn['testimonial']->profile_photo_path)
                                                    @php
                                                        $path = "assets/img/testimonial/".@$toReturn['testimonial']->profile_photo_path;
                                                    @endphp
                                                    <div><img id="imagePreviewPast" src="{{asset($path)}}" width="100" height="60" alt=""></div>
                                                    @endif
                                                    <img id="imagePreview" src="#" alt="Image Preview" style="display: none; max-height: 60px; border: 1px solid #ccc;" />

                                                </div>
                                            </div>
                                        </div>
                                        <div class="card-action">
                                            <button type="submit" class="btn btn-success">Submit</button>
                                            <!-- <button class="btn btn-danger">Cancel</button> -->
                                        </div>
                                    </form>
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
<script>
    document.getElementById('profile_photo_path').addEventListener('change', function (event) {
        const imagePreview = document.getElementById('imagePreview');
        const imagePreviewPast = document.getElementById('imagePreviewPast');
        const file = event.target.files[0];

        if (file) {
            const reader = new FileReader();

            reader.onload = function (e) {
                imagePreview.src = e.target.result;
                imagePreview.style.display = 'block';
                imagePreviewPast.style.display = 'none';
            };

            reader.readAsDataURL(file);
        } else {
            imagePreview.src = '#';
            imagePreview.style.display = 'none';
        }
    });
</script>
</html>