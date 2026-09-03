<x-app-layout>
    <x-slot name="header">
        <div class="d-flex justify-content-between align-items-center">
            <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
                <i class="fa-solid fa-table-columns me-2"></i> Dashboard — Nolascorent
            </h2>
            <span class="small text-muted"><i class="fa-regular fa-clock me-1"></i><span id="dash-moment"></span></span>
        </div>
    </x-slot>

    <div class="py-6">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <!-- Filters (Select2 + jQuery UI) -->
            <div class="card shadow-sm mb-4">
                <div class="card-body">
                    <div class="row g-3 align-items-end">
                        <div class="col-md-4">
                            <label class="form-label fw-semibold"><i class="fa-solid fa-filter me-1"></i> Filtrar por estado</label>
                            <select class="form-select select2-dash" id="dash-filter">
                                <option value="all">Todos</option>
                                <option value="available">Available</option>
                                <option value="occupied">Occupied</option>
                                <option value="overdue">Overdue</option>
                            </select>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-semibold"><i class="fa-regular fa-calendar me-1"></i> Rango</label>
                            <input type="text" id="dash-date" class="form-control" placeholder="Elige fecha">
                        </div>
                        <div class="col-md-4">
                            <button class="btn btn-dark w-100" id="dash-apply"><i class="fa-solid fa-magnifying-glass me-1"></i> Aplicar (SweetAlert2)</button>
                        </div>
                    </div>
                </div>
            </div>

            <!-- KPIs with Odometer + Animate.css -->
            <div class="row g-3 mb-4">
                <div class="col-6 col-md-2">
                    <div class="card border-0 shadow-sm text-center h-100 animate__animated animate__fadeInUp">
                        <div class="card-body">
                            <i class="fa-solid fa-building fa-2x text-primary mb-2"></i>
                            <div id="odometer-props" class="odometer">0</div>
                            <p class="small text-muted mb-0">Properties</p>
                            <small class="text-muted">{{ $occupied }} occ · {{ $available }} avail</small>
                        </div>
                    </div>
                </div>
                <div class="col-6 col-md-2">
                    <div class="card border-0 shadow-sm text-center h-100 animate__animated animate__fadeInUp" style="animation-delay:0.1s">
                        <div class="card-body">
                            <i class="fa-solid fa-file-contract fa-2x text-success mb-2"></i>
                            <div id="odometer-leases" class="odometer">0</div>
                            <p class="small text-muted mb-0">Active Leases</p>
                        </div>
                    </div>
                </div>
                <div class="col-6 col-md-2">
                    <div class="card border-0 shadow-sm text-center h-100 animate__animated animate__fadeInUp" style="animation-delay:0.2s">
                        <div class="card-body">
                            <i class="fa-solid fa-users fa-2x text-info mb-2"></i>
                            <div id="odometer-tenants" class="odometer">0</div>
                            <p class="small text-muted mb-0">Tenants</p>
                        </div>
                    </div>
                </div>
                <div class="col-6 col-md-2">
                    <div class="card border-0 shadow-sm text-center h-100 animate__animated animate__fadeInUp" style="animation-delay:0.3s">
                        <div class="card-body">
                            <i class="fa-solid fa-triangle-exclamation fa-2x text-danger mb-2"></i>
                            <div id="odometer-overdue" class="odometer">0</div>
                            <p class="small text-muted mb-0">Overdue</p>
                        </div>
                    </div>
                </div>
                <div class="col-6 col-md-2">
                    <div class="card border-0 shadow-sm text-center h-100 animate__animated animate__fadeInUp" style="animation-delay:0.4s">
                        <div class="card-body">
                            <i class="fa-solid fa-hourglass-half fa-2x text-warning mb-2"></i>
                            <div id="odometer-pending" class="odometer">0</div>
                            <p class="small text-muted mb-0">Pending</p>
                        </div>
                    </div>
                </div>
                <div class="col-6 col-md-2">
                    <div class="card border-0 shadow-sm text-center h-100 animate__animated animate__fadeInUp" style="animation-delay:0.5s">
                        <div class="card-body">
                            <i class="fa-solid fa-dollar-sign fa-2x text-success mb-2"></i>
                            <div id="odometer-balance" class="odometer">0</div>
                            <p class="small text-muted mb-0">Balance</p>
                            <small class="text-muted">Due ${{ number_format($totalDue,2) }}</small>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Quick actions (Bootstrap) -->
            <div class="d-flex flex-wrap gap-2 mb-4">
                <a href="{{ route('properties.create') }}" class="btn btn-primary"><i class="fa-solid fa-plus me-1"></i> Property</a>
                <a href="{{ route('tenants.create') }}" class="btn btn-success"><i class="fa-solid fa-user-plus me-1"></i> Tenant</a>
                <a href="{{ route('leases.create') }}" class="btn btn-purple" style="background:#6f42c1;color:white"><i class="fa-solid fa-file-signature me-1"></i> Lease</a>
                <a href="{{ route('payments.create') }}" class="btn btn-warning"><i class="fa-solid fa-money-bill me-1"></i> Payment</a>
                <a href="{{ route('documents.create') }}" class="btn btn-dark"><i class="fa-solid fa-file-pdf me-1"></i> Doc</a>
            </div>

            <!-- Masonry Widgets -->
            <div class="masonry-dash">
                <div class="masonry-item-dash">
                    <div class="card shadow-sm h-100">
                        <div class="card-header bg-primary text-white"><i class="fa-solid fa-clock-rotate-left me-1"></i> Recent Payments (Slick)</div>
                        <div class="card-body p-0">
                            <div class="slick-payments p-3">
                                @forelse($recentPayments as $p)
                                    <div class="p-2"><div class="border rounded p-3"><p class="fw-semibold mb-1">#{{ $p->lease_id }} — {{ $p->lease->property->name ?? '' }}</p><p class="small mb-1">${{ number_format($p->amount,2) }} — <span class="badge {{ $p->status==='paid'?'bg-success':'bg-warning' }}">{{ $p->status }}</span></p><small class="text-muted">Due {{ $p->due_date->format('m/d/Y') }} — <span class="moment-from" data-date="{{ $p->due_date->toIsoString() }}"></span></small></div></div>
                                @empty
                                    <div class="p-4 text-center text-muted">No payments.</div>
                                @endforelse
                            </div>
                        </div>
                    </div>
                </div>
                <div class="masonry-item-dash">
                    <div class="card shadow-sm h-100">
                        <div class="card-header bg-success text-white"><i class="fa-solid fa-house me-1"></i> Recent Leases (Swiper)</div>
                        <div class="card-body">
                            <div class="swiper swiper-leases" style="height: 320px;">
                                <div class="swiper-wrapper">
                                    @forelse($recentLeases as $l)
                                        <div class="swiper-slide"><div class="border rounded p-3 h-100"><h6 class="fw-bold">{{ $l->property->name ?? '-' }}</h6><p class="small mb-1"><i class="fa-solid fa-user me-1"></i>{{ $l->tenant->full_name ?? '-' }}</p><p class="small mb-1"><i class="fa-solid fa-dollar-sign me-1"></i>${{ number_format($l->monthly_rent,2) }}/mo</p><p class="small mb-1"><i class="fa-regular fa-calendar me-1"></i>{{ $l->start_date->format('m/d/Y') }} → {{ $l->end_date->format('m/d/Y') }}</p><span class="badge bg-dark">{{ $l->status }}</span><br><small class="text-muted moment-format" data-date="{{ $l->start_date->toIsoString() }}"></small></div></div>
                                    @empty
                                        <div class="swiper-slide"><div class="p-4 text-center text-muted">No leases.</div></div>
                                    @endforelse
                                </div>
                                <div class="swiper-pagination"></div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="masonry-item-dash">
                    <div class="card shadow-sm h-100">
                        <div class="card-header bg-dark text-white"><i class="fa-solid fa-chart-simple me-1"></i> Quick Stats</div>
                        <div class="card-body">
                            <p class="small"><i class="fa-solid fa-building me-1"></i> Total Properties: <strong>{{ $totalProperties }}</strong></p>
                            <p class="small"><i class="fa-solid fa-users me-1"></i> Tenants: <strong>{{ $tenants }}</strong></p>
                            <p class="small"><i class="fa-solid fa-triangle-exclamation me-1"></i> Overdue: <strong>{{ $overduePayments }}</strong></p>
                            <p class="small"><i class="fa-solid fa-dollar me-1"></i> Balance: <strong>${{ number_format($totalBalance,2) }}</strong></p>
                            <button class="btn btn-sm btn-outline-dark w-100 mt-2" onclick="window.Swal.fire('Balance','Total Due ${{ number_format($totalDue,2) }} — Balance ${{ number_format($totalBalance,2) }}','info')">Ver detalle (SweetAlert2)</button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <style>
        .masonry-dash { margin: 0 auto; }
        .masonry-item-dash { width: 32%; margin-bottom: 16px; }
        @media (max-width: 992px) { .masonry-item-dash { width: 48%; } }
        @media (max-width: 576px) { .masonry-item-dash { width: 100%; } }
    </style>

    <script>
        document.addEventListener('DOMContentLoaded', function(){
            if(window.moment){
                const el = document.getElementById('dash-moment');
                if(el) el.textContent = window.moment().format('LLLL');
                document.querySelectorAll('.moment-from').forEach(e=>{
                    e.textContent = window.moment(e.dataset.date).fromNow();
                });
                document.querySelectorAll('.moment-format').forEach(e=>{
                    e.textContent = window.moment(e.dataset.date).format('MMM Do, YYYY');
                });
            }
            if(window.$ && window.$.fn && window.$.fn.select2){
                window.$('.select2-dash').select2({ width:'100%' });
                window.$('#dash-date').datepicker({ dateFormat:'mm/dd/yy' });
                window.$('#dash-apply').on('click', function(){
                    const f = window.$('#dash-filter').val();
                    const d = window.$('#dash-date').val();
                    window.Swal.fire('Filtro aplicado', `Filtro: ${f} — Fecha: ${d||'cualquiera'}`, 'success');
                });
                window.$('.slick-payments').slick({ dots:true, slidesToShow:1, autoplay:true, autoplaySpeed:3000 });
                if(window.Masonry){
                    new window.Masonry('.masonry-dash', { itemSelector: '.masonry-item-dash', columnWidth: '.masonry-item-dash', percentPosition:true, gutter:16 });
                }
            }
            if(window.Swiper){
                new window.Swiper('.swiper-leases', { loop:false, pagination:{ el:'.swiper-pagination', clickable:true }, slidesPerView:1 });
            }
            setTimeout(()=>{
                const set = (id, val) => { const e=document.getElementById(id); if(e) e.innerHTML = val; };
                set('odometer-props', {{ $totalProperties }});
                set('odometer-leases', {{ $activeLeases }});
                set('odometer-tenants', {{ $tenants }});
                set('odometer-overdue', {{ $overduePayments }});
                set('odometer-pending', {{ $pendingPayments }});
                set('odometer-balance', {{ (int)$totalBalance }});
            }, 400);
        });
    </script>
</x-app-layout>
