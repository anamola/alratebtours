@php
    $canViewMessages = auth('admin')->user()->canView('messages');
    $canViewSettings = auth('admin')->user()->canView('settings');
    $logoUrl = asset('front/rateb/newlogo1.png');
@endphp
<nav class="header-navbar navbar-expand-md navbar navbar-with-menu navbar-without-dd-arrow fixed-top navbar-semi-light bg-info navbar-shadow">
    <div class="navbar-wrapper">
      <div class="navbar-header">
        <ul class="nav navbar-nav flex-row">
          <li class="nav-item mobile-menu d-md-none mr-auto"><a class="nav-link nav-menu-main menu-toggle hidden-xs" href="#"><i class="ft-menu font-large-1"></i></a></li>
          <li class="nav-item">
            <a class="navbar-brand" href="{{ route('admin.dashboard') }}">
              <img class="brand-logo" alt="AL-RATEB" src="{{ $logoUrl }}">
              <h3 class="brand-text"> الراتب للسياحة والسفر</h3>
            </a>
          </li>
          <li class="nav-item d-md-none">
            <a class="nav-link open-navbar-container" data-toggle="collapse" data-target="#navbar-mobile"><i class="la la-ellipsis-v"></i></a>
          </li>
        </ul>
      </div>
      <div class="navbar-container content">
        <div class="collapse navbar-collapse" id="navbar-mobile">
          <ul class="nav navbar-nav mr-auto float-left">
            <li class="nav-item d-none d-md-block"><a class="nav-link nav-menu-main menu-toggle hidden-xs" href="#"><i class="ft-menu"></i></a></li>
            <li class="nav-item d-none d-md-block"><a class="nav-link nav-link-expand" href="#"><i class="ficon ft-maximize"></i></a></li>
          </ul>
          <ul class="nav navbar-nav float-right" data-header-unread="{{ $headerUnreadMessages }}">

            {{-- الإشعارات --}}
            <li class="dropdown dropdown-notification nav-item">
              <a class="nav-link nav-link-label" href="#" id="headerNotifToggle" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                <i class="ficon ft-bell"></i>
                @if($headerUnreadMessages > 0)
                  <span class="badge badge-pill badge-danger badge-up badge-glow" id="headerNotifBadge">{{ $headerUnreadMessages }}</span>
                @else
                  <span class="badge badge-pill badge-danger badge-up badge-glow" id="headerNotifBadge" style="display:none">0</span>
                @endif
              </a>
              <ul class="dropdown-menu dropdown-menu-media dropdown-menu-right">
                <li class="dropdown-menu-header">
                  <h6 class="dropdown-header m-0"><span class="grey darken-2">الإشعارات</span></h6>
                  @if($headerUnreadMessages > 0)
                    <span class="notification-tag badge badge-danger float-right m-0" id="headerNotifTag">{{ $headerUnreadMessages }} جديد</span>
                  @else
                    <span class="notification-tag badge badge-danger float-right m-0" id="headerNotifTag" style="display:none">0 جديد</span>
                  @endif
                </li>
                <li class="scrollable-container media-list w-100">
                  <div id="headerNotificationsList">
                  @forelse($headerNotifications as $notification)
                    <a class="header-notif-item" href="{{ $notification['url'] }}">
                      <div class="media">
                        <div class="media-left align-self-center">
                          <span class="avatar-icon bg-notif"><i class="ft-bell"></i></span>
                        </div>
                        <div class="media-body">
                          <h6 class="media-heading">{{ $notification['title'] }}</h6>
                          <p class="notification-text font-small-3 text-muted">{{ $notification['body'] }}</p>
                          <small><time class="media-meta text-muted">{{ $notification['time']->diffForHumans() }}</time></small>
                        </div>
                      </div>
                    </a>
                  @empty
                    <div class="header-notif-empty">لا توجد إشعارات جديدة</div>
                  @endforelse
                  </div>
                </li>
                @if($canViewMessages)
                  <li class="dropdown-menu-footer">
                    <a class="dropdown-item text-muted text-center" href="{{ route('admin.messages.index') }}">عرض كل الإشعارات</a>
                  </li>
                @endif
              </ul>
            </li>

            {{-- الرسائل --}}
            @if($canViewMessages)
            <li class="dropdown dropdown-notification nav-item">
              <a class="nav-link nav-link-label" href="#" id="headerMailToggle" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                <i class="ficon ft-mail"></i>
                @if($headerUnreadMessages > 0)
                  <span class="badge badge-pill badge-warning badge-up badge-glow" id="headerMailBadge">{{ $headerUnreadMessages }}</span>
                @else
                  <span class="badge badge-pill badge-warning badge-up badge-glow" id="headerMailBadge" style="display:none">0</span>
                @endif
              </a>
              <ul class="dropdown-menu dropdown-menu-media dropdown-menu-right">
                <li class="dropdown-menu-header">
                  <h6 class="dropdown-header m-0"><span class="grey darken-2">الرسائل</span></h6>
                  @if($headerUnreadMessages > 0)
                    <span class="notification-tag badge badge-warning float-right m-0" id="headerMailTag">{{ $headerUnreadMessages }} جديد</span>
                  @else
                    <span class="notification-tag badge badge-warning float-right m-0" id="headerMailTag" style="display:none">0 جديد</span>
                  @endif
                </li>
                <li class="scrollable-container media-list w-100">
                  <div id="headerMessagesList">
                  @forelse($headerLatestMessages as $message)
                    <a class="header-msg-item @if(!$message->is_read) unread @endif" href="{{ route('admin.messages.show', $message) }}">
                      <div class="media">
                        <div class="media-left">
                          <span class="avatar avatar-sm @if($message->is_read) avatar-online @else avatar-busy @endif rounded-circle">
                            <img src="{{ $logoUrl }}" alt="{{ $message->name }}"><i></i>
                          </span>
                        </div>
                        <div class="media-body">
                          <h6 class="media-heading">{{ $message->name }}</h6>
                          <p class="notification-text font-small-3 text-muted">{{ \Illuminate\Support\Str::limit($message->subject ?: $message->message, 70) }}</p>
                          <small><time class="media-meta text-muted">{{ $message->created_at->diffForHumans() }}</time></small>
                        </div>
                      </div>
                    </a>
                  @empty
                    <div class="header-msg-empty">لا توجد رسائل بعد</div>
                  @endforelse
                  </div>
                </li>
                <li class="dropdown-menu-footer">
                  <a class="dropdown-item text-muted text-center" href="{{ route('admin.messages.index') }}">عرض كل الرسائل</a>
                </li>
              </ul>
            </li>
            @endif

            {{-- حساب المستخدم --}}
            <li class="dropdown dropdown-user nav-item">
              <a class="dropdown-toggle nav-link dropdown-user-link" href="#" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                <span class="mr-1">مرحباً،
                  <span class="user-name text-bold-700">{{ auth('admin')->user()->name }}</span>
                  <small class="d-block text-white user-role-label">{{ auth('admin')->user()->roleLabel() }}</small>
                </span>
                <span class="avatar avatar-online">
                  <img src="{{ $logoUrl }}" alt="{{ auth('admin')->user()->name }}"><i></i>
                </span>
              </a>
              <div class="dropdown-menu dropdown-menu-right">
                <div class="dropdown-item-text pb-0">
                  <strong>{{ auth('admin')->user()->name }}</strong>
                  <small class="d-block text-muted">{{ auth('admin')->user()->email }}</small>
                </div>
                <div class="dropdown-divider"></div>
                <a class="dropdown-item" href="{{ route('admin.profile.edit') }}">
                  <i class="ft-user"></i> إعدادات الحساب
                </a>
                <a class="dropdown-item" href="{{ route('admin.dashboard') }}">
                  <i class="ft-home"></i> لوحة التحكم
                </a>
                @if($canViewSettings)
                  <a class="dropdown-item" href="{{ route('admin.settings.contact') }}">
                    <i class="ft-settings"></i> إعدادات الموقع
                  </a>
                @endif
                <a class="dropdown-item" href="{{ url('/ar') }}" target="_blank" rel="noopener">
                  <i class="ft-globe"></i> زيارة الموقع
                </a>
                <div class="dropdown-divider"></div>
                <a class="dropdown-item" href="{{ route('admin.logout') }}"
                   onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                  <i class="ft-power"></i> تسجيل الخروج
                </a>
                <form id="logout-form" action="{{ route('admin.logout') }}" method="POST" class="d-none">
                  @csrf
                </form>
              </div>
            </li>

          </ul>
        </div>
      </div>
    </div>
  </nav>
