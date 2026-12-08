@extends('layouts.admin')
@section('title', 'Offer Bar')
@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h5 class="fw-700 mb-0">Header Offer Bar</h5>
</div>

<form method="POST" action="{{ route('admin.settings.offer-bar.update') }}">
    @csrf
    <div class="form-card mb-4">
        <div class="row g-3">
            <div class="col-md-3">
                <div class="form-check form-switch mt-4">
                    <input class="form-check-input" type="checkbox" name="offer_bar_active" id="ob_active" value="1" {{ ($settings['offer_bar_active'] ?? 1) == 1 ? 'checked' : '' }}>
                    <label class="form-check-label" for="ob_active">Show offer bar</label>
                </div>
            </div>
            <div class="col-md-3">
                <label class="form-label">Slide time (seconds)</label>
                <input type="number" min="2" max="30" name="offer_bar_speed" class="form-control" value="{{ $settings['offer_bar_speed'] ?? 4 }}">
            </div>
            <div class="col-md-3">
                <label class="form-label">Background color</label>
                <input type="color" name="offer_bar_bg" class="form-control form-control-color w-100" value="{{ $settings['offer_bar_bg'] ?? '#000000' }}">
            </div>
            <div class="col-md-3">
                <label class="form-label">Text color</label>
                <input type="color" name="offer_bar_color" class="form-control form-control-color w-100" value="{{ $settings['offer_bar_color'] ?? '#ffffff' }}">
            </div>
        </div>
    </div>

    <div class="form-card">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h6 class="fw-700 mb-0">Offers</h6>
            <button type="button" class="btn btn-sm btn-outline-primary" id="addOffer"><i class="bi bi-plus-lg"></i> Add Offer</button>
        </div>
        <div id="offerRows">
            @forelse($items as $it)
            <div class="row g-2 mb-2 offer-row">
                <div class="col-md-6"><input type="text" name="text[]" class="form-control" placeholder="Offer text, e.g. BUY 1 GET 1 FREE" value="{{ $it['text'] }}"></div>
                <div class="col-md-4"><input type="text" name="link[]" class="form-control" placeholder="Link (optional)" value="{{ $it['link'] ?? '' }}"></div>
                <div class="col-md-2 d-flex gap-1">
                    <button type="button" class="btn btn-light border up" title="Move up"><i class="bi bi-arrow-up"></i></button>
                    <button type="button" class="btn btn-light border down" title="Move down"><i class="bi bi-arrow-down"></i></button>
                    <button type="button" class="btn btn-outline-danger del" title="Remove"><i class="bi bi-trash"></i></button>
                </div>
            </div>
            @empty
            @endforelse
        </div>
        <small class="text-muted d-block mt-2">Empty rows are ignored. With one offer the bar shows without arrows.</small>
        <button class="btn btn-primary mt-3" type="submit">Save Offers</button>
    </div>
</form>

<template id="offerTpl">
    <div class="row g-2 mb-2 offer-row">
        <div class="col-md-6"><input type="text" name="text[]" class="form-control" placeholder="Offer text, e.g. BUY 1 GET 1 FREE"></div>
        <div class="col-md-4"><input type="text" name="link[]" class="form-control" placeholder="Link (optional)"></div>
        <div class="col-md-2 d-flex gap-1">
            <button type="button" class="btn btn-light border up" title="Move up"><i class="bi bi-arrow-up"></i></button>
            <button type="button" class="btn btn-light border down" title="Move down"><i class="bi bi-arrow-down"></i></button>
            <button type="button" class="btn btn-outline-danger del" title="Remove"><i class="bi bi-trash"></i></button>
        </div>
    </div>
</template>

@push('scripts')
<script>
(function(){
    var box=document.getElementById('offerRows');
    document.getElementById('addOffer').onclick=function(){box.appendChild(document.getElementById('offerTpl').content.cloneNode(true))};
    box.addEventListener('click',function(e){
        var b=e.target.closest('button');if(!b)return;var r=b.closest('.offer-row');
        if(b.classList.contains('del'))r.remove();
        else if(b.classList.contains('up')&&r.previousElementSibling)box.insertBefore(r,r.previousElementSibling);
        else if(b.classList.contains('down')&&r.nextElementSibling)box.insertBefore(r.nextElementSibling,r);
    });
    if(!box.children.length)document.getElementById('addOffer').click();
})();
</script>
@endpush
@endsection
