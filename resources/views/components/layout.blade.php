@props(['title' => null])
@php($title = $title ?? 'App')
@include('layouts.app', ['title' => $title, 'slot' => $slot])