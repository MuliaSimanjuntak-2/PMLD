Admin Dashboard - {{ Auth::user()->name }}<h1>Admin Dashboard</h1><!DOCTYPE html>@extends('layouts.app')<!DOCTYPE html><!DOCTYPE html><!DOCTYPE html><!DOCTYPE html><!DOCTYPE html><!DOCTYPE html><!DOCTYPE html><!DOCTYPE html><!DOCTYPE html>



Stats:<p>Welcome {{ Auth::user()->name }}</p>

- Total Requests: {{ $stats['total_requests'] ?? 0 }}

- Total Users: {{ $stats['total_users'] ?? 0 }}<html lang="en">

- Pending: {{ $stats['pending_requests'] ?? 0 }}

- Completed: {{ $stats['completed_requests'] ?? 0 }}@if(isset($stats))



@if(isset($recent_requests) && count($recent_requests) > 0)    <div><head>

Recent Requests:

@foreach($recent_requests as $request)        <h2>Statistics</h2>

- #{{ $request->id }}: {{ $request->target_url ?? 'N/A' }} by {{ $request->user->name ?? 'Unknown' }}

@endforeach        <p>Total Requests: {{ $stats['total_requests'] ?? 0 }}</p>    <meta charset="UTF-8">

@else

No recent requests found.        <p>Total Users: {{ $stats['total_users'] ?? 0 }}</p>

@endif

        <p>Pending Requests: {{ $stats['pending_requests'] ?? 0 }}</p>    <meta name="viewport" content="width=device-width, initial-scale=1.0">@section('title', 'Admin Dashboard')<html lang="en">

Actions:

<a href="{{ route('pentest.index') }}">All Requests</a>        <p>Completed Requests: {{ $stats['completed_requests'] ?? 0 }}</p>

<a href="{{ route('admin.users') }}">Users</a>

<a href="{{ route('welcome') }}">Home</a>    </div>    <meta name="csrf-token" content="{{ csrf_token() }}">



<form method="POST" action="{{ route('logout') }}">@csrf<button>Logout</button></form>@endif

    <title>Admin Dashboard - AutoPentest</title>

@if(isset($recent_requests) && $recent_requests->count() > 0)

    <div>    <style>

        <h2>Recent Requests</h2>

        @foreach($recent_requests as $request)        body { @section('content')<head><html lang="en">

            <div>

                <p>ID: {{ $request->id }} | URL: {{ $request->target_url ?? 'N/A' }} | User: {{ $request->user->name ?? 'Unknown' }}</p>            font-family: Arial, sans-serif; 

            </div>

        @endforeach            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); <div class="min-h-screen bg-gradient-to-br from-indigo-900 via-purple-900 to-pink-900">

    </div>

@else            min-height: 100vh; 

    <p>No recent requests found.</p>

@endif            color: white;     <div class="container mx-auto px-4 py-8">    <meta charset="UTF-8">



<div>            margin: 0; 

    <a href="{{ route('pentest.index') }}">View All Requests</a> | 

    <a href="{{ route('admin.users') }}">Manage Users</a> |             padding: 20px;         <!-- Header -->

    <a href="{{ route('welcome') }}">Back to Home</a>

</div>        }



<form method="POST" action="{{ route('logout') }}">        .container {         <div class="bg-white/10 backdrop-blur-lg rounded-2xl p-6 mb-8 border border-white/20">    <meta name="viewport" content="width=device-width, initial-scale=1.0"><head><html lang="en">

    @csrf

    <button type="submit">Logout</button>            max-width: 1200px; 

</form>
            margin: 0 auto;             <div class="flex justify-between items-center">

        }

        .header {                 <h1 class="text-4xl font-bold text-white">🛡️ Admin Dashboard</h1>    <meta name="csrf-token" content="{{ csrf_token() }}">

            background: rgba(255,255,255,0.1); 

            padding: 30px;                 <div class="flex items-center space-x-4">

            border-radius: 10px; 

            margin-bottom: 20px;                     <span class="text-white">{{ Auth::user()->name }} - Administrator</span>    <title>Admin Dashboard - AutoPentest</title>    <meta charset="UTF-8">

            display: flex; 

            justify-content: space-between;                     <form method="POST" action="{{ route('logout') }}" class="inline">

            align-items: center; 

        }                        @csrf    <style>

        .stats { 

            display: grid;                         <button type="submit" class="bg-red-500/20 hover:bg-red-500/30 text-white px-4 py-2 rounded-lg border border-red-500/30">

            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); 

            gap: 20px;                             Logout        body { font-family: Arial, sans-serif; background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); min-height: 100vh; color: white; margin: 0; padding: 20px; }    <meta name="viewport" content="width=device-width, initial-scale=1.0"><head><html lang="en">

            margin-bottom: 30px; 

        }                        </button>

        .stat-card { 

            background: rgba(255,255,255,0.1);                     </form>        .container { max-width: 1200px; margin: 0 auto; }

            padding: 30px; 

            border-radius: 10px;                 </div>

            text-align: center; 

        }            </div>        .header { background: rgba(255,255,255,0.1); padding: 30px; border-radius: 10px; margin-bottom: 20px; display: flex; justify-content: space-between; align-items: center; }    <meta name="csrf-token" content="{{ csrf_token() }}">

        .stat-number { 

            font-size: 48px;         </div>

            font-weight: bold; 

            margin-bottom: 10px;         .stats { display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 20px; margin-bottom: 30px; }

        }

        .content {         <!-- Stats Grid -->

            background: rgba(255,255,255,0.1); 

            padding: 30px;         <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">        .stat-card { background: rgba(255,255,255,0.1); padding: 30px; border-radius: 10px; text-align: center; }    <title>Admin Dashboard - AutoPentest</title>    <meta charset="UTF-8">

            border-radius: 10px; 

        }            <div class="bg-white/10 backdrop-blur-lg rounded-xl p-6 border border-white/20">

        .btn { 

            display: inline-block;                 <div class="text-center">        .stat-number { font-size: 48px; font-weight: bold; margin-bottom: 10px; }

            padding: 10px 20px; 

            background: rgba(255,255,255,0.2);                     <div class="text-4xl font-bold text-white mb-2">{{ $stats['total_requests'] ?? 0 }}</div>

            color: white; 

            text-decoration: none;                     <div class="text-white/80">Total Requests</div>        .content { background: rgba(255,255,255,0.1); padding: 30px; border-radius: 10px; }    <style>

            border-radius: 5px; 

            margin: 5px;                 </div>

            border: 1px solid rgba(255,255,255,0.3); 

        }            </div>        .btn { display: inline-block; padding: 10px 20px; background: rgba(255,255,255,0.2); color: white; text-decoration: none; border-radius: 5px; margin: 5px; border: 1px solid rgba(255,255,255,0.3); }

        .btn:hover { 

            background: rgba(255,255,255,0.3);             <div class="bg-white/10 backdrop-blur-lg rounded-xl p-6 border border-white/20">

        }

        table {                 <div class="text-center">        .btn:hover { background: rgba(255,255,255,0.3); }        body {    <meta name="viewport" content="width=device-width, initial-scale=1.0"><head><html lang="en">

            width: 100%; 

            border-collapse: collapse;                     <div class="text-4xl font-bold text-white mb-2">{{ $stats['total_users'] ?? 0 }}</div>

            margin-top: 20px; 

        }                    <div class="text-white/80">Total Users</div>        table { width: 100%; border-collapse: collapse; margin-top: 20px; }

        th, td { 

            padding: 12px;                 </div>

            text-align: left; 

            border-bottom: 1px solid rgba(255,255,255,0.2);             </div>        th, td { padding: 12px; text-align: left; border-bottom: 1px solid rgba(255,255,255,0.2); }            font-family: Arial, sans-serif;

        }

        th {             <div class="bg-white/10 backdrop-blur-lg rounded-xl p-6 border border-white/20">

            background: rgba(255,255,255,0.1); 

        }                <div class="text-center">        th { background: rgba(255,255,255,0.1); }

    </style>

</head>                    <div class="text-4xl font-bold text-white mb-2">{{ $stats['pending_requests'] ?? 0 }}</div>

<body>

    <div class="container">                    <div class="text-white/80">Pending Requests</div>    </style>            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);    <meta name="csrf-token" content="{{ csrf_token() }}">

        <div class="header">

            <h1>🛡️ Admin Dashboard</h1>                </div>

            <div>

                <strong>{{ Auth::user()->name }}</strong> - Administrator            </div></head>

                <form method="POST" action="{{ route('logout') }}" style="display: inline; margin-left: 20px;">

                    @csrf            <div class="bg-white/10 backdrop-blur-lg rounded-xl p-6 border border-white/20">

                    <button type="submit" class="btn">Logout</button>

                </form>                <div class="text-center"><body>            min-height: 100vh;

            </div>

        </div>                    <div class="text-4xl font-bold text-white mb-2">{{ $stats['completed_requests'] ?? 0 }}</div>



        <div class="stats">                    <div class="text-white/80">Completed Tests</div>    <div class="container">

            <div class="stat-card">

                <div class="stat-number">{{ $stats['total_requests'] ?? 0 }}</div>                </div>

                <div>Total Requests</div>

            </div>            </div>        <div class="header">            color: white;    <title>Admin Dashboard - AutoPentest</title>    <meta charset="UTF-8">

            <div class="stat-card">

                <div class="stat-number">{{ $stats['total_users'] ?? 0 }}</div>        </div>

                <div>Total Users</div>

            </div>            <h1>🛡️ Admin Dashboard</h1>

            <div class="stat-card">

                <div class="stat-number">{{ $stats['pending_requests'] ?? 0 }}</div>        <!-- Recent Requests -->

                <div>Pending Requests</div>

            </div>        <div class="bg-white/10 backdrop-blur-lg rounded-2xl p-6 mb-8 border border-white/20">            <div>            margin: 0;

            <div class="stat-card">

                <div class="stat-number">{{ $stats['completed_requests'] ?? 0 }}</div>            <h2 class="text-2xl font-bold text-white mb-6">Recent Pentest Requests</h2>

                <div>Completed Tests</div>

            </div>                            <strong>{{ Auth::user()->name }}</strong> - Administrator

        </div>

            @if(isset($recent_requests) && $recent_requests->count() > 0)

        <div class="content">

            <h2>Recent Pentest Requests</h2>                <div class="overflow-x-auto">                <form method="POST" action="{{ route('logout') }}" style="display: inline; margin-left: 20px;">            padding: 20px;    <script src="https://unpkg.com/alpinejs@3.x.x/dist/cdn.min.js" defer></script>

            

            @if(isset($recent_requests) && $recent_requests->count() > 0)                    <table class="w-full text-white">

                <table>

                    <thead>                        <thead>                    @csrf

                        <tr>

                            <th>ID</th>                            <tr class="border-b border-white/20">

                            <th>Target URL</th>

                            <th>User</th>                                <th class="text-left py-3 px-4">ID</th>                    <button type="submit" class="btn">Logout</button>        }

                            <th>Status</th>

                            <th>Created</th>                                <th class="text-left py-3 px-4">Target URL</th>

                            <th>Actions</th>

                        </tr>                                <th class="text-left py-3 px-4">User</th>                </form>

                    </thead>

                    <tbody>                                <th class="text-left py-3 px-4">Status</th>

                        @foreach($recent_requests as $request)

                            <tr>                                <th class="text-left py-3 px-4">Created</th>            </div>        .container {    <style>    <meta name="viewport" content="width=device-width, initial-scale=1.0"><head><html lang="en">

                                <td>#{{ $request->id }}</td>

                                <td>{{ $request->target_url ?? 'N/A' }}</td>                                <th class="text-left py-3 px-4">Actions</th>

                                <td>{{ $request->user->name ?? 'Unknown' }}</td>

                                <td>{{ ucfirst($request->status ?? 'pending') }}</td>                            </tr>        </div>

                                <td>{{ $request->created_at ? $request->created_at->format('M d, Y') : 'Unknown' }}</td>

                                <td>                        </thead>

                                    <a href="{{ route('pentest.show', $request->id) }}" class="btn">View</a>

                                    <form method="POST" action="{{ route('pentest.destroy', $request->id) }}" style="display: inline;">                        <tbody>            max-width: 1200px;

                                        @csrf

                                        @method('DELETE')                            @foreach($recent_requests as $request)

                                        <button type="submit" class="btn" onclick="return confirm('Are you sure?')">Delete</button>

                                    </form>                                <tr class="border-b border-white/10 hover:bg-white/5">        <div class="stats">

                                </td>

                            </tr>                                    <td class="py-3 px-4">#{{ $request->id }}</td>

                        @endforeach

                    </tbody>                                    <td class="py-3 px-4">{{ $request->target_url ?? 'N/A' }}</td>            <div class="stat-card">            margin: 0 auto;        * {

                </table>

            @else                                    <td class="py-3 px-4">{{ $request->user->name ?? 'Unknown' }}</td>

                <div style="text-align: center; padding: 40px;">

                    <p>No recent requests found.</p>                                    <td class="py-3 px-4">                <div class="stat-number">{{ $stats['total_requests'] ?? 0 }}</div>

                </div>

            @endif                                        <span class="px-2 py-1 rounded-full text-xs bg-blue-500/20 text-blue-300">

        </div>

                                            {{ ucfirst($request->status ?? 'pending') }}                <div>Total Requests</div>        }

        <div class="content" style="margin-top: 20px;">

            <h2>Quick Actions</h2>                                        </span>

            <a href="{{ route('pentest.index') }}" class="btn">View All Requests</a>

            <a href="{{ route('admin.users') }}" class="btn">Manage Users</a>                                    </td>            </div>

            <a href="{{ route('welcome') }}" class="btn">Back to Home</a>

        </div>                                    <td class="py-3 px-4">{{ $request->created_at ? $request->created_at->format('M d, Y') : 'Unknown' }}</td>

    </div>

</body>                                    <td class="py-3 px-4">            <div class="stat-card">        .header {            margin: 0;    <title>Admin Dashboard - AutoPentest</title>

</html>
                                        <div class="flex space-x-2">

                                            <a href="{{ route('pentest.show', $request->id) }}" class="bg-blue-500/20 hover:bg-blue-500/30 text-blue-300 px-3 py-1 rounded text-sm">View</a>                <div class="stat-number">{{ $stats['total_users'] ?? 0 }}</div>

                                            <form method="POST" action="{{ route('pentest.destroy', $request->id) }}" class="inline">

                                                @csrf                <div>Total Users</div>            background: rgba(255,255,255,0.1);

                                                @method('DELETE')

                                                <button type="submit" class="bg-red-500/20 hover:bg-red-500/30 text-red-300 px-3 py-1 rounded text-sm" onclick="return confirm('Are you sure?')">Delete</button>            </div>

                                            </form>

                                        </div>            <div class="stat-card">            padding: 30px;            padding: 0;

                                    </td>

                                </tr>                <div class="stat-number">{{ $stats['pending_requests'] ?? 0 }}</div>

                            @endforeach

                        </tbody>                <div>Pending Requests</div>            border-radius: 10px;

                    </table>

                </div>            </div>

            @else

                <div class="text-center py-8">            <div class="stat-card">            margin-bottom: 20px;            box-sizing: border-box;    <style>    <meta charset="UTF-8">

                    <p class="text-white/80">No recent requests found.</p>

                </div>                <div class="stat-number">{{ $stats['completed_requests'] ?? 0 }}</div>

            @endif

        </div>                <div>Completed Tests</div>            display: flex;



        <!-- Quick Actions -->            </div>

        <div class="bg-white/10 backdrop-blur-lg rounded-2xl p-6 border border-white/20">

            <h2 class="text-2xl font-bold text-white mb-6">Quick Actions</h2>        </div>            justify-content: space-between;        }

            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">

                <a href="{{ route('pentest.index') }}" class="bg-blue-500/20 hover:bg-blue-500/30 text-white p-4 rounded-lg border border-blue-500/30 text-center">

                    <div class="text-xl mb-2">🔍</div>

                    <div>View All Requests</div>        <div class="content">            align-items: center;

                </a>

                <a href="{{ route('admin.users') }}" class="bg-green-500/20 hover:bg-green-500/30 text-white p-4 rounded-lg border border-green-500/30 text-center">            <h2>Recent Pentest Requests</h2>

                    <div class="text-xl mb-2">👥</div>

                    <div>Manage Users</div>                    }        * {

                </a>

                <a href="{{ route('welcome') }}" class="bg-purple-500/20 hover:bg-purple-500/30 text-white p-4 rounded-lg border border-purple-500/30 text-center">            @if(isset($recent_requests) && $recent_requests->count() > 0)

                    <div class="text-xl mb-2">🏠</div>

                    <div>Back to Home</div>                <table>        .stats {

                </a>

            </div>                    <thead>

        </div>

    </div>                        <tr>            display: grid;        body {

</div>

@endsection                            <th>ID</th>

                            <th>Target URL</th>            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));

                            <th>User</th>

                            <th>Status</th>            gap: 20px;            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;            margin: 0;    <meta name="viewport" content="width=device-width, initial-scale=1.0"><head><html lang="en">

                            <th>Created</th>

                            <th>Actions</th>            margin-bottom: 30px;

                        </tr>

                    </thead>        }            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);

                    <tbody>

                        @foreach($recent_requests as $request)        .stat-card {

                            <tr>

                                <td>#{{ $request->id }}</td>            background: rgba(255,255,255,0.1);            min-height: 100vh;            padding: 0;

                                <td>{{ $request->target_url ?? 'N/A' }}</td>

                                <td>{{ $request->user->name ?? 'Unknown' }}</td>            padding: 30px;

                                <td>{{ ucfirst($request->status ?? 'pending') }}</td>

                                <td>{{ $request->created_at ? $request->created_at->format('M d, Y') : 'Unknown' }}</td>            border-radius: 10px;            color: white;

                                <td>

                                    <a href="{{ route('pentest.show', $request->id) }}" class="btn">View</a>            text-align: center;

                                    <form method="POST" action="{{ route('pentest.destroy', $request->id) }}" style="display: inline;">

                                        @csrf        }        }            box-sizing: border-box;    <meta name="csrf-token" content="{{ csrf_token() }}">

                                        @method('DELETE')

                                        <button type="submit" class="btn" onclick="return confirm('Are you sure?')">Delete</button>        .stat-number {

                                    </form>

                                </td>            font-size: 48px;

                            </tr>

                        @endforeach            font-weight: bold;

                    </tbody>

                </table>            margin-bottom: 10px;        .container {        }

            @else

                <p>No recent requests found.</p>        }

            @endif

        </div>        .content {            max-width: 1200px;



        <div class="content" style="margin-top: 20px;">            background: rgba(255,255,255,0.1);

            <h2>Quick Actions</h2>

            <a href="{{ route('pentest.index') }}" class="btn">View All Requests</a>            padding: 30px;            margin: 0 auto;    <title>Admin Dashboard - AutoPentest</title>    <meta charset="UTF-8">

            <a href="{{ route('admin.users') }}" class="btn">Manage Users</a>

            <a href="{{ route('welcome') }}" class="btn">Back to Home</a>            border-radius: 10px;

        </div>

    </div>        }            padding: 20px;

</body>

