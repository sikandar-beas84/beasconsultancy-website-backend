<body>
    <div class="wrapper">
        @include('sidebar')

        <div class="main-panel">
            @livewire('header')
            <div class="container">
                <div class="page-inner">
                    <div class="page-header">
                        <h3 class="fw-bold mb-3">Menu: View Contents</h3>
                        <a href="{{ url('/menus') }}" class="btn btn-danger btn-round ms-auto">
                            Back
                            <i class="fa fa-arrow-left"></i>
                        </a>
                    </div>
                    <div class="row">
                        <div class="col-md-12">
                            <div class="card">
                                <div class="card-body">
                                    <div class="row">
                                        <div class="col-md-4">
                                            <div class="form-group">
                                                <label for="title">Title <span class="symbol-required">*</span></label>
                                                <input type="text" class="form-control" name="title" value="{{@$toReturn['menu_contents']->title}}" id="title" readonly />
                                            </div>
                                        </div>
                                        <div class="col-md-4">
                                            <div class="form-group" style="display: flex;flex-direction: column;">
                                                <label for="icon">Title Icon </label>
                                                <img src="{{ asset('assets/img/menu-content/' . @$toReturn['menu_contents']->icon) }}" width="100" >
                                            </div>
                                        </div>

                                        <div class="col-md-4">
                                            <div class="form-group">
                                                <label for="slug"> Slug </label>
                                                <input type="text" class="form-control" name="slug" value="{{@$toReturn['menu_contents']->slug}}" id="slug" readonly />
                                            </div>
                                        </div>
                                        
                                        <div class="col-md-4">
                                            <div class="form-group" style="display: flex;flex-direction: column;">
                                                <label>Image</label>
                                                <img src="{{ asset('assets/img/menu-content/' . @$toReturn['menu_contents']->image) }}" width="100" >
                                            </div>
                                        </div>
                                        <div class="col-md-4">
                                            <div class="form-group" style="display: flex;flex-direction: column;">
                                                <label>Banner</label>
                                                <img src="{{ asset('assets/img/menu-content/' . @$toReturn['menu_contents']->banner) }}" width="100" >
                                            </div>
                                        </div>
                                        <div class="col-md-4">
                                            <div class="form-group">
                                                <label for="description">Short Description </label>
                                                <textarea type="text" class="form-control" name="short_desc" id="short_desc" readonly>{{@$toReturn['menu_contents']->short_desc}}</textarea>
                                            </div>
                                        </div>
                                        <div class="col-md-4">
                                            <div class="form-group">
                                                <label for="description">Description </label>
                                                <textarea type="text" class="form-control" name="description" id="description" readonly>{{@$toReturn['menu_contents']->description}}</textarea>
                                            </div>
                                            
                                        </div>
                                        
                                    </div>
                                    <div class="row">
                                        <div class="col-md-12">
                                            <div class="form-group">
                                                <label for="extra-content" class="fw-bold h4">Extra Content </label>
                                                <span class="fieldsGroup">
                                                    
                                                    @if(isset($toReturn['menu_contents']->contents) && !empty($toReturn['menu_contents']->contents))
                                                    @foreach($toReturn['menu_contents']->contents as $key => $value)
                                                    <div class="tbContainer" style="display: flex;">
                                                        <div class="col-md-3">
                                                            <div class="form-group">
                                                                <label for="extra_title">Title </label>
                                                                <input type="text" name="extra_title[]" class="extra_title form-control" value="{{@$value->extra_title}}" readonly />
                                                            </div>
                                                        </div>
                                                        <div class="col-md-3">
                                                            <div class="form-group" style="display: flex;flex-direction: column;">
                                                                <label for="extra_icon">Icon </label>
                                                                @if($value->extra_icon != null)
                                                                <img src="{{ asset('assets/img/menu-content/' . @$value->extra_icon) }}" width="100" >
                                                                @endif
                                                            </div>
                                                        </div>
                                                        <div class="col-md-3">
                                                            <div class="form-group" style="display: flex;flex-direction: column;">
                                                                <label for="extra_image">Image </label>
                                                                @if($value->extra_image != null)
                                                                <img src="{{ asset('assets/img/menu-content/' . @$value->extra_image) }}" width="100" >
                                                                @endif
                                                            </div>
                                                        </div>
                                                        <div class="col-md-3">
                                                            <div class="form-group">
                                                                <label for="extra_description">Description </label>
                                                                <input type="text" name="extra_description[]" class="extra_description form-control" value="{{@$value->extra_description}}" readonly />
                                                            </div>
                                                        </div>
                                                    </div>
                                                    @endforeach
                                                    @endif
                                                </span>
                                            </div>
                                        </div>
                                    </div>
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


