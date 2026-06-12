</html>
<head>
<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet"> <!-- Font Awesome -->
</head>
<body>
    <div class="wrapper">
        @include('sidebar')

        <div class="main-panel">
            @livewire('header')
            <div class="container">
                <div class="page-inner">
                    <div class="page-header">
                        <h3 class="fw-bold mb-3">Menus</h3>
                        <a href="{{ route('menus.create') }}" class="btn btn-primary btn-round ms-auto">Add <i class="fa fa-plus"></i></a>
                    </div>
                    <div class="row">
                        <div class="col-md-12">
                            <div class="card">
                                <div class="card-body">
                                    <table id="basic-datatables" class="display table table-striped table-hover">
                                        <thead>
                                            <tr>
                                                <th>Name</th>
                                                <th>Slug</th>
                                                <th>Description</th>
                                                <th>Image</th>
                                                <th>Order</th>
                                                <th>Actions</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @include('menus.partials.menu-item', ['menus' => $menus, 'level' => 0])
                                        </tbody>
                                    </table>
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
    document.addEventListener('DOMContentLoaded', function () {
        const toggles = document.querySelectorAll('.toggle-menu');

        toggles.forEach(btn => {
            const icon = btn.querySelector('i');
            const targetId = btn.getAttribute('data-bs-target');
            const target = document.querySelector(targetId);

            target.addEventListener('show.bs.collapse', () => {
                icon.classList.remove('fa-plus');
                icon.classList.add('fa-minus');
            });

            target.addEventListener('hide.bs.collapse', () => {
                icon.classList.remove('fa-minus');
                icon.classList.add('fa-plus');
            });
        });
    });
</script>



</html>