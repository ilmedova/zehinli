<!-- This file is used to store sidebar items, starting with Backpack\Base 0.9.0 -->
<li class="nav-item"><a class="nav-link" href="{{ backpack_url('dashboard') }}"><i class="la la-speed nav-icon"></i> {{ trans('backpack::base.dashboard') }}</a></li>

<!-- Users, Roles, Permissions -->
<li class="nav-item nav-dropdown">
    <a class="nav-link nav-dropdown-toggle" href="#"><i class="nav-icon la la-users"></i> Authentication</a>
    <ul class="nav-dropdown-items">
        <li class="nav-item"><a class="nav-link" href="{{ backpack_url('user') }}"><i class="nav-icon la la-user"></i> <span>Users</span></a></li>
        <li class="nav-item"><a class="nav-link" href="{{ backpack_url('role') }}"><i class="nav-icon la la-id-badge"></i> <span>Roles</span></a></li>
        <li class="nav-item"><a class="nav-link" href="{{ backpack_url('permission') }}"><i class="nav-icon la la-key"></i> <span>Permissions</span></a></li>
        <li class='nav-item'><a class='nav-link' href='{{ backpack_url('otp') }}'><i class='nav-icon la la-envelope'></i> Otps</a></li>
    </ul>
</li>

<!-- Onboarding -->
<li class="nav-item nav-dropdown">
    <a class="nav-link nav-dropdown-toggle" href="#"><i class="nav-icon la la-home"></i> Onboarding</a>
    <ul class="nav-dropdown-items">
        <li class="nav-item"><a class="nav-link" href="{{ backpack_url('author') }}"><i class="nav-icon la la-question"></i> Authors</a></li>
        <li class="nav-item"><a class="nav-link" href="{{ backpack_url('quote') }}"><i class="nav-icon la la-question"></i> Quotes</a></li>
    </ul>
</li>

<!-- Game -->
<li class="nav-item nav-dropdown">
    <a class="nav-link nav-dropdown-toggle" href="#"><i class="nav-icon la la-home"></i> Game</a>
    <ul class="nav-dropdown-items">
        <li class="nav-item"><a class="nav-link" href="{{ backpack_url('league') }}"><i class="nav-icon la la-star-o"></i> Leagues</a></li>
        <li class="nav-item"><a class="nav-link" href="{{ backpack_url('quiz') }}"><i class="nav-icon la la-hourglass-2"></i> Quizzes</a></li>
        <li class="nav-item"><a class="nav-link" href="{{ backpack_url('rank') }}"><i class="nav-icon la la-question"></i> Ranks</a></li>
        <li class="nav-item"><a class="nav-link" href="{{ backpack_url('prize') }}"><i class="nav-icon la la-gift"></i> Prizes</a></li>
    </ul>
</li>

<!-- Game -->
<li class="nav-item nav-dropdown">
    <a class="nav-link nav-dropdown-toggle" href="#"><i class="nav-icon la la-home"></i> Game</a>
    <ul class="nav-dropdown-items">
        <li class="nav-item"><a class="nav-link" href="{{ backpack_url('league') }}"><i class="nav-icon la la-star-o"></i> Leagues</a></li>
        <li class="nav-item"><a class="nav-link" href="{{ backpack_url('quiz') }}"><i class="nav-icon la la-hourglass-2"></i> Quizzes</a></li>
        <li class="nav-item"><a class="nav-link" href="{{ backpack_url('rank') }}"><i class="nav-icon la la-question"></i> Ranks</a></li>
        <li class="nav-item"><a class="nav-link" href="{{ backpack_url('prize') }}"><i class="nav-icon la la-gift"></i> Prizes</a></li>
    </ul>
</li>

<!-- Questions -->
<li class="nav-item nav-dropdown">
    <a class="nav-link nav-dropdown-toggle" href="#"><i class="nav-icon la la-home"></i> Questions</a>
    <ul class="nav-dropdown-items">
        <li class="nav-item"><a class="nav-link" href="{{ backpack_url('category') }}"><i class="nav-icon la la-question"></i> Categories</a></li>
        <li class="nav-item"><a class="nav-link" href="{{ backpack_url('question') }}"><i class="nav-icon la la-question"></i> Questions</a></li>
        <li class="nav-item"><a class="nav-link" href="{{ backpack_url('variant') }}"><i class="nav-icon la la-list"></i> Variants</a></li>
    </ul>
</li>

<!-- Achievements -->
<li class="nav-item nav-dropdown">
    <a class="nav-link nav-dropdown-toggle" href="#"><i class="nav-icon la la-home"></i> Achievements</a>
    <ul class="nav-dropdown-items">
        <li class="nav-item"><a class="nav-link" href="{{ backpack_url('achievement-detail') }}"><i class="nav-icon la la-question"></i> Achievements</a></li>
        <li class="nav-item"><a class="nav-link" href="{{ backpack_url('challenge') }}"><i class="nav-icon la la-question"></i> Challenges</a></li>
    </ul>
</li>

<li class='nav-item'><a class='nav-link' href='{{ backpack_url('setting') }}'><i class='nav-icon la la-cog'></i> <span>Settings</span></a></li>
<li class='nav-item'><a class='nav-link' href='{{ backpack_url('log') }}'><i class='nav-icon la la-terminal'></i> Logs</a></li>




<li class="nav-item"><a class="nav-link" href="{{ backpack_url('elfinder') }}"><i class="nav-icon la la-files-o"></i> <span>{{ trans('backpack::crud.file_manager') }}</span></a></li>
<li class="nav-item"><a class="nav-link" href="{{ backpack_url('user-quiz') }}"><i class="nav-icon la la-question"></i> User quizzes</a></li>
<li class="nav-item"><a class="nav-link" href="{{ backpack_url('user-question') }}"><i class="nav-icon la la-question"></i> User questions</a></li>