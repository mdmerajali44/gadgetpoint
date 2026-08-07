@extends('admin.layouts.app')

@section('title', 'Dashboard')

@section('page-title', 'Dashboard User')

@section('content')

    <!-- Cards -->
    <section class="cards index-cards">

        <div class="card earning index-card">

            <div class="top">
                <span>Earning</span>
                <i class="fa-solid fa-dollar-sign"></i>
            </div>

            <h2>$628</h2>

        </div>

        <div class="card index-card">

            <div class="top">
                <span>Share</span>
                <i class="fa-solid fa-share-nodes"></i>
            </div>

            <h2>2434</h2>

        </div>

        <div class="card index-card">

            <div class="top">
                <span>Likes</span>
                <i class="fa-solid fa-thumbs-up"></i>
            </div>

            <h2>1259</h2>

        </div>

        <div class="card index-card">

            <div class="top">
                <span>Rating</span>
                <i class="fa-solid fa-star"></i>
            </div>

            <h2>8.5</h2>

        </div>

    </section>

    <!-- Chart Row -->
    <section class="content index-content">

        <div class="chart-box index-chart-box">

            <canvas id="barChart"></canvas>

        </div>

        <div class="progress-box index-progress-box">

            <div class="circle index-circle">

                <svg>
                    <circle cx="70" cy="70" r="55"></circle>
                    <circle id="progress" cx="70" cy="70" r="55"></circle>
                </svg>

                <div class="number index-number">
                    45%
                </div>

            </div>

            <button>
                Check Now
            </button>

        </div>

    </section>

    <!-- Bottom Section -->
    <section class="bottom index-bottom">

        <div class="area-chart index-area-chart">

            <canvas id="areaChart"></canvas>

        </div>

        <div class="calendar index-calendar">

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