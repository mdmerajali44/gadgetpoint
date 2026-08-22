@extends('admin.layouts.app')

@section('title', 'Dashboard')
@section('page-title', 'Dashboard')

@section('content')
    <section class="cards index-cards rating-summary-cards">
        <div class="card index-card rating-total-card">
            <div class="top">
                <span>Total Reviews</span>
                <i class="fa-solid fa-comments"></i>
            </div>
            <h2>{{ number_format($totalReviews) }}</h2>
        </div>

        <div class="card index-card rating-average-card">
            <div class="top">
                <span>Average Rating</span>
                <i class="fa-solid fa-star"></i>
            </div>
            <h2>{{ number_format($averageRating, 1) }}<small>/5</small></h2>
        </div>
    </section>

    <section class="rating-dashboard-charts">
        <div class="chart-box index-chart-box rating-chart-card">
            <div class="dashboard-chart-heading">
                <h3>Rating Distribution</h3>
                <p>All ratings from customer reviews</p>
            </div>
            <div class="dashboard-chart-canvas"><canvas id="barChart"></canvas></div>
        </div>

        <div class="area-chart index-area-chart rating-chart-card">
            <div class="dashboard-chart-heading">
                <h3>Rating Trend</h3>
                <p>Reviews and average rating during the last 6 months</p>
            </div>
            <div class="dashboard-chart-canvas"><canvas id="areaChart"></canvas></div>
        </div>
    </section>

    <script>
        window.dashboardRatingData = {{ Illuminate\Support\Js::from($dashboardRatingData) }};
    </script>
@endsection
