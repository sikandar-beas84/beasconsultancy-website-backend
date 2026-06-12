<body>
    <div class="wrapper">
        @include('sidebar')

        <div class="main-panel">
            @livewire('header')

            <div class="container">
                <div class="page-inner">
                    <div class="page-header">
                        <h3 class="fw-bold mb-3">Technologies: Edit</h3>
                        <a href="{{ url('/technologies') }}" class="btn btn-danger btn-round ms-auto">
                            Back
                            <i class="fa fa-arrow-left"></i>
                        </a>
                    </div>
                    <div class="row">
                        <div class="col-md-12">
                            <div class="card">
                                <div class="card-body">
                                    <form action="{{ url('/technology/update-save') }}" method="post" enctype="multipart/form-data">
                                        @csrf
                                        <div class="row">
                                            <div class="col-md-4">
                                                <div class="form-group">
                                                    <label for="name">Name</label>
                                                    <input type="text" class="form-control" name="name" id="name" value="{{@$toReturn['technology']->name}}" placeholder="Enter Name" />
                                                    <input type="text" class="form-control" value="{{@$toReturn['technology']->id}}" name="id" hidden />
                                                    @error('name')
                                                    <small class="form-text text-muted text-danger">{{$message}}</small>
                                                    @enderror
                                                </div>
                                            </div>
                                            <div class="col-md-4">
                                                <div class="form-group">
                                                    <label for="order">Order</label>
                                                    <input type="number" class="form-control" name="order" id="order" value="{{@$toReturn['technology']->order}}" placeholder="Enter Order" />
                                                    @error('order')
                                                    <small class="form-text text-muted text-danger">{{$message}}</small>
                                                    @enderror
                                                </div>
                                            </div>
    
                                            
                                            <div class="col-md-4">
                                                <div class="form-group">
                                                    <label for="logo">Logo</label>
                                                    <input type="file" class="form-control" name="logo" id="logo" placeholder="Enter Logo" />
                                                    @if (@$toReturn['technology']->logo)
                                                    @php
                                                        $path = "assets/img/technology/".@$toReturn['technology']->logo;
                                                    @endphp
                                                    <div><img id="imagePreviewPast" src="{{asset($path)}}" width="100" height="60" alt=""></div>
                                                    @endif
                                                    <img id="imagePreview" src="#" alt="Image Preview" style="display: none; max-height: 60px; border: 1px solid #ccc;" />

                                                    @error('logo')
                                                    <small class="form-text text-muted text-danger">{{$message}}</small>
                                                    @enderror
                                                </div>
                                            </div>
                                        </div>
                                        <div class="row">
                                            <div class="col-md-12">
                                                <div class="form-group">
                                                    <label for="description">Description</label>
                                                    <textarea cols="30" rows="5" class="form-control" name="description" id="description">{{ @$toReturn['technology']->description }}</textarea>
                                                     @error('description')
                                                    <small class="form-text text-muted text-danger">{{$message}}</small>
                                                    @enderror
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
    $(document).ready(function() {
        $('#description').summernote({
            height: 250  // set editor height
        });
    });
    document.getElementById('logo').addEventListener('change', function (event) {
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