@extends('lab7::layout')

@push('styles')
    <style>
        body { background: #eef2f8; }
        main.container { width: min(58rem, calc(100% - 2rem)); }
        main > article {
            padding: 0;
            overflow: hidden;
            border-color: #d6deed;
            border-radius: 1.5rem;
            box-shadow: 0 20px 60px #182b5312;
        }
        main > article > [role="status"] {
            margin: 0;
            padding: .8rem 1.5rem;
            background: #e9f7ee;
            color: #145c35;
        }
        .auth-layout { display: grid; grid-template-columns: minmax(0, 2fr) minmax(0, 3fr); }
        .auth-side {
            display: flex;
            flex-direction: column;
            justify-content: center;
            min-height: 20rem;
            padding: clamp(1.5rem, 5vw, 3rem);
            background: linear-gradient(145deg, #172548, #263c78 70%, #3d4394);
            color: #fff;
        }
        .auth-side h2 { margin: 0 0 .35rem; font-size: clamp(1.6rem, 4vw, 2.25rem); line-height: 1.15; }
        .auth-side p { margin: .5rem 0 0; color: #dce5ff; }
        .auth-panel { padding: clamp(1.5rem, 5vw, 3rem); align-self: center; }
        .auth-panel h1 { font-size: clamp(1.75rem, 4vw, 2.4rem); }
        .auth-panel a { color: #3449a1; text-underline-offset: .2em; }
        .auth-panel .crud-button { background: #3449a1; color: #fff; font-weight: 650; }
        .auth-panel .crud-button:hover { background: #27377e; }
        .auth-panel .crud-form .crud-button, .auth-home-actions .crud-button { width: 100%; text-align: center; }
        .auth-panel .crud-form input { margin-top: .2rem; padding: .65rem .75rem; border-color: #aab6cc; }
        .auth-panel .crud-form input[aria-invalid="true"] { border-color: #9b2424; }
        .auth-panel :focus-visible { outline: 3px solid #5268c5; outline-offset: 3px; }
        .auth-home-actions { display: grid; gap: .75rem; }
        .auth-home-actions .auth-secondary {
            display: block;
            padding: .45rem .8rem;
            border: 1px solid #aab6d8;
            border-radius: .4rem;
            text-align: center;
            text-decoration: none;
            font-weight: 650;
        }
        .auth-home-actions .auth-secondary:hover { background: #eef2ff; }
        @media (max-width: 43rem) {
            .auth-layout { grid-template-columns: minmax(0, 1fr); }
            .auth-side { min-height: auto; }
        }
    </style>
@endpush

@section('crud-content')
    <div class="auth-layout">
        <aside class="auth-side">
            <h2>Учебный сайт</h2>
            <p>Личный кабинет</p>
        </aside>
        <div class="auth-panel">
            @yield('auth-content')
        </div>
    </div>
@endsection
