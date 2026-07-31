@extends('layouts.app')
@section("title","Category List")
@section("content")
  <!-- KPI Cards -->
<div class="cards">
    <div class="card-single">
        <div>
            <h1>54</h1>
            <span>Customers</span>
        </div>
        <div><span class="la la-users"></span></div>
    </div>
    <div class="card-single">
        <div>
            <h1>79</h1>
            <span>Projects</span>
        </div>
        <div><span class="la la-clipboard"></span></div>
    </div>
    <div class="card-single">
        <div>
            <h1>124</h1>
            <span>Orders</span>
        </div>
        <div><span class="la la-shopping-bag"></span></div>
    </div>
    <div class="card-single">
        <div>
            <h1>$6k</h1>
            <span>Income</span>
        </div>
        <div><span class="la la-google-wallet"></span></div>
    </div>
</div>
@endsection

