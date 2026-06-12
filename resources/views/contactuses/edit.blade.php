<body>
    <div class="wrapper">
        @include('sidebar')

        <div class="main-panel">
            @livewire('header')
            <div class="container">
                <div class="page-inner">
                    <div class="page-header">
                        <h3 class="fw-bold mb-3">Edit Contactus</h3>
                        <a href="{{ url('/contactuses') }}" class="btn btn-danger btn-round ms-auto">
                            Back
                            <i class="fa fa-arrow-left"></i>
                        </a>
                    </div>
                    <div class="row">
                        <div class="col-md-12">
                            <div class="card">
                                <div class="card-body">
                                    <form action="{{ route('contactuses.update', $contactus->id) }}" method="POST" enctype="multipart/form-data">
                                        @csrf
                                        @method('PUT')

                                        <div class="row">  
                                            <div class="col-md-4">
                                                <div class="form-group">
                                                    <label for="title">Title <span class="symbol-required">*</span></label>
                                                    <input type="text" class="form-control" name="title" id="title" value="{{$contactus->title}}" placeholder="Enter Title" />
                                                </div>
                                                @error('title')
                                                <small class="text-danger">{{ $message }}</small>
                                                @enderror
                                            </div>
                                            <div class="col-md-4">
                                                <div class="form-group">
                                                    <label>Image</label>
                                                    <input id="image" type="file" name="image" class="form-control" placeholder="choose image" />
                                                    @if ($contactus->image)
                                                    <div><img id="imagePreviewPastImage" src="{{asset($contactus->image)}}" width="100" height="60" alt=""></div>
                                                    @endif
                                                </div>
                                                <img id="imagePreviewImage" src="#" alt="Image Preview" style="display: none; max-height: 60px; border: 1px solid #ccc;" />

                                                @error('image')
                                                <small class="text-danger">{{ $message }}</small>
                                                @enderror
                                            </div>
                                            <div class="col-md-4">
                                                <div class="form-group">
                                                    <label>banner</label>
                                                    <input id="banner" type="file" name="banner" class="form-control" placeholder="choose banner" />
                                                    @if ($contactus->banner)
                                                    <div><img id="imagePreviewPastBanner" src="{{asset($contactus->banner)}}" width="100" height="60" alt=""></div>
                                                    @endif
                                                </div>
                                                <img id="imagePreviewBanner" src="#" alt="Image Preview" style="display: none; max-height: 60px; border: 1px solid #ccc;" />

                                                @error('banner')
                                                <small class="text-danger">{{ $message }}</small>
                                                @enderror
                                            </div>
                                            
                                        </div>

                                        <div class="row">
                                            <div class="col-md-4">
                                                <div class="form-group">
                                                    <label for="contactname">Contact Name</label>
                                                    <input type="text" class="form-control" name="contactname" id="contactname" value="{{ $contactus->contactname }}" placeholder="Enter contactname" />
                                                </div>
                                                @error('contactname')
                                                <small class="text-danger">{{ $message }}</small>
                                                @enderror
                                            </div>
                                            <div class="col-md-4">
                                                <div class="form-group">
                                                    <label for="email">Email</label>
                                                    <input type="text" class="form-control" name="email" id="email" value="{{ $contactus->email }}" placeholder="Enter email" />
                                                </div>
                                                @error('email')
                                                <small class="text-danger">{{ $message }}</small>
                                                @enderror
                                            </div>
                                            <div class="col-md-4">
                                                <div class="form-group">
                                                    <label for="mobile">Mobile</label>
                                                    <input type="text" class="form-control" name="mobile" id="mobile" value="{{ $contactus->mobile }}" placeholder="Enter mobile" />
                                                </div>
                                                @error('mobile')
                                                <small class="text-danger">{{ $message }}</small>
                                                @enderror
                                            </div>
                                        </div>

                                        <div class="row">
                                            <div class="col-md-4">
                                                <div class="form-group">
                                                    <label for="phone">Phone</label>
                                                    <input type="text" class="form-control" name="phone" id="phone" value="{{ $contactus->phone }}" placeholder="Enter phone" />
                                                </div>
                                                @error('phone')
                                                <small class="text-danger">{{ $message }}</small>
                                                @enderror
                                            </div>
                                            <div class="col-md-4">
                                                <div class="form-group">
                                                    <label for="url">Url</label>
                                                    <input type="text" class="form-control" name="url" id="url" value="{{ $contactus->url }}" placeholder="Enter url" />
                                                </div>
                                                @error('url')
                                                <small class="text-danger">{{ $message }}</small>
                                                @enderror
                                            </div>
                                            <div class="col-md-4">
                                                <div class="form-group">
                                                    <label for="address">Address</label>
                                                    <textarea name="address" id="address" cols="30" rows="5" class="form-control">{{ $contactus->address }}</textarea>
                                                </div>
                                                @error('address')
                                                <small class="text-danger">{{ $message }}</small>
                                                @enderror
                                            </div>
                                        </div>

                                        <div class="row">
                                            <div class="col-md-4">
                                                <div class="form-group">
                                                    <label for="slug">Slug</label>
                                                    <input type="text" class="form-control" name="slug" id="slug" value="{{ $contactus->slug }}" placeholder="Enter Slug" />
                                                </div>
                                                @error('slug')
                                                <small class="text-danger">{{ $message }}</small>
                                                @enderror
                                            </div>
                                            <div class="col-md-4">
                                                <div class="form-group">
                                                    <label>Status</label>
                                                    <select name="status" id="status" class="form-control">
                                                        <option value="1" {{ old('status', $contactus->status) == 1 ? 'selected' : '' }}>Active</option>
                                                        <option value="0" {{ old('status', $contactus->status) == 0 ? 'selected' : '' }}>Inactive</option>
                                                    </select>
                                                </div>            
                                            </div>
                                        </div>
                                        <div class="row">
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <label for="order">Short Description</label>
                                                    <textarea name="short_desc" id="short_desc" cols="30" rows="5" class="form-control">{{ $contactus->short_desc }}</textarea>
                                                </div>
                                                @error('short_desc')
                                                <small class="text-danger">{{ $message }}</small>
                                                @enderror
                                            </div>
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <label for="order">Long Description</label>
                                                    <textarea name="long_desc" id="long_desc" cols="30" rows="5" class="form-control">{{$contactus->long_desc}}</textarea>
                                                </div>
                                                @error('long_desc')
                                                <small class="text-danger">{{ $message }}</small>
                                                @enderror
                                            </div>
                                        </div>
                                        
                                        <div>&nbsp;</div>
                                        <div>&nbsp;</div>
                                        <button type="submit" class="btn btn-primary">Update</button>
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
    $(document).ready(function() {
        $('#short_desc').summernote({
            height: 250  // set editor height
        });
        $('#long_desc').summernote({
            height: 250  // set editor height
        });
    });

    document.getElementById('image').addEventListener('change', function (event) {
        const imagePreview = document.getElementById('imagePreviewImage');
        const imagePreviewPast = document.getElementById('imagePreviewPastImage');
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

    document.getElementById('banner').addEventListener('change', function (event) {
        const imagePreview = document.getElementById('imagePreviewBanner');
        const imagePreviewPast = document.getElementById('imagePreviewPastBanner');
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