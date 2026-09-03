@extends('errors.layout')

@section('code', '500')
@section('title', 'Error Interno del Servidor')
@section('title_es', 'Error Interno del Servidor')
@section('title_en', 'Internal Server Error')

@section('color', '#ef4444')

@section('message_es', 'Ha ocurrido una incidencia inesperada en el servidor de aplicaciones mientras procesábamos tu solicitud. Nuestro equipo de ingeniería ha sido notificado automáticamente.')
@section('message_en', 'An unexpected error occurred on our application servers while processing your request. Our engineering monitoring team has been automatically alerted.')
