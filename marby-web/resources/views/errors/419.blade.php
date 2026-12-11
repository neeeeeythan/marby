@extends('errors.layout')
@section('code', '419')
@section('title', "Page expired")
@section('heading', "This page has expired")
@section('message', "For your security, forms expire after a while. Please go back, refresh the page and try again.")
@section('action')<a href="{{ url()->previous() }}" class="btn-marby">Go back and try again</a>@endsection
