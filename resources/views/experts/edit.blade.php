<body>
<style>
    button.hidden {
        display: none;
    }
</style>
    <div class="wrapper">
        @include('sidebar')

        <div class="main-panel">
            @livewire('header')
            <div class="container">
                <div class="page-inner">
                    <div class="page-header">
                        <h3 class="fw-bold mb-3">Expert: Edit</h3>
                        <a href="{{ url('/experts') }}" class="btn btn-danger btn-round ms-auto">
                            Back
                            <i class="fa fa-arrow-left"></i>
                        </a>
                    </div>
                    <div class="row">
                        <div class="col-md-12">
                            <div class="card">
                                <div class="card-body">
                                <form action="{{ route('experts.update', $expert->id) }}" method="POST" enctype="multipart/form-data">
                                    @csrf
                                    @method('PUT')
                                    <div class="row">
                                        <div class="col-md-4">
                                            <div class="form-group">
                                                <label for="title">Title <span class="symbol-required">*</span></label>
                                                <input type="text" class="form-control" name="title" value="{{ $expert->title }}" id="title" placeholder="Enter Title" />
                                            </div>
                                            @error('title')
                                            <small class="text-danger">{{ $message }}</small>
                                            @enderror
                                        </div>                  
                                        <div class="col-md-4">
                                            <div class="form-group">
                                                <label>Image</label>
                                                <input id="image" type="file" name="image" class="form-control" placeholder="choose Image" />
                                                @if ($expert->image)
                                                <div><img id="imagePreviewPast" src="{{asset($expert->image)}}" width="100" height="60" alt=""></div>
                                                @endif
                                            </div>
                                            <img id="imagePreview" src="#" alt="Image Preview" style="display: none; max-height: 60px; border: 1px solid #ccc;" />
                                        
                                            @error('image')
                                            <small class="text-danger">{{ $message }}</small>
                                            @enderror
                                        </div>
                                       
                                        <div class="col-md-4">
                                            <div class="form-group">
                                                <label>Status</label>
                                                <select name="status" id="status" class="form-control">
                                                    <option value="1" {{ old('status', $expert->status) == 1 ? 'selected' : '' }}>Active</option>
                                                    <option value="0" {{ old('status', $expert->status) == 0 ? 'selected' : '' }}>Inactive</option>
                                                </select>                   
                                            </div>                                           
                                        </div>
                                    </div>
                                    <div class="row">
                                        <div class="col-md-12">
                                            <div class="form-group">
                                                <label for="description">Description </label>
                                                <textarea type="text" class="form-control" name="description" id="description" >{{ $expert->description }}</textarea>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="row">
                                        <div class="col-md-12">
                                            <div class="form-group">
                                                <label for="extra-content">Add Experts </label>
                                                <span class="fieldsGroup">
                                                    <a href="#" class="addInput btn btn-primary btn-round ms-auto">Add <i class="fa fa-plus"></i></a>
                                                    <div class="col-md-12">&nbsp;</div>
                                                    @foreach($contents as $key => $value)
                                                    <div class="tbContainer row" style="display: flex;">
                                                        <hr>
                                                        <div class="col-md-3">
                                                            <div class="form-group">
                                                                <label for="extra_title">Title </label>
                                                                <input type="text" name="extra_title[]" class="extra_title form-control" value="{{ !empty($value->extra_title)? $value->extra_title:null }}" placeholder="Enter Title" Required />
                                                            </div>
                                                        </div>
                                                        <div class="col-md-3">
                                                            <div class="form-group">
                                                                <label for="extra_role">Role </label>
                                                                <input type="text" name="extra_role[]" class="extra_role form-control" value="{{ !empty($value->extra_role)? $value->extra_role:null }}" placeholder="Enter Role" />
                                                            </div>
                                                        </div>
                                                        <div class="col-md-3">
                                                            <div class="form-group">
                                                                <label for="extra_description">Description </label>
                                                                <input type="text" name="extra_description[]" class="extra_description form-control" value="{{ !empty($value->extra_description)? $value->extra_description:null }}" placeholder="Enter Description" />
                                                            </div>
                                                        </div>

                                                        <div class="col-md-3">
                                                            <div class="form-group">
                                                                <label for="extra_order">Order </label>
                                                                <input type="text" name="extra_order[]" class="extra_order form-control" value="{{ !empty($value->extra_order)? $value->extra_order:null }}" placeholder="Enter Order" />
                                                            </div>
                                                        </div>
                                                        <div class="col-md-3">
                                                            <div class="form-group">
                                                                <label for="extra_status">Status </label>
                                                                <select name="extra_status[]" id="extra_status" class="form-control">
                                                                    <option value="1" {{ old('extra_status', $value->extra_status) == 1 ? 'selected' : '' }}>Active</option>
                                                                    <option value="0" {{ old('extra_status', $value->extra_status) == 0 ? 'selected' : '' }}>Inactive</option>
                                                                </select>
                                                            </div>
                                                        </div>
                                                        <div class="col-md-3">
                                                            <div class="form-group">
                                                                <label for="extra_image">Image </label>
                                                                @if ($value->extra_image)
                                                                <div><img src="{{asset($value->extra_image)}}" width="100" height="60" alt=""></div>
                                                                @endif
                                                                <input type="file" name="extra_image[]" class="extra_image form-control" placeholder="Enter Image" />
                                                                <input type="text" name="extra_edited_image[]" value="{{@$value->extra_image}}" hidden />
                                                            </div>
                                                        </div>
                                                        <div class="col-md-1">
                                                            <div class="form-group">
                                                                <label for="extra_title">.</label>
                                                                <button class="remove hidden btn btn-danger btn-round ms-auto"><i class="fa fa-times"></i></button>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    @endforeach
                                                </span>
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

        var $addInput = $('a.addInput');
        $addInput.on("click", function(e) {
            e.preventDefault();
            var $this = $(this);
            var $lastTbContainer = $this.closest('.fieldsGroup').children('.tbContainer:last');
            var $clone = $lastTbContainer.clone();
            $clone.find('input').val('');
            $clone.find('img').remove();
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

