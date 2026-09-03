@extends('errors.layout')

@section('code', '429')
@section('title', 'Límite de Solicitudes Excedido')
@section('title_es', 'Límite de Solicitudes Excedido')
@section('title_en', 'Too Many Requests')

@section('color', '#06b6d4')

@section('message_es', 'Has emitido un número excesivo de peticiones en un corto período de tiempo. Por favor espera unos momentos antes de volver a intentarlo.')
@section('message_en', 'You have sent too many requests in a short period of time. Our rate limiter has paused your requests temporarily. Please wait a moment before trying again.')
