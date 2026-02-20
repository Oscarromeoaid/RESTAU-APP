@extends('layouts.app')
@section('title', 'Passer une commande')
@section('page-title', 'Passer une Commande')

@section('content')

<style>
    .card { border: none; border-radius: 14px; box-shadow: 0 2px 16px rgba(0,0,0,0.06); }
    .card-header { border-radius: 14px 14px 0 0 !important; border-bottom: 1px solid #f0f0f0; padding: 18px 24px; }
    .card-header h6 { font-size: 0.9rem; font-weight: 700; color: #1a1a2e; }

    .form-label { font-size: 0.82rem; font-weight: 600; color: #374151; margin-bottom: 6px; }
    .form-control, .form-select {
        border-radius: 8px; border: 1px solid #e5e7eb; font-size: 0.88rem;
        padding: 10px 14px; transition: border-color 0.2s, box-shadow 0.2s;
    }
    .form-control:focus, .form-select:focus {
        border-color: #667eea; box-shadow: 0 0 0 3px rgba(102,126,234,0.12);
    }

    .section-divider {
        display: flex; align-items: center; gap: 12px;
        margin: 24px 0 16px; font-size: 0.82rem; font-weight: 700;
        text-transform: uppercase; letter-spacing: 1px; color: #6b7280;
    }
    .section-divider::before, .section-divider::after {
        content: ''; flex: 1; height: 1px; background: #f0f0f0;
    }

    /* Plat ajouté row */
    .plat-row {
        display: flex; align-items: center; gap: 12px;
        padding: 12px 14px; border: 1px solid #e5e7eb;
        border-radius: 10px; margin-bottom: 8px;
        background: #fafafa; transition: border-color 0.2s;
    }
    .plat-row:hover { border-color: #c7d2fe; }
    .plat-row .plat-info { flex: 1; min-width: 0; }
    .plat-row .plat-name { font-weight: 600; font-size: 0.88rem; color: #111827; }
    .plat-row .plat-price { font-size: 0.78rem; color: #4f46e5; font-weight: 600; }

    #empty-msg {
        padding: 24px; text-align: center; border: 2px dashed #e5e7eb;
        border-radius: 10px; color: #9ca3af; font-size: 0.85rem;
    }

    /* Total bar */
    .total-bar {
        background: linear-gradient(135deg, #667eea, #764ba2);
        border-radius: 12px; padding: 18px 24px;
        display: flex; justify-content: space-between; align-items: center;
        margin-top: 20px; color: white;
    }
    .total-bar .total-label { font-size: 0.82rem; opacity: 0.8; margin-bottom: 2px; }
    .total-bar .total-amount { font-size: 1.5rem; font-weight: 800; }
    .btn-commander {
        background: rgba(255,255,255,0.2); border: 1px solid rgba(255,255,255,0.3);
        color: white; border-radius: 8px; padding: 10px 20px;
        font-weight: 600; font-size: 0.88rem; transition: background 0.2s;
    }
    .btn-commander:hover { background: rgba(255,255,255,0.3); color: white; }

    /* Menu plats */
    .menu-card .card-body { max-height: 580px; overflow-y: auto; padding: 0; }
    .menu-card .card-body::-webkit-scrollbar { width: 4px; }
    .menu-card .card-body::-webkit-scrollbar-thumb { background: #e5e7eb; border-radius: 4px; }

    .menu-categorie {
        padding: 8px 16px; font-size: 0.72rem; font-weight: 700;
        letter-spacing: 1.5px; text-transform: uppercase;
        color: #6b7280; background: #f9fafb; border-bottom: 1px solid #f0f0f0;
    }
    .menu-item {
        display: flex; align-items: center; gap: 12px;
        padding: 12px 16px; border-bottom: 1px solid #f9fafb;
        transition: background 0.15s;
    }
    .menu-item:hover { background: #f8f7ff; }
    .menu-item .item-info { flex: 1; min-width: 0; }
    .menu-item .item-name { font-weight: 600; font-size: 0.88rem; color: #111827; }
    .menu-item .item-desc { font-size: 0.75rem; color: #9ca3af; white-space: nowrap; overflow: hidden; text-overflow: ellipsis; }
    .menu-item .item-price { font-size: 0.85rem; font-weight: 700; color: #4f46e5; }
    .btn-add {
        width: 30px; height: 30px; border-radius: 8px; flex-shrink: 0;
        background: linear-gradient(135deg, #667eea, #764ba2);
        border: none; color: white; display: flex; align-items: center;
        justify-content: center; font-size: 1rem; transition: opacity 0.2s;
    }
    .btn-add:hover { opacity: 0.85; }
    .btn-remove {
        width: 30px; height: 30px; border-radius: 8px; flex-shrink: 0;
        background: #fff; border: 1px solid #fecaca; color: #ef4444;
        display: flex; align-items: center; justify-content: center;
        font-size: 0.85rem; transition: all 0.2s;
    }
    .btn-remove:hover { background: #fef2f2; }
</style>

<div class="row g-4">

    {{-- ── FORMULAIRE ── --}}
    <div class="col-md-8">
        <div class="card">
            <div class="card-header">
                <h6 class="mb-0"><i class="bi bi-bag-plus me-2 text-primary"></i>Ma commande</h6>
            </div>
            <div class="card-body p-4">
                <form action="{{ route('client.commandes.store') }}" method="POST">
                    @csrf

                    {{-- Infos commande --}}
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label">Type de commande</label>
                            <select name="type_commande" id="type_commande" class="form-select" required onchange="toggleFields()">
                                <option value="sur_place">🍽 Sur place</option>
                                <option value="emporter">🥡 À emporter</option>
                                <option value="livraison">🚴 Livraison</option>
                            </select>
                        </div>
                        <div class="col-md-6" id="field-table">
                            <label class="form-label">Table</label>
                            <select name="tables_id" class="form-select">
                                <option value="">-- Choisir une table --</option>
                                @foreach($tables as $table)
                                    <option value="{{ $table->id }}">
                                        Table {{ $table->numero }} — {{ $table->capacite }} pers. ({{ $table->zone }})
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-6" id="field-adresse" style="display:none">
                            <label class="form-label">Adresse de livraison</label>
                            <input type="text" name="adresse_livraison" class="form-control" placeholder="Votre adresse complète">
                        </div>
                        <div class="col-12">
                            <label class="form-label">Notes spéciales</label>
                            <textarea name="notes_speciales" class="form-control" rows="2" placeholder="Allergies, préférences..."></textarea>
                        </div>
                    </div>

                    {{-- Plats sélectionnés --}}
                    <div class="section-divider">Plats sélectionnés</div>
                    <div id="plats-container">
                        <div id="empty-msg">
                            <i class="bi bi-hand-index me-1"></i>
                            Cliquez sur <strong>+</strong> dans le menu pour ajouter un plat
                        </div>
                    </div>

                    {{-- Total --}}
                    <div class="total-bar">
                        <div>
                            <div class="total-label">Montant total</div>
                            <div class="total-amount"><span id="total">0</span> <span style="font-size:1rem;opacity:0.7">FCFA</span></div>
                        </div>
                        <button type="submit" class="btn-commander">
                            <i class="bi bi-check-circle me-2"></i> Confirmer la commande
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    {{-- ── MENU ── --}}
    <div class="col-md-4">
        <div class="card menu-card">
            <div class="card-header">
                <h6 class="mb-0"><i class="bi bi-egg-fried me-2 text-warning"></i>Menu du jour</h6>
            </div>
            <div class="card-body">
                @foreach($plats->groupBy('typePlat.nom') as $categorie => $platsGroupe)
                    <div class="menu-categorie">{{ $categorie }}</div>
                    @foreach($platsGroupe as $plat)
                    <div class="menu-item">
                        <div class="item-info">
                            <div class="item-name">{{ $plat->nom }}</div>
                            @if($plat->description)
                                <div class="item-desc">{{ Str::limit($plat->description, 35) }}</div>
                            @endif
                            <div class="item-price">{{ number_format($plat->prix, 0, ',', ' ') }} FCFA</div>
                        </div>
                        <button type="button" class="btn-add"
                            onclick="ajouterPlat({{ $plat->id }}, '{{ addslashes($plat->nom) }}', {{ $plat->prix }})">
                            <i class="bi bi-plus"></i>
                        </button>
                    </div>
                    @endforeach
                @endforeach
            </div>
        </div>
    </div>

</div>
@endsection

@push('scripts')
<script>
const platsData = @json($plats->keyBy('id'));
let platIndex = 0;

function toggleFields() {
    const type = document.getElementById('type_commande').value;
    document.getElementById('field-table').style.display   = type === 'sur_place' ? 'block' : 'none';
    document.getElementById('field-adresse').style.display = type === 'livraison'  ? 'block' : 'none';
}

function ajouterPlat(id, nom, prix) {
    document.getElementById('empty-msg')?.remove();
    const container = document.getElementById('plats-container');
    const div = document.createElement('div');
    div.className = 'plat-row';
    div.id = 'plat-row-' + platIndex;
    div.innerHTML = `
        <input type="hidden" name="plats[${platIndex}][id]" value="${id}">
        <div class="plat-info">
            <div class="plat-name">${nom}</div>
            <div class="plat-price">${prix.toLocaleString('fr-FR')} FCFA</div>
        </div>
        <input type="number" name="plats[${platIndex}][quantite]" value="1" min="1"
            class="form-control form-control-sm" style="width:72px" onchange="calculerTotal()">
        <button type="button" class="btn-remove"
            onclick="document.getElementById('plat-row-${platIndex}').remove(); calculerTotal()">
            <i class="bi bi-trash"></i>
        </button>
    `;
    container.appendChild(div);
    platIndex++;
    calculerTotal();
}

function calculerTotal() {
    let total = 0;
    document.querySelectorAll('[name$="[quantite]"]').forEach(input => {
        const index = input.name.match(/\[(\d+)\]/)[1];
        const idInput = document.querySelector(`[name="plats[${index}][id]"]`);
        if (idInput && platsData[idInput.value]) {
            total += platsData[idInput.value].prix * parseInt(input.value || 1);
        }
    });
    document.getElementById('total').textContent = total.toLocaleString('fr-FR');
}
</script>
@endpush