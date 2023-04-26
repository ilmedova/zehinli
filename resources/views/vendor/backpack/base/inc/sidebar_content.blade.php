<!-- This file is used to store sidebar items, starting with Backpack\Base 0.9.0 -->
<li class="nav-item"><a class="nav-link" href="{{ backpack_url('dashboard') }}"><i class="la la-home nav-icon"></i> {{ trans('backpack::base.dashboard') }}</a></li>

<!-- Users, Roles, Permissions -->
<li class="nav-item nav-dropdown">
    <a class="nav-link nav-dropdown-toggle" href="#"><i class="nav-icon la la-users"></i> Ulanyjylar</a>
    <ul class="nav-dropdown-items">
        <li class="nav-item"><a class="nav-link" href="{{ backpack_url('user') }}"><i class="nav-icon la la-user"></i> <span>Users</span></a></li>
        <li class="nav-item"><a class="nav-link" href="{{ backpack_url('role') }}"><i class="nav-icon la la-id-badge"></i> <span>Roles</span></a></li>
        <li class="nav-item"><a class="nav-link" href="{{ backpack_url('permission') }}"><i class="nav-icon la la-key"></i> <span>Permissions</span></a></li>
        <li class='nav-item'><a class='nav-link' href='{{ backpack_url('otp') }}'><i class='nav-icon la la-envelope'></i> Otps</a></li>
    </ul>
</li>

<!-- Onboarding -->
<li class="nav-item nav-dropdown">
    <a class="nav-link nav-dropdown-toggle" href="#"><i class="nav-icon la la-home"></i> Citatalar</a>
    <ul class="nav-dropdown-items">
        <li class="nav-item"><a class="nav-link" href="{{ backpack_url('author') }}"><i class="nav-icon la la-user-edit"></i> Authors</a></li>
        <li class="nav-item"><a class="nav-link" href="{{ backpack_url('quote') }}"><i class="nav-icon la la-quote-left"></i> Quotes</a></li>
    </ul>
</li>

<!-- Questions -->
<li class="nav-item nav-dropdown">
    <a class="nav-link nav-dropdown-toggle" href="#"><i class="nav-icon la la-question"></i> XP Soraglar</a>
    <ul class="nav-dropdown-items">
        <li class="nav-item"><a class="nav-link" href="{{ backpack_url('category') }}"><i class="nav-icon la la-border-all"></i> Categories</a></li>
        <li class="nav-item"><a class="nav-link" href="{{ backpack_url('question') }}"><i class="nav-icon la la-question"></i> Questions</a></li>
        {{-- <li class="nav-item"><a class="nav-link" href="{{ backpack_url('variant') }}"><i class="nav-icon la la-list"></i> Variants</a></li> --}}
    </ul>
</li>

<!-- Game -->
<li class="nav-item nav-dropdown">
    <a class="nav-link nav-dropdown-toggle" href="#"><i class="nav-icon la la-gamepad"></i> Oyun</a>
    <ul class="nav-dropdown-items">
        <li class="nav-item"><a class="nav-link" href="{{ backpack_url('league') }}"><i class="nav-icon la la-star-o"></i> Leagues</a></li>
        <li class="nav-item"><a class="nav-link" href="{{ backpack_url('rank') }}"><i class="nav-icon la la-question"></i> Ranks</a></li>
        <li class="nav-item"><a class="nav-link" href="{{ backpack_url('prize') }}"><i class="nav-icon la la-gift"></i> Prizes</a></li>
        <li class="nav-item"><a class="nav-link" href="{{ backpack_url('quiz') }}"><i class="nav-icon la la-hourglass-2"></i> Quizzes</a></li>
        <li class="nav-item"><a class="nav-link" href="{{ backpack_url('quiz-coin') }}"><i class="nav-icon la la-question"></i> Quiz coins</a></li>
    </ul>
</li>

<!-- Results -->
<li class="nav-item nav-dropdown">
    <a class="nav-link nav-dropdown-toggle" href="#"><i class="nav-icon la la-users"></i> Gatnashyk</a>
    <ul class="nav-dropdown-items">
        <li class="nav-item"><a class="nav-link" href="{{ backpack_url('achievement-progress') }}"><i class="nav-icon la la-star"></i> Achievements</a></li>
        <li class='nav-item'><a class='nav-link' href='{{ backpack_url('billing') }}'><i class='nav-icon la la-question'></i> Bills</a></li>
        <li class="nav-item"><a class="nav-link" href="{{ backpack_url('user-quiz') }}"><i class="nav-icon la la-clipboard"></i> Quiz results</a></li>
        <li class="nav-item"><a class="nav-link" href="{{ backpack_url('win') }}"><i class="nav-icon la la-question"></i> Wins</a></li>
        {{-- <li class="nav-item"><a class="nav-link" href="{{ backpack_url('user-question') }}"><i class="nav-icon la la-question"></i> User questions</a></li> --}}
    </ul>
</li>
<!--Coins -->
<li class="nav-item nav-dropdown">
    <a class="nav-link nav-dropdown-toggle" href="#"><i class="nav-icon la la-coins"></i>Coins</a>
    <ul class="nav-dropdown-items">
        <li class="nav-item"><a class="nav-link" href="{{ backpack_url('coin-cost') }}"><i class="nav-icon la la-coins"></i> Coin costs</a></li>
        <li class="nav-item"><a class="nav-link" href="{{ backpack_url('coin-transaction') }}"><i class="nav-icon la la-money-check"></i> Coin transactions</a></li>
    </ul>
