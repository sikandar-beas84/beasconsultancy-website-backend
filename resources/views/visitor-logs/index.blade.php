<body>
    <div class="wrapper">
        @include('sidebar')

        <div class="main-panel">
            @livewire('header')

            <div class="container">
                
                <div class="page-inner">
                    <div class="page-header">
                        <h3 class="fw-bold mb-3">Visitor Logs</h3>
                    </div>
                    <div class="row">
                        <div class="col-md-12">
                            <div class="card">
                                <div class="card-body">
                                    <div class="table-responsive">
                                        <table id="basic-datatables" class="display table table-striped table-hover">
                                            <thead>
                                                <tr>
                                                    <th>Cookie</th>
                                                    <th>IP</th>
                                                    <th>Latitude</th>
                                                    <th>Longitude</th>
                                                    <th>Country</th>
                                                    <th>Country Code</th>
                                                    <th>State</th>
                                                    <th>City</th>
                                                    <th>Device Type</th>
                                                    <th>Browser</th>
                                                    <th>OS</th>
                                                </tr>
                                            </thead>

                                            <tbody>
                                                @foreach($visitorLogs as $visitorLog)
                                                <tr>
                                                    <td>{{$visitorLog->visitor_id}}</td>
                                                    <td>{{$visitorLog->ip_address}}</td>
                                                    <td>{{$visitorLog->latitude}}</td>
                                                    <td>{{$visitorLog->longitude}}</td>
                                                    <td>{{$visitorLog->country}}</td>
                                                    <td>{{$visitorLog->country_code}}</td>
                                                    <td>{{$visitorLog->state}}</td>
                                                    <td>{{$visitorLog->city}}</td>
                                                    <td>{{$visitorLog->device_type}}</td>
                                                    <td>{{$visitorLog->browser}}</td>
                                                    <td>{{$visitorLog->os}}</td>
                                                </tr>
                                                @endforeach
                                            </tbody>
                                        </table>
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

</html>