<div class="card mb-3">
  <div class="card-body text-center">
    <img src="https://via.placeholder.com/100" class="rounded-circle mb-2">
    <h5 class="card-title">{{ auth()->user()->name }}</h5>
    <p class="card-text">{{ auth()->user()->email }}</p>
    <a href="#" class="btn btn-sm btn-primary">Edit Profile</a>
  </div>
</div>
