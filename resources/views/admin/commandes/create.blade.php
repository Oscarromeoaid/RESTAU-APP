@extends('layouts.app')
@section('title', 'Nouvelle commande')
@section('page-title', 'Nouvelle Commande')

@section('content')

<style>
    .card { border: none; border-radius: 14px; box-shadow: 0 2px 16px rgba(0,0,0,0.06); }
    .card-header { border-radius: 14px 14px 0 0 !important; border-bottom: 1px solid #f0f0f0; padding: 18px 24px; }
    .card-header h6 { font-size: 0.9rem; font-weight: 700; color: #1a1a2e; }

    .form-label {
        font-size: 0.78rem; font-weight: 700; letter-spacing: 0.8px; text-transform: uppercase;
        color: #9ca3af; margin-bottom: 6px;
    }
    .form-control, .form-select {
        border: 1px solid #e5e7eb; border-radius: 8px;
        font-size: 0.88rem; color: #374151; padding: 9px 12px;
        transition: border-color 0.15s, box-shadow 0.15s;
    }
    .form-control:focus, .form-select:focus {
        border-color: #667eea; box-shadow: 0 0 0 3px rgba(102,126,234,0.12); outline: none;
    }
    textarea.form-control { resize: none; }

    .section-title {
        font-size: 0.78rem; font-weight: 700; letter-spacing: 1px; text-transform: uppercase;
        color: #9ca3af; margin: 24px 0 12px; padding-bottom: 8px; border-bottom: 1px solid #f3f4f6;
    }

    .plat-row {
        display: flex; align-items: center; gap: 10px;
        background: #fff; border: 1px solid #e5e7eb; border-radius: 10px;
        padding: 10px 14px; margin-bottom: 8px; transition: border-color 0.15s;
    }
    .plat-row:hover { border-color: #c7d2fe; }
    .plat-nom { font-size: 0.88rem; font-weight: 600; color: #111827; }
    .plat-prix { font-size: 0.78rem; color: #6b7280; margin-top: 2px; }
    .plat-qty {
        width: 64px; text-align: center; border: 1px solid #e5e7eb; border-radius: 7px;
        font-size: 0.85rem; font-weight: 600; color: #374151; padding: 5px 8px;
    }
    .plat-qty:focus { border-color: #667eea; box-shadow: 0 0 0 3px rgba(102,126,234,0.12); outline: none; }

    .btn-del-plat {
        width: 30px; height: 30px; border-radius: 7px; flex-shrink: 0;
        border: 1px solid #e5e7eb; background: #fff; color: #9ca3af;
        display: inline-flex; align-items: center; justify-content: center;
        font-size: 0.8rem; cursor: pointer; transition: all 0.15s;
    }
    .btn-del-plat:hover { background: #fff5f5; border-color: #ef4444; color: #ef4444; }

    .empty-plats {
        text-align: center; padding: 28px 16px;
        background: #fafafa; border: 1px dashed #e5e7eb; border-radius: 10px;
        color: #9ca3af; font-size: 0.85rem;
    }
    .empty-plats i { font-size: 1.4rem; display: block; margin-bottom: 6px; }

    .total-bar {
        background: #f8f9ff; border: 1px solid #e5e7eb; border-radius: 10px;
        padding: 14px 20px;
    }
    .total-label { font-size: 0.78rem; font-weight: 700; letter-spacing: 0.8px; text-transform: uppercase; color: #9ca3af; }
    .total-amount { font-size: 1.4rem; font-weight: 800; color: #4f46e5; }
    .total-amount small { font-size: 0.75rem; font-weight: 500; color: #9ca3af; margin-left: 3px; }

    .btn-primary {
        background: linear-gradient(135deg, #667eea, #764ba2);
        border: none; border-radius: 8px; font-weight: 600;
        font-size: 0.85rem; padding: 10px 20px; transition: opacity 0.2s, transform 0.2s;
    }
    .btn-primary:hover { opacity: 0.9; transform: translateY(-1px); background: linear-gradient(135deg, #667eea, #764ba2); }

    /* Menu sidebar */
    .menu-scroll { max-height: 560px; overflow-y: auto; }
    .menu-scroll::-webkit-scrollbar { width: 4px; }
    .menu-scroll::-webkit-scrollbar-thumb { background: #e5e7eb; border-radius: 4px; }

    .menu-category {
        font-size: 0.7rem; font-weight: 700; letter-spacing: 1.5px; text-transform: uppercase;
        color: #9ca3af; padding: 10px 20px 6px; background: #fafafa;
        border-bottom: 1px solid #f0f0f0; position: sticky; top: 0;
    }
    .menu-item {
        display: flex; justify-content: space-between; align-items: center;
        padding: 10px 20px; border-bottom: 1px solid #f9fafb; transition: background 0.12s;
    }
    .menu-item:hover { background: #f8f9ff; }
    .menu-item-nom { font-size: 0.85rem; font-weight: 600; color: #1f2937; }
    .menu-item-prix { font-size: 0.78rem; font-weight: 700; color: #4f46e5; margin-top: 2px; }

    .btn-add-plat {
        width: 28px; height: 28px; border-radius: 7px; flex-shrink: 0;
        border: 1px solid #c7d2fe; background: #eef2ff; color: #4f46e5;
        display: inline-flex; align-items: center; justify-content: center;
        font-size: 0.85rem; cursor: pointer; transition: all 0.15s;
    }
    .btn-add-plat:hover { background: #4f46e5; color: #fff; border-color: #4f46e5; }
</style>

<div class="row g-4">
    <div class="col-md-8">
        <div class="card">
            <div class="card-header">
                <h6 class="mb-0"><i class="bi bi-bag-plus me-2 text-primary"></i>Créer une commande</h6>
            </div>
            <div class="card-body">
                <form action="{{ route('admin.commandes.store') }}" method="POST" id="form-commande">
                    @csrf
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label">Client</label>
                            <select name="users_id" class="form-select" required>
                                <option value="">-- Choisir --</option>
                                @foreach($users as $user)
                                    <option value="{{ $user->id }}">{{ $user->prenom }} {{ $user->nom }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Type de commande</label>
                            <select name="type_commande" id="type_commande" class="form-select" required onchange="toggleFields()">
                                <option value="sur_place">Sur place</option>
                                <option value="emporter">À emporter</option>
                                <option value="livraison">Livraison</option>
                            </select>
                        </div>
                        <div class="col-md-6" id="field-table">
                            <label class="form-label">Table</label>
                            <select name="tables_id" class="form-select">
                                <option value="">-- Choisir --</option>
                                @foreach($tables as $table)
                                    <option value="{{ $table->id }}">{{ $table->numero }} ({{ $table->capacite }}p)</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-6" id="field-adresse" style="display:none">
                            <label class="form-label">Adresse de livraison</label>
                            <input type="text" name="adresse_livraison" class="form-control" placeholder="Ex : 12 rue du Marché…">
                        </div>
                        <div class="col-12">
                            <label class="form-label">Notes spéciales</label>
                            <textarea name="notes_speciales" class="form-control" rows="2" placeholder="Allergies, préférences…"></textarea>
                        </div>
                    </div>

                    <div class="section-title">Plats commandés</div>

                    <div id="plats-container">
                        <div class="empty-plats" id="empty-msg">
                            <i class="bi bi-basket"></i>
                            Cliquez sur un plat dans le menu pour l'ajouter
                        </div>
                    </div>

                    <div class="total-bar mt-4 d-flex justify-content-between align-items-center">
                        <div>
                            <div class="total-label">Total</div>
                            <div class="total-amount">
                                <span id="total">0</span>
                                <small>FCFA</small>
                            </div>
                        </div>
                        <button type="submit" class="btn btn-primary">
                            <i class="bi bi-check-lg me-1"></i> Créer la commande
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card">
            <div class="card-header">
                <h6 class="mb-0"><i class="bi bi-egg-fried me-2"></i>Menu disponible</h6>
            </div>
            <div class="menu-scroll">
                @foreach($plats->groupBy('typePlat.nom') as $categorie => $platsGroupe)
                <div class="menu-category">{{ $categorie }}</div>
                @foreach($platsGroupe as $plat)
                <div class="menu-item">
                    <div>
                        <div class="menu-item-nom">{{ $plat->nom }}</div>
                        <div class="menu-item-prix">{{ number_format($plat->prix, 0, ',', ' ') }} F</div>
                    </div>
                    <button type="button" class="btn-add-plat"
                        onclick="ajouterPlatId({{ $plat->id }}, '{{ addslashes($plat->nom) }}', {{ $plat->prix }})">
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

function ajouterPlatId(id, nom, prix) {
    document.getElementById('empty-msg')?.remove();
    const container = document.getElementById('plats-container');
    const div = document.createElement('div');
    div.className = 'plat-row';
    div.id = 'plat-row-' + platIndex;
    div.innerHTML = `
        <input type="hidden" name="plats[${platIndex}][id]" value="${id}">
        <div class="flex-grow-1">
            <div class="plat-nom">${nom}</div>
            <div class="plat-prix">${prix.toLocaleString('fr-FR')} FCFA</div>
        </div>
        <input type="number" name="plats[${platIndex}][quantite]" value="1" min="1"
            class="plat-qty" onchange="calculerTotal()">
        <button type="button" class="btn-del-plat" onclick="supprimerPlat('plat-row-${platIndex}')">
            <i class="bi bi-trash"></i>
        </button>
    `;
    container.appendChild(div);
    platIndex++;
    calculerTotal();
}

function supprimerPlat(id) {
    document.getElementById(id)?.remove();
    if (!document.querySelector('.plat-row')) {
        const container = document.getElementById('plats-container');
        const msg = document.createElement('div');
        msg.className = 'empty-plats';
        msg.id = 'empty-msg';
        msg.innerHTML = '<i class="bi bi-basket"></i>Cliquez sur un plat dans le menu pour l\'ajouter';
        container.appendChild(msg);
    }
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