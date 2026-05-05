<!DOCTYPE html>
<html lang="en">
<head>
    <title>@yield('title', 'Shihab Smartphone Shop')</title>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="{{ asset('CSS/hp.css') }}">
    <link rel="stylesheet" href="{{ asset('CSS/style.css') }}">
    <link rel="stylesheet" href="{{ asset('CSS/Search.css') }}">
    
    <!-- Choices.js for Premium Dropdowns -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/choices.js/public/assets/styles/choices.min.css" />
    <script src="https://cdn.jsdelivr.net/npm/choices.js/public/assets/scripts/choices.min.js"></script>

    @stack('styles')
</head>
<body class="body1">
    <div>
        <form class="headersec template frm" action="{{ route('product.search') }}" method="GET">
            <table align="center">
                <tr>
                    <td> <span><h3>Shihab Smart Phone shop </h3></span></td>
                    <td><input type="search" name="q" class="src" id="mehedi-sc" placeholder="Search...">  </td>
                    <td> <input type="submit" class="hbtn" value="Search"></td>
                    @auth
                        <td> <ul> <li><a href="{{ route('cart') }}">Cart</a></li></ul>  </td>
                        <td> <ul> <li><a href="{{ route('order.history') }}">Order History</a></li></ul>  </td>
                        @if(Auth::user()->type == 'admin')
                            <td> <ul> <li><a href="{{ route('order.admin') }}">Order By User</a></li></ul>  </td>
                        @endif
                    @else
                        <td> <ul> <li><a href="{{ route('login') }}">Sign In</a></li></ul>  </td>
                        <td> <ul> <li><a href="{{ route('register') }}">Sign Up</a></li></ul>  </td>
                    @endauth
                </tr>
            </table>
        </form>
    </div>
    
    <div class="nav"><marquee>Welcome to our Website - Author: MEHEDI HASAN SHIHAB</marquee></div>
    
    <div class="menusec template clear" id="shihab-menu">
        <tr><td> <ul>
        <td> <li><a href="{{ route('home') }}">Home</a></li> </td>
        @auth
            @if(Auth::user()->type == 'admin')
                <td> <li><a href="{{ route('product.add') }}">Add Product</a></li></td>
                <td> <li><a href="{{ route('product.update') }}">Update Product</a></li></td>
            @endif
        @endauth
        <td> <li><a href="{{ route('about') }}">About</a></li></td>
        <td> <li><a href="{{ route('support') }}">Support</a></li></td>
        @auth
            <td> <li><a href="{{ route('profile.update') }}">Update Profile</a></li></td>
            <td> <li>
                <a href="#" onclick="event.preventDefault(); document.getElementById('logout-form').submit();" style="padding-left: 57.3px; padding-right: 57.3px;">Logout</a>
                <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display: none;">
                    @csrf
                </form>
            </li></td>
        @endauth
        </ul></td></tr>
    </div>

    @if(session('success'))
        <div style="background-color: #d4edda; color: #155724; padding: 10px; margin: 10px auto; max-width: 800px; border-radius: 5px; text-align: center;">
            {{ session('success') }}
        </div>
    @endif
    @if(session('error'))
        <div style="background-color: #f8d7da; color: #721c24; padding: 10px; margin: 10px auto; max-width: 800px; border-radius: 5px; text-align: center;">
            {{ session('error') }}
        </div>
    @endif

    @yield('content')

</body>
</html>
