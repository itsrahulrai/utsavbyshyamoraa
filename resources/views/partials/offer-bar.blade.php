@php
    $__offers = json_decode(setting('offer_bar_items', '[]'), true) ?: [];
    $__on     = (string) setting('offer_bar_active', '1') === '1' && count($__offers);
    $__speed  = max(2, (int) setting('offer_bar_speed', 4)) * 1000;
@endphp
@if($__on)
<style>
.offer-bar{position:relative;background:{{ setting('offer_bar_bg', '#000000') }};color:{{ setting('offer_bar_color', '#ffffff') }};height:44px;overflow:hidden}
.offer-bar .ob-track{height:100%;display:flex;transition:transform .5s ease}
.offer-bar .ob-item{flex:0 0 100%;display:flex;align-items:center;justify-content:center;padding:0 52px;text-align:center;font-size:14px;font-weight:600;letter-spacing:2px;text-transform:uppercase;white-space:nowrap;overflow:hidden;text-overflow:ellipsis}
.offer-bar .ob-item a,.offer-bar .ob-item span{color:inherit;text-decoration:none;overflow:hidden;text-overflow:ellipsis}
.offer-bar .ob-btn{position:absolute;top:0;bottom:0;width:48px;background:transparent;border:0;color:inherit;cursor:pointer;display:flex;align-items:center;justify-content:center;font-size:20px;z-index:2}
.offer-bar .ob-prev{left:6px}.offer-bar .ob-next{right:6px}
@media(max-width:991px){.offer-bar{height:40px}.offer-bar .ob-item{font-size:12.5px;letter-spacing:1.5px}}
@media(max-width:575px){.offer-bar{height:38px}.offer-bar .ob-item{font-size:11px;letter-spacing:1px;padding:0 38px}.offer-bar .ob-btn{width:34px}.offer-bar .ob-prev{left:0}.offer-bar .ob-next{right:0}}
</style>
<div class="offer-bar" id="offerBar" role="region" aria-label="Offers">
    @if(count($__offers) > 1)
    <button type="button" class="ob-btn ob-prev" aria-label="Previous offer"><i class="bi bi-chevron-left"></i></button>
    <button type="button" class="ob-btn ob-next" aria-label="Next offer"><i class="bi bi-chevron-right"></i></button>
    @endif
    <div class="ob-track">
        @foreach($__offers as $__o)
        <div class="ob-item">
            @if(!empty($__o['link']))<a href="{{ $__o['link'] }}">{{ $__o['text'] }}</a>@else<span>{{ $__o['text'] }}</span>@endif
        </div>
        @endforeach
    </div>
</div>
@if(count($__offers) > 1)
<script>
(function(){
    var bar=document.getElementById('offerBar'),tr=bar.querySelector('.ob-track'),n=tr.children.length,i=0,t,sx=0;
    function go(k){i=(k+n)%n;tr.style.transform='translateX(-'+(i*100)+'%)'}
    function start(){stop();t=setInterval(function(){go(i+1)},{{ $__speed }})}
    function stop(){clearInterval(t)}
    bar.querySelector('.ob-prev').onclick=function(){go(i-1);start()};
    bar.querySelector('.ob-next').onclick=function(){go(i+1);start()};
    bar.addEventListener('mouseenter',stop);bar.addEventListener('mouseleave',start);
    bar.addEventListener('touchstart',function(e){sx=e.touches[0].clientX},{passive:true});
    bar.addEventListener('touchend',function(e){var d=e.changedTouches[0].clientX-sx;if(Math.abs(d)>40){go(d<0?i+1:i-1);start()}});
    start();
})();
</script>
@endif
@endif