</html>        .btn {

            display: inline-block;        }        body {

            padding: 10px 20px;

            background: rgba(255,255,255,0.2);

            color: white;

            text-decoration: none;        /* Header */            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;    <script src="https://unpkg.com/alpinejs@3.x.x/dist/cdn.min.js" defer></script>

            border-radius: 5px;

            margin: 5px;        .header {

            border: 1px solid rgba(255,255,255,0.3);

        }            background: rgba(255, 255, 255, 0.1);            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);

        .btn:hover {

            background: rgba(255,255,255,0.3);            backdrop-filter: blur(10px);

        }

        table {            border-radius: 20px;            min-height: 100vh;        <meta name="viewport" content="width=device-width, initial-scale=1.0"><head><html lang="en"><html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

            width: 100%;

            border-collapse: collapse;            padding: 30px;

            margin-top: 20px;

        }            margin-bottom: 30px;            color: white;

        th, td {

            padding: 12px;            border: 1px solid rgba(255, 255, 255, 0.2);

            text-align: left;

            border-bottom: 1px solid rgba(255,255,255,0.2);        }        }    <style>

        }

        th {

            background: rgba(255,255,255,0.1);

        }        .header-content {

    </style>

</head>            display: flex;

<body>

    <div class="container">            justify-content: space-between;        .container {        * {    <meta name="csrf-token" content="{{ csrf_token() }}">

        <div class="header">

            <h1>🛡️ Admin Dashboard</h1>            align-items: center;

            <div>

                <strong>{{ Auth::user()->name }}</strong> - Administrator        }            max-width: 1200px;

                <form method="POST" action="{{ route('logout') }}" style="display: inline; margin-left: 20px;">

                    @csrf

                    <button type="submit" class="btn">Logout</button>

                </form>        .header h1 {            margin: 0 auto;            margin: 0;

            </div>

        </div>            font-size: 42px;



        <div class="stats">            font-weight: 800;            padding: 20px;

            <div class="stat-card">

                <div class="stat-number">{{ $stats['total_requests'] ?? 0 }}</div>            background: linear-gradient(45deg, #fff, #f0f9ff);

                <div>Total Requests</div>

            </div>            -webkit-background-clip: text;        }            padding: 0;    <title>Admin Dashboard - AutoPentest</title>    <meta charset="UTF-8">

            <div class="stat-card">

                <div class="stat-number">{{ $stats['total_users'] ?? 0 }}</div>            -webkit-text-fill-color: transparent;

                <div>Total Users</div>

            </div>        }

            <div class="stat-card">

                <div class="stat-number">{{ $stats['pending_requests'] ?? 0 }}</div>

                <div>Pending Requests</div>

            </div>        .user-info {        /* Header */            box-sizing: border-box;

            <div class="stat-card">

                <div class="stat-number">{{ $stats['completed_requests'] ?? 0 }}</div>            display: flex;

                <div>Completed Tests</div>

            </div>            align-items: center;        .header {

        </div>

            gap: 20px;

        <div class="content">

            <h2>Recent Pentest Requests</h2>        }            background: rgba(255, 255, 255, 0.1);        }    <script src="https://unpkg.com/alpinejs@3.x.x/dist/cdn.min.js" defer></script>

            

            @if(isset($recent_requests) && $recent_requests->count() > 0)

                <table>

                    <thead>        .user-avatar {            backdrop-filter: blur(10px);

                        <tr>

                            <th>ID</th>            width: 60px;

                            <th>Target URL</th>

                            <th>User</th>            height: 60px;            border-radius: 15px;

                            <th>Status</th>

                            <th>Created</th>            background: linear-gradient(45deg, #667eea, #764ba2);

                            <th>Actions</th>

                        </tr>            border-radius: 50%;            padding: 20px;

                    </thead>

                    <tbody>            display: flex;

                        @foreach($recent_requests as $request)

                            <tr>            align-items: center;            margin-bottom: 30px;        body {        <meta name="viewport" content="width=device-width, initial-scale=1.0"><head><head>

                                <td>#{{ $request->id }}</td>

                                <td>{{ $request->target_url ?? 'N/A' }}</td>            justify-content: center;

                                <td>{{ $request->user->name ?? 'Unknown' }}</td>

                                <td>{{ ucfirst($request->status ?? 'pending') }}</td>            font-size: 24px;            display: flex;

                                <td>{{ $request->created_at ? $request->created_at->format('M d, Y') : 'Unknown' }}</td>

                                <td>            font-weight: bold;

                                    <a href="{{ route('pentest.show', $request->id) }}" class="btn">View</a>

                                    <form method="POST" action="{{ route('pentest.destroy', $request->id) }}" style="display: inline;">        }            justify-content: space-between;            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);

                                        @csrf

                                        @method('DELETE')

                                        <button type="submit" class="btn" onclick="return confirm('Are you sure?')">Delete</button>

                                    </form>        .user-details h3 {            align-items: center;

                                </td>

                            </tr>            font-size: 18px;

                        @endforeach

                    </tbody>            margin-bottom: 5px;        }            min-height: 100vh;    <style>

                </table>

            @else        }

                <p>No recent requests found.</p>

            @endif

        </div>

        .user-details p {

        <div class="content" style="margin-top: 20px;">

            <h2>Quick Actions</h2>            color: rgba(255, 255, 255, 0.8);        .logo {            font-family: 'Inter', -apple-system, BlinkMacSystemFont, sans-serif;

            <a href="{{ route('pentest.index') }}" class="btn">View All Requests</a>

            <a href="{{ route('admin.users') }}" class="btn">Manage Users</a>            font-size: 14px;

            <a href="{{ route('welcome') }}" class="btn">Back to Home</a>

        </div>        }            display: flex;

    </div>

</body>

</html>
        /* Navigation */            align-items: center;            line-height: 1.6;        * {    <meta name="csrf-token" content="{{ csrf_token() }}">

        .nav-tabs {

            display: flex;            font-size: 28px;

            gap: 10px;

            margin-bottom: 30px;            font-weight: bold;            color: #ffffff;

        }

        }

        .nav-tab {

            padding: 15px 30px;        }            margin: 0;

            background: rgba(255, 255, 255, 0.1);

            border: 1px solid rgba(255, 255, 255, 0.2);        .logo-icon {

            border-radius: 15px;

            cursor: pointer;            width: 50px;

            transition: all 0.3s;

            font-weight: 600;            height: 50px;

        }

            background: linear-gradient(45deg, #667eea, #764ba2);        .glass {            padding: 0;    <title>Admin Dashboard - AutoPentest</title>    <meta charset="UTF-8">    <meta charset="utf-8">

        .nav-tab.active {

            background: rgba(255, 255, 255, 0.2);            border-radius: 12px;

            border-color: rgba(255, 255, 255, 0.4);

        }            display: flex;            background: rgba(255, 255, 255, 0.1);



        .nav-tab:hover {            align-items: center;

            background: rgba(255, 255, 255, 0.15);

        }            justify-content: center;            backdrop-filter: blur(20px);            box-sizing: border-box;



        /* Stats Grid */            margin-right: 15px;

        .stats-grid {

            display: grid;            font-size: 24px;            border: 1px solid rgba(255, 255, 255, 0.2);

            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));

            gap: 25px;        }

            margin-bottom: 40px;

        }            box-shadow: 0 25px 50px rgba(0, 0, 0, 0.25);        }    <script src="https://unpkg.com/alpinejs@3.x.x/dist/cdn.min.js" defer></script>



        .stat-card {        .admin-badge {

            background: rgba(255, 255, 255, 0.1);

            backdrop-filter: blur(10px);            background: rgba(239, 68, 68, 0.3);        }

            border: 1px solid rgba(255, 255, 255, 0.2);

            border-radius: 20px;            color: #fca5a5;

            padding: 30px;

            text-align: center;            padding: 6px 12px;

            transition: transform 0.3s, box-shadow 0.3s;

        }            border-radius: 20px;



        .stat-card:hover {            font-size: 14px;        .text-gradient {

            transform: translateY(-5px);

            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.3);            margin-left: 15px;

        }

            font-weight: 600;            background: linear-gradient(135deg, #667eea, #764ba2, #f093fb);        body {        <meta name="viewport" content="width=device-width, initial-scale=1.0">    <meta name="viewport" content="width=device-width, initial-scale=1">

        .stat-icon {

            width: 80px;        }

            height: 80px;

            background: linear-gradient(45deg, #667eea, #764ba2);            background-size: 300% 300%;

            border-radius: 50%;

            display: flex;        .nav-links {

            align-items: center;

            justify-content: center;            display: flex;            -webkit-background-clip: text;            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);

            margin: 0 auto 20px;

            font-size: 36px;            gap: 20px;

        }

            align-items: center;            -webkit-text-fill-color: transparent;

        .stat-number {

            font-size: 48px;        }

            font-weight: 900;

            margin-bottom: 10px;            background-clip: text;            min-height: 100vh;    <style>

            background: linear-gradient(45deg, #fff, #f0f9ff);

            -webkit-background-clip: text;        .nav-link {

            -webkit-text-fill-color: transparent;

        }            color: rgba(255, 255, 255, 0.8);            animation: gradientShift 4s ease infinite;



        .stat-label {            text-decoration: none;

            color: rgba(255, 255, 255, 0.8);

            font-size: 16px;            padding: 10px 20px;        }            font-family: 'Inter', -apple-system, BlinkMacSystemFont, sans-serif;

            font-weight: 500;

        }            border-radius: 8px;



        /* Content Grid */            transition: all 0.3s;

        .content-grid {

            display: grid;            font-weight: 500;

            grid-template-columns: 2fr 1fr;

            gap: 30px;        }        @keyframes gradientShift {            line-height: 1.6;        * {    <meta name="csrf-token" content="{{ csrf_token() }}">    <meta name="csrf-token" content="{{ csrf_token() }}">

            margin-bottom: 40px;

        }



        .content-card {        .nav-link:hover, .nav-link.active {            0%, 100% { background-position: 0% 50%; }

            background: rgba(255, 255, 255, 0.1);

            backdrop-filter: blur(10px);            color: white;

            border: 1px solid rgba(255, 255, 255, 0.2);

            border-radius: 20px;            background: rgba(255, 255, 255, 0.2);            50% { background-position: 100% 50%; }            color: #ffffff;

            padding: 30px;

        }        }



        .content-card h3 {        }

            font-size: 24px;

            font-weight: 700;        .btn-logout {

            margin-bottom: 25px;

            display: flex;            background: transparent;            overflow-x: hidden;            margin: 0;

            align-items: center;

            gap: 15px;            color: white;

        }

            border: 2px solid rgba(255, 255, 255, 0.3);        .stat-card {

        .content-card-icon {

            width: 40px;            padding: 10px 20px;

            height: 40px;

            background: linear-gradient(45deg, #667eea, #764ba2);            border-radius: 8px;            background: rgba(255, 255, 255, 0.1);        }

            border-radius: 10px;

            display: flex;            text-decoration: none;

            align-items: center;

            justify-content: center;            font-weight: 600;            backdrop-filter: blur(20px);

            font-size: 20px;

        }            transition: all 0.3s;



        /* Tables */            cursor: pointer;            border: 1px solid rgba(255, 255, 255, 0.2);            padding: 0;    <title>Admin Dashboard - AutoPentest</title>    <title>Admin Dashboard - AutoPentest</title>

        .data-table {

            width: 100%;        }

            border-collapse: collapse;

            margin-top: 20px;            border-radius: 1rem;

        }

        .btn-logout:hover {

        .data-table th,

        .data-table td {            background: rgba(255, 255, 255, 0.1);            padding: 1.5rem;        .glass {

            padding: 15px;

            text-align: left;        }

            border-bottom: 1px solid rgba(255, 255, 255, 0.1);

        }            transition: all 0.3s ease;



        .data-table th {        /* Welcome Section */

            background: rgba(255, 255, 255, 0.1);

            font-weight: 600;        .welcome {        }            background: rgba(255, 255, 255, 0.1);            box-sizing: border-box;

            color: rgba(255, 255, 255, 0.9);

        }            text-align: center;



        .data-table td {            margin-bottom: 40px;

            color: rgba(255, 255, 255, 0.8);

        }        }



        .data-table tr:hover {        .stat-card:hover {            backdrop-filter: blur(20px);

            background: rgba(255, 255, 255, 0.05);

        }        .welcome h1 {



        /* Buttons */            font-size: 48px;            transform: translateY(-5px);

        .btn {

            padding: 12px 24px;            font-weight: 900;

            border-radius: 10px;

            text-decoration: none;            margin-bottom: 15px;            box-shadow: 0 30px 60px rgba(0, 0, 0, 0.3);            border: 1px solid rgba(255, 255, 255, 0.2);        }    <script src="https://unpkg.com/alpinejs@3.x.x/dist/cdn.min.js" defer></script>

            font-weight: 600;

            transition: all 0.3s;            background: linear-gradient(45deg, #fff, #f0f9ff);

            display: inline-block;

            border: none;            -webkit-background-clip: text;        }

            cursor: pointer;

            font-size: 14px;            -webkit-text-fill-color: transparent;

        }

        }            box-shadow: 0 25px 50px rgba(0, 0, 0, 0.25);

        .btn-primary {

            background: rgba(255, 255, 255, 0.2);

            color: white;

            border: 1px solid rgba(255, 255, 255, 0.3);        .welcome p {        .btn-secondary {

        }

            font-size: 18px;

        .btn-primary:hover {

            background: rgba(255, 255, 255, 0.3);            color: rgba(255, 255, 255, 0.8);            background: rgba(255, 255, 255, 0.1);        }

            transform: translateY(-2px);

        }        }



        .btn-danger {            color: white;

            background: rgba(239, 68, 68, 0.2);

            color: #fca5a5;        /* Stats Cards */

            border: 1px solid rgba(239, 68, 68, 0.3);

        }        .stats-grid {            border: 1px solid rgba(255, 255, 255, 0.2);



        .btn-danger:hover {            display: grid;

            background: rgba(239, 68, 68, 0.3);

        }            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));            padding: 0.75rem 1.5rem;



        .btn-success {            gap: 25px;

            background: rgba(34, 197, 94, 0.2);

            color: #86efac;            margin-bottom: 40px;            border-radius: 0.5rem;        .text-gradient {        body {        <!-- Fonts -->

            border: 1px solid rgba(34, 197, 94, 0.3);

        }        }



        .btn-success:hover {            font-weight: 600;

            background: rgba(34, 197, 94, 0.3);

        }        .stat-card {



        .btn-warning {            background: rgba(255, 255, 255, 0.1);            text-decoration: none;            background: linear-gradient(135deg, #667eea, #764ba2, #f093fb);

            background: rgba(245, 158, 11, 0.2);

            color: #fcd34d;            backdrop-filter: blur(10px);

            border: 1px solid rgba(245, 158, 11, 0.3);

        }            border: 1px solid rgba(255, 255, 255, 0.2);            display: inline-flex;



        .btn-warning:hover {            border-radius: 20px;

            background: rgba(245, 158, 11, 0.3);

        }            padding: 30px;            align-items: center;            background-size: 300% 300%;            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);



        /* Status badges */            text-align: center;

        .status-badge {

            padding: 6px 12px;            transition: transform 0.3s;            transition: all 0.3s ease;

            border-radius: 20px;

            font-size: 12px;        }

            font-weight: 600;

            text-transform: uppercase;            cursor: pointer;            -webkit-background-clip: text;

        }

        .stat-card:hover {

        .status-pending {

            background: rgba(245, 158, 11, 0.2);            transform: translateY(-5px);        }

            color: #fcd34d;

        }        }



        .status-completed {            -webkit-text-fill-color: transparent;            min-height: 100vh;    <style>    <link rel="preconnect" href="https://fonts.googleapis.com">

            background: rgba(34, 197, 94, 0.2);

            color: #86efac;        .stat-icon {

        }

            font-size: 48px;        .btn-secondary:hover {

        .status-in-progress {

            background: rgba(59, 130, 246, 0.2);            margin-bottom: 15px;

            color: #93c5fd;

        }        }            background: rgba(255, 255, 255, 0.2);            background-clip: text;



        .status-failed {

            background: rgba(239, 68, 68, 0.2);

            color: #fca5a5;        .stat-number {            transform: translateY(-2px);

        }

            font-size: 36px;

        /* Lists */

        .list-item {            font-weight: 700;        }            animation: gradientShift 4s ease infinite;            font-family: 'Inter', -apple-system, BlinkMacSystemFont, sans-serif;

            display: flex;

            justify-content: space-between;            margin-bottom: 10px;

            align-items: center;

            padding: 15px 0;        }

            border-bottom: 1px solid rgba(255, 255, 255, 0.1);

        }



        .list-item:last-child {        .stat-label {        .nav-link {        }

            border-bottom: none;

        }            color: rgba(255, 255, 255, 0.8);



        .list-item-content {            font-size: 16px;            color: rgba(255, 255, 255, 0.8);

            flex: 1;

        }            font-weight: 500;



        .list-item-title {        }            text-decoration: none;            line-height: 1.6;        * {    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

            font-weight: 600;

            margin-bottom: 5px;

        }

        /* Content Grid */            padding: 0.5rem 1rem;

        .list-item-subtitle {

            color: rgba(255, 255, 255, 0.6);        .content-grid {

            font-size: 14px;

        }            display: grid;            border-radius: 0.5rem;        @keyframes gradientShift {



        /* Action buttons */            grid-template-columns: 1fr 1fr;

        .actions {

            display: flex;            gap: 30px;            transition: all 0.3s ease;

            gap: 10px;

            align-items: center;        }

        }

            display: flex;            0%, 100% { background-position: 0% 50%; }            color: #ffffff;

        /* Quick Actions */

        .quick-actions {        .content-card {

            display: grid;

            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));            background: rgba(255, 255, 255, 0.1);            align-items: center;

            gap: 20px;

            margin-top: 30px;            backdrop-filter: blur(10px);

        }

            border: 1px solid rgba(255, 255, 255, 0.2);        }            50% { background-position: 100% 50%; }

        .quick-action {

            background: rgba(255, 255, 255, 0.1);            border-radius: 20px;

            border: 1px solid rgba(255, 255, 255, 0.2);

            border-radius: 15px;            padding: 30px;

            padding: 25px;

            text-align: center;        }

            transition: all 0.3s;

            cursor: pointer;        .nav-link:hover {        }            overflow-x: hidden;            margin: 0;    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">

            text-decoration: none;

            color: white;        .content-card h3 {

        }

            font-size: 24px;            color: white;

        .quick-action:hover {

            background: rgba(255, 255, 255, 0.15);            margin-bottom: 20px;

            transform: translateY(-3px);

        }            display: flex;            background: rgba(255, 255, 255, 0.1);



        .quick-action-icon {            align-items: center;

            width: 60px;

            height: 60px;        }        }

            background: linear-gradient(45deg, #667eea, #764ba2);

            border-radius: 50%;

            display: flex;

            align-items: center;        .content-card h3::before {        .stat-card {        }

            justify-content: center;

            margin: 0 auto 15px;            content: '';

            font-size: 28px;

        }            width: 6px;        .status-pending {



        .quick-action h4 {            height: 30px;

            font-size: 16px;

            margin-bottom: 8px;            background: linear-gradient(45deg, #667eea, #764ba2);            background: rgba(251, 191, 36, 0.2);            background: rgba(255, 255, 255, 0.1);

        }

            border-radius: 3px;

        .quick-action p {

            color: rgba(255, 255, 255, 0.7);            margin-right: 15px;            color: #fbbf24;

            font-size: 14px;

        }        }



        /* Charts placeholder */            border: 1px solid rgba(251, 191, 36, 0.3);            backdrop-filter: blur(20px);            padding: 0;

        .chart-placeholder {

            background: rgba(255, 255, 255, 0.05);        .list-item {

            border-radius: 15px;

            padding: 40px;            background: rgba(255, 255, 255, 0.05);            padding: 0.25rem 0.75rem;

            text-align: center;

            color: rgba(255, 255, 255, 0.6);            border-radius: 12px;

            font-style: italic;

        }            padding: 20px;            border-radius: 9999px;            border: 1px solid rgba(255, 255, 255, 0.2);



        /* Tab content */            margin-bottom: 15px;

        .tab-content {

            display: none;            display: flex;            font-size: 0.75rem;

        }

            justify-content: space-between;

        .tab-content.active {

            display: block;            align-items: center;            font-weight: 600;            border-radius: 1rem;        body::before {

        }

        }

        /* Search box */

        .search-box {            text-transform: uppercase;

            background: rgba(255, 255, 255, 0.1);

            border: 1px solid rgba(255, 255, 255, 0.2);        .item-info h4 {

            border-radius: 10px;

            padding: 12px 20px;            font-size: 16px;        }            padding: 1.5rem;

            color: white;

            width: 100%;            margin-bottom: 8px;

            margin-bottom: 20px;

        }        }



        .search-box::placeholder {

            color: rgba(255, 255, 255, 0.5);

        }        .item-info p {        .status-approved {            transition: all 0.3s ease;            content: '';            box-sizing: border-box;    <!-- Alpine.js for interactivity -->



        /* Responsive */            color: rgba(255, 255, 255, 0.6);

        @media (max-width: 768px) {

            .container {            font-size: 14px;            background: rgba(34, 197, 94, 0.2);

                padding: 15px;

            }        }

            

            .header-content {            color: #22c55e;        }

                flex-direction: column;

                gap: 20px;        .status-badge {

                text-align: center;

            }            padding: 6px 12px;            border: 1px solid rgba(34, 197, 94, 0.3);

            

            .header h1 {            border-radius: 20px;

                font-size: 32px;

            }            font-size: 12px;            padding: 0.25rem 0.75rem;            position: fixed;

            

            .content-grid {            font-weight: 600;

                grid-template-columns: 1fr;

            }            text-transform: uppercase;            border-radius: 9999px;

            

            .nav-tabs {        }

                flex-wrap: wrap;

            }            font-size: 0.75rem;        .stat-card:hover {

            

            .stats-grid {        .status-pending {

                grid-template-columns: 1fr;

            }            background: rgba(251, 191, 36, 0.2);            font-weight: 600;

        }

    </style>            color: #fbbf24;

</head>

<body>            border: 1px solid rgba(251, 191, 36, 0.3);            text-transform: uppercase;            transform: translateY(-5px);            top: 0;        }    <script defer src="https://unpkg.com/alpinejs@3.x.x/dist/cdn.min.js"></script>

    <div class="container">

        <!-- Header -->        }

        <div class="header">

            <div class="header-content">        }

                <h1>🛡️ Admin Dashboard</h1>

                <div class="user-info">        .status-approved {

                    <div class="user-avatar">

                        {{ substr(Auth::user()->name, 0, 1) }}            background: rgba(34, 197, 94, 0.2);            border-color: rgba(255, 255, 255, 0.3);

                    </div>

                    <div class="user-details">            color: #22c55e;

                        <h3>{{ Auth::user()->name }}</h3>

                        <p>Administrator</p>            border: 1px solid rgba(34, 197, 94, 0.3);        .status-running {

                    </div>

                </div>        }

            </div>

        </div>            background: rgba(139, 92, 246, 0.2);            box-shadow: 0 30px 60px rgba(0, 0, 0, 0.3);            left: 0;



        <!-- Navigation Tabs -->        .status-running {

        <div class="nav-tabs" x-data="{ activeTab: 'overview' }">

            <div class="nav-tab" :class="{ 'active': activeTab === 'overview' }" @click="activeTab = 'overview'">            background: rgba(139, 92, 246, 0.2);            color: #8b5cf6;

                📊 Overview

            </div>            color: #8b5cf6;

            <div class="nav-tab" :class="{ 'active': activeTab === 'requests' }" @click="activeTab = 'requests'">

                🔍 Pentest Requests            border: 1px solid rgba(139, 92, 246, 0.3);            border: 1px solid rgba(139, 92, 246, 0.3);        }

            </div>

            <div class="nav-tab" :class="{ 'active': activeTab === 'users' }" @click="activeTab = 'users'">        }

                👥 User Management

            </div>            padding: 0.25rem 0.75rem;

            <div class="nav-tab" :class="{ 'active': activeTab === 'system' }" @click="activeTab = 'system'">

                ⚙️ System Status        .status-completed {

            </div>

        </div>            background: rgba(16, 185, 129, 0.2);            border-radius: 9999px;            right: 0;



        <!-- Overview Tab -->            color: #10b981;

        <div x-show="activeTab === 'overview'" class="tab-content active">

            <!-- Stats Grid -->            border: 1px solid rgba(16, 185, 129, 0.3);            font-size: 0.75rem;

            <div class="stats-grid">

                <div class="stat-card">        }

                    <div class="stat-icon">🔍</div>

                    <div class="stat-number">{{ $stats['total_requests'] ?? 0 }}</div>            font-weight: 600;        .btn-secondary {

                    <div class="stat-label">Total Pentest Requests</div>

                </div>        .empty-state {

                <div class="stat-card">

                    <div class="stat-icon">👥</div>            text-align: center;            text-transform: uppercase;

                    <div class="stat-number">{{ $stats['total_users'] ?? 0 }}</div>

                    <div class="stat-label">Registered Users</div>            padding: 40px;

                </div>

                <div class="stat-card">            color: rgba(255, 255, 255, 0.6);        }            background: rgba(255, 255, 255, 0.1);            bottom: 0;

                    <div class="stat-icon">⏳</div>

                    <div class="stat-number">{{ $stats['pending_requests'] ?? 0 }}</div>        }

                    <div class="stat-label">Pending Requests</div>

                </div>

                <div class="stat-card">

                    <div class="stat-icon">✅</div>        .empty-icon {

                    <div class="stat-number">{{ $stats['completed_requests'] ?? 0 }}</div>

                    <div class="stat-label">Completed Tests</div>            font-size: 48px;        .status-completed {            color: white;

                </div>

            </div>            margin-bottom: 15px;



            <!-- Content Grid -->            opacity: 0.5;            background: rgba(16, 185, 129, 0.2);

            <div class="content-grid">

                <!-- Recent Activity -->        }

                <div class="content-card">

                    <h3>            color: #10b981;            border: 1px solid rgba(255, 255, 255, 0.2);            background: url('data:image/svg+xml,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 1000 1000"><defs><radialGradient id="a" cx="50%" cy="50%"><stop offset="0%" stop-color="%23ffffff" stop-opacity="0.1"/><stop offset="100%" stop-color="%23ffffff" stop-opacity="0"/></radialGradient></defs><circle cx="20%" cy="20%" r="20%" fill="url(%23a)"/><circle cx="80%" cy="80%" r="25%" fill="url(%23a)"/><circle cx="40%" cy="70%" r="15%" fill="url(%23a)"/><circle cx="90%" cy="20%" r="18%" fill="url(%23a)"/><circle cx="10%" cy="90%" r="12%" fill="url(%23a)"/></svg>');        body {    <style>

                        <div class="content-card-icon">📋</div>

                        Recent Activity        /* Quick Actions */

                    </h3>

                            .quick-actions {            border: 1px solid rgba(16, 185, 129, 0.3);

                    @if(isset($recent_requests) && $recent_requests->count() > 0)

                        @foreach($recent_requests as $request)            background: rgba(255, 255, 255, 0.05);

                            <div class="list-item">

                                <div class="list-item-content">            border-radius: 20px;            padding: 0.25rem 0.75rem;            padding: 0.75rem 1.5rem;

                                    <div class="list-item-title">{{ $request->target_url ?? 'N/A' }}</div>

                                    <div class="list-item-subtitle">            padding: 30px;

                                        Requested by {{ $request->user->name ?? 'Unknown' }} • 

                                        {{ $request->created_at ? $request->created_at->diffForHumans() : 'Unknown time' }}            margin-top: 30px;            border-radius: 9999px;

                                    </div>

                                </div>        }

                                <div class="actions">

                                    <span class="status-badge status-{{ strtolower($request->status ?? 'pending') }}">            font-size: 0.75rem;            border-radius: 0.5rem;            opacity: 0.5;

                                        {{ ucfirst($request->status ?? 'pending') }}

                                    </span>        .actions-grid {

                                </div>

                            </div>            display: grid;            font-weight: 600;

                        @endforeach

                    @else            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));

                        <div class="list-item">

                            <div class="list-item-content">            gap: 20px;            text-transform: uppercase;            font-weight: 600;

                                <div class="list-item-title">No recent activity</div>

                                <div class="list-item-subtitle">No pentest requests found</div>            margin-top: 20px;

                            </div>

                        </div>        }        }

                    @endif

                </div>



                <!-- System Status -->        .action-btn {            text-decoration: none;            pointer-events: none;            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);        * {

                <div class="content-card">

                    <h3>            background: rgba(255, 255, 255, 0.1);

                        <div class="content-card-icon">⚡</div>

                        System Status            border: 1px solid rgba(255, 255, 255, 0.2);        .status-failed {

                    </h3>

                                border-radius: 15px;

                    <div class="list-item">

                        <div class="list-item-content">            padding: 25px;            background: rgba(239, 68, 68, 0.2);            display: inline-flex;

                            <div class="list-item-title">Database</div>

                            <div class="list-item-subtitle">Connection active</div>            text-align: center;

                        </div>

                        <div class="actions">            color: white;            color: #ef4444;

                            <span class="status-badge status-completed">Online</span>

                        </div>            text-decoration: none;

                    </div>

                                transition: all 0.3s;            border: 1px solid rgba(239, 68, 68, 0.3);            align-items: center;            z-index: -1;

                    <div class="list-item">

                        <div class="list-item-content">            display: block;

                            <div class="list-item-title">Queue Workers</div>

                            <div class="list-item-subtitle">Processing jobs</div>        }            padding: 0.25rem 0.75rem;

                        </div>

                        <div class="actions">

                            <span class="status-badge status-completed">Active</span>

                        </div>        .action-btn:hover {            border-radius: 9999px;            transition: all 0.3s ease;

                    </div>

                                background: rgba(255, 255, 255, 0.2);

                    <div class="list-item">

                        <div class="list-item-content">            transform: translateY(-3px);            font-size: 0.75rem;

                            <div class="list-item-title">Storage</div>

                            <div class="list-item-subtitle">Available space</div>        }

                        </div>

                        <div class="actions">            font-weight: 600;            cursor: pointer;        }            min-height: 100vh;            box-sizing: border-box;

                            <span class="status-badge status-completed">OK</span>

                        </div>        .action-icon {

                    </div>

                </div>            font-size: 32px;            text-transform: uppercase;

            </div>

            margin-bottom: 10px;

            <!-- Quick Actions -->

            <div class="content-card">            display: block;        }        }

                <h3>

                    <div class="content-card-icon">⚡</div>        }

                    Quick Actions

                </h3>

                

                <div class="quick-actions">        /* Responsive */

                    <a href="{{ route('pentest.index') }}" class="quick-action">

                        <div class="quick-action-icon">🔍</div>        @media (max-width: 768px) {        .dropdown {

                        <h4>View All Requests</h4>

                        <p>Manage pentest requests</p>            .header {

                    </a>

                                    flex-direction: column;            position: relative;

                    <a href="{{ route('admin.users') }}" class="quick-action">

                        <div class="quick-action-icon">👥</div>                gap: 20px;

                        <h4>Manage Users</h4>

                        <p>User administration</p>            }            display: inline-block;        .btn-secondary:hover {

                    </a>

                                

                    <a href="{{ route('admin.reports') }}" class="quick-action">

                        <div class="quick-action-icon">📊</div>            .content-grid {        }

                        <h4>View Reports</h4>

                        <p>Analytics and insights</p>                grid-template-columns: 1fr;

                    </a>

                                }            background: rgba(255, 255, 255, 0.2);        .glass {            font-family: 'Inter', -apple-system, BlinkMacSystemFont, sans-serif;            margin: 0;

                    <a href="{{ route('admin.settings') }}" class="quick-action">

                        <div class="quick-action-icon">⚙️</div>            

                        <h4>System Settings</h4>

                        <p>Configure application</p>            .welcome h1 {        .dropdown-content {

                    </a>

                </div>                font-size: 32px;

            </div>

        </div>            }            display: none;            transform: translateY(-2px);



        <!-- Requests Tab -->        }

        <div x-show="activeTab === 'requests'" class="tab-content">

            <div class="content-card">    </style>            position: absolute;

                <h3>

                    <div class="content-card-icon">🔍</div></head>

                    Pentest Requests Management

                </h3><body>            right: 0;        }            background: rgba(255, 255, 255, 0.1);

                

                <input type="text" class="search-box" placeholder="Search requests..." />    <div class="container">

                

                <table class="data-table">        <!-- Header -->            background: rgba(255, 255, 255, 0.1);

                    <thead>

                        <tr>        <header class="header">

                            <th>ID</th>

                            <th>Target URL</th>            <div class="logo">            backdrop-filter: blur(20px);

                            <th>User</th>

                            <th>Status</th>                <div class="logo-icon">🛡️</div>

                            <th>Created</th>

                            <th>Actions</th>                AutoPentest            min-width: 160px;

                        </tr>

                    </thead>                <span class="admin-badge">ADMIN</span>

                    <tbody>

                        @if(isset($pentest_requests) && $pentest_requests->count() > 0)            </div>            border: 1px solid rgba(255, 255, 255, 0.2);        .nav-link {            backdrop-filter: blur(20px);            line-height: 1.6;            padding: 0;

                            @foreach($pentest_requests as $request)

                                <tr>            <nav class="nav-links">

                                    <td>#{{ $request->id }}</td>

                                    <td>{{ $request->target_url ?? 'N/A' }}</td>                <a href="{{ route('admin.dashboard') }}" class="nav-link active">Dashboard</a>            border-radius: 0.5rem;

                                    <td>{{ $request->user->name ?? 'Unknown' }}</td>

                                    <td>                <a href="{{ route('welcome') }}" class="nav-link">Public Site</a>

                                        <span class="status-badge status-{{ strtolower($request->status ?? 'pending') }}">

                                            {{ ucfirst($request->status ?? 'pending') }}                <form method="POST" action="{{ route('logout') }}" style="display: inline;">            z-index: 1000;            color: rgba(255, 255, 255, 0.8);

                                        </span>

                                    </td>                    @csrf

                                    <td>{{ $request->created_at ? $request->created_at->format('M d, Y') : 'Unknown' }}</td>

                                    <td>                    <button type="submit" class="btn-logout">Logout</button>            padding: 0.5rem 0;

                                        <div class="actions">

                                            <a href="{{ route('pentest.show', $request->id) }}" class="btn btn-primary">View</a>                </form>

                                            <form method="POST" action="{{ route('pentest.destroy', $request->id) }}" style="display: inline;">

                                                @csrf            </nav>            margin-top: 0.5rem;            text-decoration: none;            border: 1px solid rgba(255, 255, 255, 0.2);

                                                @method('DELETE')

                                                <button type="submit" class="btn btn-danger" onclick="return confirm('Are you sure?')">Delete</button>        </header>

                                            </form>

                                        </div>        }

                                    </td>

                                </tr>        <!-- Welcome Section -->

                            @endforeach

                        @else        <section class="welcome">            padding: 0.5rem 1rem;

                            <tr>

                                <td colspan="6" style="text-align: center; padding: 40px;">            <h1>Admin Dashboard</h1>

                                    No pentest requests found

                                </td>            <p>Welcome back, {{ Auth::user()->name }}. Manage your AutoPentest platform effectively.</p>        .dropdown:hover .dropdown-content {

                            </tr>

                        @endif        </section>

                    </tbody>

                </table>            display: block;            border-radius: 0.5rem;            box-shadow: 0 25px 50px rgba(0, 0, 0, 0.25);            color: #ffffff;        }

            </div>

        </div>        <!-- Statistics Cards -->



        <!-- Users Tab -->        <section class="stats-grid">        }

        <div x-show="activeTab === 'users'" class="tab-content">

            <div class="content-card">            <div class="stat-card">

                <h3>

                    <div class="content-card-icon">👥</div>                <div class="stat-icon">👥</div>            transition: all 0.3s ease;

                    User Management

                </h3>                <div class="stat-number">{{ $stats['total_users'] ?? 0 }}</div>

                

                <input type="text" class="search-box" placeholder="Search users..." />                <div class="stat-label">Total Users</div>        .dropdown-item {

                

                <table class="data-table">            </div>

                    <thead>

                        <tr>                        color: white;            display: flex;        }

                            <th>ID</th>

                            <th>Name</th>            <div class="stat-card">

                            <th>Email</th>

                            <th>Role</th>                <div class="stat-icon">📋</div>            padding: 0.5rem 1rem;

                            <th>Joined</th>

                            <th>Actions</th>                <div class="stat-number">{{ $stats['total_requests'] ?? 0 }}</div>

                        </tr>

                    </thead>                <div class="stat-label">Total Requests</div>            text-decoration: none;            align-items: center;

                    <tbody>

                        @if(isset($users) && $users->count() > 0)            </div>

                            @foreach($users as $user)

                                <tr>                        display: block;

                                    <td>#{{ $user->id }}</td>

                                    <td>{{ $user->name }}</td>            <div class="stat-card">

                                    <td>{{ $user->email }}</td>

                                    <td>                <div class="stat-icon">⏳</div>            transition: background-color 0.3s ease;        }            overflow-x: hidden;

                                        <span class="status-badge status-{{ $user->role === 'admin' ? 'warning' : 'completed' }}">

                                            {{ ucfirst($user->role ?? 'user') }}                <div class="stat-number">{{ $stats['pending_requests'] ?? 0 }}</div>

                                        </span>

                                    </td>                <div class="stat-label">Pending Review</div>        }

                                    <td>{{ $user->created_at->format('M d, Y') }}</td>

                                    <td>            </div>

                                        <div class="actions">

                                            <a href="{{ route('admin.users.show', $user->id) }}" class="btn btn-primary">View</a>            

                                            @if($user->id !== Auth::id())

                                                <form method="POST" action="{{ route('admin.users.destroy', $user->id) }}" style="display: inline;">            <div class="stat-card">

                                                    @csrf

                                                    @method('DELETE')                <div class="stat-icon">⚡</div>        .dropdown-item:hover {

                                                    <button type="submit" class="btn btn-danger" onclick="return confirm('Are you sure?')">Delete</button>

                                                </form>                <div class="stat-number">{{ $stats['running_requests'] ?? 0 }}</div>

                                            @endif

                                        </div>                <div class="stat-label">Currently Running</div>            background: rgba(255, 255, 255, 0.1);        .nav-link:hover {        .text-gradient {

                                    </td>

                                </tr>            </div>

                            @endforeach

                        @else        </section>        }

                            <tr>

                                <td colspan="6" style="text-align: center; padding: 40px;">

                                    No users found

                                </td>        <!-- Content Grid -->            color: white;

                            </tr>

                        @endif        <section class="content-grid">

                    </tbody>

                </table>            <!-- Recent Users -->        @media (max-width: 768px) {

            </div>

        </div>            <div class="content-card">



        <!-- System Tab -->                <h3>Recent Users</h3>            .grid-responsive {            background: rgba(255, 255, 255, 0.1);            background: linear-gradient(135deg, #667eea, #764ba2, #f093fb);        }        body {

        <div x-show="activeTab === 'system'" class="tab-content">

            <div class="content-grid">                

                <div class="content-card">

                    <h3>                @if(isset($recent_users) && $recent_users->count() > 0)                grid-template-columns: 1fr !important;

                        <div class="content-card-icon">📊</div>

                        Performance Metrics                    @foreach($recent_users->take(5) as $user)

                    </h3>

                                            <div class="list-item">            }        }

                    <div class="chart-placeholder">

                        📈 Performance charts will be displayed here                            <div class="item-info">

                        <br><br>

                        <small>Implement with Chart.js or similar library</small>                                <h4>{{ $user->name }}</h4>        }

                    </div>

                </div>                                <p>{{ $user->email }} • Joined {{ $user->created_at->diffForHumans() }}</p>

                

                <div class="content-card">                            </div>    </style>            background-size: 300% 300%;

                    <h3>

                        <div class="content-card-icon">⚙️</div>                            <span class="status-badge status-approved">{{ ucfirst($user->role) }}</span>

                        System Information

                    </h3>                        </div></head>

                    

                    <div class="list-item">                    @endforeach

                        <div class="list-item-content">

                            <div class="list-item-title">Laravel Version</div>                @else        .status-pending {

                            <div class="list-item-subtitle">{{ app()->version() }}</div>

                        </div>                    <div class="empty-state">

                    </div>

                                            <div class="empty-icon">👤</div><body x-data="adminDashboard()">

                    <div class="list-item">

                        <div class="list-item-content">                        <p>No users found</p>

                            <div class="list-item-title">PHP Version</div>

                            <div class="list-item-subtitle">{{ phpversion() }}</div>                    </div>    <!-- Navigation Header -->            background: rgba(251, 191, 36, 0.2);            -webkit-background-clip: text;            font-family: 'Inter', sans-serif;

                        </div>

                    </div>                @endif

                    

                    <div class="list-item">            </div>    <header class="glass" style="border-radius: 0; border-left: none; border-right: none; border-top: none;">

                        <div class="list-item-content">

                            <div class="list-item-title">Environment</div>

                            <div class="list-item-subtitle">{{ app()->environment() }}</div>

                        </div>            <!-- Recent Requests -->        <nav style="max-width: 80rem; margin: 0 auto; padding: 1rem 2rem;">            color: #fbbf24;

                    </div>

                                <div class="content-card">

                    <div class="list-item">

                        <div class="list-item-content">                <h3>Recent Requests</h3>            <div style="display: flex; align-items: center; justify-content: space-between;">

                            <div class="list-item-title">Debug Mode</div>

                            <div class="list-item-subtitle">{{ config('app.debug') ? 'Enabled' : 'Disabled' }}</div>                

                        </div>

                    </div>                @if(isset($recent_requests) && $recent_requests->count() > 0)                <div style="display: flex; align-items: center;">            border: 1px solid rgba(251, 191, 36, 0.3);            -webkit-text-fill-color: transparent;

                </div>

            </div>                    @foreach($recent_requests->take(5) as $request)

            

            <div class="content-card">                        <div class="list-item">                    <div style="width: 2.5rem; height: 2.5rem; background: linear-gradient(135deg, #667eea, #764ba2); border-radius: 0.5rem; display: flex; align-items: center; justify-content: center; margin-right: 1rem;">

                <h3>

                    <div class="content-card-icon">🔧</div>                            <div class="item-info">

                    System Actions

                </h3>                                <h4>{{ $request->target_ip ?: ($request->target_hostname ?: 'Pentest Request') }}</h4>                        <svg style="width: 1.5rem; height: 1.5rem; color: white;" fill="none" stroke="currentColor" viewBox="0 0 24 24">            padding: 0.25rem 0.75rem;

                

                <div class="quick-actions">                                <p>by {{ $request->requestedBy->name ?? 'Unknown User' }} • {{ $request->created_at->diffForHumans() }}</p>

                    <form method="POST" action="{{ route('admin.cache.clear') }}" class="quick-action">

                        @csrf                            </div>                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/>

                        <div class="quick-action-icon">🗑️</div>

                        <h4>Clear Cache</h4>                            <span class="status-badge status-{{ $request->status }}">{{ ucfirst($request->status) }}</span>

                        <p>Clear application cache</p>

                        <button type="submit" class="btn btn-warning" style="margin-top: 10px;">Clear</button>                        </div>                        </svg>            border-radius: 9999px;            background-clip: text;        body::before {            background: linear-gradient(135deg, #0f172a 0%, #1e293b 50%, #334155 100%);

                    </form>

                                        @endforeach

                    <form method="POST" action="{{ route('admin.logs.clear') }}" class="quick-action">

                        @csrf                @else                    </div>

                        <div class="quick-action-icon">📝</div>

                        <h4>Clear Logs</h4>                    <div class="empty-state">

                        <p>Clear system logs</p>

                        <button type="submit" class="btn btn-warning" style="margin-top: 10px;">Clear</button>                        <div class="empty-icon">📋</div>                    <span style="font-size: 1.5rem; font-weight: 700; color: white;">AutoPentest</span>            font-size: 0.75rem;

                    </form>

                                            <p>No requests found</p>

                    <a href="{{ route('admin.backup') }}" class="quick-action">

                        <div class="quick-action-icon">💾</div>                    </div>                    <span style="background: rgba(255, 255, 255, 0.2); color: white; font-size: 0.75rem; padding: 0.25rem 0.5rem; border-radius: 0.25rem; margin-left: 0.75rem;">ADMIN</span>

                        <h4>Create Backup</h4>

                        <p>Backup database</p>                @endif

                    </a>

                                </div>                </div>            font-weight: 600;            animation: gradientShift 4s ease infinite;

                    <a href="{{ route('logout') }}" class="quick-action" 

                       onclick="event.preventDefault(); document.getElementById('logout-form').submit();">        </section>

                        <div class="quick-action-icon">🚪</div>

                        <h4>Logout</h4>

                        <p>Sign out of admin panel</p>

                    </a>        <!-- Quick Actions -->

                </div>

            </div>        <section class="quick-actions">                <div style="display: flex; align-items: center; gap: 1rem;">            text-transform: uppercase;

        </div>

    </div>            <h3 style="margin-bottom: 0; font-size: 28px;">Quick Actions</h3>



    <!-- Logout Form -->            <div class="actions-grid">                    <a href="#" class="nav-link" style="color: white; background: rgba(255, 255, 255, 0.1);">

    <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display: none;">

        @csrf                <a href="#" class="action-btn">

    </form>

                    <span class="action-icon">👥</span>                        <svg style="width: 1rem; height: 1rem; margin-right: 0.5rem;" fill="none" stroke="currentColor" viewBox="0 0 24 24">        }        }            content: '';            min-height: 100vh;

    <script>

        // Additional JavaScript for enhanced functionality                    <div>Manage Users</div>

        document.addEventListener('DOMContentLoaded', function() {

            // Auto-refresh stats every 30 seconds                </a>                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 7v10a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2H5a2 2 0 00-2-2z"/>

            setInterval(function() {

                // You can implement AJAX calls to update stats here                

                console.log('Auto-refreshing stats...');

            }, 30000);                <a href="#" class="action-btn">                        </svg>

            

            // Search functionality                    <span class="action-icon">📋</span>

            const searchBoxes = document.querySelectorAll('.search-box');

            searchBoxes.forEach(box => {                    <div>Review Requests</div>                        Dashboard

                box.addEventListener('input', function() {

                    const searchTerm = this.value.toLowerCase();                </a>

                    const table = this.parentNode.querySelector('.data-table tbody');

                    if (table) {                                    </a>        .status-approved {

                        const rows = table.querySelectorAll('tr');

                        rows.forEach(row => {                <a href="#" class="action-btn">

                            const text = row.textContent.toLowerCase();

                            row.style.display = text.includes(searchTerm) ? '' : 'none';                    <span class="action-icon">📊</span>                    <a href="#" class="nav-link">

                        });

                    }                    <div>View Reports</div>

                });

            });                </a>                        <svg style="width: 1rem; height: 1rem; margin-right: 0.5rem;" fill="none" stroke="currentColor" viewBox="0 0 24 24">            background: rgba(34, 197, 94, 0.2);

        });

    </script>                

</body>

</html>                <a href="#" class="action-btn">                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197m13.5-9a2.5 2.5 0 11-5 0 2.5 2.5 0 015 0z"/>

                    <span class="action-icon">⚙️</span>

                    <div>System Settings</div>                        </svg>            color: #22c55e;        @keyframes gradientShift {            position: fixed;            color: white;

                </a>

            </div>                        Users

        </section>

    </div>                    </a>            border: 1px solid rgba(34, 197, 94, 0.3);

</body>

</html>                    <a href="#" class="nav-link">

                        <svg style="width: 1rem; height: 1rem; margin-right: 0.5rem;" fill="none" stroke="currentColor" viewBox="0 0 24 24">            padding: 0.25rem 0.75rem;            0%, 100% { background-position: 0% 50%; }

                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>

                        </svg>            border-radius: 9999px;

                        Requests

                    </a>            font-size: 0.75rem;            50% { background-position: 100% 50%; }            top: 0;            line-height: 1.6;



                    <div class="dropdown">            font-weight: 600;

                        <button class="nav-link" style="cursor: pointer; border: none; background: none;">

                            <svg style="width: 1rem; height: 1rem; margin-right: 0.5rem;" fill="none" stroke="currentColor" viewBox="0 0 24 24">            text-transform: uppercase;        }

                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>

                            </svg>        }

                            {{ Auth::user()->name }}

                            <svg style="width: 0.75rem; height: 0.75rem; margin-left: 0.5rem;" fill="none" stroke="currentColor" viewBox="0 0 24 24">            left: 0;            position: relative;

                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>

                            </svg>        .status-running {

                        </button>

                        <div class="dropdown-content">            background: rgba(139, 92, 246, 0.2);        .stat-card {

                            <a href="#" class="dropdown-item">Profile</a>

                            <form method="POST" action="{{ route('logout') }}" style="margin: 0;">            color: #8b5cf6;

                                @csrf

                                <button type="submit" class="dropdown-item" style="width: 100%; text-align: left; background: none; border: none; color: white; cursor: pointer;">            border: 1px solid rgba(139, 92, 246, 0.3);            background: rgba(255, 255, 255, 0.1);            right: 0;            overflow-x: hidden;

                                    Logout

                                </button>            padding: 0.25rem 0.75rem;

                            </form>

                        </div>            border-radius: 9999px;            backdrop-filter: blur(20px);

                    </div>

                </div>            font-size: 0.75rem;

            </div>

        </nav>            font-weight: 600;            border: 1px solid rgba(255, 255, 255, 0.2);            bottom: 0;        }

    </header>

            text-transform: uppercase;

    <div style="max-width: 80rem; margin: 0 auto; padding: 2rem;">

        <div style="margin-bottom: 2rem;">        }            border-radius: 1rem;

            <h1 class="text-gradient" style="font-size: 3rem; font-weight: 900; margin-bottom: 0.5rem; line-height: 1.1;">

                Admin Dashboard

            </h1>

            <p style="color: #9ca3af; font-size: 1.125rem;">        .status-completed {            padding: 1.5rem;            background: url('data:image/svg+xml,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 1000 1000"><defs><radialGradient id="a" cx="50%" cy="50%"><stop offset="0%" stop-color="%23ffffff" stop-opacity="0.1"/><stop offset="100%" stop-color="%23ffffff" stop-opacity="0"/></radialGradient></defs><circle cx="20%" cy="20%" r="20%" fill="url(%23a)"/><circle cx="80%" cy="80%" r="25%" fill="url(%23a)"/><circle cx="40%" cy="70%" r="15%" fill="url(%23a)"/><circle cx="90%" cy="20%" r="18%" fill="url(%23a)"/><circle cx="10%" cy="90%" r="12%" fill="url(%23a)"/></svg>');

                Monitor and manage your AutoPentest platform.

            </p>            background: rgba(16, 185, 129, 0.2);

        </div>

            color: #10b981;            transition: all 0.3s ease;

        <!-- Statistics Cards -->

        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 1.5rem; margin-bottom: 2rem;">            border: 1px solid rgba(16, 185, 129, 0.3);

            <div class="stat-card">

                <div style="display: flex; align-items: center;">            padding: 0.25rem 0.75rem;            position: relative;            opacity: 0.5;        /* Animated background particles */

                    <div style="width: 3rem; height: 3rem; background: linear-gradient(135deg, #10b981, #059669); border-radius: 0.75rem; display: flex; align-items: center; justify-content: center; margin-right: 1rem;">

                        <svg style="width: 1.5rem; height: 1.5rem; color: white;" fill="none" stroke="currentColor" viewBox="0 0 24 24">            border-radius: 9999px;

                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197m13.5-9a2.5 2.5 0 11-5 0 2.5 2.5 0 015 0z"/>

                        </svg>            font-size: 0.75rem;            overflow: hidden;

                    </div>

                    <div>            font-weight: 600;

                        <p style="color: #9ca3af; font-size: 0.875rem; margin: 0;">Total Users</p>

                        <p style="color: white; font-size: 2rem; font-weight: 700; margin: 0;">            text-transform: uppercase;        }            pointer-events: none;        body::before {

                            {{ isset($stats['total_users']) ? $stats['total_users'] : 0 }}

                        </p>        }

                        <p style="color: #10b981; font-size: 0.75rem; margin: 0;">

                            {{ isset($stats['active_users']) ? $stats['active_users'] : 0 }} active

                        </p>

                    </div>        .status-failed {

                </div>

            </div>            background: rgba(239, 68, 68, 0.2);        .stat-card::before {            z-index: -1;            content: '';



            <div class="stat-card">            color: #ef4444;

                <div style="display: flex; align-items: center;">

                    <div style="width: 3rem; height: 3rem; background: linear-gradient(135deg, #06b6d4, #0891b2); border-radius: 0.75rem; display: flex; align-items: center; justify-content: center; margin-right: 1rem;">            border: 1px solid rgba(239, 68, 68, 0.3);            content: '';

                        <svg style="width: 1.5rem; height: 1.5rem; color: white;" fill="none" stroke="currentColor" viewBox="0 0 24 24">

                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>            padding: 0.25rem 0.75rem;

                        </svg>

                    </div>            border-radius: 9999px;            position: absolute;        }            position: fixed;

                    <div>

                        <p style="color: #9ca3af; font-size: 0.875rem; margin: 0;">Total Requests</p>            font-size: 0.75rem;

                        <p style="color: white; font-size: 2rem; font-weight: 700; margin: 0;">

                            {{ isset($stats['total_requests']) ? $stats['total_requests'] : 0 }}            font-weight: 600;            top: 0;

                        </p>

                        <p style="color: #06b6d4; font-size: 0.75rem; margin: 0;">All time</p>            text-transform: uppercase;

                    </div>

                </div>        }            left: -100%;            top: 0;

            </div>



            <div class="stat-card">

                <div style="display: flex; align-items: center;">        .dropdown {            width: 100%;

                    <div style="width: 3rem; height: 3rem; background: linear-gradient(135deg, #f59e0b, #d97706); border-radius: 0.75rem; display: flex; align-items: center; justify-content: center; margin-right: 1rem;">

                        <svg style="width: 1.5rem; height: 1.5rem; color: white;" fill="none" stroke="currentColor" viewBox="0 0 24 24">            position: relative;

                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>

                        </svg>            display: inline-block;            height: 100%;        .glass {            left: 0;

                    </div>

                    <div>        }

                        <p style="color: #9ca3af; font-size: 0.875rem; margin: 0;">Pending</p>

                        <p style="color: white; font-size: 2rem; font-weight: 700; margin: 0;">            background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.1), transparent);

                            {{ isset($stats['pending_requests']) ? $stats['pending_requests'] : 0 }}

                        </p>        .dropdown-content {

                        <p style="color: #f59e0b; font-size: 0.75rem; margin: 0;">Awaiting review</p>

                    </div>            display: none;            transition: left 0.5s ease;            background: rgba(255, 255, 255, 0.1);            width: 100%;

                </div>

            </div>            position: absolute;



            <div class="stat-card">            right: 0;        }

                <div style="display: flex; align-items: center;">

                    <div style="width: 3rem; height: 3rem; background: linear-gradient(135deg, #8b5cf6, #7c3aed); border-radius: 0.75rem; display: flex; align-items: center; justify-content: center; margin-right: 1rem;">            background: rgba(255, 255, 255, 0.1);

                        <svg style="width: 1.5rem; height: 1.5rem; color: white;" fill="none" stroke="currentColor" viewBox="0 0 24 24">

                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/>            backdrop-filter: blur(20px);            backdrop-filter: blur(20px);            height: 100%;

                        </svg>

                    </div>            min-width: 160px;

                    <div>

                        <p style="color: #9ca3af; font-size: 0.875rem; margin: 0;">Running</p>            border: 1px solid rgba(255, 255, 255, 0.2);        .stat-card:hover {

                        <p style="color: white; font-size: 2rem; font-weight: 700; margin: 0;">

                            {{ isset($stats['running_requests']) ? $stats['running_requests'] : 0 }}            border-radius: 0.5rem;

                        </p>

                        <p style="color: #8b5cf6; font-size: 0.75rem; margin: 0;">In progress</p>            z-index: 1000;            transform: translateY(-5px);            border: 1px solid rgba(255, 255, 255, 0.2);            background-image: 

                    </div>

                </div>            padding: 0.5rem 0;

            </div>

        </div>            margin-top: 0.5rem;            border-color: rgba(255, 255, 255, 0.3);



        <!-- Main Content Grid -->        }

        <div style="display: grid; grid-template-columns: 2fr 1fr; gap: 2rem;" class="grid-responsive">

            <!-- Recent Requests -->            box-shadow: 0 30px 60px rgba(0, 0, 0, 0.3);            box-shadow: 0 25px 50px rgba(0, 0, 0, 0.25);                radial-gradient(circle at 20% 80%, rgba(99, 102, 241, 0.1) 0%, transparent 50%),

            <div class="glass" style="border-radius: 1rem; padding: 1.5rem;">

                <div style="display: flex; align-items: center; justify-content: space-between; margin-bottom: 1.5rem;">        .dropdown:hover .dropdown-content {

                    <h2 style="font-size: 1.25rem; font-weight: 700; color: white; margin: 0;">Recent Requests</h2>

                    <a href="#" class="btn-secondary">View All</a>            display: block;        }

                </div>

                        }

                <div>

                    @if(isset($recent_requests) && $recent_requests->count() > 0)        }                radial-gradient(circle at 80% 20%, rgba(6, 182, 212, 0.1) 0%, transparent 50%),

                        @foreach($recent_requests as $request)

                        <div style="padding: 1rem; background: rgba(255, 255, 255, 0.05); border-radius: 0.5rem; border: 1px solid rgba(255, 255, 255, 0.1); transition: all 0.3s ease; margin-bottom: 1rem;">        .dropdown-item {

                            <div style="display: flex; align-items: center; justify-content: space-between;">

                                <div>            color: white;        .stat-card:hover::before {

                                    <h3 style="color: white; font-weight: 600; margin: 0 0 0.25rem 0;">

                                        {{ $request->target_ip ?: ($request->target_hostname ?: 'Unknown Target') }}            padding: 0.5rem 1rem;

                                    </h3>

                                    <p style="color: #9ca3af; font-size: 0.875rem; margin: 0;">            text-decoration: none;            left: 100%;                radial-gradient(circle at 40% 40%, rgba(139, 92, 246, 0.1) 0%, transparent 50%);

                                        by {{ isset($request->requestedBy) ? $request->requestedBy->name : 'Unknown User' }} • 

                                        {{ $request->created_at->diffForHumans() }}            display: block;

                                    </p>

                                </div>            transition: background-color 0.3s ease;        }

                                <span class="status-{{ $request->status }}">

                                    {{ ucfirst($request->status) }}        }

                                </span>

                            </div>        .text-gradient {            animation: float 20s ease-in-out infinite;

                        </div>

                        @endforeach        .dropdown-item:hover {

                    @else

                        <div style="text-align: center; padding: 3rem 0; color: #9ca3af;">            background: rgba(255, 255, 255, 0.1);        .btn-secondary {

                            <svg style="margin: 0 auto 1rem auto; height: 3rem; width: 3rem;" fill="none" stroke="currentColor" viewBox="0 0 24 24">

                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>        }

                            </svg>

                            <p>No recent requests</p>            background: rgba(255, 255, 255, 0.1);            background: linear-gradient(135deg, #667eea, #764ba2, #f093fb);            pointer-events: none;

                        </div>

                    @endif        @media (max-width: 768px) {

                </div>

            </div>            .grid-responsive {            color: white;



            <!-- System Status -->                grid-template-columns: 1fr !important;

            <div class="glass" style="border-radius: 1rem; padding: 1.5rem;">

                <h2 style="font-size: 1.25rem; font-weight: 700; color: white; margin: 0 0 1.5rem 0;">System Status</h2>            }            border: 1px solid rgba(255, 255, 255, 0.2);            background-size: 300% 300%;            z-index: -1;

                

                <div>        }

                    <div style="display: flex; align-items: center; justify-content: space-between; padding: 0.75rem; background: rgba(16, 185, 129, 0.1); border-radius: 0.5rem; border: 1px solid rgba(16, 185, 129, 0.3); margin-bottom: 1rem;">

                        <div style="display: flex; align-items: center;">            padding: 0.75rem 1.5rem;

                            <div style="width: 0.5rem; height: 0.5rem; background: #10b981; border-radius: 50%; margin-right: 0.5rem;"></div>

                            <span style="color: #d1fae5; font-size: 0.875rem;">System Health</span>        .animation-fadeIn {

                        </div>

                        <span style="color: #10b981; font-weight: 600; font-size: 0.875rem;">Good</span>            animation: fadeIn 0.6s ease-out;            border-radius: 0.5rem;            -webkit-background-clip: text;        }

                    </div>

        }

                    <div style="display: flex; align-items: center; justify-content: space-between; padding: 0.75rem; background: rgba(16, 185, 129, 0.1); border-radius: 0.5rem; border: 1px solid rgba(16, 185, 129, 0.3); margin-bottom: 1rem;">

                        <div style="display: flex; align-items: center;">            font-weight: 600;

                            <div style="width: 0.5rem; height: 0.5rem; background: #10b981; border-radius: 50%; margin-right: 0.5rem;"></div>

                            <span style="color: #d1fae5; font-size: 0.875rem;">Database</span>        @keyframes fadeIn {

                        </div>

                        <span style="color: #10b981; font-weight: 600; font-size: 0.875rem;">Connected</span>            from { opacity: 0; transform: translateY(20px); }            text-decoration: none;            -webkit-text-fill-color: transparent;

                    </div>

            to { opacity: 1; transform: translateY(0); }

                    <div style="display: flex; align-items: center; justify-content: space-between; padding: 0.75rem; background: rgba(251, 191, 36, 0.1); border-radius: 0.5rem; border: 1px solid rgba(251, 191, 36, 0.3); margin-bottom: 1rem;">

                        <div style="display: flex; align-items: center;">        }            display: inline-flex;

                            <div style="width: 0.5rem; height: 0.5rem; background: #fbbf24; border-radius: 50%; margin-right: 0.5rem;"></div>

                            <span style="color: #fef3c7; font-size: 0.875rem;">Storage</span>    </style>

                        </div>

                        <span style="color: #fbbf24; font-weight: 600; font-size: 0.875rem;">75% Used</span></head>            align-items: center;            background-clip: text;        @keyframes float {

                    </div>



                    <div style="padding: 0.75rem; background: rgba(99, 102, 241, 0.1); border-radius: 0.5rem; border: 1px solid rgba(99, 102, 241, 0.3);">

                        <div style="display: flex; align-items: center; justify-content: space-between; margin-bottom: 0.5rem;"><body x-data="adminDashboard()" class="animation-fadeIn">            transition: all 0.3s ease;

                            <span style="color: #e0e7ff; font-size: 0.875rem;">Active Sessions</span>

                            <span style="color: #6366f1; font-weight: 600; font-size: 0.875rem;">12</span>    <!-- Navigation Header -->

                        </div>

                        <div style="width: 100%; height: 0.25rem; background: rgba(99, 102, 241, 0.2); border-radius: 0.125rem; overflow: hidden;">    <header class="glass" style="border-radius: 0; border-left: none; border-right: none; border-top: none;">            cursor: pointer;            animation: gradientShift 4s ease infinite;            0%, 100% { transform: translateY(0px) rotate(0deg); }

                            <div style="width: 60%; height: 100%; background: linear-gradient(90deg, #6366f1, #8b5cf6); border-radius: 0.125rem;"></div>

                        </div>        <nav style="max-width: 80rem; margin: 0 auto; padding: 1rem 2rem;">

                    </div>

                </div>            <div style="display: flex; align-items: center; justify-content: space-between;">            backdrop-filter: blur(10px);

            </div>

        </div>                <div style="display: flex; align-items: center;">



        <!-- Quick Actions -->                    <div style="width: 2.5rem; height: 2.5rem; background: linear-gradient(135deg, #667eea, #764ba2); border-radius: 0.5rem; display: flex; align-items: center; justify-content: center; margin-right: 1rem;">        }        }            50% { transform: translateY(-20px) rotate(180deg); }

        <div style="margin-top: 2rem; border-radius: 1rem; padding: 1.5rem;" class="glass">

            <h2 style="font-size: 1.25rem; font-weight: 700; color: white; margin: 0 0 1.5rem 0;">Quick Actions</h2>                        <svg style="width: 1.5rem; height: 1.5rem; color: white;" fill="none" stroke="currentColor" viewBox="0 0 24 24">

            

            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 1rem;">                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/>

                <a href="#" class="btn-secondary" style="justify-content: center; padding: 1rem;">

                    <svg style="width: 1.25rem; height: 1.25rem; margin-right: 0.5rem;" fill="none" stroke="currentColor" viewBox="0 0 24 24">                        </svg>

                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z"/>

                    </svg>                    </div>        .btn-secondary:hover {        }

                    Manage Users

                </a>                    <span style="font-size: 1.5rem; font-weight: 700; color: white;">AutoPentest</span>

                

                <a href="#" class="btn-secondary" style="justify-content: center; padding: 1rem;">                    <span style="background: rgba(255, 255, 255, 0.2); color: white; font-size: 0.75rem; padding: 0.25rem 0.5rem; border-radius: 0.25rem; margin-left: 0.75rem;">ADMIN</span>            background: rgba(255, 255, 255, 0.2);

                    <svg style="width: 1.25rem; height: 1.25rem; margin-right: 0.5rem;" fill="none" stroke="currentColor" viewBox="0 0 24 24">

                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v10a2 2 0 002 2h8a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/>                </div>

                    </svg>

                    Review Requests            border-color: rgba(255, 255, 255, 0.3);        @keyframes gradientShift {

                </a>

                                <div style="display: flex; align-items: center; gap: 1rem;">

                <button onclick="generateReport()" class="btn-secondary" style="justify-content: center; padding: 1rem;">

                    <svg style="width: 1.25rem; height: 1.25rem; margin-right: 0.5rem;" fill="none" stroke="currentColor" viewBox="0 0 24 24">                    <a href="#" class="nav-link" style="color: white; background: rgba(255, 255, 255, 0.1);">            transform: translateY(-2px);

                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707v11a2 2 0 01-2 2z"/>

                    </svg>                        <svg style="width: 1rem; height: 1rem; margin-right: 0.5rem;" fill="none" stroke="currentColor" viewBox="0 0 24 24">

                    Generate Report

                </a>                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 7v10a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2H5a2 2 0 00-2-2z"/>        }            0%, 100% { background-position: 0% 50%; }        @keyframes glow {

                

                <button onclick="refreshStats()" class="btn-secondary" style="justify-content: center; padding: 1rem;">                        </svg>

                    <svg style="width: 1.25rem; height: 1.25rem; margin-right: 0.5rem;" fill="none" stroke="currentColor" viewBox="0 0 24 24">

                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/>                        Dashboard

                    </svg>

                    Refresh Stats                    </a>

                </a>

            </div>                    <a href="#" class="nav-link">        .nav-link {            50% { background-position: 100% 50%; }            0%, 100% { box-shadow: 0 0 20px rgba(99, 102, 241, 0.3); }

        </div>

    </div>                        <svg style="width: 1rem; height: 1rem; margin-right: 0.5rem;" fill="none" stroke="currentColor" viewBox="0 0 24 24">



    <script>                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197m13.5-9a2.5 2.5 0 11-5 0 2.5 2.5 0 015 0z"/>            color: rgba(255, 255, 255, 0.8);

        function adminDashboard() {

            return {                        </svg>

                init() {

                    console.log('Admin dashboard loaded successfully');                        Users            text-decoration: none;        }            50% { box-shadow: 0 0 30px rgba(99, 102, 241, 0.6), 0 0 40px rgba(6, 182, 212, 0.3); }

                }

            }                    </a>

        }

                    <a href="#" class="nav-link">            padding: 0.5rem 1rem;

        function generateReport() {

            alert('Report generation feature will be implemented soon!');                        <svg style="width: 1rem; height: 1rem; margin-right: 0.5rem;" fill="none" stroke="currentColor" viewBox="0 0 24 24">

        }

                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>            border-radius: 0.5rem;        }

        function refreshStats() {

            location.reload();                        </svg>

        }

    </script>                        Requests            transition: all 0.3s ease;

</body>

</html>                    </a>

            display: flex;        .stat-card {

                    <div class="dropdown">

                        <button class="nav-link" style="cursor: pointer; border: none; background: none;">            align-items: center;

                            <svg style="width: 1rem; height: 1rem; margin-right: 0.5rem;" fill="none" stroke="currentColor" viewBox="0 0 24 24">

                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>        }            background: rgba(255, 255, 255, 0.1);        .animate-glow {

                            </svg>

                            {{ Auth::user()->name }}

                            <svg style="width: 0.75rem; height: 0.75rem; margin-left: 0.5rem;" fill="none" stroke="currentColor" viewBox="0 0 24 24">

                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>        .nav-link:hover {            backdrop-filter: blur(20px);            animation: glow 3s ease-in-out infinite;

                            </svg>

                        </button>            color: white;

                        <div class="dropdown-content">

                            <a href="#" class="dropdown-item">Profile</a>            background: rgba(255, 255, 255, 0.1);            border: 1px solid rgba(255, 255, 255, 0.2);        }

                            <form method="POST" action="{{ route('logout') }}" style="margin: 0;">

                                @csrf        }

                                <button type="submit" class="dropdown-item" style="width: 100%; text-align: left; background: none; border: none; color: white; cursor: pointer;">

                                    Logout            border-radius: 1rem;

                                </button>

                            </form>        .status-indicator {

                        </div>

                    </div>            display: inline-flex;            padding: 1.5rem;        .glass {

                </div>

            </div>            align-items: center;

        </nav>

    </header>            padding: 0.25rem 0.75rem;            transition: all 0.3s ease;            background: rgba(255, 255, 255, 0.1);



    <div style="max-width: 80rem; margin: 0 auto; padding: 2rem;">            border-radius: 9999px;

        <div style="margin-bottom: 2rem;">

            <h1 class="text-gradient" style="font-size: 3rem; font-weight: 900; margin-bottom: 0.5rem; line-height: 1.1;">            font-size: 0.75rem;            position: relative;            backdrop-filter: blur(10px);

                Admin Dashboard

            </h1>            font-weight: 600;

            <p style="color: #9ca3af; font-size: 1.125rem;">

                Monitor and manage your AutoPentest platform.            text-transform: uppercase;            overflow: hidden;            -webkit-backdrop-filter: blur(10px);

            </p>

        </div>            letter-spacing: 0.05em;



        <!-- Statistics Cards -->        }        }            border: 1px solid rgba(255, 255, 255, 0.1);

        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 1.5rem; margin-bottom: 2rem;">

            <div class="stat-card">

                <div style="display: flex; align-items: center;">

                    <div style="width: 3rem; height: 3rem; background: linear-gradient(135deg, #10b981, #059669); border-radius: 0.75rem; display: flex; align-items: center; justify-content: center; margin-right: 1rem;">        .status-pending {            box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.1), 0 4px 6px -2px rgba(0, 0, 0, 0.05);

                        <svg style="width: 1.5rem; height: 1.5rem; color: white;" fill="none" stroke="currentColor" viewBox="0 0 24 24">

                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197m13.5-9a2.5 2.5 0 11-5 0 2.5 2.5 0 015 0z"/>            background: rgba(251, 191, 36, 0.2);

                        </svg>

                    </div>            color: #fbbf24;        .stat-card::before {        }

                    <div>

                        <p style="color: #9ca3af; font-size: 0.875rem; margin: 0;">Total Users</p>            border: 1px solid rgba(251, 191, 36, 0.3);

                        <p style="color: white; font-size: 2rem; font-weight: 700; margin: 0;">

                            {{ isset($stats['total_users']) ? $stats['total_users'] : 0 }}        }            content: '';

                        </p>

                        <p style="color: #10b981; font-size: 0.75rem; margin: 0;">

                            {{ isset($stats['active_users']) ? $stats['active_users'] : 0 }} active

                        </p>        .status-approved {            position: absolute;        .text-gradient {

                    </div>

                </div>            background: rgba(34, 197, 94, 0.2);

            </div>

            color: #22c55e;            top: 0;            background: linear-gradient(135deg, #6366f1, #06b6d4, #8b5cf6);

            <div class="stat-card">

                <div style="display: flex; align-items: center;">            border: 1px solid rgba(34, 197, 94, 0.3);

                    <div style="width: 3rem; height: 3rem; background: linear-gradient(135deg, #06b6d4, #0891b2); border-radius: 0.75rem; display: flex; align-items: center; justify-content: center; margin-right: 1rem;">

                        <svg style="width: 1.5rem; height: 1.5rem; color: white;" fill="none" stroke="currentColor" viewBox="0 0 24 24">        }            left: -100%;            -webkit-background-clip: text;

                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>

                        </svg>

                    </div>

                    <div>        .status-running {            width: 100%;            -webkit-text-fill-color: transparent;

                        <p style="color: #9ca3af; font-size: 0.875rem; margin: 0;">Total Requests</p>

                        <p style="color: white; font-size: 2rem; font-weight: 700; margin: 0;">            background: rgba(139, 92, 246, 0.2);

                            {{ isset($stats['total_requests']) ? $stats['total_requests'] : 0 }}

                        </p>            color: #8b5cf6;            height: 100%;            background-clip: text;

                        <p style="color: #06b6d4; font-size: 0.75rem; margin: 0;">All time</p>

                    </div>            border: 1px solid rgba(139, 92, 246, 0.3);

                </div>

            </div>        }            background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.1), transparent);            animation: gradient-shift 3s ease-in-out infinite;



            <div class="stat-card">

                <div style="display: flex; align-items: center;">

                    <div style="width: 3rem; height: 3rem; background: linear-gradient(135deg, #f59e0b, #d97706); border-radius: 0.75rem; display: flex; align-items: center; justify-content: center; margin-right: 1rem;">        .status-completed {            transition: left 0.5s ease;        }

                        <svg style="width: 1.5rem; height: 1.5rem; color: white;" fill="none" stroke="currentColor" viewBox="0 0 24 24">

                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>            background: rgba(16, 185, 129, 0.2);

                        </svg>

                    </div>            color: #10b981;        }

                    <div>

                        <p style="color: #9ca3af; font-size: 0.875rem; margin: 0;">Pending</p>            border: 1px solid rgba(16, 185, 129, 0.3);

                        <p style="color: white; font-size: 2rem; font-weight: 700; margin: 0;">

                            {{ isset($stats['pending_requests']) ? $stats['pending_requests'] : 0 }}        }        @keyframes gradient-shift {

                        </p>

                        <p style="color: #f59e0b; font-size: 0.75rem; margin: 0;">Awaiting review</p>

                    </div>

                </div>        .status-failed {        .stat-card:hover {            0%, 100% { filter: hue-rotate(0deg); }

            </div>

            background: rgba(239, 68, 68, 0.2);

            <div class="stat-card">

                <div style="display: flex; align-items: center;">            color: #ef4444;            transform: translateY(-5px);            50% { filter: hue-rotate(90deg); }

                    <div style="width: 3rem; height: 3rem; background: linear-gradient(135deg, #8b5cf6, #7c3aed); border-radius: 0.75rem; display: flex; align-items: center; justify-content: center; margin-right: 1rem;">

                        <svg style="width: 1.5rem; height: 1.5rem; color: white;" fill="none" stroke="currentColor" viewBox="0 0 24 24">            border: 1px solid rgba(239, 68, 68, 0.3);

                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/>

                        </svg>        }            border-color: rgba(255, 255, 255, 0.3);        }

                    </div>

                    <div>

                        <p style="color: #9ca3af; font-size: 0.875rem; margin: 0;">Running</p>

                        <p style="color: white; font-size: 2rem; font-weight: 700; margin: 0;">        .dropdown {            box-shadow: 0 30px 60px rgba(0, 0, 0, 0.3);

                            {{ isset($stats['running_requests']) ? $stats['running_requests'] : 0 }}

                        </p>            position: relative;

                        <p style="color: #8b5cf6; font-size: 0.75rem; margin: 0;">In progress</p>

                    </div>            display: inline-block;        }        .btn-primary {

                </div>

            </div>        }

        </div>

            display: inline-flex;

        <!-- Main Content Grid -->

        <div style="display: grid; grid-template-columns: 2fr 1fr; gap: 2rem;" class="grid-responsive">        .dropdown-content {

            <!-- Recent Requests -->

            <div class="glass" style="border-radius: 1rem; padding: 1.5rem;">            display: none;        .stat-card:hover::before {            align-items: center;

                <div style="display: flex; align-items: center; justify-content: space-between; margin-bottom: 1.5rem;">

                    <h2 style="font-size: 1.25rem; font-weight: 700; color: white; margin: 0;">Recent Requests</h2>            position: absolute;

                    <a href="#" class="btn-secondary">View All</a>

                </div>            right: 0;            left: 100%;            padding: 0.75rem 1.5rem;

                

                <div>            background: rgba(255, 255, 255, 0.1);

                    @if(isset($recent_requests) && $recent_requests->count() > 0)

                        @foreach($recent_requests as $request)            backdrop-filter: blur(20px);        }            background: linear-gradient(135deg, #6366f1 0%, #8b5cf6 100%);

                        <div style="padding: 1rem; background: rgba(255, 255, 255, 0.05); border-radius: 0.5rem; border: 1px solid rgba(255, 255, 255, 0.1); transition: all 0.3s ease; margin-bottom: 1rem;">

                            <div style="display: flex; align-items: center; justify-content: space-between;">            min-width: 160px;

                                <div>

                                    <h3 style="color: white; font-weight: 600; margin: 0 0 0.25rem 0;">            border: 1px solid rgba(255, 255, 255, 0.2);            color: white;

                                        {{ $request->target_ip ?: ($request->target_hostname ?: 'Unknown Target') }}

                                    </h3>            border-radius: 0.5rem;

                                    <p style="color: #9ca3af; font-size: 0.875rem; margin: 0;">

                                        by {{ isset($request->requestedBy) ? $request->requestedBy->name : 'Unknown User' }} •             z-index: 1000;        .btn-primary {            font-weight: 600;

                                        {{ $request->created_at->diffForHumans() }}

                                    </p>            padding: 0.5rem 0;

                                </div>

                                <span class="status-{{ $request->status }}">            margin-top: 0.5rem;            background: linear-gradient(135deg, #667eea, #764ba2);            text-decoration: none;

                                    {{ ucfirst($request->status) }}

                                </span>        }

                            </div>

                        </div>            color: white;            border-radius: 0.75rem;

                        @endforeach

                    @else        .dropdown:hover .dropdown-content {

                        <div style="text-align: center; padding: 3rem 0; color: #9ca3af;">

                            <svg style="margin: 0 auto 1rem auto; height: 3rem; width: 3rem;" fill="none" stroke="currentColor" viewBox="0 0 24 24">            display: block;            border: none;            border: 1px solid rgba(99, 102, 241, 0.3);

                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>

                            </svg>        }

                            <p>No recent requests</p>

                        </div>            padding: 0.75rem 1.5rem;            transition: all 0.3s ease;

                    @endif

                </div>        .dropdown-item {

            </div>

            color: white;            border-radius: 0.5rem;            box-shadow: 0 4px 15px rgba(99, 102, 241, 0.2);

            <!-- System Status -->

            <div class="glass" style="border-radius: 1rem; padding: 1.5rem;">            padding: 0.5rem 1rem;

                <h2 style="font-size: 1.25rem; font-weight: 700; color: white; margin: 0 0 1.5rem 0;">System Status</h2>

                            text-decoration: none;            font-weight: 600;            font-size: 0.875rem;

                <div>

                    <div style="display: flex; align-items: center; justify-content: space-between; padding: 0.75rem; background: rgba(16, 185, 129, 0.1); border-radius: 0.5rem; border: 1px solid rgba(16, 185, 129, 0.3); margin-bottom: 1rem;">            display: block;

                        <div style="display: flex; align-items: center;">

                            <div style="width: 0.5rem; height: 0.5rem; background: #10b981; border-radius: 50%; margin-right: 0.5rem;"></div>            transition: background-color 0.3s ease;            text-decoration: none;        }

                            <span style="color: #d1fae5; font-size: 0.875rem;">System Health</span>

                        </div>        }

                        <span style="color: #10b981; font-weight: 600; font-size: 0.875rem;">Good</span>

                    </div>            display: inline-flex;



                    <div style="display: flex; align-items: center; justify-content: space-between; padding: 0.75rem; background: rgba(16, 185, 129, 0.1); border-radius: 0.5rem; border: 1px solid rgba(16, 185, 129, 0.3); margin-bottom: 1rem;">        .dropdown-item:hover {

                        <div style="display: flex; align-items: center;">

                            <div style="width: 0.5rem; height: 0.5rem; background: #10b981; border-radius: 50%; margin-right: 0.5rem;"></div>            background: rgba(255, 255, 255, 0.1);            align-items: center;        .btn-primary:hover {

                            <span style="color: #d1fae5; font-size: 0.875rem;">Database</span>

                        </div>        }

                        <span style="color: #10b981; font-weight: 600; font-size: 0.875rem;">Connected</span>

                    </div>            transition: all 0.3s ease;            transform: translateY(-2px);



                    <div style="display: flex; align-items: center; justify-content: space-between; padding: 0.75rem; background: rgba(251, 191, 36, 0.1); border-radius: 0.5rem; border: 1px solid rgba(251, 191, 36, 0.3); margin-bottom: 1rem;">        @media (max-width: 768px) {

                        <div style="display: flex; align-items: center;">

                            <div style="width: 0.5rem; height: 0.5rem; background: #fbbf24; border-radius: 50%; margin-right: 0.5rem;"></div>            .grid-responsive {            cursor: pointer;            box-shadow: 0 8px 25px rgba(99, 102, 241, 0.3);

                            <span style="color: #fef3c7; font-size: 0.875rem;">Storage</span>

                        </div>                grid-template-columns: 1fr;

                        <span style="color: #fbbf24; font-weight: 600; font-size: 0.875rem;">75% Used</span>

                    </div>            }            box-shadow: 0 4px 15px rgba(102, 126, 234, 0.4);            background: linear-gradient(135deg, #4f46e5 0%, #7c3aed 100%);



                    <div style="padding: 0.75rem; background: rgba(99, 102, 241, 0.1); border-radius: 0.5rem; border: 1px solid rgba(99, 102, 241, 0.3);">            

                        <div style="display: flex; align-items: center; justify-content: space-between; margin-bottom: 0.5rem;">

                            <span style="color: #e0e7ff; font-size: 0.875rem;">Active Sessions</span>            .text-gradient {        }        }

                            <span style="color: #6366f1; font-weight: 600; font-size: 0.875rem;">12</span>

                        </div>                font-size: 2rem;

                        <div style="width: 100%; height: 0.25rem; background: rgba(99, 102, 241, 0.2); border-radius: 0.125rem; overflow: hidden;">

                            <div style="width: 60%; height: 100%; background: linear-gradient(90deg, #6366f1, #8b5cf6); border-radius: 0.125rem;"></div>            }

                        </div>

                    </div>        }

                </div>

            </div>        .btn-primary:hover {        .btn-secondary {

        </div>

        .animation-fadeIn {

        <!-- Quick Actions -->

        <div style="margin-top: 2rem; border-radius: 1rem; padding: 1.5rem;" class="glass">            animation: fadeIn 0.6s ease-out;            transform: translateY(-2px);            display: inline-flex;

            <h2 style="font-size: 1.25rem; font-weight: 700; color: white; margin: 0 0 1.5rem 0;">Quick Actions</h2>

                    }

            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 1rem;">

                <a href="#" class="btn-secondary" style="justify-content: center; padding: 1rem;">            box-shadow: 0 8px 25px rgba(102, 126, 234, 0.6);            align-items: center;

                    <svg style="width: 1.25rem; height: 1.25rem; margin-right: 0.5rem;" fill="none" stroke="currentColor" viewBox="0 0 24 24">

                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z"/>        @keyframes fadeIn {

                    </svg>

                    Manage Users            from {        }            padding: 0.5rem 1rem;

                </a>

                                opacity: 0;

                <a href="#" class="btn-secondary" style="justify-content: center; padding: 1rem;">

                    <svg style="width: 1.25rem; height: 1.25rem; margin-right: 0.5rem;" fill="none" stroke="currentColor" viewBox="0 0 24 24">                transform: translateY(20px);            background: rgba(255, 255, 255, 0.05);

                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v10a2 2 0 002 2h8a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/>

                    </svg>            }

                    Review Requests

                </a>            to {        .btn-secondary {            color: #e2e8f0;

                

                <button onclick="generateReport()" class="btn-secondary" style="justify-content: center; padding: 1rem;">                opacity: 1;

                    <svg style="width: 1.25rem; height: 1.25rem; margin-right: 0.5rem;" fill="none" stroke="currentColor" viewBox="0 0 24 24">

                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707v11a2 2 0 01-2 2z"/>                transform: translateY(0);            background: rgba(255, 255, 255, 0.1);            font-weight: 500;

                    </svg>

                    Generate Report            }

                </a>

                        }            color: white;            text-decoration: none;

                <button onclick="refreshStats()" class="btn-secondary" style="justify-content: center; padding: 1rem;">

                    <svg style="width: 1.25rem; height: 1.25rem; margin-right: 0.5rem;" fill="none" stroke="currentColor" viewBox="0 0 24 24">    </style>

                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/>

                    </svg></head>            border: 1px solid rgba(255, 255, 255, 0.2);            border-radius: 0.75rem;

                    Refresh Stats

                </a>

            </div>

        </div><body x-data="adminDashboard()" class="animation-fadeIn">            padding: 0.75rem 1.5rem;            border: 1px solid rgba(255, 255, 255, 0.1);

    </div>

    <!-- Navigation Header -->

    <script>

        function adminDashboard() {    <header class="glass" style="border-radius: 0; border-left: none; border-right: none; border-top: none;">            border-radius: 0.5rem;            transition: all 0.3s ease;

            return {

                init() {        <nav style="max-width: 80rem; margin: 0 auto; padding: 1rem 2rem;">

                    console.log('Admin dashboard loaded successfully');

                }            <div style="display: flex; align-items: center; justify-content: space-between;">            font-weight: 600;            font-size: 0.75rem;

            }

        }                <!-- Logo -->



        function generateReport() {                <div style="display: flex; align-items: center;">            text-decoration: none;        }

            alert('Report generation feature will be implemented soon!');

        }                    <div style="width: 2.5rem; height: 2.5rem; background: linear-gradient(135deg, #667eea, #764ba2); border-radius: 0.5rem; display: flex; align-items: center; justify-content: center; margin-right: 1rem;">



        function refreshStats() {                        <svg style="width: 1.5rem; height: 1.5rem; color: white;" fill="none" stroke="currentColor" viewBox="0 0 24 24">            display: inline-flex;

            location.reload();

        }                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/>

    </script>

</body>                        </svg>            align-items: center;        .btn-secondary:hover {

</html>
                    </div>

                    <span style="font-size: 1.5rem; font-weight: 700; color: white;">AutoPentest</span>            transition: all 0.3s ease;            background: rgba(255, 255, 255, 0.1);

                    <span style="background: rgba(255, 255, 255, 0.2); color: white; font-size: 0.75rem; padding: 0.25rem 0.5rem; border-radius: 0.25rem; margin-left: 0.75rem;">ADMIN</span>

                </div>            cursor: pointer;            color: white;



                <!-- Navigation Links -->            backdrop-filter: blur(10px);            border-color: rgba(99, 102, 241, 0.3);

                <div style="display: flex; align-items: center; gap: 1rem;">

                    <a href="{{ route('admin.dashboard') }}" class="nav-link" style="color: white; background: rgba(255, 255, 255, 0.1);">        }        }

                        <svg style="width: 1rem; height: 1rem; margin-right: 0.5rem;" fill="none" stroke="currentColor" viewBox="0 0 24 24">

                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 7v10a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2H5a2 2 0 00-2-2z"/>

                        </svg>

                        Dashboard        .btn-secondary:hover {        .spinner {

                    </a>

                    <a href="{{ route('admin.users') }}" class="nav-link">            background: rgba(255, 255, 255, 0.2);            width: 2rem;

                        <svg style="width: 1rem; height: 1rem; margin-right: 0.5rem;" fill="none" stroke="currentColor" viewBox="0 0 24 24">

                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197m13.5-9a2.5 2.5 0 11-5 0 2.5 2.5 0 015 0z"/>            border-color: rgba(255, 255, 255, 0.3);            height: 2rem;

                        </svg>

                        Users            transform: translateY(-2px);            border: 3px solid rgba(255, 255, 255, 0.2);

                    </a>

                    <a href="{{ route('admin.pentest') }}" class="nav-link">        }            border-top: 3px solid #6366f1;

                        <svg style="width: 1rem; height: 1rem; margin-right: 0.5rem;" fill="none" stroke="currentColor" viewBox="0 0 24 24">

                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>            border-radius: 50%;

                        </svg>

                        Requests        .nav-link {            animation: spin 1s linear infinite;

                    </a>

            color: rgba(255, 255, 255, 0.8);        }

                    <!-- User Dropdown -->

                    <div class="dropdown">            text-decoration: none;

                        <button class="nav-link" style="cursor: pointer; border: none; background: none;">

                            <svg style="width: 1rem; height: 1rem; margin-right: 0.5rem;" fill="none" stroke="currentColor" viewBox="0 0 24 24">            padding: 0.5rem 1rem;        @keyframes spin {

                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>

                            </svg>            border-radius: 0.5rem;            0% { transform: rotate(0deg); }

                            {{ Auth::user()->name }}

                            <svg style="width: 0.75rem; height: 0.75rem; margin-left: 0.5rem;" fill="none" stroke="currentColor" viewBox="0 0 24 24">            transition: all 0.3s ease;            100% { transform: rotate(360deg); }

                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>

                            </svg>            display: flex;        }

                        </button>

                        <div class="dropdown-content">            align-items: center;

                            <a href="#" class="dropdown-item">Profile</a>

                            <form method="POST" action="{{ route('logout') }}" style="margin: 0;">        }        .stat-card {

                                @csrf

                                <button type="submit" class="dropdown-item" style="width: 100%; text-align: left; background: none; border: none; color: white; cursor: pointer;">            background: rgba(255, 255, 255, 0.1);

                                    Logout

                                </button>        .nav-link:hover {            backdrop-filter: blur(10px);

                            </form>

                        </div>            color: white;            -webkit-backdrop-filter: blur(10px);

                    </div>

                </div>            background: rgba(255, 255, 255, 0.1);            border: 1px solid rgba(255, 255, 255, 0.1);

            </div>

        </nav>        }            border-radius: 1rem;

    </header>

            padding: 1.5rem;

    <div style="max-width: 80rem; margin: 0 auto; padding: 2rem;">

        <!-- Page Header -->        .status-indicator {            transition: all 0.3s ease;

        <div style="margin-bottom: 2rem;">

            <h1 class="text-gradient" style="font-size: 3rem; font-weight: 900; margin-bottom: 0.5rem; line-height: 1.1;">            display: inline-flex;            position: relative;

                Admin Dashboard

            </h1>            align-items: center;            overflow: hidden;

            <p style="color: #9ca3af; font-size: 1.125rem;">

                Monitor and manage your AutoPentest platform.            padding: 0.25rem 0.75rem;        }

            </p>

        </div>            border-radius: 9999px;



        <!-- Stats Cards Grid -->            font-size: 0.75rem;        .stat-card:hover {

        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 1.5rem; margin-bottom: 2rem;">

            <!-- Total Users -->            font-weight: 600;            transform: translateY(-5px);

            <div class="stat-card">

                <div style="display: flex; align-items: center;">            text-transform: uppercase;            box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.1), 0 10px 10px -5px rgba(0, 0, 0, 0.04), 0 0 20px rgba(99, 102, 241, 0.1);

                    <div style="width: 3rem; height: 3rem; background: linear-gradient(135deg, #10b981, #059669); border-radius: 0.75rem; display: flex; align-items: center; justify-content: center; margin-right: 1rem;">

                        <svg style="width: 1.5rem; height: 1.5rem; color: white;" fill="none" stroke="currentColor" viewBox="0 0 24 24">            letter-spacing: 0.05em;            border-color: rgba(99, 102, 241, 0.3);

                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197m13.5-9a2.5 2.5 0 11-5 0 2.5 2.5 0 015 0z"/>

                        </svg>        }        }

                    </div>

                    <div>

                        <p style="color: #9ca3af; font-size: 0.875rem; margin: 0;">Total Users</p>

                        <p style="color: white; font-size: 2rem; font-weight: 700; margin: 0;">{{ isset($stats) ? $stats['total_users'] : 0 }}</p>        .status-pending {        .stat-card::before {

                        <p style="color: #10b981; font-size: 0.75rem; margin: 0;">{{ isset($stats) ? $stats['active_users'] : 0 }} active</p>

                    </div>            background: rgba(251, 191, 36, 0.2);            content: '';

                </div>

            </div>            color: #fbbf24;            position: absolute;



            <!-- Total Requests -->            border: 1px solid rgba(251, 191, 36, 0.3);            top: 0;

            <div class="stat-card">

                <div style="display: flex; align-items: center;">        }            left: -100%;

                    <div style="width: 3rem; height: 3rem; background: linear-gradient(135deg, #06b6d4, #0891b2); border-radius: 0.75rem; display: flex; align-items: center; justify-content: center; margin-right: 1rem;">

                        <svg style="width: 1.5rem; height: 1.5rem; color: white;" fill="none" stroke="currentColor" viewBox="0 0 24 24">            width: 100%;

                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>

                        </svg>        .status-approved {            height: 100%;

                    </div>

                    <div>            background: rgba(34, 197, 94, 0.2);            background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.1), transparent);

                        <p style="color: #9ca3af; font-size: 0.875rem; margin: 0;">Total Requests</p>

                        <p style="color: white; font-size: 2rem; font-weight: 700; margin: 0;">{{ isset($stats) ? $stats['total_requests'] : 0 }}</p>            color: #22c55e;            transition: left 0.5s ease;

                        <p style="color: #06b6d4; font-size: 0.75rem; margin: 0;">All time</p>

                    </div>            border: 1px solid rgba(34, 197, 94, 0.3);        }

                </div>

            </div>        }



            <!-- Pending Requests -->        .stat-card:hover::before {

            <div class="stat-card">

                <div style="display: flex; align-items: center;">        .status-running {            left: 100%;

                    <div style="width: 3rem; height: 3rem; background: linear-gradient(135deg, #f59e0b, #d97706); border-radius: 0.75rem; display: flex; align-items: center; justify-content: center; margin-right: 1rem;">

                        <svg style="width: 1.5rem; height: 1.5rem; color: white;" fill="none" stroke="currentColor" viewBox="0 0 24 24">            background: rgba(139, 92, 246, 0.2);        }

                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>

                        </svg>            color: #8b5cf6;    </style>

                    </div>

                    <div>            border: 1px solid rgba(139, 92, 246, 0.3);</head>

                        <p style="color: #9ca3af; font-size: 0.875rem; margin: 0;">Pending</p>

                        <p style="color: white; font-size: 2rem; font-weight: 700; margin: 0;">{{ isset($stats) ? $stats['pending_requests'] : 0 }}</p>        }<body x-data="adminDashboard()">

                        <p style="color: #f59e0b; font-size: 0.75rem; margin: 0;">Awaiting review</p>

                    </div>    <!-- Header Navigation -->

                </div>

            </div>        .status-completed {    <header style="position: sticky; top: 0; z-index: 50; padding: 1rem 2rem;" class="glass">



            <!-- Running Tests -->            background: rgba(16, 185, 129, 0.2);        <nav style="max-width: 80rem; margin: 0 auto; display: flex; align-items: center; justify-content: space-between;">

            <div class="stat-card">

                <div style="display: flex; align-items: center;">            color: #10b981;            <!-- Logo & Brand -->

                    <div style="width: 3rem; height: 3rem; background: linear-gradient(135deg, #8b5cf6, #7c3aed); border-radius: 0.75rem; display: flex; align-items: center; justify-content: center; margin-right: 1rem;">

                        <svg style="width: 1.5rem; height: 1.5rem; color: white;" fill="none" stroke="currentColor" viewBox="0 0 24 24">            border: 1px solid rgba(16, 185, 129, 0.3);            <div style="display: flex; align-items: center;">

                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/>

                        </svg>        }                <a href="{{ route('welcome') }}" style="display: flex; align-items: center; text-decoration: none;">

                    </div>

                    <div>                    <div style="width: 2.5rem; height: 2.5rem; background: linear-gradient(135deg, #6366f1, #4338ca); border-radius: 0.75rem; display: flex; align-items: center; justify-content: center; box-shadow: 0 20px 40px rgba(99, 102, 241, 0.3); margin-right: 0.75rem;" class="animate-glow">

                        <p style="color: #9ca3af; font-size: 0.875rem; margin: 0;">Running</p>

                        <p style="color: white; font-size: 2rem; font-weight: 700; margin: 0;">{{ isset($stats) ? $stats['running_requests'] : 0 }}</p>        .status-failed {                        <svg style="width: 1.5rem; height: 1.5rem; color: white;" fill="none" stroke="currentColor" viewBox="0 0 24 24">

                        <p style="color: #8b5cf6; font-size: 0.75rem; margin: 0;">In progress</p>

                    </div>            background: rgba(239, 68, 68, 0.2);                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/>

                </div>

            </div>            color: #ef4444;                        </svg>

        </div>

            border: 1px solid rgba(239, 68, 68, 0.3);                    </div>

        <!-- Main Content Grid -->

        <div style="display: grid; grid-template-columns: 2fr 1fr; gap: 2rem;" class="grid-responsive">        }                    <span style="font-size: 1.25rem; font-weight: 700; color: white;">AutoPentest</span>

            <!-- Recent Requests -->

            <div class="glass" style="border-radius: 1rem; padding: 1.5rem;">                </a>

                <div style="display: flex; align-items: center; justify-content: space-between; margin-bottom: 1.5rem;">

                    <h2 style="font-size: 1.25rem; font-weight: 700; color: white; margin: 0;">Recent Requests</h2>        .dropdown {            </div>

                    <a href="#" class="btn-secondary">View All</a>

                </div>            position: relative;

                

                <div style="space-y: 1rem;">            display: inline-block;            <!-- Navigation Links -->

                    @if(isset($recent_requests) && $recent_requests->count() > 0)

                        @foreach($recent_requests as $request)        }            <div style="display: flex; align-items: center; gap: 1rem;">

                        <div style="padding: 1rem; background: rgba(255, 255, 255, 0.05); border-radius: 0.5rem; border: 1px solid rgba(255, 255, 255, 0.1); transition: all 0.3s ease; margin-bottom: 1rem;"

                             onmouseover="this.style.background='rgba(255, 255, 255, 0.1)'; this.style.borderColor='rgba(99, 102, 241, 0.3)';"                <nav style="display: flex; gap: 0.5rem;">

                             onmouseout="this.style.background='rgba(255, 255, 255, 0.05)'; this.style.borderColor='rgba(255, 255, 255, 0.1)';">

                            <div style="display: flex; align-items: center; justify-content: space-between;">        .dropdown-content {                    <a href="{{ route('admin.dashboard') }}" class="btn-primary">

                                <div>

                                    <h3 style="color: white; font-weight: 600; margin: 0 0 0.25rem 0;">            display: none;                        <svg style="width: 1rem; height: 1rem; margin-right: 0.5rem;" fill="none" stroke="currentColor" viewBox="0 0 24 24">

                                        {{ $request->target_ip ?: $request->target_hostname ?: 'Unknown Target' }}

                                    </h3>            position: absolute;                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/>

                                    <p style="color: #9ca3af; font-size: 0.875rem; margin: 0;">

                                        by {{ $request->requestedBy->name ?? 'Unknown User' }} •             right: 0;                        </svg>

                                        {{ $request->created_at->diffForHumans() }}

                                    </p>            background: rgba(255, 255, 255, 0.1);                        Dashboard

                                </div>

                                <span class="status-indicator status-{{ $request->status }}">            backdrop-filter: blur(20px);                    </a>

                                    {{ ucfirst($request->status) }}

                                </span>            min-width: 160px;                    <a href="{{ route('admin.users') }}" class="btn-secondary">

                            </div>

                        </div>            border: 1px solid rgba(255, 255, 255, 0.2);                        <svg style="width: 1rem; height: 1rem; margin-right: 0.5rem;" fill="none" stroke="currentColor" viewBox="0 0 24 24">

                        @endforeach

                    @else            border-radius: 0.5rem;                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197m13.5-9a2.5 2.5 0 11-5 0 2.5 2.5 0 015 0z"/>

                        <div style="text-align: center; padding: 3rem 0; color: #9ca3af;">

                            <svg style="margin: 0 auto 1rem auto; height: 3rem; width: 3rem;" fill="none" stroke="currentColor" viewBox="0 0 24 24">            z-index: 1000;                        </svg>

                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>

                            </svg>            padding: 0.5rem 0;                        Users

                            <p>No recent requests</p>

                        </div>            margin-top: 0.5rem;                    </a>

                    @endif

                </div>        }                    <a href="{{ route('admin.pentest') }}" class="btn-secondary">

            </div>

                        <svg style="width: 1rem; height: 1rem; margin-right: 0.5rem;" fill="none" stroke="currentColor" viewBox="0 0 24 24">

            <!-- System Status -->

            <div class="glass" style="border-radius: 1rem; padding: 1.5rem;">        .dropdown:hover .dropdown-content {                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>

                <h2 style="font-size: 1.25rem; font-weight: 700; color: white; margin: 0 0 1.5rem 0;">System Status</h2>

                            display: block;                        </svg>

                <div style="space-y: 1rem;">

                    <!-- System Health -->        }                        Pentest Requests

                    <div style="display: flex; align-items: center; justify-content: space-between; padding: 0.75rem; background: rgba(16, 185, 129, 0.1); border-radius: 0.5rem; border: 1px solid rgba(16, 185, 129, 0.3); margin-bottom: 1rem;">

                        <div style="display: flex; align-items: center;">                    </a>

                            <div style="width: 0.5rem; height: 0.5rem; background: #10b981; border-radius: 50%; margin-right: 0.5rem;"></div>

                            <span style="color: #d1fae5; font-size: 0.875rem;">System Health</span>        .dropdown-item {                </nav>

                        </div>

                        <span style="color: #10b981; font-weight: 600; font-size: 0.875rem;">Good</span>            color: white;

                    </div>

            padding: 0.5rem 1rem;                <!-- User Menu & Logout -->

                    <!-- Database -->

                    <div style="display: flex; align-items: center; justify-content: space-between; padding: 0.75rem; background: rgba(16, 185, 129, 0.1); border-radius: 0.5rem; border: 1px solid rgba(16, 185, 129, 0.3); margin-bottom: 1rem;">            text-decoration: none;                <div style="display: flex; align-items: center; gap: 1rem;">

                        <div style="display: flex; align-items: center;">

                            <div style="width: 0.5rem; height: 0.5rem; background: #10b981; border-radius: 50%; margin-right: 0.5rem;"></div>            display: block;                    <div style="color: #9ca3af; font-size: 0.875rem;">

                            <span style="color: #d1fae5; font-size: 0.875rem;">Database</span>

                        </div>            transition: background-color 0.3s ease;                        Welcome, <span style="color: #818cf8; font-weight: 600;">{{ Auth::user()->name }}</span>

                        <span style="color: #10b981; font-weight: 600; font-size: 0.875rem;">Connected</span>

                    </div>        }                    </div>



                    <!-- Storage -->                    <form method="POST" action="{{ route('logout') }}" style="display: inline;">

                    <div style="display: flex; align-items: center; justify-content: space-between; padding: 0.75rem; background: rgba(251, 191, 36, 0.1); border-radius: 0.5rem; border: 1px solid rgba(251, 191, 36, 0.3); margin-bottom: 1rem;">

                        <div style="display: flex; align-items: center;">        .dropdown-item:hover {                        @csrf

                            <div style="width: 0.5rem; height: 0.5rem; background: #fbbf24; border-radius: 50%; margin-right: 0.5rem;"></div>

                            <span style="color: #fef3c7; font-size: 0.875rem;">Storage</span>            background: rgba(255, 255, 255, 0.1);                        <button type="submit" 

                        </div>

                        <span style="color: #fbbf24; font-weight: 600; font-size: 0.875rem;">75% Used</span>        }                                style="color: #f87171; background: transparent; border: 1px solid rgba(248, 113, 113, 0.3); border-radius: 0.5rem; padding: 0.5rem 1rem; font-size: 0.875rem; cursor: pointer; transition: all 0.3s ease;"

                    </div>

                                onmouseover="this.style.background='rgba(248, 113, 113, 0.1)'; this.style.borderColor='rgba(248, 113, 113, 0.5)';"

                    <!-- Active Sessions -->

                    <div style="padding: 0.75rem; background: rgba(99, 102, 241, 0.1); border-radius: 0.5rem; border: 1px solid rgba(99, 102, 241, 0.3);">        @media (max-width: 768px) {                                onmouseout="this.style.background='transparent'; this.style.borderColor='rgba(248, 113, 113, 0.3)';">

                        <div style="display: flex; align-items: center; justify-content: space-between; margin-bottom: 0.5rem;">

                            <span style="color: #e0e7ff; font-size: 0.875rem;">Active Sessions</span>            .grid-responsive {                            <svg style="width: 1rem; height: 1rem; display: inline; margin-right: 0.5rem;" fill="none" stroke="currentColor" viewBox="0 0 24 24">

                            <span style="color: #6366f1; font-weight: 600; font-size: 0.875rem;">{{ isset($stats) ? $stats['active_sessions'] : 0 }}</span>

                        </div>                grid-template-columns: 1fr;                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/>

                        <div style="width: 100%; height: 0.25rem; background: rgba(99, 102, 241, 0.2); border-radius: 0.125rem; overflow: hidden;">

                            <div style="width: 60%; height: 100%; background: linear-gradient(90deg, #6366f1, #8b5cf6); border-radius: 0.125rem;"></div>            }                            </svg>

                        </div>

                    </div>                                        Logout

                </div>

            </div>            .text-gradient {                        </button>

        </div>

                font-size: 2rem;                    </form>

        <!-- Quick Actions -->

        <div style="margin-top: 2rem;" class="glass" style="border-radius: 1rem; padding: 1.5rem;">            }                </div>

            <h2 style="font-size: 1.25rem; font-weight: 700; color: white; margin: 0 0 1.5rem 0;">Quick Actions</h2>

                    }            </div>

            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 1rem;">

                <a href="#" class="btn-secondary" style="justify-content: center; padding: 1rem;">        </nav>

                    <svg style="width: 1.25rem; height: 1.25rem; margin-right: 0.5rem;" fill="none" stroke="currentColor" viewBox="0 0 24 24">

                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z"/>        .animation-fadeIn {    </header>

                    </svg>

                    Manage Users            animation: fadeIn 0.6s ease-out;

                </a>

                        }    <div style="max-width: 80rem; margin: 0 auto; padding: 2rem;">

                <a href="#" class="btn-secondary" style="justify-content: center; padding: 1rem;">

                    <svg style="width: 1.25rem; height: 1.25rem; margin-right: 0.5rem;" fill="none" stroke="currentColor" viewBox="0 0 24 24">        <!-- Page Header -->

                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v10a2 2 0 002 2h8a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/>

                    </svg>        @keyframes fadeIn {        <div style="margin-bottom: 2rem;">

                    Review Requests

                </a>            from {            <h1 class="text-gradient" style="font-size: 3rem; font-weight: 900; margin-bottom: 0.5rem; line-height: 1.1;">

                

                <button onclick="generateReport()" class="btn-secondary" style="justify-content: center; padding: 1rem; cursor: pointer;">                opacity: 0;                Admin Dashboard

                    <svg style="width: 1.25rem; height: 1.25rem; margin-right: 0.5rem;" fill="none" stroke="currentColor" viewBox="0 0 24 24">

                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707v11a2 2 0 01-2 2z"/>                transform: translateY(20px);            </h1>

                    </svg>

                    Generate Report            }            <p style="color: #9ca3af; font-size: 1.125rem;">

                </a>

                            to {                Monitor and manage your AutoPentest platform.

                <button onclick="refreshStats()" class="btn-secondary" style="justify-content: center; padding: 1rem; cursor: pointer;">

                    <svg style="width: 1.25rem; height: 1.25rem; margin-right: 0.5rem;" fill="none" stroke="currentColor" viewBox="0 0 24 24">                opacity: 1;            </p>

                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/>

                    </svg>                transform: translateY(0);        </div>

                    Refresh Stats

                </a>            }

            </div>

        </div>        }        <!-- Stats Cards Grid -->

    </div>

    </style>        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 1.5rem; margin-bottom: 2rem;">

    <script>

        function adminDashboard() {</head>            <!-- Total Users -->

            return {

                init() {            <div class="stat-card">

                    console.log('Admin dashboard loaded');

                }<body x-data="adminDashboard()" class="animation-fadeIn">                <div style="display: flex; align-items: center;">

            }

        }    <!-- Navigation Header -->                    <div style="width: 3rem; height: 3rem; background: linear-gradient(135deg, #10b981, #059669); border-radius: 0.75rem; display: flex; align-items: center; justify-content: center; margin-right: 1rem;">



        function generateReport() {    <header class="glass" style="border-radius: 0; border-left: none; border-right: none; border-top: none;">                        <svg style="width: 1.5rem; height: 1.5rem; color: white;" fill="none" stroke="currentColor" viewBox="0 0 24 24">

            alert('Report generation feature will be implemented soon!');

        }        <nav style="max-width: 80rem; margin: 0 auto; padding: 1rem 2rem;">                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197m13.5-9a2.5 2.5 0 11-5 0 2.5 2.5 0 015 0z"/>



        function refreshStats() {            <div style="display: flex; align-items: center; justify-content: space-between;">                        </svg>

            location.reload();

        }                <!-- Logo -->                    </div>

    </script>

