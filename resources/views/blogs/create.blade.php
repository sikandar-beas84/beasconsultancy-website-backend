<body>
    <div class="wrapper">
        @include('sidebar')

        <div class="main-panel">
            @livewire('header')
            <div class="container">
                <div class="page-inner">
                    <div class="page-header">
                        <h3 class="fw-bold mb-3">Add Blog</h3>
                        <a href="{{ url('/blog') }}" class="btn btn-danger btn-round ms-auto">
                            Back
                            <i class="fa fa-arrow-left"></i>
                        </a>
                    </div>
                    <div class="row">
                        <div class="col-md-12">
                            <div class="card">
                                <div class="card-body">
                                <form action="{{ route('blogs.store') }}" method="POST" enctype="multipart/form-data">
                                    @csrf

                                    <div class="row">
                                        
                                        <div class="col-md-4">
                                            <div class="form-group">
                                                <label for="title">Title <span class="symbol-required">*</span></label>
                                                <input type="text" class="form-control" name="title" id="title" value="{{ old('title') }}" placeholder="Enter Title" />
                                            </div>
                                            @error('title')
                                            <small class="text-danger">{{ $message }}</small>
                                            @enderror
                                        </div>
                                        <div class="col-md-4">
                                            <div class="form-group">
                                                <label for="title">Slug <span class="symbol-required">*</span></label>
                                                <input type="text" class="form-control" name="slug" id="slug" value="{{ old('slug') }}" placeholder="Enter slug" />
                                            </div>
                                            @error('slug')
                                            <small class="text-danger">{{ $message }}</small>
                                            @enderror
                                        </div>
                                        <div class="col-md-4">
                                            <div class="form-group">
                                                <label for="title">Type </label>
                                                <input type="text" class="form-control" name="type" id="type" value="{{ old('type') }}" placeholder="Enter Type" />
                                            
                                            </div>
                                            @error('type')
                                            <small class="text-danger">{{ $message }}</small>
                                            @enderror
                                        </div>
                                        <div class="col-md-4">
                                            <div class="form-group">
                                                <label for="author_name">Author Name </label>
                                                <input type="text" class="form-control" name="author_name" id="author_name" value="{{ old('author_name') }}" placeholder="Enter Athor Name" />
                                            
                                            </div>
                                            @error('author_name')
                                            <small class="text-danger">{{ $message }}</small>
                                            @enderror
                                        </div>
                                        <div class="col-md-4">
                                            <div class="form-group">
                                                <label for="author_description">Author Description </label>
                                                <input type="text" class="form-control" name="author_description" id="author_description" value="{{ old('author_description') }}" placeholder="Enter Author Description" />
                                            
                                            </div>
                                            @error('author_description')
                                            <small class="text-danger">{{ $message }}</small>
                                            @enderror
                                        </div>
                                        <!-- <div class="col-md-4">
                                            <div class="form-group">
                                                <label for="quote">Quote </label>
                                                <input type="text" class="form-control" name="quote" id="quote" value="{{ old('quote') }}" placeholder="Enter Quote" />
                                            
                                            </div>
                                            @error('quote')
                                            <small class="text-danger">{{ $message }}</small>
                                            @enderror
                                        </div> -->
                                        <!-- <div class="col-md-4">
                                            <div class="form-group">
                                                <label>Icon </label>
                                                <input id="icon" type="file" name="icon" class="form-control" placeholder="choose icon" />
                                            </div>
                                            <img id="iconPreview" src="#" alt="Image Preview" style="display: none; max-height: 60px; border: 1px solid #ccc;" />

                                            @error('icon')
                                            <small class="text-danger">{{ $message }}</small>
                                            @enderror
                                        </div> -->
                                        <div class="col-md-4">
                                            <div class="form-group">
                                                <label>Image </label>
                                                <input id="image" type="file" name="image" class="form-control" placeholder="choose image" />
                                            </div>
                                            <img id="imagePreview" src="#" alt="Image Preview" style="display: none; max-height: 60px; border: 1px solid #ccc;" />

                                            @error('image')
                                            <small class="text-danger">{{ $message }}</small>
                                            @enderror
                                        </div>
                                        <!-- <div class="col-md-4">
                                            <div class="form-group">
                                                <label>Photo </label>
                                                <input id="photo" type="file" name="photo" class="form-control" placeholder="choose photo" />
                                            </div>
                                            <img id="photoPreview" src="#" alt="Image Preview" style="display: none; max-height: 60px; border: 1px solid #ccc;" />

                                            @error('photo')
                                            <small class="text-danger">{{ $message }}</small>
                                            @enderror
                                        </div> -->
                                        <!-- <div class="col-md-4">
                                            <div class="form-group">
                                                <label>Banner </label>
                                                <input id="banner" type="file" name="banner" class="form-control" placeholder="choose banner" />
                                            </div>
                                            <img id="bannerPreview" src="#" alt="Image Preview" style="display: none; max-height: 60px; border: 1px solid #ccc;" />

                                            @error('banner')
                                            <small class="text-danger">{{ $message }}</small>
                                            @enderror
                                        </div> -->
                                        
                                        <div class="col-md-4">
                                            <div class="form-group">
                                                <label for="order">Order<span class="symbol-required">*</span></label>
                                                <input type="text" class="form-control" name="order" id="order" value="{{ old('order') }}" placeholder="Enter Order (Use : {{ $blogs_order+1 }})" />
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
                                                <textarea rows="5" class="form-control" name="description" id="description" value="{{ old('description') }}" placeholder="Enter description" ></textarea>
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
                                                <textarea rows="5" class="form-control" name="short_desc" id="short_desc" value="{{ old('short_desc') }}" placeholder="Enter short description" ></textarea>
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
                                                <textarea rows="5" class="form-control" name="long_desc" id="long_desc" value="{{ old('long_desc') }}" placeholder="Enter long description" ></textarea>
                                            </div>
                                            @error('long_desc')
                                            <small class="text-danger">{{ $message }}</small>
                                            @enderror
                                        </div>
                                    </div> -->
                                          
                                    

                                    <div>&nbsp;</div>
                                    <div>&nbsp;</div>
                                    <button type="submit" class="btn btn-success">Save</button>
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
        const file = event.target.files[0];

        if (file) {
            const reader = new FileReader();

            reader.onload = function (e) {
                imagePreview.src = e.target.result;
                imagePreview.style.display = 'block';
            };

            reader.readAsDataURL(file);
        } else {
            imagePreview.src = '#';
            imagePreview.style.display = 'none';
        }
    });
    document.getElementById('icon').addEventListener('change', function (event) {
        const iconPreview = document.getElementById('iconPreview');
        const file = event.target.files[0];

        if (file) {
            const reader = new FileReader();

            reader.onload = function (e) {
                iconPreview.src = e.target.result;
                iconPreview.style.display = 'block';
            };

            reader.readAsDataURL(file);
        } else {
            iconPreview.src = '#';
            iconPreview.style.display = 'none';
        }
    });
    document.getElementById('photo').addEventListener('change', function (event) {
        const photoPreview = document.getElementById('photoPreview');
        const file = event.target.files[0];

        if (file) {
            const reader = new FileReader();

            reader.onload = function (e) {
                photoPreview.src = e.target.result;
                photoPreview.style.display = 'block';
            };

            reader.readAsDataURL(file);
        } else {
            photoPreview.src = '#';
            photoPreview.style.display = 'none';
        }
    });
    document.getElementById('banner').addEventListener('change', function (event) {
        const bannerPreview = document.getElementById('bannerPreview');
        const file = event.target.files[0];

        if (file) {
            const reader = new FileReader();

            reader.onload = function (e) {
                bannerPreview.src = e.target.result;
                bannerPreview.style.display = 'block';
            };

            reader.readAsDataURL(file);
        } else {
            bannerPreview.src = '#';
            bannerPreview.style.display = 'none';
        }
    });
</script>
