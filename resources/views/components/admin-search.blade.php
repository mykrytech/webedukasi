{{-- Component Search Bar untuk Admin Index --}}
<div class="row mb-3 align-items-center">
    <div class="col-md-6">
        <form action="{{ route($routeName) }}" method="GET" class="d-flex gap-2">
            <div class="input-group">
                <input type="text" name="search" class="form-control" placeholder="Cari {{ $placeholder }}..." value="{{ request('search') }}">
                <button class="btn btn-eco-primary" type="submit">
                    <i class="fa-solid fa-magnifying-glass"></i>
                </button>
            </div>
            @if (request('search'))
                <a href="{{ route($routeName) }}" class="btn btn-outline-secondary">
                    <i class="fa-solid fa-times"></i> Reset
                </a>
            @endif
        </form>
    </div>
    <div class="col-md-6 text-end">
        <a href="{{ route($createRoute) }}" class="btn btn-eco-primary">
            <i class="fa-solid fa-plus"></i> {{ $buttonLabel ?? 'Tambah' }}
        </a>
    </div>
</div>
