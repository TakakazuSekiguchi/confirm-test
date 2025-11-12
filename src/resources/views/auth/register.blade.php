@extends('layouts.register-header')

@section('css')
<link rel="stylesheet" href="{{ asset('css/register.css') }}">
@endsection

@section('content')
<div class="contact-form__content">
    <div class="contact-form__heading">
        <h2>Register</h2>
    </div>

    <!-- 一旦確認用 -->
    <!-- <div class="form__alert">
        @if($errors->any())
        <div class="form__alert--error">
            <ul>
                @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
        @endif
    </div> -->

    <div class="form__box">
        <form class="form" action="/register" method="post">
            @csrf
            <div class="form__group">
                <div class="form__group-title">
                    <div class="form__label--item">お名前</div>
                </div>
                <div class="form__group-content">
                    <input class="form__input" type="text" name="name" placeholder="例:山田　太郎" value="{{ old('name') }}" />
                </div>
                <div class="form__error">
                @error('name')
                    {{ $message }}
                @enderror
                </div>
            </div>
            <div class="form__group">
                <div class="form__group-title">
                    <div class="form__label--item">メールアドレス</div>
                </div>
                <div class="form__group-content">
                    <input class="form__input" type="email" name="email" placeholder="例:test@example.com" value="{{ old('email') }}" />
                </div>
                <div class="form__error">
                @error('email')
                    {{ $message }}
                @enderror
                </div>
            </div>
            <div class="form__group">
                <div class="form__group-title">
                    <div class="form__label--item">パスワード</div>
                </div>
                <div class="form__group-content">
                    <input class="form__input" type="text" name="password" placeholder="例:coachtech1106" />
                </div>
                <div class="form__error">
                @error('password')
                    {{ $message }}
                @enderror
                </div>
            </div>
            <div class="form__button">
                <button class="form__button-submit" type="submit">登録</button>
            </div>
        </form>
    </div>
</div>
@endsection