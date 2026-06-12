<body>

    <head>
        <style>
            button.hidden {
                display: none;
            }

            /* a.addInput {
                border: 1px solid;
                    padding: 9px;
                    background-color: honeydew;
                    color: darkcyan;
                    font-size: 15px;
                    border-radius: 10px;
                    padding-left: 20px;
                } */
        </style>
    </head>
    <div class="wrapper">
        @include('sidebar')

        <div class="main-panel">
            @livewire('header')
            <div class="container">
                <div class="page-inner">
                    <div class="page-header">
                        <h3 class="fw-bold mb-3">Add Career</h3>
                        <a href="{{ url('/careers') }}" class="btn btn-danger btn-round ms-auto">
                            Back
                            <i class="fa fa-arrow-left"></i>
                        </a>
                    </div>
                    <div class="row">
                        <div class="col-md-12">
                            <div class="card">
                                <div class="card-body">
                                    <form action="{{ route('careers.store') }}" method="POST" enctype="multipart/form-data">
                                        @csrf

                                        <div class="row">
                                            <div class="col-md-4">
                                                <div class="form-group">
                                                    <label for="title">Slug <span class="symbol-required">*</span></label>
                                                    <input type="text" class="form-control" name="title" id="title" value="{{ old('title') }}" placeholder="Enter Slug" Required />
                                                </div>
                                                @error('title')
                                                <small class="text-danger">{{ $message }}</small>
                                                @enderror
                                            </div>
                                            <div class="col-md-4">
                                                <div class="form-group">
                                                    <label for="role">Role <span class="symbol-required">*</span></label>
                                                    <input type="text" class="form-control" name="role" id="role" value="{{ old('role') }}" placeholder="Enter role" Required />
                                                </div>
                                                @error('role')
                                                <small class="text-danger">{{ $message }}</small>
                                                @enderror
                                            </div>
                                            <div class="col-md-4">
                                                <div class="form-group">
                                                    <label for="level">Level <span class="symbol-required">*</span></label>
                                                    <input type="text" class="form-control" name="level" id="level" value="{{ old('level') }}" placeholder="Enter level" Required />
                                                </div>
                                                @error('level')
                                                <small class="text-danger">{{ $message }}</small>
                                                @enderror
                                            </div>
                                            <div class="col-md-4">
                                                <div class="form-group">
                                                    <label for="experience">Experience <span class="symbol-required">*</span></label>
                                                    <input type="text" class="form-control" name="experience" id="experience" value="{{ old('experience') }}" placeholder="Enter experience" Required />
                                                </div>
                                                @error('experience')
                                                <small class="text-danger">{{ $message }}</small>
                                                @enderror
                                            </div>
                                            <div class="col-md-4">
                                                <div class="form-group">
                                                    <label for="location">Location <span class="symbol-required">*</span></label>
                                                    <input type="text" class="form-control" name="location" id="location" value="{{ old('location') }}" placeholder="Enter location" Required />
                                                </div>
                                                @error('location')
                                                <small class="text-danger">{{ $message }}</small>
                                                @enderror
                                            </div>
                                            <div class="col-md-4">
                                                <div class="form-group">
                                                    <label for="vacancy">Vacancy <span class="symbol-required">*</span></label>
                                                    <input type="text" class="form-control" name="vacancy" id="vacancy" value="{{ old('vacancy') }}" placeholder="Enter vacancy" Required />
                                                </div>
                                                @error('vacancy')
                                                <small class="text-danger">{{ $message }}</small>
                                                @enderror
                                            </div>
                                            <div class="col-md-4">
                                                <div class="form-group">
                                                    <label for="duration">Duration <span class="symbol-required">*</span></label>
                                                    <input type="text" class="form-control" name="duration" id="duration" value="{{ old('duration') }}" placeholder="Enter duration" Required />
                                                </div>
                                                @error('duration')
                                                <small class="text-danger">{{ $message }}</small>
                                                @enderror
                                            </div>
                                            <div class="col-md-4">
                                                <div class="form-group">
                                                    <label for="joining_from">Joining From <span class="symbol-required">*</span></label>
                                                    <input type="text" class="form-control" name="joining_from" id="joining_from" value="{{ old('joining_from') }}" placeholder="Enter joining from" Required />
                                                </div>
                                                @error('joining_from')
                                                <small class="text-danger">{{ $message }}</small>
                                                @enderror
                                            </div>
                                            <div class="col-md-4">
                                                <div class="form-group">
                                                    <label for="order">Order <span class="symbol-required">*</span></label>
                                                    <input type="text" class="form-control" name="order" id="order" value="{{ old('order') }}" placeholder="Enter Order" Required />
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
                                                    <label>Image</label>
                                                    <input id="image" type="file" name="image" class="form-control" placeholder="choose image" />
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
                                                    <label for="responsibility">Responsibility</label>
                                                    <textarea name="responsibility" id="responsibility" cols="30" rows="5" class="form-control">{{ old('responsibility') }}</textarea>
                                                </div>
                                                @error('responsibility')
                                                <small class="text-danger">{{ $message }}</small>
                                                @enderror
                                            </div>
                                        </div>
                                        <!-- <div class="row">
                                            <div class="col-md-12">
                                                <div class="form-group">
                                                    <label for="order">Description</label>
                                                    <textarea name="description" id="description" cols="30" rows="5" class="form-control">{{ old('description') }}</textarea>
                                                </div>
                                                @error('description')
                                                <small class="text-danger">{{ $message }}</small>
                                                @enderror
                                            </div>
                                        </div> -->

                                        <div class="row">
                                            <div class="col-md-4">
                                                <div class="form-group">
                                                    <label for="additional_skills">Required Skills <span class="symbol-required">*</span></label>
                                                    <span class="fieldsGroup">
                                                        <a href="#" class="addInput btn btn-primary btn-round ms-auto">Add <i class="fa fa-plus"></i></a>
                                                        <div class="form-group tbContainer" style="display: flex;">
                                                            <input type="text" name="required_skills[]" class="required_skills form-control" value="" placeholder="Enter required skills" Required />
                                                            &nbsp;&nbsp;<button class="remove hidden btn btn-danger btn-round ms-auto"><i class="fa fa-times"></i></button>
                                                        </div>

                                                    </span>
                                                </div>

                                                @error('required_skills')
                                                <small class="text-danger">{{ $message }}</small>
                                                @enderror
                                            </div>
                                            <div class="col-md-4">
                                                <div class="form-group">
                                                    <label for="key_responsibilities">Key Responsibility<span class="symbol-required">*</span></label>
                                                    <span class="fieldsGroup">
                                                        <a href="#" class="addInput btn btn-primary btn-round ms-auto">Add <i class="fa fa-plus"></i></a>
                                                        <div class="form-group tbContainer" style="display: flex;">
                                                            <input type="text" name="key_responsibilities[]" class="key_responsibilities form-control" value="" placeholder="Enter key responsibility" Required />
                                                            &nbsp;&nbsp;<button class="remove hidden btn btn-danger btn-round ms-auto"><i class="fa fa-times"></i></button>
                                                        </div>

                                                    </span>
                                                </div>

                                                @error('key_responsibilities')
                                                <small class="text-danger">{{ $message }}</small>
                                                @enderror
                                            </div>
                                            <div class="col-md-4">
                                                <div class="form-group">
                                                    <label for="additional_skills">Additional Skills </label>
                                                    <span class="fieldsGroup">
                                                        <a href="#" class="addInput btn btn-primary btn-round ms-auto">Add <i class="fa fa-plus"></i> </a>
                                                        <div class="form-group tbContainer" style="display: flex;">
                                                            <input type="text" name="additional_skills[]" class="additional_skills form-control" value="" placeholder="Enter additional skills" />
                                                            &nbsp;&nbsp;<button class="remove hidden btn btn-danger btn-round ms-auto"><i class="fa fa-times"></i></button>
                                                        </div>
                                                    </span>
                                                </div>
                                                <!-- <div class="col-md-12 form-group fieldsGroup">
                                                    <div class="col-md-2">
                                                    </div>
                                                    <div class="col-md-10 form-group tbContainer" style="display: flex;">
                                                    </div>

                                                </div> -->
                                                @error('additional_skills')
                                                <small class="text-danger">{{ $message }}</small>
                                                @enderror
                                            </div>
                                        </div>
                                        <div class="col-md-12">&nbsp;</div>
                                        <div class="col-md-12">&nbsp;</div>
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

        $('#responsibility').summernote({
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

            $lastTbContainer.after($clone);
        });
    });

    $('.fieldsGroup').on('click', 'button.remove', function() {
        $(this).closest('.tbContainer').remove();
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

</script>