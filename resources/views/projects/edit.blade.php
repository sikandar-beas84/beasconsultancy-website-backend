<body>
    <div class="wrapper">
        @include('sidebar')

        <div class="main-panel">
            @livewire('header')
            <div class="container">
                <div class="page-inner">
                    <div class="page-header">
                        <h3 class="fw-bold mb-3">Edit Project</h3>
                        <a href="{{ url('/projects') }}" class="btn btn-danger btn-round ms-auto">
                            Back
                            <i class="fa fa-arrow-left"></i>
                        </a>
                    </div>
                    <div class="row">
                        <div class="col-md-12">
                            <div class="card">
                                <div class="card-body">
                                    <form action="{{ route('projects.update', $project->id) }}" method="POST" enctype="multipart/form-data">
                                        @csrf
                                        @method('PUT')

                                        <div class="row">  
                                            <div class="col-md-4">
                                                <div class="form-group">
                                                    <label for="title">Title <span class="symbol-required">*</span></label>
                                                    <input type="text" class="form-control" name="title" id="title" value="{{ old('title', $project->title) }}" placeholder="Enter Title" />
                                                </div>
                                                @error('title')
                                                <small class="text-danger">{{ $message }}</small>
                                                @enderror
                                            </div>
                                            <div class="col-md-4">
                                                <div class="form-group">
                                                    <label for="order">Order <span class="symbol-required">*</span></label>
                                                    <input type="text" class="form-control" name="order" id="order" value="{{ old('order', $project->order) }}" placeholder="Enter Order" />
                                                </div>
                                                @error('order')
                                                <small class="text-danger">{{ $message }}</small>
                                                @enderror
                                                @if (session('ordererror'))
                                                <small class="text-danger">{{ session('ordererror') }}</small>
                                                @endif
                                            </div>
                                            <div class="col-md-4">
                                                <div class="form-group">
                                                    <label for="order">Slug </label>
                                                    <input type="text" class="form-control" name="slug" id="slug" value="{{ old('slug', $project->slug) }}" placeholder="Enter slug" />
                                                </div>
                                            </div>
                                            @error('slug')
                                            <small class="text-danger">{{ $message }}</small>
                                            @enderror
                                            <div class="col-md-4">
                                                <div class="form-group">
                                                    <label for="short_desc">Short Description </label>
                                                    <input type="text" class="form-control" name="short_desc" id="short_desc" value="{{ old('short_desc', $project->short_desc) }}" placeholder="Enter short description" />
                                                </div>
                                            </div>
                                            @error('short_desc')
                                            <small class="text-danger">{{ $message }}</small>
                                            @enderror
                                            <div class="col-md-4">
                                                <div class="form-group">
                                                    <label for="long_desc">Long Description </label>
                                                    <input type="text" class="form-control" name="long_desc" id="long_desc" value="{{ old('long_desc', $project->long_desc) }}" placeholder="Enter long description" />
                                                </div>
                                            </div>
                                            @error('long_desc')
                                            <small class="text-danger">{{ $message }}</small>
                                            @enderror
                                            <div class="col-md-4">
                                                <div class="form-group">
                                                    <label>Sample Screen</label>
                                                    <input id="samplescreen" type="file" name="samplescreen" class="form-control" placeholder="choose image" />
                                                    @if ($project->samplescreen)
                                                    <div><img id="samplescreenPreviewPast" src="{{asset($project->samplescreen)}}" width="100" height="60" alt=""></div>
                                                    @endif
                                                </div>
                                                <img id="samplescreenPreview" src="#" alt="Image Preview" style="display: none; max-height: 60px; border: 1px solid #ccc;" />

                                                @error('samplescreen')
                                                <small class="text-danger">{{ $message }}</small>
                                                @enderror
                                            </div>
                                            <div class="col-md-4">
                                                <div class="form-group">
                                                    <label>Image</label>
                                                    <input id="image" type="file" name="image" class="form-control" placeholder="choose image" />
                                                    @if ($project->image)
                                                    <div><img id="imagePreviewPast" src="{{asset($project->image)}}" width="100" height="60" alt=""></div>
                                                    @endif
                                                </div>
                                                <img id="imagePreview" src="#" alt="Image Preview" style="display: none; max-height: 60px; border: 1px solid #ccc;" />

                                                @error('image')
                                                <small class="text-danger">{{ $message }}</small>
                                                @enderror
                                            </div>
                                               
                                        </div>
                                        <div class="row"> 
                                            <div class="col-md-12">
                                                <div class="form-group">
                                                    <label for="business_need">Business Need</label>
                                                    <textarea name="business_need" id="business_need" cols="30" rows="5" class="form-control">{{ old('business_need', $project->business_need) }}</textarea>
                                                </div>
                                                @error('business_need')
                                                <small class="text-danger">{{ $message }}</small>
                                                @enderror
                                            </div>
                                        </div>
                                        <div class="row"> 
                                            <div class="col-md-12">
                                                <div class="form-group">
                                                    <label for="beas_solution">BEAS’s Solution</label>
                                                    <textarea name="beas_solution" id="beas_solution" cols="30" rows="5" class="form-control">{{ old('beas_solution', $project->beas_solution) }}</textarea>
                                                </div>
                                                @error('beas_solution')
                                                <small class="text-danger">{{ $message }}</small>
                                                @enderror
                                            </div>
                                        </div>
                                        <div class="row"> 
                                            <div class="col-md-12">
                                                <div class="form-group">
                                                    <label for="benefits_to_the_customer">Benefits to the customer</label>
                                                    <textarea name="benefits_to_the_customer" id="benefits_to_the_customer" cols="30" rows="5" class="form-control">{{ old('benefits_to_the_customer', $project->benefits_to_the_customer) }}</textarea>
                                                </div>
                                                @error('benefits_to_the_customer')
                                                <small class="text-danger">{{ $message }}</small>
                                                @enderror
                                            </div>
                                        </div>
                                        <div class="row"> 
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <label for="technology_platform">Technology Platform <span class="symbol-required">*</span></label>
                                                    <span class="fieldsGroup">
                                                        <a href="#" class="addInput btn btn-primary btn-round ms-auto">Add <i class="fa fa-plus"></i></a>
                                                        @php
                                                            $platforms = old('technology_platform', $project->technology_platform ?? []);
                                                            $platforms = is_array($platforms) && count($platforms) > 0 ? $platforms : [''];
                                                        @endphp
                                                        @if(!empty($platforms))
                                                        @foreach ($platforms as $index => $platform)
                                                        <div class="form-group tbContainer" style="display: flex;">
                                                            <input type="text" name="technology_platform[]" class="technology_platform form-control" value="{{ $platform }}" placeholder="Enter technology platform" Required />
                                                            &nbsp;&nbsp;<button class="remove hidden btn btn-danger btn-round ms-auto"><i class="fa fa-times"></i></button>
                                                        </div>
                                                        @endforeach
                                                        @endif
                                                    </span>
                                                </div>

                                                @error('technology_platform')
                                                <small class="text-danger">{{ $message }}</small>
                                                @enderror
                                            </div>
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <label for="status">Status </label>
                                                    <select name="status" id="status" class="form-control">
                                                        <option value="1" {{ old('status', $project->status) == 1 ? 'selected' : '' }}>Active</option>
                                                        <option value="0" {{ old('status', $project->status) == 0 ? 'selected' : '' }}>Inactive</option>
                                                    </select>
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
    $(document).ready(function() {

        $(document).ready(function() {
            $('#business_need').summernote({
                height: 250  // set editor height
            });
            $('#beas_solution').summernote({
                height: 250  // set editor height
            });
            $('#benefits_to_the_customer').summernote({
                height: 250  // set editor height
            });
        });

        var $addInput = $('a.addInput');
        $addInput.on("click", function(e) {
            e.preventDefault();
            var $this = $(this);
            var $lastTbContainer = $this.closest('.fieldsGroup').children('.tbContainer:last');
            var $clone = $lastTbContainer.clone();
            $clone.find('input').val('');
            $clone.find('button').removeClass('hidden');

            $lastTbContainer.after($clone);
        });
    });

    $('.fieldsGroup').on('click', 'button.remove', function() {
        $(this).closest('.tbContainer').remove();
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
</script>