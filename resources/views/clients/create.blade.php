<body>
    <div class="wrapper">
        @include('sidebar')

        <div class="main-panel">
            @livewire('header')
            <div class="container">
                <div class="page-inner">
                    <div class="page-header">
                        <h3 class="fw-bold mb-3">Add Client</h3>
                        <a href="{{ url('/clients') }}" class="btn btn-danger btn-round ms-auto">
                            Back
                            <i class="fa fa-arrow-left"></i>
                        </a>
                    </div>
                    <div class="row">
                        <div class="col-md-12">
                            <div class="card">
                                <div class="card-body">
                                <form action="{{ route('clients.store') }}" method="POST" enctype="multipart/form-data">
                                    @csrf

                                    <div class="row">
                                        <div class="col-md-4">
                                            <div class="form-group">
                                                <label for="type">Type </label>
                                                <select name="type" id="type" class="form-control">
                                                    <option value="1" {{ old('type') == 1 ? 'selected' : '' }}>Client</option>
                                                    <option value="2" {{ old('type') == 2 ? 'selected' : '' }}>Partner</option>
                                                </select>
                                            </div>
                                        </div>
                                        <div class="col-md-4">
                                            <div class="form-group">
                                                <label for="name">Name <span class="symbol-required">*</span></label>
                                                <input type="text" class="form-control" name="name" id="name" value="{{ old('name') }}" placeholder="Enter Name" />
                                            </div>
                                            @error('name')
                                            <small class="text-danger">{{ $message }}</small>
                                            @enderror
                                        </div>
                                        <div class="col-md-4">
                                            <div class="form-group">
                                                <label for="title">Title <span class="symbol-required">*</span></label>
                                                <input type="text" class="form-control" name="title" id="title" value="{{ old('title') }}" placeholder="Enter Title" />
                                            </div>
                                            @error('title')
                                            <small class="text-danger">{{ $message }}</small>
                                            @enderror
                                        </div>   
                                    </div>
                                    <div class="row">
                                        <div class="col-md-4">
                                            <div class="form-group">
                                                <label>Logo</label>
                                                <input id="logo" type="file" name="logo" class="form-control" placeholder="choose logo" />
                                            </div>
                                            <img id="imagePreviewLogo" src="#" alt="Image Preview" style="display: none; max-height: 60px; border: 1px solid #ccc;" />

                                            @error('logo')
                                            <small class="text-danger">{{ $message }}</small>
                                            @enderror
                                        </div>
                                        <div class="col-md-4">
                                            <div class="form-group">
                                                <label>Image</label>
                                                <input id="image" type="file" name="image" class="form-control" placeholder="choose image" />
                                            </div>
                                            <img id="imagePreviewImage" src="#" alt="Image Preview" style="display: none; max-height: 60px; border: 1px solid #ccc;" />

                                            @error('image')
                                            <small class="text-danger">{{ $message }}</small>
                                            @enderror
                                        </div>
                                        <div class="col-md-4">
                                            <div class="form-group">
                                                <label for="order">Order <span class="symbol-required">*</span></label>
                                                <input type="text" class="form-control" name="order" id="order" value="{{ old('order') }}" placeholder="Enter Order" />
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
                                        <div class="col-md-12">
                                            <div class="form-group">
                                                <label for="order">Description</label>
                                                <textarea name="description" id="description" cols="30" rows="5" class="form-control">{{ old('description') }}</textarea>
                                            </div>
                                            @error('description')
                                            <small class="text-danger">{{ $message }}</small>
                                            @enderror
                                        </div>
                                    </div>
   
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
        $('#description').summernote({
            height: 250  // set editor height
        });
    });
    document.getElementById('logo').addEventListener('change', function (event) {
        const imagePreview = document.getElementById('imagePreviewLogo');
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
    document.getElementById('image').addEventListener('change', function (event) {
        const imagePreview = document.getElementById('imagePreviewImage');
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
</script>