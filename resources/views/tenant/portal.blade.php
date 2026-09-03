<x-guest-layout>
    <div class="max-w-6xl mx-auto py-6 px-4">
        <!-- Header with Animate + Moment -->
        <div class="bg-white shadow rounded p-6 mb-6 animate__animated animate__fadeIn">
            <div class="d-flex justify-content-between align-items-center flex-wrap gap-3">
                <div>
                    <h1 class="fs-3 fw-bold mb-1"><i class="fa-solid fa-hand-wave me-2 text-warning"></i>Welcome, {{ $tenant->full_name }}</h1>
                    <p class="text-muted mb-1"><i class="fa-solid fa-envelope me-1"></i>{{ $tenant->email }} · <i class="fa-solid fa-phone me-1"></i>{{ $tenant->phone }}</p>
                    <p class="small text-muted">Secure portal — <i class="fa-solid fa-link me-1"></i>{{ url('/tenant/'.$tenant->access_token) }} <span class="badge bg-success ms-2">Single link</span></p>
                </div>
                <div class="text-end">
                    <p class="small text-muted mb-1"><i class="fa-regular fa-clock me-1"></i><span id="portal-moment"></span></p>
                    <a href="{{ route('tenant.maintenance.create', $tenant->access_token) }}" class="btn btn-dark btn-sm"><i class="fa-solid fa-screwdriver-wrench me-1"></i> Request Maintenance</a>
                </div>
            </div>
            <!-- jQuery UI demo + Select2 demo -->
            <div class="row g-3 mt-3">
                <div class="col-md-4">
                    <label class="form-label small fw-semibold">Filter leases (Select2)</label>
                    <select class="form-select select2-portal" style="width:100%"><option>All leases</option>@foreach($leases as $l)<option>{{ $l->property->name }}</option>@endforeach</select>
                </div>
                <div class="col-md-4">
                    <label class="form-label small fw-semibold">Pick date (jQuery UI)</label>
                    <input type="text" id="portal-date" class="form-control" placeholder="mm/dd/yyyy">
                </div>
                <div class="col-md-4 d-flex align-items-end">
                    <button class="btn btn-warning w-100" onclick="window.Swal.fire('Portal','Este link es único y seguro — no requiere login','info')"><i class="fa-solid fa-circle-info me-1"></i> Info portal</button>
                </div>
            </div>
        </div>

        <!-- Swiper Leases -->
        <div class="card shadow-sm mb-6">
            <div class="card-header bg-dark text-white d-flex justify-content-between align-items-center">
                <span><i class="fa-solid fa-house me-1"></i> Your Leases (Swiper)</span>
                <span class="badge bg-light text-dark">{{ $leases->count() }} active</span>
            </div>
            <div class="card-body">
                <div class="swiper swiper-portal" style="height: 420px;">
                    <div class="swiper-wrapper">
                        @foreach($leasesWithBalance as $lease)
                            <div class="swiper-slide">
                                <div class="p-3 border rounded h-100">
                                    <h5 class="fw-bold"><i class="fa-solid fa-building me-1"></i>{{ $lease->property->name }}</h5>
                                    <p class="small text-muted">{{ $lease->property->address }}, {{ $lease->property->city }}</p>
                                    <div class="row g-2 text-center bg-light p-3 rounded mb-3">
                                        <div class="col-4"><small class="text-muted">Total Due</small><div class="odometer fw-bold" data-val="{{ (int)$lease->totalDue }}">$0</div></div>
                                        <div class="col-4"><small class="text-muted">Total Paid</small><div class="odometer fw-bold text-success" data-val="{{ (int)$lease->totalPaid }}">$0</div></div>
                                        <div class="col-4"><small class="text-muted">Balance</small><div class="odometer fw-bold {{ $lease->balance>0?'text-danger':'' }}" data-val="{{ (int)$lease->balance }}">$0</div></div>
                                    </div>
                                    <p class="small"><strong>Rent:</strong> ${{ number_format($lease->monthly_rent,2) }}/mo · <strong>Period:</strong> <span class="moment-format" data-date="{{ $lease->start_date->toIsoString() }}"></span> → <span class="moment-format" data-date="{{ $lease->end_date->toIsoString() }}"></span></p>
                                    <p class="small"><strong>Late Fee:</strong> @if($lease->late_fee_type==='none') None @elseif($lease->late_fee_type==='fixed') ${{ $lease->late_fee_amount }} after {{ $lease->grace_period_days }}d @else {{ $lease->late_fee_amount }}% after {{ $lease->grace_period_days }}d @endif · <span class="badge bg-dark">{{ $lease->status }}</span></p>
                                    <div class="d-flex gap-2 mt-2">
                                        <span class="badge bg-primary">Slick: payments below</span>
                                        <span class="badge bg-secondary">Masonry: next section</span>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                    <div class="swiper-pagination"></div>
                    <div class="swiper-button-next"></div>
                    <div class="swiper-button-prev"></div>
                </div>
            </div>
        </div>

        <!-- Masonry for details + Slick for payments -->
        <div class="masonry-portal">
            @foreach($leasesWithBalance as $lease)
                <div class="masonry-item-portal">
                    <div class="card shadow-sm h-100">
                        <div class="card-header"><i class="fa-solid fa-money-bill me-1"></i> Payments — {{ $lease->property->name }} (Slick)</div>
                        <div class="card-body p-2">
                            <div class="slick-portal-payments">
                                @forelse($lease->payments as $pay)
                                    <div class="p-2"><div class="border rounded p-3 text-center"><p class="fw-semibold mb-1">${{ number_format($pay->amount,2) }}</p><p class="small mb-1">Due {{ $pay->due_date->format('m/d/Y') }} <small class="moment-from" data-date="{{ $pay->due_date->toIsoString() }}"></small></p><span class="badge {{ $pay->status==='paid'?'bg-success':($pay->status==='overdue'?'bg-danger':'bg-warning') }}">{{ $pay->status }}</span><p class="small mt-1">Late: ${{ number_format($pay->late_fee_applied,2) }}</p></div></div>
                                @empty
                                    <div class="p-3 text-center text-muted">No payments.</div>
                                @endforelse
                            </div>
                        </div>
                    </div>
                </div>
                <div class="masonry-item-portal">
                    <div class="card shadow-sm h-100">
                        <div class="card-header"><i class="fa-solid fa-file-pdf me-1"></i> Documents</div>
                        <div class="card-body">
                            <ul class="list-group list-group-flush">
                                @forelse($lease->documents as $doc)
                                    <li class="list-group-item d-flex justify-content-between align-items-center"><span><i class="fa-solid fa-file me-1"></i>{{ ucfirst($doc->type) }} — {{ $doc->created_at->format('m/d/Y') }}</span><span class="badge bg-dark">PDF</span></li>
                                @empty
                                    <li class="list-group-item text-muted">No documents.</li>
                                @endforelse
                            </ul>
                        </div>
                    </div>
                </div>
            @endforeach
            <div class="masonry-item-portal">
                <div class="card shadow-sm h-100">
                    <div class="card-header bg-warning"><i class="fa-solid fa-screwdriver-wrench me-1"></i> Recent Maintenance (Masonry)</div>
                    <div class="card-body">
                        <table class="table table-sm">
                            <thead><tr><th>Title</th><th>Property</th><th>Status</th></tr></thead>
                            <tbody>
                            @forelse($maintenanceRequests as $req)
                                <tr><td>{{ $req->title }}</td><td>{{ $req->property->name }}</td><td><span class="badge bg-dark">{{ $req->status }}</span></td></tr>
                            @empty
                                <tr><td colspan="3" class="text-center text-muted">No requests.</td></tr>
                            @endforelse
                            </tbody>
                        </table>
                        <a href="{{ route('tenant.maintenance.index', $tenant->access_token) }}" class="btn btn-sm btn-outline-dark w-100">View all →</a>
                        <a href="{{ route('tenant.maintenance.create', $tenant->access_token) }}" class="btn btn-dark btn-sm w-100 mt-2">Request Maintenance</a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <style>
        .masonry-portal { margin: 0 auto; }
        .masonry-item-portal { width: 48%; margin-bottom: 16px; }
        @media (max-width: 768px) { .masonry-item-portal { width: 100%; } }
    </style>

    <script>
        document.addEventListener('DOMContentLoaded', function(){
            if(window.moment){
                const el = document.getElementById('portal-moment');
                if(el) el.textContent = window.moment().format('LLLL');
                document.querySelectorAll('.moment-format').forEach(e=> e.textContent = window.moment(e.dataset.date).format('MMM Do YYYY'));
                document.querySelectorAll('.moment-from').forEach(e=> e.textContent = '('+window.moment(e.dataset.date).fromNow()+')');
            }
            if(window.$ && window.$.fn && window.$.fn.select2){
                window.$('.select2-portal').select2({ width:'100%' });
                window.$('#portal-date').datepicker({ dateFormat:'mm/dd/yy' });
                window.$('.slick-portal-payments').slick({ dots:true, slidesToShow:1, autoplay:false });
                if(window.Masonry){
                    new window.Masonry('.masonry-portal', { itemSelector: '.masonry-item-portal', columnWidth: '.masonry-item-portal', percentPosition:true, gutter:16 });
                }
            }
            if(window.Swiper){
                new window.Swiper('.swiper-portal', { loop:false, pagination:{ el:'.swiper-pagination', clickable:true }, navigation:{ nextEl:'.swiper-button-next', prevEl:'.swiper-button-prev' } });
            }
            // Odometer animate
            setTimeout(()=>{
                document.querySelectorAll('.odometer[data-val]').forEach(el=>{
                    el.innerHTML = '$' + el.getAttribute('data-val');
                });
            }, 300);
        });
    </script>
</x-guest-layout>
