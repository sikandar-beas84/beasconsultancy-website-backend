<body>
    <div class="wrapper">
        @include('sidebar')

        <div class="main-panel">
            @livewire('header')
            <div class="container">
                <div class="page-inner">
                    <div class="page-header">
                        <h3 class="fw-bold mb-3">Edit</h3>
                        <a href="{{ url('/common') }}" class="btn btn-danger btn-round ms-auto">
                            Back
                            <i class="fa fa-arrow-left"></i>
                        </a>
                    </div>
                    <div class="row">
                        <div class="col-md-12">
                            <div class="card">
                                <div class="card-body">
                                    <form action="{{ route('common_update_save') }}" method="POST" enctype="multipart/form-data">
                                        @csrf
                                        @method('PUT')

                                        <div class="row">  
                                            <div class="col-md-4">
                                                <div class="form-group">
                                                    <label for="title">Title <span class="symbol-required">*</span></label>
                                                    <input type="text" class="form-control" name="title" id="title" value="{{$common->title}}" placeholder="Enter Title" />
                                                    <input type="text" hidden class="form-control" name="id" id="id" value="{{$common->id}}" />
                                                </div>
                                                @error('title')
                                                <small class="text-danger">{{ $message }}</small>
                                                @enderror
                                            </div>
                                            <div class="col-md-4">
                                                <div class="form-group">
                                                    <label for="title">Slug </label>
                                                    <input type="text" class="form-control" name="slug" id="slug" value="{{$common->slug}}" placeholder="Enter slug" />
                                                </div>
                                            </div>
                                            <div class="col-md-4">
                                                <div class="form-group">
                                                    <label for="title">Type </label>
                                                    <input type="text" class="form-control" name="type" id="type" value="{{$common->type}}" placeholder="Enter type" />
                                                </div>
                                                @error('type')
                                                <small class="text-danger">{{ $message }}</small>
                                                @enderror
                                            </div>
                                            <div class="col-md-4">
                                                <div class="form-group">
                                                    <label>Icon</label>
                                                    <input id="image" type="file" name="icon" class="form-control" placeholder="choose icon" />
                                                    @if ($common->icon)
                                                    <div><img id="imagePreviewPast" src="{{asset($common->icon)}}" width="100" height="60" alt=""></div>
                                                    @endif
                                                </div>
                                                <img id="imagePreview" src="#" alt="Image Preview" style="display: none; max-height: 60px; border: 1px solid #ccc;" />

                                                @error('icon')
                                                <small class="text-danger">{{ $message }}</small>
                                                @enderror
                                            </div>
                                            <div class="col-md-4">
                                                <div class="form-group">
                                                    <label>Image</label>
                                                    <input id="image" type="file" name="image" class="form-control" placeholder="choose image" />
                                                    @if ($common->image)
                                                    <div><img id="imagePreviewPast" src="{{asset($common->image)}}" width="100" height="60" alt=""></div>
                                                    @endif
                                                </div>
                                                <img id="imagePreview" src="#" alt="Image Preview" style="display: none; max-height: 60px; border: 1px solid #ccc;" />

                                                @error('image')
                                                <small class="text-danger">{{ $message }}</small>
                                                @enderror
                                            </div>
                                            <div class="col-md-4">
                                                <div class="form-group">
                                                    <label for="title">Short Description </label>
                                                    <input type="text" class="form-control" name="short_desc" id="short_desc" value="{{$common->short_desc}}" placeholder="Enter short description" />
                                                </div>
                                            </div>
                                            <div class="col-md-4">
                                                <div class="form-group">
                                                    <label for="title">Long Description </label>
                                                    <input type="text" class="form-control" name="long_desc" id="long_desc" value="{{$common->long_desc}}" placeholder="Enter long description" />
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