@extends('tickets.layout')

@section('title', 'Nouveau ticket - HelpDesk Express')

@section('content')

<style>
    .create-header {
        margin-bottom: 30px;
    }

    .create-header h1 {
        font-size: 28px;
        color: #142b4a;
        margin-bottom: 8px;
    }

    .create-header p {
        color: #64748b;
        margin: 0;
    }

    .create-wrapper {
        max-width: 750px;
        margin: auto;
    }

    .create-card {
        background: white;
        border-radius: 15px;
        padding: 32px;
        border: 1px solid #e5eaf1;
        box-shadow: 0 5px 20px rgba(20, 43, 74, 0.06);
    }

    .form-section {
        margin-bottom: 25px;
    }

    .form-section label {
        display: block;
        margin-bottom: 10px;
        color: #263247;
        font-size: 14px;
        font-weight: bold;
    }

    .form-section input,
    .form-section textarea,
    .form-section select {
        width: 100%;
        padding: 14px;
        border: 1px solid #dce3ed;
        border-radius: 9px;
        font-size: 14px;
        font-family: Arial, sans-serif;
        transition: 0.2s;
    }

    .form-section input:focus,
    .form-section textarea:focus,
    .form-section select:focus {
        outline: none;
        border-color: #2563eb;
        box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.1);
    }

    .form-section textarea {
        min-height: 150px;
        resize: vertical;
    }

    .form-hint {
        color: #94a3b8;
        font-size: 12px;
        margin-top: 7px;
    }

    .form-actions {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 12px;
        border-top: 1px solid #edf0f5;
        padding-top: 23px;
    }

    .create-btn {
        background: #2563eb;
        color: white;
        border: none;
        padding: 13px 23px;
        border-radius: 8px;
        font-weight: bold;
        cursor: pointer;
        font-size: 14px;
    }

    .create-btn:hover {
        background: #1d4ed8;
    }

    .cancel-btn {
        text-decoration: none;
        color: #64748b;
        font-size: 14px;
    }

    .cancel-btn:hover {
        color: #142b4a;
    }

    @media(max-width: 600px) {
        .create-card {
            padding: 20px;
        }

        .form-actions {
            flex-direction: column;
            align-items: stretch;
        }

        .create-btn {
            width: 100%;
        }
    }
</style>

<div class="create-wrapper">

    <div class="create-header">
        <h1>Créer une nouvelle demande</h1>
        <p>Remplissez les informations ci-dessous pour soumettre votre ticket.</p>
    </div>

    <div class="create-card">

        <form method="POST" action="{{ route('tickets.store') }}">

            @csrf

            @if($errors->any())
                <div class="errors">
                    <strong>Veuillez corriger les erreurs :</strong>
                    <ul>
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <div class="form-section">

                <label for="title">Titre du ticket</label>

                <input
                    type="text"
                    id="title"
                    name="title"
                    placeholder="Exemple : Problème de connexion"
                    value="{{ old('title') }}"
                >

                <p class="form-hint">
                    Donnez un titre court et clair à votre demande.
                </p>

            </div>

            <div class="form-section">

                <label for="description">Description du problème</label>

                <textarea
                    id="description"
                    name="description"
                    placeholder="Décrivez votre problème en détail..."
                >{{ old('description') }}</textarea>

                <p class="form-hint">
                    Ajoutez les détails nécessaires pour mieux comprendre votre demande.
                </p>

            </div>

            <div class="form-section">

                <label for="priority">Niveau de priorité</label>

                <select name="priority" id="priority">

                    <option value="">Choisir une priorité</option>

                    <option value="low" @selected(old('priority') === 'low')>
                        Low - Faible
                    </option>

                    <option value="normal" @selected(old('priority') === 'normal')>
                        Normal - Moyenne
                    </option>

                    <option value="high" @selected(old('priority') === 'high')>
                        High - Élevée
                    </option>

                </select>

                <p class="form-hint">
                    Choisissez le niveau d'urgence de votre demande.
                </p>

            </div>

            <div class="form-actions">

                <a href="{{ route('tickets.index') }}" class="cancel-btn">
                    Annuler
                </a>

                <button type="submit" class="create-btn">
                    + Créer le ticket
                </button>

            </div>

        </form>

    </div>

</div>

@endsection