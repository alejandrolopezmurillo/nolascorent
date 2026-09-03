@extends('errors.layout')

@section('code', '401')
@section('title', 'Autenticación Requerida')
@section('title_es', 'Autenticación Requerida')
@section('title_en', 'Authentication Required')

@section('color', '#8b5cf6')

@section('message_es', 'Debes iniciar sesión con tus credenciales autorizadas o contar con un token criptográfico de inquilino válido para visualizar esta página.')
@section('message_en', 'You must be authenticated with valid enterprise credentials or hold an authorized cryptographic tenant token to view this page.')
