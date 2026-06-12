<body>
    <div class="wrapper">
        @include('sidebar')

        <div class="main-panel">
            @livewire('header')
            <div class="container">
                <div class="page-inner">
                    <div class="page-header">
                        <h3 class="fw-bold mb-3">Add Seo Meta</h3>
                        <a href="{{ url('/seometas') }}" class="btn btn-danger btn-round ms-auto">
                            Back
                            <i class="fa fa-arrow-left"></i>
                        </a>
                    </div>
                    <div class="row">
                        <div class="col-md-12">
                            <div class="card">
                                <div class="card-body">
                                <form action="{{ route('seometas.store') }}" method="POST" enctype="multipart/form-data">
                                    @csrf

                                    <div class="row">
                                        
                                        
                                        <div class="col-md-12">
                                            <div class="form-group">
                                                <label for="page_name">Page Name <span class="symbol-required">*</span></label>
                                                <input type="text" class="form-control" name="page_name" id="page_name" value="{{ old('page_name') }}" placeholder="Enter page name" required />
                                            </div>
                                            @error('page_name')
                                            <small class="text-danger">{{ $message }}</small>
                                            @enderror
                                        </div>
                                        <div class="col-md-12">
                                            <div class="form-group">
                                                <label for="page_slug">Page Slug </label>
                                                <input type="text" class="form-control" name="page_slug" id="page_slug" value="{{ old('page_slug') }}" placeholder="Enter page slug" />
                                            </div>
                                            @error('page_slug')
                                            <small class="text-danger">{{ $message }}</small>
                                            @enderror
                                        </div>
                                        <div class="col-md-12">
                                            <div class="form-group">
                                                <label for="title">Title</label>
                                                <input type="text" class="form-control" name="title" id="title" value="{{ old('title') }}" placeholder="Enter Title" />
                                            </div>
                                            @error('title')
                                            <small class="text-danger">{{ $message }}</small>
                                            @enderror
                                        </div>
                                        <div class="col-md-12">
                                            <div class="form-group">
                                                <label for="description">Description</label>
                                                <input type="text" class="form-control" name="description" id="description" value="{{ old('description') }}" placeholder="Enter description" />
                                            </div>
                                            @error('description')
                                            <small class="text-danger">{{ $message }}</small>
                                            @enderror
                                        </div>
                                        <div class="col-md-12">
                                            <div class="form-group">
                                                <label for="keyword">Keyword</label>
                                                <input type="text" class="form-control" name="keyword" id="keyword" value="{{ old('keyword') }}" placeholder="Enter keyword" />
                                            </div>
                                            @error('keyword')
                                            <small class="text-danger">{{ $message }}</small>
                                            @enderror
                                        </div>
                                        <div class="col-md-12">
                                            <div class="form-group">
                                                <label for="url">Url</label>
                                                <input type="text" class="form-control" name="url" id="url" value="{{ old('url') }}" placeholder="Enter url" />
                                            </div>
                                            @error('url')
                                            <small class="text-danger">{{ $message }}</small>
                                            @enderror
                                        </div>
                                        <div class="col-md-12">
                                            <div class="form-group">
                                                <label for="robots">Robots</label>
                                                <input type="text" class="form-control" name="robots" id="robots" value="{{ old('robots') }}" placeholder="Enter robots" />
                                            </div>
                                            @error('robots')
                                            <small class="text-danger">{{ $message }}</small>
                                            @enderror
                                        </div>
                                        <div class="col-md-12">
                                            <div class="form-group">
                                                <label for="publisheddate">Publish Date</label>
                                                <input type="date" class="form-control" name="publisheddate" id="publisheddate" value="{{ old('publisheddate') }}" placeholder="Enter publisheddate" />
                                            </div>
                                            @error('publisheddate')
                                            <small class="text-danger">{{ $message }}</small>
                                            @enderror
                                        </div>
                                        <div class="col-md-12">
                                            <div class="form-group">
                                                <label for="author">Author</label>
                                                <input type="text" class="form-control" name="author" id="author" value="{{ old('author') }}" placeholder="Enter author" />
                                            </div>
                                            @error('author')
                                            <small class="text-danger">{{ $message }}</small>
                                            @enderror
                                        </div>
                                        <div class="col-md-v">
                                            <div class="form-group">
                                                <label>Image</label>
                                                <input id="image" type="file" name="image" class="form-control" placeholder="choose image" />
                                            </div>
                                            <img id="imagePreview" src="#" alt="Image Preview" style="display: none; max-height: 60px; border: 1px solid #ccc;" />

                                            @error('image')
                                            <small class="text-danger">{{ $message }}</small>
                                            @enderror
                                        </div>
                                          
                                    </div>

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
</script>
