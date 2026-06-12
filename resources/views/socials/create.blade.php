<body>
    <div class="wrapper">
        @include('sidebar')

        <div class="main-panel">
            @livewire('header')
            <div class="container">
                <div class="page-inner">
                    <div class="page-header">
                        <h3 class="fw-bold mb-3">Add Social</h3>
                        <a href="{{ url('/socials') }}" class="btn btn-danger btn-round ms-auto">
                            Back
                            <i class="fa fa-arrow-left"></i>
                        </a>
                    </div>
                    <div class="row">
                        <div class="col-md-12">
                            <div class="card">
                                <div class="card-body">
                                <form action="{{ route('socials.store') }}" method="POST" enctype="multipart/form-data">
                                    @csrf

                                    <div class="row">
                                        
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label for="name">Name <span class="symbol-required">*</span></label>
                                                <input type="text" class="form-control" name="name" id="name" value="{{ old('name') }}" placeholder="Enter Name" />
                                            </div>
                                            @error('name')
                                            <small class="text-danger">{{ $message }}</small>
                                            @enderror
                                        </div>
                                        <div class="col-md-6">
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
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label for="url">Url <span class="symbol-required">*</span></label>
                                                <input type="text" class="form-control" name="url" id="url" value="{{ old('url') }}" placeholder="Enter Url" />
                                            </div>
                                            @error('url')
                                            <small class="text-danger">{{ $message }}</small>
                                            @enderror
                                        </div>
                                        <div class="col-md-6">
                                            <div class="form-group mt-2">
                                                <img id="imagePreview" src="#" alt="Image Preview" style="display: none; max-height: 60px; border: 1px solid #ccc;" />
                                            </div>

                                            <div class="form-group">
                                                <label>Icon</label>
                                                <input id="icon" type="file" name="icon" class="form-control" placeholder="choose icon" />
                                            </div>
                                            @error('icon')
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
   
    document.getElementById('icon').addEventListener('change', function (event) {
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
