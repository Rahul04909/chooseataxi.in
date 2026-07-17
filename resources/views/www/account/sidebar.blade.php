<div class="list-group">
    <a href="{{ route('www.dashboard') }}" class="list-group-item list-group-item-action active" aria-current="true">
        Dashboard
    </a>
    <a href="{{ route('www.orders.index') }}" class="list-group-item list-group-item-action" disabled>My Bookings</a>

    <a href="{{ route('www.profile') }}" class="list-group-item list-group-item-action">Edit Profile</a>
    <a href="{{ route('www.change-password') }}" class="list-group-item list-group-item-action">Change Password</a>
    <form method="POST" action="{{ route('www.logout') }}">
        @csrf
        <a href="" class="list-group-item list-group-item-action"
            onClick="event.preventDefault();
                                                this.closest('form').submit();">Logout</a>
    </form>
</div>
