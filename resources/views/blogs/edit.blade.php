<body>
    <div class="wrapper">
        @include('sidebar')

        <div class="main-panel">
            @livewire('header')
            <div class="container">
                <div class="page-inner">
                    <div class="page-header">
                        <h3 class="fw-bold mb-3">Edit</h3>
                        <a href="{{ url('/blogs') }}" class="btn btn-danger btn-round ms-auto">
                            Back
                            <i class="fa fa-arrow-left"></i>
                        </a>
                    </div>
                    <div class="row">
                        <div class="col-md-12">
                            <div class="card">
                                <div class="card-body">
                                    <form action="{{ route('blogs.update', $blog->id) }}" method="POST" enctype="multipart/form-data">
                                        @csrf
                                        @method('PUT')

                                        <div class="row">  
                                            <div class="col-md-4">
                                                <div class="form-group">
                                                    <label for="title">Title <span class="symbol-required">*</span></label>
                                                    <input type="text" class="form-control" name="title" id="title" value="{{$blog->title}}" placeholder="Enter Title" />
                                                    <input type="text" hidden class="form-control" name="id" id="id" value="{{$blog->id}}" />
                                                </div>
                                                @error('title')
                                                <small class="text-danger">{{ $message }}</small>
                                                @enderror
                                            </div>
                                            <div class="col-md-4">
                                                <div class="form-group">
                                                    <label for="title">Slug <span class="symbol-required">*</span> </label>
                                                    <input type="text" class="form-control" name="slug" id="slug" value="{{$blog->slug}}" placeholder="Enter slug" />
                                                </div>
                                                @error('slug')
                                                <small class="text-danger">{{ $message }}</small>
                                                @enderror
                                            </div>
                                            <div class="col-md-4">
                                                <div class="form-group">
                                                    <label for="title">Type </label>
                                                    <input type="text" class="form-control" name="type" id="type" value="{{$blog->type}}" placeholder="Enter type" />
                                                </div>
                                                @error('type')
                                                <small class="text-danger">{{ $message }}</small>
                                                @enderror
                                            </div>
                                            <div class="col-md-4">
                                                <div class="form-group">
                                                    <label for="author_name">Author Name </label>
                                                    <input type="text" class="form-control" name="author_name" id="author_name" value="{{$blog->author_name}}" placeholder="Enter author name" />
                                                </div>
                                                @error('author_name')
                                                <small class="text-danger">{{ $message }}</small>
                                                @enderror
                                            </div>
                                            <div class="col-md-4">
                                                <div class="form-group">
                                                    <label for="author_description">Author Description </label>
                                                    <input type="text" class="form-control" name="author_description" id="author_description" value="{{$blog->author_description}}" placeholder="Enter author description" />
                                                </div>
                                                @error('author_description')
                                                <small class="text-danger">{{ $message }}</small>
                                                @enderror
                                            </div>
                                            <!-- <div class="col-md-4">
                                                <div class="form-group">
                                                    <label for="quote">Quote </label>
                                                    <input type="text" class="form-control" name="quote" id="quote" value="{{$blog->quote}}" placeholder="Enter quote" />
                                                </div>
                                                @error('quote')
                                                <small class="text-danger">{{ $message }}</small>
                                                @enderror
                                            </div> -->
                                            <!-- <div class="col-md-4">
                                                <div class="form-group">
                                                    <label>Icon</label>
                                                    <input id="image" type="file" name="icon" class="form-control" placeholder="choose icon" />
                                                    @if ($blog->icon)
                                                    <div><img id="iconPreviewPast" src="{{asset($blog->icon)}}" width="100" height="60" alt=""></div>
                                                    @endif
                                                </div>
                                                <img id="imagePreview" src="#" alt="Image Preview" style="display: none; max-height: 60px; border: 1px solid #ccc;" />

                                                @error('icon')
                                                <small class="text-danger">{{ $message }}</small>
                                                @enderror
                                            </div> -->
                                            <div class="col-md-4">
                                                <div class="form-group">
                                                    <label>Image</label>
                                                    <input id="image" type="file" name="image" class="form-control" placeholder="choose image" />
                                                    @if ($blog->image)
                                                    <div><img id="imagePreviewPast" src="{{asset($blog->image)}}" width="100" height="60" alt=""></div>
                                                    @endif
                                                </div>
                                                <img id="imagePreview" src="#" alt="Image Preview" style="display: none; max-height: 60px; border: 1px solid #ccc;" />

                                                @error('image')
                                                <small class="text-danger">{{ $message }}</small>
                                                @enderror
                                            </div>
                                            <!-- <div class="col-md-4">
                                                <div class="form-group">
                                                    <label>Photo</label>
                                                    <input id="photo" type="file" name="photo" class="form-control" placeholder="choose photo" />
                                                    @if ($blog->photo)
                                                    <div><img id="photoPreviewPast" src="{{asset($blog->photo)}}" width="100" height="60" alt=""></div>
                                                    @endif
                                                </div>
                                                <img id="photoPreview" src="#" alt="Photo Preview" style="display: none; max-height: 60px; border: 1px solid #ccc;" />

                                                @error('photo')
                                                <small class="text-danger">{{ $message }}</small>
                                                @enderror
                                            </div> -->
                                            <!-- <div class="col-md-4">
                                                <div class="form-group">
                                                    <label>Banner</label>
                                                    <input id="banner" type="file" name="banner" class="form-control" placeholder="choose banner" />
                                                    @if ($blog->banner)
                                                    <div><img id="bannerPreviewPast" src="{{asset($blog->banner)}}" width="100" height="60" alt=""></div>
                                                    @endif
                                                </div>
                                                <img id="imagePreview" src="#" alt="Banner Preview" style="display: none; max-height: 60px; border: 1px solid #ccc;" />

                                                @error('banner')
                                                <small class="text-danger">{{ $message }}</small>
                                                @enderror
                                            </div> -->
                                            <div class="col-md-4">
                                                <div class="form-group">
                                                    <label for="order">Order<span class="symbol-required">*</span></label>
                                                    <input type="text" class="form-control" name="order" id="order" value="{{ old('order', $blog->order) }}" placeholder="Enter Order" />
                                                </div>
                                                @error('order')
                                                <small class="text-danger">{{ $message }}</small>
                                                @enderror
                                                @if (session('ordererror'))
                                            <small class="text-danger">{{ session('ordererror') }}</small>
                                            @endif
                                            </div>
                                        </div>
                                        <div class="row">
                                            <div class="col-xs-12">
                                                <div class="form-group">
                                                    <label for="description">Content </label>
                                                    <textarea rows="5" class="form-control" name="description" id="description" placeholder="Enter short description" >{{$blog->description}}</textarea>
                                                </div>
                                                @error('description')
                                                <small class="text-danger">{{ $message }}</small>
                                                @enderror
                                            </div>
                                        </div>
                                        <div class="row">
                                            <div class="col-xs-12">
                                                <div class="form-group">
                                                    <label for="title">Short Description </label>
                                                    <textarea rows="5" class="form-control" name="short_desc" id="short_desc" placeholder="Enter short description" >{{$blog->short_desc}}</textarea>
                                                </div>
                                                @error('short_desc')
                                                <small class="text-danger">{{ $message }}</small>
                                                @enderror
                                            </div>
                                        </div>
                                        <!-- <div class="row">
                                            <div class="col-xs-12">
                                                <div class="form-group">
                                                    <label for="title">Long Description </label>
                                                    <textarea rows="5" class="form-control" name="long_desc" id="long_desc" placeholder="Enter long description" >{{$blog->long_desc}}</textarea>
                                                </div>
                                                @error('long_desc')
                                                <small class="text-danger">{{ $message }}</small>
                                                @enderror
                                            </div>
                                        </div> -->

                                        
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

        $(document).ready(function() {
            $('#description').summernote({
                height: 250  // set editor height
            });
            $('#short_desc').summernote({
                height: 250  // set editor height
            });
            $('#long_desc').summernote({
                height: 250  // set editor height
            });
        });
    });
    document.getElementById('image').addEventListener('change', function (event) {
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
    document.getElementById('icon').addEventListener('change', function (event) {
        const iconPreview = document.getElementById('iconPreview');
        const iconPreviewPast = document.getElementById('iconPreviewPast');
        const file = event.target.files[0];

        if (file) {
            const reader = new FileReader();

            reader.onload = function (e) {
                iconPreview.src = e.target.result;
                iconPreview.style.display = 'block';
                iconPreviewPast.style.display = 'none';
            };

            reader.readAsDataURL(file);
        } else {
            iconPreview.src = '#';
            iconPreview.style.display = 'none';
        }
    });
    document.getElementById('photo').addEventListener('change', function (event) {
        const photoPreview = document.getElementById('photoPreview');
        const photoPreviewPast = document.getElementById('photoPreviewPast');
        const file = event.target.files[0];

        if (file) {
            const reader = new FileReader();

            reader.onload = function (e) {
                photoPreview.src = e.target.result;
                photoPreview.style.display = 'block';
                photoPreviewPast.style.display = 'none';
            };

            reader.readAsDataURL(file);
        } else {
            photoPreview.src = '#';
            photoPreview.style.display = 'none';
        }
    });
    document.getElementById('banner').addEventListener('change', function (event) {
        const bannerPreview = document.getElementById('bannerPreview');
        const bannerPreviewPast = document.getElementById('bannerPreviewPast');
        const file = event.target.files[0];

        if (file) {
            const reader = new FileReader();

            reader.onload = function (e) {
                bannerPreview.src = e.target.result;
                bannerPreview.style.display = 'block';
                bannerPreviewPast.style.display = 'none';
            };

            reader.readAsDataURL(file);
        } else {
            bannerPreview.src = '#';
            bannerPreview.style.display = 'none';
        }
    });
</script>