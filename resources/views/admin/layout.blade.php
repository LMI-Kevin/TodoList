<!DOCTYPE html>
<html>
    <head>
        <title>@yield('title')</title>
    </head>
    <body>
        <div>
            <nav>
                <ul>
                    <li><a href="{{ route('admin_users') }}">Users</a></li>
                    <li><a href="{{ route('admin_departments') }}">Departments</a></li>
                    <li><a href="{{ route('admin_tasks') }}">Tasks</a></li>
                </ul>
                <a href="{{ route('logout') }}">Logout</a>
            </nav>
        </div>

        @yield('content')
    </body>
</html>