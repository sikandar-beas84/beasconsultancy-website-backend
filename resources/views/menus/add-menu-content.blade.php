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
                        <h3 class="fw-bold mb-3">Menu: Add Contents</h3>
                        <a href="{{ url('/menus') }}" class="btn btn-danger btn-round ms-auto">
                            Back
                            <i class="fa fa-arrow-left"></i>
                        </a>
                    </div>
                    <div class="row">
                        <div class="col-md-12">
                            <div class="card">
                                <div class="card-body">
                                <form action="{{ route('menus.store-contents') }}" method="POST" enctype="multipart/form-data">
                                    @csrf

                                    <div class="row">
                                        <div class="col-md-4">
                                            <div class="form-group">
                                                <label for="title">Title <span class="symbol-required">*</span></label>
                                                <input type="text" class="form-control" name="title" value="{{@$toReturn['menu_contents']->title}}" id="title" placeholder="Enter Title" />
                                                <input type="text" class="form-control" name="menu_id" value="{{$toReturn['menu']->id}}" hidden />
                                                <input type="text" class="form-control" name="id" value="{{@$toReturn['menu_contents']->id}}" hidden />
                                            </div>
                                            @error('title')
                                            <small class="text-danger">{{ $message }}</small>
                                            @enderror
                                        </div>
                                        <div class="col-md-4">
                                            <div class="form-group">
                                                <label for="icon">Title Icon </label>
                                                @if (@$toReturn['menu_contents']->icon)
                                                @php 
                                                    $iconpath = "assets/img/menu-content/".@$toReturn['menu_contents']->icon;
                                                @endphp
                                                <div><img id="imagePreviewPastIcon" src="{{asset($iconpath)}}" width="100" height="60" alt=""></div>
                                               
                                                @endif
                                                <input type="file" class="form-control" name="icon" id="icon" placeholder="Enter Title Icon" />
                                            </div>
                                            <img id="imagePreviewIcon" src="#" alt="Image Preview" style="display: none; max-height: 60px; border: 1px solid #ccc;" />
                                              
                                        </div>

                                        <div class="col-md-4">
                                            <div class="form-group">
                                                <label for="slug"> Slug </label>
                                                <input type="text" class="form-control" name="slug" value="{{@$toReturn['menu_contents']->slug}}" id="slug" placeholder="Enter Slug" />
                                            </div>
                                        </div>
                                    </div>
                                    <div class="row">    
                                        <div class="col-md-4">
                                            <div class="form-group">
                                                <label>Image</label>
                                                @if (@$toReturn['menu_contents']->image)
                                                @php 
                                                    $imagepath = "assets/img/menu-content/".@$toReturn['menu_contents']->image;
                                                @endphp
                                                <div><img id="imagePreviewPastImage" src="{{asset($imagepath)}}" width="100" height="60" alt=""></div>
                                                
                                                @endif
                                                <input id="image" type="file" name="image" class="form-control" placeholder="choose Image" />
                                            </div>
                                            <img id="imagePreviewImage" src="#" alt="Image Preview" style="display: none; max-height: 60px; border: 1px solid #ccc;" />
                                                
                                            @error('image')
                                            <small class="text-danger">{{ $message }}</small>
                                            @enderror
                                        </div>
                                        <div class="col-md-4">
                                            <div class="form-group">
                                                <label>Banner</label>
                                                @if (@$toReturn['menu_contents']->banner)
                                                @php 
                                                    $bannerpath = "assets/img/menu-content/".@$toReturn['menu_contents']->banner;
                                                @endphp
                                                <div><img id="imagePreviewPastBanner" src="{{asset($bannerpath)}}" width="100" height="60" alt=""></div>
                                                
                                                @endif
                                                <input id="banner" type="file" name="banner" class="form-control" placeholder="choose banner" />
                                            </div>
                                            <img id="imagePreviewBanner" src="#" alt="Image Preview" style="display: none; max-height: 60px; border: 1px solid #ccc;" />
                                                
                                        </div>
                                        
                                        <div class="col-md-4">
                                            <div class="form-group">
                                                <label for="description">Short Description </label>
                                                <textarea type="text" class="form-control" name="short_desc" id="short_desc" >{{@$toReturn['menu_contents']->short_desc}}</textarea>
                                            </div>
                                        </div>
                                        
                                    </div>
                                    <div class="row">
                                        <div class="col-md-12">
                                            <div class="form-group">
                                                <label for="description">Description </label>
                                                <textarea type="text" class="form-control" name="description" id="description" >{{@$toReturn['menu_contents']->description}}</textarea>
                                            </div>
                                            
                                        </div>
                                    </div>
                                    <div class="row">
                                        <div class="col-md-12">
                                            <div class="form-group">
                                                <label for="extra-content">Extra Content </label>
                                                <span class="fieldsGroup">
                                                    <a href="#" class="addInput btn btn-primary btn-round ms-auto">Add <i class="fa fa-plus"></i></a>
                                                    @php
                                                        $contents = old('extra_title', $toReturn['menu_contents']->contents ?? []);
                                                        $contents = is_array($contents) && count($contents) > 0 ? $contents : [''];
                                                    @endphp
                                                    @if(isset($contents) && !empty($contents))
                                                    @foreach($contents as $key => $value)
                                                    <div class="tbContainer" style="display: flex;">
                                                        <div class="form-group">
                                                            <label for="extra_title">Title </label>
                                                            <input type="text" name="extra_title[]" class="extra_title form-control" value="{{@$value->extra_title}}" placeholder="Enter Title" />
                                                        </div>
                                                        <div class="form-group extraIcon">
                                                            <label for="extra_icon">Icon </label>
                                                            <input type="file" name="extra_icon[]" class="extra_icon form-control" placeholder="Enter Icon" />
                                                            <img class="iconPreview" src="#" alt="Icon Preview" style="display: none; max-height: 60px; border: 1px solid #ccc;" />
                                                            @if (@$value->extra_icon)
                                                            @php 
                                                                $iconpath = "assets/img/menu-content/".@$value->extra_icon;
                                                            @endphp
                                                            <img class="iconPreviewPast" src="{{asset($iconpath)}}" width="100" height="60" alt="">
                                                            @endif
                                                            <input type="text" name="extra_edited_icon[]" value="{{@$value->extra_icon}}" hidden />
                                                            <input type="text" name="extra_edited_image[]" value="{{@$value->extra_image}}" hidden />
                                                        </div>
                                                        <div class="form-group extraImage">
                                                            <label for="extra_image">Image </label>
                                                            <input type="file" name="extra_image[]" class="extra_image form-control" placeholder="Enter Image" />
                                                            <img class="imagePreview" src="#" alt="Image Preview" style="display: none; max-height: 60px; border: 1px solid #ccc;" />
                                                            @if (@$value->extra_image)
                                                            @php 
                                                                $imagepath = "assets/img/menu-content/".@$value->extra_image;
                                                            @endphp
                                                            <img class="imagePreviewPast" src="{{asset($imagepath)}}" width="100" height="60" alt="">
                                                            @endif
                                                        </div>
                                                        <div class="form-group">
                                                            <label for="extra_description">Description </label>
                                                            <input type="text" name="extra_description[]" class="extra_description form-control" value="{{@$value->extra_description}}" placeholder="Enter Description" />
                                                        </div>
                                                        <div class="form-group">
                                                            <label for="extra_order">Order </label>
                                                            <input type="text" name="extra_order[]" class="extra_order form-control" value="{{@$value->extra_order}}" placeholder="Enter Order" />
                                                        </div>
                                                        <div class="form-group">
                                                            <label for="extra_title">.</label>
                                                            <button class="remove btn btn-danger btn-round ms-auto"><i class="fa fa-times"></i></button>
                                                        </div>
                                                    </div>
                                                    @endforeach
                                                    @endif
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
            $clone.find('button').removeClass('hidden');
            $clone.find('.iconPreviewPast').hide();
            $clone.find('.imagePreviewPast').hide();

            $lastTbContainer.after($clone);
        });
    });

    $('.fieldsGroup').on('click', 'button.remove', function() {
        $(this).closest('.tbContainer').remove();
    });

    $('body').on('change', '.extra_icon', function (event) {
        var section = $(this).closest('.extraIcon');
        var iconPreview = section.find('.iconPreview');
        var iconPreviewPast = section.find('.iconPreviewPast');
        var file = this.files[0];

        if (file) {
            var reader = new FileReader();
            reader.onload = function (e) {
                iconPreview.attr('src', e.target.result).show();
                iconPreviewPast.hide();
            };
            reader.readAsDataURL(file);
        } else {
            iconPreview.attr('src', '#').hide();
        }
    });
    $('body').on('change', '.extra_image', function (event) {
        var section = $(this).closest('.extraImage');
        var imagePreview = section.find('.imagePreview');
        var imagePreviewPast = section.find('.imagePreviewPast');
        var file = this.files[0];

        if (file) {
            var reader = new FileReader();
            reader.onload = function (e) {
                imagePreview.attr('src', e.target.result).show();
                imagePreviewPast.hide();
            };
            reader.readAsDataURL(file);
        } else {
            imagePreview.attr('src', '#').hide();
        }
    });

    document.getElementById('image').addEventListener('change', function (event) {
        const imagePreview = document.getElementById('imagePreviewImage');
        const imagePreviewPast = document.getElementById('imagePreviewPastImage');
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

    document.getElementById('banner').addEventListener('change', function (event) {
        const imagePreview = document.getElementById('imagePreviewBanner');
        const imagePreviewPast = document.getElementById('imagePreviewPastBanner');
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
        const imagePreview = document.getElementById('imagePreviewIcon');
        const imagePreviewPast = document.getElementById('imagePreviewPastIcon');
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

