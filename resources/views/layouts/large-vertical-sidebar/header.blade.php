<div class="main-header">
    <div class="logo">
        <a href="/"><img src="{{asset('public/assets/images/'.$setting->logo)}}" alt=""></a>
    </div>

    <div class="menu-toggle">
        <div></div>
        <div></div>
        <div></div>
    </div>

    <div class="margin_auto"></div>

    <div class="header-part-right">
        <!-- Full screen toggle -->
        <i class="i-Full-Screen header-icon d-none d-sm-inline-block" data-fullscreen></i>
        <!-- Grid menu Dropdown -->
        
     
        <!-- User avatar dropdown -->
        <div class="dropdown">
            <div class="user col align-self-end">
                <img src="{{asset('public/assets/images/avatar/'.Auth::user()->avatar)}}" id="userDropdown" alt="" data-toggle="dropdown"
                    aria-haspopup="true" aria-expanded="false">

                <div class="dropdown-menu dropdown-menu-right" aria-labelledby="userDropdown">
                    <div class="dropdown-header">
                        <i class="i-Lock-User mr-1"></i> {{ Auth::user()->firstname }}
                    </div>
                    @if(auth()->user()->role_users_id == 1)
                    <a class="dropdown-item" href="{{route('profile.index')}}">{{ __('translate.Profile') }}</a>
                    @elseif(auth()->user()->role_users_id == 2)
                    <a class="dropdown-item" href="{{route('staff_profile')}}">{{ __('translate.Profile') }}</a>
                    @else
                    <a class="dropdown-item" href="{{route('staff_profile')}}">{{ __('translate.Profile') }}</a>
                    @endif
                    @can('settings')
                        <a class="dropdown-item" href="{{route('system_settings.index')}}">{{ __('translate.System_Settings') }}</a>
                    @endcan
                   
                    <a class="dropdown-item" href="{{ route('logout') }}"
                        onclick="event.preventDefault();
                                        document.getElementById('logout-form').submit();">
                        {{ __('Logout') }}
                    </a>

                    <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display: none;">
                        @csrf
                    </form>
                </div>
            </div>
        </div>
    </div>

</div>
<!-- header top menu end -->