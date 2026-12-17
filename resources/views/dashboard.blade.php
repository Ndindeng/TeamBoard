@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')

    <div class="topbar">
        <h1>Dashboard</h1>
        <span>Internal Company Portal</span>
    </div>

    <div class="welcome">
        <h2>Welcome to TeamBoard</h2>
        <p>Your Central Work Place For Employee Information, Company Announcements and Shared Documents.</p>
    </div>

    <div class="cards">
        <div class="card">
            <h3>Total Employees</h3>
            <p>0</p>
            </div>

        
            <div class="card">
                <h3>Announcements</h3>
                <p>0</p>
            </div>


            <div class="card">
                <h3>Shared Documents</h3>
                <p>0</p>
            </div>

            <div class="card">
                <h3>Departments</h3>
                <p>0</p>
            </div>
        </div>

        <div class="section">
            <h2>Recent Announcements</h2>
                <p>No recent announcements have been published yet.</p>
        </div>

        <div class="section">
            <h2>Recently Shared Documents</h2>
            <p>No documents have been shared recently.</p>
        </div>

        
@endsection