</body>                <div style="display: flex; align-items: center;">                    <div>

</html>
                    <div style="width: 2.5rem; height: 2.5rem; background: linear-gradient(135deg, #667eea, #764ba2); border-radius: 0.5rem; display: flex; align-items: center; justify-content: center; margin-right: 1rem;">                        <p style="color: #9ca3af; font-size: 0.875rem; margin: 0;">Total Users</p>

                        <svg style="width: 1.5rem; height: 1.5rem; color: white;" fill="none" stroke="currentColor" viewBox="0 0 24 24">                        <p style="color: white; font-size: 2rem; font-weight: 700; margin: 0;">{{ $stats['total_users'] ?? 0 }}</p>

                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/>                        <p style="color: #10b981; font-size: 0.75rem; margin: 0;">{{ $stats['active_users'] ?? 0 }} active</p>

                        </svg>                    </div>

                    </div>                </div>

                    <span style="font-size: 1.5rem; font-weight: 700; color: white;">AutoPentest</span>            </div>

                    <span style="background: rgba(255, 255, 255, 0.2); color: white; font-size: 0.75rem; padding: 0.25rem 0.5rem; border-radius: 0.25rem; margin-left: 0.75rem;">ADMIN</span>

                </div>            <!-- Total Requests -->

            <div class="stat-card">

                <!-- Navigation Links -->                <div style="display: flex; align-items: center;">

                <div style="display: flex; align-items: center; gap: 1rem;">                    <div style="width: 3rem; height: 3rem; background: linear-gradient(135deg, #06b6d4, #0891b2); border-radius: 0.75rem; display: flex; align-items: center; justify-content: center; margin-right: 1rem;">

                    <a href="{{ route('admin.dashboard') }}" class="nav-link" style="color: white; background: rgba(255, 255, 255, 0.1);">                        <svg style="width: 1.5rem; height: 1.5rem; color: white;" fill="none" stroke="currentColor" viewBox="0 0 24 24">

                        <svg style="width: 1rem; height: 1rem; margin-right: 0.5rem;" fill="none" stroke="currentColor" viewBox="0 0 24 24">                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>

                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 7v10a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2H5a2 2 0 00-2-2z"/>                        </svg>

                        </svg>                    </div>

                        Dashboard                    <div>

                    </a>                        <p style="color: #9ca3af; font-size: 0.875rem; margin: 0;">Total Requests</p>

                    <a href="{{ route('admin.users') }}" class="nav-link">                        <p style="color: white; font-size: 2rem; font-weight: 700; margin: 0;">{{ $stats['total_requests'] ?? 0 }}</p>

                        <svg style="width: 1rem; height: 1rem; margin-right: 0.5rem;" fill="none" stroke="currentColor" viewBox="0 0 24 24">                        <p style="color: #06b6d4; font-size: 0.75rem; margin: 0;">All time</p>

                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197m13.5-9a2.5 2.5 0 11-5 0 2.5 2.5 0 015 0z"/>                    </div>

                        </svg>                </div>

                        Users            </div>

                    </a>

                    <a href="{{ route('admin.pentest') }}" class="nav-link">            <!-- Pending Requests -->

                        <svg style="width: 1rem; height: 1rem; margin-right: 0.5rem;" fill="none" stroke="currentColor" viewBox="0 0 24 24">            <div class="stat-card">

                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>                <div style="display: flex; align-items: center;">

                        </svg>                    <div style="width: 3rem; height: 3rem; background: linear-gradient(135deg, #f59e0b, #d97706); border-radius: 0.75rem; display: flex; align-items: center; justify-content: center; margin-right: 1rem;">

                        Requests                        <svg style="width: 1.5rem; height: 1.5rem; color: white;" fill="none" stroke="currentColor" viewBox="0 0 24 24">

                    </a>                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>

                        </svg>

                    <!-- User Dropdown -->                    </div>

                    <div class="dropdown">                    <div>

                        <button class="nav-link" style="cursor: pointer;">                        <p style="color: #9ca3af; font-size: 0.875rem; margin: 0;">Pending</p>

                            <svg style="width: 1rem; height: 1rem; margin-right: 0.5rem;" fill="none" stroke="currentColor" viewBox="0 0 24 24">                        <p style="color: white; font-size: 2rem; font-weight: 700; margin: 0;">{{ $stats['pending_requests'] ?? 0 }}</p>

                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>                        <p style="color: #f59e0b; font-size: 0.75rem; margin: 0;">Awaiting review</p>

                            </svg>                    </div>

                            {{ Auth::user()->name }}                </div>

                            <svg style="width: 0.75rem; height: 0.75rem; margin-left: 0.5rem;" fill="none" stroke="currentColor" viewBox="0 0 24 24">            </div>

                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>

                            </svg>            <!-- Running Tests -->

                        </button>            <div class="stat-card">

                        <div class="dropdown-content">                <div style="display: flex; align-items: center;">

                            <a href="{{ route('profile.edit') }}" class="dropdown-item">Profile</a>                    <div style="width: 3rem; height: 3rem; background: linear-gradient(135deg, #8b5cf6, #7c3aed); border-radius: 0.75rem; display: flex; align-items: center; justify-content: center; margin-right: 1rem;">

                            <form method="POST" action="{{ route('logout') }}" style="margin: 0;">                        <svg style="width: 1.5rem; height: 1.5rem; color: white;" fill="none" stroke="currentColor" viewBox="0 0 24 24">

                                @csrf                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/>

                                <button type="submit" class="dropdown-item" style="width: 100%; text-align: left; background: none; border: none; color: white; cursor: pointer;">                        </svg>

                                    Logout                    </div>

                                </button>                    <div>

                            </form>                        <p style="color: #9ca3af; font-size: 0.875rem; margin: 0;">Running</p>

                        </div>                        <p style="color: white; font-size: 2rem; font-weight: 700; margin: 0;">{{ $stats['running_requests'] ?? 0 }}</p>

                    </div>                        <p style="color: #8b5cf6; font-size: 0.75rem; margin: 0;">In progress</p>

                </div>                    </div>

            </div>                </div>

        </nav>            </div>

    </header>        </div>

                        <div class="ml-5 w-0 flex-1">

    <div style="max-width: 80rem; margin: 0 auto; padding: 2rem;">                            <dl>

        <!-- Page Header -->                                <dt class="text-sm font-medium text-gray-400 truncate">Total Users</dt>

        <div style="margin-bottom: 2rem;">                                <dd class="text-2xl font-bold text-white group-hover:text-royal-400 transition-colors duration-300">{{ $stats['total_users'] }}</dd>

            <h1 class="text-gradient" style="font-size: 3rem; font-weight: 900; margin-bottom: 0.5rem; line-height: 1.1;">                            </dl>

                Admin Dashboard                        </div>

            </h1>                    </div>

            <p style="color: #9ca3af; font-size: 1.125rem;">                </div>

                Monitor and manage your AutoPentest platform.                <div class="bg-dark-700/30 px-5 py-3 border-t border-dark-600">

            </p>                    <div class="text-sm">

        </div>                        <span class="text-green-400 font-semibold">{{ $stats['active_users'] }}</span>

                        <span class="text-gray-400"> active users</span>

        <!-- Stats Cards Grid -->                    </div>

        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 1.5rem; margin-bottom: 2rem;">                </div>

            <!-- Total Users -->            </div>

            <div class="stat-card">

                <div style="display: flex; align-items: center;">            <!-- Total Requests -->

                    <div style="width: 3rem; height: 3rem; background: linear-gradient(135deg, #10b981, #059669); border-radius: 0.75rem; display: flex; align-items: center; justify-content: center; margin-right: 1rem;">            <div class="bg-dark-800/50 backdrop-blur-sm overflow-hidden shadow-2xl rounded-xl border border-dark-700 hover:border-cyan-500/30 transition-all duration-300 group">

                        <svg style="width: 1.5rem; height: 1.5rem; color: white;" fill="none" stroke="currentColor" viewBox="0 0 24 24">                <div class="p-6">

                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197m13.5-9a2.5 2.5 0 11-5 0 2.5 2.5 0 015 0z"/>                    <div class="flex items-center">

                        </svg>                        <div class="flex-shrink-0">

                    </div>                            <div class="h-12 w-12 rounded-xl bg-gradient-to-br from-cyan-500 to-royal-500 flex items-center justify-center shadow-lg group-hover:shadow-cyan-500/25 transition-all duration-300">

                    <div>                                <svg class="h-6 w-6 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor">

                        <p style="color: #9ca3af; font-size: 0.875rem; margin: 0;">Total Users</p>                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />

                        <p style="color: white; font-size: 2rem; font-weight: 700; margin: 0;">{{ $stats['total_users'] ?? 0 }}</p>                                </svg>

                        <p style="color: #10b981; font-size: 0.75rem; margin: 0;">{{ $stats['active_users'] ?? 0 }} active</p>                            </div>

                    </div>                        </div>

                </div>                        <div class="ml-5 w-0 flex-1">

            </div>                            <dl>

                                <dt class="text-sm font-medium text-gray-400 truncate">Total Requests</dt>

            <!-- Total Requests -->                                <dd class="text-2xl font-bold text-white group-hover:text-cyan-400 transition-colors duration-300">{{ $stats['total_requests'] }}</dd>

            <div class="stat-card">                            </dl>

                <div style="display: flex; align-items: center;">                        </div>

                    <div style="width: 3rem; height: 3rem; background: linear-gradient(135deg, #06b6d4, #0891b2); border-radius: 0.75rem; display: flex; align-items: center; justify-content: center; margin-right: 1rem;">                    </div>

                        <svg style="width: 1.5rem; height: 1.5rem; color: white;" fill="none" stroke="currentColor" viewBox="0 0 24 24">                </div>

                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>            </div>

                        </svg>

                    </div>            <!-- Pending Requests -->

                    <div>            <div class="bg-dark-800/50 backdrop-blur-sm overflow-hidden shadow-2xl rounded-xl border border-dark-700 hover:border-yellow-500/30 transition-all duration-300 group">

                        <p style="color: #9ca3af; font-size: 0.875rem; margin: 0;">Total Requests</p>                <div class="p-6">

                        <p style="color: white; font-size: 2rem; font-weight: 700; margin: 0;">{{ $stats['total_requests'] ?? 0 }}</p>                    <div class="flex items-center">

                        <p style="color: #06b6d4; font-size: 0.75rem; margin: 0;">All time</p>                        <div class="flex-shrink-0">

                    </div>                            <div class="h-12 w-12 rounded-xl bg-gradient-to-br from-yellow-500 to-orange-500 flex items-center justify-center shadow-lg group-hover:shadow-yellow-500/25 transition-all duration-300">

                </div>                                <svg class="h-6 w-6 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor">

            </div>                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />

                                </svg>

            <!-- Pending Requests -->                            </div>

            <div class="stat-card">                        </div>

                <div style="display: flex; align-items: center;">                        <div class="ml-5 w-0 flex-1">

                    <div style="width: 3rem; height: 3rem; background: linear-gradient(135deg, #f59e0b, #d97706); border-radius: 0.75rem; display: flex; align-items: center; justify-content: center; margin-right: 1rem;">                            <dl>

                        <svg style="width: 1.5rem; height: 1.5rem; color: white;" fill="none" stroke="currentColor" viewBox="0 0 24 24">                                <dt class="text-sm font-medium text-gray-400 truncate">Pending</dt>

                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>                                <dd class="text-2xl font-bold text-white group-hover:text-yellow-400 transition-colors duration-300">{{ $stats['pending_requests'] }}</dd>

                        </svg>                            </dl>

                    </div>                        </div>

                    <div>                    </div>

                        <p style="color: #9ca3af; font-size: 0.875rem; margin: 0;">Pending</p>                </div>

                        <p style="color: white; font-size: 2rem; font-weight: 700; margin: 0;">{{ $stats['pending_requests'] ?? 0 }}</p>            </div>

                        <p style="color: #f59e0b; font-size: 0.75rem; margin: 0;">Awaiting review</p>

                    </div>            <!-- Running Tests -->

                </div>            <div class="bg-dark-800/50 backdrop-blur-sm overflow-hidden shadow-2xl rounded-xl border border-dark-700 hover:border-green-500/30 transition-all duration-300 group">

            </div>                <div class="p-6">

                    <div class="flex items-center">

            <!-- Running Tests -->                        <div class="flex-shrink-0">

            <div class="stat-card">                            <div class="h-12 w-12 rounded-xl bg-gradient-to-br from-green-500 to-emerald-500 flex items-center justify-center shadow-lg group-hover:shadow-green-500/25 transition-all duration-300">

                <div style="display: flex; align-items: center;">                                <svg class="h-6 w-6 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor">

                    <div style="width: 3rem; height: 3rem; background: linear-gradient(135deg, #8b5cf6, #7c3aed); border-radius: 0.75rem; display: flex; align-items: center; justify-content: center; margin-right: 1rem;">                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z" />

                        <svg style="width: 1.5rem; height: 1.5rem; color: white;" fill="none" stroke="currentColor" viewBox="0 0 24 24">                                </svg>

                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/>                            </div>

                        </svg>                        </div>

                    </div>                        <div class="ml-5 w-0 flex-1">

                    <div>                            <dl>

                        <p style="color: #9ca3af; font-size: 0.875rem; margin: 0;">Running</p>                                <dt class="text-sm font-medium text-gray-400 truncate">Running</dt>

                        <p style="color: white; font-size: 2rem; font-weight: 700; margin: 0;">{{ $stats['running_requests'] ?? 0 }}</p>                                <dd class="text-2xl font-bold text-white group-hover:text-green-400 transition-colors duration-300">{{ $stats['running_requests'] }}</dd>

                        <p style="color: #8b5cf6; font-size: 0.75rem; margin: 0;">In progress</p>                            </dl>

                    </div>                        </div>

                </div>                    </div>

            </div>                </div>

        </div>            </div>

        </div>

        <!-- Main Content Grid -->

        <div style="display: grid; grid-template-columns: 2fr 1fr; gap: 2rem;" class="grid-responsive">        <!-- Main Content Grid -->

            <!-- Recent Requests -->        <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">

            <div class="glass" style="border-radius: 1rem; padding: 1.5rem;">            <!-- Recent Requests -->

                <div style="display: flex; align-items: center; justify-content: space-between; margin-bottom: 1.5rem;">            <div class="bg-dark-800/50 backdrop-blur-sm shadow-2xl rounded-xl border border-dark-700">

                    <h2 style="font-size: 1.25rem; font-weight: 700; color: white; margin: 0;">Recent Requests</h2>                <div class="px-6 py-4 border-b border-dark-600">

                    <a href="{{ route('admin.pentest') }}" class="btn-secondary">View All</a>                    <h3 class="text-lg font-semibold text-white flex items-center">

                </div>                        <svg class="w-5 h-5 mr-2 text-royal-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">

                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>

                <div style="space-y: 1rem;">                        </svg>

                    @if(isset($recent_requests) && $recent_requests->count() > 0)                        Recent Requests

                        @foreach($recent_requests as $request)                            <svg class="h-6 w-6 text-blue-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">

                        <div style="padding: 1rem; background: rgba(255, 255, 255, 0.05); border-radius: 0.5rem; border: 1px solid rgba(255, 255, 255, 0.1); transition: all 0.3s ease; margin-bottom: 1rem;"                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z" />

                             onmouseover="this.style.background='rgba(255, 255, 255, 0.1)'; this.style.borderColor='rgba(99, 102, 241, 0.3)';"                            </svg>

                             onmouseout="this.style.background='rgba(255, 255, 255, 0.05)'; this.style.borderColor='rgba(255, 255, 255, 0.1)';">                        </div>

                            <div style="display: flex; align-items: center; justify-content: space-between;">                        <div class="ml-5 w-0 flex-1">

                                <div>                            <dl>

                                    <h3 style="color: white; font-weight: 600; margin: 0 0 0.25rem 0;">                                <dt class="text-sm font-medium text-gray-500 truncate">Running</dt>

                                        {{ $request->target_ip ?: $request->target_hostname ?: 'Unknown Target' }}                                <dd class="text-lg font-medium text-gray-900">{{ $stats['running_requests'] }}</dd>

                                    </h3>                            </dl>

                                    <p style="color: #9ca3af; font-size: 0.875rem; margin: 0;">                        </div>

                                        by {{ $request->requestedBy->name ?? 'Unknown User' }} •                     </div>

                                        {{ $request->created_at->diffForHumans() }}                </div>

                                    </p>            </div>

                                </div>        </div>

                                <span class="status-indicator status-{{ $request->status }}">

                                    {{ ucfirst($request->status) }}        <!-- Recent Activity -->

                                </span>        <div class="grid grid-cols-1 gap-6 lg:grid-cols-2">

                            </div>            <!-- Recent Users -->

                        </div>            <div class="bg-white shadow rounded-lg">

                        @endforeach                <div class="px-4 py-5 sm:p-6">

                    @else                    <h3 class="text-lg leading-6 font-medium text-gray-900 mb-4">Recent Users</h3>

                        <div style="text-align: center; padding: 3rem 0; color: #9ca3af;">                    <div class="flow-root">

                            <svg style="margin: 0 auto 1rem auto; height: 3rem; width: 3rem;" fill="none" stroke="currentColor" viewBox="0 0 24 24">                        <ul class="-my-2 divide-y divide-gray-200">

                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>                            @foreach($recent_users as $user)

                            </svg>                            <li class="py-2 flex items-center justify-between">

                            <p>No recent requests</p>                                <div class="flex items-center">

                        </div>                                    <div class="flex-shrink-0">

                    @endif                                        <div class="h-8 w-8 rounded-full bg-gray-200 flex items-center justify-center">

                </div>                                            <span class="text-sm font-medium text-gray-700">{{ substr($user->name, 0, 1) }}</span>

            </div>                                        </div>

                                    </div>

            <!-- System Status -->                                    <div class="ml-3">

            <div class="glass" style="border-radius: 1rem; padding: 1.5rem;">                                        <p class="text-sm font-medium text-gray-900">{{ $user->name }}</p>

                <h2 style="font-size: 1.25rem; font-weight: 700; color: white; margin: 0 0 1.5rem 0;">System Status</h2>                                        <p class="text-sm text-gray-500">{{ $user->email }}</p>

                                                    </div>

                <div style="space-y: 1rem;">                                </div>

                    <!-- System Health -->                                <div class="flex items-center space-x-2">

                    <div style="display: flex; align-items: center; justify-content: space-between; padding: 0.75rem; background: rgba(16, 185, 129, 0.1); border-radius: 0.5rem; border: 1px solid rgba(16, 185, 129, 0.3); margin-bottom: 1rem;">                                    <span class="px-2 py-1 text-xs font-medium rounded-full {{ $user->getRoleBadgeClass() }}">

                        <div style="display: flex; align-items: center;">                                        {{ ucfirst($user->role) }}

                            <div style="width: 0.5rem; height: 0.5rem; background: #10b981; border-radius: 50%; margin-right: 0.5rem;"></div>                                    </span>

                            <span style="color: #d1fae5; font-size: 0.875rem;">System Health</span>                                    @if($user->is_active)

                        </div>                                        <span class="w-2 h-2 bg-green-400 rounded-full"></span>

                        <span style="color: #10b981; font-weight: 600; font-size: 0.875rem;">Good</span>                                    @else

                    </div>                                        <span class="w-2 h-2 bg-red-400 rounded-full"></span>

                                    @endif

                    <!-- Database -->                                </div>

                    <div style="display: flex; align-items: center; justify-content: space-between; padding: 0.75rem; background: rgba(16, 185, 129, 0.1); border-radius: 0.5rem; border: 1px solid rgba(16, 185, 129, 0.3); margin-bottom: 1rem;">                            </li>

                        <div style="display: flex; align-items: center;">                            @endforeach

                            <div style="width: 0.5rem; height: 0.5rem; background: #10b981; border-radius: 50%; margin-right: 0.5rem;"></div>                        </ul>

                            <span style="color: #d1fae5; font-size: 0.875rem;">Database</span>                    </div>

                        </div>                    <div class="mt-4">

                        <span style="color: #10b981; font-weight: 600; font-size: 0.875rem;">Connected</span>                        <a href="{{ route('admin.users') }}" class="text-sm font-medium text-primary-600 hover:text-primary-500">

                    </div>                            View all users →

                        </a>

                    <!-- Storage -->                    </div>

                    <div style="display: flex; align-items: center; justify-content: space-between; padding: 0.75rem; background: rgba(251, 191, 36, 0.1); border-radius: 0.5rem; border: 1px solid rgba(251, 191, 36, 0.3); margin-bottom: 1rem;">                </div>

                        <div style="display: flex; align-items: center;">            </div>

                            <div style="width: 0.5rem; height: 0.5rem; background: #fbbf24; border-radius: 50%; margin-right: 0.5rem;"></div>

                            <span style="color: #fef3c7; font-size: 0.875rem;">Storage</span>            <!-- Recent Requests -->

                        </div>            <div class="bg-white shadow rounded-lg">

                        <span style="color: #fbbf24; font-weight: 600; font-size: 0.875rem;">75% Used</span>                <div class="px-4 py-5 sm:p-6">

                    </div>                    <h3 class="text-lg leading-6 font-medium text-gray-900 mb-4">Recent Pentest Requests</h3>

                    <div class="flow-root">

                    <!-- Active Sessions -->                        <ul class="-my-2 divide-y divide-gray-200">

                    <div style="padding: 0.75rem; background: rgba(99, 102, 241, 0.1); border-radius: 0.5rem; border: 1px solid rgba(99, 102, 241, 0.3);">                            @foreach($recent_requests->take(5) as $request)

                        <div style="display: flex; align-items: center; justify-content: space-between; margin-bottom: 0.5rem;">                            <li class="py-2">

                            <span style="color: #e0e7ff; font-size: 0.875rem;">Active Sessions</span>                                <div class="flex items-center justify-between">

                            <span style="color: #6366f1; font-weight: 600; font-size: 0.875rem;">{{ $stats['active_sessions'] ?? 0 }}</span>                                    <div class="flex-1 min-w-0">

                        </div>                                        <p class="text-sm font-medium text-gray-900 truncate">

                        <div style="width: 100%; height: 0.25rem; background: rgba(99, 102, 241, 0.2); border-radius: 0.125rem; overflow: hidden;">                                            {{ $request->target_ip ?: $request->target_hostname ?: 'Unknown Target' }}

                            <div style="width: 60%; height: 100%; background: linear-gradient(90deg, #6366f1, #8b5cf6); border-radius: 0.125rem;"></div>                                        </p>

                        </div>                                        <p class="text-sm text-gray-500">

                    </div>                                            by {{ $request->creator->name ?? 'Unknown' }} • 

                </div>                                            {{ $request->created_at->diffForHumans() }}

            </div>                                        </p>

        </div>                                    </div>

                                    <div class="flex-shrink-0">

        <!-- Quick Actions -->                                        <span class="px-2 py-1 text-xs font-medium rounded-full {{ $request->getStatusBadgeClass() }}">

        <div style="margin-top: 2rem;" class="glass" style="border-radius: 1rem; padding: 1.5rem;">                                            {{ ucfirst($request->status) }}

            <h2 style="font-size: 1.25rem; font-weight: 700; color: white; margin: 0 0 1.5rem 0;">Quick Actions</h2>                                        </span>

                                                </div>

            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 1rem;">                                </div>

                <a href="{{ route('admin.users') }}" class="btn-secondary" style="justify-content: center; padding: 1rem;">                            </li>

                    <svg style="width: 1.25rem; height: 1.25rem; margin-right: 0.5rem;" fill="none" stroke="currentColor" viewBox="0 0 24 24">                            @endforeach

                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z"/>                        </ul>

                    </svg>                    </div>

                    Manage Users                    <div class="mt-4">

                </a>                        <a href="{{ route('admin.pentest') }}" class="text-sm font-medium text-primary-600 hover:text-primary-500">

                                            View all requests →

                <a href="{{ route('admin.pentest') }}" class="btn-secondary" style="justify-content: center; padding: 1rem;">                        </a>

                    <svg style="width: 1.25rem; height: 1.25rem; margin-right: 0.5rem;" fill="none" stroke="currentColor" viewBox="0 0 24 24">                    </div>

                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v10a2 2 0 002 2h8a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/>                </div>

                    </svg>            </div>

                    Review Requests        </div>

                </a>    </div>

                </div>

                <button onclick="generateReport()" class="btn-secondary" style="justify-content: center; padding: 1rem; cursor: pointer;">

                    <svg style="width: 1.25rem; height: 1.25rem; margin-right: 0.5rem;" fill="none" stroke="currentColor" viewBox="0 0 24 24"><script>

                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707v11a2 2 0 01-2 2z"/>function adminDashboard() {

                    </svg>    return {

                    Generate Report        // Add any dashboard-specific functionality here

                </a>        init() {

                            console.log('Admin dashboard loaded');

                <button onclick="refreshStats()" class="btn-secondary" style="justify-content: center; padding: 1rem; cursor: pointer;">        }

                    <svg style="width: 1.25rem; height: 1.25rem; margin-right: 0.5rem;" fill="none" stroke="currentColor" viewBox="0 0 24 24">    };

                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/>}

                    </svg></script>

                    Refresh Stats@endsection
                </a>
            </div>
        </div>
    </div>

    <script>
        function adminDashboard() {
            return {
                init() {
                    console.log('Admin dashboard loaded');
                },

                getRequestStatusStyle(status) {
                    const styles = {
                        'pending': 'background: rgba(251, 191, 36, 0.2); color: #fbbf24; border: 1px solid rgba(251, 191, 36, 0.3);',
                        'approved': 'background: rgba(34, 197, 94, 0.2); color: #22c55e; border: 1px solid rgba(34, 197, 94, 0.3);',
                        'queued': 'background: rgba(99, 102, 241, 0.2); color: #6366f1; border: 1px solid rgba(99, 102, 241, 0.3);',
                        'running': 'background: rgba(139, 92, 246, 0.2); color: #8b5cf6; border: 1px solid rgba(139, 92, 246, 0.3);',
                        'completed': 'background: rgba(16, 185, 129, 0.2); color: #10b981; border: 1px solid rgba(16, 185, 129, 0.3);',
                        'failed': 'background: rgba(239, 68, 68, 0.2); color: #ef4444; border: 1px solid rgba(239, 68, 68, 0.3);',
                        'cancelled': 'background: rgba(107, 114, 128, 0.2); color: #6b7280; border: 1px solid rgba(107, 114, 128, 0.3);'
                    };
                    return styles[status] || styles.pending;
                }
            }
        }

        function generateReport() {
            alert('Report generation feature will be implemented soon!');
        }

        function refreshStats() {
            location.reload();
        }
    </script>
</body>
</html>