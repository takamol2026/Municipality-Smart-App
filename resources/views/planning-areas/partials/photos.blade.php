@if ($photos->isEmpty())
    <p class="text-muted mb-0">{{ __('planning.no_photos') }}</p>
@else
    <div class="row g-2">
        @foreach ($photos as $photo)
            <div class="col-6 col-xl-4">
                <div class="border rounded h-100 p-2">
                    <a href="{{ $photo->imageUrl() }}" target="_blank" rel="noopener">
                        <img src="{{ $photo->imageUrl() }}" alt="{{ $photo->original_name }}" class="img-fluid rounded w-100" style="height: 120px; object-fit: cover;" loading="lazy">
                    </a>
                    <div class="small mt-2 text-truncate" title="{{ $photo->original_name }}">{{ $photo->original_name }}</div>
                    <div class="small text-muted">{{ $photo->sizeLabel() }}</div>
                    @allows('planning-areas', 'delete')
                    <form action="{{ route('planning-areas.photos.destroy', [$photo->district_id, $photo]) }}" method="POST" class="mt-2" onsubmit="return confirm(@json(__('planning.delete_photo_confirm')))">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-sm btn-danger">{{ __('common.delete') }}</button>
                    </form>
                    @endallows
                </div>
            </div>
        @endforeach
    </div>
@endif
