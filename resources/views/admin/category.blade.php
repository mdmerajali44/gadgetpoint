@extends('admin.layouts.app')

@section('title', 'Category')

@section('page-title', 'Category Management')

@section('content')

    <!-- Category Cards -->
    <section class="cards">

        <div class="card bg1">
            <h3>Electronics</h3>
            <p>120 Products</p>
        </div>

        <div class="card bg2">
            <h3>Fashion</h3>
            <p>95 Products</p>
        </div>

        <div class="card bg3">
            <h3>Furniture</h3>
            <p>60 Products</p>
        </div>

        <div class="card bg4">
            <h3>Groceries</h3>
            <p>140 Products</p>
        </div>

        <div class="card bg5">
            <h3>Books</h3>
            <p>85 Products</p>
        </div>

        <div class="card bg6">
            <h3>Sports</h3>
            <p>45 Products</p>
        </div>

        <div class="card bg7">
            <h3>Beauty</h3>
            <p>70 Products</p>
        </div>

        <div class="card bg8">
            <h3>Toys</h3>
            <p>35 Products</p>
        </div>

        <div class="card bg9">
            <h3>Medicine</h3>
            <p>55 Products</p>
        </div>

        <div class="card bg10">
            <h3>Shoes</h3>
            <p>90 Products</p>
        </div>

        <div class="card bg11">
            <h3>Mobile</h3>
            <p>150 Products</p>
        </div>

        <div class="card bg12">
            <h3>Accessories</h3>
            <p>65 Products</p>
        </div>

    </section>

    <!-- Chart Row -->
    <section class="content">

        <div class="chart-box">
            <canvas id="barChart"></canvas>
        </div>

        <div class="progress-box">

            <div class="circle">
                <svg>
                    <circle cx="70" cy="70" r="55"></circle>
                    <circle id="progress" cx="70" cy="70" r="55"></circle>
                </svg>

                <div class="number">
                    45%
                </div>
            </div>

            <button type="button">
                Check Now
            </button>

        </div>

    </section>

    <!-- Bottom Section -->
    <section class="bottom">

        <div class="area-chart">
            <canvas id="areaChart"></canvas>
        </div>

        <div class="calendar">

            <h3 id="monthYear"></h3>

            <table>
                <thead>
                    <tr>
                        <th>Sun</th>
                        <th>Mon</th>
                        <th>Tue</th>
                        <th>Wed</th>
                        <th>Thu</th>
                        <th>Fri</th>
                        <th>Sat</th>
                    </tr>
                </thead>

                <tbody id="calendarBody"></tbody>
            </table>

        </div>

    </section>

@endsection