@extends('errors.layout')

@section('code', '419')
@section('title', 'Sesión de Seguridad Expirada')
@section('title_es', 'Sesión de Seguridad Expirada')
@section('title_en', 'Security Session Expired')

@section('color', '#ec4899')

@section('message_es', 'Tu sesión de navegación o token de validación CSRF ha expirado por inactividad. Por favor recarga la página o inicia sesión nuevamente.')
@section('message_en', 'Your browsing session or anti-forgery CSRF security token has expired due to inactivity. Please refresh the page and try again.')
