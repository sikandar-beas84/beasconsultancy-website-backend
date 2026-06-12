<body>
    <div class="wrapper">
        @include('sidebar')

        <div class="main-panel">
            @livewire('header')
            <div class="container">
                <div class="page-inner">
                    <div class="page-header">
                        <h3 class="fw-bold mb-3">Edit Gallery</h3>
                        <a href="{{ url('/gallery') }}" class="btn btn-danger btn-round ms-auto">
                            Back
                            <i class="fa fa-arrow-left"></i>
                        </a>
                    </div>
                    <div class="row">
                        <div class="col-md-12">
                            <div class="card">
                                <div class="card-body">
                                    <form action="{{ route('gallery_update_save') }}" method="POST" enctype="multipart/form-data">
                                        @csrf
                                        @method('PUT')

                                        <div class="row">  
                                            <div class="col-md-4">
                                                <div class="form-group">
                                                    <label for="title">Title <span class="symbol-required">*</span></label>
                                                    <input type="text" class="form-control" name="title" id="title" value="{{$gallery->title}}" placeholder="Enter Title" />
                                                    <input type="text" hidden class="form-control" name="id" id="id" value="{{$gallery->id}}" />
                                                </div>
                                                @error('title')
                                                <small class="text-danger">{{ $message }}</small>
                                                @enderror
                                            </div>
                                            <div class="col-md-4">
                                                <div class="form-group">
                                                    <label for="title">Slug </label>
                                                    <input type="text" class="form-control" name="slug" id="slug" value="{{$gallery->slug}}" placeholder="Enter slug" />
                                                </div>
                                            </div>
                                            <div class="col-md-4">
                                                <div class="form-group">
                                                    <label for="title">Type <span class="symbol-required">*</span></label>
                                                    <select name="type" id="type" class="form-control" value="{{$gallery->type}}">
                                                        <option value="1" {{ old('status', $gallery->type) == 1 ? 'selected' : '' }}>Certificates</option>
                                                        <option value="2" {{ old('status', $gallery->type) == 2 ? 'selected' : '' }}>Others</option>
                                                    </select>
                                                </div>
                                                @error('type')
                                                <small class="text-danger">{{ $message }}</small>
                                                @enderror
                                            </div>
                                            <div class="col-md-4">
                                                <div class="form-group">
                                                    <label>Image</label>
                                                    <input id="image" type="file" name="image" class="form-control" placeholder="choose image" />
                                                    @if ($gallery->image)
                                                    <div><img id="imagePreviewPast" src="{{asset($gallery->image)}}" width="100" height="60" alt=""></div>
                                                    @endif
                                                </div>
                                                <img id="imagePreview" src="#" alt="Image Preview" style="display: none; max-height: 60px; border: 1px solid #ccc;" />

                                                @error('image')
                                                <small class="text-danger">{{ $message }}</small>
                                                @enderror
                                            </div>
                                            <div class="col-md-4">
                                                <div class="form-group">
                                                    <label for="title">Description </label>
                                                    <input type="text" class="form-control" name="description" id="description" value="{{$gallery->description}}" placeholder="Enter description" />
                                                </div>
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
</script>