</li>
<!-- Books -->
<li class="nav-item nav-dropdown">
    <a class="nav-link nav-dropdown-toggle" href="#"><i class="nav-icon la la-book"></i> Kitaplar</a>
    <ul class="nav-dropdown-items">
        <li class="nav-item"><a class="nav-link" href="{{ backpack_url('bookcategory') }}"><i class="nav-icon la la-book"></i>Book Categories</a></li>
        <li class="nav-item"><a class="nav-link" href="{{ backpack_url('book') }}"><i class="nav-icon la la-book"></i> Books</a></li>
    </ul>
</li>

<!-- Achievements -->
<li class="nav-item nav-dropdown">
    <a class="nav-link nav-dropdown-toggle" href="#"><i class="nav-icon la la-grin-stars"></i> Gazanchlar</a>
    <ul class="nav-dropdown-items">
        <li class="nav-item"><a class="nav-link" href="{{ backpack_url('achievement-type') }}"><i class="nav-icon la la-ribbon"></i> Achievement types</a></li>
        <li class="nav-item"><a class="nav-link" href="{{ backpack_url('achievement-detail') }}"><i class="nav-icon la la-certificate"></i> Achievements</a></li>
        <li class="nav-item"><a class="nav-link" href="{{ backpack_url('challenge') }}"><i class="nav-icon la la-bullhorn"></i> Challenges</a></li>
    </ul>
</li>


<!-- Advanced Features -->
<li class="nav-item nav-dropdown">
    <a class="nav-link nav-dropdown-toggle" href="#"><i class="nav-icon la la-cog"></i> Programma</a>
    <ul class="nav-dropdown-items">
        <li class='nav-item'><a class='nav-link' href='{{ backpack_url('setting') }}'><i class='nav-icon la la-cog'></i> <span>Settings</span></a></li>
        <li class='nav-item'><a class='nav-link' href='{{ backpack_url('log') }}'><i class='nav-icon la la-terminal'></i> Logs</a></li>
        <li class='nav-item'><a class='nav-link' href='{{ backpack_url('backup') }}'><i class='nav-icon la la-hdd-o'></i> Backups</a></li>
        <li class='nav-item'><a class='nav-link' href='{{ backpack_url('elfinder') }}'><i class='nav-icon la la-files-o'></i> File manager</a></li>
        <li class="nav-item"><a class="nav-link" href="{{ backpack_url('notification') }}"><i class="nav-icon la la-envelope"></i> Notifications</a></li>
        <li class='nav-item'><a class='nav-link' href='{{ backpack_url('log-user') }}'><i class='nav-icon la la-history'></i> Log User Activity</a></li>
        <li class="nav-item"><a class="nav-link" href="{{ backpack_url('version') }}"><i class="nav-icon la la-info"></i> Versions</a></li>
    </ul>
</li>


{{--
<li class="nav-item"><a class="nav-link" href="{{ backpack_url('user-notification') }}"><i class="nav-icon la la-question"></i> User notifications</a></li>
--}}
<!-- Additinal Features -->
<li class="nav-item nav-dropdown">
    <a class="nav-link nav-dropdown-toggle" href="#"><i class="nav-icon la la-globe"></i>Goşmaça</a>
    <ul class="nav-dropdown-items">
        <li class="nav-item"><a class="nav-link" href="{{ backpack_url('faq') }}"><i class="nav-icon la la-question"></i> Faqs</a></li>
        <li class="nav-item"><a class="nav-link" href="{{ backpack_url('advertisement') }}"><i class="nav-icon la la-bullhorn"></i> Mahabat</a></li>
        <li class="nav-item"><a class="nav-link" href="{{ backpack_url('news') }}"><i class="nav-icon la la-bullhorn"></i> Täzelikler</a></li>
        <li class="nav-item"><a class="nav-link" href="{{ backpack_url('city') }}"><i class="nav-icon la la-city"></i> Şäherler</a></li>
    </ul>
</li>

<li class="nav-item"><a class="nav-link" href="{{ backpack_url('support') }}"><i class="nav-icon la la-question"></i> Sorag-jogap</a></li>
<li class="nav-item"><a class="nav-link" href="{{ backpack_url('pricing') }}"><i class="nav-icon la la-question"></i> Tarif planlar</a></li>
<li class="nav-item"><a class="nav-link" href="{{ backpack_url('user-pricing') }}"><i class="nav-icon la la-question"></i> Ulanyjylaryn tarifleri</a></li>



<li class="nav-item"><a class="nav-link" href="{{ backpack_url('quiz-setting') }}"><i class="nav-icon la la-question"></i> Quiz settings</a></li>
<li class="nav-item"><a class="nav-link" href="{{ backpack_url('bonus') }}"><i class="nav-icon la la-question"></i> Bonuses</a></li>
<li class="nav-item"><a class="nav-link" href="{{ backpack_url('user-specialist') }}"><i class="nav-icon la la-question"></i> User specialists</a></li>
<li class="nav-item"><a class="nav-link" href="{{ backpack_url('user-specialist-question') }}"><i class="nav-icon la la-question"></i> User specialist questions</a></li>

<li class="nav-item"><a class="nav-link" href="{{ backpack_url('category-event') }}"><i class="nav-icon la la-question"></i> Category events</a></li>
<li class="nav-item"><a class="nav-link" href="{{ backpack_url('category-event-bonus') }}"><i class="nav-icon la la-question"></i> Category event bonuses</a></li>
<li class="nav-item"><a class="nav-link" href="{{ backpack_url('user-mission') }}"><i class="nav-icon la la-question"></i> User missions</a></li>
<li class="nav-item"><a class="nav-link" href="{{ backpack_url('user-mission-question') }}"><i class="nav-icon la la-question"></i> User mission questions</a></li>