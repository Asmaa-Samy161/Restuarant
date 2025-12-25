<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Restaurant Menu</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css">
    <style>
        .menu-header {
            background: url('{{ asset('../storage/meals/background.jpeg') }}') no-repeat center center;
            background-size: cover;
            color: white;
            padding: 60px 0;
            text-shadow: 1px 1px 4px rgba(0,0,0,0.6);
        }
        .category-btn:hover {
            background-color: rgba(0,0,0,0.6);
            color: white;
        }
        .meal-card:hover {
            transform: translateY(-5px);
            transition: 0.3s;
        }
    </style>
</head>
<body>
    <header class="menu-header text-center mb-4">
        <h1 class="fw-bold">🍽 Our Delicious Menu</h1>
        <p>Explore our meals by category or see all meals below</p>
    </header>
    <div class="container my-4">
        <div class="text-center mb-4">
            <h3 class="border-bottom border-warning">Our menue</h3>
            @foreach($categories as $category)
                <a href="{{ route('category.filter', $category->id) }}" 
                   class="btn btn-outline-dark category-btn m-1 rounded-pill px-4">
                    {{ $category->name }}
                </a>
            @endforeach
            <a href="{{ route('home') }}" class="btn btn-outline-dark category-btn m-1 rounded-pill px-4">Show All</a>
        </div>
        <div class="row">
            @forelse($meals as $meal)
                <div class="col-md-4 mb-4">
                    <div class="card h-100 shadow-sm border-0 meal-card">
                        @if($meal->image)
                            <img src="{{ asset('storage/' . $meal->image) }}" 
                                 class="card-img-top" alt="{{ $meal->name }}" width="200px" height="150px">
                        @endif
                        <div class="card-body">
                            <h5 class="card-title">{{ $meal->name }}</h5>
                            <p class="card-text">{{ Str::limit($meal->description, 100) }}</p>
                            <p class="fw-bold text-success">{{ number_format($meal->price, 2) }} EGP</p>
                            <p class="text-muted">Category: {{ $meal->category->name }}</p>
                            <a href="{{ route('meals.show', $meal->id) }}" 
                               class="btn btn-info btn-sm mt-2">View</a>
                        </div>
                    </div>
                </div>
            @empty
                <p class="text-center text-muted">No meals available for this category.</p>
            @endforelse
        </div>
    </div>
    <footer class="text-center py-4 mt-4 border-top bg-dark text-light">
        <h4>Gourment Havan</h4>
        <p>123 culinary street, foodville</p>
        <p>Open Tuesday-Sunday 11am-10pm </p>
        <div>
            <i class="bi bi-facebook p-4"></i> 
            <i class="bi bi-instagram p-4"></i> 
            <i class="bi bi-twitter p-4"></i></div>
        <p class="mb-0">&copy; 2025 NASS Academy Restaurant. All rights reserved.</p>
    </footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>