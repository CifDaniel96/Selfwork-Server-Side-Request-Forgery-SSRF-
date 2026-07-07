<div class="mb-3">
    <label class="form-label fw-semibold">
        <i class="bi bi-image me-2"></i> Article Image
    </label>

    <input
        type="url"
        name="imageUrl"
        class="form-control rounded-pill"
        placeholder="https://placehold.co/600x400"
        wire:model.live.debounce.700ms="imageUrl"
    >

    <small class="text-muted d-block mt-2">
        <i class="bi bi-info-circle me-1"></i>
        Insert the URL of an image to see the preview of the image
    </small>

    @if ($isLoading)
        <p class="text-muted mt-2">Loading image preview...</p>
    @endif

    @if ($errorMessage)
        <div class="alert alert-danger mt-3">
            {{ $errorMessage }}
        </div>
    @endif

    @if ($imageData)
        <div class="mt-3">
            <img
                src="{{ $imageData }}"
                class="img-fluid rounded-4 shadow-sm"
                alt="Article image preview"
                style="max-height: 260px; object-fit: cover;"
            >
        </div>
    @endif
</div>