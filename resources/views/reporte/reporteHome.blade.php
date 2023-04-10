<div class="page-content">
    <div class="row row-cols-1 row-cols-md-2 row-cols-xl-4">

        <div class="col">
            <div class="card radius-10 bg-gradient-moonlit">
                <div class="card-body">
                    <div class="d-flex align-items-center">
                        <h5 class="mb-0 text-white">Total Bs.- {{ $data['total'] }}</h5>
                        <div class="ms-auto">
                            <i class='bx bxs-terminal fs-3 text-white'></i>
                        </div>
                    </div>
                    <div class="progress my-2 bg-white-transparent" style="height:4px;">
                        <div class="progress-bar bg-white" role="progressbar" style="width: 55%" aria-valuenow="25"
                            aria-valuemin="0" aria-valuemax="100"></div>
                    </div>
                    <div class="d-flex align-items-center text-white">
                        <p class="mb-0">Messages</p>
                        <p class="mb-0 ms-auto">+2.2%<span><i class='bx bx-up-arrow-alt'></i></span></p>
                    </div>
                </div>
            </div>
        </div>
        <div class="col">
            <div class="card radius-10 bg-gradient-ohhappiness">
                <div class="card-body">
                    <div class="d-flex align-items-center">
                        <h5 class="mb-0 text-white">Total Bs.-:{{ $data['auto'] }}</h5>
                        <div class="ms-auto">
                            <i class='bx bx-car fs-3 text-white'></i>
                        </div>
                    </div>
                    <div class="progress my-2 bg-white-transparent" style="height:4px;">
                        <div class="progress-bar bg-white" role="progressbar" style="width: 55%" aria-valuenow="25"
                            aria-valuemin="0" aria-valuemax="100"></div>
                    </div>
                    <div class="d-flex align-items-center text-white">
                        <p class="mb-0">Total Revenue</p>
                        <p class="mb-0 ms-auto">+1.2%<span><i class='bx bx-up-arrow-alt'></i></span></p>
                    </div>
                </div>
            </div>
        </div>
        <div class="col">
            <div class="card radius-10 bg-gradient-ibiza">
                <div class="card-body">
                    <div class="d-flex align-items-center">
                        <h5 class="mb-0 text-white">Total Bs.-:{{ $data['moto'] }}</h5>
                        <div class="ms-auto">
                            <i class='bx bx-cycling fs-3 text-white'></i>
                        </div>
                    </div>
                    <div class="progress my-2 bg-white-transparent" style="height:4px;">
                        <div class="progress-bar bg-white" role="progressbar" style="width: 55%" aria-valuenow="25"
                            aria-valuemin="0" aria-valuemax="100"></div>
                    </div>
                    <div class="d-flex align-items-center text-white">
                        <p class="mb-0">Visitors</p>
                        <p class="mb-0 ms-auto">+5.2%<span><i class='bx bx-up-arrow-alt'></i></span></p>
                    </div>
                </div>
            </div>
        </div>
        <div class="col">
            <div class="card radius-10 bg-gradient-deepblue">
                <div class="card-body">
                    <div class="d-flex align-items-center">
                        <h5 class="mb-0 text-white">Usuarios: </h5>
                        <div class="ms-auto">
                            <i class='bx bx-group fs-3 text-white'> </i>
                        </div>
                    </div>
                    <div class="progress my-2 bg-white-transparent" style="height:4px;">
                        <div class="progress-bar bg-white" role="progressbar" style="width: 55%" aria-valuenow="25"
                            aria-valuemin="0" aria-valuemax="100"></div>
                    </div>
                    <div class="d-flex align-items-center text-white">
                        <p class="mb-0">Total Orders</p>
                        <p class="mb-0 ms-auto">+4.2%<span><i class='bx bx-up-arrow-alt'></i></span></p>
                    </div>
                </div>
            </div>
        </div>

    </div>
    <!--end row-->
    <div class="row">

        <div class="col-12 col-lg-6 col-xl-4 d-flex">
            <div class="card radius-10 w-100">
                <div class="card-header border-bottom bg-transparent">
                    <div class="d-flex align-items-center">
                        <div>
                            <h5 class="mb-0">Personal Registrado</h5>
                        </div>
                        <div class="dropdown options ms-auto">
                            <div class="dropdown-toggle dropdown-toggle-nocaret" data-bs-toggle="dropdown">
                                <i class='bx bx-dots-horizontal-rounded'></i>
                            </div>
                            <ul class="dropdown-menu">
                                <li><a class="dropdown-item" href="javascript:;">Actualizar</a></li>
                                <li><a class="dropdown-item" href="javascript:;">Another action</a></li>
                                <li><a class="dropdown-item" href="javascript:;">Something else here</a></li>
                            </ul>
                        </div>
                    </div>
                </div>
                <ul class="list-group list-group-flush review-list">
                    @foreach ($data['users'] as $u)
                        <li class="list-group-item bg-transparent">
                            <div class="d-flex align-items-center">
                                <img src="{{ asset('images/avatars/user.png') }}" alt="user avatar"
                                    class="rounded-circle" width="55" height="55">
                                <div class="ms-3">
                                    <h6 class="mb-0">Cod: {{ $u->CodUser }} <small class="ms-4">Monto Recaudado
                                            Bs.-: {{ $u->t_monto }}</small></h6>
                                    <p class="mb-0 small-font">{{ $u->name }}
                                    </p>
                                </div>
                                <div class=" align-items-center" aling="rigth">
                                    <button class="btn btn-facebook right"
                                        onclick="selct_turnos({{ $u->id }})"><i
                                            class="bx bx-arrow-to-right"></i></button>
                                </div>
                            </div>
                        </li>
                    @endforeach
                </ul>
            </div>
        </div>
        <div class="col-12 col-lg-6 col-xl-8 d-flex">
            <div class="card">
                <div class="card-body">
                    <ul class="nav nav-tabs nav-danger" role="tablist">
                        <li class="nav-item" role="presentation">
                            <a class="nav-link active" data-bs-toggle="tab" href="#dangerhome" role="tab"
                                aria-selected="true">
                                <div class="d-flex align-items-center">
                                    <div class="tab-icon"><i class='bx bx-home font-18 me-1'></i>
                                    </div>
                                    <div class="tab-title">Detalle de turnos</div>
                                </div>
                            </a>
                        </li>
                        <li class="nav-item" role="presentation">
                            <a class="nav-link" data-bs-toggle="tab" href="#dangerprofile" role="tab"
                                aria-selected="false">
                                <div class="d-flex align-items-center">
                                    <div class="tab-icon"><i class='bx bx-user-pin font-18 me-1'></i>
                                    </div>
                                    <div class="tab-title">Grafica Estadistica</div>
                                </div>
                            </a>
                        </li>
                    </ul>
                    <div class="tab-content py-3">
                        <div class="tab-pane fade show active" id="dangerhome" role="tabpanel">
                            <ul class="list-group list-group-flush review-list">
                                @foreach ($data['users'] as $u)
                                    <li class="list-group-item bg-transparent">
                                        <div class="d-flex align-items-center">
                                            <img src="{{ asset('images/avatars/user.png') }}" alt="user avatar"
                                                class="rounded-circle" width="55" height="55">
                                            <div class="ms-3">
                                                <h6 class="mb-0">Cod: {{ $u->CodUser }} <small
                                                        class="ms-4">Monto Recaudado
                                                        Bs.-: {{ $u->t_monto }}</small></h6>
                                                <p class="mb-0 small-font">{{ $u->name }}
                                                </p>
                                            </div>
                                            <div class=" align-items-center" aling="rigth">
                                                <button class="btn btn-facebook right"
                                                    onclick="selct_turnos({{ $u->id }})"><i
                                                        class="bx bx-arrow-to-right"></i></button>
                                            </div>
                                        </div>
                                    </li>
                                @endforeach
                            </ul>
                        </div>
                        <div class="tab-pane fade" id="dangerprofile" role="tabpanel">
                            <p>Food truck fixie locavore, accusamus mcsweeney's marfa nulla single-origin coffee squid.
                                Exercitation +1 labore velit, blog sartorial PBR leggings next level wes anderson
                                artisan four loko farm-to-table craft beer twee. Qui photo booth letterpress, commodo
                                enim craft beer mlkshk aliquip jean shorts ullamco ad vinyl cillum PBR. Homo nostrud
                                organic, assumenda labore aesthetic magna delectus mollit. Keytar helvetica VHS salvia
                                yr, vero magna velit sapiente labore stumptown. Vegan fanny pack odio cillum wes
                                anderson 8-bit, sustainable jean shorts beard ut DIY ethical culpa terry richardson
                                biodiesel. Art party scenester stumptown, tumblr butcher vero sint qui sapiente
                                accusamus tattooed echo park.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>

    </div>
    <div class=" card radius-10">
        <div class=" card-body">
            <select class=" form-control " name="" id="selct_turnos">
                <option value="">asdfasdf</option>
                <option value="">asdfasdf</option>
                <option value="">asdfasdf</option>
                <option value="">asdfasdf</option>
                <option value="">asdfasdf</option>
                <option value="">asdfasdf</option>
                <option value="">asdfasdf</option>
                <option value="">asdfasdf</option>
            </select>
        </div>
    </div>
    <div class="card radius-10">
        <div class="card-body">
            <div class="d-flex align-items-center">
                <div>
                    <h5 class="mb-0">Orders Summary</h5>
                </div>

                <div class="dropdown options ms-auto">
                    <div class="dropdown-toggle dropdown-toggle-nocaret" data-bs-toggle="dropdown">
                        <i class='bx bx-dots-horizontal-rounded'></i>
                    </div>
                    <ul class="dropdown-menu">
                        <li><a class="dropdown-item" href="javascript:;">Action</a></li>
                        <li><a class="dropdown-item" href="javascript:;">Another action</a></li>
                        <li><a class="dropdown-item" href="javascript:;">Something else here</a></li>
                    </ul>
                </div>
            </div>
            <hr>
            <div class="table-responsive">
                <table class="table align-middle mb-0" id="histFact">
                    <thead class="table-light">
                        <tr>
                            <th>FECHA</th>
                            <th>SIAT VERIFICACIÓN</th>
                            <th>URL SIAT</th>
                            <th>NUMERO FACTURA</th>
                            <th>ESTADO</th>
                        </tr>
                    </thead>
                    <tbody>
                        {{-- <tr>
                            <td>#897656</td>
                            <td>
                                <div class="d-flex align-items-center">
                                    <div class="recent-product-img">
                                        <img src="assets/images/icons/chair.png" alt="">
                                    </div>
                                    <div class="ms-2">
                                        <h6 class="mb-1 font-14">Light Blue Chair</h6>
                                    </div>
                                </div>
                            </td>
                            <td>Brooklyn Zeo</td>
                            <td>12 Jul 2020</td>
                            <td>$64.00</td>
                            <td>
                                <div class="badge rounded-pill bg-light-info text-info w-100">In Progress</div>
                            </td>
                            <td>
                                <div class="d-flex order-actions"> <a href="javascript:;" class=""><i
                                            class="bx bx-cog"></i></a>
                                    <a href="javascript:;" class="ms-4"><i class="bx bx-down-arrow-alt"></i></a>
                                </div>
                            </td>
                        </tr>
                        <tr>
                            <td>#987549</td>
                            <td>
                                <div class="d-flex align-items-center">
                                    <div class="recent-product-img">
                                        <img src="assets/images/icons/shoes.png" alt="">
                                    </div>
                                    <div class="ms-2">
                                        <h6 class="mb-1 font-14">Green Sport Shoes</h6>
                                    </div>
                                </div>
                            </td>
                            <td>Martin Hughes</td>
                            <td>14 Jul 2020</td>
                            <td>$45.00</td>
                            <td>
                                <div class="badge rounded-pill bg-light-success text-success w-100">Completed
                                </div>
                            </td>
                            <td>
                                <div class="d-flex order-actions"> <a href="javascript:;" class=""><i
                                            class="bx bx-cog"></i></a>
                                    <a href="javascript:;" class="ms-4"><i class="bx bx-down-arrow-alt"></i></a>
                                </div>
                            </td>
                        </tr>
                        <tr>
                            <td>#685749</td>
                            <td>
                                <div class="d-flex align-items-center">
                                    <div class="recent-product-img">
                                        <img src="assets/images/icons/headphones.png" alt="">
                                    </div>
                                    <div class="ms-2">
                                        <h6 class="mb-1 font-14">Red Headphone 07</h6>
                                    </div>
                                </div>
                            </td>
                            <td>Shoan Stephen</td>
                            <td>15 Jul 2020</td>
                            <td>$67.00</td>
                            <td>
                                <div class="badge rounded-pill bg-light-danger text-danger w-100">Cancelled</div>
                            </td>
                            <td>
                                <div class="d-flex order-actions"> <a href="javascript:;" class=""><i
                                            class="bx bx-cog"></i></a>
                                    <a href="javascript:;" class="ms-4"><i class="bx bx-down-arrow-alt"></i></a>
                                </div>
                            </td>
                        </tr>
                        <tr>
                            <td>#887459</td>
                            <td>
                                <div class="d-flex align-items-center">
                                    <div class="recent-product-img">
                                        <img src="assets/images/icons/idea.png" alt="">
                                    </div>
                                    <div class="ms-2">
                                        <h6 class="mb-1 font-14">Mini Laptop Device</h6>
                                    </div>
                                </div>
                            </td>
                            <td>Alister Campel</td>
                            <td>18 Jul 2020</td>
                            <td>$87.00</td>
                            <td>
                                <div class="badge rounded-pill bg-light-success text-success w-100">Completed
                                </div>
                            </td>
                            <td>
                                <div class="d-flex order-actions"> <a href="javascript:;" class=""><i
                                            class="bx bx-cog"></i></a>
                                    <a href="javascript:;" class="ms-4"><i class="bx bx-down-arrow-alt"></i></a>
                                </div>
                            </td>
                        </tr>
                        <tr>
                            <td>#335428</td>
                            <td>
                                <div class="d-flex align-items-center">
                                    <div class="recent-product-img">
                                        <img src="assets/images/icons/user-interface.png" alt="">
                                    </div>
                                    <div class="ms-2">
                                        <h6 class="mb-1 font-14">Purple Mobile Phone</h6>
                                    </div>
                                </div>
                            </td>
                            <td>Keate Medona</td>
                            <td>20 Jul 2020</td>
                            <td>$75.00</td>
                            <td>
                                <div class="badge rounded-pill bg-light-info text-info w-100">In Progress</div>
                            </td>
                            <td>
                                <div class="d-flex order-actions"> <a href="javascript:;" class=""><i
                                            class="bx bx-cog"></i></a>
                                    <a href="javascript:;" class="ms-4"><i class="bx bx-down-arrow-alt"></i></a>
                                </div>
                            </td>
                        </tr>
                        <tr>
                            <td>#224578</td>
                            <td>
                                <div class="d-flex align-items-center">
                                    <div class="recent-product-img">
                                        <img src="assets/images/icons/watch.png" alt="">
                                    </div>
                                    <div class="ms-2">
                                        <h6 class="mb-1 font-14">Smart Hand Watch</h6>
                                    </div>
                                </div>
                            </td>
                            <td>Winslet Maya</td>
                            <td>22 Jul 2020</td>
                            <td>$80.00</td>
                            <td>
                                <div class="badge rounded-pill bg-light-danger text-danger w-100">Cancelled</div>
                            </td>
                            <td>
                                <div class="d-flex order-actions"> <a href="javascript:;" class=""><i
                                            class="bx bx-cog"></i></a>
                                    <a href="javascript:;" class="ms-4"><i class="bx bx-down-arrow-alt"></i></a>
                                </div>
                            </td>
                        </tr>
                        <tr>
                            <td>#447896</td>
                            <td>
                                <div class="d-flex align-items-center">
                                    <div class="recent-product-img">
                                        <img src="assets/images/icons/tshirt.png" alt="">
                                    </div>
                                    <div class="ms-2">
                                        <h6 class="mb-1 font-14">T-Shirt Blue</h6>
                                    </div>
                                </div>
                            </td>
                            <td>Emy Jackson</td>
                            <td>28 Jul 2020</td>
                            <td>$96.00</td>
                            <td>
                                <div class="badge rounded-pill bg-light-success text-success w-100">Completed
                                </div>
                            </td>
                            <td>
                                <div class="d-flex order-actions"> <a href="javascript:;" class=""><i
                                            class="bx bx-cog"></i></a>
                                    <a href="javascript:;" class="ms-4"><i class="bx bx-down-arrow-alt"></i></a>
                                </div>
                            </td>
                        </tr> --}}
                    </tbody>
                </table>
            </div>
        </div>
    </div>

</div>
<script src="{{ asset('Sys/js/reporte_1.js') }}"></script>
