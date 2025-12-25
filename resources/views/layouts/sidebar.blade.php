<div class="sidebar-wrapper sidebar-theme ">

    <nav id="sidebar">

        <div class="navbar-nav theme-brand flex-row  text-center">
            <div class="nav-logo">
                <div class="nav-item theme-logo">
                    <a href="./index.html">
                        <img src="{{ asset('plantilla/assets/img/logo.svg') }}" class="navbar-logo" alt="logo">
                    </a>
                </div>
                <div class="nav-item theme-text">
                    <a href="./index.html" class="nav-link"> CORK </a>
                </div>
            </div>
            {{-- <div class="nav-item sidebar-toggle">
                <div class="btn-toggle sidebarCollapse">
                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24"
                        fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                        stroke-linejoin="round" class="feather feather-chevrons-left">
                        <polyline points="11 17 6 12 11 7"></polyline>
                        <polyline points="18 17 13 12 18 7"></polyline>
                    </svg>
                </div>
            </div> --}}
        </div>
        <div class="shadow-bottom"></div>
        <ul class="list-unstyled menu-categories" id="accordionExample">


            <li class="menu {{ Request::is('dashboard') ? 'active' : '' }}">
                <a href="{{ url('/dashboard') }}" aria-expanded="false" class="dropdown-toggle">
                    <div class="">
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24"
                            fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                            stroke-linejoin="round" class="feather feather-home">
                            <path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"></path>
                            <polyline points="9 22 9 12 15 12 15 22"></polyline>
                        </svg>
                        <span>INICIO</span>
                    </div>
                </a>
            </li>
            <li class="menu {{ Request::routeIs('departamentos.index') ? 'active' : '' }}">
                <a href="{{ route('departamentos.index') }}" aria-expanded="false" class="dropdown-toggle">
                    <div class="">
                        <!-- https://feathericons.dev/?search=plus-circle&iconset=feather -->
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" width="24" height="24"
                            class="main-grid-item-icon" fill="none" stroke="currentColor" stroke-linecap="round"
                            stroke-linejoin="round" stroke-width="2">
                            <circle cx="12" cy="12" r="10" />
                            <line x1="12" x2="12" y1="8" y2="16" />
                            <line x1="8" x2="16" y1="12" y2="12" />
                        </svg>

                        <span>DPTOS/REPARTICIONES</span>
                    </div>
                </a>
            </li>

            <li class="menu {{ Request::routeIs('oficial.create') ? 'active' : '' }}">
                <a href="{{ route('oficial.create') }}" aria-expanded="false" class="dropdown-toggle">
                    <div class="">
                        <!-- https://feathericons.dev/?search=plus-circle&iconset=feather -->
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" width="24" height="24"
                            class="main-grid-item-icon" fill="none" stroke="currentColor" stroke-linecap="round"
                            stroke-linejoin="round" stroke-width="2">
                            <circle cx="12" cy="12" r="10" />
                            <line x1="12" x2="12" y1="8" y2="16" />
                            <line x1="8" x2="16" y1="12" y2="12" />
                        </svg>

                        <span>AGREGAR PERSONAL</span>
                    </div>
                </a>
            </li>
            <li class="menu {{ Request::routeIs('config.index') ? 'active' : '' }}">
                <a href="{{ route('config.index') }}" aria-expanded="false" class="dropdown-toggle">
                    <div class="">
                        <!-- https://feathericons.dev/?search=settings&iconset=feather -->
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" width="24" height="24"
                            class="main-grid-item-icon" fill="none" stroke="currentColor" stroke-linecap="round"
                            stroke-linejoin="round" stroke-width="2">
                            <circle cx="12" cy="12" r="3" />
                            <path
                                d="M19.4 15a1.65 1.65 0 0 0 .33 1.82l.06.06a2 2 0 0 1 0 2.83 2 2 0 0 1-2.83 0l-.06-.06a1.65 1.65 0 0 0-1.82-.33 1.65 1.65 0 0 0-1 1.51V21a2 2 0 0 1-2 2 2 2 0 0 1-2-2v-.09A1.65 1.65 0 0 0 9 19.4a1.65 1.65 0 0 0-1.82.33l-.06.06a2 2 0 0 1-2.83 0 2 2 0 0 1 0-2.83l.06-.06a1.65 1.65 0 0 0 .33-1.82 1.65 1.65 0 0 0-1.51-1H3a2 2 0 0 1-2-2 2 2 0 0 1 2-2h.09A1.65 1.65 0 0 0 4.6 9a1.65 1.65 0 0 0-.33-1.82l-.06-.06a2 2 0 0 1 0-2.83 2 2 0 0 1 2.83 0l.06.06a1.65 1.65 0 0 0 1.82.33H9a1.65 1.65 0 0 0 1-1.51V3a2 2 0 0 1 2-2 2 2 0 0 1 2 2v.09a1.65 1.65 0 0 0 1 1.51 1.65 1.65 0 0 0 1.82-.33l.06-.06a2 2 0 0 1 2.83 0 2 2 0 0 1 0 2.83l-.06.06a1.65 1.65 0 0 0-.33 1.82V9a1.65 1.65 0 0 0 1.51 1H21a2 2 0 0 1 2 2 2 2 0 0 1-2 2h-.09a1.65 1.65 0 0 0-1.51 1z" />
                        </svg>

                        <span>CONFIGURACIONES</span>
                    </div>
                </a>
            </li>

            <li class="menu {{ Request::is('users') ? 'active' : '' }}">
                <a href="{{ url('/users') }}" aria-expanded="false" class="dropdown-toggle">
                    <div class="">
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" width="24" height="24"
                            class="main-grid-item-icon" fill="none" stroke="currentColor" stroke-linecap="round"
                            stroke-linejoin="round" stroke-width="2">
                            <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2" />
                            <circle cx="12" cy="7" r="4" />
                        </svg>


                        <span>USUARIOS/ROLES</span>
                    </div>
                </a>
            </li>


            <li class="menu">
                <a href="#menuLevel1" data-bs-toggle="collapse" aria-expanded="false" class="dropdown-toggle">
                    <div class="">
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24"
                            fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                            stroke-linejoin="round" class="feather feather-list">
                            <line x1="8" y1="6" x2="21" y2="6"></line>
                            <line x1="8" y1="12" x2="21" y2="12"></line>
                            <line x1="8" y1="18" x2="21" y2="18"></line>
                            <line x1="3" y1="6" x2="3.01" y2="6"></line>
                            <line x1="3" y1="12" x2="3.01" y2="12"></line>
                            <line x1="3" y1="18" x2="3.01" y2="18"></line>
                        </svg>
                        <span>DPTOS/REPARTICIONES</span>
                    </div>
                    <div>
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24"
                            fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                            stroke-linejoin="round" class="feather feather-chevron-right">
                            <polyline points="9 18 15 12 9 6"></polyline>
                        </svg>
                    </div>
                </a>
                <ul class="collapse submenu list-unstyled" id="menuLevel1" data-bs-parent="#accordionExample">
                    @foreach ($departamentos as $dep)
                        <li>
                            <a href="#submenu{{ $dep->id }}" data-bs-toggle="collapse" aria-expanded="false"
                                class="dropdown-toggle collapsed bs-tooltip" title="{{ ucfirst($dep->name) }}">
                                {{ ucfirst($dep->name) }}
                                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                                    viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                    stroke-linecap="round" stroke-linejoin="round"
                                    class="feather feather-chevron-right float-end">
                                    <polyline points="9 18 15 12 9 6"></polyline>
                                </svg>
                            </a>

                            <ul class="collapse list-unstyled sub-submenu" id="submenu{{ $dep->id }}"
                                data-bs-parent="#menuLevel1">
                                <li><a
                                        href="{{ route('departamento.oficiales', ['departamento' => $dep->id]) }}">PERSONAL</a>
                                </li>
                                <li>
                                    <a
                                        href="{{ route('partes.buscarPorFecha', [
                                            'departamento_id' => $dep->id,
                                        ]) }}">
                                        PARTES
                                    </a>
                                </li>
                                <li>
                                    <a href="{{ route('reportes.index', ['departamento' => $dep->id]) }}">
                                        GRÁFICOS
                                    </a>
                                </li>
                            </ul>
                        </li>
                    @endforeach
                </ul>



            </li>
            <li class="menu" style="height: 50px; opacity: 0;">
                <div class="dropdown-toggle">
                </div>
            </li>
            <li class="menu" style="height: 50px; opacity: 0;">
                <div class="dropdown-toggle">
                </div>
            </li>
            <li class="menu" style="height: 50px; opacity: 0;">
                <div class="dropdown-toggle">
                </div>
            </li>
        </ul>

    </nav>

</div>
